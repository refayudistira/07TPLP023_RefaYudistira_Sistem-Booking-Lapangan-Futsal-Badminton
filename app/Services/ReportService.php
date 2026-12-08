<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Court;
use App\Models\CourtType;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportService
{
    public function __construct(
        protected AvailabilityService $availabilityService
    ) {}

    /**
     * Ambil metrik utama dan grafik untuk Dashboard Admin.
     */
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

        $totalRevenue = (int) Booking::whereIn('status', [Booking::STATUS_CONFIRMED, Booking::STATUS_COMPLETED])
            ->sum('total_amount');

        $monthRevenue = (int) Booking::whereIn('status', [Booking::STATUS_CONFIRMED, Booking::STATUS_COMPLETED])
            ->whereYear('booking_date', now()->year)
            ->whereMonth('booking_date', now()->month)
            ->sum('total_amount');

        // Pendapatan 7 hari terakhir
        $chartLabels = [];
        $chartValues = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $chartLabels[] = Carbon::parse($date)->translatedFormat('d M');
            $chartValues[] = (int) Booking::whereDate('booking_date', $date)
                ->whereIn('status', [Booking::STATUS_CONFIRMED, Booking::STATUS_COMPLETED])
                ->sum('total_amount');
        }

        $topCourts = Court::with('courtType')
            ->withCount(['bookings as valid_bookings_count' => function ($q) {
                $q->whereIn('status', [Booking::STATUS_CONFIRMED, Booking::STATUS_COMPLETED]);
            }])
            ->withSum(['bookings as total_revenue_sum' => function ($q) {
                $q->whereIn('status', [Booking::STATUS_CONFIRMED, Booking::STATUS_COMPLETED]);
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
            'chart_labels' => $chartLabels,
            'chart_values' => $chartValues,
            'top_courts' => $topCourts,
            'recent_bookings' => $recentBookings,
        ];
    }

    /**
     * Ambil data laporan analitik & pendapatan berdasarkan filter.
     */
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
            $baseQuery->whereHas('court', fn ($q) => $q->where('court_type_id', $courtTypeId));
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

        $totalRevenue = (int) $successfulBookings->sum('total_amount');

        // Rekap per jenis olahraga
        $bySport = CourtType::query()
            ->get()
            ->map(function (CourtType $type) use ($allFiltered) {
                $subset = $allFiltered->filter(fn ($b) => $b->court && $b->court->court_type_id === $type->id);
                $paidSubset = $subset->whereIn('status', [Booking::STATUS_CONFIRMED, Booking::STATUS_COMPLETED]);

                return [
                    'name' => $type->name,
                    'total_bookings' => $subset->count(),
                    'successful_bookings' => $paidSubset->count(),
                    'total_hours' => $paidSubset->sum('duration_hours'),
                    'revenue' => (int) $paidSubset->sum('total_amount'),
                ];
            });

        // Rekap per lapangan
        $byCourt = Court::with('courtType')
            ->when($courtTypeId, fn ($q) => $q->where('court_type_id', $courtTypeId))
            ->when($courtId, fn ($q) => $q->where('id', $courtId))
            ->get()
            ->map(function (Court $court) use ($allFiltered) {
                $subset = $allFiltered->where('court_id', $court->id);
                $paidSubset = $subset->whereIn('status', [Booking::STATUS_CONFIRMED, Booking::STATUS_COMPLETED]);

                return [
                    'court_name' => $court->name,
                    'sport_name' => $court->courtType->name ?? '-',
                    'total_bookings' => $subset->count(),
                    'successful_bookings' => $paidSubset->count(),
                    'cancelled_bookings' => $subset->where('status', Booking::STATUS_CANCELLED)->count(),
                    'total_hours' => $paidSubset->sum('duration_hours'),
                    'revenue' => (int) $paidSubset->sum('total_amount'),
                ];
            });

        // Trend harian pada rentang terpilih
        $dailyGrouped = $successfulBookings
            ->groupBy(fn ($b) => $b->booking_date->toDateString())
            ->sortKeys();

        $trendLabels = [];
        $trendRevenue = [];
        foreach ($dailyGrouped as $dateKey => $items) {
            $trendLabels[] = Carbon::parse($dateKey)->translatedFormat('d M');
            $trendRevenue[] = (int) $items->sum('total_amount');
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
