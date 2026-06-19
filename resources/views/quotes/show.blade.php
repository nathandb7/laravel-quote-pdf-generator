@extends('layouts.app')
@section('content')
    <section class="page-header">
        <div>
            <p class="eyebrow">{{ $quote->quote_number }}</p>
            <h1>{{ $quote->title }}</h1>
            @include('quotes.partials.status-badge', ['status' => $quote->status])
        </div>
        <div class="actions">
            <a class="btn btn-success" href="{{ route('quotes.pdf', $quote) }}">Descargar PDF</a>
            <a class="btn btn-secondary" href="{{ route('quotes.edit', $quote) }}">Editar</a>
        </div>
    </section>

    <section class="detail-grid">
        <div class="card">
            <h2>Cliente</h2>
            <p><strong>{{ $quote->client->name }}</strong></p>
            <p>{{ $quote->client->company_name }}</p>
            <p>{{ $quote->client->email }} {{ $quote->client->phone }}</p>
            <p>{{ $quote->client->address }} {{ $quote->client->city }}</p>
        </div>
        <div class="card">
            <h2>Empresa emisora</h2>
            <p><strong>{{ $company['name'] }}</strong></p>
            <p>{{ $company['email'] }} {{ $company['phone'] }}</p>
            <p>{{ $company['address'] }} {{ $company['city'] }}</p>
            <p>{{ $company['tax_id'] }}</p>
        </div>
        <form class="card" method="POST" action="{{ route('quotes.status', $quote) }}">
            @csrf @method('PATCH')
            <h2>Cambiar estado</h2>
            <select name="status">
                @foreach ($statuses as $status)
                    <option value="{{ $status->value }}" @selected($quote->status === $status)>{{ $status->label() }}</option>
                @endforeach
            </select>
            <button class="btn btn-primary">Actualizar</button>
        </form>
    </section>

    <section class="card">
        <h2>Items</h2>
        <div class="table-wrap">
            <table class="responsive-table">
                <thead><tr><th>Descripcion</th><th>Cantidad</th><th>Precio</th><th>Total</th></tr></thead>
                <tbody>
                @foreach ($quote->items as $item)
                    <tr>
                        <td data-label="Descripcion">{{ $item->description }}</td>
                        <td data-label="Cantidad">{{ number_format($item->quantity, 2) }}</td>
                        <td data-label="Precio">${{ number_format($item->unit_price, 2) }}</td>
                        <td data-label="Total">${{ number_format($item->total, 2) }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        @include('quotes.partials.totals-card')
    </section>

    <section class="detail-grid">
        <div class="card"><h2>Notas</h2><p>{{ $quote->notes ?: 'Sin notas.' }}</p></div>
        <div class="card"><h2>Terminos</h2><p>{{ $quote->terms ?: 'Sin terminos.' }}</p></div>
    </section>
@endsection
