@extends('layouts.app')
@section('content')
    <section class="page-header"><div><h1>Cotizaciones</h1><p>Listado completo con estados, clientes y acciones rapidas.</p></div><a class="btn btn-primary" href="{{ route('quotes.create') }}">Nueva cotizacion</a></section>
    <section class="card">
        <div class="table-wrap">
            <table class="responsive-table">
                <thead><tr><th>Numero</th><th>Cliente</th><th>Titulo</th><th>Estado</th><th>Fecha</th><th>Validez</th><th>Total</th><th>Acciones</th></tr></thead>
                <tbody>
                @forelse ($quotes as $quote)
                    <tr>
                        <td data-label="Numero">{{ $quote->quote_number }}</td>
                        <td data-label="Cliente">{{ $quote->client->name }}</td>
                        <td data-label="Titulo">{{ $quote->title }}</td>
                        <td data-label="Estado">@include('quotes.partials.status-badge', ['status' => $quote->status])</td>
                        <td data-label="Fecha">{{ $quote->issue_date->format('Y-m-d') }}</td>
                        <td data-label="Validez">{{ $quote->valid_until?->format('Y-m-d') ?: '-' }}</td>
                        <td data-label="Total" class="total-cell">${{ number_format($quote->total, 2) }}</td>
                        <td data-label="Acciones" class="row-actions"><a class="btn btn-ghost" href="{{ route('quotes.show', $quote) }}">Ver</a><a class="btn btn-secondary" href="{{ route('quotes.edit', $quote) }}">Editar</a><a class="btn btn-success" href="{{ route('quotes.pdf', $quote) }}">PDF</a></td>
                    </tr>
                @empty
                    <tr><td colspan="8">No hay cotizaciones todavia.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $quotes->links() }}
    </section>
@endsection
