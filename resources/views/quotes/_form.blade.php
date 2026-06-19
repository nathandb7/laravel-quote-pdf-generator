@csrf
@isset($method) @method($method) @endisset

@php
    $items = old('items', $quote->exists ? $quote->items->map(fn ($item) => $item->only(['description', 'quantity', 'unit_price', 'sort_order']))->all() : [['description' => '', 'quantity' => 1, 'unit_price' => 0, 'sort_order' => 0]]);
@endphp

<div class="form-grid">
    <label>Cliente
        <select name="client_id" required>
            <option value="">Seleccionar cliente</option>
            @foreach ($clients as $client)
                <option value="{{ $client->id }}" @selected((string) old('client_id', $quote->client_id) === (string) $client->id)>{{ $client->name }} @if($client->company_name) - {{ $client->company_name }} @endif</option>
            @endforeach
        </select>
    </label>
    <label>Titulo <input name="title" value="{{ old('title', $quote->title) }}" required></label>
    <label>Estado
        <select name="status">
            @foreach ($statuses as $status)
                <option value="{{ $status->value }}" @selected(old('status', $quote->status?->value ?? 'draft') === $status->value)>{{ $status->label() }}</option>
            @endforeach
        </select>
    </label>
    <label>Fecha de emision <input type="date" name="issue_date" value="{{ old('issue_date', optional($quote->issue_date)->format('Y-m-d')) }}" required></label>
    <label>Valida hasta <input type="date" name="valid_until" value="{{ old('valid_until', optional($quote->valid_until)->format('Y-m-d')) }}"></label>
    <label>Tipo de descuento
        <select name="discount_type" data-discount-type>
            <option value="">Sin descuento</option>
            <option value="fixed" @selected(old('discount_type', $quote->discount_type) === 'fixed')>Fijo</option>
            <option value="percentage" @selected(old('discount_type', $quote->discount_type) === 'percentage')>Porcentaje</option>
        </select>
    </label>
    <label>Descuento <input type="number" step="0.01" min="0" name="discount_value" data-discount-value value="{{ old('discount_value', $quote->discount_value ?? 0) }}"></label>
    <label>Impuesto <input name="tax_name" value="{{ old('tax_name', $quote->tax_name) }}" placeholder="IVA"></label>
    <label>Tasa impuesto % <input type="number" step="0.01" min="0" max="100" name="tax_rate" data-tax-rate value="{{ old('tax_rate', $quote->tax_rate ?? 0) }}"></label>
</div>

<section class="items-panel" data-quote-form>
    <div class="section-title">
        <h2>Items</h2>
        <button class="btn btn-secondary" type="button" data-add-item>Agregar item</button>
    </div>
    <div class="items-list" data-items-list>
        @foreach ($items as $index => $item)
            <div class="item-row" data-item-row>
                <input type="hidden" name="items[{{ $index }}][sort_order]" value="{{ $index }}" data-sort-order>
                <label>Descripcion <input name="items[{{ $index }}][description]" value="{{ $item['description'] ?? '' }}" required></label>
                <label>Cantidad <input type="number" step="0.01" min="0.01" name="items[{{ $index }}][quantity]" data-item-quantity value="{{ $item['quantity'] ?? 1 }}" required></label>
                <label>Precio <input type="number" step="0.01" min="0" name="items[{{ $index }}][unit_price]" data-item-price value="{{ $item['unit_price'] ?? 0 }}" required></label>
                <label>Total <input data-item-total value="$0.00" readonly></label>
                <button class="btn btn-danger" type="button" data-remove-item>Quitar</button>
            </div>
        @endforeach
    </div>
</section>

<div class="quote-form-bottom">
    <div class="form-grid">
        <label class="span-2">Notas <textarea name="notes">{{ old('notes', $quote->notes) }}</textarea></label>
        <label class="span-2">Terminos <textarea name="terms">{{ old('terms', $quote->terms) }}</textarea></label>
    </div>
    @include('quotes.partials.totals-card')
</div>

@if ($errors->any())
    <div class="errors">{{ implode(' ', $errors->all()) }}</div>
@endif

<template data-item-template>
    <div class="item-row" data-item-row>
        <input type="hidden" name="items[__INDEX__][sort_order]" value="__INDEX__" data-sort-order>
        <label>Descripcion <input name="items[__INDEX__][description]" required></label>
        <label>Cantidad <input type="number" step="0.01" min="0.01" name="items[__INDEX__][quantity]" data-item-quantity value="1" required></label>
        <label>Precio <input type="number" step="0.01" min="0" name="items[__INDEX__][unit_price]" data-item-price value="0" required></label>
        <label>Total <input data-item-total value="$0.00" readonly></label>
        <button class="btn btn-danger" type="button" data-remove-item>Quitar</button>
    </div>
</template>

<div class="actions">
    <button class="btn btn-primary">Guardar cotizacion</button>
    <a class="btn btn-secondary" href="{{ route('quotes.index') }}">Cancelar</a>
</div>
