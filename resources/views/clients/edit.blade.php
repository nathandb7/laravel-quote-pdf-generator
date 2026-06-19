@extends('layouts.app')
@section('content')
    <section class="page-header"><div><h1>Editar cliente</h1><p>{{ $client->name }}</p></div></section>
    <form class="card" method="POST" action="{{ route('clients.update', $client) }}">@include('clients._form', ['method' => 'PUT'])</form>
@endsection
