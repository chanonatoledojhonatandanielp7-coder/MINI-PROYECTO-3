<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Ventas | MiniProyecto3</title><link rel="stylesheet" href="{{ asset('css/lumora.css') }}"><style>.sales-table{width:100%;border-collapse:collapse;background:#fff}.sales-table th,.sales-table td{padding:12px;text-align:left;border-bottom:1px solid #e8eeeb}</style></head>
<body class="dashboard-page">
    <header class="dashboard-header"><a href="{{ route('dashboard') }}" class="brand">MINIPROYECTO3</a><a href="{{ route('catalogo.panel') }}">Catálogo</a></header>
    <main class="dashboard-content">
        <p class="eyebrow">COMPRAS Y VENTAS</p><h1>Ventas</h1>
        @if(session('success'))<p role="status">{{ session('success') }}</p>@endif
        <table class="sales-table"><thead><tr><th>Folio</th><th>Comprador</th><th>Vendedor</th><th>Fecha</th><th>Estado</th><th>Total</th></tr></thead><tbody>
            @forelse($sales as $sale)
                <tr>
                    <td><a href="{{ route('sales.show', $sale) }}">#{{ $sale->id }}</a></td>
                    <td>{{ $sale->buyer?->name ?? '—' }}</td><td>{{ $sale->seller?->name ?? '—' }}</td>
                    <td>{{ $sale->created_at->format('d/m/Y H:i') }}</td><td>{{ ucfirst($sale->status) }}</td>
                    <td>${{ number_format((float) $sale->total, 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="6">Todavía no hay ventas.</td></tr>
            @endforelse
        </tbody></table>
        <div style="margin-top:20px">{{ $sales->links() }}</div>
    </main>
</body>
</html>
