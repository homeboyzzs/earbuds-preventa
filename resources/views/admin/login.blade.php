<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso de Administración</title>

    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">

    <style>
        body {
            background: #eef1f5;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .login-card {
            background: #243447;
            color: white;
            width: 380px;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0px 6px 15px rgba(0,0,0,0.25);
            text-align: center;
        }

        .login-card h2 {
            margin-bottom: 20px;
            font-size: 1.8em;
        }

        .input-group {
            margin-bottom: 15px;
            text-align: left;
        }

        .input-group label {
            font-weight: bold;
            color: #dcdcdc;
        }

        .input-group input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 8px;
            border: 1px solid #555;
            background: #1d2733;
            color: white;
        }

        .btn-login {
            background: linear-gradient(90deg, #6a0dad, #9b59b6);
            border: none;
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            color: white;
            font-size: 1em;
            font-weight: bold;
            cursor: pointer;
            margin-top: 15px;
        }

        .btn-login:hover {
            opacity: .93;
        }

        .back-link {
            margin-top: 18px;
            display: inline-block;
            color: #c6c6ff;
            text-decoration: none;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        .alert-error {
            background: #ff4d4d;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 0.9em;
        }
    </style>

</head>
<body>

    <div class="login-card">

        <h2>🔑 Acceso de Administración</h2>

        {{-- Mostrar errores --}}
        @if ($errors->any())
            <div class="alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.post') }}" method="POST">
            @csrf

            <div class="input-group">
                <label>Usuario:</label>
                <input type="text" name="username" required value="{{ old('username') }}">
            </div>

            <div class="input-group">
                <label>Contraseña:</label>
                <input type="password" name="password" required>
            </div>

            <button type="submit" class="btn-login">Ingresar</button>

        </form>

        <a href="/" class="back-link">⬅ Volver a la Tienda</a>
    </div>

</body>
</html>
