@extends('layouts.admin')

@section('title', 'Dashboard | Admin')

@section('admin-content')
<div class="space-y-8">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-black text-emerald-950">Dashboard de Administración</h1>
            <p class="mt-2 text-sm text-emerald-700">Vista general del sistema de reservas deportivas.</p>
        </div>
        <div class="hidden sm:block">
            <span class="inline-flex items-center rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-800">
                <span class="mr-1.5 h-2 w-2 rounded-full bg-emerald-500"></span>
                Sistema Activo
            </span>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
        <div class="relative overflow-hidden rounded-2xl bg-white p-6 shadow-sm border border-emerald-100 group hover:shadow-md transition">
            <div class="absolute right-0 top-0 -mr-4 -mt-4 h-24 w-24 rounded-full bg-emerald-50 opacity-50 transition-transform group-hover:scale-150"></div>
            <div class="relative">
                <div class="flex items-center gap-4 mb-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                    <p class="text-sm font-semibold uppercase tracking-wider text-emerald-600">Usuarios</p>
                </div>
                <p class="text-4xl font-black text-emerald-950">{{ $stats['users'] }}</p>
            </div>
        </div>

        <div class="relative overflow-hidden rounded-2xl bg-white p-6 shadow-sm border border-emerald-100 group hover:shadow-md transition">
            <div class="absolute right-0 top-0 -mr-4 -mt-4 h-24 w-24 rounded-full bg-emerald-50 opacity-50 transition-transform group-hover:scale-150"></div>
            <div class="relative">
                <div class="flex items-center gap-4 mb-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    </div>
                    <p class="text-sm font-semibold uppercase tracking-wider text-emerald-600">Pistas</p>
                </div>
                <p class="text-4xl font-black text-emerald-950">{{ $stats['resources'] }}</p>
            </div>
        </div>

        <div class="relative overflow-hidden rounded-2xl bg-white p-6 shadow-sm border border-emerald-100 group hover:shadow-md transition">
            <div class="absolute right-0 top-0 -mr-4 -mt-4 h-24 w-24 rounded-full bg-emerald-50 opacity-50 transition-transform group-hover:scale-150"></div>
            <div class="relative">
                <div class="flex items-center gap-4 mb-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-purple-50 text-purple-600">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <p class="text-sm font-semibold uppercase tracking-wider text-emerald-600">Reservas</p>
                </div>
                <p class="text-4xl font-black text-emerald-950">{{ $stats['reservations'] }}</p>
            </div>
        </div>

        <div class="relative overflow-hidden rounded-2xl bg-white p-6 shadow-sm border border-emerald-100 group hover:shadow-md transition">
            <div class="absolute right-0 top-0 -mr-4 -mt-4 h-24 w-24 rounded-full bg-orange-50 opacity-50 transition-transform group-hover:scale-150"></div>
            <div class="relative">
                <div class="flex items-center gap-4 mb-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-orange-50 text-orange-600">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <p class="text-sm font-semibold uppercase tracking-wider text-emerald-600">Pendientes</p>
                </div>
                <p class="text-4xl font-black text-orange-600">{{ $stats['pending_reservations'] }}</p>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid gap-6 lg:grid-cols-3">
        <!-- Top Resources -->
        <div class="rounded-2xl bg-white border border-emerald-100 shadow-sm overflow-hidden flex flex-col">
            <div class="border-b border-emerald-50 px-6 py-5 bg-gradient-to-b from-white to-emerald-50/30">
                <h2 class="text-lg font-bold text-emerald-950 flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                    Pistas más reservadas
                </h2>
            </div>
            <div class="p-6 flex-1 bg-white">
                <div class="space-y-4">
                    @forelse($topResources as $resource)
                        <div class="group flex items-center justify-between rounded-xl bg-emerald-50/50 hover:bg-emerald-100/50 transition px-4 py-3 border border-emerald-100/50">
                            <div>
                                <p class="font-bold text-emerald-900">{{ $resource->name }}</p>
                                <p class="text-xs text-emerald-600">{{ $resource->location }}</p>
                            </div>
                            <span class="inline-flex items-center justify-center rounded-full bg-white px-3 py-1 text-xs font-bold text-emerald-700 shadow-sm border border-emerald-100">
                                {{ $resource->reservations_count }} res.
                            </span>
                        </div>
                    @empty
                        <div class="flex flex-col items-center justify-center py-8 text-center">
                            <div class="h-12 w-12 rounded-full bg-emerald-50 flex items-center justify-center mb-3">
                                <svg class="w-6 h-6 text-emerald-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                            </div>
                            <p class="text-sm font-medium text-emerald-600">No hay datos todavía</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Top Users -->
        <div class="rounded-2xl bg-white border border-emerald-100 shadow-sm overflow-hidden flex flex-col">
            <div class="border-b border-emerald-50 px-6 py-5 bg-gradient-to-b from-white to-emerald-50/30">
                <h2 class="text-lg font-bold text-emerald-950 flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    Usuarios más activos
                </h2>
            </div>
            <div class="p-6 flex-1 bg-white">
                <div class="space-y-4">
                    @forelse($topUsers as $user)
                        <div class="group flex items-center justify-between rounded-xl bg-blue-50/50 hover:bg-blue-100/50 transition px-4 py-3 border border-blue-100/50">
                            <div class="flex items-center gap-3">
                                <div class="h-8 w-8 rounded-full bg-blue-200 text-blue-800 flex items-center justify-center text-xs font-bold">
                                    {{ substr($user->name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="font-bold text-emerald-900 text-sm">{{ $user->name }}</p>
                                    <p class="text-xs text-emerald-600 truncate max-w-[120px]">{{ $user->email }}</p>
                                </div>
                            </div>
                            <span class="inline-flex items-center justify-center rounded-full bg-white px-3 py-1 text-xs font-bold text-blue-700 shadow-sm border border-blue-100">
                                {{ $user->reservations_count }}
                            </span>
                        </div>
                    @empty
                        <div class="flex flex-col items-center justify-center py-8 text-center">
                            <div class="h-12 w-12 rounded-full bg-emerald-50 flex items-center justify-center mb-3">
                                <svg class="w-6 h-6 text-emerald-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                            </div>
                            <p class="text-sm font-medium text-emerald-600">No hay datos todavía</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Popular Hours -->
        <div class="rounded-2xl bg-white border border-emerald-100 shadow-sm overflow-hidden flex flex-col">
            <div class="border-b border-emerald-50 px-6 py-5 bg-gradient-to-b from-white to-emerald-50/30">
                <h2 class="text-lg font-bold text-emerald-950 flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Horas con más demanda
                </h2>
            </div>
            <div class="p-6 flex-1 bg-white">
                <div class="space-y-4">
                    @forelse($popularHours as $hour)
                        <div class="group flex items-center justify-between rounded-xl bg-purple-50/50 hover:bg-purple-100/50 transition px-4 py-3 border border-purple-100/50">
                            <div class="flex items-center gap-3">
                                <div class="h-8 w-8 rounded-lg bg-white border border-purple-100 flex items-center justify-center text-purple-600 font-black shadow-sm">
                                    {{ \Carbon\Carbon::parse($hour->start_time)->format('H') }}
                                </div>
                                <p class="font-bold text-emerald-900 text-sm">{{ \Carbon\Carbon::parse($hour->start_time)->format('H:i') }}</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="h-2 w-16 bg-purple-100 rounded-full overflow-hidden hidden sm:block">
                                    <div class="h-full bg-purple-500 rounded-full" style="width: {{ min(100, $hour->total * 10) }}%"></div>
                                </div>
                                <span class="text-xs font-bold text-purple-700">{{ $hour->total }} res.</span>
                            </div>
                        </div>
                    @empty
                        <div class="flex flex-col items-center justify-center py-8 text-center">
                            <div class="h-12 w-12 rounded-full bg-emerald-50 flex items-center justify-center mb-3">
                                <svg class="w-6 h-6 text-emerald-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <p class="text-sm font-medium text-emerald-600">No hay datos todavía</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Latest Reservations -->
    <div class="rounded-2xl bg-white border border-emerald-100 shadow-sm overflow-hidden">
        <div class="border-b border-emerald-50 px-6 py-5 flex items-center justify-between bg-gradient-to-b from-white to-emerald-50/30">
            <h2 class="text-lg font-bold text-emerald-950 flex items-center gap-2">
                <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                Últimas reservas
            </h2>
            <a href="{{ route('admin.reservations.index') }}" class="text-sm font-bold text-emerald-600 hover:text-emerald-800 transition">Ver todas &rarr;</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-emerald-800">
                <thead class="bg-emerald-50/50 text-xs uppercase text-emerald-600">
                    <tr>
                        <th class="px-6 py-4 font-bold tracking-wider">Código</th>
                        <th class="px-6 py-4 font-bold tracking-wider">Usuario</th>
                        <th class="px-6 py-4 font-bold tracking-wider">Pista</th>
                        <th class="px-6 py-4 font-bold tracking-wider">Fecha / Hora</th>
                        <th class="px-6 py-4 font-bold tracking-wider text-right">Estado</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-emerald-50">
                    @forelse($latestReservations as $reservation)
                        <tr class="hover:bg-emerald-50/30 transition">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="font-mono text-xs font-semibold px-2 py-1 bg-emerald-100/50 text-emerald-800 rounded">{{ $reservation->reservation_code }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap font-medium text-emerald-950">
                                {{ $reservation->user->name }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                {{ $reservation->resource->name }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex flex-col">
                                    <span class="font-medium text-emerald-900">{{ $reservation->reservation_date->format('d/m/Y') }}</span>
                                    <span class="text-xs text-emerald-500">{{ \Carbon\Carbon::parse($reservation->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($reservation->end_time)->format('H:i') }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <x-status-badge :status="$reservation->status" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="h-16 w-16 rounded-full bg-emerald-50 flex items-center justify-center mb-4">
                                        <svg class="w-8 h-8 text-emerald-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                                    </div>
                                    <p class="text-emerald-800 font-medium text-lg">No hay reservas recientes</p>
                                    <p class="text-emerald-500 text-sm mt-1">Las nuevas reservas aparecerán aquí.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection