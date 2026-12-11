@extends('layouts.admin')

@section('title', 'Dashboard Admin — CourtEase')
@section('page_title', 'Dashboard Ringkasan Arena')
@section('page_subtitle', 'Statistik operasional, antrian verifikasi, dan performa pendapatan real-time')

@push('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
@endpush

@section('content')
<div class="space-y-6">
    {{-- KPI Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4">
        <div class="rounded-2xl bg-navy-800 border border-slate-800 p-5">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-400">Total Lapangan</span>
                <div class="w-9 h-9 rounded-xl bg-lime-400/15 text-lime-400 flex items-center justify-center">
                    <i data-lucide="map-pin" class="w-4 h-4"></i>
                </div>
            </div>
            <p class="text-2xl font-extrabold text-white mt-2">{{ $dashboard['total_courts'] }}</p>
            <p class="text-[11px] text-lime-400 mt-1 font-semibold">{{ $dashboard['active_courts'] }} aktif beroperasi</p>
        </div>

        <div class="rounded-2xl bg-navy-800 border border-slate-800 p-5">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-400">Booking Hari Ini</span>
                <div class="w-9 h-9 rounded-xl bg-sky-500/15 text-sky-400 flex items-center justify-center">
                    <i data-lucide="calendar-check" class="w-4 h-4"></i>
                </div>
            </div>
            <p class="text-2xl font-extrabold text-white mt-2">{{ $dashboard['today_bookings'] }}</p>
            <p class="text-[11px] text-slate-400 mt-1">Jadwal aktif hari ini</p>
        </div>

        <div class="rounded-2xl bg-navy-800 border border-slate-800 p-5">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-400">Menunggu Pembayaran</span>
                <div class="w-9 h-9 rounded-xl bg-amber-500/15 text-amber-400 flex items-center justify-center">
                    <i data-lucide="hourglass" class="w-4 h-4"></i>
                </div>
            </div>
            <p class="text-2xl font-extrabold text-amber-400 mt-2">{{ $dashboard['pending_payments'] }}</p>
            <p class="text-[11px] text-slate-400 mt-1">Belum unggah bukti transfer</p>
        </div>

        <div class="rounded-2xl bg-navy-800 border border-slate-800 p-5">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-400">Menunggu Verifikasi</span>
                <div class="w-9 h-9 rounded-xl bg-rose-500/15 text-rose-400 flex items-center justify-center">
                    <i data-lucide="shield-alert" class="w-4 h-4"></i>
                </div>
            </div>
            <p class="text-2xl font-extrabold text-white mt-2">{{ $dashboard['pending_verifications'] }}</p>
            <a href="{{ route('admin.payments.index', ['status' => 'pending_verification']) }}" class="text-[11px] text-lime-400 font-bold hover:underline mt-1 inline-block">
                Periksa Antrian &rarr;
            </a>
        </div>

        <div class="rounded-2xl bg-gradient-to-br from-navy-800 to-navy-950 border border-lime-400/30 p-5">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-300">Pembayaran Diterima</span>
                <div class="w-9 h-9 rounded-xl bg-lime-400 text-navy-950 flex items-center justify-center">
                    <i data-lucide="wallet" class="w-4 h-4"></i>
                </div>
            </div>
            <p class="text-xl font-extrabold text-lime-400 mt-2">Rp{{ number_format($dashboard['total_revenue'], 0, ',', '.') }}</p>
            <p class="text-[11px] text-slate-400 mt-1">Bulan ini: Rp{{ number_format($dashboard['month_revenue'], 0, ',', '.') }}</p>
            <p class="text-[10px] text-slate-500 mt-1">Termasuk booking batal yang pembayarannya belum direfund.</p>
        </div>
    </div>

    {{-- Charts & Top Courts --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-8 rounded-3xl bg-navy-800 border border-slate-800 p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-base font-extrabold text-white">Grafik Pendapatan 7 Hari Terakhir</h2>
                    <p class="text-xs text-slate-400">Akumulasi pembayaran berstatus Lunas berdasarkan tanggal main</p>
                </div>
                <a href="{{ route('admin.reports.index') }}" class="text-xs font-bold text-lime-400 hover:underline">Laporan Lengkap</a>
            </div>
            <div class="h-72">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <div class="lg:col-span-4 rounded-3xl bg-navy-800 border border-slate-800 p-6 flex flex-col justify-between">
            <div>
                <h2 class="text-base font-extrabold text-white mb-1">Lapangan Paling Banyak Dipesan</h2>
                <p class="text-xs text-slate-400 mb-5">Berdasarkan booking terkonfirmasi & selesai</p>

                @php $maxBookings = max(1, (int) $dashboard['top_courts']->max('valid_bookings_count')); @endphp
                <div class="space-y-4">
                    @foreach($dashboard['top_courts'] as $court)
                        @php $pct = round(($court->valid_bookings_count / $maxBookings) * 100); @endphp
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-bold text-white truncate pr-2">{{ $court->name }}</span>
                                <span class="font-extrabold text-lime-400 shrink-0">{{ $court->valid_bookings_count }}x</span>
                            </div>
                            <div class="h-2 rounded-full bg-navy-950 overflow-hidden">
                                <div class="h-full rounded-full bg-lime-400" style="width: {{ $pct }}%"></div>
                            </div>
                            <p class="text-[11px] text-slate-400">Omzet: Rp{{ number_format($court->total_revenue_sum ?? 0, 0, ',', '.') }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Activity --}}
    <div class="rounded-3xl bg-navy-800 border border-slate-800 overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-800 flex items-center justify-between">
            <div>
                <h2 class="text-base font-extrabold text-white">Aktivitas Booking Terbaru</h2>
                <p class="text-xs text-slate-400">Transaksi terbaru yang masuk ke sistem</p>
            </div>
            <a href="{{ route('admin.bookings.index') }}" class="text-xs font-bold text-lime-400 hover:underline">Kelola Semua Booking</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-navy-950 text-xs uppercase text-slate-400 border-b border-slate-800">
                    <tr>
                        <th class="px-6 py-3.5">Kode</th>
                        <th class="px-6 py-3.5">Pelanggan</th>
                        <th class="px-6 py-3.5">Lapangan</th>
                        <th class="px-6 py-3.5">Jadwal</th>
                        <th class="px-6 py-3.5">Total</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/80">
                    @forelse($dashboard['recent_bookings'] as $booking)
                        <tr class="hover:bg-white/[0.02]">
                            <td class="px-6 py-3.5 font-mono text-xs font-bold text-lime-400">{{ $booking->booking_code }}</td>
                            <td class="px-6 py-3.5">
                                <p class="font-semibold text-white">{{ $booking->user->name }}</p>
                                <p class="text-xs text-slate-400">{{ $booking->user->phone ?? $booking->user->email }}</p>
                            </td>
                            <td class="px-6 py-3.5 text-xs text-slate-200">{{ $booking->court->name }}</td>
                            <td class="px-6 py-3.5 text-xs text-slate-300">
                                {{ $booking->booking_date->translatedFormat('d M Y') }} • {{ substr($booking->start_time, 0, 5) }}–{{ substr($booking->end_time, 0, 5) }}
                            </td>
                            <td class="px-6 py-3.5 font-bold text-white">Rp{{ number_format($booking->total_amount, 0, ',', '.') }}</td>
                            <td class="px-6 py-3.5">
                                <span class="px-2.5 py-1 rounded-full border text-[11px] font-bold {{ $booking->statusBadgeClass() }}">
                                    {{ $booking->statusLabel() }}
                                </span>
                            </td>
                            <td class="px-6 py-3.5 text-right">
                                <a href="{{ route('admin.bookings.show', $booking) }}" class="px-3 py-1.5 rounded-xl bg-navy-900 border border-slate-700 text-xs font-bold text-slate-200 hover:border-lime-400">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-slate-400">Belum ada aktivitas booking.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const ctx = document.getElementById('revenueChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($dashboard['chart_labels']),
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: @json($dashboard['chart_values']),
                    backgroundColor: 'rgba(163, 230, 53, 0.85)',
                    borderColor: '#A3E635',
                    borderRadius: 8,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: '#94A3B8', font: { size: 11 } }
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(148, 163, 184, 0.1)' },
                        ticks: {
                            color: '#94A3B8',
                            font: { size: 11 },
                            callback: (val) => 'Rp' + Number(val).toLocaleString('id-ID')
                        }
                    }
                }
            }
        });
    }
</script>
@endpush
@endsection
