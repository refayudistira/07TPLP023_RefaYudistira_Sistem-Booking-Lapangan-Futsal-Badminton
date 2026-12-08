<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Court;
use App\Models\CourtType;
use App\Services\AvailabilityService;
use App\Services\PricingService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(
        Request $request,
        AvailabilityService $availabilityService,
        PricingService $pricingService
    ): View {
        $availabilityService->expireOverdueBookings();

        $user = $request->user();

        $activeBookings = Booking::with(['court.courtType', 'latestPayment'])
            ->where('user_id', $user->id)
            ->whereIn('status', Booking::BLOCKING_STATUSES)
            ->orderBy('booking_date')
            ->orderBy('start_time')
            ->take(5)
            ->get();

        $stats = [
            'active_count' => Booking::where('user_id', $user->id)->whereIn('status', Booking::BLOCKING_STATUSES)->count(),
            'completed_count' => Booking::where('user_id', $user->id)->where('status', Booking::STATUS_COMPLETED)->count(),
            'pending_payment_count' => Booking::where('user_id', $user->id)->where('status', Booking::STATUS_PENDING_PAYMENT)->count(),
        ];

        $courtTypes = CourtType::where('is_active', true)->get();

        $recommendedCourts = Court::with(['courtType', 'pricingRules'])
            ->active()
            ->take(4)
            ->get()
            ->map(function (Court $court) use ($pricingService) {
                $court->price_range = $pricingService->getCourtPriceRange($court);
                return $court;
            });

        return view('customer.home', compact('user', 'activeBookings', 'stats', 'courtTypes', 'recommendedCourts'));
    }
}
