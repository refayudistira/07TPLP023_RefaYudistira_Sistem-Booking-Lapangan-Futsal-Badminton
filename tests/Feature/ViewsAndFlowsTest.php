<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\User;
use App\Services\AvailabilityService;
use App\Models\PricingRule;
use App\Services\ReportService;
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
        Storage::fake('local');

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

    public function test_payment_proofs_are_private_and_only_accessible_to_owner_or_admin(): void
    {
        $payment = Payment::whereNotNull('proof_path')->firstOrFail();
        $owner = $payment->booking->user;
        $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();
        $otherCustomer = User::where('role', User::ROLE_CUSTOMER)
            ->where('id', '!=', $owner->id)
            ->firstOrFail();

        $this->actingAs($owner)
            ->get(route('customer.payments.proof', $payment))
            ->assertOk();

        $this->actingAs($otherCustomer)
            ->get(route('customer.payments.proof', $payment))
            ->assertForbidden();

        $this->actingAs($admin)
            ->get(route('admin.payments.proof', $payment))
            ->assertOk();
    }

    public function test_paid_cancelled_booking_remains_visible_in_received_payment_report(): void
    {
        $booking = Booking::where('status', Booking::STATUS_COMPLETED)->firstOrFail();
        $payment = $booking->latestPayment;
        $this->assertNotNull($payment);
        $this->assertEquals(Payment::STATUS_PAID, $payment->status);

        $booking->update([
            'status' => Booking::STATUS_CANCELLED,
            'cancellation_reason' => 'Pembatalan untuk pengujian pencatatan pembayaran.',
            'cancelled_at' => now(),
        ]);

        $report = app(ReportService::class)->getReportData([
            'start_date' => $booking->booking_date->toDateString(),
            'end_date' => $booking->booking_date->toDateString(),
        ]);

        $this->assertSame((int) $payment->amount, $report['summary']['total_revenue']);
        $this->assertSame((int) $payment->amount, $report['summary']['cancelled_paid_revenue']);
        $this->assertSame(1, $report['summary']['cancelled_bookings']);
    }

    public function test_landing_page_displays_active_pricing_rules_from_database(): void
    {
        $rule = PricingRule::firstOrFail();
        $rule->update([
            'name' => 'Tarif Dinamis Uji Database',
            'price_per_hour' => 123456,
        ]);

        $this->get(route('landing'))
            ->assertOk()
            ->assertSee('Tarif Dinamis Uji Database')
            ->assertSee('Rp123.456/jam');
    }

}
