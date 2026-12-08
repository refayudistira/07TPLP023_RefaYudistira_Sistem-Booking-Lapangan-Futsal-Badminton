@extends('layouts.customer')

@section('title', 'CourtEase — Sistem Booking Lapangan Futsal & Badminton Modern')

@section('content')
{{-- Hero Section --}}
<section class="relative overflow-hidden border-b border-slate-800/80">
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,_rgba(163,230,53,0.12),_transparent_55%)] pointer-events-none"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-6 space-y-6">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-lime-400/10 border border-lime-400/30 text-lime-400 text-xs font-bold tracking-wide uppercase">
                    <span class="w-2 h-2 rounded-full bg-lime-400"></span>
                    Modern Sports-Tech Arena Platform
                </div>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white leading-[1.1]">
                    Booking Lapangan <span class="text-lime-400">Futsal & Badminton</span> Tanpa Bentrok.
                </h1>

                <p class="text-base sm:text-lg text-slate-300 leading-relaxed max-w-xl">
                    Cek ketersediaan slot secara real-time, nikmati transparansi tarif dinamis siang hingga prime-time, dan amankan jadwal pertandingan Anda dalam hitungan detik.
                </p>

                <div class="flex flex-wrap items-center gap-3.5 pt-2">
                    <a href="{{ route('courts.index') }}"
                       class="inline-flex items-center gap-2 px-6 py-3.5 rounded-2xl bg-lime-400 text-navy-950 font-extrabold text-sm sm:text-base hover:bg-lime-300 shadow-xl shadow-lime-400/20 transition">
                        Booking Sekarang
                        <i data-lucide="arrow-up-right" class="w-5 h-5"></i>
                    </a>
                    <a href="{{ route('schedule.board') }}"
                       class="inline-flex items-center gap-2 px-6 py-3.5 rounded-2xl bg-navy-800 border border-slate-700 text-white font-bold text-sm sm:text-base hover:border-lime-400/50 transition">
                        <i data-lucide="calendar-clock" class="w-5 h-5 text-lime-400"></i>
                        Lihat Jadwal Tersedia
                    </a>
                </div>

                <div class="grid grid-cols-3 gap-4 pt-4 border-t border-slate-800/80 max-w-lg">
                    <div>
                        <p class="text-2xl font-extrabold text-white">Real-Time</p>
                        <p class="text-xs text-slate-400">Anti-Bentrok Otomatis</p>
                    </div>
                    <div>
                        <p class="text-2xl font-extrabold text-lime-400">07–23</p>
                        <p class="text-xs text-slate-400">Jam Operasional WIB</p>
                    </div>
                    <div>
                        <p class="text-2xl font-extrabold text-white">100%</p>
                        <p class="text-xs text-slate-400">Tarif Transparan</p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-6">
                <div class="relative rounded-3xl overflow-hidden border border-slate-800 bg-navy-950 shadow-2xl">
                    <img src="{{ asset('images/hero-arena.svg') }}" alt="CourtEase Sports Arena" class="w-full h-auto object-cover">
                    <div class="absolute bottom-4 left-4 right-4 bg-navy-900/90 backdrop-blur-md border border-slate-700/80 rounded-2xl p-4 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-lime-400/15 text-lime-400 flex items-center justify-center">
                                <i data-lucide="shield-check" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-white">Slot Terkunci Aman Saat Transaksi</p>
                                <p class="text-[11px] text-slate-400">Terintegrasi langsung dengan jadwal pemeliharaan lapangan</p>
                            </div>
                        </div>
                        <span class="hidden sm:inline-flex px-2.5 py-1 rounded-lg bg-lime-400 text-navy-950 text-xs font-extrabold">LIVE</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Pilihan Olahraga --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-lime-400 mb-1">Kategori Olahraga</p>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-white">Pilih Cabang Olahraga Favorit Anda</h2>
        </div>
        <a href="{{ route('courts.index') }}" class="text-sm font-bold text-lime-400 hover:text-lime-300 inline-flex items-center gap-1">
            Semua Lapangan <i data-lucide="chevron-right" class="w-4 h-4"></i>
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($courtTypes as $type)
            <a href="{{ route('courts.index', ['sport' => $type->slug]) }}"
               class="group relative overflow-hidden rounded-3xl bg-navy-800 border border-slate-800 hover:border-lime-400/60 p-7 transition flex flex-col justify-between">
                <div class="flex items-start justify-between gap-4">
                    <div class="space-y-2">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-lime-400/10 text-lime-400 text-xs font-bold">
                            <i data-lucide="{{ $type->slug === 'futsal' ? 'trophy' : 'feather' }}" class="w-3.5 h-3.5"></i>
                            {{ $type->courts_count }} Lapangan Tersedia
                        </span>
                        <h3 class="text-2xl font-extrabold text-white group-hover:text-lime-400 transition">{{ $type->name }}</h3>
                        <p class="text-sm text-slate-400 leading-relaxed max-w-md">{{ $type->description }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-navy-900 border border-slate-700 flex items-center justify-center text-lime-400 group-hover:bg-lime-400 group-hover:text-navy-950 transition shrink-0">
                        <i data-lucide="arrow-right" class="w-5 h-5"></i>
                    </div>
                </div>
                <div class="mt-6 pt-4 border-t border-slate-800/80 flex items-center justify-between text-xs text-slate-300">
                    <span>Mulai dari</span>
                    <span class="text-base font-extrabold text-lime-400">
                        Rp{{ number_format($type->slug === 'futsal' ? ($futsalMin ?? 100000) : ($badmintonMin ?? 30000), 0, ',', '.') }}/jam
                    </span>
                </div>
            </a>
        @endforeach
    </div>
</section>

{{-- Rekomendasi Lapangan --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-lime-400 mb-1">Arena Unggulan</p>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-white">Rekomendasi Lapangan Terbaik</h2>
        </div>
        <a href="{{ route('schedule.board') }}" class="text-sm font-bold text-slate-300 hover:text-lime-400 inline-flex items-center gap-1">
            Cek Kalender Hari Ini <i data-lucide="calendar" class="w-4 h-4"></i>
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($featuredCourts as $court)
            <div class="rounded-2xl bg-navy-800 border border-slate-800 hover:border-lime-400/50 overflow-hidden flex flex-col transition group">
                <div class="relative aspect-[16/10] bg-navy-950 overflow-hidden">
                    <img src="{{ $court->image_url }}" alt="{{ $court->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-lg bg-navy-950/85 backdrop-blur border border-slate-700 text-[11px] font-bold text-lime-400">
                        {{ $court->courtType->name }}
                    </span>
                </div>
                <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                    <div>
                        <h3 class="text-base font-bold text-white line-clamp-1">{{ $court->name }}</h3>
                        <p class="text-xs text-slate-400 mt-1 line-clamp-2">{{ $court->description }}</p>
                        @if(!empty($court->facilities))
                            <div class="flex flex-wrap gap-1.5 mt-3">
                                @foreach(array_slice($court->facilities, 0, 2) as $facility)
                                    <span class="px-2 py-0.5 rounded-md bg-navy-900 border border-slate-700/70 text-[10px] text-slate-300">{{ $facility }}</span>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="pt-3 border-t border-slate-800 flex items-center justify-between gap-2">
                        <div>
                            <p class="text-[10px] uppercase tracking-wider text-slate-400">Tarif / Jam</p>
                            <p class="text-sm font-extrabold text-lime-400">
                                Rp{{ number_format($court->price_range['min_price'], 0, ',', '.') }}
                            </p>
                        </div>
                        <a href="{{ route('courts.show', $court) }}"
                           class="px-3.5 py-2 rounded-xl bg-lime-400 text-navy-950 text-xs font-extrabold hover:bg-lime-300 transition">
                            Lihat Jadwal
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- Informasi Harga Sewa Dinamis --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <div class="rounded-3xl bg-navy-800/80 border border-slate-800 p-6 sm:p-10">
        <div class="max-w-2xl mb-8">
            <p class="text-xs font-bold uppercase tracking-widest text-lime-400 mb-1">Transparansi Harga</p>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-white">Informasi Tarif Sewa Dinamis</h2>
            <p class="text-sm text-slate-400 mt-2">
                Tarif dihitung otomatis per jam berdasarkan kategori hari dan jam bermain. Jika durasi melintasi dua periode tarif, sistem menghitung tiap jam secara presisi.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="rounded-2xl bg-navy-900 border border-slate-800 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-extrabold text-white flex items-center gap-2">
                        <i data-lucide="trophy" class="w-5 h-5 text-lime-400"></i>
                        Lapangan Futsal
                    </h3>
                    <span class="text-xs px-2.5 py-1 rounded-full bg-lime-400/10 text-lime-400 font-bold">Vinyl & Interlock</span>
                </div>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between py-2 border-b border-slate-800">
                        <span class="text-slate-300">Siang Weekday (07:00 – 17:00)</span>
                        <span class="font-bold text-white">Mulai Rp95.000/jam</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-slate-800">
                        <span class="text-slate-300">Malam / Peak Hour (17:00 – 23:00)</span>
                        <span class="font-bold text-lime-400">Mulai Rp140.000/jam</span>
                    </div>
                    <div class="flex justify-between py-2">
                        <span class="text-slate-300">Akhir Pekan (Sabtu – Minggu)</span>
                        <span class="font-bold text-white">Mulai Rp120.000/jam</span>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl bg-navy-900 border border-slate-800 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-extrabold text-white flex items-center gap-2">
                        <i data-lucide="feather" class="w-5 h-5 text-lime-400"></i>
                        Lapangan Badminton
                    </h3>
                    <span class="text-xs px-2.5 py-1 rounded-full bg-sky-500/10 text-sky-400 font-bold">Karpet BWF</span>
                </div>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between py-2 border-b border-slate-800">
                        <span class="text-slate-300">Siang Weekday (07:00 – 17:00)</span>
                        <span class="font-bold text-white">Mulai Rp30.000/jam</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-slate-800">
                        <span class="text-slate-300">Malam / Peak Hour (17:00 – 23:00)</span>
                        <span class="font-bold text-lime-400">Mulai Rp45.000/jam</span>
                    </div>
                    <div class="flex justify-between py-2">
                        <span class="text-slate-300">Akhir Pekan (Sabtu – Minggu)</span>
                        <span class="font-bold text-white">Mulai Rp40.000/jam</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Keunggulan & Cara Pemesanan --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        <div class="lg:col-span-6 space-y-5">
            <p class="text-xs font-bold uppercase tracking-widest text-lime-400">Keunggulan Fasilitas & Sistem</p>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-white">Mengapa Bermain di CourtEase?</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                @php
                    $features = [
                        ['icon' => 'shield-alert', 'title' => 'Bebas Jadwal Bentrok', 'desc' => 'Validasi transaksi database mengunci slot agar tidak terpesan ganda.'],
                        ['icon' => 'calculator', 'title' => 'Kalkulasi Tarif Otomatis', 'desc' => 'Estimasi biaya per jam langsung terlihat sebelum konfirmasi.'],
                        ['icon' => 'wrench', 'title' => 'Info Pemeliharaan Jelas', 'desc' => 'Jadwal maintenance ditandai langsung pada kalender ketersediaan.'],
                        ['icon' => 'sparkles', 'title' => 'Fasilitas Standar Pro', 'desc' => 'Vinyl pro, karpet BWF, pencahayaan LED anti-silau, ruang ganti & shower.'],
                    ];
                @endphp
                @foreach($features as $feat)
                    <div class="rounded-2xl bg-navy-800 border border-slate-800 p-5">
                        <div class="w-10 h-10 rounded-xl bg-lime-400/15 text-lime-400 flex items-center justify-center mb-3">
                            <i data-lucide="{{ $feat['icon'] }}" class="w-5 h-5"></i>
                        </div>
                        <h3 class="text-sm font-bold text-white">{{ $feat['title'] }}</h3>
                        <p class="text-xs text-slate-400 mt-1.5 leading-relaxed">{{ $feat['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="lg:col-span-6 rounded-3xl bg-navy-800 border border-slate-800 p-6 sm:p-8">
            <p class="text-xs font-bold uppercase tracking-widest text-lime-400">Alur Pemesanan</p>
            <h2 class="text-2xl font-extrabold text-white mt-1 mb-6">4 Langkah Mudah Booking Lapangan</h2>
            <div class="space-y-5">
                @php
                    $steps = [
                        ['num' => '01', 'title' => 'Pilih Olahraga & Lapangan', 'desc' => 'Telusuri daftar lapangan futsal atau badminton beserta detail fasilitasnya.'],
                        ['num' => '02', 'title' => 'Tentukan Tanggal & Slot Jam', 'desc' => 'Pilih jam mulai dan selesai pada kalender ketersediaan real-time.'],
                        ['num' => '03', 'title' => 'Konfirmasi & Transfer Manual', 'desc' => 'Periksa rincian tarif per jam lalu transfer sesuai kode booking unik.'],
                        ['num' => '04', 'title' => 'Unggah Bukti & Siap Bermain', 'desc' => 'Admin memverifikasi bukti transfer Anda dan jadwal langsung terkonfirmasi.'],
                    ];
                @endphp
                @foreach($steps as $step)
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-xl bg-lime-400 text-navy-950 font-extrabold text-sm flex items-center justify-center shrink-0">
                            {{ $step['num'] }}
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-white">{{ $step['title'] }}</h3>
                            <p class="text-xs text-slate-400 mt-1 leading-relaxed">{{ $step['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endsection
