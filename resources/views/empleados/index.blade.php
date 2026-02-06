<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Empleados</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 32px; background: #f7f7f7; }
        h1 { margin-bottom: 16px; }
        .card { background: #fff; border: 1px solid #ddd; padding: 16px; border-radius: 6px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #f0f0f0; }
        .empty { text-align: center; font-weight: 600; color: #555; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Listado de Empleados</h1>
        <table>
            <thead>
                <tr>
                    <th>Cédula</th>
                    <th>Sueldo</th>
                    <th>Activo</th>
                    <th>Fecha de ingreso</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($empleados as $empleado)
                    <tr>
                        <td>{{ $empleado->cedula }}</td>
                        <td>${{ number_format($empleado->sueldo, 2) }}</td>
                        <td>{{ $empleado->activo ? 'Sí' : 'No' }}</td>
                        <td>{{ $empleado->fecha_ingreso->format('d/m/Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="empty">No se encontraron registros en el sistema</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
