<?php

namespace Database\Factories;

use App\Enums\QuoteStatus;
use App\Models\Client;
use App\Services\QuoteNumberService;
use Illuminate\Database\Eloquent\Factories\Factory;

class QuoteFactory extends Factory
{
    public function definition(): array
    {
        $issueDate = fake()->dateTimeBetween('-60 days', '+10 days');

        return [
            'client_id' => Client::factory(),
            'quote_number' => app(QuoteNumberService::class)->generate(),
            'title' => fake()->randomElement([
                'Diseno de landing page',
                'Desarrollo web WordPress',
                'Instalacion electrica',
                'Mantenimiento mensual',
                'Identidad visual',
                'Soporte tecnico',
            ]),
            'status' => fake()->randomElement(QuoteStatus::cases())->value,
            'issue_date' => $issueDate,
            'valid_until' => now()->parse($issueDate)->addDays(15),
            'subtotal' => 0,
            'discount_type' => fake()->optional()->randomElement(['fixed', 'percentage']),
            'discount_value' => 0,
            'discount_total' => 0,
            'tax_name' => 'IVA',
            'tax_rate' => 22,
            'tax_total' => 0,
            'total' => 0,
            'notes' => fake()->optional()->sentence(),
            'terms' => 'Cotizacion valida hasta la fecha indicada.',
        ];
    }
}
