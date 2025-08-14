<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingsTableSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            [
                'key' => 'app_name',
                'value' => 'Undian Doorprize',
                'description' => 'Nama aplikasi yang ditampilkan di header',
                'type' => 'text',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'background_image',
                'value' => '/storage/uploads/bg-default.jpg',
                'type' => 'file',
                'description' => 'Gambar latar belakang utama aplikasi',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'spin_type',
                'value' => 'otomatis',
                'type' => 'enum',
                'description' => 'Tipe algoritma spin: manual atau otomatis',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'spin_duration',
                'value' => '5000',
                'type' => 'number',
                'description' => 'Durasi animasi spin dalam milidetik',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'logo',
                'value' => '/storage/uploads/logo.png',
                'type' => 'file',
                'description' => 'Logo aplikasi yang ditampilkan di header',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'vip_coupon',
                'value' => 'sf324fs',
                'type' => 'text',
                'description' => 'DIJAMIN MENANG',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('settings')->insert($settings);
    }
}
