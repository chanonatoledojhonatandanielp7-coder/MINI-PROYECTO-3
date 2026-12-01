
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | MiniProyecto3</title>
    <link rel="stylesheet" href="{{ asset('css/lumora.css') }}">
</head>
<body class="dashboard-page">

    <header class="dashboard-header">

        <a href="{{ route('dashboard') }}" class="brand">
            <span class="brand-symbol">✿</span>
            MINIPROYECTO3
        </a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn-primary" style="width:auto;padding:11px 22px">
                Cerrar sesión
            </button>
        </form>

    </header>

    <main class="dashboard-content">

        <p class="eyebrow">PANEL DE CONTROL</p>

        <div class="dashboard-card">

            <h1>Bienvenido, {{ auth()->user()->name }}</h1>

            <p>
                Has iniciado sesión correctamente mediante
                autenticación de dos factores.
            </p>

            <p>
                <strong>Correo:</strong>
                {{ auth()->user()->email }}
            </p>

            <p>
                <strong>Rol:</strong>
                {{ auth()->user()->role }}
            </p>

            <p>
                <strong>Fecha:</strong>
                {{ now()->format('d/m/Y H:i:s') }}
            </p>

        </div>

    </main>

</body>
</html>
