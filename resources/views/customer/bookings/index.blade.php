@extends('layouts.customer')

@section('title', 'Booking Saya — CourtEase')

@section('breadcrumb')
    <a href="{{ route('customer.home') }}" class="hover:text-white">Beranda</a>
    <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
    <span class="text-lime-400 font-semibold">Booking Saya</span>
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-lime-400">Jadwal Aktif</p>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-white mt-1">Booking Saya</h1>
        </div>
        <a href="{{ route('courts.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-lime-400 text-navy-950 font-extrabold text-sm hover:bg-lime-300 transition self-start">
            <i data-lucide="plus" class="w-4 h-4"></i> Booking Baru
        </a>
    </div>

    @if($bookings->isEmpty())
        <div class="rounded-3xl bg-navy-800 border border-dashed border-slate-700 p-12 text-center">
            <i data-lucide="calendar-plus" class="w-12 h-12 text-slate-500 mx-auto mb-3"></i>
            <h2 class="text-lg font-bold text-white">Belum Ada Booking Aktif</h2>
            <p class="text-sm text-slate-400 mt-1">Pilih lapangan dan slot jadwal yang tersedia untuk mulai bermain.</p>
            <a href="{{ route('courts.index') }}" class="inline-flex mt-4 px-5 py-2.5 rounded-xl bg-lime-400 text-navy-950 text-xs font-extrabold">Pilih Lapangan</a>
        </div>
    @else
        <div class="space-y-4">
            @foreach($bookings as $booking)
                <div class="rounded-3xl bg-navy-800 border border-slate-800 p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                    <div class="flex items-start gap-4">
                        <img src="{{ $booking->court->image_url }}" alt="{{ $booking->court->name }}" class="w-20 h-20 rounded-2xl object-cover border border-slate-700 bg-navy-950 hidden sm:block">
                        <div class="space-y-1.5">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="px-2.5 py-0.5 rounded-lg bg-navy-900 border border-slate-700 font-mono text-xs font-bold text-lime-400">{{ $booking->booking_code }}</span>
                                <span class="px-2.5 py-0.5 rounded-full border text-xs font-bold {{ $booking->statusBadgeClass() }}">{{ $booking->statusLabel() }}</span>
                                @if($booking->status === \App\Models\Booking::STATUS_PENDING_PAYMENT && $booking->expires_at)
                                    <span class="text-[11px] text-amber-400 font-semibold">
                                        Batas bayar: {{ $booking->expires_at->translatedFormat('d M H:i') }} WIB
                                    </span>
                                @endif
                            </div>
                            <h2 class="text-lg font-extrabold text-white">{{ $booking->court->name }}</h2>
                            <p class="text-xs text-slate-400 flex flex-wrap items-center gap-3">
                                <span class="inline-flex items-center gap-1"><i data-lucide="calendar" class="w-3.5 h-3.5 text-lime-400"></i> {{ $booking->booking_date->translatedFormat('l, d F Y') }}</span>
                                <span class="inline-flex items-center gap-1"><i data-lucide="clock" class="w-3.5 h-3.5 text-lime-400"></i> {{ substr($booking->start_time, 0, 5) }}–{{ substr($booking->end_time, 0, 5) }} ({{ $booking->duration_hours }} Jam)</span>
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center gap-4 lg:text-right border-t lg:border-t-0 pt-4 lg:pt-0 border-slate-800">
                        <div>
                            <p class="text-[11px] text-slate-400">Total Tagihan</p>
                            <p class="text-xl font-extrabold text-lime-400">Rp{{ number_format($booking->total_amount, 0, ',', '.') }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            @if($booking->canUploadPayment())
                                <a href="{{ route('customer.payments.create', $booking) }}"
                                   class="px-4 py-2.5 rounded-xl bg-lime-400 text-navy-950 text-xs font-extrabold hover:bg-lime-300 transition">
                                    Unggah Bukti Bayar
                                </a>
                            @endif
                            <a href="{{ route('customer.bookings.show', $booking) }}"
                               class="px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-white text-xs font-bold hover:border-lime-400/50 transition">
                                Detail Pesanan
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="pt-2">{{ $bookings->links() }}</div>
    @endif
</div>
@endsection
