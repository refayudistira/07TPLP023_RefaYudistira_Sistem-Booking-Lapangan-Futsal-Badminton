@extends('layouts.admin')

@section('title', 'Pengaturan Tarif Dinamis — CourtEase')
@section('page_title', 'Manajemen Tarif Dinamis')
@section('page_subtitle', 'Atur tarif berdasarkan lapangan, hari biasa/akhir pekan, dan jam ramai (peak hour)')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    {{-- Form Tambah Aturan Tarif --}}
    <div class="lg:col-span-4">
        <form action="{{ route('admin.pricing.store') }}" method="POST" class="rounded-3xl bg-navy-800 border border-slate-800 p-6 space-y-4 sticky top-24">
            @csrf
            <h2 class="text-base font-extrabold text-white">Tambah Aturan Tarif Baru</h2>

            <div>
                <label class="block text-xs font-bold uppercase text-slate-300 mb-1">Lapangan</label>
                <select name="court_id" required class="w-full px-3.5 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-sm text-white">
                    @foreach($courts as $court)
                        <option value="{{ $court->id }}">{{ $court->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-slate-300 mb-1">Nama Periode Tarif</label>
                <input type="text" name="name" required placeholder="Contoh: Peak Hour Malam"
                       class="w-full px-3.5 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-sm text-white">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-slate-300 mb-1">Kategori Hari</label>
                <select name="day_type" required class="w-full px-3.5 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-sm text-white">
                    <option value="weekday">Hari Biasa (Senin–Jumat)</option>
                    <option value="weekend">Akhir Pekan (Sabtu–Minggu)</option>
                    <option value="all">Setiap Hari</option>
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-300 mb-1">Jam Mulai</label>
                    <input type="time" name="start_time" value="17:00" required class="w-full px-3 py-2 rounded-xl bg-navy-900 border border-slate-700 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-300 mb-1">Jam Selesai</label>
                    <input type="time" name="end_time" value="23:00" required class="w-full px-3 py-2 rounded-xl bg-navy-900 border border-slate-700 text-sm text-white">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-300 mb-1">Tarif / Jam (Rp)</label>
                    <input type="number" name="price_per_hour" value="150000" min="10000" step="1000" required
                           class="w-full px-3 py-2 rounded-xl bg-navy-900 border border-slate-700 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-300 mb-1">Prioritas (1–100)</label>
                    <input type="number" name="priority" value="20" min="1" max="100" required
                           class="w-full px-3 py-2 rounded-xl bg-navy-900 border border-slate-700 text-sm text-white">
                </div>
            </div>

            <label class="inline-flex items-center gap-2 text-xs text-slate-300 cursor-pointer">
                <input type="checkbox" name="is_active" value="1" checked class="rounded bg-navy-900 border-slate-700 text-lime-400">
                Aktifkan aturan tarif ini
            </label>

            <button type="submit" class="w-full py-3 rounded-xl bg-lime-400 text-navy-950 font-extrabold text-sm hover:bg-lime-300 transition">
                Simpan Aturan Tarif
            </button>
        </form>
    </div>

    {{-- Daftar Aturan Tarif --}}
    <div class="lg:col-span-8 space-y-4">
        <form action="{{ route('admin.pricing.index') }}" method="GET" class="rounded-2xl bg-navy-800 border border-slate-800 p-4 flex flex-wrap gap-2.5">
            <select name="court_id" class="px-3.5 py-2 rounded-xl bg-navy-900 border border-slate-700 text-xs text-white">
                <option value="">Semua Lapangan</option>
                @foreach($courts as $court)
                    <option value="{{ $court->id }}" @selected((string)$courtId === (string)$court->id)>{{ $court->name }}</option>
                @endforeach
            </select>
            <select name="day_type" class="px-3.5 py-2 rounded-xl bg-navy-900 border border-slate-700 text-xs text-white">
                <option value="">Semua Kategori Hari</option>
                <option value="weekday" @selected($dayType === 'weekday')>Weekday</option>
                <option value="weekend" @selected($dayType === 'weekend')>Weekend</option>
                <option value="all" @selected($dayType === 'all')>Setiap Hari</option>
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-lime-400 text-navy-950 text-xs font-extrabold">Filter</button>
        </form>

        <div class="rounded-3xl bg-navy-800 border border-slate-800 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-navy-950 uppercase text-slate-400 border-b border-slate-800">
                        <tr>
                            <th class="px-5 py-4">Lapangan</th>
                            <th class="px-5 py-4">Nama Aturan</th>
                            <th class="px-5 py-4">Hari & Jam</th>
                            <th class="px-5 py-4">Tarif/Jam</th>
                            <th class="px-5 py-4">Prioritas</th>
                            <th class="px-5 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/80">
                        @forelse($rules as $rule)
                            <tr class="hover:bg-white/[0.02]">
                                <td class="px-5 py-4 font-bold text-white">{{ $rule->court->name }}</td>
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-slate-200">{{ $rule->name }}</p>
                                    <span class="text-[10px] {{ $rule->is_active ? 'text-lime-400' : 'text-slate-500' }}">{{ $rule->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                </td>
                                <td class="px-5 py-4 text-slate-300">
                                    <p>{{ $rule->dayTypeLabel() }}</p>
                                    <p class="text-slate-400">{{ substr($rule->start_time, 0, 5) }} – {{ substr($rule->end_time, 0, 5) }}</p>
                                </td>
                                <td class="px-5 py-4 font-extrabold text-lime-400">Rp{{ number_format($rule->price_per_hour, 0, ',', '.') }}</td>
                                <td class="px-5 py-4 font-mono text-slate-300">{{ $rule->priority }}</td>
                                <td class="px-5 py-4 text-right space-x-1.5 whitespace-nowrap">
                                    <button type="button" onclick="openEditRuleModal(@js($rule))"
                                            class="px-2.5 py-1.5 rounded-lg bg-navy-900 border border-slate-700 text-slate-200 font-bold hover:border-lime-400">
                                        Edit
                                    </button>
                                    <form action="{{ route('admin.pricing.destroy', $rule) }}" method="POST" class="inline" id="del-rule-{{ $rule->id }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="confirmAction('del-rule-{{ $rule->id }}', 'Hapus Aturan Tarif?', 'Aturan tarif {{ $rule->name }} akan dihapus.', 'Hapus')"
                                                class="px-2.5 py-1.5 rounded-lg bg-rose-500/15 text-rose-400 font-bold hover:bg-rose-500 hover:text-white">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-5 py-10 text-center text-slate-400">Belum ada aturan tarif dinamis.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>{{ $rules->links() }}</div>
    </div>
</div>

{{-- Edit Pricing Rule Modal --}}
<div id="editRuleModal" class="fixed inset-0 z-50 bg-black/70 hidden items-center justify-center p-4">
    <div class="w-full max-w-md rounded-3xl bg-navy-800 border border-slate-700 p-6 space-y-4">
        <div class="flex items-center justify-between">
            <h3 class="text-base font-extrabold text-white">Edit Aturan Tarif</h3>
            <button type="button" onclick="closeEditRuleModal()" class="text-slate-400 hover:text-white"><i data-lucide="x" class="w-5 h-5"></i></button>
        </div>
        <form id="editRuleForm" method="POST" class="space-y-3.5 text-sm">
            @csrf
            @method('PUT')
            <input type="hidden" name="court_id" id="edit_court_id">
            <div>
                <label class="block text-xs font-bold uppercase text-slate-300 mb-1">Nama Tarif</label>
                <input type="text" name="name" id="edit_name" required class="w-full px-3.5 py-2 rounded-xl bg-navy-900 border border-slate-700 text-white">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-300 mb-1">Kategori Hari</label>
                <select name="day_type" id="edit_day_type" required class="w-full px-3.5 py-2 rounded-xl bg-navy-900 border border-slate-700 text-white">
                    <option value="weekday">Hari Biasa</option>
                    <option value="weekend">Akhir Pekan</option>
                    <option value="all">Setiap Hari</option>
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-300 mb-1">Jam Mulai</label>
                    <input type="time" name="start_time" id="edit_start_time" required class="w-full px-3 py-2 rounded-xl bg-navy-900 border border-slate-700 text-white">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-300 mb-1">Jam Selesai</label>
                    <input type="time" name="end_time" id="edit_end_time" required class="w-full px-3 py-2 rounded-xl bg-navy-900 border border-slate-700 text-white">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-300 mb-1">Tarif/Jam (Rp)</label>
                    <input type="number" name="price_per_hour" id="edit_price" min="10000" step="1000" required class="w-full px-3 py-2 rounded-xl bg-navy-900 border border-slate-700 text-white">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-300 mb-1">Prioritas</label>
                    <input type="number" name="priority" id="edit_priority" min="1" max="100" required class="w-full px-3 py-2 rounded-xl bg-navy-900 border border-slate-700 text-white">
                </div>
            </div>
            <label class="inline-flex items-center gap-2 text-xs text-slate-300">
                <input type="checkbox" name="is_active" id="edit_is_active" value="1" class="rounded bg-navy-900 border-slate-700 text-lime-400">
                Aturan Aktif
            </label>
            <button type="submit" class="w-full py-3 rounded-xl bg-lime-400 text-navy-950 font-extrabold">Perbarui Tarif</button>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openEditRuleModal(rule) {
        const modal = document.getElementById('editRuleModal');
        document.getElementById('editRuleForm').action = `/admin/pricing/${rule.id}`;
        document.getElementById('edit_court_id').value = rule.court_id;
        document.getElementById('edit_name').value = rule.name;
        document.getElementById('edit_day_type').value = rule.day_type;
        document.getElementById('edit_start_time').value = rule.start_time.substring(0, 5);
        document.getElementById('edit_end_time').value = rule.end_time.substring(0, 5);
        document.getElementById('edit_price').value = rule.price_per_hour;
        document.getElementById('edit_priority').value = rule.priority;
        document.getElementById('edit_is_active').checked = Boolean(rule.is_active);
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }
    function closeEditRuleModal() {
        const modal = document.getElementById('editRuleModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endpush
@endsection
