<?php

namespace Database\Seeders;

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
        $this->call([
            GameLevelSeeder::class,
            SpendingItemSeeder::class,
        ]);

        // Akun Administrator
        User::updateOrCreate(
            ['email' => 'admin@sabi.local'],
            [
                'name' => 'Administrator',
                'no_absen' => null,
                'password' => Hash::make('admin123'),
                'avatar' => 'co',
                'is_admin' => true,
            ]
        );

        // Akun Siswa 1
        User::updateOrCreate(
            ['email' => 'budi@sabi.local'],
            [
                'name' => 'Budi Santoso',
                'no_absen' => '01',
                'password' => Hash::make('sabi123'),
                'avatar' => 'co',
                'is_admin' => false,
            ]
        );

        // Akun Siswa 2
        User::updateOrCreate(
            ['email' => 'siti@sabi.local'],
            [
                'name' => 'Siti Rahma',
                'no_absen' => '02',
                'password' => Hash::make('sabi123'),
                'avatar' => 'ce',
                'is_admin' => false,
            ]
        );
    }
}
