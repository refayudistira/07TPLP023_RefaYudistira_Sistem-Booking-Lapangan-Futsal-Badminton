@extends('layouts.customer')

@section('title', 'Jadwal Tersedia — CourtEase')

@section('breadcrumb')
    <a href="{{ route('landing') }}" class="hover:text-white">Beranda</a>
    <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
    <span class="text-lime-400 font-semibold">Jadwal Tersedia</span>
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-lime-400">Matriks Ketersediaan Lapangan</p>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-white mt-1">Jadwal Tersedia Real-Time</h1>
            <p class="text-sm text-slate-400 mt-1">Klik slot hijau yang tersedia untuk langsung memilih jadwal di halaman booking lapangan.</p>
        </div>

        <form action="{{ route('schedule.board') }}" method="GET" class="flex flex-wrap items-center gap-2.5">
            <select name="sport" class="px-3.5 py-2.5 rounded-xl bg-navy-800 border border-slate-700 text-sm text-white focus:outline-none focus:border-lime-400">
                <option value="">Semua Olahraga</option>
                @foreach($courtTypes as $type)
                    <option value="{{ $type->slug }}" @selected($sportSlug === $type->slug)>{{ $type->name }}</option>
                @endforeach
            </select>
            <input type="date" name="date" value="{{ $selectedDate }}" min="{{ now()->toDateString() }}"
                   class="px-3.5 py-2.5 rounded-xl bg-navy-800 border border-slate-700 text-sm text-white focus:outline-none focus:border-lime-400">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-lime-400 text-navy-950 font-extrabold text-sm hover:bg-lime-300 transition">
                Tampilkan
            </button>
        </form>
    </div>

    <div class="flex flex-wrap items-center gap-5 text-xs bg-navy-800 border border-slate-800 rounded-2xl px-5 py-3">
        <span class="font-bold text-white">Tanggal: {{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('l, d F Y') }}</span>
        <span class="inline-flex items-center gap-1.5 text-lime-400"><span class="w-2.5 h-2.5 rounded-full bg-lime-400"></span> Tersedia</span>
        <span class="inline-flex items-center gap-1.5 text-rose-400"><span class="w-2.5 h-2.5 rounded-full bg-rose-400"></span> Terpesan</span>
        <span class="inline-flex items-center gap-1.5 text-amber-400"><span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span> Pemeliharaan</span>
        <span class="inline-flex items-center gap-1.5 text-slate-400"><span class="w-2.5 h-2.5 rounded-full bg-slate-600"></span> Waktu Terlewat</span>
    </div>

    <div class="space-y-6">
        @foreach($courts as $court)
            @php $sched = $court->daily_schedule; @endphp
            <div class="rounded-3xl bg-navy-800 border border-slate-800 p-6 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <img src="{{ $court->image_url }}" alt="{{ $court->name }}" class="w-14 h-14 rounded-2xl object-cover border border-slate-700 bg-navy-950">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-0.5 rounded-md bg-lime-400/15 text-lime-400 text-[11px] font-bold">{{ $court->courtType->name }}</span>
                                <span class="text-xs text-slate-400">{{ $sched['available_count'] }} slot tersedia</span>
                            </div>
                            <h2 class="text-lg font-extrabold text-white mt-0.5">{{ $court->name }}</h2>
                        </div>
                    </div>

                    <a href="{{ route('courts.show', ['court' => $court, 'date' => $selectedDate]) }}"
                       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-lime-400 text-navy-950 text-xs font-extrabold hover:bg-lime-300 transition self-start sm:self-auto">
                        Booking Lapangan Ini
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                </div>

                @if(!$sched['is_open'])
                    <div class="p-4 rounded-2xl bg-amber-500/10 border border-amber-500/30 text-xs text-amber-300">
                        {{ $sched['reason'] }}
                    </div>
                @else
                    <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-8 gap-2">
                        @foreach($sched['slots'] as $slot)
                            @if($slot['status'] === 'available')
                                <a href="{{ route('courts.show', ['court' => $court, 'date' => $selectedDate]) }}"
                                   class="rounded-xl p-2.5 bg-navy-900 border border-lime-400/40 hover:bg-lime-400 hover:text-navy-950 transition group text-center">
                                    <span class="block text-xs font-extrabold">{{ $slot['start'] }}</span>
                                    <span class="block text-[10px] text-lime-400 group-hover:text-navy-950 font-semibold mt-0.5">
                                        Rp{{ number_format($slot['price_per_hour'] / 1000, 0) }}rb
                                    </span>
                                </a>
                            @elseif($slot['status'] === 'booked')
                                <div class="rounded-xl p-2.5 bg-rose-500/10 border border-rose-500/25 text-center opacity-75">
                                    <span class="block text-xs font-bold text-rose-300">{{ $slot['start'] }}</span>
                                    <span class="block text-[10px] text-rose-400 mt-0.5">Terpesan</span>
                                </div>
                            @elseif($slot['status'] === 'maintenance')
                                <div class="rounded-xl p-2.5 bg-amber-500/10 border border-amber-500/25 text-center">
                                    <span class="block text-xs font-bold text-amber-300">{{ $slot['start'] }}</span>
                                    <span class="block text-[10px] text-amber-400 mt-0.5">Rawat</span>
                                </div>
                            @else
                                <div class="rounded-xl p-2.5 bg-slate-900/70 border border-slate-800 text-center opacity-60">
                                    <span class="block text-xs font-bold text-slate-500">{{ $slot['start'] }}</span>
                                    <span class="block text-[10px] text-slate-600 mt-0.5">Lewat</span>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</div>
@endsection
