<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Laravel') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @stack('styles')
    </head>
    <body class="guest-layout">
        <div class="auth-container">
            <div class="auth-logo">
                <a href="/">
                    {{-- Ganti dengan logo Anda --}}
                    <i class="fas fa-shield-alt fa-3x"></i>
                </a>
            </div>
            {{ $slot }}
        </div>
    </body>
</html>