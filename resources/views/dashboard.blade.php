@extends('layouts.app')

@section('content')
    <section class="page-header">
        <div>
            <p class="eyebrow">{{ $company['name'] }}</p>
            <h1>Dashboard</h1>
            <p>Gestiona clientes, cotizaciones y PDFs profesionales desde un starter Laravel limpio.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('quotes.create') }}">Nueva cotizacion</a>
    </section>

    <section class="stats-grid">
        <article class="stat-card"><span>Clientes</span><strong>{{ $totalClients }}</strong></article>
        <article class="stat-card"><span>Cotizaciones</span><strong>{{ $totalQuotes }}</strong></article>
        <article class="stat-card"><span>Aceptadas</span><strong>{{ $acceptedQuotes }}</strong></article>
        <article class="stat-card"><span>Pendientes</span><strong>{{ $pendingQuotes }}</strong></article>
        <article class="stat-card wide"><span>Total presupuestado</span><strong>${{ number_format($totalBudgeted, 2) }}</strong></article>
    </section>

    <section class="card">
        <div class="section-title">
            <h2>Ultimas cotizaciones</h2>
            <a href="{{ route('quotes.index') }}">Ver todas</a>
        </div>
        <div class="table-wrap">
            <table class="responsive-table">
                <thead><tr><th>Numero</th><th>Cliente</th><th>Estado</th><th>Total</th><th>Acciones</th></tr></thead>
                <tbody>
                    @forelse ($latestQuotes as $quote)
                        <tr>
                            <td data-label="Numero">{{ $quote->quote_number }}</td>
                            <td data-label="Cliente">{{ $quote->client->name }}</td>
                            <td data-label="Estado">@include('quotes.partials.status-badge', ['status' => $quote->status])</td>
                            <td data-label="Total">${{ number_format($quote->total, 2) }}</td>
                            <td data-label="Acciones"><a class="btn btn-ghost" href="{{ route('quotes.show', $quote) }}">Ver</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5">Todavia no hay cotizaciones.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
