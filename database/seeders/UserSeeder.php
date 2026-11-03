<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator KPM',
                'participant_code' => null,
                'email' => 'admin@catkpm.local',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        // Akun 3 Peserta untuk Rehearsal / Operasional Pertama
        $participants = [
            [
                'name' => 'Peserta 01',
                'username' => 'peserta01',
                'participant_code' => 'PMR-001',
                'email' => null,
                'password' => Hash::make('password123'),
                'role' => 'participant',
                'is_active' => true,
            ],
            [
                'name' => 'Peserta 02',
                'username' => 'peserta02',
                'participant_code' => 'PMR-002',
                'email' => null,
                'password' => Hash::make('password123'),
                'role' => 'participant',
                'is_active' => true,
            ],
            [
                'name' => 'Peserta 03',
                'username' => 'peserta03',
                'participant_code' => 'PMR-003',
                'email' => null,
                'password' => Hash::make('password123'),
                'role' => 'participant',
                'is_active' => true,
            ],
        ];

        foreach ($participants as $p) {
            User::updateOrCreate(['username' => $p['username']], $p);
        }
    }
}
