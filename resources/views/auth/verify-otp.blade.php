
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificación 2FA | MiniProyecto3</title>
    <link rel="stylesheet" href="{{ asset('css/lumora.css') }}">
</head>
<body class="auth-page">

    <main class="auth-card">

        <a href="{{ route('login') }}" class="brand">
            <span class="brand-symbol">✿</span>
            <span>MINIPROYECTO3</span>
        </a>

        <div class="auth-icon">✉</div>

        <p class="eyebrow">SEGURIDAD DE TU CUENTA</p>

        <h1>Verificación de dos factores</h1>

        <p class="auth-description">
            Hemos enviado un código de seguridad a tu correo.
            Introduce los seis dígitos para continuar.
        </p>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('otp.verify') }}" method="POST">
            @csrf

            <label for="code">Código de verificación</label>

            <input
                id="code"
                type="text"
                name="code"
                class="otp-input"
                placeholder="000000"
                maxlength="6"
                minlength="6"
                inputmode="numeric"
                pattern="[0-9]{6}"
                autocomplete="one-time-code"
                title="Introduce exactamente seis números."
                required
                autofocus
            >

            <p class="helper-text">
                El código vence en 5 minutos.
            </p>

            <button type="submit" class="btn-primary">
                Verificar código
            </button>
        </form>

        <a href="{{ route('login') }}" class="back-link">
            Volver al inicio de sesión
        </a>

        <p class="security-note">
            Tu seguridad es nuestra prioridad.
        </p>

    </main>

</body>
</html>
