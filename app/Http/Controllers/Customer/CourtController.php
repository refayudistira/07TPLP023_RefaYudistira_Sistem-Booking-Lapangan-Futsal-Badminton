<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Court;
use App\Models\CourtType;
use App\Services\AvailabilityService;
use App\Services\PricingService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourtController extends Controller
{
    public function index(Request $request, PricingService $pricingService): View
    {
        $sportSlug = $request->query('sport');
        $search = $request->query('q');

        $courtTypes = CourtType::where('is_active', true)->get();

        $courts = Court::with(['courtType', 'pricingRules', 'operatingHours'])
            ->active()
            ->when($sportSlug, function ($query) use ($sportSlug) {
                $query->whereHas('courtType', fn ($q) => $q->where('slug', $sportSlug));
            })
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->orderBy('court_type_id')
            ->orderBy('name')
            ->paginate(9)
            ->withQueryString();

        $courts->getCollection()->transform(function (Court $court) use ($pricingService) {
            $court->price_range = $pricingService->getCourtPriceRange($court);
            return $court;
        });

        return view('customer.courts.index', compact('courts', 'courtTypes', 'sportSlug', 'search'));
    }

    public function show(
        Request $request,
        Court $court,
        AvailabilityService $availabilityService,
        PricingService $pricingService
    ): View {
        abort_unless($court->isActive(), 404);

        $selectedDate = $request->query('date', now()->toDateString());
        if (Carbon::parse($selectedDate)->lt(now()->startOfDay())) {
            $selectedDate = now()->toDateString();
        }

        $court->load(['courtType', 'operatingHours', 'pricingRules' => fn ($q) => $q->where('is_active', true)]);
        $court->price_range = $pricingService->getCourtPriceRange($court);

        $schedule = $availabilityService->getDailySchedule($court, $selectedDate);

        return view('customer.courts.show', compact('court', 'selectedDate', 'schedule'));
    }

    public function scheduleBoard(
        Request $request,
        AvailabilityService $availabilityService,
        PricingService $pricingService
    ): View {
        $selectedDate = $request->query('date', now()->toDateString());
        if (Carbon::parse($selectedDate)->lt(now()->startOfDay())) {
            $selectedDate = now()->toDateString();
        }

        $sportSlug = $request->query('sport');
        $courtTypes = CourtType::where('is_active', true)->get();

        $courts = Court::with(['courtType', 'pricingRules', 'operatingHours'])
            ->active()
            ->when($sportSlug, fn ($q) => $q->whereHas('courtType', fn ($sub) => $sub->where('slug', $sportSlug)))
            ->orderBy('court_type_id')
            ->orderBy('name')
            ->get()
            ->map(function (Court $court) use ($selectedDate, $availabilityService, $pricingService) {
                $court->price_range = $pricingService->getCourtPriceRange($court);
                $court->daily_schedule = $availabilityService->getDailySchedule($court, $selectedDate);
                return $court;
            });

        return view('customer.courts.schedule', compact('courts', 'courtTypes', 'selectedDate', 'sportSlug'));
    }

    public function scheduleJson(
        Request $request,
        Court $court,
        AvailabilityService $availabilityService
    ): JsonResponse {
        $request->validate([
            'date' => ['required', 'date'],
        ]);

        $schedule = $availabilityService->getDailySchedule($court, $request->query('date'));

        return response()->json($schedule);
    }
}
