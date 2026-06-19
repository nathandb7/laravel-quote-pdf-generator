<?php

namespace Tests\Unit;

use App\Services\QuoteCalculatorService;
use PHPUnit\Framework\TestCase;

class QuoteCalculatorServiceTest extends TestCase
{
    public function test_it_calculates_subtotal_discount_tax_and_total(): void
    {
        $result = (new QuoteCalculatorService())->calculate([
            ['description' => 'Design', 'quantity' => 2, 'unit_price' => 100],
            ['description' => 'Development', 'quantity' => 1, 'unit_price' => 300],
        ], 'percentage', 10, 22);

        $this->assertSame(500.0, $result['subtotal']);
        $this->assertSame(50.0, $result['discount_total']);
        $this->assertSame(99.0, $result['tax_total']);
        $this->assertSame(549.0, $result['total']);
    }

    public function test_it_caps_fixed_discount_to_subtotal(): void
    {
        $result = (new QuoteCalculatorService())->calculate([
            ['description' => 'Support', 'quantity' => 1, 'unit_price' => 80],
        ], 'fixed', 120, 0);

        $this->assertSame(80.0, $result['discount_total']);
        $this->assertSame(0.0, $result['total']);
    }
}
