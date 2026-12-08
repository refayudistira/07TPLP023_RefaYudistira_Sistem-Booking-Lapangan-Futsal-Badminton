<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCourtRequest;
use App\Http\Requests\Admin\UpdateCourtRequest;
use App\Models\Court;
use App\Models\CourtType;
use App\Models\OperatingHour;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CourtController extends Controller
{
    public function index(Request $request): View
    {
        $sportId = $request->query('court_type_id');
        $status = $request->query('status');
        $search = $request->query('q');

        $courtTypes = CourtType::orderBy('name')->get();

        $courts = Court::with(['courtType'])
            ->withCount(['bookings', 'pricingRules', 'maintenances'])
            ->when($sportId, fn ($q) => $q->where('court_type_id', $sportId))
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($search, fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->orderBy('court_type_id')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.courts.index', compact('courts', 'courtTypes', 'sportId', 'status', 'search'));
    }

    public function create(): View
    {
        $courtTypes = CourtType::where('is_active', true)->orderBy('name')->get();

        return view('admin.courts.create', compact('courtTypes'));
    }

    public function store(StoreCourtRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $courtType = CourtType::findOrFail($validated['court_type_id']);
        $defaultSvg = $courtType->slug === 'badminton'
            ? 'images/courts/badminton-carpet.svg'
            : 'images/courts/futsal-pro.svg';

        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('courts', 'public')
            : $defaultSvg;

        $facilities = $this->parseFacilities($validated['facilities_text'] ?? '');

        DB::transaction(function () use ($validated, $imagePath, $facilities) {
            $court = Court::create([
                'court_type_id' => $validated['court_type_id'],
                'name' => $validated['name'],
                'slug' => $this->generateUniqueSlug($validated['name']),
                'description' => $validated['description'],
                'image_path' => $imagePath,
                'facilities' => $facilities,
                'surface_type' => $validated['surface_type'] ?? null,
                'capacity' => $validated['capacity'] ?? null,
                'base_price' => $validated['base_price'],
                'status' => $validated['status'],
            ]);

            for ($day = 0; $day <= 6; $day++) {
                OperatingHour::create([
                    'court_id' => $court->id,
                    'day_of_week' => $day,
                    'open_time' => '07:00:00',
                    'close_time' => '23:00:00',
                    'is_closed' => false,
                ]);
            }
        });

        return redirect()->route('admin.courts.index')
            ->with('success', 'Lapangan baru berhasil ditambahkan beserta jadwal operasional default (07:00–23:00).');
    }

    public function edit(Court $court): View
    {
        $court->load(['courtType', 'operatingHours']);
        $courtTypes = CourtType::orderBy('name')->get();

        return view('admin.courts.edit', compact('court', 'courtTypes'));
    }

    public function update(UpdateCourtRequest $request, Court $court): RedirectResponse
    {
        $validated = $request->validated();
        $imagePath = $court->image_path;

        if ($request->hasFile('image')) {
            if ($imagePath && ! Str::startsWith($imagePath, 'images/')) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $request->file('image')->store('courts', 'public');
        }

        $facilities = $this->parseFacilities($validated['facilities_text'] ?? '');

        $court->update([
            'court_type_id' => $validated['court_type_id'],
            'name' => $validated['name'],
            'slug' => $court->name === $validated['name'] ? $court->slug : $this->generateUniqueSlug($validated['name'], $court->id),
            'description' => $validated['description'],
            'image_path' => $imagePath,
            'facilities' => $facilities,
            'surface_type' => $validated['surface_type'] ?? null,
            'capacity' => $validated['capacity'] ?? null,
            'base_price' => $validated['base_price'],
            'status' => $validated['status'],
        ]);

        return redirect()->route('admin.courts.index')
            ->with('success', "Data lapangan {$court->name} berhasil diperbarui.");
    }

    public function destroy(Court $court): RedirectResponse
    {
        if ($court->bookings()->exists()) {
            return back()->withErrors([
                'court' => 'Lapangan tidak dapat dihapus karena memiliki riwayat booking. Ubah status menjadi Nonaktif jika ingin menutup lapangan.',
            ]);
        }

        if ($court->image_path && ! Str::startsWith($court->image_path, 'images/')) {
            Storage::disk('public')->delete($court->image_path);
        }

        $court->delete();

        return redirect()->route('admin.courts.index')
            ->with('success', 'Lapangan berhasil dihapus.');
    }

    protected function parseFacilities(string $raw): array
    {
        return collect(preg_split('/[\r\n,]+/', $raw))
            ->map(fn ($item) => trim($item))
            ->filter()
            ->values()
            ->all();
    }

    protected function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $counter = 1;

        while (
            Court::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
