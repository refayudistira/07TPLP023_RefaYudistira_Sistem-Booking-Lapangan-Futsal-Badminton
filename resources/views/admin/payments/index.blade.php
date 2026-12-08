@extends('layouts.admin')

@section('title', 'Verifikasi Pembayaran — CourtEase')
@section('page_title', 'Verifikasi Pembayaran Manual')
@section('page_subtitle', 'Periksa bukti transfer pelanggan dan konfirmasi jadwal booking')

@section('content')
<div class="space-y-6">
    @if($pendingCount > 0)
        <div class="rounded-2xl bg-amber-500/10 border border-amber-500/30 p-4 flex items-center justify-between text-xs text-amber-300">
            <span class="font-bold flex items-center gap-2">
                <i data-lucide="bell-ring" class="w-4 h-4"></i>
                Ada {{ $pendingCount }} bukti pembayaran menunggu verifikasi Anda.
            </span>
        </div>
    @endif

    <form action="{{ route('admin.payments.index') }}" method="GET" class="rounded-2xl bg-navy-800 border border-slate-800 p-4 flex flex-wrap gap-2.5">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari kode pembayaran atau kode booking..."
               class="flex-1 min-w-[220px] px-3.5 py-2 rounded-xl bg-navy-900 border border-slate-700 text-xs text-white">
        <select name="status" class="px-3.5 py-2 rounded-xl bg-navy-900 border border-slate-700 text-xs text-white">
            <option value="">Semua Status</option>
            <option value="pending_verification" @selected($status === 'pending_verification')>Menunggu Verifikasi</option>
            <option value="paid" @selected($status === 'paid')>Lunas</option>
            <option value="rejected" @selected($status === 'rejected')>Ditolak</option>
            <option value="unpaid" @selected($status === 'unpaid')>Belum Bayar</option>
        </select>
        <button type="submit" class="px-5 py-2 rounded-xl bg-lime-400 text-navy-950 text-xs font-extrabold">Filter</button>
    </form>

    <div class="rounded-3xl bg-navy-800 border border-slate-800 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-navy-950 uppercase text-slate-400 border-b border-slate-800">
                    <tr>
                        <th class="px-5 py-4">Kode Bayar</th>
                        <th class="px-5 py-4">Booking & Pelanggan</th>
                        <th class="px-5 py-4">Nominal</th>
                        <th class="px-5 py-4">Info Transfer</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/80">
                    @forelse($payments as $payment)
                        <tr class="hover:bg-white/[0.02]">
                            <td class="px-5 py-4 font-mono font-bold text-lime-400">{{ $payment->payment_code }}</td>
                            <td class="px-5 py-4">
                                <p class="font-bold text-white">{{ $payment->booking->booking_code }} • {{ $payment->booking->user->name }}</p>
                                <p class="text-slate-400">{{ $payment->booking->court->name }} ({{ $payment->booking->booking_date->translatedFormat('d M Y') }})</p>
                            </td>
                            <td class="px-5 py-4 font-extrabold text-white">Rp{{ number_format($payment->amount, 0, ',', '.') }}</td>
                            <td class="px-5 py-4 text-slate-300">
                                @if($payment->bank_name)
                                    <p class="font-semibold">{{ $payment->bank_name }} — {{ $payment->account_name }}</p>
                                    <p class="text-slate-400">{{ $payment->uploaded_at?->translatedFormat('d M H:i') }}</p>
                                @else
                                    <span class="text-slate-500">Belum diunggah</span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <span class="px-2.5 py-1 rounded-full border font-bold {{ $payment->statusBadgeClass() }}">
                                    {{ $payment->statusLabel() }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('admin.payments.show', $payment) }}"
                                   class="px-3.5 py-1.5 rounded-xl {{ $payment->status === 'pending_verification' ? 'bg-lime-400 text-navy-950 font-extrabold' : 'bg-navy-900 border border-slate-700 text-white font-bold' }}">
                                    {{ $payment->status === 'pending_verification' ? 'Periksa Bukti' : 'Detail' }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-10 text-center text-slate-400">Belum ada data pembayaran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>{{ $payments->links() }}</div>
</div>
@endsection
