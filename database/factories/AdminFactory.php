<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class AdminFactory extends Factory
{
    public function definition(): array
    {
        return ['name' => 'Администратор', 'email' => fake()->unique()->safeEmail(), 'password' => 'password'];
    }
}
