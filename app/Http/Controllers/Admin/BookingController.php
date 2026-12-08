<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Court;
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

        $courtId = $request->query('court_id');
        $status = $request->query('status');
        $date = $request->query('date');
        $search = $request->query('q');

        $courts = Court::orderBy('name')->get();

        $bookings = Booking::with(['user', 'court.courtType', 'latestPayment'])
            ->when($courtId, fn ($q) => $q->where('court_id', $courtId))
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($date, fn ($q) => $q->whereDate('booking_date', $date))
            ->when($search, function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('booking_code', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
                });
            })
            ->orderByDesc('booking_date')
            ->orderByDesc('start_time')
            ->paginate(15)
            ->withQueryString();

        return view('admin.bookings.index', compact('bookings', 'courts', 'courtId', 'status', 'date', 'search'));
    }

    public function show(Booking $booking): View
    {
        $booking->load(['user', 'court.courtType', 'priceDetails', 'payments.verifier', 'canceller']);

        return view('admin.bookings.show', compact('booking'));
    }

    public function complete(Booking $booking): RedirectResponse
    {
        if ($booking->status !== Booking::STATUS_CONFIRMED) {
            return back()->withErrors([
                'booking' => 'Hanya booking berstatus Dikonfirmasi yang dapat diselesaikan.',
            ]);
        }

        $booking->update(['status' => Booking::STATUS_COMPLETED]);

        return back()->with('success', "Booking {$booking->booking_code} ditandai sebagai Selesai.");
    }

    public function cancel(Request $request, Booking $booking, BookingService $bookingService): RedirectResponse
    {
        $validated = $request->validate([
            'cancellation_reason' => ['required', 'string', 'min:5', 'max:300'],
        ]);

        try {
            $bookingService->cancelBooking($booking, $request->user(), $validated['cancellation_reason']);

            return back()->with('success', "Booking {$booking->booking_code} berhasil dibatalkan.");
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        }
    }
}
