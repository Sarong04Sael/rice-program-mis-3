<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Reference Data (order matters) ───────────────
        $this->call([
            AgencySeeder::class,
            BarangaySeeder::class,
        ]);

        // ── Users ─────────────────────────────────────────
        User::create([
            'name'      => 'DA Admin',
            'email'     => 'admin@da.gov.ph',
            'password'  => Hash::make('password'),
            'role'      => 'admin',
            'agency_id' => 1,
        ]);

        User::create([
            'name'      => 'DA Staff',
            'email'     => 'staff@da.gov.ph',
            'password'  => Hash::make('password'),
            'role'      => 'staff',
            'agency_id' => 1,
        ]);

        // ── Transactional Data ────────────────────────────
        $this->call([
            FarmerSeeder::class,
            InterventionSeeder::class,
        ]);
    }
}