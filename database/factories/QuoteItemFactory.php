<?php

namespace Database\Factories;

use App\Models\Quote;
use Illuminate\Database\Eloquent\Factories\Factory;

class QuoteItemFactory extends Factory
{
    public function definition(): array
    {
        $quantity = fake()->randomFloat(2, 1, 8);
        $unitPrice = fake()->randomFloat(2, 40, 1200);

        return [
            'quote_id' => Quote::factory(),
            'description' => fake()->randomElement([
                'Analisis y planificacion',
                'Diseno visual',
                'Desarrollo e implementacion',
                'Materiales',
                'Horas tecnicas',
                'Soporte posterior',
            ]),
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
            'total' => round($quantity * $unitPrice, 2),
            'sort_order' => 0,
        ];
    }
}
