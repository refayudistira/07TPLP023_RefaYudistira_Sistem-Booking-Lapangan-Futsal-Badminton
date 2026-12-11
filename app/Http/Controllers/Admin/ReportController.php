<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Court;
use App\Models\CourtType;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request, ReportService $reportService): View
    {
        $filters = $request->only(['start_date', 'end_date', 'court_type_id', 'court_id', 'status']);
        $report = $reportService->getReportData($filters);
        $courtTypes = CourtType::orderBy('name')->get();
        $courts = Court::orderBy('name')->get();

        return view('admin.reports.index', compact('report', 'courtTypes', 'courts'));
    }

    public function print(Request $request, ReportService $reportService): View
    {
        $filters = $request->only(['start_date', 'end_date', 'court_type_id', 'court_id', 'status']);
        $report = $reportService->getReportData($filters);

        return view('admin.reports.print', compact('report'));
    }

    public function exportCsv(Request $request, ReportService $reportService): StreamedResponse
    {
        $filters = $request->only(['start_date', 'end_date', 'court_type_id', 'court_id', 'status']);
        $report = $reportService->getReportData($filters);

        $filename = sprintf(
            'laporan-courtease-%s-sd-%s.csv',
            $report['filters']['start_date'],
            $report['filters']['end_date']
        );

        return response()->streamDownload(function () use ($report) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM agar Excel membaca karakter dengan rapi
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Kode Booking',
                'Tanggal Main',
                'Jam Mulai',
                'Jam Selesai',
                'Durasi (Jam)',
                'Pelanggan',
                'Olahraga',
                'Lapangan',
                'Status Booking',
                'Status Pembayaran',
                'Jumlah Pembayaran Lunas (Rp)',
            ]);

            foreach ($report['bookings'] as $booking) {
                fputcsv($handle, [
                    $booking->booking_code,
                    $booking->booking_date->format('Y-m-d'),
                    substr($booking->start_time, 0, 5),
                    substr($booking->end_time, 0, 5),
                    $booking->duration_hours,
                    $booking->user->name ?? '-',
                    $booking->court->courtType->name ?? '-',
                    $booking->court->name ?? '-',
                    $booking->statusLabel(),
                    $booking->latestPayment?->statusLabel() ?? 'Belum ada pembayaran',
                    $booking->latestPayment?->status === \App\Models\Payment::STATUS_PAID
                        ? $booking->latestPayment->amount
                        : 0,
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
