@extends('layouts.customer')

@section('title', 'Pilih Lapangan — CourtEase')

@section('breadcrumb')
    <a href="{{ route('landing') }}" class="hover:text-white">Beranda</a>
    <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
    <span class="text-lime-400 font-semibold">Pilih Lapangan</span>
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-lime-400">Katalog Arena</p>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-white mt-1">Pilih Lapangan Olahraga</h1>
            <p class="text-sm text-slate-400 mt-1">Temukan lapangan futsal dan badminton terbaik sesuai kebutuhan tim Anda.</p>
        </div>
        <a href="{{ route('schedule.board') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-navy-800 border border-slate-700 text-sm font-bold text-white hover:border-lime-400/50 transition">
            <i data-lucide="calendar-days" class="w-4 h-4 text-lime-400"></i>
            Lihat Matriks Jadwal Hari Ini
        </a>
    </div>

    {{-- Filter & Search Bar --}}
    <form action="{{ route('courts.index') }}" method="GET" class="rounded-2xl bg-navy-800 border border-slate-800 p-4 flex flex-col md:flex-row gap-3 items-stretch md:items-center justify-between">
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('courts.index', array_filter(['q' => $search])) }}"
               class="px-4 py-2 rounded-xl text-xs font-bold transition {{ !$sportSlug ? 'bg-lime-400 text-navy-950' : 'bg-navy-900 text-slate-300 border border-slate-700 hover:border-slate-500' }}">
                Semua Olahraga
            </a>
            @foreach($courtTypes as $type)
                <a href="{{ route('courts.index', array_filter(['sport' => $type->slug, 'q' => $search])) }}"
                   class="px-4 py-2 rounded-xl text-xs font-bold transition {{ $sportSlug === $type->slug ? 'bg-lime-400 text-navy-950' : 'bg-navy-900 text-slate-300 border border-slate-700 hover:border-slate-500' }}">
                    {{ $type->name }}
                </a>
            @endforeach
        </div>

        <div class="flex items-center gap-2">
            @if($sportSlug)
                <input type="hidden" name="sport" value="{{ $sportSlug }}">
            @endif
            <div class="relative flex-1 md:w-72">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama atau fasilitas lapangan..."
                       class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-lime-400">
            </div>
            <button type="submit" class="px-4 py-2.5 rounded-xl bg-lime-400 text-navy-950 font-bold text-xs hover:bg-lime-300 transition">
                Cari
            </button>
        </div>
    </form>

    {{-- Court Grid --}}
    @if($courts->isEmpty())
        <div class="rounded-3xl bg-navy-800 border border-dashed border-slate-700 p-12 text-center">
            <i data-lucide="search-x" class="w-12 h-12 text-slate-500 mx-auto mb-3"></i>
            <h3 class="text-lg font-bold text-white">Lapangan Tidak Ditemukan</h3>
            <p class="text-sm text-slate-400 mt-1">Coba ubah filter olahraga atau kata kunci pencarian Anda.</p>
            <a href="{{ route('courts.index') }}" class="inline-flex mt-4 px-4 py-2 rounded-xl bg-lime-400 text-navy-950 text-xs font-extrabold">Reset Filter</a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($courts as $court)
                <div class="rounded-3xl bg-navy-800 border border-slate-800 hover:border-lime-400/50 overflow-hidden flex flex-col transition group">
                    <div class="relative aspect-[16/10] bg-navy-950 overflow-hidden">
                        <img src="{{ $court->image_url }}" alt="{{ $court->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        <div class="absolute top-3 left-3 flex items-center gap-2">
                            <span class="px-3 py-1 rounded-lg bg-navy-950/85 backdrop-blur border border-slate-700 text-xs font-bold text-lime-400">
                                {{ $court->courtType->name }}
                            </span>
                            @if($court->surface_type)
                                <span class="px-2.5 py-1 rounded-lg bg-navy-950/80 text-[11px] font-semibold text-slate-200 border border-slate-800">
                                    {{ $court->surface_type }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="p-6 flex-1 flex flex-col justify-between space-y-5">
                        <div>
                            <h2 class="text-lg font-extrabold text-white group-hover:text-lime-400 transition">{{ $court->name }}</h2>
                            <p class="text-xs text-slate-400 mt-1.5 line-clamp-2 leading-relaxed">{{ $court->description }}</p>

                            @if(!empty($court->facilities))
                                <div class="flex flex-wrap gap-1.5 mt-4">
                                    @foreach(array_slice($court->facilities, 0, 4) as $facility)
                                        <span class="px-2.5 py-1 rounded-lg bg-navy-900 border border-slate-700/80 text-[11px] text-slate-300">{{ $facility }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <div class="pt-4 border-t border-slate-800 flex items-center justify-between gap-4">
                            <div>
                                <p class="text-[11px] text-slate-400">Tarif per jam</p>
                                <p class="text-base font-extrabold text-lime-400">
                                    Rp{{ number_format($court->price_range['min_price'], 0, ',', '.') }}
                                    @if($court->price_range['max_price'] > $court->price_range['min_price'])
                                        <span class="text-xs font-medium text-slate-400">– {{ number_format($court->price_range['max_price'], 0, ',', '.') }}</span>
                                    @endif
                                </p>
                            </div>
                            <a href="{{ route('courts.show', $court) }}"
                               class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-lime-400 text-navy-950 text-xs font-extrabold hover:bg-lime-300 transition shrink-0">
                                Cek & Booking
                                <i data-lucide="arrow-right" class="w-4 h-4"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="pt-4">
            {{ $courts->links() }}
        </div>
    @endif
</div>
@endsection
