<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Perfil Seguro</title>
    <style>
        body { font-family: sans-serif; background: #f4f6f9; padding: 40px; display: flex; justify-content: center; }
        .container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); width: 100%; max-width: 500px; }
        .status-box { padding: 15px; border-radius: 4px; margin-bottom: 20px; font-weight: bold; text-align: center; }
        .active { background: #d4edda; color: #155724; }
        .inactive { background: #f8d7da; color: #721c24; }
        button { width: 100%; padding: 12px; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; font-size: 16px; margin-top: 10px; }
        .btn-enable { background: #28a745; color: white; }
        .btn-disable { background: #dc3545; color: white; }
        .btn-qr { background: #17a2b8; color: white; text-align: center; display: block; text-decoration: none; padding: 12px; border-radius: 4px; font-weight: bold; margin-top: 10px; box-sizing: border-box;}
    </style>
</head>
<body>

<div class="container">
    <h2>Configuración de Seguridad</h2>
    <p>Bienvenido, <strong>{{ $user->name }}</strong> ({{ $user->email }})</p>

    @if (session('status'))
        <div style="background: #e2e3e5; color: #383d41; padding: 10px; margin-bottom: 15px; border-radius: 4px;">
            {{ session('status') }}
        </div>
    @endif

    @if ($user->two_factor_secret)
        <div class="status-box active">
            🔒 La Autenticación de Dos Factores (2FA) está ACTIVADA.
        </div>

        <a href="{{ route('2fa.qr') }}" class="btn-qr">Ver mi Código QR / Clave Secreta</a>

        <form method="POST" action="{{ route('2fa.disable') }}">
            @csrf
            <button type="submit" class="btn-disable">Desactivar 2FA</button>
        </form>
    @else
        <div class="status-box inactive">
            🔓 La Autenticación de Dos Factores (2FA) está DESACTIVADA.
        </div>

        <form method="POST" action="{{ route('2fa.enable') }}">
            @csrf
            <button type="submit" class="btn-enable">Activar 2FA Seguro</button>
        </form>
    @endif
</div>

</body>
</html>