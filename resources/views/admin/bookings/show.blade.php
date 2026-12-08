@extends('layouts.admin')

@section('title', 'Detail Booking '.$booking->booking_code.' — CourtEase')
@section('page_title', 'Detail Transaksi Booking')
@section('page_subtitle', $booking->booking_code.' • '.$booking->court->name)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-7 space-y-6">
        <div class="rounded-3xl bg-navy-800 border border-slate-800 p-6 space-y-4">
            <div class="flex items-center justify-between">
                <span class="font-mono text-sm font-extrabold text-lime-400">{{ $booking->booking_code }}</span>
                <span class="px-3 py-1 rounded-full border text-xs font-bold {{ $booking->statusBadgeClass() }}">{{ $booking->statusLabel() }}</span>
            </div>

            <div class="grid grid-cols-2 gap-4 text-xs pt-2">
                <div class="p-3.5 rounded-2xl bg-navy-900 border border-slate-800">
                    <span class="text-slate-400 block">Pelanggan</span>
                    <span class="font-bold text-white text-sm">{{ $booking->user->name }}</span>
                    <span class="block text-slate-400 mt-0.5">{{ $booking->user->phone ?? $booking->user->email }}</span>
                </div>
                <div class="p-3.5 rounded-2xl bg-navy-900 border border-slate-800">
                    <span class="text-slate-400 block">Jadwal Main</span>
                    <span class="font-bold text-white text-sm">{{ $booking->booking_date->translatedFormat('d F Y') }}</span>
                    <span class="block text-lime-400 mt-0.5">{{ substr($booking->start_time, 0, 5) }}–{{ substr($booking->end_time, 0, 5) }} WIB ({{ $booking->duration_hours }} jam)</span>
                </div>
            </div>

            <div class="space-y-2 pt-2">
                <p class="text-xs font-bold uppercase text-slate-400">Rincian Snapshot Tarif</p>
                @foreach($booking->priceDetails as $detail)
                    <div class="flex justify-between p-3 rounded-xl bg-navy-900 border border-slate-800 text-xs">
                        <span class="text-slate-200">{{ substr($detail->slot_start, 0, 5) }}–{{ substr($detail->slot_end, 0, 5) }} ({{ $detail->rule_name }})</span>
                        <span class="font-bold text-lime-400">Rp{{ number_format($detail->price_per_hour, 0, ',', '.') }}</span>
                    </div>
                @endforeach
                <div class="flex justify-between pt-3 border-t border-slate-800 text-base font-extrabold">
                    <span class="text-white">Total Tagihan</span>
                    <span class="text-lime-400">Rp{{ number_format($booking->total_amount, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="lg:col-span-5 space-y-6">
        <div class="rounded-3xl bg-navy-800 border border-slate-800 p-6 space-y-4">
            <h2 class="text-base font-extrabold text-white">Tindakan Admin</h2>

            @if($booking->status === \App\Models\Booking::STATUS_CONFIRMED)
                <form action="{{ route('admin.bookings.complete', $booking) }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full py-3 rounded-xl bg-lime-400 text-navy-950 font-extrabold text-sm hover:bg-lime-300 transition">
                        Tandai Sesi Selesai
                    </button>
                </form>
            @endif

            @if($booking->latestPayment && $booking->latestPayment->status === \App\Models\Payment::STATUS_PENDING_VERIFICATION)
                <a href="{{ route('admin.payments.show', $booking->latestPayment) }}"
                   class="block text-center w-full py-3 rounded-xl bg-sky-500/20 border border-sky-500/40 text-sky-300 font-extrabold text-sm">
                    Verifikasi Pembayaran Terkait &rarr;
                </a>
            @endif

            @if(!in_array($booking->status, [\App\Models\Booking::STATUS_COMPLETED, \App\Models\Booking::STATUS_CANCELLED, \App\Models\Booking::STATUS_EXPIRED], true))
                <form action="{{ route('admin.bookings.cancel', $booking) }}" method="POST" id="adminCancelForm" class="space-y-3 pt-3 border-t border-slate-800">
                    @csrf
                    <label class="block text-xs font-bold uppercase text-rose-400">Batalkan Booking (Admin)</label>
                    <input type="text" name="cancellation_reason" required placeholder="Alasan pembatalan..."
                           class="w-full px-3.5 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-sm text-white">
                    <button type="button" onclick="confirmAction('adminCancelForm', 'Batalkan Booking?', 'Slot jadwal akan dikembalikan menjadi tersedia.', 'Ya, Batalkan')"
                            class="w-full py-2.5 rounded-xl bg-rose-500/15 border border-rose-500/40 text-rose-400 text-xs font-extrabold hover:bg-rose-500 hover:text-white transition">
                        Batalkan Booking
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
