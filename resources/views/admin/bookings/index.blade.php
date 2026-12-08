@extends('layouts.admin')

@section('title', 'Jadwal Booking — CourtEase')
@section('page_title', 'Manajemen Jadwal Booking')
@section('page_subtitle', 'Pantau seluruh pemesanan, konfirmasi penyelesaian sesi, atau kelola pembatalan')

@section('content')
<div class="space-y-6">
    <form action="{{ route('admin.bookings.index') }}" method="GET" class="rounded-2xl bg-navy-800 border border-slate-800 p-4 flex flex-wrap gap-2.5">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari kode booking / nama pelanggan..."
               class="flex-1 min-w-[200px] px-3.5 py-2 rounded-xl bg-navy-900 border border-slate-700 text-xs text-white">
        <select name="court_id" class="px-3.5 py-2 rounded-xl bg-navy-900 border border-slate-700 text-xs text-white">
            <option value="">Semua Lapangan</option>
            @foreach($courts as $court)
                <option value="{{ $court->id }}" @selected((string)$courtId === (string)$court->id)>{{ $court->name }}</option>
            @endforeach
        </select>
        <input type="date" name="date" value="{{ $date }}" class="px-3.5 py-2 rounded-xl bg-navy-900 border border-slate-700 text-xs text-white">
        <select name="status" class="px-3.5 py-2 rounded-xl bg-navy-900 border border-slate-700 text-xs text-white">
            <option value="">Semua Status</option>
            <option value="pending_payment" @selected($status === 'pending_payment')>Menunggu Pembayaran</option>
            <option value="pending_verification" @selected($status === 'pending_verification')>Menunggu Verifikasi</option>
            <option value="confirmed" @selected($status === 'confirmed')>Dikonfirmasi</option>
            <option value="completed" @selected($status === 'completed')>Selesai</option>
            <option value="cancelled" @selected($status === 'cancelled')>Dibatalkan</option>
            <option value="expired" @selected($status === 'expired')>Kedaluwarsa</option>
        </select>
        <button type="submit" class="px-5 py-2 rounded-xl bg-lime-400 text-navy-950 text-xs font-extrabold">Filter</button>
    </form>

    <div class="rounded-3xl bg-navy-800 border border-slate-800 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-navy-950 uppercase text-slate-400 border-b border-slate-800">
                    <tr>
                        <th class="px-5 py-4">Kode</th>
                        <th class="px-5 py-4">Pelanggan</th>
                        <th class="px-5 py-4">Lapangan</th>
                        <th class="px-5 py-4">Jadwal Main</th>
                        <th class="px-5 py-4">Total</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/80">
                    @forelse($bookings as $booking)
                        <tr class="hover:bg-white/[0.02]">
                            <td class="px-5 py-4 font-mono font-bold text-lime-400">{{ $booking->booking_code }}</td>
                            <td class="px-5 py-4">
                                <p class="font-bold text-white">{{ $booking->user->name }}</p>
                                <p class="text-slate-400">{{ $booking->user->phone ?? $booking->user->email }}</p>
                            </td>
                            <td class="px-5 py-4 text-slate-200">{{ $booking->court->name }}</td>
                            <td class="px-5 py-4 text-slate-300">
                                <p class="font-semibold">{{ $booking->booking_date->translatedFormat('d M Y') }}</p>
                                <p class="text-slate-400">{{ substr($booking->start_time, 0, 5) }}–{{ substr($booking->end_time, 0, 5) }} ({{ $booking->duration_hours }} jam)</p>
                            </td>
                            <td class="px-5 py-4 font-bold text-white">Rp{{ number_format($booking->total_amount, 0, ',', '.') }}</td>
                            <td class="px-5 py-4">
                                <span class="px-2.5 py-1 rounded-full border font-bold {{ $booking->statusBadgeClass() }}">
                                    {{ $booking->statusLabel() }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('admin.bookings.show', $booking) }}" class="px-3 py-1.5 rounded-xl bg-navy-900 border border-slate-700 font-bold text-white hover:border-lime-400">
                                    Kelola
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-5 py-10 text-center text-slate-400">Tidak ada data booking.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>{{ $bookings->links() }}</div>
</div>
@endsection
