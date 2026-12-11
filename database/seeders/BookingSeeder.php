<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\BookingPriceDetail;
use App\Models\Court;
use App\Models\Maintenance;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->first();
        $rizky = User::where('email', 'rizky@courtease.id')->first();
        $nadia = User::where('email', 'nadia@courtease.id')->first();
        $fajar = User::where('email', 'fajar@courtease.id')->first();

        $futsal1 = Court::where('slug', 'lapangan-futsal-1-pro-vinyl')->first();
        $futsal2 = Court::where('slug', 'lapangan-futsal-2-interlock')->first();
        $badmintonA = Court::where('slug', 'badminton-court-a-bwf-carpet')->first();
        $badmintonB = Court::where('slug', 'badminton-court-b-bwf-carpet')->first();
        $badmintonVip = Court::where('slug', 'badminton-court-vip-pro-blue')->first();

        if (! $admin || ! $rizky || ! $futsal1) {
            return;
        }

        // Simpan bukti demo pada disk private agar hanya dapat diakses melalui route terotorisasi.
        Storage::disk('local')->put(
            'payment-proofs/sample-transfer-receipt.svg',
            '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 420 520" fill="none"><rect width="420" height="520" rx="16" fill="#F8FAFC"/><rect x="24" y="24" width="372" height="472" rx="12" fill="#FFFFFF" stroke="#CBD5E1" stroke-width="2"/><rect x="24" y="24" width="372" height="72" rx="12" fill="#0F172A"/><text x="210" y="66" text-anchor="middle" fill="#A3E635" font-family="sans-serif" font-size="18" font-weight="700">BUKTI TRANSFER BANK</text><text x="48" y="136" fill="#64748B" font-family="sans-serif" font-size="12">STATUS TRANSAKSI</text><text x="48" y="160" fill="#16A34A" font-family="sans-serif" font-size="16" font-weight="700">BERHASIL</text><line x1="48" y1="184" x2="372" y2="184" stroke="#E2E8F0"/><text x="48" y="218" fill="#64748B" font-family="sans-serif" font-size="12">TUJUAN TRANSFER</text><text x="48" y="240" fill="#0F172A" font-family="sans-serif" font-size="14" font-weight="600">BCA 8830-4512-9011</text><text x="48" y="260" fill="#475569" font-family="sans-serif" font-size="12">PT CourtEase Arena Indonesia</text><text x="48" y="302" fill="#64748B" font-family="sans-serif" font-size="12">NOMINAL TRANSFER</text><text x="48" y="328" fill="#0F172A" font-family="sans-serif" font-size="22" font-weight="700">SESUAI TAGIHAN</text><line x1="48" y1="360" x2="372" y2="360" stroke="#E2E8F0"/><text x="48" y="396" fill="#64748B" font-family="sans-serif" font-size="11">REFERENSI: TRX-COURTEASE-DEMO</text><text x="48" y="420" fill="#64748B" font-family="sans-serif" font-size="11">Diverifikasi via Mobile Banking</text></svg>'
        );

        // Hapus salinan publik lama agar bukti demo hanya tersedia melalui route privat.
        Storage::disk('public')->delete('payment-proofs/sample-transfer-receipt.svg');

        // Maintenances (including today / tomorrow)
        $maintenances = [
            [
                'court_id' => $futsal1->id,
                'created_by' => $admin->id,
                'maintenance_date' => now()->addDay()->toDateString(),
                'start_time' => '10:00:00',
                'end_time' => '13:00:00',
                'type' => 'Perawatan Lantai Vinyl & Garis',
                'notes' => 'Pembersihan mendalam dan pengecekan sambungan vinyl.',
                'status' => Maintenance::STATUS_SCHEDULED,
            ],
            [
                'court_id' => $badmintonB->id,
                'created_by' => $admin->id,
                'maintenance_date' => now()->addDays(2)->toDateString(),
                'start_time' => '13:00:00',
                'end_time' => '15:00:00',
                'type' => 'Penggantian Net & Lampu LED',
                'notes' => 'Penggantian 2 unit lampu LED sisi barat.',
                'status' => Maintenance::STATUS_SCHEDULED,
            ],
        ];

        foreach ($maintenances as $m) {
            Maintenance::updateOrCreate(
                [
                    'court_id' => $m['court_id'],
                    'maintenance_date' => $m['maintenance_date'],
                    'start_time' => $m['start_time'],
                ],
                $m
            );
        }

        // Sample bookings spanning past & upcoming days
        $samples = [
            [
                'code' => 'CE-20261201-0001',
                'user' => $rizky,
                'court' => $futsal1,
                'date' => now()->subDays(5)->toDateString(),
                'start' => '19:00:00',
                'end' => '21:00:00',
                'slots' => [
                    ['19:00:00', '20:00:00', 'Futsal Peak Hour Malam', 150000],
                    ['20:00:00', '21:00:00', 'Futsal Peak Hour Malam', 150000],
                ],
                'status' => Booking::STATUS_COMPLETED,
                'payment_status' => Payment::STATUS_PAID,
                'bank' => 'BCA',
            ],
            [
                'code' => 'CE-20261202-0002',
                'user' => $nadia,
                'court' => $badmintonA,
                'date' => now()->subDays(3)->toDateString(),
                'start' => '16:00:00',
                'end' => '18:00:00',
                'slots' => [
                    ['16:00:00', '17:00:00', 'Badminton Siang Weekday', 30000],
                    ['17:00:00', '18:00:00', 'Badminton Peak Hour Malam', 45000],
                ],
                'status' => Booking::STATUS_COMPLETED,
                'payment_status' => Payment::STATUS_PAID,
                'bank' => 'Mandiri',
            ],
            [
                'code' => 'CE-20261203-0003',
                'user' => $fajar,
                'court' => $futsal2,
                'date' => now()->subDays(2)->toDateString(),
                'start' => '20:00:00',
                'end' => '22:00:00',
                'slots' => [
                    ['20:00:00', '21:00:00', 'Futsal Peak Hour Malam', 140000],
                    ['21:00:00', '22:00:00', 'Futsal Peak Hour Malam', 140000],
                ],
                'status' => Booking::STATUS_COMPLETED,
                'payment_status' => Payment::STATUS_PAID,
                'bank' => 'BRI',
            ],
            [
                'code' => 'CE-20261204-0004',
                'user' => $nadia,
                'court' => $badmintonVip,
                'date' => now()->subDay()->toDateString(),
                'start' => '18:00:00',
                'end' => '20:00:00',
                'slots' => [
                    ['18:00:00', '19:00:00', 'Badminton VIP Peak Hour', 65000],
                    ['19:00:00', '20:00:00', 'Badminton VIP Peak Hour', 65000],
                ],
                'status' => Booking::STATUS_COMPLETED,
                'payment_status' => Payment::STATUS_PAID,
                'bank' => 'BCA',
            ],
            [
                'code' => 'CE-20261208-0005',
                'user' => $rizky,
                'court' => $futsal1,
                'date' => now()->toDateString(),
                'start' => '20:00:00',
                'end' => '22:00:00',
                'slots' => [
                    ['20:00:00', '21:00:00', 'Futsal Peak Hour Malam', 150000],
                    ['21:00:00', '22:00:00', 'Futsal Peak Hour Malam', 150000],
                ],
                'status' => Booking::STATUS_CONFIRMED,
                'payment_status' => Payment::STATUS_PAID,
                'bank' => 'BCA',
            ],
            [
                'code' => 'CE-20261208-0006',
                'user' => $nadia,
                'court' => $badmintonA,
                'date' => now()->addDay()->toDateString(),
                'start' => '19:00:00',
                'end' => '21:00:00',
                'slots' => [
                    ['19:00:00', '20:00:00', 'Badminton Peak Hour Malam', 45000],
                    ['20:00:00', '21:00:00', 'Badminton Peak Hour Malam', 45000],
                ],
                'status' => Booking::STATUS_PENDING_VERIFICATION,
                'payment_status' => Payment::STATUS_PENDING_VERIFICATION,
                'bank' => 'Mandiri',
            ],
            [
                'code' => 'CE-20261208-0007',
                'user' => $fajar,
                'court' => $futsal2,
                'date' => now()->addDay()->toDateString(),
                'start' => '16:00:00',
                'end' => '18:00:00',
                'slots' => [
                    ['16:00:00', '17:00:00', 'Futsal Siang Weekday', 95000],
                    ['17:00:00', '18:00:00', 'Futsal Peak Hour Malam', 140000],
                ],
                'status' => Booking::STATUS_PENDING_PAYMENT,
                'payment_status' => Payment::STATUS_UNPAID,
                'bank' => null,
            ],
            [
                'code' => 'CE-20261205-0008',
                'user' => $fajar,
                'court' => $badmintonB,
                'date' => now()->subDays(4)->toDateString(),
                'start' => '14:00:00',
                'end' => '15:00:00',
                'slots' => [
                    ['14:00:00', '15:00:00', 'Badminton Siang Weekday', 30000],
                ],
                'status' => Booking::STATUS_CANCELLED,
                'payment_status' => Payment::STATUS_UNPAID,
                'bank' => null,
            ],
        ];

        foreach ($samples as $idx => $item) {
            if (Booking::where('booking_code', $item['code'])->exists()) {
                continue;
            }

            $total = collect($item['slots'])->sum(fn ($s) => $s[3]);
            $booking = Booking::create([
                'booking_code' => $item['code'],
                'user_id' => $item['user']->id,
                'court_id' => $item['court']->id,
                'booking_date' => $item['date'],
                'start_time' => $item['start'],
                'end_time' => $item['end'],
                'duration_hours' => count($item['slots']),
                'subtotal' => $total,
                'total_amount' => $total,
                'status' => $item['status'],
                'notes' => 'Booking demo seeder CourtEase.',
                'cancellation_reason' => $item['status'] === Booking::STATUS_CANCELLED ? 'Perubahan jadwal tim.' : null,
                'cancelled_by' => $item['status'] === Booking::STATUS_CANCELLED ? $item['user']->id : null,
                'cancelled_at' => $item['status'] === Booking::STATUS_CANCELLED ? now()->subDays(4) : null,
                'expires_at' => $item['status'] === Booking::STATUS_PENDING_PAYMENT ? now()->addHours(2) : null,
            ]);

            foreach ($item['slots'] as $slot) {
                BookingPriceDetail::create([
                    'booking_id' => $booking->id,
                    'slot_start' => $slot[0],
                    'slot_end' => $slot[1],
                    'rule_name' => $slot[2],
                    'price_per_hour' => $slot[3],
                ]);
            }

            $hasProof = in_array($item['payment_status'], [Payment::STATUS_PAID, Payment::STATUS_PENDING_VERIFICATION], true);

            Payment::create([
                'booking_id' => $booking->id,
                'payment_code' => 'PAY-'.str_replace('CE-', '', $item['code']),
                'amount' => $total,
                'bank_name' => $item['bank'],
                'account_name' => $hasProof ? $item['user']->name : null,
                'transfer_reference' => $hasProof ? 'TRF-'.(1000 + $idx) : null,
                'proof_path' => $hasProof ? 'payment-proofs/sample-transfer-receipt.svg' : null,
                'status' => $item['payment_status'],
                'verified_by' => $item['payment_status'] === Payment::STATUS_PAID ? $admin->id : null,
                'verified_at' => $item['payment_status'] === Payment::STATUS_PAID ? now()->subHour() : null,
                'uploaded_at' => $hasProof ? now()->subHours(2) : null,
            ]);
        }
    }
}
