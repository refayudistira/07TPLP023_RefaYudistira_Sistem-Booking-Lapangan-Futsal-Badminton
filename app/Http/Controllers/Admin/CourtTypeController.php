<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CourtType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CourtTypeController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:60', 'unique:court_types,name'],
            'description' => ['nullable', 'string', 'max:300'],
        ]);

        CourtType::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
            'icon' => 'activity',
            'is_active' => true,
        ]);

        return back()->with('success', 'Kategori olahraga berhasil ditambahkan.');
    }

    public function update(Request $request, CourtType $courtType): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:60', 'unique:court_types,name,'.$courtType->id],
            'description' => ['nullable', 'string', 'max:300'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $courtType->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Kategori olahraga berhasil diperbarui.');
    }

    public function destroy(CourtType $courtType): RedirectResponse
    {
        if ($courtType->courts()->exists()) {
            return back()->withErrors([
                'court_type' => 'Kategori tidak dapat dihapus karena masih digunakan oleh data lapangan.',
            ]);
        }

        $courtType->delete();

        return back()->with('success', 'Kategori olahraga berhasil dihapus.');
    }
}
