@extends('layouts.admin')

@section('title', 'Periksa Pembayaran '.$payment->payment_code.' — CourtEase')
@section('page_title', 'Verifikasi Bukti Pembayaran')
@section('page_subtitle', $payment->payment_code.' • Booking '.$payment->booking->booking_code)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-6 rounded-3xl bg-navy-800 border border-slate-800 p-6 space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-base font-extrabold text-white">Bukti Transfer Terunggah</h2>
            <span class="px-3 py-1 rounded-full border text-xs font-bold {{ $payment->statusBadgeClass() }}">{{ $payment->statusLabel() }}</span>
        </div>

        @if($payment->proof_path)
            <div class="rounded-2xl bg-navy-950 border border-slate-800 p-4 text-center">
                @if(\Illuminate\Support\Str::endsWith(strtolower($payment->proof_path), '.pdf'))
                    <a href="{{ route('admin.payments.proof', $payment) }}" target="_blank" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-lime-400 text-navy-950 font-extrabold text-sm">
                        <i data-lucide="file-text" class="w-4 h-4"></i> Buka File Bukti PDF
                    </a>
                @else
                    <img src="{{ route('admin.payments.proof', $payment) }}" alt="Bukti Pembayaran" class="max-h-[460px] mx-auto rounded-xl object-contain">
                @endif
            </div>
        @else
            <div class="rounded-2xl bg-navy-900 border border-dashed border-slate-700 p-10 text-center text-sm text-slate-400">
                Pelanggan belum mengunggah file bukti pembayaran.
            </div>
        @endif
    </div>

    <div class="lg:col-span-6 space-y-6">
        <div class="rounded-3xl bg-navy-800 border border-slate-800 p-6 space-y-3 text-sm">
            <h2 class="text-base font-extrabold text-white">Informasi Transaksi</h2>
            <div class="flex justify-between py-2 border-b border-slate-800">
                <span class="text-slate-400">Pelanggan</span>
                <span class="font-bold text-white">{{ $payment->booking->user->name }}</span>
            </div>
            <div class="flex justify-between py-2 border-b border-slate-800">
                <span class="text-slate-400">Lapangan</span>
                <span class="font-bold text-white">{{ $payment->booking->court->name }}</span>
            </div>
            <div class="flex justify-between py-2 border-b border-slate-800">
                <span class="text-slate-400">Jadwal Main</span>
                <span class="font-bold text-white">{{ $payment->booking->booking_date->translatedFormat('d M Y') }} • {{ substr($payment->booking->start_time, 0, 5) }}–{{ substr($payment->booking->end_time, 0, 5) }}</span>
            </div>
            <div class="flex justify-between py-2 border-b border-slate-800">
                <span class="text-slate-400">Bank & Pengirim</span>
                <span class="font-bold text-white">{{ $payment->bank_name ?? '-' }} • {{ $payment->account_name ?? '-' }}</span>
            </div>
            <div class="flex justify-between py-2 border-b border-slate-800">
                <span class="text-slate-400">Referensi</span>
                <span class="font-mono text-slate-300">{{ $payment->transfer_reference ?? '-' }}</span>
            </div>
            <div class="flex justify-between pt-2">
                <span class="font-bold text-slate-300">Nominal Tagihan</span>
                <span class="text-2xl font-extrabold text-lime-400">Rp{{ number_format($payment->amount, 0, ',', '.') }}</span>
            </div>
        </div>

        @if($payment->status === \App\Models\Payment::STATUS_PENDING_VERIFICATION)
            <div class="rounded-3xl bg-navy-800 border border-slate-800 p-6 space-y-4">
                <h3 class="text-sm font-extrabold uppercase text-white">Keputusan Verifikasi</h3>

                <form action="{{ route('admin.payments.approve', $payment) }}" method="POST" id="approvePaymentForm">
                    @csrf
                    <button type="button" onclick="confirmAction('approvePaymentForm', 'Setujui Pembayaran?', 'Status booking akan langsung berubah menjadi Dikonfirmasi.', 'Ya, Setujui', 'question')"
                            class="w-full py-3.5 rounded-xl bg-lime-400 text-navy-950 font-extrabold text-sm hover:bg-lime-300 transition">
                        Setujui Pembayaran & Konfirmasi Booking
                    </button>
                </form>

                <form action="{{ route('admin.payments.reject', $payment) }}" method="POST" class="space-y-3 pt-4 border-t border-slate-800">
                    @csrf
                    <label class="block text-xs font-bold uppercase text-rose-400">Atau Tolak Pembayaran</label>
                    <textarea name="rejection_reason" rows="2" required placeholder="Tuliskan alasan penolakan (mis. nominal transfer tidak sesuai / bukti buram)..."
                              class="w-full px-3.5 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-sm text-white"></textarea>
                    <button type="submit" class="w-full py-3 rounded-xl bg-rose-500/15 border border-rose-500/40 text-rose-400 font-extrabold text-sm hover:bg-rose-500 hover:text-white transition">
                        Tolak Bukti Pembayaran
                    </button>
                </form>
            </div>
        @endif
    </div>
</div>
@endsection
