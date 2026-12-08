<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\UploadPaymentProofRequest;
use App\Models\BankAccount;
use App\Models\Booking;
use App\Services\AvailabilityService;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function create(Request $request, Booking $booking, AvailabilityService $availabilityService): View|RedirectResponse
    {
        if ($booking->user_id !== $request->user()->id) {
            abort(403);
        }

        $availabilityService->expireOverdueBookings($booking->court_id);
        $booking->refresh()->load(['court.courtType', 'priceDetails', 'latestPayment', 'payments']);

        if (! $booking->canUploadPayment()) {
            return redirect()
                ->route('customer.bookings.show', $booking)
                ->with('info', 'Status booking ini tidak memerlukan unggahan pembayaran baru.');
        }

        $bankAccounts = BankAccount::active()->get();

        return view('customer.payments.create', compact('booking', 'bankAccounts'));
    }

    public function store(
        UploadPaymentProofRequest $request,
        Booking $booking,
        PaymentService $paymentService
    ): RedirectResponse {
        if ($booking->user_id !== $request->user()->id) {
            abort(403);
        }

        try {
            $paymentService->uploadProof(
                $booking,
                $request->validated(),
                $request->file('proof')
            );

            return redirect()
                ->route('customer.bookings.show', $booking)
                ->with('success', 'Bukti pembayaran berhasil diunggah dan sedang menunggu verifikasi admin.');
        } catch (ValidationException $e) {
            return back()->withInput()->withErrors($e->errors());
        }
    }
}
