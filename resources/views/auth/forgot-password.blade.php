@extends('layouts.guest')

@section('title', 'Recuperar contraseña | SportBooking')

@section('content')
<div class="flex min-h-screen items-center justify-center py-10">
    <div class="w-full max-w-xl rounded-[2rem] bg-white p-6 shadow-2xl md:p-10">
        <div class="mb-8">
            <x-app-logo />
            <h1 class="mt-6 text-3xl font-black" style="color: #184D39;">Recuperar contraseña</h1>
            <p class="mt-2 text-sm leading-7" style="color: #5c7c70;">
                Introduce tu correo electrónico y te enviaremos un enlace para restablecer la contraseña.
            </p>
        </div>

        @if (session('status'))
            <div class="mb-6">
                <x-alert type="success">{{ session('status') }}</x-alert>
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
            @csrf

            <div>
                abel for="email" class="label-control">Correo electrónico</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" class="input-control" required autofocus>
                <x-input-error :messages="$errors->get('email')" />
            </div>

            <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                <a href="{{ route('login') }}" class="text-sm font-semibold" style="color: #287C5C;">Volver al login</a>
                <button type="submit" class="btn-primary md:w-auto">Enviar enlace</button>
            </div>
        </form>
    </div>
</div>
@endsection