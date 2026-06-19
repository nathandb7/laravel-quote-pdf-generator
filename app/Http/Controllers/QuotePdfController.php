<?php

namespace App\Http\Controllers;

use App\Models\Quote;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

class QuotePdfController extends Controller
{
    public function __invoke(Quote $quote): Response
    {
        $quote->load('client', 'items');

        return Pdf::loadView('pdf.quote', [
            'quote' => $quote,
            'company' => config('company'),
        ])->setPaper('a4')->download($quote->quote_number.'.pdf');
    }
}
