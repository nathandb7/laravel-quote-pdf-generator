<?php

namespace App\Http\Controllers;

use App\Enums\QuoteStatus;
use App\Http\Requests\StoreQuoteRequest;
use App\Http\Requests\UpdateQuoteRequest;
use App\Models\Client;
use App\Models\Quote;
use App\Services\QuoteCalculatorService;
use App\Services\QuoteNumberService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class QuoteController extends Controller
{
    public function __construct(
        private readonly QuoteCalculatorService $calculator,
        private readonly QuoteNumberService $numberService,
    ) {
    }

    public function index(): View
    {
        return view('quotes.index', [
            'quotes' => Quote::with('client')->latest()->paginate(12),
        ]);
    }

    public function create(): View
    {
        return view('quotes.create', [
            'quote' => new Quote([
                'issue_date' => now(),
                'valid_until' => now()->addDays(15),
                'status' => QuoteStatus::Draft,
                'discount_value' => 0,
                'tax_rate' => 0,
                'terms' => 'Esta cotizacion es valida hasta la fecha indicada. Los precios pueden cambiar despues del vencimiento.',
            ]),
            'clients' => Client::orderBy('name')->get(),
            'statuses' => QuoteStatus::cases(),
        ]);
    }

    public function store(StoreQuoteRequest $request): RedirectResponse
    {
        $quote = DB::transaction(function () use ($request) {
            $data = $request->validated();
            $calculated = $this->calculator->calculate(
                $data['items'],
                $data['discount_type'] ?? null,
                $data['discount_value'] ?? 0,
                $data['tax_rate'] ?? 0,
            );

            $quote = Quote::create(array_merge(
                collect($data)->except('items')->toArray(),
                collect($calculated)->except('items')->toArray(),
                [
                    'status' => $data['status'] ?? QuoteStatus::Draft->value,
                    'quote_number' => $this->numberService->generate(),
                ],
            ));

            $quote->items()->createMany($calculated['items']);

            return $quote;
        });

        return redirect()->route('quotes.show', $quote)->with('success', 'Cotizacion creada correctamente.');
    }

    public function show(Quote $quote): View
    {
        $quote->load('client', 'items');

        return view('quotes.show', [
            'quote' => $quote,
            'statuses' => QuoteStatus::cases(),
            'company' => config('company'),
        ]);
    }

    public function edit(Quote $quote): View
    {
        $quote->load('items');

        return view('quotes.edit', [
            'quote' => $quote,
            'clients' => Client::orderBy('name')->get(),
            'statuses' => QuoteStatus::cases(),
        ]);
    }

    public function update(UpdateQuoteRequest $request, Quote $quote): RedirectResponse
    {
        DB::transaction(function () use ($request, $quote) {
            $data = $request->validated();
            $calculated = $this->calculator->calculate(
                $data['items'],
                $data['discount_type'] ?? null,
                $data['discount_value'] ?? 0,
                $data['tax_rate'] ?? 0,
            );

            $quote->update(array_merge(
                collect($data)->except('items')->toArray(),
                collect($calculated)->except('items')->toArray(),
            ));

            $quote->items()->delete();
            $quote->items()->createMany($calculated['items']);
        });

        return redirect()->route('quotes.show', $quote)->with('success', 'Cotizacion actualizada correctamente.');
    }

    public function updateStatus(Request $request, Quote $quote): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(QuoteStatus::values())],
        ]);

        $quote->update($validated);

        return back()->with('success', 'Estado actualizado correctamente.');
    }
}
