<h2>Venta #{{ $sale->id }}</h2>
<p><strong>Estado:</strong> {{ ucfirst($sale->status) }}</p>
<p><strong>Comprador:</strong> {{ $sale->buyer->name ?? 'N/A' }}</p>
<p><strong>Vendedor:</strong> {{ $sale->seller->name ?? 'N/A' }}</p>
<p><strong>Total:</strong> ${{ number_format((float) $sale->total, 2) }}</p>

<ul>
    @foreach ($sale->details as $detail)
        <li>
            {{ $detail->product->name ?? 'Producto #' . $detail->product_id }}
            — Cantidad: {{ $detail->quantity }}
            — Subtotal: ${{ number_format((float) $detail->subtotal, 2) }}
        </li>
    @endforeach
</ul>