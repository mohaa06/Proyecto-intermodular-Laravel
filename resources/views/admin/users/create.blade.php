@extends('layouts.admin')

@section('title', 'Nuevo Usuario | Admin')

@section('admin-content')
<div class="mx-auto max-w-4xl">
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-black text-emerald-950">Crear Nuevo Usuario</h1>
            <p class="mt-2 text-sm text-emerald-700">Añade un nuevo usuario o administrador al sistema.</p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="btn-secondary text-sm hidden sm:flex">
            <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Volver
        </a>
    </div>

    <div class="rounded-2xl bg-white border border-emerald-100 shadow-sm overflow-hidden">
        <div class="border-b border-emerald-50 px-6 py-5 bg-gradient-to-b from-white to-emerald-50/30">
            <h2 class="text-lg font-bold text-emerald-950 flex items-center gap-2">
                <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                Datos del Usuario
            </h2>
        </div>

        <form method="POST" action="{{ route('admin.users.store') }}" class="p-6">
            @csrf

            <div class="grid gap-6 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-emerald-900 mb-2">Nombre completo</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="block w-full px-4 py-3 border border-emerald-100 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition" placeholder="Ej: Juan Pérez">
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-emerald-900 mb-2">Correo electrónico</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/></svg>
                        </div>
                        <input type="email" name="email" value="{{ old('email') }}" class="block w-full pl-10 pr-3 py-3 border border-emerald-100 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition" placeholder="usuario@ejemplo.com">
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div>
                    <label class="block text-sm font-bold text-emerald-900 mb-2">Contraseña</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </div>
                        <input type="password" name="password" class="block w-full pl-10 pr-3 py-3 border border-emerald-100 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition" placeholder="••••••••">
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div>
                    <label class="block text-sm font-bold text-emerald-900 mb-2">Confirmar Contraseña</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <input type="password" name="password_confirmation" class="block w-full pl-10 pr-3 py-3 border border-emerald-100 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition" placeholder="••••••••">
                    </div>
                </div>

                <div class="md:col-span-2 pt-4 border-t border-emerald-50 flex flex-col-reverse sm:flex-row gap-3 justify-end">
                    <a href="{{ route('admin.users.index') }}" class="btn-secondary text-center w-full sm:w-auto px-6 py-3">Cancelar</a>
                    <button type="submit" class="btn-primary w-full sm:w-auto px-8 py-3 shadow-md shadow-emerald-200">
                        <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Crear Usuario
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
