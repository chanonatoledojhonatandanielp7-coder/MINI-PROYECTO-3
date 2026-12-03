<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Venta #{{ $sale->id }} | MiniProyecto3</title><link rel="stylesheet" href="{{ asset('css/lumora.css') }}"><style>.sale-table{width:100%;border-collapse:collapse;background:#fff}.sale-table th,.sale-table td{padding:12px;text-align:left;border-bottom:1px solid #e8eeeb}</style></head>
<body class="dashboard-page">
    <header class="dashboard-header"><a href="{{ route('sales.index') }}" class="brand">← Ventas</a><a href="{{ route('catalogo.panel') }}">Catálogo</a></header>
    <main class="dashboard-content">
        <p class="eyebrow">DETALLE DE VENTA</p><h1>Venta #{{ $sale->id }}</h1>
        @if(session('success'))<p role="status">{{ session('success') }}</p>@endif
        @if($errors->any())<p role="alert">{{ $errors->first() }}</p>@endif
        <section class="dashboard-card">
            <p><strong>Comprador:</strong> {{ $sale->buyer?->name }} ({{ $sale->buyer?->email }})</p>
            <p><strong>Vendedor:</strong> {{ $sale->seller?->name }}</p>
            <p><strong>Estado:</strong> {{ ucfirst($sale->status) }}</p>
            <p><strong>Total:</strong> ${{ number_format((float) $sale->total, 2) }}</p>
            @if($sale->rejection_reason)<p><strong>Motivo de rechazo:</strong> {{ $sale->rejection_reason }}</p>@endif
            @if($sale->validator)<p><strong>Revisó:</strong> {{ $sale->validator->name }} · {{ $sale->validated_at?->format('d/m/Y H:i') }}</p>@endif
        </section>
        <section class="dashboard-card" style="margin-top:20px;overflow:auto">
            <h2>Productos</h2>
            <table class="sale-table"><thead><tr><th>Producto</th><th>Cantidad</th><th>Precio unitario</th><th>Subtotal</th></tr></thead><tbody>
                @foreach($sale->details as $detail)
                    <tr><td>{{ $detail->product?->name ?? 'Producto eliminado' }}</td><td>{{ $detail->quantity }}</td><td>${{ number_format((float) $detail->unit_price, 2) }}</td><td>${{ number_format((float) $detail->subtotal, 2) }}</td></tr>
                @endforeach
            </tbody></table>
        </section>

        @if((in_array(auth()->user()->role, ['administrador', 'gerente'], true) || auth()->id() === $sale->seller_id) && $sale->status === 'pendiente')
            <section class="dashboard-card" style="margin-top:20px">
                <h2>Revisar venta</h2>
                <form action="{{ route('sales.validate', $sale) }}" method="POST">
                    @csrf @method('PATCH')
                    <label>Decisión
                        <select name="status" id="saleStatus" required><option value="validada">Validar</option><option value="rechazada">Rechazar</option></select>
                    </label>
                    <label id="reasonField" style="display:none">Motivo de rechazo
                        <textarea name="rejection_reason" maxlength="500"></textarea>
                    </label>
                    <button class="btn-primary" type="submit">Guardar decisión</button>
                </form>
            </section>
        @endif

        @if($sale->ticket)
            @can('download', $sale->ticket)
                <a class="btn-primary" href="{{ route('tickets.download', $sale->ticket) }}">Descargar comprobante</a>
            @endcan
        @elseif(auth()->id() === $sale->buyer_id || in_array(auth()->user()->role, ['administrador', 'gerente'], true))
            <form action="{{ route('tickets.generate', $sale) }}" method="POST" style="margin-top:20px">
                @csrf <button class="btn-primary" type="submit">Generar comprobante PDF</button>
            </form>
        @endif
    </main>
    <script>
        const statusSelect = document.getElementById('saleStatus');
        const reasonField = document.getElementById('reasonField');
        statusSelect?.addEventListener('change', () => reasonField.style.display = statusSelect.value === 'rechazada' ? 'block' : 'none');
        if (statusSelect) statusSelect.dispatchEvent(new Event('change'));
    </script>
</body>
</html>
