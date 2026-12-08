<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@courtease.id'],
            [
                'name' => 'Admin CourtEase',
                'phone' => '081234567890',
                'role' => User::ROLE_ADMIN,
                'is_active' => true,
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        $customers = [
            [
                'name' => 'Rizky Pratama',
                'email' => 'rizky@courtease.id',
                'phone' => '081311223344',
            ],
            [
                'name' => 'Nadia Putri',
                'email' => 'nadia@courtease.id',
                'phone' => '085299887766',
            ],
            [
                'name' => 'Fajar Nugroho',
                'email' => 'fajar@courtease.id',
                'phone' => '087855443322',
            ],
        ];

        foreach ($customers as $customer) {
            User::updateOrCreate(
                ['email' => $customer['email']],
                [
                    'name' => $customer['name'],
                    'phone' => $customer['phone'],
                    'role' => User::ROLE_CUSTOMER,
                    'is_active' => true,
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}
