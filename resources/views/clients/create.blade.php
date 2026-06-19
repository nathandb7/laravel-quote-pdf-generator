@extends('layouts.app')
@section('content')
    <section class="page-header"><div><h1>Nuevo cliente</h1><p>Registra los datos del cliente para futuras cotizaciones.</p></div></section>
    <form class="card" method="POST" action="{{ route('clients.store') }}">@include('clients._form')</form>
@endsection
