@extends('layouts.app')
@section('content')
    <section class="page-header"><div><h1>Editar cotizacion</h1><p>{{ $quote->quote_number }}</p></div></section>
    <form class="card quote-card" method="POST" action="{{ route('quotes.update', $quote) }}">@include('quotes._form', ['method' => 'PUT'])</form>
@endsection
