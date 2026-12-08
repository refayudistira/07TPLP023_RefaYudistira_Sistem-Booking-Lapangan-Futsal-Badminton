@extends('layouts.customer')

@section('title', 'Profil Saya — CourtEase')

@section('breadcrumb')
    <a href="{{ route('customer.home') }}" class="hover:text-white">Beranda</a>
    <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
    <span class="text-lime-400 font-semibold">Profil Pelanggan</span>
@endsection

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div>
        <p class="text-xs font-bold uppercase tracking-widest text-lime-400">Pengaturan Akun</p>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-white mt-1">Profil Pelanggan</h1>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="rounded-3xl bg-navy-800 border border-slate-800 p-6">
            <h2 class="text-base font-extrabold text-white mb-4">Informasi Pribadi</h2>
            <form action="{{ route('customer.profile.update') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-sm text-white focus:outline-none focus:border-lime-400">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="w-full px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-sm text-white focus:outline-none focus:border-lime-400">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">No. WhatsApp / HP</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" required
                           class="w-full px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-sm text-white focus:outline-none focus:border-lime-400">
                </div>
                <button type="submit" class="w-full py-3 rounded-xl bg-lime-400 text-navy-950 font-extrabold text-sm hover:bg-lime-300 transition">
                    Simpan Perubahan Profil
                </button>
            </form>
        </div>

        <div class="rounded-3xl bg-navy-800 border border-slate-800 p-6">
            <h2 class="text-base font-extrabold text-white mb-4">Ubah Password</h2>
            <form action="{{ route('customer.profile.password') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Password Saat Ini</label>
                    <input type="password" name="current_password" required
                           class="w-full px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-sm text-white focus:outline-none focus:border-lime-400">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Password Baru</label>
                    <input type="password" name="password" required
                           class="w-full px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-sm text-white focus:outline-none focus:border-lime-400">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" required
                           class="w-full px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-sm text-white focus:outline-none focus:border-lime-400">
                </div>
                <button type="submit" class="w-full py-3 rounded-xl bg-navy-900 border border-slate-700 text-white font-extrabold text-sm hover:border-lime-400 transition">
                    Perbarui Password
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
