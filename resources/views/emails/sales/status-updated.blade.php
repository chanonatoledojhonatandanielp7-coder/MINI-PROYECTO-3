<h2>Actualización de Venta #{{ $sale->id }}</h2>
<p><strong>Nuevo estado:</strong> {{ ucfirst($sale->status) }}</p>
<p><strong>Total:</strong> ${{ number_format((float) $sale->total, 2) }}</p>
@if (!empty($sale->notes))
    <p><strong>Observaciones:</strong> {{ $sale->notes }}</p>
@endif