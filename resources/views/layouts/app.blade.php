<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Laravel Quote PDF Generator' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="app-shell">
        <aside class="sidebar">
            <a class="brand" href="{{ route('dashboard') }}">
                <span class="brand-mark">Q</span>
                <span>Quote PDF</span>
            </a>
            <nav class="nav">
                <a href="{{ route('dashboard') }}" @class(['active' => request()->routeIs('dashboard')])>Dashboard</a>
                <a href="{{ route('clients.index') }}" @class(['active' => request()->routeIs('clients.*')])>Clientes</a>
                <a href="{{ route('quotes.index') }}" @class(['active' => request()->routeIs('quotes.index', 'quotes.show', 'quotes.edit')])>Cotizaciones</a>
                <a href="{{ route('quotes.create') }}" @class(['active' => request()->routeIs('quotes.create')])>Nueva cotizacion</a>
            </nav>
            <p class="sidebar-foot">Creado por Nathan de Barros</p>
        </aside>

        <main class="main">
            <header class="mobile-header">
                <a class="brand" href="{{ route('dashboard') }}"><span class="brand-mark">Q</span><span>Quote PDF</span></a>
                <a class="btn btn-primary" href="{{ route('quotes.create') }}">Nueva</a>
            </header>

            @if (session('success'))
                <div class="flash">{{ session('success') }}</div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
