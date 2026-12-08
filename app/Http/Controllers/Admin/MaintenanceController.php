<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreMaintenanceRequest;
use App\Models\Booking;
use App\Models\Court;
use App\Models\Maintenance;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MaintenanceController extends Controller
{
    public function index(Request $request): View
    {
        $courtId = $request->query('court_id');
        $status = $request->query('status');
        $date = $request->query('date');

        $courts = Court::with('courtType')->orderBy('name')->get();

        $maintenances = Maintenance::with(['court.courtType', 'creator'])
            ->when($courtId, fn ($q) => $q->where('court_id', $courtId))
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($date, fn ($q) => $q->whereDate('maintenance_date', $date))
            ->orderByDesc('maintenance_date')
            ->orderBy('start_time')
            ->paginate(12)
            ->withQueryString();

        $upcomingCalendar = Maintenance::with(['court.courtType'])
            ->whereIn('status', Maintenance::BLOCKING_STATUSES)
            ->whereDate('maintenance_date', '>=', now()->toDateString())
            ->orderBy('maintenance_date')
            ->orderBy('start_time')
            ->take(10)
            ->get();

        return view('admin.maintenances.index', compact(
            'maintenances',
            'courts',
            'courtId',
            'status',
            'date',
            'upcomingCalendar'
        ));
    }

    public function store(StoreMaintenanceRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $startTime = $data['start_time'].':00';
        $endTime = $data['end_time'].':00';

        if (in_array($data['status'], Maintenance::BLOCKING_STATUSES, true)) {
            $existingBooking = Booking::query()
                ->where('court_id', $data['court_id'])
                ->whereDate('booking_date', $data['maintenance_date'])
                ->whereIn('status', Booking::BLOCKING_STATUSES)
                ->where('start_time', '<', $endTime)
                ->where('end_time', '>', $startTime)
                ->first();

            if ($existingBooking) {
                return back()->withInput()->withErrors([
                    'start_time' => "Terdapat booking aktif ({$existingBooking->booking_code}) pada jam tersebut. Batalkan booking terlebih dahulu atau pilih jam lain.",
                ]);
            }
        }

        Maintenance::create([
            'court_id' => $data['court_id'],
            'created_by' => $request->user()->id,
            'maintenance_date' => $data['maintenance_date'],
            'start_time' => $startTime,
            'end_time' => $endTime,
            'type' => $data['type'],
            'notes' => $data['notes'] ?? null,
            'status' => $data['status'],
        ]);

        return redirect()->route('admin.maintenances.index')
            ->with('success', 'Jadwal pemeliharaan lapangan berhasil disimpan.');
    }

    public function update(Request $request, Maintenance $maintenance): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:scheduled,in_progress,completed,cancelled'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $maintenance->update($validated);

        return redirect()->route('admin.maintenances.index')
            ->with('success', 'Status jadwal pemeliharaan berhasil diperbarui.');
    }

    public function destroy(Maintenance $maintenance): RedirectResponse
    {
        $maintenance->delete();

        return redirect()->route('admin.maintenances.index')
            ->with('success', 'Jadwal pemeliharaan berhasil dihapus.');
    }
}
