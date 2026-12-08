@extends('layouts.admin')

@section('title', 'Pengaturan Akun — CourtEase')
@section('page_title', 'Pengaturan Akun & Rekening Pembayaran')
@section('page_subtitle', 'Kelola akun pengguna, profil administrator, dan rekening tujuan transfer')

@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Profil Admin --}}
        <div class="lg:col-span-5 rounded-3xl bg-navy-800 border border-slate-800 p-6">
            <h2 class="text-base font-extrabold text-white mb-4">Profil & Keamanan Admin</h2>
            <form action="{{ route('admin.account.update') }}" method="POST" class="space-y-3.5 text-sm">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-300 mb-1">Nama Admin</label>
                    <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required class="w-full px-3.5 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-white">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-300 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required class="w-full px-3.5 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-white">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-300 mb-1">No. HP</label>
                    <input type="text" name="phone" value="{{ old('phone', auth()->user()->phone) }}" class="w-full px-3.5 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-white">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-300 mb-1">Password Baru</label>
                        <input type="password" name="password" placeholder="Opsional" class="w-full px-3.5 py-2 rounded-xl bg-navy-900 border border-slate-700 text-white">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-300 mb-1">Konfirmasi</label>
                        <input type="password" name="password_confirmation" placeholder="Opsional" class="w-full px-3.5 py-2 rounded-xl bg-navy-900 border border-slate-700 text-white">
                    </div>
                </div>
                <button type="submit" class="w-full py-3 rounded-xl bg-lime-400 text-navy-950 font-extrabold">Simpan Pengaturan Admin</button>
            </form>
        </div>

        {{-- Rekening Tujuan Transfer --}}
        <div class="lg:col-span-7 rounded-3xl bg-navy-800 border border-slate-800 p-6 space-y-4">
            <h2 class="text-base font-extrabold text-white">Rekening Bank Tujuan Transfer</h2>
            <form action="{{ route('admin.bank-accounts.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-4 gap-2.5">
                @csrf
                <input type="text" name="bank_name" required placeholder="Bank (BCA/BRI)" class="px-3 py-2 rounded-xl bg-navy-900 border border-slate-700 text-xs text-white">
                <input type="text" name="account_number" required placeholder="Nomor Rekening" class="px-3 py-2 rounded-xl bg-navy-900 border border-slate-700 text-xs text-white">
                <input type="text" name="account_holder" required placeholder="Atas Nama" class="px-3 py-2 rounded-xl bg-navy-900 border border-slate-700 text-xs text-white">
                <button type="submit" class="px-4 py-2 rounded-xl bg-lime-400 text-navy-950 font-extrabold text-xs">Tambah</button>
            </form>

            <div class="space-y-2.5">
                @foreach($bankAccounts as $acc)
                    <div class="p-3.5 rounded-2xl bg-navy-900 border border-slate-800 flex items-center justify-between text-xs">
                        <div>
                            <p class="font-bold text-white">{{ $acc->bank_name }} — <span class="font-mono text-lime-400">{{ $acc->account_number }}</span></p>
                            <p class="text-slate-400">a.n. {{ $acc->account_holder }}</p>
                        </div>
                        <form action="{{ route('admin.bank-accounts.toggle', $acc) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-3 py-1 rounded-lg font-bold {{ $acc->is_active ? 'bg-lime-400/15 text-lime-400' : 'bg-slate-700 text-slate-300' }}">
                                {{ $acc->is_active ? 'Aktif' : 'Nonaktif' }}
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Manajemen Akun Pengguna --}}
    <div class="rounded-3xl bg-navy-800 border border-slate-800 overflow-hidden">
        <div class="p-5 border-b border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <h2 class="text-base font-extrabold text-white">Daftar Akun Pengguna</h2>
            <form action="{{ route('admin.users.index') }}" method="GET" class="flex gap-2">
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama / email..." class="px-3.5 py-2 rounded-xl bg-navy-900 border border-slate-700 text-xs text-white">
                <select name="role" class="px-3.5 py-2 rounded-xl bg-navy-900 border border-slate-700 text-xs text-white">
                    <option value="">Semua Role</option>
                    <option value="customer" @selected($role === 'customer')>Pelanggan</option>
                    <option value="admin" @selected($role === 'admin')>Admin</option>
                </select>
                <button type="submit" class="px-4 py-2 rounded-xl bg-lime-400 text-navy-950 font-extrabold text-xs">Filter</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-navy-950 uppercase text-slate-400 border-b border-slate-800">
                    <tr>
                        <th class="px-5 py-3.5">Nama</th>
                        <th class="px-5 py-3.5">Kontak</th>
                        <th class="px-5 py-3.5">Role</th>
                        <th class="px-5 py-3.5">Total Booking</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/80">
                    @foreach($users as $user)
                        <tr>
                            <td class="px-5 py-3.5 font-bold text-white">{{ $user->name }}</td>
                            <td class="px-5 py-3.5 text-slate-300">
                                <p>{{ $user->email }}</p>
                                <p class="text-slate-400">{{ $user->phone ?? '-' }}</p>
                            </td>
                            <td class="px-5 py-3.5 uppercase font-bold {{ $user->isAdmin() ? 'text-lime-400' : 'text-sky-400' }}">{{ $user->role }}</td>
                            <td class="px-5 py-3.5 text-slate-200">{{ $user->bookings_count }}</td>
                            <td class="px-5 py-3.5">
                                <span class="px-2.5 py-0.5 rounded-full font-bold {{ $user->is_active ? 'bg-lime-400/15 text-lime-400' : 'bg-rose-500/15 text-rose-400' }}">
                                    {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                @if($user->id !== auth()->id())
                                    <form action="{{ route('admin.users.toggle-status', $user) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 rounded-xl bg-navy-900 border border-slate-700 font-bold text-slate-200 hover:border-lime-400">
                                            {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div>{{ $users->links() }}</div>
</div>
@endsection
