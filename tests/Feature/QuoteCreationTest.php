<?php

namespace Tests\Feature;

use App\Enums\QuoteStatus;
use App\Models\Client;
use App\Models\Quote;
use App\Services\QuoteNumberService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuoteCreationTest extends TestCase
{
    use RefreshDatabase;

    public function test_quote_can_be_created_with_items_and_backend_totals(): void
    {
        $client = Client::factory()->create();

        $response = $this->post(route('quotes.store'), [
            'client_id' => $client->id,
            'title' => 'Website quote',
            'status' => QuoteStatus::Sent->value,
            'issue_date' => '2026-06-18',
            'valid_until' => '2026-07-01',
            'discount_type' => 'fixed',
            'discount_value' => 50,
            'tax_name' => 'IVA',
            'tax_rate' => 22,
            'items' => [
                ['description' => 'Design', 'quantity' => 2, 'unit_price' => 100],
                ['description' => 'Development', 'quantity' => 1, 'unit_price' => 300],
            ],
        ]);

        $quote = Quote::with('items')->first();
        $response->assertRedirect(route('quotes.show', $quote));
        $this->assertSame('Q-2026-0001', $quote->quote_number);
        $this->assertEquals(500, $quote->subtotal);
        $this->assertEquals(50, $quote->discount_total);
        $this->assertEquals(99, $quote->tax_total);
        $this->assertEquals(549, $quote->total);
        $this->assertCount(2, $quote->items);
    }

    public function test_quote_number_increments_per_year_and_status_changes(): void
    {
        $client = Client::factory()->create();
        Quote::factory()->for($client)->create(['quote_number' => 'Q-2026-0001']);

        $this->assertSame('Q-2026-0002', app(QuoteNumberService::class)->generate(now()->setYear(2026)));

        $quote = Quote::factory()->for($client)->create(['quote_number' => 'Q-2026-0002']);
        $this->patch(route('quotes.status', $quote), [
            'status' => QuoteStatus::Accepted->value,
        ])->assertSessionHasNoErrors();

        $this->assertTrue($quote->fresh()->status === QuoteStatus::Accepted);
    }
}
