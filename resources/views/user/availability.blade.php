@extends('layouts.user')

@section('title', 'Disponibilidad | SportBooking')

@section('user-content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black text-emerald-950">Disponibilidad de Instalaciones</h1>
            <p class="mt-2 text-sm text-emerald-700">Consulta los horarios ocupados y las próximas reservas registradas por instalación.</p>
        </div>
        <a href="{{ route('user.reservations.create') }}" class="btn-primary flex justify-center items-center gap-2 shadow-sm w-full sm:w-auto">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            Reservar Ahora
        </a>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        @foreach($resources as $resource)
            <div class="rounded-2xl bg-white border border-emerald-100 shadow-sm overflow-hidden flex flex-col h-full">
                <!-- Header -->
                <div class="p-6 border-b border-emerald-50 bg-gradient-to-br from-white to-emerald-50/50 flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-black text-emerald-950 flex items-center gap-2">
                            <svg class="w-5 h-5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            {{ $resource->name }}
                        </h2>
                        <div class="mt-2 space-y-1">
                            <p class="text-sm text-emerald-600 flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                {{ $resource->location }} ({{ $resource->sport_type }})
                            </p>
                            <p class="text-sm text-emerald-600 flex items-center gap-1.5 font-medium">
                                <svg class="w-4 h-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                {{ \Carbon\Carbon::parse($resource->open_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($resource->close_time)->format('H:i') }}
                            </p>
                        </div>
                    </div>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-green-100 text-green-800 border border-green-200 whitespace-nowrap">
                        <span class="w-1.5 h-1.5 rounded-full bg-green-500 mr-1.5"></span>
                        Operativa
                    </span>
                </div>

                <!-- Próximas Reservas -->
                <div class="p-6 flex-1 flex flex-col">
                    <h3 class="text-sm font-bold text-emerald-900 uppercase tracking-wider mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Próximas Ocupaciones
                    </h3>

                    <div class="space-y-3 flex-1">
                        @forelse($resource->reservations->take(5) as $reservation)
                            <div class="rounded-xl border border-emerald-100 p-4 bg-emerald-50/30 flex justify-between items-center hover:bg-emerald-50/60 transition group">
                                <div>
                                    <p class="font-bold text-emerald-950 flex items-center gap-2">
                                        {{ $reservation->reservation_date->format('d M, Y') }}
                                        <span class="text-xs font-normal text-emerald-600 px-2 py-0.5 bg-white rounded border border-emerald-100 shadow-sm">
                                            {{ \Carbon\Carbon::parse($reservation->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($reservation->end_time)->format('H:i') }}
                                        </span>
                                    </p>
                                    <p class="text-sm text-emerald-600 mt-1 flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                        {{ $reservation->user->name ?? 'Usuario Anónimo' }}
                                    </p>
                                </div>
                                @if($reservation->status === 'approved')
                                    <span class="text-emerald-500 bg-emerald-100 p-1.5 rounded-lg" title="Reserva Aprobada">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    </span>
                                @else
                                    <span class="text-amber-500 bg-amber-100 p-1.5 rounded-lg" title="Reserva Pendiente">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </span>
                                @endif
                            </div>
                        @empty
                            <div class="h-full flex flex-col items-center justify-center text-center p-6 border-2 border-dashed border-emerald-100 rounded-xl bg-slate-50/50">
                                <div class="w-12 h-12 bg-emerald-50 rounded-full flex items-center justify-center mb-3">
                                    <svg class="w-6 h-6 text-emerald-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <p class="text-emerald-800 font-medium text-sm">Disponibilidad Total</p>
                                <p class="text-emerald-500 text-xs mt-1">No hay reservas próximas registradas para esta instalación.</p>
                            </div>
                        @endforelse
                    </div>

                    <div class="mt-4 pt-4 border-t border-emerald-50">
                        <a href="{{ route('user.reservations.create', ['resource_id' => $resource->id]) }}" class="w-full btn-secondary flex justify-center items-center py-2 text-sm">
                            Reservar Esta Instalación
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection