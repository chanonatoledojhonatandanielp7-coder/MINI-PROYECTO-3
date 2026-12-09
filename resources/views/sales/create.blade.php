<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Comprar | MiniProyecto3</title><link rel="stylesheet" href="{{ asset('css/lumora.css') }}"></head>
<body class="dashboard-page">
    <header class="dashboard-header"><a href="{{ route('catalogo.panel') }}" class="brand">MINIPROYECTO3</a><a href="{{ route('sales.index') }}">Mis ventas</a></header>
    <main class="dashboard-content">
        <p class="eyebrow">CATÁLOGO</p><h1>Selecciona productos</h1>
        @if($errors->any())<div role="alert">{{ $errors->first() }}</div>@endif
        <form action="{{ route('sales.store') }}" method="POST">
            @csrf
            <input type="hidden" name="checkout_key" value="{{ $checkoutKey }}">
            <div class="dashboard-grid">
                @forelse($products as $product)
                    <article class="dashboard-card">
                        <h2>{{ $product->name }}</h2>
                        <p>{{ $product->category?->name ?? 'Sin categoría' }} · {{ $product->seller->name }}</p>
                        <p>${{ number_format((float) $product->price, 2) }} · Disponibles: {{ $product->stock }}</p>
                        <label>Cantidad
                            <input type="number" name="items[{{ $product->id }}][quantity]" min="0" max="{{ $product->stock }}" value="0">
                        </label>
                        <input type="hidden" name="items[{{ $product->id }}][product_id]" value="{{ $product->id }}">
                    </article>
                @empty
                    <p>No hay productos disponibles para comprar.</p>
                @endforelse
            </div>
            @if($products->isNotEmpty())<button class="btn-primary" type="submit">Registrar compra</button>@endif
        </form>
    </main>
    <script>
        document.querySelector('form[action="{{ route('sales.store') }}"]')?.addEventListener('submit', event => {
            event.currentTarget.querySelectorAll('input[type="number"]').forEach(input => {
                if (Number(input.value) < 1) {
                    const productId = input.name.match(/items\[(\d+)\]/)?.[1];
                    input.remove();
                    event.currentTarget.querySelector(`input[name="items[${productId}][product_id]"]`)?.remove();
                }
            });
        });
    </script>
</body>
</html>
