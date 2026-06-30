<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reporte de Personal Militar</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f4f4f5; font-weight: bold; color: #18181b; }
        h1 { font-size: 18px; color: #18181b; text-align: center; }
    </style>
</head>
<body>
    <h1>Reporte de Personal Militar</h1>
    <p>Fecha de generación: {{ now()->format('d/m/Y H:i') }}</p>
    <table>
        <thead>
            <tr>
                <th>Legajo</th>
                <th>Apellido y Nombre</th>
                <th>Grado</th>
                <th>Unidad</th>
                <th>Estado</th>
                <th>Fecha Ingreso</th>
            </tr>
        </thead>
        <tbody>
            @foreach($personals as $p)
            <tr>
                <td>{{ $p->codigo }}</td>
                <td>{{ $p->apellido }}, {{ $p->nombre }}</td>
                <td>{{ $p->grado ?? '—' }}</td>
                <td>{{ $p->unidad ?? '—' }}</td>
                <td>{{ ucfirst($p->estado) }}</td>
                <td>{{ $p->fecha_ingreso ? $p->fecha_ingreso->format('d/m/Y') : '—' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
