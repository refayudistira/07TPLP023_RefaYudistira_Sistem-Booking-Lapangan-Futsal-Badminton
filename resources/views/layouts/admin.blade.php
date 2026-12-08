@extends('layouts.base')

@section('layout')
<div class="min-h-screen flex bg-navy-900 text-slate-100">
    {{-- Sidebar Desktop & Mobile Overlay --}}
    <div id="sidebarBackdrop" onclick="toggleAdminSidebar()" class="fixed inset-0 bg-black/60 z-40 hidden lg:hidden"></div>

    <aside id="adminSidebar" class="fixed lg:sticky top-0 left-0 z-50 h-screen w-72 bg-navy-950 border-r border-slate-800/80 flex flex-col -translate-x-full lg:translate-x-0 transition-transform duration-200">
        <div class="h-16 px-6 flex items-center justify-between border-b border-slate-800/80">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-lime-400 flex items-center justify-center shadow-lg shadow-lime-400/20">
                    <i data-lucide="zap" class="w-5 h-5 text-navy-950 stroke-[2.5]"></i>
                </div>
                <div>
                    <span class="text-lg font-extrabold text-white">Court<span class="text-lime-400">Ease</span></span>
                    <span class="block text-[10px] font-bold uppercase tracking-widest text-lime-400 -mt-1">Admin Panel</span>
                </div>
            </a>
            <button type="button" onclick="toggleAdminSidebar()" class="lg:hidden text-slate-400 hover:text-white">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <nav class="flex-1 overflow-y-auto px-4 py-5 space-y-1.5">
            @php
                $navItems = [
                    ['route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'icon' => 'layout-dashboard', 'label' => 'Dashboard'],
                    ['route' => 'admin.courts.index', 'match' => 'admin.courts.*', 'icon' => 'map-pin', 'label' => 'Manajemen Lapangan'],
                    ['route' => 'admin.bookings.index', 'match' => 'admin.bookings.*', 'icon' => 'calendar-check', 'label' => 'Jadwal Booking'],
                    ['route' => 'admin.pricing.index', 'match' => 'admin.pricing.*', 'icon' => 'tags', 'label' => 'Pengaturan Tarif'],
                    ['route' => 'admin.maintenances.index', 'match' => 'admin.maintenances.*', 'icon' => 'wrench', 'label' => 'Pemeliharaan Lapangan'],
                    ['route' => 'admin.payments.index', 'match' => 'admin.payments.*', 'icon' => 'credit-card', 'label' => 'Verifikasi Pembayaran'],
                    ['route' => 'admin.reports.index', 'match' => 'admin.reports.*', 'icon' => 'bar-chart-3', 'label' => 'Laporan'],
                    ['route' => 'admin.users.index', 'match' => 'admin.users.*', 'icon' => 'user-cog', 'label' => 'Pengaturan Akun'],
                ];
            @endphp

            @foreach($navItems as $item)
                @php $active = request()->routeIs($item['match']); @endphp
                <a href="{{ route($item['route']) }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ $active ? 'bg-lime-400 text-navy-950 shadow-lg shadow-lime-400/15' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                    <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4 shrink-0"></i>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>

        <div class="p-4 border-t border-slate-800/80 space-y-2">
            <a href="{{ route('landing') }}" class="flex items-center gap-2 px-3 py-2 rounded-xl text-xs font-semibold text-slate-400 hover:text-lime-400 hover:bg-white/5 transition">
                <i data-lucide="external-link" class="w-4 h-4"></i>
                Lihat Situs Pelanggan
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center gap-2 px-3 py-2 rounded-xl text-xs font-semibold text-rose-400 hover:bg-rose-500/10 transition">
                    <i data-lucide="log-out" class="w-4 h-4"></i>
                    Keluar ({{ auth()->user()->name }})
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Column --}}
    <div class="flex-1 flex flex-col min-w-0">
        <header class="sticky top-0 z-30 h-16 bg-navy-900/90 backdrop-blur-xl border-b border-slate-800/80 px-4 sm:px-8 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" onclick="toggleAdminSidebar()" class="lg:hidden p-2 rounded-xl border border-slate-800 text-slate-300 hover:text-white">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
                <div class="truncate">
                    <h1 class="text-base sm:text-lg font-bold text-white truncate">@yield('page_title', 'Dashboard Admin')</h1>
                    @hasSection('page_subtitle')
                        <p class="text-xs text-slate-400 truncate">@yield('page_subtitle')</p>
                    @endif
                </div>
            </div>

            <div class="flex items-center gap-3">
                <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-lime-400/10 border border-lime-400/25 text-lime-400 text-xs font-semibold">
                    <span class="w-2 h-2 rounded-full bg-lime-400 animate-pulse"></span>
                    {{ now()->translatedFormat('d M Y') }}
                </span>
                <div class="w-9 h-9 rounded-xl bg-navy-800 border border-slate-700 flex items-center justify-center text-sm font-bold text-lime-400">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            </div>
        </header>

        <main class="flex-1 p-4 sm:p-8 max-w-[1440px] w-full mx-auto">
            @yield('content')
        </main>
    </div>
</div>

@push('scripts')
<script>
    function toggleAdminSidebar() {
        const sidebar = document.getElementById('adminSidebar');
        const backdrop = document.getElementById('sidebarBackdrop');
        sidebar.classList.toggle('-translate-x-full');
        backdrop.classList.toggle('hidden');
    }
</script>
@endpush
@endsection
