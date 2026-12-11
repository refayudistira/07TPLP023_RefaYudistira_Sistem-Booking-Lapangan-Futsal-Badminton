<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Court;
use App\Models\CourtType;
use App\Models\Payment;
use Carbon\Carbon;

class ReportService
{
    public function __construct(
        protected AvailabilityService $availabilityService
    ) {}

    /** Ambil metrik utama dan grafik untuk Dashboard Admin. */
    public function getAdminDashboardData(): array
    {
        $this->availabilityService->expireOverdueBookings();

        $totalCourts = Court::count();
        $activeCourts = Court::active()->count();
        $todayBookings = Booking::whereDate('booking_date', now()->toDateString())
            ->whereNotIn('status', [Booking::STATUS_CANCELLED, Booking::STATUS_EXPIRED])
            ->count();

        $pendingPayments = Booking::where('status', Booking::STATUS_PENDING_PAYMENT)->count();
        $pendingVerifications = Booking::where('status', Booking::STATUS_PENDING_VERIFICATION)->count();

        // Pembayaran Lunas tetap tercatat sebagai uang diterima walaupun booking kemudian dibatalkan.
        // Pembatalan tidak otomatis berarti refund telah dilakukan.
        $paidPayments = Payment::query()->where('status', Payment::STATUS_PAID);
        $totalRevenue = (int) (clone $paidPayments)->sum('amount');
        $monthRevenue = (int) Payment::query()
            ->where('status', Payment::STATUS_PAID)
            ->whereHas('booking', function ($query) {
                $query->whereYear('booking_date', now()->year)
                    ->whereMonth('booking_date', now()->month);
            })
            ->sum('amount');

        $cancelledPaidRevenue = (int) Payment::query()
            ->where('status', Payment::STATUS_PAID)
            ->whereHas('booking', fn ($query) => $query->where('status', Booking::STATUS_CANCELLED))
            ->sum('amount');

        $chartLabels = [];
        $chartValues = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $chartLabels[] = Carbon::parse($date)->translatedFormat('d M');
            $chartValues[] = (int) Payment::query()
                ->where('status', Payment::STATUS_PAID)
                ->whereHas('booking', fn ($query) => $query->whereDate('booking_date', $date))
                ->sum('amount');
        }

        $topCourts = Court::with('courtType')
            ->withCount(['bookings as valid_bookings_count' => function ($query) {
                $query->whereIn('status', [Booking::STATUS_CONFIRMED, Booking::STATUS_COMPLETED]);
            }])
            ->withSum(['bookings as total_revenue_sum' => function ($query) {
                $query->whereHas('latestPayment', fn ($paymentQuery) => $paymentQuery->where('status', Payment::STATUS_PAID));
            }], 'total_amount')
            ->orderByDesc('valid_bookings_count')
            ->take(5)
            ->get();

        $recentBookings = Booking::with(['user', 'court.courtType', 'latestPayment'])
            ->latest()
            ->take(8)
            ->get();

        return [
            'total_courts' => $totalCourts,
            'active_courts' => $activeCourts,
            'today_bookings' => $todayBookings,
            'pending_payments' => $pendingPayments,
            'pending_verifications' => $pendingVerifications,
            'total_revenue' => $totalRevenue,
            'month_revenue' => $monthRevenue,
            'cancelled_paid_revenue' => $cancelledPaidRevenue,
            'chart_labels' => $chartLabels,
            'chart_values' => $chartValues,
            'top_courts' => $topCourts,
            'recent_bookings' => $recentBookings,
        ];
    }

    /** Ambil data laporan analitik & pembayaran berdasarkan filter. */
    public function getReportData(array $filters): array
    {
        $this->availabilityService->expireOverdueBookings();

        $startDate = $filters['start_date'] ?? now()->startOfMonth()->toDateString();
        $endDate = $filters['end_date'] ?? now()->endOfMonth()->toDateString();
        $courtTypeId = $filters['court_type_id'] ?? null;
        $courtId = $filters['court_id'] ?? null;
        $status = $filters['status'] ?? null;

        $baseQuery = Booking::query()
            ->with(['user', 'court.courtType', 'latestPayment'])
            ->whereDate('booking_date', '>=', $startDate)
            ->whereDate('booking_date', '<=', $endDate);

        if ($courtTypeId) {
            $baseQuery->whereHas('court', fn ($query) => $query->where('court_type_id', $courtTypeId));
        }

        if ($courtId) {
            $baseQuery->where('court_id', $courtId);
        }

        if ($status) {
            $baseQuery->where('status', $status);
        }

        $allFiltered = (clone $baseQuery)->orderByDesc('booking_date')->orderByDesc('start_time')->get();
        $successfulBookings = $allFiltered->whereIn('status', [Booking::STATUS_CONFIRMED, Booking::STATUS_COMPLETED]);
        $cancelledBookings = $allFiltered->where('status', Booking::STATUS_CANCELLED);
        $paidBookings = $allFiltered->filter(fn (Booking $booking) => $booking->latestPayment?->status === Payment::STATUS_PAID);

        $totalRevenue = (int) $paidBookings->sum(fn (Booking $booking) => (int) $booking->latestPayment->amount);
        $cancelledPaidRevenue = (int) $paidBookings
            ->where('status', Booking::STATUS_CANCELLED)
            ->sum(fn (Booking $booking) => (int) $booking->latestPayment->amount);

        $bySport = CourtType::query()
            ->get()
            ->map(function (CourtType $type) use ($allFiltered) {
                $subset = $allFiltered->filter(fn (Booking $booking) => $booking->court && $booking->court->court_type_id === $type->id);
                $successfulSubset = $subset->whereIn('status', [Booking::STATUS_CONFIRMED, Booking::STATUS_COMPLETED]);
                $paidSubset = $subset->filter(fn (Booking $booking) => $booking->latestPayment?->status === Payment::STATUS_PAID);

                return [
                    'name' => $type->name,
                    'total_bookings' => $subset->count(),
                    'successful_bookings' => $successfulSubset->count(),
                    'total_hours' => $successfulSubset->sum('duration_hours'),
                    'revenue' => (int) $paidSubset->sum(fn (Booking $booking) => (int) $booking->latestPayment->amount),
                ];
            });

        $byCourt = Court::with('courtType')
            ->when($courtTypeId, fn ($query) => $query->where('court_type_id', $courtTypeId))
            ->when($courtId, fn ($query) => $query->where('id', $courtId))
            ->get()
            ->map(function (Court $court) use ($allFiltered) {
                $subset = $allFiltered->where('court_id', $court->id);
                $successfulSubset = $subset->whereIn('status', [Booking::STATUS_CONFIRMED, Booking::STATUS_COMPLETED]);
                $paidSubset = $subset->filter(fn (Booking $booking) => $booking->latestPayment?->status === Payment::STATUS_PAID);

                return [
                    'court_name' => $court->name,
                    'sport_name' => $court->courtType->name ?? '-',
                    'total_bookings' => $subset->count(),
                    'successful_bookings' => $successfulSubset->count(),
                    'cancelled_bookings' => $subset->where('status', Booking::STATUS_CANCELLED)->count(),
                    'total_hours' => $successfulSubset->sum('duration_hours'),
                    'revenue' => (int) $paidSubset->sum(fn (Booking $booking) => (int) $booking->latestPayment->amount),
                ];
            });

        $dailyGrouped = $paidBookings
            ->groupBy(fn (Booking $booking) => $booking->booking_date->toDateString())
            ->sortKeys();

        $trendLabels = [];
        $trendRevenue = [];
        foreach ($dailyGrouped as $dateKey => $items) {
            $trendLabels[] = Carbon::parse($dateKey)->translatedFormat('d M');
            $trendRevenue[] = (int) $items->sum(fn (Booking $booking) => (int) $booking->latestPayment->amount);
        }

        return [
            'filters' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
                'court_type_id' => $courtTypeId,
                'court_id' => $courtId,
                'status' => $status,
            ],
            'summary' => [
                'total_bookings' => $allFiltered->count(),
                'successful_bookings' => $successfulBookings->count(),
                'cancelled_bookings' => $cancelledBookings->count(),
                'total_revenue' => $totalRevenue,
                'cancelled_paid_revenue' => $cancelledPaidRevenue,
                'total_hours' => $successfulBookings->sum('duration_hours'),
            ],
            'by_sport' => $bySport,
            'by_court' => $byCourt,
            'trend_labels' => $trendLabels,
            'trend_revenue' => $trendRevenue,
            'bookings' => $allFiltered,
        ];
    }
}
