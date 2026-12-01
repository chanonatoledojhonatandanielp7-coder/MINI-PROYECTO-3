<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Código de verificación</title>
</head>
<body>
    <h2>MiniProyecto3 - Verificación de seguridad</h2>

    <p>Hola, has solicitado ingresar a tu cuenta.</p>

    <p>Tu código de verificación es:</p>

    <h1 style="letter-spacing: 8px;">
        {{ $code }}
    </h1>

    <p>Este código tiene una vigencia de 5 minutos.</p>

    <p>Si no solicitaste este acceso, ignora este mensaje.</p>
</body>
</html>