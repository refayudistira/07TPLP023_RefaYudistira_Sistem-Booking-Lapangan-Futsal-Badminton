<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Court;
use App\Models\CourtType;
use App\Models\Maintenance;
use App\Models\Payment;
use App\Models\PricingRule;
use App\Models\User;
use Database\Seeders\BankAccountSeeder;
use Database\Seeders\CourtSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CourtEaseFunctionalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([
            UserSeeder::class,
            BankAccountSeeder::class,
            CourtSeeder::class,
        ]);
    }

    public function test_01_customer_registration_succeeds(): void
    {
        $response = $this->post('/register', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '081298765432',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('customer.home'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'budi@example.com',
            'role' => User::ROLE_CUSTOMER,
        ]);
    }

    public function test_02_and_03_admin_and_customer_login_succeed(): void
    {
        $adminResponse = $this->post('/login', [
            'email' => 'admin@courtease.id',
            'password' => 'password',
        ]);
        $adminResponse->assertRedirect(route('admin.dashboard'));
        $this->post('/logout');

        $customerResponse = $this->post('/login', [
            'email' => 'rizky@courtease.id',
            'password' => 'password',
        ]);
        $customerResponse->assertRedirect(route('customer.home'));
    }

    public function test_04_and_05_admin_can_create_court_and_update_pricing_rule(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();
        $futsalType = CourtType::where('slug', 'futsal')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.courts.store'), [
                'court_type_id' => $futsalType->id,
                'name' => 'Lapangan Futsal 3 (Indoor Pro)',
                'description' => 'Lapangan baru standar turnamen.',
                'surface_type' => 'Vinyl 10mm',
                'capacity' => '12 Pemain',
                'facilities_text' => 'LED Arena, Ruang Ganti, WiFi',
                'base_price' => 110000,
                'status' => 'active',
            ])
            ->assertRedirect(route('admin.courts.index'));

        $createdCourt = Court::where('name', 'Lapangan Futsal 3 (Indoor Pro)')->first();
        $this->assertNotNull($createdCourt);
        $this->assertCount(7, $createdCourt->operatingHours);

        $rule = PricingRule::firstOrFail();
        $this->actingAs($admin)
            ->put(route('admin.pricing.update', $rule), [
                'court_id' => $rule->court_id,
                'name' => 'Tarif Baru Diubah',
                'day_type' => 'weekday',
                'start_time' => '07:00',
                'end_time' => '17:00',
                'price_per_hour' => 125000,
                'priority' => 30,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.pricing.index'));

        $this->assertDatabaseHas('pricing_rules', [
            'id' => $rule->id,
            'name' => 'Tarif Baru Diubah',
            'price_per_hour' => 125000,
        ]);
    }

    public function test_06_customer_can_view_court_availability_schedule(): void
    {
        $court = Court::where('slug', 'lapangan-futsal-1-pro-vinyl')->firstOrFail();
        $tomorrow = now()->addDay()->toDateString();

        $this->get(route('courts.show', $court))
            ->assertOk()
            ->assertSee($court->name);

        $this->getJson(route('courts.schedule.json', ['court' => $court->id, 'date' => $tomorrow]))
            ->assertOk()
            ->assertJsonStructure([
                'date',
                'is_open',
                'slots' => [
                    ['start', 'end', 'status', 'price_per_hour', 'rule_name'],
                ],
            ]);
    }

    public function test_07_08_and_10_booking_creation_conflict_prevention_and_dynamic_pricing_snapshot(): void
    {
        $customerA = User::where('email', 'rizky@courtease.id')->firstOrFail();
        $customerB = User::where('email', 'nadia@courtease.id')->firstOrFail();
        $futsal1 = Court::where('slug', 'lapangan-futsal-1-pro-vinyl')->firstOrFail();
        $futsal2 = Court::where('slug', 'lapangan-futsal-2-interlock')->firstOrFail();

        // Cari hari Senin–Jumat mendatang agar tarif weekday siang (100rb) & malam (150rb) teruji lintas periode
        $weekdayDate = now()->addDay();
        while ($weekdayDate->isWeekend()) {
            $weekdayDate->addDay();
        }
        $dateStr = $weekdayDate->toDateString();

        // Pelanggan A pesan 16:00-18:00 (16-17 = 100rb, 17-18 = 150rb => total 250rb)
        // Sertakan total_amount palsu di request untuk menguji proteksi manipulasi harga
        $this->actingAs($customerA)
            ->post(route('customer.bookings.store'), [
                'court_id' => $futsal1->id,
                'booking_date' => $dateStr,
                'start_time' => '16:00',
                'end_time' => '18:00',
                'total_amount' => 1000,
                'notes' => 'Uji lintas periode tarif',
            ])
            ->assertRedirect();

        $bookingA = Booking::where('user_id', $customerA->id)->latest('id')->firstOrFail();
        $this->assertEquals(250000, $bookingA->total_amount);
        $this->assertCount(2, $bookingA->priceDetails);
        $this->assertEquals(Booking::STATUS_PENDING_PAYMENT, $bookingA->status);

        // Pelanggan B mencoba pesan Futsal 1 pada 17:00-19:00 (bentrok di 17:00-18:00) -> HARUS DITOLAK
        $this->actingAs($customerB)
            ->post(route('customer.bookings.store'), [
                'court_id' => $futsal1->id,
                'booking_date' => $dateStr,
                'start_time' => '17:00',
                'end_time' => '19:00',
            ])
            ->assertSessionHasErrors('start_time');

        // Pelanggan B pesan Futsal 2 pada jam yang sama (17:00-19:00) -> HARUS BERHASIL
        $this->actingAs($customerB)
            ->post(route('customer.bookings.store'), [
                'court_id' => $futsal2->id,
                'booking_date' => $dateStr,
                'start_time' => '17:00',
                'end_time' => '19:00',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('bookings', [
            'user_id' => $customerB->id,
            'court_id' => $futsal2->id,
            'booking_date' => $dateStr.' 00:00:00',
        ]);
    }

    public function test_09_booking_rejected_during_maintenance(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();
        $customer = User::where('email', 'rizky@courtease.id')->firstOrFail();
        $futsal1 = Court::where('slug', 'lapangan-futsal-1-pro-vinyl')->firstOrFail();
        $date = now()->addDays(3)->toDateString();

        Maintenance::create([
            'court_id' => $futsal1->id,
            'created_by' => $admin->id,
            'maintenance_date' => $date,
            'start_time' => '10:00:00',
            'end_time' => '13:00:00',
            'type' => 'Perbaikan Lantai',
            'status' => Maintenance::STATUS_SCHEDULED,
        ]);

        $this->actingAs($customer)
            ->post(route('customer.bookings.store'), [
                'court_id' => $futsal1->id,
                'booking_date' => $date,
                'start_time' => '11:00',
                'end_time' => '13:00',
            ])
            ->assertSessionHasErrors('start_time');
    }

    public function test_11_12_13_and_14_payment_upload_admin_verification_status_flow_and_reports(): void
    {
        Storage::fake('public');
        Storage::fake('local');

        $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();
        $customer = User::where('email', 'rizky@courtease.id')->firstOrFail();
        $badmintonA = Court::where('slug', 'badminton-court-a-bwf-carpet')->firstOrFail();
        $date = now()->addDays(2)->toDateString();

        // Buat booking
        $this->actingAs($customer)
            ->post(route('customer.bookings.store'), [
                'court_id' => $badmintonA->id,
                'booking_date' => $date,
                'start_time' => '19:00',
                'end_time' => '21:00',
            ])
            ->assertRedirect();

        $booking = Booking::where('user_id', $customer->id)->latest('id')->firstOrFail();
        $payment = $booking->latestPayment;
        $this->assertEquals(Booking::STATUS_PENDING_PAYMENT, $booking->status);
        $this->assertEquals(Payment::STATUS_UNPAID, $payment->status);

        // Pelanggan unggah bukti pembayaran (tanpa perlu GD image generator, gunakan PDF valid atau fake image)
        $file = UploadedFile::fake()->create('bukti-transfer.pdf', 200, 'application/pdf');
        $this->actingAs($customer)
            ->post(route('customer.payments.store', $booking), [
                'bank_name' => 'BCA',
                'account_name' => 'Rizky Pratama',
                'transfer_reference' => 'TRX-9988',
                'proof' => $file,
            ])
            ->assertRedirect(route('customer.bookings.show', $booking));

        $booking->refresh();
        $payment->refresh();
        $this->assertEquals(Booking::STATUS_PENDING_VERIFICATION, $booking->status);
        $this->assertEquals(Payment::STATUS_PENDING_VERIFICATION, $payment->status);
        Storage::disk('local')->assertExists($payment->proof_path);
        Storage::disk('public')->assertMissing($payment->proof_path);

        // Bukti hanya dapat diakses pemilik booking dan admin.
        $this->actingAs($customer)->get(route('customer.payments.proof', $payment))->assertOk();
        $otherCustomer = User::where('email', 'nadia@courtease.id')->firstOrFail();
        $this->actingAs($otherCustomer)->get(route('customer.payments.proof', $payment))->assertForbidden();
        $this->actingAs($admin)->get(route('admin.payments.proof', $payment))->assertOk();

        // Admin setujui pembayaran
        $this->actingAs($admin)
            ->post(route('admin.payments.approve', $payment))
            ->assertRedirect(route('admin.payments.index'));

        $booking->refresh();
        $payment->refresh();
        $this->assertEquals(Booking::STATUS_CONFIRMED, $booking->status);
        $this->assertEquals(Payment::STATUS_PAID, $payment->status);

        // Admin tandai booking selesai
        $this->actingAs($admin)
            ->post(route('admin.bookings.complete', $booking))
            ->assertRedirect();

        $booking->refresh();
        $this->assertEquals(Booking::STATUS_COMPLETED, $booking->status);

        // Laporan menampilkan data yang benar dan ekspor CSV berhasil
        $this->actingAs($admin)
            ->get(route('admin.reports.index', ['start_date' => $date, 'end_date' => $date]))
            ->assertOk()
            ->assertSee($booking->booking_code);

        $this->actingAs($admin)
            ->get(route('admin.reports.export-csv', ['start_date' => $date, 'end_date' => $date]))
            ->assertOk()
            ->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
    }

    public function test_15_customer_cannot_access_admin_routes(): void
    {
        $customer = User::where('email', 'rizky@courtease.id')->firstOrFail();

        $this->actingAs($customer)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($customer)->get(route('admin.courts.index'))->assertForbidden();
        $this->actingAs($customer)->get(route('admin.pricing.index'))->assertForbidden();
        $this->actingAs($customer)->get(route('admin.payments.index'))->assertForbidden();
        $this->actingAs($customer)->get(route('admin.reports.index'))->assertForbidden();
    }
}
