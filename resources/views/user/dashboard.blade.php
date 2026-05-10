@extends('layouts.user')

@section('title', 'Mi Panel | SportBooking')

@section('user-content')
<div class="space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black text-emerald-950">¡Hola, {{ explode(' ', auth()->user()->name)[0] }}!</h1>
            <p class="mt-2 text-sm text-emerald-700">Aquí tienes el resumen de tu actividad deportiva.</p>
        </div>
        <div>
            <a href="{{ route('user.reservations.create') }}" class="btn-primary inline-flex shadow-lg shadow-emerald-200 w-full sm:w-auto">
                <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Nueva Reserva
            </a>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid gap-5 sm:grid-cols-3">
        <div class="relative overflow-hidden rounded-2xl bg-white p-6 shadow-sm border border-emerald-100 group hover:shadow-md transition">
            <div class="absolute right-0 top-0 -mr-4 -mt-4 h-24 w-24 rounded-full bg-emerald-50 opacity-50 transition-transform group-hover:scale-150"></div>
            <div class="relative">
                <div class="flex items-center gap-4 mb-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <p class="text-sm font-semibold uppercase tracking-wider text-emerald-600">Reservas Activas</p>
                </div>
                <p class="text-4xl font-black text-emerald-950">{{ $activeReservationsCount }}</p>
            </div>
        </div>

        <div class="relative overflow-hidden rounded-2xl bg-white p-6 shadow-sm border border-emerald-100 group hover:shadow-md transition">
            <div class="absolute right-0 top-0 -mr-4 -mt-4 h-24 w-24 rounded-full bg-blue-50 opacity-50 transition-transform group-hover:scale-150"></div>
            <div class="relative">
                <div class="flex items-center gap-4 mb-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <p class="text-sm font-semibold uppercase tracking-wider text-emerald-600">Historial Pasado</p>
                </div>
                <p class="text-4xl font-black text-emerald-950">{{ $pastReservations }}</p>
            </div>
        </div>

        <div class="relative overflow-hidden rounded-2xl bg-white p-6 shadow-sm border border-emerald-100 group hover:shadow-md transition">
            <div class="absolute right-0 top-0 -mr-4 -mt-4 h-24 w-24 rounded-full bg-purple-50 opacity-50 transition-transform group-hover:scale-150"></div>
            <div class="relative">
                <div class="flex items-center gap-4 mb-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-purple-50 text-purple-600">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    </div>
                    <p class="text-sm font-semibold uppercase tracking-wider text-emerald-600">Pistas Disponibles</p>
                </div>
                <p class="text-4xl font-black text-emerald-950">{{ $resourcesCount }}</p>
            </div>
        </div>
    </div>

    <!-- Lists Grid -->
    <div class="grid gap-6 lg:grid-cols-2">
        <!-- Upcoming Reservations -->
        <div class="rounded-2xl bg-white border border-emerald-100 shadow-sm overflow-hidden flex flex-col">
            <div class="border-b border-emerald-50 px-6 py-5 bg-gradient-to-b from-white to-emerald-50/30 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold text-emerald-950 flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Próximas Reservas
                    </h2>
                    <p class="text-xs text-emerald-600 mt-1">Tus reservas activas más cercanas</p>
                </div>
                <a href="{{ route('user.reservations.index') }}" class="text-sm font-bold text-emerald-600 hover:text-emerald-800 transition">Ver todas</a>
            </div>
            <div class="p-6 flex-1 bg-white">
                <div class="space-y-4">
                    @forelse($activeReservations as $reservation)
                        <div class="group relative flex items-start sm:items-center justify-between flex-col sm:flex-row gap-4 rounded-xl bg-white p-4 border border-emerald-100 shadow-sm hover:shadow-md hover:border-emerald-300 transition">
                            <div class="absolute top-0 left-0 w-1.5 h-full bg-emerald-500 rounded-l-xl"></div>
                            <div class="pl-3">
                                <p class="font-bold text-emerald-900 text-lg">{{ $reservation->resource->name }}</p>
                                <div class="mt-1 flex flex-wrap items-center gap-3 text-sm text-emerald-700">
                                    <span class="flex items-center gap-1">
                                        <svg class="w-4 h-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        {{ $reservation->reservation_date->format('d/m/Y') }}
                                    </span>
                                    <span class="flex items-center gap-1">
                                        <svg class="w-4 h-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        {{ \Carbon\Carbon::parse($reservation->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($reservation->end_time)->format('H:i') }}
                                    </span>
                                </div>
                            </div>
                            <div class="pl-3 sm:pl-0">
                                <x-status-badge :status="$reservation->status" />
                            </div>
                        </div>
                    @empty
                        <div class="flex flex-col items-center justify-center py-10 text-center">
                            <div class="h-16 w-16 rounded-full bg-emerald-50 flex items-center justify-center mb-4">
                                <svg class="w-8 h-8 text-emerald-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                            </div>
                            <p class="text-emerald-800 font-medium text-lg">No tienes reservas activas</p>
                            <p class="text-emerald-500 text-sm mt-1 mb-4">¡Anímate a reservar una pista ahora!</p>
                            <a href="{{ route('user.reservations.create') }}" class="btn-primary text-sm py-2 px-4 shadow-sm">Crear reserva</a>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Past Reservations -->
        <div class="rounded-2xl bg-white border border-emerald-100 shadow-sm overflow-hidden flex flex-col">
            <div class="border-b border-emerald-50 px-6 py-5 bg-gradient-to-b from-white to-emerald-50/30 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold text-emerald-950 flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Historial Reciente
                    </h2>
                    <p class="text-xs text-emerald-600 mt-1">Reservas pasadas o cerradas</p>
                </div>
            </div>
            <div class="p-6 flex-1 bg-white">
                <div class="space-y-4">
                    @forelse($pastReservations as $reservation)
                        <div class="flex items-center justify-between rounded-xl bg-slate-50 border border-slate-100 px-4 py-3">
                            <div>
                                <p class="font-bold text-slate-700">{{ $reservation->resource->name }}</p>
                                <div class="mt-1 flex items-center gap-2 text-xs text-slate-500">
                                    <span>{{ $reservation->reservation_date->format('d/m/Y') }}</span>
                                    <span>&bull;</span>
                                    <span>{{ \Carbon\Carbon::parse($reservation->start_time)->format('H:i') }}</span>
                                </div>
                            </div>
                            <x-status-badge :status="$reservation->status" />
                        </div>
                    @empty
                        <div class="flex flex-col items-center justify-center py-10 text-center">
                            <div class="h-16 w-16 rounded-full bg-slate-50 flex items-center justify-center mb-4">
                                <svg class="w-8 h-8 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                            </div>
                            <p class="text-slate-600 font-medium">No hay historial disponible aún</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection