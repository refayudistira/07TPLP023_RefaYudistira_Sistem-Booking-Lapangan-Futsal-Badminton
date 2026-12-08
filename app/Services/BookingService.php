<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\BookingPriceDetail;
use App\Models\Court;
use App\Models\Payment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingService
{
    public function __construct(
        protected AvailabilityService $availabilityService,
        protected PricingService $pricingService
    ) {}

    /**
     * Buat pemesanan lapangan dengan transaksi database dan row locking untuk mencegah race condition.
     *
     * @throws ValidationException
     */
    public function createBooking(
        User $user,
        int $courtId,
        string $date,
        string $startTime,
        string $endTime,
        ?string $notes = null
    ): Booking {
        $normalizedDate = Carbon::parse($date)->toDateString();
        $normalizedStart = $this->normalizeTime($startTime);
        $normalizedEnd = $this->normalizeTime($endTime);

        $this->validateTimeBoundaries($normalizedDate, $normalizedStart, $normalizedEnd);

        return DB::transaction(function () use ($user, $courtId, $normalizedDate, $normalizedStart, $normalizedEnd, $notes) {
            // Kunci baris lapangan agar request paralel pada lapangan yang sama dieksekusi berurutan.
            $court = Court::query()->where('id', $courtId)->lockForUpdate()->firstOrFail();

            $this->availabilityService->expireOverdueBookings($court->id);

            if (! $court->isActive()) {
                throw ValidationException::withMessages([
                    'court_id' => 'Lapangan yang dipilih sedang tidak aktif.',
                ]);
            }

            $dayOfWeek = Carbon::parse($normalizedDate)->dayOfWeek;
            $operatingHour = $court->operatingHours()
                ->where('day_of_week', $dayOfWeek)
                ->first();

            if (! $operatingHour || $operatingHour->is_closed) {
                throw ValidationException::withMessages([
                    'booking_date' => 'Lapangan tutup pada tanggal yang dipilih.',
                ]);
            }

            if ($normalizedStart < $operatingHour->open_time || $normalizedEnd > $operatingHour->close_time) {
                throw ValidationException::withMessages([
                    'start_time' => sprintf(
                        'Jam booking harus berada dalam jam operasional (%s–%s).',
                        substr($operatingHour->open_time, 0, 5),
                        substr($operatingHour->close_time, 0, 5)
                    ),
                ]);
            }

            $conflictReason = $this->availabilityService->findConflictReason(
                $court->id,
                $normalizedDate,
                $normalizedStart,
                $normalizedEnd
            );

            if ($conflictReason !== null) {
                throw ValidationException::withMessages([
                    'start_time' => $conflictReason,
                ]);
            }

            $breakdown = $this->pricingService->calculateRangeBreakdown(
                $court,
                $normalizedDate,
                $normalizedStart,
                $normalizedEnd
            );

            $expiryMinutes = (int) config('courtease.payment_expiry_minutes', 120);

            $booking = Booking::create([
                'booking_code' => $this->generateBookingCode(),
                'user_id' => $user->id,
                'court_id' => $court->id,
                'booking_date' => $normalizedDate,
                'start_time' => $normalizedStart,
                'end_time' => $normalizedEnd,
                'duration_hours' => $breakdown['duration_hours'],
                'subtotal' => $breakdown['subtotal'],
                'total_amount' => $breakdown['total_amount'],
                'status' => Booking::STATUS_PENDING_PAYMENT,
                'notes' => $notes,
                'expires_at' => now()->addMinutes($expiryMinutes),
            ]);

            foreach ($breakdown['slots'] as $slot) {
                BookingPriceDetail::create([
                    'booking_id' => $booking->id,
                    'slot_start' => $slot['slot_start'],
                    'slot_end' => $slot['slot_end'],
                    'rule_name' => $slot['rule_name'],
                    'price_per_hour' => $slot['price_per_hour'],
                ]);
            }

            Payment::create([
                'booking_id' => $booking->id,
                'payment_code' => $this->generatePaymentCode(),
                'amount' => $breakdown['total_amount'],
                'status' => Payment::STATUS_UNPAID,
            ]);

            return $booking->load(['court.courtType', 'priceDetails', 'latestPayment']);
        });
    }

    /**
     * Batalkan pemesanan dengan aturan hak akses berdasarkan role.
     *
     * @throws ValidationException
     */
    public function cancelBooking(Booking $booking, User $actor, string $reason): Booking
    {
        return DB::transaction(function () use ($booking, $actor, $reason) {
            $locked = Booking::query()->where('id', $booking->id)->lockForUpdate()->firstOrFail();

            if (in_array($locked->status, [Booking::STATUS_COMPLETED, Booking::STATUS_CANCELLED, Booking::STATUS_EXPIRED], true)) {
                throw ValidationException::withMessages([
                    'booking' => 'Booking dengan status ini tidak dapat dibatalkan.',
                ]);
            }

            if (! $actor->isAdmin()) {
                if ($locked->user_id !== $actor->id) {
                    abort(403, 'Anda tidak berhak membatalkan pemesanan ini.');
                }

                if (! $locked->canBeCancelledByCustomer()) {
                    $cutoff = (int) config('courtease.cancellation_cutoff_hours', 6);
                    throw ValidationException::withMessages([
                        'booking' => "Pembatalan oleh pelanggan hanya dapat dilakukan maksimal {$cutoff} jam sebelum jadwal bermain.",
                    ]);
                }
            }

            $locked->update([
                'status' => Booking::STATUS_CANCELLED,
                'cancellation_reason' => $reason,
                'cancelled_by' => $actor->id,
                'cancelled_at' => now(),
            ]);

            return $locked->fresh(['court', 'user', 'latestPayment']);
        });
    }

    protected function normalizeTime(string $time): string
    {
        return strlen($time) === 5 ? $time.':00' : $time;
    }

    protected function validateTimeBoundaries(string $date, string $startTime, string $endTime): void
    {
        if (! preg_match('/^\d{2}:00:00$/', $startTime) || ! preg_match('/^\d{2}:00:00$/', $endTime)) {
            throw ValidationException::withMessages([
                'start_time' => 'Pemesanan hanya mendukung kelipatan jam penuh (contoh 18:00 – 20:00).',
            ]);
        }

        $start = Carbon::createFromFormat('Y-m-d H:i:s', "$date $startTime");
        $end = Carbon::createFromFormat('Y-m-d H:i:s', "$date $endTime");

        if ($end->lte($start)) {
            throw ValidationException::withMessages([
                'end_time' => 'Jam selesai harus lebih besar dari jam mulai.',
            ]);
        }

        $durationHours = (int) $start->diffInHours($end);
        $maxHours = (int) config('courtease.max_booking_hours', 6);

        if ($durationHours < 1 || $durationHours > $maxHours) {
            throw ValidationException::withMessages([
                'end_time' => "Durasi pemesanan minimal 1 jam dan maksimal {$maxHours} jam per transaksi.",
            ]);
        }

        if ($start->lte(now())) {
            throw ValidationException::withMessages([
                'start_time' => 'Jam mulai pemesanan tidak boleh berada di waktu yang sudah lewat.',
            ]);
        }
    }

    protected function generateBookingCode(): string
    {
        do {
            $code = 'CE-'.now()->format('Ymd').'-'.strtoupper(Str::random(4));
        } while (Booking::where('booking_code', $code)->exists());

        return $code;
    }

    protected function generatePaymentCode(): string
    {
        do {
            $code = 'PAY-'.now()->format('Ymd').'-'.strtoupper(Str::random(5));
        } while (Payment::where('payment_code', $code)->exists());

        return $code;
    }
}
