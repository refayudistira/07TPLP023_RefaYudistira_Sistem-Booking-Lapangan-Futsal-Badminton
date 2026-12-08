<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Court;
use App\Models\Maintenance;
use Carbon\Carbon;

class AvailabilityService
{
    public function __construct(
        protected PricingService $pricingService
    ) {}

    /**
     * Tandai booking pending_payment yang melewati batas waktu sebagai kedaluwarsa.
     */
    public function expireOverdueBookings(?int $courtId = null): int
    {
        $query = Booking::query()
            ->where('status', Booking::STATUS_PENDING_PAYMENT)
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now());

        if ($courtId !== null) {
            $query->where('court_id', $courtId);
        }

        return $query->update([
            'status' => Booking::STATUS_EXPIRED,
            'updated_at' => now(),
        ]);
    }

    /**
     * Susun jadwal ketersediaan slot per jam untuk 1 lapangan pada tanggal tertentu.
     */
    public function getDailySchedule(Court $court, string $date): array
    {
        $this->expireOverdueBookings($court->id);

        $targetDate = Carbon::parse($date)->startOfDay();
        $dayOfWeek = $targetDate->dayOfWeek;

        if (! $court->isActive()) {
            return [
                'date' => $targetDate->toDateString(),
                'is_open' => false,
                'reason' => 'Lapangan sedang dinonaktifkan sementara oleh pengelola.',
                'open_time' => null,
                'close_time' => null,
                'slots' => [],
                'available_count' => 0,
                'booked_count' => 0,
                'maintenance_count' => 0,
            ];
        }

        $operatingHour = $court->operatingHours()
            ->where('day_of_week', $dayOfWeek)
            ->first();

        if (! $operatingHour || $operatingHour->is_closed) {
            return [
                'date' => $targetDate->toDateString(),
                'is_open' => false,
                'reason' => 'Lapangan tutup pada hari ini sesuai jadwal operasional.',
                'open_time' => null,
                'close_time' => null,
                'slots' => [],
                'available_count' => 0,
                'booked_count' => 0,
                'maintenance_count' => 0,
            ];
        }

        $bookings = Booking::query()
            ->where('court_id', $court->id)
            ->whereDate('booking_date', $targetDate->toDateString())
            ->whereIn('status', Booking::BLOCKING_STATUSES)
            ->get(['id', 'booking_code', 'start_time', 'end_time', 'status']);

        $maintenances = Maintenance::query()
            ->where('court_id', $court->id)
            ->whereDate('maintenance_date', $targetDate->toDateString())
            ->whereIn('status', Maintenance::BLOCKING_STATUSES)
            ->get(['id', 'start_time', 'end_time', 'type', 'notes', 'status']);

        $rules = $court->pricingRules()->where('is_active', true)->get();

        $cursor = Carbon::createFromFormat('H:i:s', $operatingHour->open_time);
        $close = Carbon::createFromFormat('H:i:s', $operatingHour->close_time);

        $slots = [];
        $availableCount = 0;
        $bookedCount = 0;
        $maintenanceCount = 0;
        $now = now();

        while ($cursor->lt($close)) {
            $slotStart = $cursor->format('H:i:00');
            $next = $cursor->copy()->addHour();
            if ($next->gt($close)) {
                break;
            }
            $slotEnd = $next->format('H:i:00');
            $slotDateTime = Carbon::parse($targetDate->toDateString().' '.$slotStart);

            $maintenance = $maintenances->first(
                fn ($m) => $m->start_time < $slotEnd && $m->end_time > $slotStart
            );

            $booking = $bookings->first(
                fn ($b) => $b->start_time < $slotEnd && $b->end_time > $slotStart
            );

            $pricing = $this->pricingService->calculateSlotPrice($court, $targetDate, $slotStart, $rules);

            if ($maintenance) {
                $status = 'maintenance';
                $label = 'Pemeliharaan: '.$maintenance->type;
                $maintenanceCount++;
            } elseif ($booking) {
                $status = 'booked';
                $label = 'Sudah Dipesan';
                $bookedCount++;
            } elseif ($slotDateTime->lte($now)) {
                $status = 'passed';
                $label = 'Waktu Terlewat';
            } else {
                $status = 'available';
                $label = 'Tersedia';
                $availableCount++;
            }

            $slots[] = [
                'start' => substr($slotStart, 0, 5),
                'end' => substr($slotEnd, 0, 5),
                'start_full' => $slotStart,
                'end_full' => $slotEnd,
                'label_time' => substr($slotStart, 0, 5).' – '.substr($slotEnd, 0, 5),
                'status' => $status,
                'status_label' => $label,
                'rule_name' => $pricing['rule_name'],
                'price_per_hour' => $pricing['price_per_hour'],
            ];

            $cursor = $next;
        }

        return [
            'date' => $targetDate->toDateString(),
            'is_open' => true,
            'reason' => null,
            'open_time' => substr($operatingHour->open_time, 0, 5),
            'close_time' => substr($operatingHour->close_time, 0, 5),
            'slots' => $slots,
            'available_count' => $availableCount,
            'booked_count' => $bookedCount,
            'maintenance_count' => $maintenanceCount,
        ];
    }

    /**
     * Periksa apakah rentang waktu bertabrakan dengan maintenance atau booking aktif.
     */
    public function findConflictReason(int $courtId, string $date, string $startTime, string $endTime, ?int $ignoreBookingId = null): ?string
    {
        $maintenance = Maintenance::query()
            ->where('court_id', $courtId)
            ->whereDate('maintenance_date', $date)
            ->whereIn('status', Maintenance::BLOCKING_STATUSES)
            ->where('start_time', '<', $endTime)
            ->where('end_time', '>', $startTime)
            ->first();

        if ($maintenance) {
            return sprintf(
                'Lapangan sedang dalam jadwal pemeliharaan (%s) pada pukul %s–%s.',
                $maintenance->type,
                substr($maintenance->start_time, 0, 5),
                substr($maintenance->end_time, 0, 5)
            );
        }

        $bookingQuery = Booking::query()
            ->where('court_id', $courtId)
            ->whereDate('booking_date', $date)
            ->whereIn('status', Booking::BLOCKING_STATUSES)
            ->where('start_time', '<', $endTime)
            ->where('end_time', '>', $startTime);

        if ($ignoreBookingId !== null) {
            $bookingQuery->where('id', '!=', $ignoreBookingId);
        }

        $conflictBooking = $bookingQuery->first();

        if ($conflictBooking) {
            return sprintf(
                'Slot waktu bertabrakan dengan pemesanan lain pada pukul %s–%s.',
                substr($conflictBooking->start_time, 0, 5),
                substr($conflictBooking->end_time, 0, 5)
            );
        }

        return null;
    }
}
