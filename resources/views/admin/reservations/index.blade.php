@extends('layouts.admin')

@section('title', 'Reservas | Admin')

@section('admin-content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black text-emerald-950">Gestión de Reservas</h1>
            <p class="mt-2 text-sm text-emerald-700">Supervisa, filtra y valida las reservas del sistema.</p>
        </div>
        <div class="flex flex-col gap-3 sm:flex-row">
            <a href="{{ route('admin.exports.reservations.csv') }}" class="btn-secondary flex justify-center items-center gap-2">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Exportar CSV
            </a>
            <a href="{{ route('admin.exports.reservations.pdf') }}" class="btn-primary flex justify-center items-center gap-2 shadow-sm">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3M3 17V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"/></svg>
                Exportar PDF
            </a>
        </div>
    </div>

    <!-- Filtros -->
    <div class="rounded-2xl bg-white border border-emerald-100 shadow-sm p-4 sm:p-6">
        <form method="GET" class="grid gap-4 md:grid-cols-4">
            <div>
                <label class="block text-xs font-bold text-emerald-600 uppercase tracking-wider mb-2">Instalación</label>
                <div class="relative">
                    <select name="resource_id" class="block w-full pl-3 pr-10 py-2.5 border border-emerald-100 rounded-xl leading-5 bg-emerald-50/30 text-emerald-900 focus:outline-none focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm transition duration-150 ease-in-out appearance-none">
                        <option value="">Todas las pistas</option>
                        @foreach($resources as $resource)
                            <option value="{{ $resource->id }}" @selected(request('resource_id') == $resource->id)>
                                {{ $resource->name }}
                            </option>
                        @endforeach
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-emerald-500">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-emerald-600 uppercase tracking-wider mb-2">Usuario</label>
                <div class="relative">
                    <select name="user_id" class="block w-full pl-3 pr-10 py-2.5 border border-emerald-100 rounded-xl leading-5 bg-emerald-50/30 text-emerald-900 focus:outline-none focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm transition duration-150 ease-in-out appearance-none">
                        <option value="">Todos los usuarios</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" @selected(request('user_id') == $user->id)>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-emerald-500">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-emerald-600 uppercase tracking-wider mb-2">Fecha</label>
                <input type="date" name="date" value="{{ request('date') }}" class="block w-full px-3 py-2.5 border border-emerald-100 rounded-xl leading-5 bg-emerald-50/30 text-emerald-900 focus:outline-none focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm transition duration-150 ease-in-out">
            </div>

            <div>
                <label class="block text-xs font-bold text-emerald-600 uppercase tracking-wider mb-2">Estado</label>
                <div class="relative">
                    <select name="status" class="block w-full pl-3 pr-10 py-2.5 border border-emerald-100 rounded-xl leading-5 bg-emerald-50/30 text-emerald-900 focus:outline-none focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm transition duration-150 ease-in-out appearance-none">
                        <option value="">Todos los estados</option>
                        <option value="pending" @selected(request('status') === 'pending')>Pendiente</option>
                        <option value="approved" @selected(request('status') === 'approved')>Aprobada</option>
                        <option value="rejected" @selected(request('status') === 'rejected')>Rechazada</option>
                        <option value="cancelled" @selected(request('status') === 'cancelled')>Cancelada</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-emerald-500">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </div>
                </div>
            </div>

            <div class="md:col-span-4 flex flex-col sm:flex-row justify-end gap-3 pt-2 border-t border-emerald-50 mt-2">
                <a href="{{ route('admin.reservations.index') }}" class="btn-secondary py-2 px-6">Limpiar</a>
                <button type="submit" class="btn-primary py-2 px-6 shadow-sm">Aplicar Filtros</button>
            </div>
        </form>
    </div>

    <!-- Tabla -->
    <div class="rounded-2xl bg-white border border-emerald-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-emerald-800">
                <thead class="bg-emerald-50/50 text-xs uppercase text-emerald-600 border-b border-emerald-100">
                    <tr>
                        <th class="px-6 py-4 font-bold tracking-wider">Código</th>
                        <th class="px-6 py-4 font-bold tracking-wider">Detalles Reserva</th>
                        <th class="px-6 py-4 font-bold tracking-wider">Fecha / Horario</th>
                        <th class="px-6 py-4 font-bold tracking-wider">Estado</th>
                        <th class="px-6 py-4 font-bold tracking-wider text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-emerald-50">
                    @forelse($reservations as $reservation)
                        <tr class="hover:bg-emerald-50/30 transition group">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="font-mono text-emerald-700 bg-emerald-50 px-2 py-1 rounded font-semibold text-xs border border-emerald-100">
                                    {{ $reservation->reservation_code }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-bold text-emerald-950">{{ $reservation->resource->name }}</p>
                                <p class="text-xs text-emerald-600 flex items-center gap-1 mt-0.5">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    {{ $reservation->user->name }}
                                </p>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <p class="font-semibold text-emerald-900">{{ $reservation->reservation_date->format('d M Y') }}</p>
                                <p class="text-xs text-emerald-600 flex items-center gap-1 mt-0.5">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    {{ \Carbon\Carbon::parse($reservation->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($reservation->end_time)->format('H:i') }}
                                </p>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <x-status-badge :status="$reservation->status" />
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <a href="{{ route('admin.reservations.show', $reservation) }}" class="p-2 text-emerald-600 hover:text-emerald-900 hover:bg-emerald-50 rounded-lg transition" title="Ver detalle">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>
                                    <a href="{{ route('admin.reservations.edit', $reservation) }}" class="p-2 text-blue-600 hover:text-blue-900 hover:bg-blue-50 rounded-lg transition" title="Editar">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>

                                    @if($reservation->status === 'pending')
                                        <div class="flex items-center border-l border-emerald-100 pl-2 ml-1">
                                            <form method="POST" action="{{ route('admin.reservations.approve', $reservation) }}" class="inline-block">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="p-2 text-emerald-600 hover:text-emerald-900 hover:bg-emerald-50 rounded-lg transition" title="Aprobar">
                                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                                </button>
                                            </form>

                                            <form method="POST" action="{{ route('admin.reservations.reject', $reservation) }}" class="inline-block">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="p-2 text-red-500 hover:text-red-800 hover:bg-red-50 rounded-lg transition" title="Rechazar">
                                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                </button>
                                            </form>
                                        </div>
                                    @endif

                                    @if(in_array($reservation->status, ['pending', 'approved']))
                                        <form method="POST" action="{{ route('admin.reservations.cancel', $reservation) }}" class="inline-block">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="p-2 text-amber-600 hover:text-amber-900 hover:bg-amber-50 rounded-lg transition" title="Cancelar">
                                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            </button>
                                        </form>
                                    @endif

                                    <form method="POST" action="{{ route('admin.reservations.destroy', $reservation) }}" onsubmit="return confirm('¿Eliminar esta reserva?')" class="inline-block border-l border-emerald-100 pl-2 ml-1">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-red-600 hover:text-red-900 hover:bg-red-50 rounded-lg transition" title="Eliminar">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="h-16 w-16 rounded-full bg-emerald-50 flex items-center justify-center mb-4">
                                        <svg class="w-8 h-8 text-emerald-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    </div>
                                    <p class="text-emerald-800 font-medium text-lg">No se encontraron reservas</p>
                                    <p class="text-emerald-500 text-sm mt-1">Modifica los filtros o espera a que se realicen nuevas reservas.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($reservations->hasPages())
            <div class="border-t border-emerald-50 px-6 py-4 bg-emerald-50/10">
                {{ $reservations->links() }}
            </div>
        @endif
    </div>
</div>
@endsection