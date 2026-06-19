<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ClientFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'company_name' => fake()->optional()->company(),
            'email' => fake()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'tax_id' => fake()->optional()->numerify('RUT ###-####'),
            'address' => fake()->streetAddress(),
            'city' => fake()->city(),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
