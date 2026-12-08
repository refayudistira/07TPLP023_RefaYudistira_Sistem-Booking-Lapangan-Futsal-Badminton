<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Court;
use App\Models\OperatingHour;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OperatingHourController extends Controller
{
    public function update(Request $request, Court $court): RedirectResponse
    {
        $validated = $request->validate([
            'hours' => ['required', 'array'],
            'hours.*.open_time' => ['required', 'date_format:H:i'],
            'hours.*.close_time' => ['required', 'date_format:H:i'],
            'hours.*.is_closed' => ['nullable', 'boolean'],
        ]);

        foreach ($validated['hours'] as $dayOfWeek => $row) {
            if (! isset($row['is_closed']) && $row['close_time'] <= $row['open_time']) {
                return back()->withErrors([
                    'hours' => 'Jam tutup harus lebih besar dari jam buka pada setiap hari yang beroperasi.',
                ]);
            }

            OperatingHour::updateOrCreate(
                ['court_id' => $court->id, 'day_of_week' => (int) $dayOfWeek],
                [
                    'open_time' => $row['open_time'].':00',
                    'close_time' => $row['close_time'].':00',
                    'is_closed' => (bool) ($row['is_closed'] ?? false),
                ]
            );
        }

        return back()->with('success', "Jam operasional {$court->name} berhasil diperbarui.");
    }
}
