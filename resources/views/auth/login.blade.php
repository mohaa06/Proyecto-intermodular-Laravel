<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - {{ config('app.name', 'Laravel') }}</title>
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
        <div class="glass-container login">
            <div class="form-header">
                <h1 class="form-title">Bienvenido</h1>
                <p class="form-subtitle">Inicia sesión en tu cuenta</p>
            </div>

            <!-- Session Status display logic -->
            @if (session('status'))
                <div style="color: #10b981; font-size: 0.875rem; margin-bottom: 1rem; text-align: center;">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="form">
                @csrf

                <!-- Email Address -->
                <div class="form-group">
                    <label for="email" class="form-label">{{ __('Correo electrónico') }}</label>
                    <div class="input-wrapper">
                        <input id="email" class="glass-input" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="tu@email.com">
                    </div>
                    @error('email')
                        <span style="color: #ef4444; font-size: 0.875rem; margin-top: 4px;">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label for="password" class="form-label">{{ __('Contraseña') }}</label>
                    <div class="input-wrapper">
                        <input id="password" class="glass-input" type="password" name="password" required autocomplete="current-password" placeholder="••••••••">
                    </div>
                    @error('password')
                        <span style="color: #ef4444; font-size: 0.875rem; margin-top: 4px;">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Remember Me -->
                <div class="form-options">
                    <label for="remember_me" class="checkbox-wrapper">
                        <input id="remember_me" type="checkbox" class="checkbox" name="remember">
                        <div class="checkbox-custom"></div>
                        <span class="checkbox-label">{{ __('Recordarme') }}</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a class="forgot-link" href="{{ route('password.request') }}">
                            {{ __('¿Olvidaste tu contraseña?') }}
                        </a>
                    @endif
                </div>

                <div class="form-options">
                    <button class="glass-button" type="submit">
                        {{ __('Iniciar Sesión') }}
                    </button>
                    <button class="glass-button">
                        <a href="/" style="color: white; text-decoration: none;">{{ __('Cancelar') }}</a>
                    </button>
                </div>
                
            </form>

            <div class="form-footer">
                @if (Route::has('register'))
                    ¿No tienes cuenta? <a href="{{ route('register') }}" class="form-link">Regístrate</a>
                @endif
            </div>

        </div>
    </div>
</body>
</html>
