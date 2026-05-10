<?php

namespace Database\Seeders;

use App\Models\Gallery;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@bengkel.test'],
            [
                'name' => 'Admin Bengkel',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'is_admin' => true,
            ],
        );

        $services = [
            [
                'name' => 'Reparasi gergaji',
                'description' => 'Perbaikan gergaji yang rusak, aus, atau tidak stabil agar kembali layak digunakan.',
            ],
            [
                'name' => 'Perbaikan gergaji potong',
                'description' => 'Service gergaji potong untuk memperbaiki performa potong dan kondisi mata gergaji.',
            ],
            [
                'name' => 'Pengelasan rangka gergaji',
                'description' => 'Pengelasan dan penguatan rangka gergaji supaya lebih kokoh untuk pemakaian harian.',
            ],
            [
                'name' => 'Penajaman mata gergaji',
                'description' => 'Penajaman mata gergaji piringan, cekrek, dan berbagai jenis mata gergaji lain.',
            ],
            [
                'name' => 'Pembuatan gergaji custom',
                'description' => 'Pembuatan gergaji custom menyesuaikan kebutuhan ukuran, bahan, dan fungsi kerja.',
            ],
        ];

        foreach ($services as $service) {
            Service::query()->updateOrCreate(
                ['name' => $service['name']],
                ['description' => $service['description']],
            );
        }

        foreach (range(1, 4) as $number) {
            Gallery::query()->updateOrCreate(
                ['description' => "Dokumentasi hasil pengerjaan bengkel {$number}"],
                ['image_url' => 'https://via.placeholder.com/300'],
            );
        }
    }
}
