@extends('layouts.customer')

@section('title', 'Pembayaran '.$booking->booking_code.' — CourtEase')

@section('breadcrumb')
    <a href="{{ route('customer.bookings.index') }}" class="hover:text-white">Booking Saya</a>
    <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
    <a href="{{ route('customer.bookings.show', $booking) }}" class="hover:text-white">{{ $booking->booking_code }}</a>
    <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
    <span class="text-lime-400 font-semibold">Pembayaran</span>
@endsection

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="rounded-3xl bg-navy-800 border border-slate-800 p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-lime-400">Pembayaran Manual (Transfer Bank)</p>
            <h1 class="text-2xl font-extrabold text-white mt-1">{{ $booking->booking_code }} — {{ $booking->court->name }}</h1>
            <p class="text-xs text-slate-400 mt-1">{{ $booking->booking_date->translatedFormat('d M Y') }} • {{ substr($booking->start_time, 0, 5) }}–{{ substr($booking->end_time, 0, 5) }} WIB</p>
        </div>
        <div class="sm:text-right">
            <p class="text-xs text-slate-400">Total Tagihan</p>
            <p class="text-3xl font-extrabold text-lime-400">Rp{{ number_format($booking->total_amount, 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
        <div class="md:col-span-5 rounded-3xl bg-navy-800 border border-slate-800 p-6 space-y-4">
            <h2 class="text-sm font-extrabold uppercase tracking-wider text-white">1. Pilih Rekening Tujuan</h2>
            <p class="text-xs text-slate-400">Lakukan transfer sesuai nominal tepat hingga digit terakhir agar verifikasi lebih cepat.</p>

            <div class="space-y-3">
                @foreach($bankAccounts as $acc)
                    <div class="p-4 rounded-2xl bg-navy-900 border border-slate-800 space-y-1.5">
                        <div class="flex items-center justify-between">
                            <span class="px-2.5 py-0.5 rounded-md bg-lime-400/15 text-lime-400 text-xs font-extrabold">{{ $acc->bank_name }}</span>
                            <button type="button" onclick="copyText('{{ $acc->account_number }}')" class="text-[11px] font-bold text-slate-400 hover:text-lime-400">
                                Salin No. Rek
                            </button>
                        </div>
                        <p class="font-mono text-base font-extrabold text-white tracking-wide">{{ $acc->account_number }}</p>
                        <p class="text-xs text-slate-400">a.n. {{ $acc->account_holder }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="md:col-span-7 rounded-3xl bg-navy-800 border border-slate-800 p-6 sm:p-7">
            <h2 class="text-sm font-extrabold uppercase tracking-wider text-white mb-4">2. Unggah Bukti Transfer</h2>

            <form action="{{ route('customer.payments.store', $booking) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label for="bank_name" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Bank Pengirim</label>
                    <input type="text" id="bank_name" name="bank_name" value="{{ old('bank_name') }}" required
                           placeholder="Contoh: BCA, Mandiri, BRI, atau Dana/OVO"
                           class="w-full px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-sm text-white focus:outline-none focus:border-lime-400">
                    @error('bank_name') <p class="text-xs text-rose-400 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="account_name" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Nama Pemilik Rekening Pengirim</label>
                    <input type="text" id="account_name" name="account_name" value="{{ old('account_name', auth()->user()->name) }}" required
                           class="w-full px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-sm text-white focus:outline-none focus:border-lime-400">
                    @error('account_name') <p class="text-xs text-rose-400 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="transfer_reference" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Nomor Referensi / Catatan (Opsional)</label>
                    <input type="text" id="transfer_reference" name="transfer_reference" value="{{ old('transfer_reference') }}"
                           placeholder="Contoh: TRF-20261208-01"
                           class="w-full px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-sm text-white focus:outline-none focus:border-lime-400">
                </div>

                <div>
                    <label for="proof" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">File Bukti Transfer (JPG, PNG, WEBP, PDF • Maks 3 MB)</label>
                    <input type="file" id="proof" name="proof" accept=".jpg,.jpeg,.png,.webp,.pdf" required
                           class="w-full text-xs text-slate-300 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-extrabold file:bg-lime-400 file:text-navy-950 hover:file:bg-lime-300 bg-navy-900 border border-slate-700 rounded-xl p-1.5">
                    @error('proof') <p class="text-xs text-rose-400 mt-1">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="w-full py-3.5 rounded-xl bg-lime-400 text-navy-950 font-extrabold text-sm hover:bg-lime-300 transition flex items-center justify-center gap-2">
                    <i data-lucide="send" class="w-4 h-4"></i>
                    Kirim Bukti Pembayaran
                </button>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function copyText(text) {
        navigator.clipboard?.writeText(text);
        Swal.fire({
            toast: true, position: 'top-end', icon: 'success',
            title: 'Nomor rekening disalin: ' + text,
            showConfirmButton: false, timer: 2000,
            background: '#0F192E', color: '#F8FAFC', iconColor: '#A3E635',
        });
    }
</script>
@endpush
@endsection
