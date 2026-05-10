@props(['status'])

@php
    $class = match($status) {
        'approved' => 'badge badge-success',
        'pending' => 'badge badge-warning',
        'rejected' => 'badge badge-danger',
        'cancelled' => 'badge badge-secondary',
        default => 'badge badge-secondary',
    };

    $label = match($status) {
        'approved' => 'Aprobada',
        'pending' => 'Pendiente',
        'rejected' => 'Rechazada',
        'cancelled' => 'Cancelada',
        default => 'Desconocido',
    };
@endphp

<span class="{{ $class }}">{{ $label }}</span>