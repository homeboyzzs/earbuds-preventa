<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrar Pre-Ventas | Earbuds Pro X5</title>

    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">

    <style>
        body {
            background: #eef1f5;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 25px;
            display: flex;
            justify-content: center;
        }

        .panel-container {
            background: white;
            width: 90%;
            max-width: 1100px;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0px 6px 20px rgba(0,0,0,0.15);
        }

        h1 {
            font-size: 2rem;
            color: #2c3e50;
            display: flex;
            gap: 10px;
            align-items: center;
            margin-bottom: 20px;
        }

        .alert-success-custom {
            background: #d4edda;
            padding: 12px;
            border-radius: 8px;
            border-left: 5px solid #28a745;
            margin-bottom: 20px;
            color: #155724;
            font-size: 0.95rem;
        }

        .actions-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
        }

        .btn {
            padding: 10px 16px;
            border-radius: 8px;
            font-weight: bold;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 0.9rem;
            color: white;
        }

        .btn-new {
            background: #6c757d;
        }

        .btn-logout {
            background: #dc3545;
        }

        .btn-action {
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 0.85rem;
            color: white;
            text-decoration: none;
        }

        .edit-btn {
            background: #f0ad4e;
            margin-right: 5px;
        }

        .delete-btn {
            background: #d9534f;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 10px;
            overflow: hidden;
        }

        thead {
            background: #1b2a41;
            color: white;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        tr:nth-child(even) {
            background: #f5f8ff;
        }

        tr:hover {
            background: #e3ebff;
        }

        .no-records {
            text-align: center;
            color: #6c757d;
            margin-top: 15px;
            font-size: 1rem;
        }

    </style>
</head>

<body>

    <div class="panel-container">

        <h1>🎧 Registros de Pre-Venta "Earbuds Pro X5"</h1>

        @if ($message = Session::get('success'))
            <div class="alert-success-custom">
                {{ $message }}
            </div>
        @endif

        <div class="actions-row">

            {{-- Botón Registrar Nuevo --}}
            <a class="btn btn-new" href="{{ route('preventas.create') }}">
                Registrar Nuevo Suscriptor
            </a>

            {{-- Cerrar Sesión --}}
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button class="btn btn-logout">Cerrar Sesión 🔓</button>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Teléfono</th>
                    <th>Fecha Registro</th>
                    <th style="width:160px;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($preventas as $preventa)
                <tr>
                    <td>{{ $preventa->id }}</td>
                    <td>{{ $preventa->nombre }}</td>
                    <td>{{ $preventa->email }}</td>
                    <td>{{ $preventa->telefono ?? 'N/A' }}</td>
                    <td>{{ $preventa->created_at->format('d-m-Y H:i') }}</td>
                    <td>
                        <form action="{{ route('preventas.destroy', $preventa->id) }}" method="POST">
                            <a class="btn-action edit-btn" href="{{ route('preventas.edit', $preventa->id) }}">Editar</a>
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-action delete-btn"
                                onclick="return confirm('¿Seguro que desea eliminar este registro?')">
                                Eliminar
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        @if ($preventas->isEmpty())
            <p class="no-records">Aún no hay suscriptores registrados.</p>
        @endif

    </div>

</body>
</html>
