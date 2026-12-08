<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\User;
use App\Services\AvailabilityService;
use Database\Seeders\BankAccountSeeder;
use Database\Seeders\BookingSeeder;
use Database\Seeders\CourtSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ViewsAndFlowsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([
            UserSeeder::class,
            BankAccountSeeder::class,
            CourtSeeder::class,
            BookingSeeder::class,
        ]);
    }

    public function test_all_public_and_customer_pages_render_without_error(): void
    {
        $customer = User::where('email', 'rizky@courtease.id')->firstOrFail();
        $booking = Booking::where('user_id', $customer->id)
            ->where('status', Booking::STATUS_CONFIRMED)
            ->firstOrFail();

        $this->get(route('landing'))->assertOk();
        $this->get(route('courts.index'))->assertOk();
        $this->get(route('schedule.board'))->assertOk();
        $this->get(route('login'))->assertOk();
        $this->get(route('register'))->assertOk();

        $this->actingAs($customer)->get(route('customer.home'))->assertOk();
        $this->actingAs($customer)->get(route('customer.bookings.index'))->assertOk();
        $this->actingAs($customer)->get(route('customer.bookings.history'))->assertOk();
        $this->actingAs($customer)->get(route('customer.bookings.show', $booking))->assertOk();
        $this->actingAs($customer)->get(route('customer.profile.edit'))->assertOk();
    }

    public function test_all_admin_pages_render_without_error(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();
        $booking = Booking::firstOrFail();
        $payment = Payment::firstOrFail();

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('admin.courts.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.courts.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.courts.edit', $booking->court))->assertOk();
        $this->actingAs($admin)->get(route('admin.pricing.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.maintenances.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.bookings.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.bookings.show', $booking))->assertOk();
        $this->actingAs($admin)->get(route('admin.payments.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.payments.show', $payment))->assertOk();
        $this->actingAs($admin)->get(route('admin.reports.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.reports.print'))->assertOk();
        $this->actingAs($admin)->get(route('admin.users.index'))->assertOk();
    }

    public function test_payment_rejection_allows_reupload_and_overdue_booking_expires(): void
    {
        Storage::fake('public');

        $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();
        $customer = User::where('email', 'nadia@courtease.id')->firstOrFail();
        $pendingVerifBooking = Booking::where('status', Booking::STATUS_PENDING_VERIFICATION)->firstOrFail();
        $payment = $pendingVerifBooking->latestPayment;

        // Admin tolak bukti bayar
        $this->actingAs($admin)
            ->post(route('admin.payments.reject', $payment), [
                'rejection_reason' => 'Nominal transfer kurang jelas.',
            ])
            ->assertRedirect(route('admin.payments.index'));

        $pendingVerifBooking->refresh();
        $payment->refresh();
        $this->assertEquals(Booking::STATUS_PENDING_PAYMENT, $pendingVerifBooking->status);
        $this->assertEquals(Payment::STATUS_REJECTED, $payment->status);

        // Pelanggan dapat membuka halaman bayar & unggah ulang
        $this->actingAs($customer)
            ->get(route('customer.payments.create', $pendingVerifBooking))
            ->assertOk();

        $this->actingAs($customer)
            ->post(route('customer.payments.store', $pendingVerifBooking), [
                'bank_name' => 'Mandiri',
                'account_name' => 'Nadia Putri',
                'proof' => UploadedFile::fake()->create('ulang.pdf', 150, 'application/pdf'),
            ])
            ->assertRedirect(route('customer.bookings.show', $pendingVerifBooking));

        // Simulasikan booking pending_payment melewati expires_at
        $unpaidBooking = Booking::where('status', Booking::STATUS_PENDING_PAYMENT)->firstOrFail();
        $unpaidBooking->update(['expires_at' => now()->subMinutes(5)]);

        app(AvailabilityService::class)->expireOverdueBookings();
        $unpaidBooking->refresh();
        $this->assertEquals(Booking::STATUS_EXPIRED, $unpaidBooking->status);
    }
}
