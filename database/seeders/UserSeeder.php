<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@klinik.com'],
            [
                'name' => 'Administrator Klinik',
                'email' => 'admin@klinik.com',
                'password' => Hash::make('password'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'dokter@klinik.com'],
            [
                'name' => 'dr. Ahmad Subagyo',
                'email' => 'dokter@klinik.com',
                'password' => Hash::make('password'),
            ]
        );
    }
}
