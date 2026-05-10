@extends('layouts.user')

@section('title', 'Editar Reserva | SportBooking')

@section('user-content')
<div class="mx-auto max-w-4xl">
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-black text-emerald-950">Editar Reserva</h1>
            <p class="mt-2 text-sm text-emerald-700">Actualiza la fecha, la instalación o la franja horaria de tu reserva pendiente.</p>
        </div>
        <a href="{{ route('user.reservations.index') }}" class="btn-secondary text-sm hidden sm:flex">
            <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Mis Reservas
        </a>
    </div>

    <div class="rounded-2xl bg-white border border-emerald-100 shadow-sm overflow-hidden">
        <div class="border-b border-emerald-50 px-6 py-5 bg-gradient-to-b from-white to-emerald-50/30 flex justify-between items-center">
            <h2 class="text-lg font-bold text-emerald-950 flex items-center gap-2">
                <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                Modificar Reserva
            </h2>
            <span class="text-sm font-mono text-emerald-600 bg-emerald-50 px-2 py-1 rounded border border-emerald-100">
                #{{ $reservation->reservation_code }}
            </span>
        </div>

        <form method="POST" action="{{ route('user.reservations.update', $reservation) }}" class="p-6">
            @csrf
            @method('PUT')

            <div class="grid gap-6 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-emerald-900 mb-2">Instalación / Pista</label>
                    <div class="relative">
                        <select name="resource_id" class="block w-full pl-4 pr-10 py-3 border border-emerald-100 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition appearance-none">
                            @foreach($resources as $resource)
                                <option value="{{ $resource->id }}" @selected(old('resource_id', $reservation->resource_id) == $resource->id)>
                                    {{ $resource->name }} - {{ $resource->location }} ({{ $resource->sport_type }})
                                </option>
                            @endforeach
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-emerald-500">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </div>
                    </div>
                    <x-input-error :messages="$errors->get('resource_id')" class="mt-2" />
                </div>

                <div>
                    <label class="block text-sm font-bold text-emerald-900 mb-2">Fecha de Reserva</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        <input type="date" name="reservation_date" value="{{ old('reservation_date', $reservation->reservation_date->format('Y-m-d')) }}" class="block w-full pl-10 pr-3 py-3 border border-emerald-100 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition" min="{{ date('Y-m-d') }}">
                    </div>
                    <x-input-error :messages="$errors->get('reservation_date')" class="mt-2" />
                </div>

                <div>
                    <label class="block text-sm font-bold text-emerald-900 mb-2">Número de Jugadores</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </div>
                        <input type="number" min="1" max="20" name="players_count" value="{{ old('players_count', $reservation->players_count) }}" class="block w-full pl-10 pr-3 py-3 border border-emerald-100 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition">
                    </div>
                    <x-input-error :messages="$errors->get('players_count')" class="mt-2" />
                </div>

                <div class="grid grid-cols-2 gap-4 md:col-span-2">
                    <div>
                        <label class="block text-sm font-bold text-emerald-900 mb-2">Hora de Inicio</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <input type="time" name="start_time" value="{{ old('start_time', \Carbon\Carbon::parse($reservation->start_time)->format('H:i')) }}" class="block w-full pl-10 pr-3 py-3 border border-emerald-100 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition">
                        </div>
                        <x-input-error :messages="$errors->get('start_time')" class="mt-2" />
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-emerald-900 mb-2">Hora de Fin</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <input type="time" name="end_time" value="{{ old('end_time', \Carbon\Carbon::parse($reservation->end_time)->format('H:i')) }}" class="block w-full pl-10 pr-3 py-3 border border-emerald-100 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition">
                        </div>
                        <x-input-error :messages="$errors->get('end_time')" class="mt-2" />
                    </div>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-emerald-900 mb-2">Observaciones / Notas Adicionales</label>
                    <textarea name="notes" rows="4" class="block w-full px-4 py-3 border border-emerald-100 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition" placeholder="Instrucciones adicionales para la recepción o requerimientos especiales (opcional)...">{{ old('notes', $reservation->notes) }}</textarea>
                    <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                </div>

                <div class="md:col-span-2 pt-4 border-t border-emerald-50 flex flex-col-reverse sm:flex-row gap-3 justify-end">
                    <a href="{{ route('user.reservations.index') }}" class="btn-secondary text-center w-full sm:w-auto px-6 py-3">Cancelar</a>
                    <button type="submit" class="btn-primary w-full sm:w-auto px-8 py-3 shadow-md shadow-emerald-200">
                        <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        Guardar Cambios
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection