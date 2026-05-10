<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SportBooking')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<x-flash-message />

<body class="auth-bg min-h-screen antialiased flex flex-col justify-center items-center p-4">
    <div class="w-full max-w-md">
        @yield('content')
    </div>
</body>
</html>