<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Vincular Google Authenticator</title>
    <style>
        body { font-family: sans-serif; background: #f4f6f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); text-align: center; max-width: 400px; }
        .qr-container svg { width: 200px; height: 200px; margin: 20px 0; }
        .secret-key { background: #e9ecef; padding: 10px; font-family: monospace; font-size: 14px; border-radius: 4px; word-break: break-all; }
        .btn-back { display: inline-block; margin-top: 20px; color: #007bff; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

<div class="card">
    <h2>Escanea el Código QR</h2>
    <p>Abre Google Authenticator o Authy en tu teléfono celular y escanea este código para empezar a generar claves dinámicas TOTP:</p>

    <div class="qr-container">
        {!! $qrCode !!} </div>

    <p>Si no puedes escanear el QR, introduce manualmente esta clave secreta en la app:</p>
    <div class="secret-key">{{ $secretKey }}</div>

    <a href="/perfil" class="btn-back">← Volver al Perfil</a>
</div>

</body>
</html>