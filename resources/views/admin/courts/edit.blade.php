@extends('layouts.admin')

@section('title', 'Edit '.$court->name.' — CourtEase')
@section('page_title', 'Edit Lapangan & Jam Operasional')
@section('page_subtitle', $court->name)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    {{-- Edit Informasi Lapangan --}}
    <div class="lg:col-span-7">
        <form action="{{ route('admin.courts.update', $court) }}" method="POST" enctype="multipart/form-data" class="rounded-3xl bg-navy-800 border border-slate-800 p-6 space-y-5">
            @csrf
            @method('PUT')

            <h2 class="text-base font-extrabold text-white">Informasi Lapangan</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-300 mb-1.5">Jenis Olahraga</label>
                    <select name="court_type_id" required class="w-full px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-sm text-white">
                        @foreach($courtTypes as $type)
                            <option value="{{ $type->id }}" @selected(old('court_type_id', $court->court_type_id) == $type->id)>{{ $type->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-300 mb-1.5">Status Lapangan</label>
                    <select name="status" required class="w-full px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-sm text-white">
                        <option value="active" @selected(old('status', $court->status) === 'active')>Aktif</option>
                        <option value="inactive" @selected(old('status', $court->status) === 'inactive')>Nonaktif</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-slate-300 mb-1.5">Nama Lapangan</label>
                <input type="text" name="name" value="{{ old('name', $court->name) }}" required
                       class="w-full px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-sm text-white">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-slate-300 mb-1.5">Deskripsi</label>
                <textarea name="description" rows="3" required class="w-full px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-sm text-white">{{ old('description', $court->description) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-300 mb-1.5">Harga Dasar (Rp)</label>
                    <input type="number" name="base_price" value="{{ old('base_price', $court->base_price) }}" min="10000" step="1000" required
                           class="w-full px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-300 mb-1.5">Permukaan</label>
                    <input type="text" name="surface_type" value="{{ old('surface_type', $court->surface_type) }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-300 mb-1.5">Kapasitas</label>
                    <input type="text" name="capacity" value="{{ old('capacity', $court->capacity) }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-sm text-white">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-slate-300 mb-1.5">Fasilitas (pisahkan dengan koma)</label>
                <input type="text" name="facilities_text" value="{{ old('facilities_text', implode(', ', $court->facilities ?? [])) }}"
                       class="w-full px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-sm text-white">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-slate-300 mb-1.5">Ganti Foto Lapangan (Opsional)</label>
                <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp"
                       class="w-full text-xs text-slate-300 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-lime-400 file:text-navy-950 file:font-extrabold bg-navy-900 border border-slate-700 rounded-xl p-1.5">
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="px-6 py-3 rounded-xl bg-lime-400 text-navy-950 font-extrabold text-sm hover:bg-lime-300 transition">
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.courts.index') }}" class="px-5 py-3 rounded-xl bg-navy-900 border border-slate-700 text-sm font-bold text-slate-300">Kembali</a>
            </div>
        </form>
    </div>

    {{-- Pengaturan Jam Operasional 7 Hari --}}
    <div class="lg:col-span-5">
        <form action="{{ route('admin.operating-hours.update', $court) }}" method="POST" class="rounded-3xl bg-navy-800 border border-slate-800 p-6 space-y-4">
            @csrf
            @method('PUT')
            <h2 class="text-base font-extrabold text-white">Jam Operasional Harian</h2>
            <p class="text-xs text-slate-400">Tentukan jam buka, jam tutup, atau tandai libur per hari.</p>

            @php $hoursMap = $court->operatingHours->keyBy('day_of_week'); @endphp
            <div class="space-y-2.5">
                @foreach(\App\Models\OperatingHour::DAY_NAMES as $dayIdx => $dayLabel)
                    @php $oh = $hoursMap->get($dayIdx); @endphp
                    <div class="p-3 rounded-2xl bg-navy-900 border border-slate-800 flex flex-wrap items-center justify-between gap-2 text-xs">
                        <span class="font-bold text-white w-16">{{ $dayLabel }}</span>
                        <div class="flex items-center gap-1.5">
                            <input type="time" name="hours[{{ $dayIdx }}][open_time]" value="{{ $oh ? substr($oh->open_time, 0, 5) : '07:00' }}"
                                   class="px-2 py-1 rounded-lg bg-navy-800 border border-slate-700 text-white">
                            <span class="text-slate-500">–</span>
                            <input type="time" name="hours[{{ $dayIdx }}][close_time]" value="{{ $oh ? substr($oh->close_time, 0, 5) : '23:00' }}"
                                   class="px-2 py-1 rounded-lg bg-navy-800 border border-slate-700 text-white">
                        </div>
                        <label class="inline-flex items-center gap-1.5 text-slate-300 cursor-pointer">
                            <input type="checkbox" name="hours[{{ $dayIdx }}][is_closed]" value="1" @checked($oh && $oh->is_closed)
                                   class="rounded bg-navy-800 border-slate-700 text-rose-500">
                            Tutup
                        </label>
                    </div>
                @endforeach
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-navy-900 border border-lime-400/60 text-lime-400 font-extrabold text-sm hover:bg-lime-400 hover:text-navy-950 transition">
                Simpan Jam Operasional
            </button>
        </form>
    </div>
</div>
@endsection
