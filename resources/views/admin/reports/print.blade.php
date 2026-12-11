<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan CourtEase</title>
    <style>
        body { font-family: Arial, sans-serif; color: #0f172a; margin: 32px; font-size: 12px; }
        h1 { margin: 0 0 4px; font-size: 20px; }
        .meta { color: #475569; margin-bottom: 20px; }
        .cards { display: flex; flex-wrap: wrap; gap: 16px; margin-bottom: 24px; }
        .card { flex: 1; min-width: 145px; border: 1px solid #cbd5e1; border-radius: 8px; padding: 12px; }
        .card small { color: #64748b; display: block; }
        .card strong { font-size: 16px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #cbd5e1; padding: 8px; text-align: left; }
        th { background: #f1f5f9; }
        .right { text-align: right; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 16px;">
        <button onclick="window.print()" style="padding:8px 16px;font-weight:bold;cursor:pointer;">Cetak / Simpan sebagai PDF</button>
    </div>

    <h1>Laporan Pendapatan & Booking — CourtEase</h1>
    <p class="meta">Periode: {{ $report['filters']['start_date'] }} s.d. {{ $report['filters']['end_date'] }} • Dicetak {{ now()->format('d/m/Y H:i') }}</p>
    <p class="meta">Total pembayaran dihitung dari transaksi berstatus Lunas. Booking yang dibatalkan tidak otomatis berarti dana telah direfund.</p>

    <div class="cards">
        <div class="card"><small>Total Pembayaran Diterima (Lunas)</small><strong>Rp{{ number_format($report['summary']['total_revenue'], 0, ',', '.') }}</strong></div>
        <div class="card"><small>Pembayaran Lunas dari Booking Batal</small><strong>Rp{{ number_format($report['summary']['cancelled_paid_revenue'], 0, ',', '.') }}</strong></div>
        <div class="card"><small>Booking Berhasil</small><strong>{{ $report['summary']['successful_bookings'] }}</strong></div>
        <div class="card"><small>Booking Dibatalkan</small><strong>{{ $report['summary']['cancelled_bookings'] }}</strong></div>
        <div class="card"><small>Total Jam Terpakai</small><strong>{{ $report['summary']['total_hours'] }} Jam</strong></div>
    </div>

    <h3>Rincian Transaksi</h3>
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Tanggal & Jam</th>
                <th>Pelanggan</th>
                <th>Lapangan</th>
                <th>Status Booking</th>
                <th>Status Pembayaran</th>
                <th class="right">Tagihan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($report['bookings'] as $b)
                <tr>
                    <td>{{ $b->booking_code }}</td>
                    <td>{{ $b->booking_date->format('d/m/Y') }} ({{ substr($b->start_time,0,5) }}–{{ substr($b->end_time,0,5) }})</td>
                    <td>{{ $b->user->name }}</td>
                    <td>{{ $b->court->name }}</td>
                    <td>{{ $b->statusLabel() }}</td>
                    <td>{{ $b->latestPayment?->statusLabel() ?? 'Belum ada pembayaran' }}</td>
                    <td class="right">Rp{{ number_format($b->total_amount, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
