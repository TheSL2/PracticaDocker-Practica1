<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Desafío de Autenticación de Dos Factores</title>
    <style>
        body { font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background: #f4f6f9; }
        .card { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
        input { width: 100%; padding: 10px; margin: 10px 0; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        button { width: 100%; padding: 10px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
        button:hover { background: #0056b3; }
        .recovery-link { display: block; margin-top: 15px; text-align: center; font-size: 14px; color: #555; text-decoration: none; }
    </style>
</head>
<body>

<div class="card">
    <h2>Verificación de Seguridad (2FA)</h2>
    <p>Por favor, ingresa el código de 6 dígitos provisto por tu aplicación de autenticación (TOTP)</p>

    <form method="POST" action="/two-factor-challenge">
        @csrf

        <div>
            <label>Código de autenticación:</label>
            <input type="text" name="code" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="one-time-code"> 
        </div>

        <button type="submit">Verificar Código</button> 

        <hr style="margin: 20px 0; border: 0; border-top: 1px solid #eee;">

        <a href="#" class="recovery-link" onclick="document.getElementById('recovery').style.display='block'; return false;">
            Usar un código de recuperación de emergencia 
        </a>

        <div id="recovery" style="display:none; margin-top:10px;">
            <label style="color: #ca1a1a; font-weight: bold;">Código de Recuperación:</label>
            <input type="text" name="recovery_code"> 
        </div>
    </form>
</div>

</body>
</html>