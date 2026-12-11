@extends('layouts.customer')

@section('title', 'Ringkasan Booking '.$booking->booking_code.' — CourtEase')

@section('breadcrumb')
    <a href="{{ route('customer.bookings.index') }}" class="hover:text-white">Booking Saya</a>
    <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
    <span class="text-lime-400 font-semibold">{{ $booking->booking_code }}</span>
@endsection

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    {{-- Header Status Card --}}
    <div class="rounded-3xl bg-navy-800 border border-slate-800 p-6 sm:p-8 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <div class="flex flex-wrap items-center gap-2.5 mb-2">
                <span class="px-3 py-1 rounded-xl bg-navy-900 border border-slate-700 font-mono text-xs font-bold text-lime-400">{{ $booking->booking_code }}</span>
                <span class="px-3 py-1 rounded-full border text-xs font-bold {{ $booking->statusBadgeClass() }}">{{ $booking->statusLabel() }}</span>
            </div>
            <h1 class="text-2xl font-extrabold text-white">{{ $booking->court->name }}</h1>
            <p class="text-sm text-slate-400 mt-1">
                {{ $booking->booking_date->translatedFormat('l, d F Y') }} • {{ substr($booking->start_time, 0, 5) }}–{{ substr($booking->end_time, 0, 5) }} WIB ({{ $booking->duration_hours }} Jam)
            </p>
            @if($booking->status === \App\Models\Booking::STATUS_PENDING_PAYMENT && $booking->expires_at)
                <p class="text-xs text-amber-400 mt-2 font-semibold flex items-center gap-1.5">
                    <i data-lucide="hourglass" class="w-4 h-4"></i>
                    Selesaikan pembayaran sebelum {{ $booking->expires_at->translatedFormat('d M Y H:i') }} WIB agar slot tidak kedaluwarsa.
                </p>
            @endif
        </div>

        <div class="flex flex-wrap gap-3">
            @if($booking->canUploadPayment())
                <a href="{{ route('customer.payments.create', $booking) }}"
                   class="px-5 py-3 rounded-xl bg-lime-400 text-navy-950 font-extrabold text-sm hover:bg-lime-300 transition inline-flex items-center gap-2">
                    <i data-lucide="upload" class="w-4 h-4"></i>
                    {{ $booking->latestPayment?->status === 'rejected' ? 'Unggah Ulang Bukti' : 'Bayar & Unggah Bukti' }}
                </a>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Rincian Tarif & Snapshot --}}
        <div class="lg:col-span-7 space-y-6">
            <div class="rounded-3xl bg-navy-800 border border-slate-800 p-6 space-y-4">
                <h2 class="text-base font-extrabold text-white flex items-center gap-2">
                    <i data-lucide="receipt" class="w-4 h-4 text-lime-400"></i> Rincian Tarif Per Jam (Snapshot)
                </h2>
                <div class="space-y-2.5">
                    @foreach($booking->priceDetails as $detail)
                        <div class="flex items-center justify-between p-3.5 rounded-2xl bg-navy-900 border border-slate-800 text-sm">
                            <div>
                                <p class="font-bold text-white">{{ substr($detail->slot_start, 0, 5) }} – {{ substr($detail->slot_end, 0, 5) }} WIB</p>
                                <p class="text-xs text-slate-400">{{ $detail->rule_name }}</p>
                            </div>
                            <span class="font-bold text-lime-400">Rp{{ number_format($detail->price_per_hour, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="pt-4 border-t border-slate-800 flex items-center justify-between">
                    <span class="text-sm font-bold text-slate-300">Total Pembayaran</span>
                    <span class="text-2xl font-extrabold text-lime-400">Rp{{ number_format($booking->total_amount, 0, ',', '.') }}</span>
                </div>
                @if($booking->notes)
                    <div class="p-3.5 rounded-xl bg-navy-900 border border-slate-800 text-xs text-slate-300">
                        <span class="font-bold text-slate-400 block mb-0.5">Catatan Pemesanan:</span>
                        {{ $booking->notes }}
                    </div>
                @endif
                @if($booking->cancellation_reason)
                    <div class="p-3.5 rounded-xl bg-rose-500/10 border border-rose-500/30 text-xs text-rose-300">
                        <span class="font-bold block mb-0.5">Alasan Pembatalan:</span>
                        {{ $booking->cancellation_reason }}
                    </div>
                @endif
            </div>

            {{-- Pembatalan Booking --}}
            @if($booking->canBeCancelledByCustomer())
                <div class="rounded-3xl bg-navy-800 border border-slate-800 p-6">
                    <h3 class="text-sm font-extrabold text-white mb-2">Batalkan Pemesanan</h3>
                    <p class="text-xs text-slate-400 mb-4">Pembatalan diperbolehkan maksimal {{ config('courtease.cancellation_cutoff_hours', 6) }} jam sebelum jadwal bermain dimulai.</p>
                    <form action="{{ route('customer.bookings.cancel', $booking) }}" method="POST" id="cancelBookingForm" class="space-y-3">
                        @csrf
                        <input type="text" name="cancellation_reason" required placeholder="Tuliskan alasan pembatalan..."
                               class="w-full px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-rose-400">
                        <button type="button"
                                onclick="confirmAction('cancelBookingForm', 'Batalkan Booking?', 'Slot jadwal akan dilepaskan untuk pelanggan lain.', 'Ya, Batalkan')"
                                class="px-4 py-2.5 rounded-xl bg-rose-500/15 border border-rose-500/40 text-rose-400 text-xs font-extrabold hover:bg-rose-500 hover:text-white transition">
                            Batalkan Booking Ini
                        </button>
                    </form>
                </div>
            @endif
        </div>

        {{-- Status & Riwayat Pembayaran --}}
        <div class="lg:col-span-5 space-y-6">
            <div class="rounded-3xl bg-navy-800 border border-slate-800 p-6 space-y-4">
                <h2 class="text-base font-extrabold text-white flex items-center gap-2">
                    <i data-lucide="credit-card" class="w-4 h-4 text-lime-400"></i> Detail Status Pembayaran
                </h2>

                @if($booking->latestPayment)
                    @php $latest = $booking->latestPayment; @endphp
                    <div class="p-4 rounded-2xl bg-navy-900 border border-slate-800 space-y-2.5 text-xs">
                        <div class="flex items-center justify-between">
                            <span class="text-slate-400">Kode Pembayaran</span>
                            <span class="font-mono font-bold text-white">{{ $latest->payment_code }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-400">Status</span>
                            <span class="px-2.5 py-0.5 rounded-full border font-bold {{ $latest->statusBadgeClass() }}">{{ $latest->statusLabel() }}</span>
                        </div>
                        @if($latest->bank_name)
                            <div class="flex items-center justify-between">
                                <span class="text-slate-400">Rekening Pengirim</span>
                                <span class="font-semibold text-white">{{ $latest->bank_name }} • {{ $latest->account_name }}</span>
                            </div>
                        @endif
                        @if($latest->rejection_reason)
                            <div class="p-3 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-300 mt-2">
                                <span class="font-bold block">Alasan Penolakan:</span>
                                {{ $latest->rejection_reason }}
                            </div>
                        @endif
                        @if($latest->proof_path)
                            <div class="pt-2">
                                <span class="text-slate-400 block mb-1.5">Bukti Transfer Terunggah:</span>
                                @if(\Illuminate\Support\Str::endsWith(strtolower($latest->proof_path), '.pdf'))
                                    <a href="{{ route('customer.payments.proof', $latest) }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-navy-800 border border-slate-700 text-lime-400 font-bold">
                                        <i data-lucide="file-text" class="w-4 h-4"></i> Lihat Dokumen PDF
                                    </a>
                                @else
                                    <img src="{{ route('customer.payments.proof', $latest) }}" alt="Bukti Transfer" class="w-full max-h-56 object-contain rounded-xl border border-slate-700 bg-navy-950 p-2">
                                @endif
                            </div>
                        @endif
                    </div>
                @endif

                <div class="pt-2">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Rekening Tujuan Transfer</p>
                    <div class="space-y-2">
                        @foreach($bankAccounts as $acc)
                            <div class="p-3 rounded-xl bg-navy-900 border border-slate-800 flex items-center justify-between text-xs">
                                <div>
                                    <p class="font-extrabold text-white">{{ $acc->bank_name }}</p>
                                    <p class="text-slate-400">{{ $acc->account_holder }}</p>
                                </div>
                                <span class="font-mono font-bold text-lime-400">{{ $acc->account_number }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
