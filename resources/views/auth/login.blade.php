@extends('layouts.customer')

@section('title', 'Masuk — CourtEase')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 py-12 sm:py-16">
    <div class="grid grid-cols-1 lg:grid-cols-12 rounded-3xl overflow-hidden bg-navy-800 border border-slate-800 shadow-2xl">
        <div class="lg:col-span-5 bg-navy-950 p-8 flex flex-col justify-between border-b lg:border-b-0 lg:border-r border-slate-800">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-lime-400/10 text-lime-400 text-xs font-bold mb-4">
                    <i data-lucide="shield-check" class="w-3.5 h-3.5"></i> Akses Aman
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-white">Selamat Datang Kembali di CourtEase</h1>
                <p class="text-sm text-slate-400 mt-3 leading-relaxed">
                    Masuk untuk melanjutkan pemesanan lapangan, mengunggah bukti pembayaran, atau mengelola arena olahraga.
                </p>
            </div>

            <div class="mt-8 p-4 rounded-2xl bg-navy-900 border border-slate-800 space-y-3">
                <p class="text-xs font-bold uppercase tracking-wider text-lime-400">Akun Demo (Development)</p>
                <div class="grid grid-cols-1 gap-2 text-xs">
                    <button type="button" onclick="fillDemo('rizky@courtease.id', 'password')"
                            class="text-left p-2.5 rounded-xl bg-navy-800 hover:border-lime-400/50 border border-slate-700 transition">
                        <span class="font-bold text-white block">Pelanggan Demo</span>
                        <span class="text-slate-400">rizky@courtease.id • password</span>
                    </button>
                    <button type="button" onclick="fillDemo('admin@courtease.id', 'password')"
                            class="text-left p-2.5 rounded-xl bg-navy-800 hover:border-lime-400/50 border border-slate-700 transition">
                        <span class="font-bold text-white block">Admin Demo</span>
                        <span class="text-slate-400">admin@courtease.id • password</span>
                    </button>
                </div>
            </div>
        </div>

        <div class="lg:col-span-7 p-8 sm:p-10">
            <h2 class="text-xl font-extrabold text-white mb-1">Masuk ke Akun Anda</h2>
            <p class="text-xs text-slate-400 mb-6">Belum punya akun? <a href="{{ route('register') }}" class="text-lime-400 font-bold hover:underline">Daftar sebagai pelanggan</a></p>

            <form action="{{ route('login.attempt') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                           class="w-full px-4 py-3 rounded-xl bg-navy-900 border border-slate-700 text-white placeholder-slate-500 focus:outline-none focus:border-lime-400 text-sm"
                           placeholder="nama@email.com">
                    @error('email')
                        <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Password</label>
                    <input type="password" id="password" name="password" required
                           class="w-full px-4 py-3 rounded-xl bg-navy-900 border border-slate-700 text-white placeholder-slate-500 focus:outline-none focus:border-lime-400 text-sm"
                           placeholder="••••••••">
                    @error('password')
                        <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between">
                    <label class="inline-flex items-center gap-2 text-xs text-slate-300 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded bg-navy-900 border-slate-700 text-lime-400 focus:ring-lime-400">
                        Ingat saya di perangkat ini
                    </label>
                </div>

                <button type="submit"
                        class="w-full py-3.5 rounded-xl bg-lime-400 text-navy-950 font-extrabold text-sm hover:bg-lime-300 shadow-lg shadow-lime-400/15 transition flex items-center justify-center gap-2">
                    <i data-lucide="log-in" class="w-4 h-4"></i>
                    Masuk Sekarang
                </button>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function fillDemo(email, password) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = password;
    }
</script>
@endpush
@endsection
