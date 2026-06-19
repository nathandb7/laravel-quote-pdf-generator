<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Quote;
use App\Services\QuoteCalculatorService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuotePdfTest extends TestCase
{
    use RefreshDatabase;

    public function test_quote_pdf_can_be_downloaded(): void
    {
        $client = Client::factory()->create();
        $items = [['description' => 'Support', 'quantity' => 2, 'unit_price' => 75]];
        $calculated = app(QuoteCalculatorService::class)->calculate($items, null, 0, 0);

        $quote = Quote::factory()->for($client)->create(array_merge([
            'quote_number' => 'Q-2026-0001',
            'title' => 'Support quote',
        ], collect($calculated)->except('items')->toArray()));
        $quote->items()->createMany($calculated['items']);

        $response = $this->get(route('quotes.pdf', $quote));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
    }
}
