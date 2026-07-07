<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Práctica 4 - Formulario Seguro</title>
</head>
<body>

    <h1>Enviar Comentario</h1>

    @if(session('success'))
        <div style="color: green; background: #e6ffe6; padding: 10px; margin-bottom: 15px; border: 1px solid green;">
            <strong>{{ session('success') }}</strong><br>
            <strong>Título recibido (Sanitizado):</strong> {{ session('titulo_limpio') }}<br>
            <strong>Contenido recibido (Sanitizado):</strong> {{ session('contenido_limpio') }}
        </div>
    @endif

    @if($errors->any())
        <div style="color: red; background: #ffe6e6; padding: 10px; margin-bottom: 15px; border: 1px solid red;">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/comentarios" method="POST">
        @csrf
        
        <p>
            <label for="titulo">Título:</label><br>
            <input type="text" name="titulo" id="titulo" required value="{{ old('titulo') }}">
        </p>

        <p>
            <label for="email">Correo Electrónico:</label><br>
            <input type="email" name="email" id="email" required value="{{ old('email') }}">
        </p>

        <p>
            <label for="contenido">Contenido del Comentario:</label><br>
            <textarea name="contenido" id="contenido" rows="5" cols="40" required>{{ old('contenido') }}</textarea>
        </p>

        <button type="submit">Enviar Comentario</button>
    </form>

</body>
</html>