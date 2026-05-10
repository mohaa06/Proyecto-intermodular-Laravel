@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#f5fbf8] flex flex-col">
    <!-- Navbar -->
    <header class="sticky top-0 z-40 w-full backdrop-blur-xl bg-white/80 border-b border-emerald-100 shadow-sm">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-8">
                <x-app-logo />
                
                <nav class="hidden md:flex items-center gap-2">
                    <a href="{{ route('user.dashboard') }}" class="px-4 py-2 rounded-xl text-sm font-semibold transition {{ request()->routeIs('user.dashboard') ? 'bg-emerald-50 text-emerald-900' : 'text-emerald-700 hover:bg-emerald-50' }}">
                        Panel Principal
                    </a>
                    <a href="{{ route('user.reservations.index') }}" class="px-4 py-2 rounded-xl text-sm font-semibold transition {{ request()->routeIs('user.reservations.*') ? 'bg-emerald-50 text-emerald-900' : 'text-emerald-700 hover:bg-emerald-50' }}">
                        Mis Reservas
                    </a>
                    <a href="{{ route('user.availability') }}" class="px-4 py-2 rounded-xl text-sm font-semibold transition {{ request()->routeIs('user.availability') ? 'bg-emerald-50 text-emerald-900' : 'text-emerald-700 hover:bg-emerald-50' }}">
                        Disponibilidad
                    </a>
                </nav>
            </div>

            <div class="flex items-center gap-4">
                <a href="{{ route('user.reservations.create') }}" class="btn-primary hidden md:inline-flex shadow-lg shadow-emerald-200">
                    <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Nueva Reserva
                </a>

                <div class="relative group">
                    <button class="flex items-center gap-3 p-1 pr-3 rounded-full bg-white border border-emerald-100 shadow-sm hover:shadow-md transition">
                        <div class="h-8 w-8 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-sm">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <span class="text-sm font-bold text-emerald-900 hidden sm:block">{{ auth()->user()->name }}</span>
                        <svg class="w-4 h-4 text-emerald-600 hidden sm:block" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    
                    <div class="absolute right-0 mt-2 w-48 bg-white rounded-2xl shadow-xl border border-emerald-100 py-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 transform origin-top-right">
                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-emerald-800 hover:bg-emerald-50 hover:text-emerald-900 font-medium">Mi Perfil</a>
                        <div class="my-1 border-t border-emerald-50"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 font-medium">Cerrar Sesión</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Mobile Nav -->
    <div class="md:hidden bg-white border-b border-emerald-100 sticky top-[73px] z-30">
        <div class="flex overflow-x-auto p-2 gap-2 hide-scrollbar">
            <a href="{{ route('user.dashboard') }}" class="whitespace-nowrap px-4 py-2 rounded-xl text-sm font-semibold {{ request()->routeIs('user.dashboard') ? 'bg-emerald-50 text-emerald-900' : 'text-emerald-700' }}">Panel</a>
            <a href="{{ route('user.reservations.index') }}" class="whitespace-nowrap px-4 py-2 rounded-xl text-sm font-semibold {{ request()->routeIs('user.reservations.*') ? 'bg-emerald-50 text-emerald-900' : 'text-emerald-700' }}">Reservas</a>
            <a href="{{ route('user.availability') }}" class="whitespace-nowrap px-4 py-2 rounded-xl text-sm font-semibold {{ request()->routeIs('user.availability') ? 'bg-emerald-50 text-emerald-900' : 'text-emerald-700' }}">Disponibilidad</a>
            <a href="{{ route('user.reservations.create') }}" class="whitespace-nowrap px-4 py-2 rounded-xl text-sm font-semibold text-emerald-600 bg-emerald-50">+ Nueva</a>
        </div>
    </div>

    <!-- Main Content -->
    <main class="flex-1 w-full max-w-7xl mx-auto p-4 sm:p-6 lg:p-8 space-y-6">
        <x-flash-message />

        @if (session('success'))
            <x-alert type="success">{{ session('success') }}</x-alert>
        @endif

        @if (session('error'))
            <x-alert type="error">{{ session('error') }}</x-alert>
        @endif

        <div class="fade-up">
            @yield('user-content')
        </div>
    </main>
</div>
@endsection