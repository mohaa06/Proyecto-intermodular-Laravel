@extends('layouts.user')

@section('title', 'Mis reservas | SportBooking')

@section('user-content')
<div class="app-card mb-6">
    <div class="mb-6">
        <h1 class="text-3xl font-black" style="color: #184D39;">Mis reservas</h1>
        <p class="mt-2 text-sm" style="color: #5c7c70;">Filtra, revisa y gestiona tus reservas activas y pasadas.</p>
    </div>

    <form method="GET" class="grid gap-4 md:grid-cols-4">
        <input type="text" name="resource" value="{{ request('resource') }}" class="input-control mt-0" placeholder="Buscar pista">
        <input type="date" name="date_from" value="{{ request('date_from') }}" class="input-control mt-0">
        <input type="date" name="date_to" value="{{ request('date_to') }}" class="input-control mt-0">
        <select name="status" class="input-control mt-0">
            <option value="">Todos los estados</option>
            <option value="pending" @selected(request('status') === 'pending')>Pendiente</option>
            <option value="approved" @selected(request('status') === 'approved')>Aprobada</option>
            <option value="rejected" @selected(request('status') === 'rejected')>Rechazada</option>
            <option value="cancelled" @selected(request('status') === 'cancelled')>Cancelada</option>
        </select>

        <div class="md:col-span-4 flex flex-col gap-3 md:flex-row">
            <button class="btn-primary md:w-auto">Filtrar</button>
            <a href="{{ route('user.reservations.index') }}" class="btn-secondary md:w-auto">Limpiar</a>
            <a href="{{ route('user.reservations.create') }}" class="btn-secondary md:ml-auto md:w-auto">Nueva reserva</a>
        </div>
    </form>
</div>

<div class="app-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="table-clean">
            <thead>
                <tr>
                    <th>Pista</th>
                    <th>Fecha</th>
                    <th>Horario</th>
                    <th>Jugadores</th>
                    <th>Estado</th>
                    <th class="text-right">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reservations as $reservation)
                    <tr>
                        <td>{{ $reservation->resource->name }}</td>
                        <td>{{ $reservation->reservation_date->format('d/m/Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($reservation->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($reservation->end_time)->format('H:i') }}</td>
                        <td>{{ $reservation->players_count }}</td>
                        <td><x-status-badge :status="$reservation->status" /></td>
                        <td class="text-right">
                            <div class="flex justify-end gap-2">
                                @if($reservation->canBeEdited())
                                    <a href="{{ route('user.reservations.edit', $reservation) }}" class="btn-secondary px-3 py-2">Editar</a>

                                    <form method="POST" action="{{ route('user.reservations.destroy', $reservation) }}" onsubmit="return confirm('¿Cancelar esta reserva?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger">Cancelar</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                        <td><a href="{{ route('user.reservations.pdf', $reservation) }}" class="btn-secondary px-3 py-2">PDF</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-10 text-center" style="color: #5c7c70;">No hay reservas registradas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $reservations->links() }}
    </div>
</div>
@endsection