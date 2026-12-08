<?php

namespace App\Services;

use App\Models\Court;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class PricingService
{
    /**
     * Tentukan tarif yang berlaku untuk 1 slot jam tertentu pada lapangan dan tanggal.
     */
    public function calculateSlotPrice(Court $court, Carbon $date, string $slotStart, ?Collection $preloadedRules = null): array
    {
        $rules = $preloadedRules ?? $court->pricingRules()->where('is_active', true)->get();
        $dayType = $date->isWeekend() ? 'weekend' : 'weekday';
        $normalizedStart = strlen($slotStart) === 5 ? $slotStart.':00' : $slotStart;

        $matchedRule = $rules
            ->filter(function ($rule) use ($dayType, $normalizedStart) {
                if (! $rule->is_active) {
                    return false;
                }

                $matchesDay = $rule->day_type === 'all' || $rule->day_type === $dayType;
                if (! $matchesDay) {
                    return false;
                }

                return $rule->start_time <= $normalizedStart && $rule->end_time > $normalizedStart;
            })
            ->sortByDesc('priority')
            ->first();

        if ($matchedRule) {
            return [
                'rule_name' => $matchedRule->name,
                'price_per_hour' => (int) $matchedRule->price_per_hour,
            ];
        }

        return [
            'rule_name' => 'Tarif Dasar Lapangan',
            'price_per_hour' => (int) $court->base_price,
        ];
    }

    /**
     * Hitung rincian tarif per jam untuk rentang waktu mulai - selesai.
     *
     * @return array{slots: array<int, array<string, mixed>>, duration_hours: int, subtotal: int, total_amount: int}
     */
    public function calculateRangeBreakdown(Court $court, string $date, string $startTime, string $endTime): array
    {
        $carbonDate = Carbon::parse($date);
        $cursor = Carbon::createFromFormat('H:i', substr($startTime, 0, 5));
        $end = Carbon::createFromFormat('H:i', substr($endTime, 0, 5));

        $rules = $court->pricingRules()->where('is_active', true)->get();
        $slots = [];
        $subtotal = 0;

        while ($cursor->lt($end)) {
            $slotStart = $cursor->format('H:i:00');
            $next = $cursor->copy()->addHour();
            $slotEnd = $next->format('H:i:00');

            $priceInfo = $this->calculateSlotPrice($court, $carbonDate, $slotStart, $rules);

            $slots[] = [
                'slot_start' => $slotStart,
                'slot_end' => $slotEnd,
                'label' => substr($slotStart, 0, 5).' – '.substr($slotEnd, 0, 5),
                'rule_name' => $priceInfo['rule_name'],
                'price_per_hour' => $priceInfo['price_per_hour'],
            ];

            $subtotal += $priceInfo['price_per_hour'];
            $cursor = $next;
        }

        return [
            'slots' => $slots,
            'duration_hours' => count($slots),
            'subtotal' => $subtotal,
            'total_amount' => $subtotal,
        ];
    }

    /**
     * Ambil rentang harga minimum dan maksimum lapangan untuk tampilan katalog.
     *
     * @return array{min_price: int, max_price: int}
     */
    public function getCourtPriceRange(Court $court): array
    {
        $activePrices = $court->pricingRules
            ->where('is_active', true)
            ->pluck('price_per_hour')
            ->push($court->base_price)
            ->map(fn ($p) => (int) $p);

        return [
            'min_price' => $activePrices->min() ?? (int) $court->base_price,
            'max_price' => $activePrices->max() ?? (int) $court->base_price,
        ];
    }
}
