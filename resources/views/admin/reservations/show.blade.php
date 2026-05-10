@php
    use SimpleSoftwareIO\QrCode\Facades\QrCode;
@endphp

@extends('layouts.admin')

@section('title', 'Detalle de Reserva | Admin')

@section('admin-content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-3">
                <h1 class="text-3xl font-black text-emerald-950">Reserva <span class="text-emerald-700 font-mono">#{{ $reservation->reservation_code }}</span></h1>
                <x-status-badge :status="$reservation->status" />
            </div>
            <p class="mt-2 text-sm text-emerald-700">Detalles completos y opciones de gestión para esta reserva.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.reservations.edit', $reservation) }}" class="btn-primary flex-1 sm:flex-none justify-center shadow-lg shadow-emerald-200">
                <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                Editar
            </a>
            <a href="{{ route('admin.reservations.index') }}" class="btn-secondary flex-1 sm:flex-none justify-center">Volver al listado</a>
        </div>
    </div>

    <div class="grid gap-6 xl:grid-cols-3">
        <!-- Main Info -->
        <div class="xl:col-span-2 space-y-6">
            <!-- Info Cards Grid -->
            <div class="grid gap-4 sm:grid-cols-2">
                <!-- User Card -->
                <div class="rounded-2xl bg-white border border-emerald-100 shadow-sm p-6 flex items-start gap-4">
                    <div class="h-12 w-12 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600 flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-emerald-500 uppercase tracking-wider mb-1">Cliente</p>
                        <p class="text-lg font-black text-emerald-950">{{ $reservation->user->name }}</p>
                        <p class="text-sm text-emerald-600 flex items-center gap-1 mt-1">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            {{ $reservation->user->email }}
                        </p>
                    </div>
                </div>

                <!-- Resource Card -->
                <div class="rounded-2xl bg-white border border-emerald-100 shadow-sm p-6 flex items-start gap-4">
                    <div class="h-12 w-12 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600 flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-emerald-500 uppercase tracking-wider mb-1">Instalación</p>
                        <p class="text-lg font-black text-emerald-950">{{ $reservation->resource->name }}</p>
                        <p class="text-sm text-emerald-600 flex items-center gap-1 mt-1">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            {{ $reservation->resource->location }}
                        </p>
                    </div>
                </div>

                <!-- Time Card -->
                <div class="rounded-2xl bg-white border border-emerald-100 shadow-sm p-6 flex items-start gap-4">
                    <div class="h-12 w-12 rounded-xl bg-purple-50 flex items-center justify-center text-purple-600 flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-emerald-500 uppercase tracking-wider mb-1">Horario Reservado</p>
                        <p class="text-lg font-black text-emerald-950">{{ $reservation->reservation_date->format('d M Y') }}</p>
                        <p class="text-sm text-emerald-600 flex items-center gap-1 mt-1 font-semibold">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            {{ \Carbon\Carbon::parse($reservation->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($reservation->end_time)->format('H:i') }}
                        </p>
                    </div>
                </div>

                <!-- Details Card -->
                <div class="rounded-2xl bg-white border border-emerald-100 shadow-sm p-6 flex items-start gap-4">
                    <div class="h-12 w-12 rounded-xl bg-orange-50 flex items-center justify-center text-orange-600 flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-emerald-500 uppercase tracking-wider mb-1">Jugadores Esperados</p>
                        <p class="text-lg font-black text-emerald-950">{{ $reservation->players_count }} asistentes</p>
                        <p class="text-sm text-emerald-600 flex items-center gap-1 mt-1">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                            Registrada {{ $reservation->created_at->format('d/m H:i') }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Notes Section -->
            <div class="rounded-2xl bg-white border border-emerald-100 shadow-sm overflow-hidden">
                <div class="border-b border-emerald-50 px-6 py-4 bg-emerald-50/30">
                    <h2 class="text-lg font-bold text-emerald-950 flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Observaciones del Usuario
                    </h2>
                </div>
                <div class="p-6">
                    @if($reservation->notes)
                        <div class="bg-amber-50/50 rounded-xl p-4 border border-amber-100 text-slate-700 italic">
                            "{{ nl2br(e($reservation->notes)) }}"
                        </div>
                    @else
                        <div class="flex flex-col items-center justify-center py-6 text-center bg-slate-50 rounded-xl border border-slate-100 border-dashed">
                            <p class="text-slate-500">El usuario no incluyó notas u observaciones para esta reserva.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar Actions -->
        <div class="space-y-6">
            <!-- QR Code Card -->
            <div class="rounded-2xl bg-white border border-emerald-100 shadow-sm overflow-hidden text-center">
                <div class="border-b border-emerald-50 px-6 py-4 bg-emerald-50/30">
                    <h2 class="text-lg font-bold text-emerald-950 flex items-center justify-center gap-2">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                        Código QR de Acceso
                    </h2>
                </div>
                <div class="p-6 flex flex-col items-center justify-center">
                    <div class="p-3 bg-white rounded-xl border border-emerald-100 shadow-sm inline-block">
                        {!! QrCode::size(160)->color(24, 77, 57)->generate($reservation->qr_payload) !!}
                    </div>
                    <p class="mt-4 text-xs text-slate-500">Escanea para verificar la validez de la reserva en las instalaciones.</p>
                </div>
            </div>

            <!-- Management Actions -->
            <div class="rounded-2xl bg-white border border-emerald-100 shadow-sm overflow-hidden">
                <div class="border-b border-emerald-50 px-6 py-4 bg-emerald-50/30">
                    <h2 class="text-lg font-bold text-emerald-950 flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                        Acciones de Gestión
                    </h2>
                </div>
                <div class="p-6 space-y-3">
                    @if($reservation->status === 'pending')
                        <form method="POST" action="{{ route('admin.reservations.approve', $reservation) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="w-full btn-primary py-3 flex justify-center items-center gap-2">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Aprobar Reserva
                            </button>
                        </form>

                        <form method="POST" action="{{ route('admin.reservations.reject', $reservation) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="w-full btn-danger py-3 flex justify-center items-center gap-2">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                Rechazar Reserva
                            </button>
                        </form>
                    @endif

                    @if(in_array($reservation->status, ['pending', 'approved']))
                        <form method="POST" action="{{ route('admin.reservations.cancel', $reservation) }}" onsubmit="return confirm('¿Seguro que deseas cancelar esta reserva?')">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="w-full btn-secondary py-3 text-amber-600 hover:text-amber-700 hover:border-amber-300 hover:bg-amber-50 flex justify-center items-center gap-2">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Cancelar Reserva
                            </button>
                        </form>
                    @endif

                    <div class="pt-4 mt-2 border-t border-slate-100 space-y-3">
                        <form method="POST" action="{{ route('admin.reservations.destroy', $reservation) }}" onsubmit="return confirm('Esta acción eliminará la reserva permanentemente. ¿Continuar?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full py-2.5 px-4 rounded-xl border border-red-200 text-red-600 font-bold bg-white hover:bg-red-50 transition flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                Eliminar Registro
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection