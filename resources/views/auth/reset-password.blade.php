@extends('layouts.guest')

@section('title', 'Restablecer contraseña | SportBooking')

@section('content')
<div class="flex min-h-screen items-center justify-center py-10">
    <div class="w-full max-w-2xl rounded-[2rem] bg-white p-6 shadow-2xl md:p-10">
        <div class="mb-8">
            <x-app-logo />
            <h1 class="mt-6 text-3xl font-black" style="color: #184D39;">Nueva contraseña</h1>
            <p class="mt-2 text-sm" style="color: #5c7c70;">Establece una contraseña nueva para acceder de nuevo a tu cuenta.</p>
        </div>

        <form method="POST" action="{{ route('password.store') }}" class="grid gap-5 md:grid-cols-2">
            @csrf

            <input type="hidden" name="token" value="{{ request()->route('token') }}">

            <div class="md:col-span-2">
                abel for="email" class="label-control">Correo electrónico</label>
                <input id="email" type="email" name="email" value="{{ old('email', request('email')) }}" class="input-control" required autofocus>
                <x-input-error :messages="$errors->get('email')" />
            </div>

            <div>
                abel for="password" class="label-control">Nueva contraseña</label>
                <input id="password" type="password" name="password" class="input-control" required>
                <x-input-error :messages="$errors->get('password')" />
            </div>

            <div>
                abel for="password_confirmation" class="label-control">Confirmar contraseña</label>
                <input id="password_confirmation" type="password" name="password_confirmation" class="input-control" required>
            </div>

            <div class="md:col-span-2 flex flex-col gap-3 md:flex-row md:justify-between">
                <a href="{{ route('login') }}" class="text-sm font-semibold" style="color: #287C5C;">Volver al login</a>
                <button type="submit" class="btn-primary md:w-auto">Restablecer contraseña</button>
            </div>
        </form>
    </div>
</div>
@endsection