@extends('layouts.admin')

@section('title', 'Laporan & Analitik — CourtEase')
@section('page_title', 'Laporan Pendapatan & Penggunaan Lapangan')
@section('page_subtitle', 'Analisis performa per periode, jenis olahraga, dan lapangan dari database')

@push('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
@endpush

@section('content')
<div class="space-y-6">
    {{-- Filter & Export Toolbar --}}
    <form action="{{ route('admin.reports.index') }}" method="GET" class="rounded-3xl bg-navy-800 border border-slate-800 p-5 flex flex-wrap gap-3 items-end justify-between">
        <div class="flex flex-wrap gap-3 items-end">
            <div>
                <label class="block text-[11px] font-bold uppercase text-slate-400 mb-1">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ $report['filters']['start_date'] }}" class="px-3.5 py-2 rounded-xl bg-navy-900 border border-slate-700 text-xs text-white">
            </div>
            <div>
                <label class="block text-[11px] font-bold uppercase text-slate-400 mb-1">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ $report['filters']['end_date'] }}" class="px-3.5 py-2 rounded-xl bg-navy-900 border border-slate-700 text-xs text-white">
            </div>
            <div>
                <label class="block text-[11px] font-bold uppercase text-slate-400 mb-1">Jenis Olahraga</label>
                <select name="court_type_id" class="px-3.5 py-2 rounded-xl bg-navy-900 border border-slate-700 text-xs text-white">
                    <option value="">Semua Olahraga</option>
                    @foreach($courtTypes as $type)
                        <option value="{{ $type->id }}" @selected((string)$report['filters']['court_type_id'] === (string)$type->id)>{{ $type->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-bold uppercase text-slate-400 mb-1">Lapangan</label>
                <select name="court_id" class="px-3.5 py-2 rounded-xl bg-navy-900 border border-slate-700 text-xs text-white">
                    <option value="">Semua Lapangan</option>
                    @foreach($courts as $court)
                        <option value="{{ $court->id }}" @selected((string)$report['filters']['court_id'] === (string)$court->id)>{{ $court->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-bold uppercase text-slate-400 mb-1">Status</label>
                <select name="status" class="px-3.5 py-2 rounded-xl bg-navy-900 border border-slate-700 text-xs text-white">
                    <option value="">Semua Status</option>
                    <option value="confirmed" @selected($report['filters']['status'] === 'confirmed')>Dikonfirmasi</option>
                    <option value="completed" @selected($report['filters']['status'] === 'completed')>Selesai</option>
                    <option value="cancelled" @selected($report['filters']['status'] === 'cancelled')>Dibatalkan</option>
                    <option value="pending_payment" @selected($report['filters']['status'] === 'pending_payment')>Menunggu Pembayaran</option>
                </select>
            </div>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-lime-400 text-navy-950 font-extrabold text-xs hover:bg-lime-300">Terapkan Filter</button>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('admin.reports.export-csv', request()->query()) }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-xs font-bold text-white hover:border-lime-400">
                <i data-lucide="download" class="w-4 h-4 text-lime-400"></i> Ekspor Excel (CSV)
            </a>
            <a href="{{ route('admin.reports.print', request()->query()) }}" target="_blank" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-xs font-bold text-white hover:border-lime-400">
                <i data-lucide="printer" class="w-4 h-4 text-lime-400"></i> Cetak / PDF
            </a>
        </div>
    </form>

    {{-- Summary KPIs --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4">
        <div class="rounded-2xl bg-navy-800 border border-slate-800 p-5">
            <p class="text-xs text-slate-400">Total Pembayaran Diterima (Lunas)</p>
            <p class="text-2xl font-extrabold text-lime-400 mt-1">Rp{{ number_format($report['summary']['total_revenue'], 0, ',', '.') }}</p>
        </div>
        <div class="rounded-2xl bg-navy-800 border border-slate-800 p-5">
            <p class="text-xs text-slate-400">Pembayaran Lunas dari Booking Batal</p>
            <p class="text-xl font-extrabold text-amber-400 mt-1">Rp{{ number_format($report['summary']['cancelled_paid_revenue'], 0, ',', '.') }}</p>
            <p class="text-[10px] text-slate-500 mt-1">Belum dikurangi refund di luar sistem.</p>
        </div>
        <div class="rounded-2xl bg-navy-800 border border-slate-800 p-5">
            <p class="text-xs text-slate-400">Booking Berhasil</p>
            <p class="text-2xl font-extrabold text-white mt-1">{{ $report['summary']['successful_bookings'] }} <span class="text-xs font-normal text-slate-400">({{ $report['summary']['total_hours'] }} jam)</span></p>
        </div>
        <div class="rounded-2xl bg-navy-800 border border-slate-800 p-5">
            <p class="text-xs text-slate-400">Booking Dibatalkan</p>
            <p class="text-2xl font-extrabold text-rose-400 mt-1">{{ $report['summary']['cancelled_bookings'] }}</p>
        </div>
        <div class="rounded-2xl bg-navy-800 border border-slate-800 p-5">
            <p class="text-xs text-slate-400">Total Seluruh Transaksi</p>
            <p class="text-2xl font-extrabold text-white mt-1">{{ $report['summary']['total_bookings'] }}</p>
        </div>
    </div>

    {{-- Charts --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-8 rounded-3xl bg-navy-800 border border-slate-800 p-6">
            <h2 class="text-base font-extrabold text-white mb-4">Tren Pendapatan Periode Terpilih</h2>
            <div class="h-64"><canvas id="reportTrendChart"></canvas></div>
        </div>
        <div class="lg:col-span-4 rounded-3xl bg-navy-800 border border-slate-800 p-6 space-y-4">
            <h2 class="text-base font-extrabold text-white">Rekap Per Jenis Olahraga</h2>
            <div class="space-y-3">
                @foreach($report['by_sport'] as $sportRow)
                    <div class="p-4 rounded-2xl bg-navy-900 border border-slate-800">
                        <div class="flex justify-between items-center">
                            <span class="font-bold text-white">{{ $sportRow['name'] }}</span>
                            <span class="text-xs font-bold text-lime-400">Rp{{ number_format($sportRow['revenue'], 0, ',', '.') }}</span>
                        </div>
                        <p class="text-xs text-slate-400 mt-1">{{ $sportRow['successful_bookings'] }} booking berhasil • {{ $sportRow['total_hours'] }} jam bermain</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Breakdown Per Lapangan --}}
    <div class="rounded-3xl bg-navy-800 border border-slate-800 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-800">
            <h2 class="text-base font-extrabold text-white">Laporan Per Lapangan</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-navy-950 uppercase text-slate-400 border-b border-slate-800">
                    <tr>
                        <th class="px-5 py-3.5">Lapangan</th>
                        <th class="px-5 py-3.5">Olahraga</th>
                        <th class="px-5 py-3.5">Berhasil</th>
                        <th class="px-5 py-3.5">Dibatalkan</th>
                        <th class="px-5 py-3.5">Total Jam</th>
                        <th class="px-5 py-3.5 text-right">Pendapatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/80">
                    @foreach($report['by_court'] as $row)
                        <tr>
                            <td class="px-5 py-3.5 font-bold text-white">{{ $row['court_name'] }}</td>
                            <td class="px-5 py-3.5 text-slate-300">{{ $row['sport_name'] }}</td>
                            <td class="px-5 py-3.5 text-lime-400 font-bold">{{ $row['successful_bookings'] }}</td>
                            <td class="px-5 py-3.5 text-rose-400">{{ $row['cancelled_bookings'] }}</td>
                            <td class="px-5 py-3.5 text-slate-200">{{ $row['total_hours'] }} jam</td>
                            <td class="px-5 py-3.5 text-right font-extrabold text-white">Rp{{ number_format($row['revenue'], 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Detail Transactions Table --}}
    <div class="rounded-3xl bg-navy-800 border border-slate-800 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-800">
            <h2 class="text-base font-extrabold text-white">Rincian Transaksi Booking</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-navy-950 uppercase text-slate-400 border-b border-slate-800">
                    <tr>
                        <th class="px-5 py-3.5">Kode</th>
                        <th class="px-5 py-3.5">Tanggal</th>
                        <th class="px-5 py-3.5">Pelanggan</th>
                        <th class="px-5 py-3.5">Lapangan</th>
                        <th class="px-5 py-3.5">Status Booking</th>
                        <th class="px-5 py-3.5">Status Pembayaran</th>
                        <th class="px-5 py-3.5 text-right">Tagihan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/80">
                    @forelse($report['bookings'] as $b)
                        <tr>
                            <td class="px-5 py-3.5 font-mono font-bold text-lime-400">{{ $b->booking_code }}</td>
                            <td class="px-5 py-3.5 text-slate-300">{{ $b->booking_date->format('d/m/Y') }} ({{ substr($b->start_time, 0, 5) }}–{{ substr($b->end_time, 0, 5) }})</td>
                            <td class="px-5 py-3.5 text-white">{{ $b->user->name }}</td>
                            <td class="px-5 py-3.5 text-slate-300">{{ $b->court->name }}</td>
                            <td class="px-5 py-3.5"><span class="px-2 py-0.5 rounded-full border {{ $b->statusBadgeClass() }}">{{ $b->statusLabel() }}</span></td>
                            <td class="px-5 py-3.5">
                                @if($b->latestPayment)
                                    <span class="px-2 py-0.5 rounded-full border {{ $b->latestPayment->statusBadgeClass() }}">{{ $b->latestPayment->statusLabel() }}</span>
                                @else
                                    <span class="text-slate-500">Belum ada</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right font-bold text-white">Rp{{ number_format($b->total_amount, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-5 py-8 text-center text-slate-400">Tidak ada data transaksi pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const trendCtx = document.getElementById('reportTrendChart');
    if (trendCtx) {
        new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: @json($report['trend_labels']),
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: @json($report['trend_revenue']),
                    borderColor: '#A3E635',
                    backgroundColor: 'rgba(163, 230, 53, 0.15)',
                    fill: true,
                    tension: 0.35,
                    pointRadius: 4,
                    pointBackgroundColor: '#A3E635',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false }, ticks: { color: '#94A3B8' } },
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(148,163,184,0.1)' },
                        ticks: { color: '#94A3B8', callback: v => 'Rp' + Number(v).toLocaleString('id-ID') }
                    }
                }
            }
        });
    }
</script>
@endpush
@endsection
