<?php

namespace App\Http\Controllers;

use App\Models\Court;
use App\Models\CourtType;
use App\Services\PricingService;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(PricingService $pricingService): View
    {
        $courtTypes = CourtType::where('is_active', true)
            ->withCount(['courts' => fn ($query) => $query->active()])
            ->get();

        $featuredCourts = Court::with(['courtType', 'pricingRules' => fn ($query) => $query->where('is_active', true)])
            ->active()
            ->orderBy('court_type_id')
            ->take(4)
            ->get()
            ->map(function (Court $court) use ($pricingService) {
                $court->price_range = $pricingService->getCourtPriceRange($court);

                return $court;
            });

        $pricingCards = $courtTypes->map(function (CourtType $type) use ($pricingService) {
            $courts = Court::query()
                ->with(['pricingRules' => fn ($query) => $query->where('is_active', true)])
                ->active()
                ->where('court_type_id', $type->id)
                ->get();

            $ranges = $courts->map(fn (Court $court) => $pricingService->getCourtPriceRange($court));
            $priceRange = [
                'min_price' => $ranges->min('min_price'),
                'max_price' => $ranges->max('max_price'),
            ];

            $ruleRows = $courts->flatMap(function (Court $court) {
                return $court->pricingRules->where('is_active', true)->map(fn ($rule) => [
                    'name' => $rule->name,
                    'day_type' => $rule->day_type,
                    'day_label' => $rule->dayTypeLabel(),
                    'start_time' => substr($rule->start_time, 0, 5),
                    'end_time' => substr($rule->end_time, 0, 5),
                    'price_per_hour' => (int) $rule->price_per_hour,
                ]);
            });

            $groupedRules = $ruleRows
                ->groupBy(fn (array $rule) => implode('|', [
                    $rule['name'], $rule['day_type'], $rule['start_time'], $rule['end_time'],
                ]))
                ->map(function (Collection $items) {
                    $first = $items->first();
                    $prices = $items->pluck('price_per_hour');

                    return [
                        'name' => $first['name'],
                        'day_label' => $first['day_label'],
                        'period' => $first['start_time'].'–'.$first['end_time'],
                        'min_price' => (int) $prices->min(),
                        'max_price' => (int) $prices->max(),
                        'court_count' => $items->count(),
                    ];
                })
                ->sortBy(fn (array $rule) => $rule['day_label'].' '.$rule['period'])
                ->values();

            $basePrices = $courts->pluck('base_price')->map(fn ($price) => (int) $price);
            $baseRow = $basePrices->isNotEmpty() ? [[
                'name' => 'Tarif Dasar',
                'day_label' => 'Setiap hari (di luar aturan khusus)',
                'period' => 'Mengikuti jam operasional',
                'min_price' => (int) $basePrices->min(),
                'max_price' => (int) $basePrices->max(),
                'court_count' => $courts->count(),
            ]] : [];

            return [
                'type' => $type,
                'price_range' => $priceRange,
                'rules' => collect($baseRow)->concat($groupedRules)->values(),
                'has_courts' => $courts->isNotEmpty(),
            ];
        });

        $priceRangeByType = $pricingCards->mapWithKeys(
            fn (array $card) => [$card['type']->slug => $card['price_range']]
        );

        return view('landing', compact('courtTypes', 'featuredCourts', 'priceRangeByType', 'pricingCards'));
    }
}
