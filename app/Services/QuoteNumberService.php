<?php

namespace App\Services;

use App\Models\Quote;
use Illuminate\Support\Carbon;

class QuoteNumberService
{
    public function generate(?Carbon $date = null): string
    {
        $year = ($date ?? now())->year;
        $prefix = "Q-{$year}-";
        $lastQuote = Quote::query()
            ->where('quote_number', 'like', $prefix.'%')
            ->orderByDesc('quote_number')
            ->first();

        $nextNumber = $lastQuote
            ? ((int) substr($lastQuote->quote_number, -4)) + 1
            : 1;

        do {
            $quoteNumber = $prefix.str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
            $nextNumber++;
        } while (Quote::query()->where('quote_number', $quoteNumber)->exists());

        return $quoteNumber;
    }
}
