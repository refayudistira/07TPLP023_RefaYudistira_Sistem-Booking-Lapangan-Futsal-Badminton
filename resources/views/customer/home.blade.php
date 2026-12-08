@extends('layouts.customer')

@section('title', 'Beranda Pelanggan — CourtEase')

@section('breadcrumb')
    <span class="text-lime-400 font-semibold">Beranda Pelanggan</span>
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    {{-- Welcome Banner --}}
    <div class="rounded-3xl bg-gradient-to-r from-navy-800 via-navy-800 to-navy-950 border border-slate-800 p-6 sm:p-8 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-lime-400">Arena Pelanggan</p>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-white mt-1">Halo, {{ $user->name }}! Siap bertanding hari ini?</h1>
            <p class="text-sm text-slate-400 mt-2">Pantau jadwal booking aktif Anda atau pilih lapangan baru dengan ketersediaan real-time.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('courts.index') }}" class="px-5 py-3 rounded-xl bg-lime-400 text-navy-950 font-extrabold text-sm hover:bg-lime-300 transition inline-flex items-center gap-2">
                <i data-lucide="plus-circle" class="w-4 h-4"></i> Booking Lapangan
            </a>
            <a href="{{ route('schedule.board') }}" class="px-5 py-3 rounded-xl bg-navy-900 border border-slate-700 text-white font-bold text-sm hover:border-lime-400/50 transition inline-flex items-center gap-2">
                <i data-lucide="calendar" class="w-4 h-4 text-lime-400"></i> Jadwal Tersedia
            </a>
        </div>
    </div>

    {{-- Quick Stats --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <div class="rounded-2xl bg-navy-800 border border-slate-800 p-5 flex items-center justify-between">
            <div>
                <p class="text-xs text-slate-400 font-semibold">Booking Aktif</p>
                <p class="text-3xl font-extrabold text-white mt-1">{{ $stats['active_count'] }}</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-lime-400/15 text-lime-400 flex items-center justify-center">
                <i data-lucide="calendar-check" class="w-6 h-6"></i>
            </div>
        </div>
        <div class="rounded-2xl bg-navy-800 border border-slate-800 p-5 flex items-center justify-between">
            <div>
                <p class="text-xs text-slate-400 font-semibold">Menunggu Pembayaran</p>
                <p class="text-3xl font-extrabold text-amber-400 mt-1">{{ $stats['pending_payment_count'] }}</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-500/15 text-amber-400 flex items-center justify-center">
                <i data-lucide="clock" class="w-6 h-6"></i>
            </div>
        </div>
        <div class="rounded-2xl bg-navy-800 border border-slate-800 p-5 flex items-center justify-between">
            <div>
                <p class="text-xs text-slate-400 font-semibold">Sesi Selesai</p>
                <p class="text-3xl font-extrabold text-emerald-400 mt-1">{{ $stats['completed_count'] }}</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-500/15 text-emerald-400 flex items-center justify-center">
                <i data-lucide="trophy" class="w-6 h-6"></i>
            </div>
        </div>
    </div>

    {{-- Active Bookings --}}
    <div class="rounded-3xl bg-navy-800 border border-slate-800 p-6">
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-lg font-extrabold text-white">Jadwal Booking Aktif Anda</h2>
            <a href="{{ route('customer.bookings.index') }}" class="text-xs font-bold text-lime-400 hover:underline">Lihat Semua</a>
        </div>

        @if($activeBookings->isEmpty())
            <div class="text-center py-10 border border-dashed border-slate-700 rounded-2xl">
                <i data-lucide="calendar-x" class="w-10 h-10 text-slate-500 mx-auto mb-2"></i>
                <p class="text-sm font-semibold text-slate-300">Belum ada booking aktif saat ini.</p>
                <a href="{{ route('courts.index') }}" class="inline-flex mt-3 px-4 py-2 rounded-xl bg-lime-400 text-navy-950 text-xs font-extrabold">Cari Lapangan</a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($activeBookings as $booking)
                    <div class="rounded-2xl bg-navy-900 border border-slate-800 p-5 flex flex-col justify-between gap-4">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <span class="text-xs font-mono text-slate-400">{{ $booking->booking_code }}</span>
                                <h3 class="text-base font-bold text-white mt-0.5">{{ $booking->court->name }}</h3>
                                <p class="text-xs text-slate-400 mt-1">
                                    {{ $booking->booking_date->translatedFormat('l, d M Y') }} • {{ substr($booking->start_time, 0, 5) }}–{{ substr($booking->end_time, 0, 5) }} WIB
                                </p>
                            </div>
                            <span class="px-2.5 py-1 rounded-full border text-[11px] font-bold {{ $booking->statusBadgeClass() }}">
                                {{ $booking->statusLabel() }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between pt-3 border-t border-slate-800">
                            <span class="text-sm font-extrabold text-lime-400">Rp{{ number_format($booking->total_amount, 0, ',', '.') }}</span>
                            <div class="flex gap-2">
                                @if($booking->canUploadPayment())
                                    <a href="{{ route('customer.payments.create', $booking) }}" class="px-3 py-1.5 rounded-xl bg-lime-400 text-navy-950 text-xs font-extrabold">Bayar</a>
                                @endif
                                <a href="{{ route('customer.bookings.show', $booking) }}" class="px-3 py-1.5 rounded-xl bg-navy-800 border border-slate-700 text-slate-200 text-xs font-bold hover:border-lime-400/50">Detail</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Recommended Courts --}}
    <div>
        <h2 class="text-lg font-extrabold text-white mb-4">Rekomendasi Lapangan</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($recommendedCourts as $court)
                <a href="{{ route('courts.show', $court) }}" class="rounded-2xl bg-navy-800 border border-slate-800 hover:border-lime-400/50 overflow-hidden transition group">
                    <div class="aspect-[16/10] bg-navy-950 overflow-hidden">
                        <img src="{{ $court->image_url }}" alt="{{ $court->name }}" class="w-full h-full object-cover group-hover:scale-105 transition">
                    </div>
                    <div class="p-4">
                        <span class="text-[11px] font-bold text-lime-400">{{ $court->courtType->name }}</span>
                        <h3 class="text-sm font-bold text-white mt-0.5 truncate">{{ $court->name }}</h3>
                        <p class="text-xs text-slate-400 mt-2">Mulai <span class="text-white font-bold">Rp{{ number_format($court->price_range['min_price'], 0, ',', '.') }}/jam</span></p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</div>
@endsection
