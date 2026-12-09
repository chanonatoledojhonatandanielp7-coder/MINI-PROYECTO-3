
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión | ArteShop</title>
    <link rel="stylesheet" href="{{ asset('css/lumora.css') }}">
</head>
<body class="auth-page">

    <main class="auth-card">

        <a href="{{ route('login') }}" class="brand">
            <span class="brand-symbol">✿</span>
            <span>ARTESHOP</span>
        </a>

        <div class="auth-icon">✧</div>

        <p class="eyebrow">ARTESANÍA QUE CUENTA HISTORIAS</p>

        <h1>Bienvenida xd </h1>

        <p class="auth-description">
            Descubre productos únicos y apoya el talento local.
            Inicia sesión para continuar.
        </p>

        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ url('/login') }}" method="POST">
            @csrf

            <label for="email">Correo electrónico</label>

            <input
                id="email"
                type="email"
                name="email"
                placeholder="tu@correo.com"
                value="{{ old('email') }}"
                autocomplete="email"
                required
            >

            <br><br>

            <label for="password">Contraseña</label>

            <input
                id="password"
                type="password"
                name="password"
                placeholder="Ingresa tu contraseña"
                autocomplete="current-password"
                required
            >

            <br><br>

            <button class="btn-primary" type="submit">
                Iniciar sesión →
            </button>
        </form>

        <p class="security-note">
            Acceso protegido con autenticación de dos factores.
        </p>

    </main>

</body>
</html>
