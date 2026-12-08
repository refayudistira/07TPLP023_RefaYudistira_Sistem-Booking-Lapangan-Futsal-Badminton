@extends('layouts.base')

@section('layout')
<div class="min-h-screen flex flex-col bg-navy-900 text-slate-100">
    {{-- Top Navigation --}}
    <header class="sticky top-0 z-40 border-b border-slate-800/80 bg-navy-900/90 backdrop-blur-xl">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between gap-4">
                {{-- Logo --}}
                <a href="{{ route('landing') }}" class="flex items-center gap-2.5 group shrink-0">
                    <div class="w-9 h-9 rounded-xl bg-lime-400 flex items-center justify-center shadow-lg shadow-lime-400/20 group-hover:scale-105 transition">
                        <i data-lucide="zap" class="w-5 h-5 text-navy-950 stroke-[2.5]"></i>
                    </div>
                    <div>
                        <span class="text-lg font-extrabold tracking-tight text-white">Court<span class="text-lime-400">Ease</span></span>
                        <span class="hidden sm:block text-[10px] font-semibold uppercase tracking-widest text-slate-400 -mt-1">Sports Arena</span>
                    </div>
                </a>

                {{-- Desktop Navigation --}}
                <nav class="hidden lg:flex items-center gap-1">
                    @php
                        $isCustomer = auth()->check() && auth()->user()->isCustomer();
                    @endphp
                    <a href="{{ $isCustomer ? route('customer.home') : route('landing') }}"
                       class="px-3.5 py-2 rounded-xl text-sm font-semibold transition {{ request()->routeIs('landing', 'customer.home') ? 'bg-lime-400/15 text-lime-400' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                        Beranda
                    </a>
                    <a href="{{ route('courts.index') }}"
                       class="px-3.5 py-2 rounded-xl text-sm font-semibold transition {{ request()->routeIs('courts.*') ? 'bg-lime-400/15 text-lime-400' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                        Pilih Lapangan
                    </a>
                    <a href="{{ route('schedule.board') }}"
                       class="px-3.5 py-2 rounded-xl text-sm font-semibold transition {{ request()->routeIs('schedule.board') ? 'bg-lime-400/15 text-lime-400' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                        Jadwal Tersedia
                    </a>
                    @if($isCustomer)
                        <a href="{{ route('customer.bookings.index') }}"
                           class="px-3.5 py-2 rounded-xl text-sm font-semibold transition {{ request()->routeIs('customer.bookings.index', 'customer.bookings.show', 'customer.payments.*') ? 'bg-lime-400/15 text-lime-400' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                            Booking Saya
                        </a>
                        <a href="{{ route('customer.bookings.history') }}"
                           class="px-3.5 py-2 rounded-xl text-sm font-semibold transition {{ request()->routeIs('customer.bookings.history') ? 'bg-lime-400/15 text-lime-400' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                            Riwayat Booking
                        </a>
                        <a href="{{ route('customer.profile.edit') }}"
                           class="px-3.5 py-2 rounded-xl text-sm font-semibold transition {{ request()->routeIs('customer.profile.*') ? 'bg-lime-400/15 text-lime-400' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                            Profil
                        </a>
                    @endif
                </nav>

                {{-- Right Actions --}}
                <div class="flex items-center gap-2.5">
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-lime-400 text-navy-950 font-bold text-sm hover:bg-lime-300 transition">
                                <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                                Dashboard Admin
                            </a>
                        @else
                            <a href="{{ route('customer.profile.edit') }}" class="hidden sm:inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-navy-800 border border-slate-700/80 text-sm font-medium text-slate-200 hover:border-lime-400/50 transition">
                                <span class="w-6 h-6 rounded-lg bg-lime-400/20 text-lime-400 flex items-center justify-center text-xs font-bold">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </span>
                                <span class="max-w-[120px] truncate">{{ auth()->user()->name }}</span>
                            </a>
                        @endif

                        <form action="{{ route('logout') }}" method="POST" class="hidden lg:block">
                            @csrf
                            <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-700 text-slate-300 hover:text-rose-400 hover:border-rose-500/40 text-sm font-semibold transition">
                                <i data-lucide="log-out" class="w-4 h-4"></i>
                                Keluar
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="hidden sm:inline-flex px-4 py-2 rounded-xl text-sm font-semibold text-slate-200 hover:text-white hover:bg-white/5 transition">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-lime-400 text-navy-950 text-sm font-bold hover:bg-lime-300 shadow-lg shadow-lime-400/15 transition">
                            Daftar
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                    @endauth

                    <button type="button" onclick="document.getElementById('mobileMenu').classList.toggle('hidden')"
                            class="lg:hidden p-2 rounded-xl border border-slate-800 text-slate-300 hover:text-white">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>
                </div>
            </div>

            {{-- Mobile Menu --}}
            <div id="mobileMenu" class="hidden lg:hidden pb-4 pt-2 border-t border-slate-800/80 space-y-1">
                <a href="{{ auth()->check() && auth()->user()->isCustomer() ? route('customer.home') : route('landing') }}" class="block px-3 py-2 rounded-xl text-sm font-semibold text-slate-200 hover:bg-white/5">Beranda</a>
                <a href="{{ route('courts.index') }}" class="block px-3 py-2 rounded-xl text-sm font-semibold text-slate-200 hover:bg-white/5">Pilih Lapangan</a>
                <a href="{{ route('schedule.board') }}" class="block px-3 py-2 rounded-xl text-sm font-semibold text-slate-200 hover:bg-white/5">Jadwal Tersedia</a>
                @auth
                    @if(auth()->user()->isCustomer())
                        <a href="{{ route('customer.bookings.index') }}" class="block px-3 py-2 rounded-xl text-sm font-semibold text-slate-200 hover:bg-white/5">Booking Saya</a>
                        <a href="{{ route('customer.bookings.history') }}" class="block px-3 py-2 rounded-xl text-sm font-semibold text-slate-200 hover:bg-white/5">Riwayat Booking</a>
                        <a href="{{ route('customer.profile.edit') }}" class="block px-3 py-2 rounded-xl text-sm font-semibold text-slate-200 hover:bg-white/5">Profil</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" class="pt-2">
                        @csrf
                        <button type="submit" class="w-full text-left px-3 py-2 rounded-xl text-sm font-semibold text-rose-400 hover:bg-rose-500/10">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block px-3 py-2 rounded-xl text-sm font-semibold text-slate-200 hover:bg-white/5">Masuk</a>
                @endauth
            </div>
        </div>
    </header>

    {{-- Optional Page Breadcrumb & Header --}}
    @hasSection('breadcrumb')
        <div class="border-b border-slate-800/60 bg-navy-850/60">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 text-xs text-slate-400 flex items-center gap-2">
                @yield('breadcrumb')
            </div>
        </div>
    @endif

    {{-- Main Content --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="border-t border-slate-800/80 bg-navy-950 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="md:col-span-2">
                    <div class="flex items-center gap-2.5 mb-4">
                        <div class="w-9 h-9 rounded-xl bg-lime-400 flex items-center justify-center">
                            <i data-lucide="zap" class="w-5 h-5 text-navy-950 stroke-[2.5]"></i>
                        </div>
                        <span class="text-xl font-extrabold text-white">Court<span class="text-lime-400">Ease</span></span>
                    </div>
                    <p class="text-sm text-slate-400 max-w-md leading-relaxed">
                        Platform booking lapangan futsal dan badminton modern dengan sistem cek ketersediaan real-time, tarif dinamis transparan, serta pencegahan jadwal bentrok otomatis.
                    </p>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-white uppercase tracking-wider mb-3">Navigasi</h4>
                    <ul class="space-y-2 text-sm text-slate-400">
                        <li><a href="{{ route('landing') }}" class="hover:text-lime-400 transition">Beranda</a></li>
                        <li><a href="{{ route('courts.index') }}" class="hover:text-lime-400 transition">Daftar Lapangan</a></li>
                        <li><a href="{{ route('schedule.board') }}" class="hover:text-lime-400 transition">Jadwal Tersedia</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-lime-400 transition">Masuk / Daftar</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-white uppercase tracking-wider mb-3">Jam Operasional</h4>
                    <ul class="space-y-2 text-sm text-slate-400">
                        <li>Senin – Jumat: 07:00 – 23:00 WIB</li>
                        <li>Sabtu – Minggu: 07:00 – 23:00 WIB</li>
                        <li class="text-lime-400 font-semibold pt-1">arena@courtease.id</li>
                    </ul>
                </div>
            </div>
            <div class="mt-10 pt-6 border-t border-slate-800/80 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-slate-500">
                <p>&copy; {{ date('Y') }} CourtEase Sports-Tech Platform. Projek Akhir Pemrograman Web 2 — Teknik Informatika UNPAM.</p>
                <p>Built with Laravel {{ app()->version() }}</p>
            </div>
        </div>
    </footer>
</div>
@endsection
