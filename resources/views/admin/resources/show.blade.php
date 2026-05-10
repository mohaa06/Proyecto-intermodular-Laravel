@extends('layouts.admin')

@section('title', 'Detalle de Pista | Admin')

@section('admin-content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-3">
                <h1 class="text-3xl font-black text-emerald-950">{{ $resource->name }}</h1>
                @if($resource->is_active)
                    <span class="inline-flex items-center rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-800 border border-emerald-200">
                        <span class="mr-1.5 h-2 w-2 rounded-full bg-emerald-500"></span>
                        Activa
                    </span>
                @else
                    <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-800 border border-slate-200">
                        <span class="mr-1.5 h-2 w-2 rounded-full bg-slate-500"></span>
                        Inactiva
                    </span>
                @endif
            </div>
            <p class="mt-2 text-sm text-emerald-700 flex items-center gap-1.5">
                <svg class="w-4 h-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                {{ $resource->location }}
            </p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.resources.edit', $resource) }}" class="btn-primary flex-1 sm:flex-none justify-center shadow-lg shadow-emerald-200">
                <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                Editar
            </a>
            <a href="{{ route('admin.resources.index') }}" class="btn-secondary flex-1 sm:flex-none justify-center">Volver</a>
        </div>
    </div>

    <!-- Main Content Layout -->
    <div class="grid gap-6 lg:grid-cols-3">
        <!-- Details Column -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Stats Grid -->
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl bg-white border border-emerald-100 shadow-sm p-6 flex items-start gap-4">
                    <div class="h-12 w-12 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600 flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-emerald-500 uppercase tracking-wider mb-1">Deporte</p>
                        <p class="text-lg font-black text-emerald-950">{{ $resource->sport_type }}</p>
                    </div>
                </div>

                <div class="rounded-2xl bg-white border border-emerald-100 shadow-sm p-6 flex items-start gap-4">
                    <div class="h-12 w-12 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600 flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-emerald-500 uppercase tracking-wider mb-1">Aforo Max.</p>
                        <p class="text-lg font-black text-emerald-950">{{ $resource->capacity }} personas</p>
                    </div>
                </div>

                <div class="rounded-2xl bg-white border border-emerald-100 shadow-sm p-6 flex items-start gap-4">
                    <div class="h-12 w-12 rounded-xl bg-purple-50 flex items-center justify-center text-purple-600 flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-emerald-500 uppercase tracking-wider mb-1">Horario</p>
                        <p class="text-lg font-black text-emerald-950">
                            {{ \Carbon\Carbon::parse($resource->open_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($resource->close_time)->format('H:i') }}
                        </p>
                    </div>
                </div>

                <div class="rounded-2xl bg-white border border-emerald-100 shadow-sm p-6 flex items-start gap-4">
                    <div class="h-12 w-12 rounded-xl bg-orange-50 flex items-center justify-center text-orange-600 flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-emerald-500 uppercase tracking-wider mb-1">Precio / hora</p>
                        <p class="text-lg font-black text-emerald-950">
                            {{ $resource->price_per_hour ? number_format($resource->price_per_hour, 2) . ' €' : 'Gratis' }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div class="rounded-2xl bg-white border border-emerald-100 shadow-sm overflow-hidden">
                <div class="border-b border-emerald-50 px-6 py-4 bg-emerald-50/30">
                    <h2 class="text-lg font-bold text-emerald-950 flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/></svg>
                        Descripción y Detalles
                    </h2>
                </div>
                <div class="p-6">
                    @if($resource->description)
                        <div class="prose prose-emerald max-w-none text-slate-600">
                            {{ nl2br(e($resource->description)) }}
                        </div>
                    @else
                        <div class="flex flex-col items-center justify-center py-8 text-center bg-slate-50 rounded-xl border border-slate-100 border-dashed">
                            <svg class="w-10 h-10 text-slate-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <p class="text-slate-500">Esta instalación no tiene descripción detallada.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar / Media Column -->
        <div class="space-y-6">
            <!-- Image -->
            <div class="rounded-2xl bg-white border border-emerald-100 shadow-sm overflow-hidden relative group">
                @if($resource->image)
                    <div class="aspect-w-4 aspect-h-3 w-full">
                        <img src="{{ asset('storage/' . $resource->image) }}" alt="{{ $resource->name }}" class="w-full h-full object-cover">
                    </div>
                @else
                    <div class="aspect-w-4 aspect-h-3 w-full bg-emerald-50 flex flex-col items-center justify-center p-6 text-center">
                        <svg class="w-16 h-16 text-emerald-200 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <p class="text-sm font-medium text-emerald-600">Sin imagen de portada</p>
                    </div>
                @endif
                <div class="absolute top-4 right-4 opacity-0 group-hover:opacity-100 transition-opacity">
                    <a href="{{ route('admin.resources.edit', $resource) }}" class="inline-flex items-center justify-center h-10 w-10 rounded-xl bg-white shadow-lg text-emerald-600 hover:text-emerald-900 transition">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </a>
                </div>
            </div>

            <!-- Meta Info -->
            <div class="rounded-2xl bg-white border border-emerald-100 shadow-sm overflow-hidden">
                <div class="border-b border-emerald-50 px-6 py-4 bg-emerald-50/30">
                    <h2 class="text-lg font-bold text-emerald-950 flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Información Técnica
                    </h2>
                </div>
                <div class="p-6 space-y-4">
                    <div class="flex justify-between items-center pb-4 border-b border-slate-100">
                        <span class="text-sm font-medium text-slate-500">Identificador</span>
                        <span class="text-sm font-mono bg-slate-100 px-2 py-1 rounded text-slate-700">{{ $resource->slug }}</span>
                    </div>
                    <div class="flex justify-between items-center pb-4 border-b border-slate-100">
                        <span class="text-sm font-medium text-slate-500">Superficie</span>
                        <span class="text-sm font-semibold text-emerald-900">{{ $resource->surface_type ?: 'No especificada' }}</span>
                    </div>
                    <div class="flex justify-between items-center pb-4 border-b border-slate-100">
                        <span class="text-sm font-medium text-slate-500">Fecha de creación</span>
                        <span class="text-sm font-semibold text-emerald-900">{{ $resource->created_at->format('d M Y') }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm font-medium text-slate-500">Última actualización</span>
                        <span class="text-sm font-semibold text-emerald-900">{{ $resource->updated_at->format('d M Y') }}</span>
                    </div>
                </div>
            </div>
            
            <form method="POST" action="{{ route('admin.resources.destroy', $resource) }}" onsubmit="return confirm('¿Estás seguro de que deseas eliminar permanentemente esta instalación? Esta acción no se puede deshacer.')" class="mt-6">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full py-3 px-4 rounded-xl border border-red-200 text-red-600 font-bold bg-red-50 hover:bg-red-100 hover:border-red-300 transition flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    Eliminar Instalación
                </button>
            </form>
        </div>
    </div>
</div>
@endsection 