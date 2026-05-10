@extends('layouts.admin')

@section('title', 'Perfil de Usuario | Admin')

@section('admin-content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="h-16 w-16 rounded-2xl bg-gradient-to-br from-emerald-100 to-emerald-200 flex items-center justify-center shadow-inner border border-emerald-50">
                <span class="text-2xl font-black text-emerald-800">{{ substr($user->name, 0, 1) }}</span>
            </div>
            <div>
                <div class="flex items-center gap-3">
                    <h1 class="text-3xl font-black text-emerald-950">{{ $user->name }}</h1>
                    @if($user->is_active)
                        <span class="inline-flex items-center rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-800 border border-emerald-200">
                            <span class="mr-1.5 h-2 w-2 rounded-full bg-emerald-500"></span>
                            Activo
                        </span>
                    @else
                        <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-800 border border-slate-200">
                            <span class="mr-1.5 h-2 w-2 rounded-full bg-slate-500"></span>
                            Inactivo
                        </span>
                    @endif
                </div>
                <p class="mt-1 text-emerald-600 font-medium flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    {{ $user->email }}
                </p>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.users.edit', $user) }}" class="btn-primary flex-1 sm:flex-none justify-center shadow-lg shadow-emerald-200">
                <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                Editar Perfil
            </a>
            <a href="{{ route('admin.users.index') }}" class="btn-secondary flex-1 sm:flex-none justify-center">Volver</a>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <!-- Main Details -->
        <div class="lg:col-span-2 space-y-6">
            <div class="rounded-2xl bg-white border border-emerald-100 shadow-sm overflow-hidden">
                <div class="border-b border-emerald-50 px-6 py-4 bg-emerald-50/30">
                    <h2 class="text-lg font-bold text-emerald-950 flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/></svg>
                        Datos Personales
                    </h2>
                </div>
                <div class="p-6">
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-8">
                        <div>
                            <dt class="text-xs font-bold text-emerald-500 uppercase tracking-wider mb-1">DNI / NIE</dt>
                            <dd class="text-base font-semibold text-emerald-950 font-mono">{{ $user->dni ?: 'No definido' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-bold text-emerald-500 uppercase tracking-wider mb-1">Teléfono</dt>
                            <dd class="text-base font-semibold text-emerald-950">
                                @if($user->phone)
                                    <a href="tel:{{ $user->phone }}" class="hover:text-emerald-600 transition">{{ $user->phone }}</a>
                                @else
                                    <span class="text-slate-400">No definido</span>
                                @endif
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-bold text-emerald-500 uppercase tracking-wider mb-1">Fecha de Nacimiento</dt>
                            <dd class="text-base font-semibold text-emerald-950">
                                @if($user->birth_date)
                                    {{ $user->birth_date->format('d/m/Y') }}
                                    <span class="text-sm font-normal text-slate-500 ml-1">({{ $user->birth_date->age }} años)</span>
                                @else
                                    <span class="text-slate-400">No definida</span>
                                @endif
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-bold text-emerald-500 uppercase tracking-wider mb-1">Rol del Sistema</dt>
                            <dd class="mt-1">
                                @if($user->hasRole('admin'))
                                    <span class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-800 border border-amber-200">
                                        <svg class="w-3 h-3 mr-1 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                        Administrador
                                    </span>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-semibold text-blue-700 border border-blue-200">
                                        Usuario
                                    </span>
                                @endif
                            </dd>
                        </div>
                        <div class="sm:col-span-2 pt-4 border-t border-emerald-50">
                            <dt class="text-xs font-bold text-emerald-500 uppercase tracking-wider mb-1">Dirección Postal</dt>
                            <dd class="text-base font-medium text-emerald-900 mt-1 flex items-start gap-2">
                                <svg class="w-5 h-5 text-emerald-400 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span>{{ $user->address ?: 'Sin dirección registrada.' }}</span>
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>

        <!-- Sidebar Details -->
        <div class="space-y-6">
            <!-- Account Info -->
            <div class="rounded-2xl bg-white border border-emerald-100 shadow-sm overflow-hidden">
                <div class="border-b border-emerald-50 px-6 py-4 bg-emerald-50/30">
                    <h2 class="text-lg font-bold text-emerald-950 flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        Cuenta del Sistema
                    </h2>
                </div>
                <div class="p-6 space-y-4">
                    <div class="flex justify-between items-center pb-4 border-b border-slate-100">
                        <span class="text-sm font-medium text-slate-500">ID de Usuario</span>
                        <span class="text-sm font-mono bg-slate-100 px-2 py-1 rounded text-slate-700">#{{ $user->id }}</span>
                    </div>
                    <div class="flex justify-between items-center pb-4 border-b border-slate-100">
                        <span class="text-sm font-medium text-slate-500">Fecha de Registro</span>
                        <span class="text-sm font-semibold text-emerald-900">{{ $user->created_at->format('d M Y') }}</span>
                    </div>
                    <div class="flex justify-between items-center pb-4 border-b border-slate-100">
                        <span class="text-sm font-medium text-slate-500">Email verificado</span>
                        @if($user->email_verified_at)
                            <span class="inline-flex items-center text-sm font-semibold text-emerald-600">
                                <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Sí
                            </span>
                        @else
                            <span class="inline-flex items-center text-sm font-semibold text-amber-500">
                                <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Pendiente
                            </span>
                        @endif
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm font-medium text-slate-500">Última actualización</span>
                        <span class="text-sm font-semibold text-emerald-900">{{ $user->updated_at->diffForHumans() }}</span>
                    </div>
                </div>
            </div>

            <!-- Danger Zone -->
            @if(auth()->id() !== $user->id)
                <div class="rounded-2xl bg-white border border-red-100 shadow-sm overflow-hidden">
                    <div class="border-b border-red-50 px-6 py-4 bg-red-50/50">
                        <h2 class="text-lg font-bold text-red-800 flex items-center gap-2">
                            <svg class="w-5 h-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            Zona de Peligro
                        </h2>
                    </div>
                    <div class="p-6">
                        <p class="text-sm text-slate-600 mb-4">La eliminación de una cuenta de usuario es permanente. Todos los datos asociados y reservas podrían verse afectados.</p>
                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('¿Estás seguro de que deseas eliminar permanentemente este usuario? Esta acción no se puede deshacer.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full py-3 px-4 rounded-xl border border-red-200 text-red-600 font-bold bg-white hover:bg-red-50 hover:border-red-300 transition flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                Eliminar Usuario
                            </button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection