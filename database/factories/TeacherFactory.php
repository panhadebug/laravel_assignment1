<?php

// database/factories/TeacherFactory.php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TeacherFactory extends Factory
{
    public function definition(): array
    {
        return [
            'full_name' => $this->faker->name,
            'gender' => $this->faker->randomElement(['male', 'female']),
            'degree' => $this->faker->randomElement(['Bachelor', 'Master', 'PhD']),
            'tel' => $this->faker->phoneNumber,
        ];
    }
}
