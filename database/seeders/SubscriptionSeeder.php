<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subscription;

class SubscriptionSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'plan_name'     => 'Basic',
                'plan_price'    => '199',
                'duration_days' => '30',
                'description'   => 'Basic plan with access to standard features for 30 days.',
            ],
            [
                'plan_name'     => 'Standard',
                'plan_price'    => '499',
                'duration_days' => '90',
                'description'   => 'Standard plan with enhanced features for 90 days.',
            ],
            [
                'plan_name'     => 'Premium',
                'plan_price'    => '999',
                'duration_days' => '180',
                'description'   => 'Premium plan with all features unlocked for 180 days.',
            ],
            [
                'plan_name'     => 'Annual',
                'plan_price'    => '1799',
                'duration_days' => '365',
                'description'   => 'Best value annual plan with full feature access for 365 days.',
            ],
        ];

        foreach ($plans as $plan) {
            Subscription::create($plan);
        }
    }
}
