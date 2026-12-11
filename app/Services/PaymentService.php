<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class PaymentService
{
    public function __construct(
        protected AvailabilityService $availabilityService
    ) {}

    /**
     * Unggah bukti pembayaran manual oleh pelanggan.
     *
     * @throws ValidationException
     */
    public function uploadProof(Booking $booking, array $data, UploadedFile $file): Payment
    {
        $this->availabilityService->expireOverdueBookings($booking->court_id);
        $booking->refresh();

        if (! $booking->canUploadPayment()) {
            throw ValidationException::withMessages([
                'proof' => 'Pemesanan sudah melewati batas waktu atau tidak dalam status menunggu pembayaran.',
            ]);
        }

        // Bukti pembayaran disimpan pada disk local (storage/app/private), bukan public.
        $proofPath = $file->store('payment-proofs', 'local');

        if (! $proofPath) {
            throw ValidationException::withMessages([
                'proof' => 'Bukti pembayaran gagal disimpan. Silakan coba unggah kembali.',
            ]);
        }

        try {
            return DB::transaction(function () use ($booking, $data, $proofPath) {
                $lockedBooking = Booking::query()->where('id', $booking->id)->lockForUpdate()->firstOrFail();
                $lockedBooking->load('latestPayment');

                if (! $lockedBooking->canUploadPayment()) {
                    throw ValidationException::withMessages([
                        'proof' => 'Status pemesanan sudah berubah. Muat ulang halaman sebelum mengunggah bukti pembayaran.',
                    ]);
                }

                $latestPayment = $lockedBooking->latestPayment;

                if ($latestPayment && $latestPayment->status === Payment::STATUS_UNPAID) {
                    $latestPayment->update([
                        'bank_name' => $data['bank_name'],
                        'account_name' => $data['account_name'],
                        'transfer_reference' => $data['transfer_reference'] ?? null,
                        'proof_path' => $proofPath,
                        'status' => Payment::STATUS_PENDING_VERIFICATION,
                        'rejection_reason' => null,
                        'uploaded_at' => now(),
                    ]);
                    $payment = $latestPayment;
                } else {
                    $payment = Payment::create([
                        'booking_id' => $lockedBooking->id,
                        'payment_code' => $this->generatePaymentCode(),
                        'amount' => $lockedBooking->total_amount,
                        'bank_name' => $data['bank_name'],
                        'account_name' => $data['account_name'],
                        'transfer_reference' => $data['transfer_reference'] ?? null,
                        'proof_path' => $proofPath,
                        'status' => Payment::STATUS_PENDING_VERIFICATION,
                        'uploaded_at' => now(),
                    ]);
                }

                $lockedBooking->update([
                    'status' => Booking::STATUS_PENDING_VERIFICATION,
                    'expires_at' => null,
                ]);

                return $payment->fresh();
            });
        } catch (Throwable $exception) {
            // Hindari file yatim ketika transaksi database gagal/rollback.
            Storage::disk('local')->delete($proofPath);
            throw $exception;
        }
    }

    /**
     * Setujui pembayaran dan konfirmasi jadwal booking.
     *
     * @throws ValidationException
     */
    public function approvePayment(Payment $payment, User $admin): Payment
    {
        return DB::transaction(function () use ($payment, $admin) {
            $lockedPayment = Payment::query()->where('id', $payment->id)->lockForUpdate()->firstOrFail();
            $lockedBooking = Booking::query()->where('id', $lockedPayment->booking_id)->lockForUpdate()->firstOrFail();

            if ($lockedPayment->status !== Payment::STATUS_PENDING_VERIFICATION) {
                throw ValidationException::withMessages([
                    'payment' => 'Hanya pembayaran berstatus Menunggu Verifikasi yang dapat disetujui.',
                ]);
            }

            $conflict = $this->availabilityService->findConflictReason(
                $lockedBooking->court_id,
                $lockedBooking->booking_date->toDateString(),
                $lockedBooking->start_time,
                $lockedBooking->end_time,
                $lockedBooking->id
            );

            if ($conflict !== null) {
                throw ValidationException::withMessages([
                    'payment' => 'Tidak dapat menyetujui pembayaran: '.$conflict,
                ]);
            }

            $lockedPayment->update([
                'status' => Payment::STATUS_PAID,
                'rejection_reason' => null,
                'verified_by' => $admin->id,
                'verified_at' => now(),
            ]);

            $lockedBooking->update([
                'status' => Booking::STATUS_CONFIRMED,
            ]);

            return $lockedPayment->fresh(['booking', 'verifier']);
        });
    }

    /**
     * Tolak bukti pembayaran dengan alasan dan beri kesempatan unggah ulang sebelum kedaluwarsa.
     *
     * @throws ValidationException
     */
    public function rejectPayment(Payment $payment, User $admin, string $reason): Payment
    {
        return DB::transaction(function () use ($payment, $admin, $reason) {
            $lockedPayment = Payment::query()->where('id', $payment->id)->lockForUpdate()->firstOrFail();
            $lockedBooking = Booking::query()->where('id', $lockedPayment->booking_id)->lockForUpdate()->firstOrFail();

            if ($lockedPayment->status !== Payment::STATUS_PENDING_VERIFICATION) {
                throw ValidationException::withMessages([
                    'payment' => 'Hanya pembayaran berstatus Menunggu Verifikasi yang dapat ditolak.',
                ]);
            }

            $lockedPayment->update([
                'status' => Payment::STATUS_REJECTED,
                'rejection_reason' => $reason,
                'verified_by' => $admin->id,
                'verified_at' => now(),
            ]);

            $expiryMinutes = (int) config('courtease.payment_expiry_minutes', 120);

            $lockedBooking->update([
                'status' => Booking::STATUS_PENDING_PAYMENT,
                'expires_at' => now()->addMinutes($expiryMinutes),
            ]);

            return $lockedPayment->fresh(['booking', 'verifier']);
        });
    }

    protected function generatePaymentCode(): string
    {
        do {
            $code = 'PAY-'.now()->format('Ymd').'-'.strtoupper(Str::random(5));
        } while (Payment::where('payment_code', $code)->exists());

        return $code;
    }
}
