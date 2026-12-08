<?php

namespace App\Http\Controllers;

use App\Models\Court;
use App\Models\CourtType;
use App\Services\PricingService;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(PricingService $pricingService): View
    {
        $courtTypes = CourtType::where('is_active', true)
            ->withCount(['courts' => fn ($q) => $q->active()])
            ->get();

        $featuredCourts = Court::with(['courtType', 'pricingRules'])
            ->active()
            ->orderBy('court_type_id')
            ->take(4)
            ->get()
            ->map(function (Court $court) use ($pricingService) {
                $court->price_range = $pricingService->getCourtPriceRange($court);
                return $court;
            });

        $futsalMin = Court::active()
            ->whereHas('courtType', fn ($q) => $q->where('slug', 'futsal'))
            ->min('base_price');

        $badmintonMin = Court::active()
            ->whereHas('courtType', fn ($q) => $q->where('slug', 'badminton'))
            ->min('base_price');

        return view('landing', compact('courtTypes', 'featuredCourts', 'futsalMin', 'badmintonMin'));
    }
}
