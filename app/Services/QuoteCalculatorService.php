<?php

namespace App\Services;

class QuoteCalculatorService
{
    public function calculate(array $items, ?string $discountType = null, float|int|string|null $discountValue = 0, float|int|string|null $taxRate = 0): array
    {
        $normalizedItems = [];
        $subtotal = 0.0;

        foreach (array_values($items) as $index => $item) {
            $quantity = max((float) ($item['quantity'] ?? 0), 0);
            $unitPrice = max((float) ($item['unit_price'] ?? 0), 0);
            $lineTotal = $this->money($quantity * $unitPrice);
            $subtotal += $lineTotal;

            $normalizedItems[] = [
                'description' => trim((string) ($item['description'] ?? '')),
                'quantity' => $this->money($quantity),
                'unit_price' => $this->money($unitPrice),
                'total' => $lineTotal,
                'sort_order' => (int) ($item['sort_order'] ?? $index),
            ];
        }

        $subtotal = $this->money($subtotal);
        $discountTotal = $this->discountTotal($subtotal, $discountType, (float) ($discountValue ?? 0));
        $taxableBase = max($subtotal - $discountTotal, 0);
        $taxTotal = $this->money($taxableBase * max((float) ($taxRate ?? 0), 0) / 100);
        $total = $this->money($taxableBase + $taxTotal);

        return [
            'items' => $normalizedItems,
            'subtotal' => $subtotal,
            'discount_total' => $discountTotal,
            'tax_total' => $taxTotal,
            'total' => $total,
        ];
    }

    public function discountTotal(float $subtotal, ?string $discountType, float $discountValue): float
    {
        $discountValue = max($discountValue, 0);

        return match ($discountType) {
            'percentage' => $this->money(min($subtotal * $discountValue / 100, $subtotal)),
            'fixed' => $this->money(min($discountValue, $subtotal)),
            default => 0.0,
        };
    }

    private function money(float $value): float
    {
        return round($value, 2);
    }
}
