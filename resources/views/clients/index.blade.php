@extends('layouts.app')
@section('content')
    <section class="page-header"><div><h1>Clientes</h1><p>Base simple de clientes para generar cotizaciones.</p></div><a class="btn btn-primary" href="{{ route('clients.create') }}">Nuevo cliente</a></section>
    <section class="card">
        <div class="table-wrap">
            <table class="responsive-table">
                <thead><tr><th>Nombre</th><th>Empresa</th><th>Email</th><th>Cotizaciones</th><th>Acciones</th></tr></thead>
                <tbody>
                @forelse ($clients as $client)
                    <tr>
                        <td data-label="Nombre">{{ $client->name }}</td>
                        <td data-label="Empresa">{{ $client->company_name ?: '-' }}</td>
                        <td data-label="Email">{{ $client->email ?: '-' }}</td>
                        <td data-label="Cotizaciones">{{ $client->quotes_count }}</td>
                        <td data-label="Acciones" class="row-actions"><a class="btn btn-ghost" href="{{ route('clients.show', $client) }}">Ver</a><a class="btn btn-secondary" href="{{ route('clients.edit', $client) }}">Editar</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5">No hay clientes todavia.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $clients->links() }}
    </section>
@endsection
