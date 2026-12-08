@extends('layouts.customer')

@section('title', 'Riwayat Booking — CourtEase')

@section('breadcrumb')
    <a href="{{ route('customer.home') }}" class="hover:text-white">Beranda</a>
    <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
    <span class="text-lime-400 font-semibold">Riwayat Booking</span>
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div>
        <p class="text-xs font-bold uppercase tracking-widest text-lime-400">Arsip Transaksi</p>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-white mt-1">Riwayat Pemesanan</h1>
    </div>

    <form action="{{ route('customer.bookings.history') }}" method="GET" class="rounded-2xl bg-navy-800 border border-slate-800 p-4 flex flex-col sm:flex-row gap-3">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari kode booking atau nama lapangan..."
               class="flex-1 px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-lime-400">
        <select name="status" class="px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-sm text-white focus:outline-none focus:border-lime-400">
            <option value="">Semua Status</option>
            <option value="pending_payment" @selected($status === 'pending_payment')>Menunggu Pembayaran</option>
            <option value="pending_verification" @selected($status === 'pending_verification')>Menunggu Verifikasi</option>
            <option value="confirmed" @selected($status === 'confirmed')>Dikonfirmasi</option>
            <option value="completed" @selected($status === 'completed')>Selesai</option>
            <option value="cancelled" @selected($status === 'cancelled')>Dibatalkan</option>
            <option value="expired" @selected($status === 'expired')>Kedaluwarsa</option>
        </select>
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-lime-400 text-navy-950 font-extrabold text-sm hover:bg-lime-300 transition">
            Filter
        </button>
    </form>

    <div class="rounded-3xl bg-navy-800 border border-slate-800 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-navy-950 text-xs uppercase text-slate-400 border-b border-slate-800">
                    <tr>
                        <th class="px-6 py-4">Kode Booking</th>
                        <th class="px-6 py-4">Lapangan</th>
                        <th class="px-6 py-4">Jadwal</th>
                        <th class="px-6 py-4">Total</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/80">
                    @forelse($bookings as $booking)
                        <tr class="hover:bg-white/[0.02]">
                            <td class="px-6 py-4 font-mono text-xs font-bold text-lime-400">{{ $booking->booking_code }}</td>
                            <td class="px-6 py-4">
                                <p class="font-bold text-white">{{ $booking->court->name }}</p>
                                <p class="text-xs text-slate-400">{{ $booking->court->courtType->name }}</p>
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-300">
                                <p>{{ $booking->booking_date->translatedFormat('d M Y') }}</p>
                                <p class="text-slate-400">{{ substr($booking->start_time, 0, 5) }}–{{ substr($booking->end_time, 0, 5) }} ({{ $booking->duration_hours }} jam)</p>
                            </td>
                            <td class="px-6 py-4 font-bold text-white">Rp{{ number_format($booking->total_amount, 0, ',', '.') }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-full border text-xs font-bold {{ $booking->statusBadgeClass() }}">
                                    {{ $booking->statusLabel() }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('customer.bookings.show', $booking) }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-navy-900 border border-slate-700 text-xs font-bold text-slate-200 hover:border-lime-400">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-slate-400">Belum ada riwayat transaksi yang sesuai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>{{ $bookings->links() }}</div>
</div>
@endsection
