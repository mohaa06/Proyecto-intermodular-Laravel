<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Justificante de reserva</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #16382b; padding: 24px; }
        .card { border: 1px solid #dcebe4; border-radius: 16px; padding: 24px; }
        h1 { color: #184D39; margin-bottom: 6px; }
        .small { color: #287C5C; font-size: 12px; }
        .row { margin-bottom: 12px; }
        .label { font-weight: bold; color: #184D39; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Justificante de reserva</h1>
        <p class="small">SportBooking - Sistema de reservas de pistas deportivas</p>

        <div class="row"><span class="label">Código:</span> {{ $reservation->reservation_code }}</div>
        <div class="row"><span class="label">Usuario:</span> {{ $reservation->user->name }}</div>
        <div class="row"><span class="label">Email:</span> {{ $reservation->user->email }}</div>
        <div class="row"><span class="label">Pista:</span> {{ $reservation->resource->name }}</div>
        <div class="row"><span class="label">Ubicación:</span> {{ $reservation->resource->location }}</div>
        <div class="row"><span class="label">Fecha:</span> {{ $reservation->reservation_date->format('d/m/Y') }}</div>
        <div class="row"><span class="label">Horario:</span> {{ \Carbon\Carbon::parse($reservation->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($reservation->end_time)->format('H:i') }}</div>
        <div class="row"><span class="label">Jugadores:</span> {{ $reservation->players_count }}</div>
        <div class="row"><span class="label">Estado:</span> {{ ucfirst($reservation->status) }}</div>
        <div class="row"><span class="label">Observaciones:</span> {{ $reservation->notes ?: 'Sin observaciones' }}</div>
        <div class="row"><span class="label">Generado:</span> {{ now()->format('d/m/Y H:i') }}</div>
    </div>
</body>
</html>