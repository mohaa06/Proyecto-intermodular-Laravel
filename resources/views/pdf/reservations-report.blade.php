<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Informe de reservas</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #16382b; }
        h1 { color: #184D39; margin-bottom: 6px; }
        p { color: #287C5C; margin-top: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #d7e8e0; padding: 8px; text-align: left; }
        th { background: #E9F2EE; color: #184D39; }
        .meta { margin-bottom: 20px; }
    </style>
</head>
<body>
    <h1>Informe de reservas</h1>
    <p>Sistema de reservas deportivas - SportBooking</p>

    <div class="meta">
        <strong>Fecha de generación:</strong> {{ now()->format('d/m/Y H:i') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>Código</th>
                <th>Usuario</th>
                <th>Pista</th>
                <th>Fecha</th>
                <th>Horario</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reservations as $reservation)
                <tr>
                    <td>{{ $reservation->reservation_code }}</td>
                    <td>{{ $reservation->user->name }}</td>
                    <td>{{ $reservation->resource->name }}</td>
                    <td>{{ $reservation->reservation_date->format('d/m/Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($reservation->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($reservation->end_time)->format('H:i') }}</td>
                    <td>{{ ucfirst($reservation->status) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>