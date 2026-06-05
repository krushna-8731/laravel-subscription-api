<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name'         => 'Rahul Sharma',
                'email'        => 'rahul@example.com',
                'phone_number' => '9876543210',
                'dob'          => '1995-05-15',
                'gender'       => 'Male',
                'password'     => Hash::make('password123'),
            ],
            [
                'name'         => 'Priya Patel',
                'email'        => 'priya@example.com',
                'phone_number' => '9123456780',
                'dob'          => '1998-11-22',
                'gender'       => 'Female',
                'password'     => Hash::make('password123'),
            ],
            [
                'name'         => 'Amit Desai',
                'email'        => 'amit@example.com',
                'phone_number' => '9988776655',
                'dob'          => '1990-03-10',
                'gender'       => 'Male',
                'password'     => Hash::make('password123'),
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}
