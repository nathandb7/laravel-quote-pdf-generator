<?php

namespace Database\Seeders;

use App\Enums\QuoteStatus;
use App\Models\Client;
use App\Models\Quote;
use App\Services\QuoteCalculatorService;
use App\Services\QuoteNumberService;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $clients = Client::factory()->count(5)->create();
        $services = [
            ['Diseno de landing page', [['Wireframe y estructura', 1, 250], ['Diseno UI responsive', 1, 680], ['Implementacion HTML/CSS', 1, 520]]],
            ['Desarrollo web WordPress', [['Instalacion y configuracion', 1, 180], ['Tema personalizado', 1, 900], ['Carga de contenido', 6, 35]]],
            ['Instalacion electrica', [['Materiales electricos', 1, 430], ['Mano de obra tecnica', 12, 38], ['Pruebas y certificacion', 1, 140]]],
            ['Mantenimiento mensual', [['Bolsa de horas', 10, 45], ['Reporte mensual', 1, 60]]],
            ['Diseno de identidad visual', [['Logo principal', 1, 420], ['Sistema de colores', 1, 180], ['Manual de marca', 1, 260]]],
            ['Soporte tecnico', [['Diagnostico inicial', 1, 80], ['Horas de soporte', 5, 42]]],
        ];

        foreach (range(1, 10) as $index) {
            [$title, $rawItems] = $services[array_rand($services)];
            $discountType = $index % 3 === 0 ? 'percentage' : ($index % 4 === 0 ? 'fixed' : null);
            $discountValue = $discountType === 'percentage' ? 10 : ($discountType === 'fixed' ? 50 : 0);
            $taxRate = $index % 2 === 0 ? 22 : 0;
            $items = collect($rawItems)->map(fn ($item, $order) => [
                'description' => $item[0],
                'quantity' => $item[1],
                'unit_price' => $item[2],
                'sort_order' => $order,
            ])->all();
            $calculated = app(QuoteCalculatorService::class)->calculate($items, $discountType, $discountValue, $taxRate);

            $quote = Quote::create(array_merge(
                [
                    'client_id' => $clients->random()->id,
                    'quote_number' => app(QuoteNumberService::class)->generate(),
                    'title' => $title,
                    'status' => QuoteStatus::cases()[($index - 1) % count(QuoteStatus::cases())]->value,
                    'issue_date' => now()->subDays(20 - $index),
                    'valid_until' => now()->addDays(10 + $index),
                    'discount_type' => $discountType,
                    'discount_value' => $discountValue,
                    'tax_name' => $taxRate > 0 ? 'IVA' : null,
                    'tax_rate' => $taxRate,
                    'notes' => 'Gracias por considerar nuestra propuesta. Podemos ajustar el alcance si lo necesitas.',
                    'terms' => 'La cotizacion es valida hasta la fecha indicada. El inicio requiere aprobacion por escrito.',
                ],
                collect($calculated)->except('items')->toArray(),
            ));

            $quote->items()->createMany($calculated['items']);
        }
    }
}
