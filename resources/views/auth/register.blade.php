<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register - {{ config('app.name', 'Laravel') }}</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>
    <!-- Fondo Animado Estático -->
    <div class="animated-bg">
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>
        <div class="grid-pattern"></div>
        <div class="particle particle-1"></div>
        <div class="particle particle-2"></div>
        <div class="particle particle-3"></div>
        <div class="particle particle-4"></div>
        <div class="top-glow"></div>
    </div>

    <div class="main-container">
        <div class="glass-container register">
            <div class="form-header">
                <h1 class="form-title">Crear Cuenta</h1>
                <p class="form-subtitle">Únete a nuestra plataforma</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="form">
                @csrf

                <!-- Name -->
                <div class="form-group">
                    <label for="name" class="form-label">{{ __('Nombre') }}</label>
                    <div class="input-wrapper">
                        <input id="name" class="glass-input" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Tu nombre">
                    </div>
                    @error('name')
                        <span style="color: #ef4444; font-size: 0.875rem; margin-top: 4px;">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Email Address -->
                <div class="form-group">
                    <label for="email" class="form-label">{{ __('Correo electrónico') }}</label>
                    <div class="input-wrapper">
                        <input id="email" class="glass-input" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="tu@email.com">
                    </div>
                    @error('email')
                        <span style="color: #ef4444; font-size: 0.875rem; margin-top: 4px;">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label for="password" class="form-label">{{ __('Contraseña') }}</label>
                    <div class="input-wrapper">
                        <input id="password" class="glass-input" type="password" name="password" required autocomplete="new-password" placeholder="••••••••">
                    </div>
                    @error('password')
                        <span style="color: #ef4444; font-size: 0.875rem; margin-top: 4px;">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div class="form-group">
                    <label for="password_confirmation" class="form-label">{{ __('Confirmar Contraseña') }}</label>
                    <div class="input-wrapper">
                        <input id="password_confirmation" class="glass-input" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••">
                    </div>
                    @error('password_confirmation')
                        <span style="color: #ef4444; font-size: 0.875rem; margin-top: 4px;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-options">
                    <button class="glass-button" type="submit">
                        {{ __('Registrarse') }}
                    </button>                    
                    <button class="glass-button">
                        <a href="/" style="color: white; text-decoration: none;">{{ __('Cancelar') }}</a>
                    </button>
                </div>
            </form>

            <div class="form-footer">
                @if (Route::has('login'))
                    ¿Ya tienes cuenta? <a href="{{ route('login') }}" class="form-link">Inicia Sesión</a>
                @endif
            </div>
        </div>
    </div>
</body>
</html>
