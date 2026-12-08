@extends('layouts.admin')

@section('title', 'Manajemen Lapangan — CourtEase')
@section('page_title', 'Manajemen Lapangan & Kategori')
@section('page_subtitle', 'Kelola daftar lapangan futsal, badminton, fasilitas, dan jam operasional')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <form action="{{ route('admin.courts.index') }}" method="GET" class="flex flex-wrap gap-2.5 items-center">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama lapangan..."
                   class="px-3.5 py-2 rounded-xl bg-navy-800 border border-slate-700 text-sm text-white focus:outline-none focus:border-lime-400">
            <select name="court_type_id" class="px-3.5 py-2 rounded-xl bg-navy-800 border border-slate-700 text-sm text-white focus:outline-none focus:border-lime-400">
                <option value="">Semua Olahraga</option>
                @foreach($courtTypes as $type)
                    <option value="{{ $type->id }}" @selected((string)$sportId === (string)$type->id)>{{ $type->name }}</option>
                @endforeach
            </select>
            <select name="status" class="px-3.5 py-2 rounded-xl bg-navy-800 border border-slate-700 text-sm text-white focus:outline-none focus:border-lime-400">
                <option value="">Semua Status</option>
                <option value="active" @selected($status === 'active')>Aktif</option>
                <option value="inactive" @selected($status === 'inactive')>Nonaktif</option>
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-navy-800 border border-slate-700 text-sm font-bold text-white hover:border-lime-400">Filter</button>
        </form>

        <a href="{{ route('admin.courts.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-lime-400 text-navy-950 font-extrabold text-sm hover:bg-lime-300 transition self-start">
            <i data-lucide="plus" class="w-4 h-4"></i> Tambah Lapangan
        </a>
    </div>

    {{-- Court Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
        @forelse($courts as $court)
            <div class="rounded-3xl bg-navy-800 border border-slate-800 overflow-hidden flex flex-col">
                <div class="relative aspect-[16/9] bg-navy-950">
                    <img src="{{ $court->image_url }}" alt="{{ $court->name }}" class="w-full h-full object-cover">
                    <div class="absolute top-3 left-3 flex gap-2">
                        <span class="px-2.5 py-1 rounded-lg bg-navy-950/85 text-xs font-bold text-lime-400 border border-slate-700">{{ $court->courtType->name }}</span>
                        <span class="px-2.5 py-1 rounded-lg text-xs font-bold {{ $court->isActive() ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/40' : 'bg-rose-500/20 text-rose-300 border border-rose-500/40' }}">
                            {{ $court->isActive() ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>
                </div>
                <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                    <div>
                        <h3 class="text-lg font-extrabold text-white">{{ $court->name }}</h3>
                        <p class="text-xs text-slate-400 mt-1 line-clamp-2">{{ $court->description }}</p>
                        <div class="mt-3 grid grid-cols-3 gap-2 text-center text-[11px]">
                            <div class="p-2 rounded-xl bg-navy-900 border border-slate-800">
                                <span class="text-slate-400 block">Tarif Dasar</span>
                                <span class="font-bold text-lime-400">Rp{{ number_format($court->base_price / 1000, 0) }}rb</span>
                            </div>
                            <div class="p-2 rounded-xl bg-navy-900 border border-slate-800">
                                <span class="text-slate-400 block">Booking</span>
                                <span class="font-bold text-white">{{ $court->bookings_count }}</span>
                            </div>
                            <div class="p-2 rounded-xl bg-navy-900 border border-slate-800">
                                <span class="text-slate-400 block">Aturan Tarif</span>
                                <span class="font-bold text-white">{{ $court->pricing_rules_count }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-800 flex items-center justify-between gap-2">
                        <a href="{{ route('admin.courts.edit', $court) }}" class="flex-1 text-center px-3.5 py-2 rounded-xl bg-navy-900 border border-slate-700 text-xs font-bold text-white hover:border-lime-400 transition">
                            Edit & Jam Operasional
                        </a>
                        <form action="{{ route('admin.courts.destroy', $court) }}" method="POST" id="del-court-{{ $court->id }}">
                            @csrf
                            @method('DELETE')
                            <button type="button" onclick="confirmAction('del-court-{{ $court->id }}', 'Hapus Lapangan?', 'Data lapangan {{ $court->name }} akan dihapus permanen.', 'Ya, Hapus')"
                                    class="px-3 py-2 rounded-xl bg-rose-500/15 border border-rose-500/30 text-rose-400 text-xs font-bold hover:bg-rose-500 hover:text-white transition">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full rounded-3xl bg-navy-800 border border-dashed border-slate-700 p-12 text-center text-slate-400">
                Belum ada data lapangan yang sesuai filter.
            </div>
        @endforelse
    </div>

    <div>{{ $courts->links() }}</div>

    {{-- Kategori Olahraga Section --}}
    <div class="rounded-3xl bg-navy-800 border border-slate-800 p-6 space-y-4">
        <h2 class="text-base font-extrabold text-white">Kelola Kategori Olahraga</h2>
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-5">
                <form action="{{ route('admin.court-types.store') }}" method="POST" class="space-y-3 bg-navy-900 border border-slate-800 p-4 rounded-2xl">
                    @csrf
                    <p class="text-xs font-bold uppercase text-lime-400">Tambah Kategori Baru</p>
                    <input type="text" name="name" required placeholder="Nama Olahraga (misal: Basket)"
                           class="w-full px-3.5 py-2 rounded-xl bg-navy-800 border border-slate-700 text-sm text-white">
                    <input type="text" name="description" placeholder="Deskripsi singkat kategori..."
                           class="w-full px-3.5 py-2 rounded-xl bg-navy-800 border border-slate-700 text-sm text-white">
                    <button type="submit" class="px-4 py-2 rounded-xl bg-lime-400 text-navy-950 text-xs font-extrabold">Simpan Kategori</button>
                </form>
            </div>
            <div class="lg:col-span-7 space-y-2.5">
                @foreach($courtTypes as $type)
                    <div class="flex items-center justify-between gap-3 p-3.5 rounded-2xl bg-navy-900 border border-slate-800">
                        <div>
                            <p class="text-sm font-bold text-white">{{ $type->name }}</p>
                            <p class="text-xs text-slate-400">{{ $type->description }}</p>
                        </div>
                        <form action="{{ route('admin.court-types.destroy', $type) }}" method="POST" id="del-type-{{ $type->id }}">
                            @csrf
                            @method('DELETE')
                            <button type="button" onclick="confirmAction('del-type-{{ $type->id }}', 'Hapus Kategori?', 'Kategori {{ $type->name }} akan dihapus.', 'Hapus')"
                                    class="px-3 py-1.5 rounded-xl bg-rose-500/15 text-rose-400 text-xs font-bold hover:bg-rose-500 hover:text-white transition">
                                Hapus
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
