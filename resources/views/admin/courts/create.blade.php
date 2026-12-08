@extends('layouts.admin')

@section('title', 'Tambah Lapangan — CourtEase')
@section('page_title', 'Tambah Lapangan Baru')
@section('page_subtitle', 'Lengkapi profil lapangan, tarif dasar, fasilitas, dan foto arena')

@section('content')
<div class="max-w-3xl">
    <form action="{{ route('admin.courts.store') }}" method="POST" enctype="multipart/form-data" class="rounded-3xl bg-navy-800 border border-slate-800 p-6 sm:p-8 space-y-5">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold uppercase text-slate-300 mb-1.5">Jenis Olahraga</label>
                <select name="court_type_id" required class="w-full px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-sm text-white">
                    @foreach($courtTypes as $type)
                        <option value="{{ $type->id }}" @selected(old('court_type_id') == $type->id)>{{ $type->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-300 mb-1.5">Status Lapangan</label>
                <select name="status" required class="w-full px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-sm text-white">
                    <option value="active" @selected(old('status', 'active') === 'active')>Aktif</option>
                    <option value="inactive" @selected(old('status') === 'inactive')>Nonaktif</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold uppercase text-slate-300 mb-1.5">Nama Lapangan</label>
            <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Lapangan Futsal 3 (Arena C)"
                   class="w-full px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-sm text-white">
        </div>

        <div>
            <label class="block text-xs font-bold uppercase text-slate-300 mb-1.5">Deskripsi Lapangan</label>
            <textarea name="description" rows="3" required class="w-full px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-sm text-white">{{ old('description') }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-bold uppercase text-slate-300 mb-1.5">Harga Dasar / Jam (Rp)</label>
                <input type="number" name="base_price" value="{{ old('base_price', 100000) }}" min="10000" step="1000" required
                       class="w-full px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-sm text-white">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-300 mb-1.5">Jenis Permukaan</label>
                <input type="text" name="surface_type" value="{{ old('surface_type') }}" placeholder="Vinyl Pro / BWF Mat"
                       class="w-full px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-sm text-white">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-300 mb-1.5">Kapasitas</label>
                <input type="text" name="capacity" value="{{ old('capacity') }}" placeholder="10 Pemain / 4 Pemain"
                       class="w-full px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-sm text-white">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold uppercase text-slate-300 mb-1.5">Fasilitas (pisahkan dengan koma)</label>
            <input type="text" name="facilities_text" value="{{ old('facilities_text', 'Lampu LED Anti-Silau, Ruang Ganti, Papan Skor') }}"
                   class="w-full px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-sm text-white">
        </div>

        <div>
            <label class="block text-xs font-bold uppercase text-slate-300 mb-1.5">Foto Lapangan (Opsional • JPG/PNG/WEBP)</label>
            <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp"
                   class="w-full text-xs text-slate-300 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-lime-400 file:text-navy-950 file:font-extrabold bg-navy-900 border border-slate-700 rounded-xl p-1.5">
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="px-6 py-3 rounded-xl bg-lime-400 text-navy-950 font-extrabold text-sm hover:bg-lime-300 transition">
                Simpan Lapangan
            </button>
            <a href="{{ route('admin.courts.index') }}" class="px-5 py-3 rounded-xl bg-navy-900 border border-slate-700 text-sm font-bold text-slate-300">
                Kembali
            </a>
        </div>
    </form>
</div>
@endsection
