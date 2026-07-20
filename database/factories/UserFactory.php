<?php

namespace Database\Factories;

use App\Models\Agency;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'              => fake()->name(),
            'email'             => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password'          => bcrypt('password'),
            'role'              => 'staff',
            'agency_id'         => Agency::factory(),
            'remember_token'    => Str::random(10),
        ];
    }

    // Helper state for admin users
    public function admin(): static
    {
        return $this->state(fn() => ['role' => 'admin']);
    }
}