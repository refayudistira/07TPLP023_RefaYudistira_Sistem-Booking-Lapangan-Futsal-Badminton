<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingRequest;
use App\Models\BankAccount;
use App\Models\Booking;
use App\Services\AvailabilityService;
use App\Services\BookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request, AvailabilityService $availabilityService): View
    {
        $availabilityService->expireOverdueBookings();

        $bookings = Booking::with(['court.courtType', 'latestPayment', 'priceDetails'])
            ->where('user_id', $request->user()->id)
            ->whereIn('status', Booking::BLOCKING_STATUSES)
            ->orderBy('booking_date')
            ->orderBy('start_time')
            ->paginate(10);

        return view('customer.bookings.index', compact('bookings'));
    }

    public function history(Request $request, AvailabilityService $availabilityService): View
    {
        $availabilityService->expireOverdueBookings();

        $status = $request->query('status');
        $search = $request->query('q');

        $bookings = Booking::with(['court.courtType', 'latestPayment'])
            ->where('user_id', $request->user()->id)
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($search, function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('booking_code', 'like', "%{$search}%")
                        ->orWhereHas('court', fn ($c) => $c->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('customer.bookings.history', compact('bookings', 'status', 'search'));
    }

    public function store(StoreBookingRequest $request, BookingService $bookingService): RedirectResponse
    {
        try {
            $booking = $bookingService->createBooking(
                $request->user(),
                (int) $request->validated('court_id'),
                $request->validated('booking_date'),
                $request->validated('start_time'),
                $request->validated('end_time'),
                $request->validated('notes')
            );

            return redirect()
                ->route('customer.bookings.show', $booking)
                ->with('success', "Booking {$booking->booking_code} berhasil dibuat! Silakan selesaikan pembayaran sebelum batas waktu berakhir.");
        } catch (ValidationException $e) {
            return back()
                ->withInput()
                ->withErrors($e->errors());
        }
    }

    public function show(Request $request, Booking $booking, AvailabilityService $availabilityService): View
    {
        if ($booking->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak berhak melihat detail booking ini.');
        }

        $availabilityService->expireOverdueBookings($booking->court_id);
        $booking->refresh()->load(['court.courtType', 'priceDetails', 'payments.verifier', 'latestPayment']);
        $bankAccounts = BankAccount::active()->get();

        return view('customer.bookings.show', compact('booking', 'bankAccounts'));
    }

    public function cancel(Request $request, Booking $booking, BookingService $bookingService): RedirectResponse
    {
        $validated = $request->validate([
            'cancellation_reason' => ['required', 'string', 'min:5', 'max:300'],
        ], [
            'cancellation_reason.required' => 'Alasan pembatalan wajib diisi.',
            'cancellation_reason.min' => 'Alasan pembatalan minimal 5 karakter.',
        ]);

        try {
            $bookingService->cancelBooking($booking, $request->user(), $validated['cancellation_reason']);

            return redirect()
                ->route('customer.bookings.show', $booking)
                ->with('success', 'Booking berhasil dibatalkan dan slot jadwal telah dilepaskan.');
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        }
    }
}
