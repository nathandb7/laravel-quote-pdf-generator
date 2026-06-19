@extends('layouts.app')
@section('content')
    <section class="page-header"><div><h1>{{ $client->name }}</h1><p>{{ $client->company_name ?: 'Cliente independiente' }}</p></div><a class="btn btn-secondary" href="{{ route('clients.edit', $client) }}">Editar</a></section>
    <section class="detail-grid">
        <div class="card">
            <h2>Datos del cliente</h2>
            <dl class="detail-list">
                <dt>Email</dt><dd>{{ $client->email ?: '-' }}</dd>
                <dt>Telefono</dt><dd>{{ $client->phone ?: '-' }}</dd>
                <dt>Tax ID</dt><dd>{{ $client->tax_id ?: '-' }}</dd>
                <dt>Direccion</dt><dd>{{ trim($client->address.' '.$client->city) ?: '-' }}</dd>
            </dl>
        </div>
        <div class="card">
            <h2>Cotizaciones</h2>
            @forelse ($client->quotes as $quote)
                <p class="quote-line"><a href="{{ route('quotes.show', $quote) }}">{{ $quote->quote_number }}</a><span>${{ number_format($quote->total, 2) }}</span></p>
            @empty
                <p>Este cliente aun no tiene cotizaciones.</p>
            @endforelse
        </div>
    </section>
@endsection
