<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <style>
        body { color: #0f172a; font-family: DejaVu Sans, sans-serif; font-size: 12px; line-height: 1.5; }
        .header { border-bottom: 2px solid #2563eb; margin-bottom: 28px; padding-bottom: 18px; }
        .brand { font-size: 24px; font-weight: bold; }
        .muted { color: #64748b; }
        .grid { display: table; margin-bottom: 24px; width: 100%; }
        .col { display: table-cell; vertical-align: top; width: 50%; }
        .right { text-align: right; }
        h1 { font-size: 30px; margin: 0 0 6px; }
        h2 { font-size: 14px; margin: 0 0 8px; text-transform: uppercase; }
        table { border-collapse: collapse; width: 100%; }
        th { background: #f8fafc; color: #64748b; font-size: 11px; padding: 10px; text-align: left; text-transform: uppercase; }
        td { border-bottom: 1px solid #e2e8f0; padding: 10px; }
        .num { text-align: right; }
        .totals { margin-left: auto; margin-top: 20px; width: 300px; }
        .totals td { border: 0; padding: 6px 0; }
        .grand td { border-top: 2px solid #2563eb; color: #2563eb; font-size: 18px; font-weight: bold; padding-top: 12px; }
        .box { background: #f8fafc; border: 1px solid #e2e8f0; margin-top: 20px; padding: 14px; }
        .footer { bottom: 0; color: #64748b; font-size: 10px; left: 0; position: fixed; right: 0; text-align: center; }
    </style>
</head>
<body>
    <div class="header grid">
        <div class="col">
            <div class="brand">{{ $company['name'] }}</div>
            <div class="muted">{{ $company['email'] }} | {{ $company['phone'] }}</div>
            <div class="muted">{{ $company['address'] }} {{ $company['city'] }}</div>
            @if($company['tax_id']) <div class="muted">Tax ID: {{ $company['tax_id'] }}</div> @endif
        </div>
        <div class="col right">
            <h1>Cotizacion</h1>
            <div><strong>{{ $quote->quote_number }}</strong></div>
            <div class="muted">Emitida: {{ $quote->issue_date->format('Y-m-d') }}</div>
            <div class="muted">Valida hasta: {{ $quote->valid_until?->format('Y-m-d') ?: '-' }}</div>
        </div>
    </div>

    <div class="grid">
        <div class="col">
            <h2>Cliente</h2>
            <strong>{{ $quote->client->name }}</strong><br>
            {{ $quote->client->company_name }}<br>
            {{ $quote->client->email }} {{ $quote->client->phone }}<br>
            {{ $quote->client->address }} {{ $quote->client->city }}
        </div>
        <div class="col right">
            <h2>Proyecto</h2>
            <strong>{{ $quote->title }}</strong><br>
            Estado: {{ $quote->status->label() }}
        </div>
    </div>

    <table>
        <thead><tr><th>Descripcion</th><th class="num">Cantidad</th><th class="num">Precio</th><th class="num">Total</th></tr></thead>
        <tbody>
            @foreach ($quote->items as $item)
                <tr>
                    <td>{{ $item->description }}</td>
                    <td class="num">{{ number_format($item->quantity, 2) }}</td>
                    <td class="num">${{ number_format($item->unit_price, 2) }}</td>
                    <td class="num">${{ number_format($item->total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals">
        <tr><td>Subtotal</td><td class="num">${{ number_format($quote->subtotal, 2) }}</td></tr>
        <tr><td>Descuento</td><td class="num">-${{ number_format($quote->discount_total, 2) }}</td></tr>
        <tr><td>{{ $quote->tax_name ?: 'Impuestos' }} {{ number_format($quote->tax_rate, 2) }}%</td><td class="num">${{ number_format($quote->tax_total, 2) }}</td></tr>
        <tr class="grand"><td>Total</td><td class="num">${{ number_format($quote->total, 2) }}</td></tr>
    </table>

    @if($quote->notes)
        <div class="box"><h2>Notas</h2>{{ $quote->notes }}</div>
    @endif
    @if($quote->terms)
        <div class="box"><h2>Terminos y condiciones</h2>{{ $quote->terms }}</div>
    @endif

    <div class="footer">Generado con Laravel Quote PDF Generator. Creado por Nathan de Barros.</div>
</body>
</html>
