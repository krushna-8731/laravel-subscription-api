<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Payment;

class PaymentSeeder extends Seeder
{
    public function run(): void
    {
        $payments = [
            [
                'user_id'         => 1,
                'subscription_id' => 1,
                'amount'          => '199',
                'payment_date'    => '2026-01-10',
                'payment_status'  => 'success',
            ],
            [
                'user_id'         => 1,
                'subscription_id' => 2,
                'amount'          => '499',
                'payment_date'    => '2026-04-10',
                'payment_status'  => 'success',
            ],
            [
                'user_id'         => 2,
                'subscription_id' => 3,
                'amount'          => '999',
                'payment_date'    => '2026-03-01',
                'payment_status'  => 'success',
            ],
            [
                'user_id'         => 3,
                'subscription_id' => 4,
                'amount'          => '1799',
                'payment_date'    => '2026-05-20',
                'payment_status'  => 'success',
            ],
        ];

        foreach ($payments as $payment) {
            Payment::create($payment);
        }
    }
}
