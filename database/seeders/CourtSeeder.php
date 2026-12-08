<?php

namespace Database\Seeders;

use App\Models\Court;
use App\Models\CourtType;
use App\Models\OperatingHour;
use App\Models\PricingRule;
use Illuminate\Database\Seeder;

class CourtSeeder extends Seeder
{
    public function run(): void
    {
        $futsal = CourtType::updateOrCreate(
            ['slug' => 'futsal'],
            [
                'name' => 'Futsal',
                'description' => 'Lapangan futsal indoor berstandar turnamen dengan permukaan vinyl pro dan interlock.',
                'icon' => 'trophy',
                'is_active' => true,
            ]
        );

        $badminton = CourtType::updateOrCreate(
            ['slug' => 'badminton'],
            [
                'name' => 'Badminton',
                'description' => 'Lapangan bulutangkis karpet BWF dengan pencahayaan anti-silau dan sirkulasi udara optimal.',
                'icon' => 'feather',
                'is_active' => true,
            ]
        );

        $courtsData = [
            [
                'court_type_id' => $futsal->id,
                'name' => 'Lapangan Futsal 1 (Pro Vinyl)',
                'slug' => 'lapangan-futsal-1-pro-vinyl',
                'description' => 'Lapangan futsal utama dengan lantai vinyl pro shock-absorbent, pencahayaan LED 400 lux, papan skor digital, dan tribun penonton.',
                'image_path' => 'images/courts/futsal-pro.svg',
                'facilities' => ['Lantai Vinyl Pro', 'Papan Skor Digital', 'Tribun Penonton', 'Ruang Ganti & Shower', 'Lampu LED Anti-Silau', 'Free Rompi & Bola'],
                'surface_type' => 'Vinyl Pro 8mm',
                'capacity' => '10–14 Pemain',
                'base_price' => 100000,
                'status' => Court::STATUS_ACTIVE,
                'rules' => [
                    ['name' => 'Futsal Siang Weekday', 'day_type' => 'weekday', 'start_time' => '07:00:00', 'end_time' => '17:00:00', 'price_per_hour' => 100000, 'priority' => 10],
                    ['name' => 'Futsal Peak Hour Malam', 'day_type' => 'weekday', 'start_time' => '17:00:00', 'end_time' => '23:00:00', 'price_per_hour' => 150000, 'priority' => 20],
                    ['name' => 'Futsal Weekend Siang', 'day_type' => 'weekend', 'start_time' => '07:00:00', 'end_time' => '17:00:00', 'price_per_hour' => 125000, 'priority' => 15],
                    ['name' => 'Futsal Weekend Prime', 'day_type' => 'weekend', 'start_time' => '17:00:00', 'end_time' => '23:00:00', 'price_per_hour' => 175000, 'priority' => 25],
                ],
            ],
            [
                'court_type_id' => $futsal->id,
                'name' => 'Lapangan Futsal 2 (Interlock)',
                'slug' => 'lapangan-futsal-2-interlock',
                'description' => 'Lapangan futsal interlock polypropylene berdaya cengkeram tinggi, ideal untuk sparring rutin dan latihan tim.',
                'image_path' => 'images/courts/futsal-interlock.svg',
                'facilities' => ['Lantai Interlock Pro', 'Jaring Pengaman Ganda', 'Ruang Ganti', 'Kantin & Lounge', 'Free Rompi & Bola'],
                'surface_type' => 'PP Interlock',
                'capacity' => '10–12 Pemain',
                'base_price' => 95000,
                'status' => Court::STATUS_ACTIVE,
                'rules' => [
                    ['name' => 'Futsal Siang Weekday', 'day_type' => 'weekday', 'start_time' => '07:00:00', 'end_time' => '17:00:00', 'price_per_hour' => 95000, 'priority' => 10],
                    ['name' => 'Futsal Peak Hour Malam', 'day_type' => 'weekday', 'start_time' => '17:00:00', 'end_time' => '23:00:00', 'price_per_hour' => 140000, 'priority' => 20],
                    ['name' => 'Futsal Weekend Siang', 'day_type' => 'weekend', 'start_time' => '07:00:00', 'end_time' => '17:00:00', 'price_per_hour' => 120000, 'priority' => 15],
                    ['name' => 'Futsal Weekend Prime', 'day_type' => 'weekend', 'start_time' => '17:00:00', 'end_time' => '23:00:00', 'price_per_hour' => 165000, 'priority' => 25],
                ],
            ],
            [
                'court_type_id' => $badminton->id,
                'name' => 'Badminton Court A (BWF Carpet)',
                'slug' => 'badminton-court-a-bwf-carpet',
                'description' => 'Lapangan badminton standar BWF dengan karpet hijau non-slip dan tata lampu samping bebas silau.',
                'image_path' => 'images/courts/badminton-carpet.svg',
                'facilities' => ['Karpet Standar BWF', 'Lampu Samping Anti-Silau', 'Kursi Wasit & Pemain', 'Loker Penyimpanan', 'AC / Exhaust Fan'],
                'surface_type' => 'BWF PVC Mat',
                'capacity' => '2–4 Pemain',
                'base_price' => 30000,
                'status' => Court::STATUS_ACTIVE,
                'rules' => [
                    ['name' => 'Badminton Siang Weekday', 'day_type' => 'weekday', 'start_time' => '07:00:00', 'end_time' => '17:00:00', 'price_per_hour' => 30000, 'priority' => 10],
                    ['name' => 'Badminton Peak Hour Malam', 'day_type' => 'weekday', 'start_time' => '17:00:00', 'end_time' => '23:00:00', 'price_per_hour' => 45000, 'priority' => 20],
                    ['name' => 'Badminton Weekend Siang', 'day_type' => 'weekend', 'start_time' => '07:00:00', 'end_time' => '17:00:00', 'price_per_hour' => 40000, 'priority' => 15],
                    ['name' => 'Badminton Weekend Prime', 'day_type' => 'weekend', 'start_time' => '17:00:00', 'end_time' => '23:00:00', 'price_per_hour' => 55000, 'priority' => 25],
                ],
            ],
            [
                'court_type_id' => $badminton->id,
                'name' => 'Badminton Court B (BWF Carpet)',
                'slug' => 'badminton-court-b-bwf-carpet',
                'description' => 'Lapangan badminton nyaman untuk permainan tunggal maupun ganda dengan sirkulasi udara sejuk dan area tunggu luas.',
                'image_path' => 'images/courts/badminton-carpet.svg',
                'facilities' => ['Karpet Standar BWF', 'Lampu Samping Anti-Silau', 'Area Tunggu Nyaman', 'Mushola & Toilet Bersih'],
                'surface_type' => 'BWF PVC Mat',
                'capacity' => '2–4 Pemain',
                'base_price' => 30000,
                'status' => Court::STATUS_ACTIVE,
                'rules' => [
                    ['name' => 'Badminton Siang Weekday', 'day_type' => 'weekday', 'start_time' => '07:00:00', 'end_time' => '17:00:00', 'price_per_hour' => 30000, 'priority' => 10],
                    ['name' => 'Badminton Peak Hour Malam', 'day_type' => 'weekday', 'start_time' => '17:00:00', 'end_time' => '23:00:00', 'price_per_hour' => 45000, 'priority' => 20],
                    ['name' => 'Badminton Weekend Siang', 'day_type' => 'weekend', 'start_time' => '07:00:00', 'end_time' => '17:00:00', 'price_per_hour' => 40000, 'priority' => 15],
                    ['name' => 'Badminton Weekend Prime', 'day_type' => 'weekend', 'start_time' => '17:00:00', 'end_time' => '23:00:00', 'price_per_hour' => 55000, 'priority' => 25],
                ],
            ],
            [
                'court_type_id' => $badminton->id,
                'name' => 'Badminton Court VIP (Pro Blue)',
                'slug' => 'badminton-court-vip-pro-blue',
                'description' => 'Lapangan badminton VIP berkarpet biru turnamen, ruangan ber-AC penuh, dan jarak antar lapangan ekstra lega.',
                'image_path' => 'images/courts/badminton-vip.svg',
                'facilities' => ['Karpet Turnamen Biru', 'Full AC', 'Loker Pribadi', 'Shower Air Hangat', 'Water Dispenser'],
                'surface_type' => 'Tournament Blue Mat',
                'capacity' => '2–4 Pemain',
                'base_price' => 45000,
                'status' => Court::STATUS_ACTIVE,
                'rules' => [
                    ['name' => 'Badminton VIP Siang', 'day_type' => 'weekday', 'start_time' => '07:00:00', 'end_time' => '17:00:00', 'price_per_hour' => 45000, 'priority' => 10],
                    ['name' => 'Badminton VIP Peak Hour', 'day_type' => 'weekday', 'start_time' => '17:00:00', 'end_time' => '23:00:00', 'price_per_hour' => 65000, 'priority' => 20],
                    ['name' => 'Badminton VIP Weekend', 'day_type' => 'weekend', 'start_time' => '07:00:00', 'end_time' => '17:00:00', 'price_per_hour' => 60000, 'priority' => 15],
                    ['name' => 'Badminton VIP Weekend Prime', 'day_type' => 'weekend', 'start_time' => '17:00:00', 'end_time' => '23:00:00', 'price_per_hour' => 75000, 'priority' => 25],
                ],
            ],
        ];

        foreach ($courtsData as $item) {
            $rules = $item['rules'];
            unset($item['rules']);

            $court = Court::updateOrCreate(['slug' => $item['slug']], $item);

            for ($day = 0; $day <= 6; $day++) {
                OperatingHour::updateOrCreate(
                    ['court_id' => $court->id, 'day_of_week' => $day],
                    [
                        'open_time' => '07:00:00',
                        'close_time' => '23:00:00',
                        'is_closed' => false,
                    ]
                );
            }

            if ($court->pricingRules()->count() === 0) {
                foreach ($rules as $rule) {
                    PricingRule::create([
                        'court_id' => $court->id,
                        'name' => $rule['name'],
                        'day_type' => $rule['day_type'],
                        'start_time' => $rule['start_time'],
                        'end_time' => $rule['end_time'],
                        'price_per_hour' => $rule['price_per_hour'],
                        'priority' => $rule['priority'],
                        'is_active' => true,
                    ]);
                }
            }
        }
    }
}
