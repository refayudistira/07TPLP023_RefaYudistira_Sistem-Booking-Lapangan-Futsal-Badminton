<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PaymentVerificationController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $search = $request->query('q');

        $payments = Payment::with(['booking.user', 'booking.court.courtType', 'verifier'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($search, function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('payment_code', 'like', "%{$search}%")
                        ->orWhereHas('booking', fn ($b) => $b->where('booking_code', 'like', "%{$search}%"));
                });
            })
            ->orderByRaw("CASE WHEN status = 'pending_verification' THEN 0 WHEN status = 'unpaid' THEN 1 ELSE 2 END")
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $pendingCount = Payment::where('status', Payment::STATUS_PENDING_VERIFICATION)->count();

        return view('admin.payments.index', compact('payments', 'status', 'search', 'pendingCount'));
    }

    public function show(Payment $payment): View
    {
        $payment->load(['booking.user', 'booking.court.courtType', 'booking.priceDetails', 'verifier']);

        return view('admin.payments.show', compact('payment'));
    }

    public function approve(Request $request, Payment $payment, PaymentService $paymentService): RedirectResponse
    {
        try {
            $paymentService->approvePayment($payment, $request->user());

            return redirect()->route('admin.payments.index')
                ->with('success', "Pembayaran {$payment->payment_code} disetujui dan jadwal booking telah dikonfirmasi.");
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        }
    }

    public function reject(Request $request, Payment $payment, PaymentService $paymentService): RedirectResponse
    {
        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'min:5', 'max:300'],
        ], [
            'rejection_reason.required' => 'Alasan penolakan wajib diisi agar pelanggan dapat memperbaiki bukti transfer.',
        ]);

        try {
            $paymentService->rejectPayment($payment, $request->user(), $validated['rejection_reason']);

            return redirect()->route('admin.payments.index')
                ->with('success', "Pembayaran {$payment->payment_code} ditolak. Pelanggan dapat mengunggah ulang bukti transfer.");
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        }
    }
}
