<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Prize;
use App\Models\Coupon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class LotterySeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin'
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'User',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]
        );

        $prizes = [
            ['name' => 'Bicycle', 'image' => null, 'quantity' => 3, 'number' => '1'],
            ['name' => 'Laptop', 'image' => null, 'quantity' => 1, 'number' => '2'],
            ['name' => 'Tablet', 'image' => null, 'quantity' => 4, 'number' => '3'],
        ];

        foreach ($prizes as $p) {
            Prize::updateOrCreate(
                ['name' => $p['name']],
                ['image' => $p['image'], 'quantity' => $p['quantity'], 'number' => $p['number']]
            );
        }

        for ($i = 0; $i < 20; $i++) {
            Coupon::updateOrCreate(
                [
                    'code' => strtoupper(Str::random(8))
                ],
                [
                    'status'   => 'unused',
                    'username' => 'Nama' . $i,
                    'address'   => 'Alamat' . $i,
                ]
            );
        }
    }
}
