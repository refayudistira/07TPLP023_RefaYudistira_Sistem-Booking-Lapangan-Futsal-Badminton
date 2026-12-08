@extends('layouts.customer')

@section('title', 'Daftar Akun Pelanggan — CourtEase')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 py-12">
    <div class="rounded-3xl bg-navy-800 border border-slate-800 p-8 sm:p-10 shadow-2xl">
        <div class="mb-6">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-lime-400/10 text-lime-400 text-xs font-bold mb-3">
                <i data-lucide="user-plus" class="w-3.5 h-3.5"></i> Registrasi Pelanggan
            </span>
            <h1 class="text-2xl font-extrabold text-white">Buat Akun CourtEase</h1>
            <p class="text-xs text-slate-400 mt-1">Sudah memiliki akun? <a href="{{ route('login') }}" class="text-lime-400 font-bold hover:underline">Masuk di sini</a></p>
        </div>

        <form action="{{ route('register.store') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Nama Lengkap</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                       class="w-full px-4 py-3 rounded-xl bg-navy-900 border border-slate-700 text-white text-sm focus:outline-none focus:border-lime-400"
                       placeholder="Contoh: Rizky Pratama">
                @error('name') <p class="text-xs text-rose-400 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
                           class="w-full px-4 py-3 rounded-xl bg-navy-900 border border-slate-700 text-white text-sm focus:outline-none focus:border-lime-400"
                           placeholder="nama@email.com">
                    @error('email') <p class="text-xs text-rose-400 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="phone" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">No. WhatsApp / HP</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}" required
                           class="w-full px-4 py-3 rounded-xl bg-navy-900 border border-slate-700 text-white text-sm focus:outline-none focus:border-lime-400"
                           placeholder="0812xxxxxxxx">
                    @error('phone') <p class="text-xs text-rose-400 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Password</label>
                    <input type="password" id="password" name="password" required
                           class="w-full px-4 py-3 rounded-xl bg-navy-900 border border-slate-700 text-white text-sm focus:outline-none focus:border-lime-400"
                           placeholder="Minimal 8 karakter">
                    @error('password') <p class="text-xs text-rose-400 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Konfirmasi Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                           class="w-full px-4 py-3 rounded-xl bg-navy-900 border border-slate-700 text-white text-sm focus:outline-none focus:border-lime-400"
                           placeholder="Ulangi password">
                </div>
            </div>

            <button type="submit"
                    class="w-full py-3.5 rounded-xl bg-lime-400 text-navy-950 font-extrabold text-sm hover:bg-lime-300 transition flex items-center justify-center gap-2">
                <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                Daftar & Mulai Booking
            </button>
        </form>
    </div>
</div>
@endsection
