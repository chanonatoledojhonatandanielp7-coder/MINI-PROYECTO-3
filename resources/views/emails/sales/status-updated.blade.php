<h2>Actualización de Venta #{{ $sale->id }}</h2>
<p><strong>Nuevo estado:</strong> {{ ucfirst($sale->status) }}</p>
<p><strong>Total:</strong> ${{ number_format((float) $sale->total, 2) }}</p>
<p><strong>Comprador:</strong> {{ $sale->buyer->name ?? 'N/A' }}</p>
<p><strong>Vendedor:</strong> {{ $sale->seller->name ?? 'N/A' }}</p>
@if (!empty($sale->rejection_reason))
    <p><strong>Motivo de rechazo:</strong> {{ $sale->rejection_reason }}</p>
@endif
<ul>
    @foreach ($sale->details as $detail)
        <li>{{ $detail->product->name ?? 'Producto #' . $detail->product_id }} — {{ $detail->quantity }} × ${{ number_format((float) $detail->unit_price, 2) }}</li>
    @endforeach
</ul>
