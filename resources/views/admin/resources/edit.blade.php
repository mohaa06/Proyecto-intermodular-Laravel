@extends('layouts.admin')

@section('title', 'Editar pista | Admin')

@section('admin-content')
<div class="mx-auto max-w-4xl">
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-black text-emerald-950">Editar Pista</h1>
            <p class="mt-2 text-sm text-emerald-700">Actualiza la información de la instalación deportiva.</p>
        </div>
        <a href="{{ route('admin.resources.index') }}" class="btn-secondary text-sm hidden sm:flex">
            <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Volver
        </a>
    </div>

    <div class="rounded-2xl bg-white border border-emerald-100 shadow-sm overflow-hidden">
        <div class="border-b border-emerald-50 px-6 py-5 bg-gradient-to-b from-white to-emerald-50/30">
            <h2 class="text-lg font-bold text-emerald-950 flex items-center gap-2">
                <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                Detalles de la Instalación
            </h2>
        </div>

        <form method="POST" action="{{ route('admin.resources.update', $resource) }}" enctype="multipart/form-data" class="p-6">
            @csrf
            @method('PUT')

            <div class="grid gap-6 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-emerald-900 mb-2">Nombre de la pista</label>
                    <input type="text" name="name" value="{{ old('name', $resource->name) }}" class="block w-full px-4 py-3 border border-emerald-100 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition">
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-emerald-900 mb-2">Descripción</label>
                    <textarea name="description" rows="4" class="block w-full px-4 py-3 border border-emerald-100 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition">{{ old('description', $resource->description) }}</textarea>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>

                <div>
                    <label class="block text-sm font-bold text-emerald-900 mb-2">Ubicación</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <input type="text" name="location" value="{{ old('location', $resource->location) }}" class="block w-full pl-10 pr-3 py-3 border border-emerald-100 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition">
                    </div>
                    <x-input-error :messages="$errors->get('location')" class="mt-2" />
                </div>

                <div>
                    <label class="block text-sm font-bold text-emerald-900 mb-2">Capacidad (personas)</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </div>
                        <input type="number" min="1" name="capacity" value="{{ old('capacity', $resource->capacity) }}" class="block w-full pl-10 pr-3 py-3 border border-emerald-100 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition">
                    </div>
                    <x-input-error :messages="$errors->get('capacity')" class="mt-2" />
                </div>

                <div>
                    <label class="block text-sm font-bold text-emerald-900 mb-2">Deporte</label>
                    <input type="text" name="sport_type" value="{{ old('sport_type', $resource->sport_type) }}" class="block w-full px-4 py-3 border border-emerald-100 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition">
                    <x-input-error :messages="$errors->get('sport_type')" class="mt-2" />
                </div>

                <div>
                    <label class="block text-sm font-bold text-emerald-900 mb-2">Superficie</label>
                    <input type="text" name="surface_type" value="{{ old('surface_type', $resource->surface_type) }}" class="block w-full px-4 py-3 border border-emerald-100 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition">
                    <x-input-error :messages="$errors->get('surface_type')" class="mt-2" />
                </div>

                <div class="grid grid-cols-2 gap-4 md:col-span-2 lg:grid-cols-3">
                    <div>
                        <label class="block text-sm font-bold text-emerald-900 mb-2">Hora Apertura</label>
                        <input type="time" name="open_time" value="{{ old('open_time', \Carbon\Carbon::parse($resource->open_time)->format('H:i')) }}" class="block w-full px-4 py-3 border border-emerald-100 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition">
                        <x-input-error :messages="$errors->get('open_time')" class="mt-2" />
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-emerald-900 mb-2">Hora Cierre</label>
                        <input type="time" name="close_time" value="{{ old('close_time', \Carbon\Carbon::parse($resource->close_time)->format('H:i')) }}" class="block w-full px-4 py-3 border border-emerald-100 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition">
                        <x-input-error :messages="$errors->get('close_time')" class="mt-2" />
                    </div>
                    
                    <div class="col-span-2 lg:col-span-1">
                        <label class="block text-sm font-bold text-emerald-900 mb-2">Precio / hora (€)</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-emerald-500 font-bold">€</span>
                            </div>
                            <input type="number" step="0.01" min="0" name="price_per_hour" value="{{ old('price_per_hour', $resource->price_per_hour) }}" class="block w-full pl-8 pr-3 py-3 border border-emerald-100 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition">
                        </div>
                        <x-input-error :messages="$errors->get('price_per_hour')" class="mt-2" />
                    </div>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-emerald-900 mb-2">Imagen de portada</label>
                    <div class="mt-1 flex flex-col sm:flex-row items-center gap-6">
                        @if($resource->image)
                            <div class="relative h-32 w-48 rounded-xl overflow-hidden shadow-sm border border-emerald-100 flex-shrink-0">
                                <img src="{{ asset('storage/' . $resource->image) }}" alt="{{ $resource->name }}" class="h-full w-full object-cover">
                                <div class="absolute inset-0 bg-emerald-900/20"></div>
                            </div>
                        @endif
                        <div class="w-full flex justify-center px-6 pt-5 pb-6 border-2 border-emerald-100 border-dashed rounded-xl bg-slate-50 hover:bg-emerald-50/50 transition cursor-pointer">
                            <div class="space-y-1 text-center">
                                <svg class="mx-auto h-12 w-12 text-emerald-300" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <div class="flex text-sm text-emerald-600 justify-center">
                                    <label for="file-upload" class="relative cursor-pointer bg-white rounded-md font-medium text-emerald-600 hover:text-emerald-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-emerald-500">
                                        <span>Cambiar archivo</span>
                                        <input id="file-upload" name="image" type="file" class="sr-only" accept=".jpg,.jpeg,.png,.webp">
                                    </label>
                                </div>
                                <p class="text-xs text-emerald-500">PNG, JPG, WEBP hasta 2MB</p>
                            </div>
                        </div>
                    </div>
                    <x-input-error :messages="$errors->get('image')" class="mt-2" />
                </div>

                <div class="md:col-span-2 p-4 bg-emerald-50/50 rounded-xl border border-emerald-100">
                    <div class="flex items-start">
                        <div class="flex items-center h-5">
                            <input id="is_active" name="is_active" type="checkbox" value="1" class="focus:ring-emerald-500 h-5 w-5 text-emerald-600 border-emerald-300 rounded" @checked(old('is_active', $resource->is_active))>
                        </div>
                        <div class="ml-3 text-sm">
                            <label for="is_active" class="font-bold text-emerald-900">Pista activa</label>
                            <p class="text-emerald-600">Si está marcada, la pista estará visible para que los usuarios puedan reservarla.</p>
                        </div>
                    </div>
                </div>

                <div class="md:col-span-2 pt-4 border-t border-emerald-50 flex flex-col-reverse sm:flex-row gap-3 justify-end">
                    <a href="{{ route('admin.resources.index') }}" class="btn-secondary text-center w-full sm:w-auto px-6 py-3">Cancelar</a>
                    <button type="submit" class="btn-primary w-full sm:w-auto px-8 py-3 shadow-md shadow-emerald-200">
                        <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        Actualizar Pista
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection