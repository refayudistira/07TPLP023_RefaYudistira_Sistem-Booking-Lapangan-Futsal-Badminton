<?php

namespace Database\Seeders;

use App\Models\BankAccount;
use Illuminate\Database\Seeder;

class BankAccountSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'bank_name' => 'BCA',
                'account_number' => '8830-4512-9011',
                'account_holder' => 'PT CourtEase Arena Indonesia',
                'is_active' => true,
            ],
            [
                'bank_name' => 'Mandiri',
                'account_number' => '164-00-0912834-5',
                'account_holder' => 'PT CourtEase Arena Indonesia',
                'is_active' => true,
            ],
            [
                'bank_name' => 'BRI',
                'account_number' => '0382-01-002491-30-7',
                'account_holder' => 'PT CourtEase Arena Indonesia',
                'is_active' => true,
            ],
        ];

        foreach ($accounts as $account) {
            BankAccount::updateOrCreate(
                ['bank_name' => $account['bank_name'], 'account_number' => $account['account_number']],
                $account
            );
        }
    }
}
