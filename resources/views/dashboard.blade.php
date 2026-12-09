<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | MiniProyecto3</title>
    <link rel="stylesheet" href="{{ asset('css/lumora.css') }}">
    <style>
        .metric-grid,.dashboard-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px;margin:20px 0}
        .metric-card,.panel{background:#fff;border-radius:16px;padding:22px;box-shadow:0 12px 30px #173b3012}
        .metric-card strong{display:block;font-size:30px;margin-top:8px}
        .panel{margin:20px 0;overflow:auto}.panel table{width:100%;border-collapse:collapse}.panel th,.panel td{text-align:left;padding:11px;border-bottom:1px solid #e8eeeb}
        .dashboard-links{display:flex;gap:10px;flex-wrap:wrap}.dashboard-links a{width:auto;text-decoration:none}
    </style>
</head>
<body class="dashboard-page">
    <header class="dashboard-header">
        <a href="{{ route('dashboard') }}" class="brand"><span class="brand-symbol">✿</span> MINIPROYECTO3</a>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn-primary" style="width:auto;padding:11px 22px">Cerrar sesión</button>
        </form>
    </header>

    <main class="dashboard-content">
        <p class="eyebrow">PANEL ADMINISTRATIVO</p>
        <div class="dashboard-card">
            <h1>Bienvenido, {{ $user->name }}</h1>
            <p>Resumen de clientes, catálogo y ventas confirmadas.</p>
            <div class="dashboard-links">
                <a class="btn-primary" href="{{ route('catalogo.panel') }}">Administrar catálogo</a>
                <a class="btn-primary" href="{{ route('sales.index') }}">Consultar ventas</a>
            </div>
        </div>

        <section class="metric-grid">
            <article class="metric-card"><span>Total de usuarios</span><strong>{{ $metrics['users'] }}</strong></article>
            <article class="metric-card"><span>Vendedores con productos</span><strong>{{ $metrics['sellers'] }}</strong></article>
            <article class="metric-card"><span>Compradores con compras registradas</span><strong>{{ $metrics['buyers'] }}</strong></article>
        </section>

        <div class="dashboard-grid">
            <section class="panel">
                <h2>Productos por categoría</h2>
                <table><thead><tr><th>Categoría</th><th>Productos</th></tr></thead><tbody>
                    @forelse($categoryProducts as $category)
                        <tr><td>{{ $category->name }}</td><td>{{ $category->products_count }}</td></tr>
                    @empty
                        <tr><td colspan="2">No hay categorías.</td></tr>
                    @endforelse
                </tbody></table>
            </section>

            <section class="panel">
                <h2>Producto más vendido</h2>
                @if($bestProduct)
                    <p><strong>{{ $bestProduct->name }}</strong></p>
                    <p>{{ $bestProduct->category?->name ?? 'Sin categoría' }} · {{ $bestProduct->units_sold }} unidades</p>
                @else
                    <p>Aún no hay ventas validadas.</p>
                @endif
            </section>
        </div>

        <section class="panel">
            <h2>Comprador más frecuente por categoría</h2>
            <table><thead><tr><th>Categoría</th><th>Comprador</th><th>Compras</th></tr></thead><tbody>
                @forelse($frequentBuyers as $row)
                    <tr><td>{{ $row['category'] }}</td><td>{{ $row['buyer'] ?? 'Sin compras validadas' }}</td><td>{{ $row['orders'] }}</td></tr>
                @empty
                    <tr><td colspan="3">No hay categorías.</td></tr>
                @endforelse
            </tbody></table>
        </section>

        <section class="panel">
            <h2>Actividad reciente</h2>
            <table><thead><tr><th>Venta</th><th>Comprador</th><th>Vendedor</th><th>Estado</th><th>Total</th></tr></thead><tbody>
                @forelse($recentSales as $sale)
                    <tr>
                        <td><a href="{{ route('sales.show', $sale) }}">#{{ $sale->id }}</a></td>
                        <td>{{ $sale->buyer?->name ?? '—' }}</td>
                        <td>{{ $sale->seller?->name ?? '—' }}</td>
                        <td>{{ ucfirst($sale->status) }}</td>
                        <td>${{ number_format((float) $sale->total, 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5">No hay ventas registradas.</td></tr>
                @endforelse
            </tbody></table>
        </section>
    </main>
</body>
</html>
