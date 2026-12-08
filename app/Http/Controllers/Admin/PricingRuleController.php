<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePricingRuleRequest;
use App\Models\Court;
use App\Models\PricingRule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PricingRuleController extends Controller
{
    public function index(Request $request): View
    {
        $courtId = $request->query('court_id');
        $dayType = $request->query('day_type');

        $courts = Court::with('courtType')->orderBy('court_type_id')->orderBy('name')->get();

        $rules = PricingRule::with(['court.courtType'])
            ->when($courtId, fn ($q) => $q->where('court_id', $courtId))
            ->when($dayType, fn ($q) => $q->where('day_type', $dayType))
            ->orderBy('court_id')
            ->orderByDesc('priority')
            ->orderBy('start_time')
            ->paginate(15)
            ->withQueryString();

        return view('admin.pricing.index', compact('rules', 'courts', 'courtId', 'dayType'));
    }

    public function store(StorePricingRuleRequest $request): RedirectResponse
    {
        $data = $request->validated();

        PricingRule::create([
            'court_id' => $data['court_id'],
            'name' => $data['name'],
            'day_type' => $data['day_type'],
            'start_time' => $data['start_time'].':00',
            'end_time' => $data['end_time'].':00',
            'price_per_hour' => $data['price_per_hour'],
            'priority' => $data['priority'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.pricing.index')
            ->with('success', 'Aturan tarif dinamis berhasil ditambahkan.');
    }

    public function update(StorePricingRuleRequest $request, PricingRule $pricingRule): RedirectResponse
    {
        $data = $request->validated();

        $pricingRule->update([
            'court_id' => $data['court_id'],
            'name' => $data['name'],
            'day_type' => $data['day_type'],
            'start_time' => $data['start_time'].':00',
            'end_time' => $data['end_time'].':00',
            'price_per_hour' => $data['price_per_hour'],
            'priority' => $data['priority'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.pricing.index')
            ->with('success', 'Aturan tarif dinamis berhasil diperbarui.');
    }

    public function destroy(PricingRule $pricingRule): RedirectResponse
    {
        $pricingRule->delete();

        return redirect()->route('admin.pricing.index')
            ->with('success', 'Aturan tarif dinamis berhasil dihapus.');
    }
}
