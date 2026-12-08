@extends('layouts.admin')

@section('title', 'Pemeliharaan Lapangan — CourtEase')
@section('page_title', 'Jadwal Pemeliharaan Lapangan')
@section('page_subtitle', 'Blokir slot lapangan untuk perbaikan agar tidak dipesan pelanggan')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-4 space-y-6">
        <form action="{{ route('admin.maintenances.store') }}" method="POST" class="rounded-3xl bg-navy-800 border border-slate-800 p-6 space-y-4">
            @csrf
            <h2 class="text-base font-extrabold text-white">Jadwalkan Pemeliharaan Baru</h2>

            <div>
                <label class="block text-xs font-bold uppercase text-slate-300 mb-1">Lapangan</label>
                <select name="court_id" required class="w-full px-3.5 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-sm text-white">
                    @foreach($courts as $court)
                        <option value="{{ $court->id }}" @selected(old('court_id') == $court->id)>{{ $court->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-slate-300 mb-1">Tanggal Pemeliharaan</label>
                <input type="date" name="maintenance_date" value="{{ old('maintenance_date', now()->toDateString()) }}" required
                       class="w-full px-3.5 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-sm text-white">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-300 mb-1">Jam Mulai</label>
                    <input type="time" name="start_time" value="{{ old('start_time', '10:00') }}" required class="w-full px-3 py-2 rounded-xl bg-navy-900 border border-slate-700 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-300 mb-1">Jam Selesai</label>
                    <input type="time" name="end_time" value="{{ old('end_time', '13:00') }}" required class="w-full px-3 py-2 rounded-xl bg-navy-900 border border-slate-700 text-sm text-white">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-slate-300 mb-1">Jenis Pemeliharaan</label>
                <input type="text" name="type" value="{{ old('type') }}" required placeholder="Contoh: Perbaikan Lantai Vinyl / Lampu"
                       class="w-full px-3.5 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-sm text-white">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-slate-300 mb-1">Status Awal</label>
                <select name="status" required class="w-full px-3.5 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-sm text-white">
                    <option value="scheduled">Terjadwal</option>
                    <option value="in_progress">Sedang Berlangsung</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-slate-300 mb-1">Keterangan Tambahan</label>
                <textarea name="notes" rows="2" class="w-full px-3.5 py-2 rounded-xl bg-navy-900 border border-slate-700 text-sm text-white">{{ old('notes') }}</textarea>
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-lime-400 text-navy-950 font-extrabold text-sm hover:bg-lime-300 transition">
                Simpan Jadwal Pemeliharaan
            </button>
        </form>

        {{-- Kalender Agenda Pemeliharaan Mendatang --}}
        <div class="rounded-3xl bg-navy-800 border border-slate-800 p-6 space-y-3">
            <h3 class="text-sm font-extrabold text-amber-400 uppercase tracking-wider flex items-center gap-2">
                <i data-lucide="calendar-clock" class="w-4 h-4"></i> Kalender Pemeliharaan Aktif
            </h3>
            @forelse($upcomingCalendar as $cal)
                <div class="p-3 rounded-2xl bg-navy-900 border border-amber-500/25 text-xs">
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-white">{{ $cal->court->name }}</span>
                        <span class="text-amber-400 font-bold">{{ $cal->maintenance_date->translatedFormat('d M') }}</span>
                    </div>
                    <p class="text-slate-400 mt-0.5">{{ substr($cal->start_time, 0, 5) }}–{{ substr($cal->end_time, 0, 5) }} • {{ $cal->type }}</p>
                </div>
            @empty
                <p class="text-xs text-slate-400">Tidak ada pemeliharaan terjadwal mendatang.</p>
            @endforelse
        </div>
    </div>

    <div class="lg:col-span-8 space-y-4">
        <form action="{{ route('admin.maintenances.index') }}" method="GET" class="rounded-2xl bg-navy-800 border border-slate-800 p-4 flex flex-wrap gap-2.5">
            <select name="court_id" class="px-3.5 py-2 rounded-xl bg-navy-900 border border-slate-700 text-xs text-white">
                <option value="">Semua Lapangan</option>
                @foreach($courts as $court)
                    <option value="{{ $court->id }}" @selected((string)$courtId === (string)$court->id)>{{ $court->name }}</option>
                @endforeach
            </select>
            <input type="date" name="date" value="{{ $date }}" class="px-3.5 py-2 rounded-xl bg-navy-900 border border-slate-700 text-xs text-white">
            <select name="status" class="px-3.5 py-2 rounded-xl bg-navy-900 border border-slate-700 text-xs text-white">
                <option value="">Semua Status</option>
                <option value="scheduled" @selected($status === 'scheduled')>Terjadwal</option>
                <option value="in_progress" @selected($status === 'in_progress')>Sedang Berlangsung</option>
                <option value="completed" @selected($status === 'completed')>Selesai</option>
                <option value="cancelled" @selected($status === 'cancelled')>Dibatalkan</option>
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-lime-400 text-navy-950 text-xs font-extrabold">Filter</button>
        </form>

        <div class="rounded-3xl bg-navy-800 border border-slate-800 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-navy-950 uppercase text-slate-400 border-b border-slate-800">
                        <tr>
                            <th class="px-5 py-4">Lapangan</th>
                            <th class="px-5 py-4">Tanggal & Jam</th>
                            <th class="px-5 py-4">Jenis & Catatan</th>
                            <th class="px-5 py-4">Status</th>
                            <th class="px-5 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/80">
                        @forelse($maintenances as $item)
                            <tr class="hover:bg-white/[0.02]">
                                <td class="px-5 py-4 font-bold text-white">{{ $item->court->name }}</td>
                                <td class="px-5 py-4 text-slate-300">
                                    <p class="font-semibold">{{ $item->maintenance_date->translatedFormat('d M Y') }}</p>
                                    <p class="text-slate-400">{{ substr($item->start_time, 0, 5) }} – {{ substr($item->end_time, 0, 5) }}</p>
                                </td>
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-amber-300">{{ $item->type }}</p>
                                    <p class="text-slate-400">{{ $item->notes ?? '-' }}</p>
                                </td>
                                <td class="px-5 py-4">
                                    <form action="{{ route('admin.maintenances.update', $item) }}" method="POST" class="flex items-center gap-1.5">
                                        @csrf
                                        @method('PUT')
                                        <select name="status" onchange="this.form.submit()" class="px-2.5 py-1 rounded-lg bg-navy-900 border border-slate-700 text-white text-[11px]">
                                            <option value="scheduled" @selected($item->status === 'scheduled')>Terjadwal</option>
                                            <option value="in_progress" @selected($item->status === 'in_progress')>Berlangsung</option>
                                            <option value="completed" @selected($item->status === 'completed')>Selesai</option>
                                            <option value="cancelled" @selected($item->status === 'cancelled')>Dibatalkan</option>
                                        </select>
                                    </form>
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <form action="{{ route('admin.maintenances.destroy', $item) }}" method="POST" id="del-mnt-{{ $item->id }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="confirmAction('del-mnt-{{ $item->id }}', 'Hapus Jadwal?', 'Jadwal pemeliharaan akan dihapus permanen.', 'Hapus')"
                                                class="px-2.5 py-1.5 rounded-lg bg-rose-500/15 text-rose-400 font-bold hover:bg-rose-500 hover:text-white">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-10 text-center text-slate-400">Belum ada data pemeliharaan lapangan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>{{ $maintenances->links() }}</div>
    </div>
</div>
@endsection
