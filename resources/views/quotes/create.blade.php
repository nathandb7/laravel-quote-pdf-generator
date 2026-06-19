@extends('layouts.app')
@section('content')
    <section class="page-header"><div><h1>Nueva cotizacion</h1><p>Crea items, aplica descuentos e impuestos y genera un PDF profesional.</p></div></section>
    <form class="card quote-card" method="POST" action="{{ route('quotes.store') }}">@include('quotes._form')</form>
@endsection
