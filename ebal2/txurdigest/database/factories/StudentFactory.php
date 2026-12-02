<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class StudentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => Str::uuid() . '@example.test',
            'birth_date' => fake()->dateTimeBetween('-30 years', '-18 years')->format('Y-m-d'),
            'city' => fake()->randomElement(['Bilbo', 'Basauri', 'Barakaldo', 'Getxo', 'Galdakao']),
        ];
    }
}