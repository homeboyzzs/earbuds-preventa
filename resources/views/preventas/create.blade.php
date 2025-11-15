<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>¡Regístrate a la Pre-Venta de los Earbuds Pro X5!</title>
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
</head>
<body>
    <div class="form-container">
        <h1>✨ Regístrate a la Pre-Venta</h1>

        @if ($message = Session::get('success'))
            <div class="alert alert-success" role="alert">
                {{ $message }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>¡Ups!</strong> Hubo problemas con los datos.<br><br>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('preventas.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="nombre">Nombre Completo:</label>
                <input type="text" name="nombre" id="nombre" value="{{ old('nombre') }}" placeholder="Ingresa tu nombre" required>
            </div>
            <div class="form-group">
                <label for="email">Correo Electrónico:</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="ejemplo@correo.com" required>
            </div>
            <div class="form-group">
                <label for="telefono">Teléfono (Opcional):</label>
                <input type="text" name="telefono" id="telefono" value="{{ old('telefono') }}" placeholder="ej: 5055-1234">
            </div>
            <button type="submit" class="btn-submit">✅ Confirmar mi Pre-Compra</button>
        </form>
        
        <a class="btn-back mt-3" href="{{ route('preventas.index') }}">⬅️ Volver a la Lista</a>
    </div>
</body>
</html>