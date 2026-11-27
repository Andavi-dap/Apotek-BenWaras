<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Apotek Ben Waras') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:wght@400;500;600;700;800&family=inter:wght@400;500;600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            body { font-family: 'Plus Jakarta Sans', 'Inter', sans-serif; }
        </style>
    </head>
    <body class="font-sans antialiased bg-[#F8FAFC] text-[#0F172A] selection:bg-emerald-600 selection:text-white">
        <div class="min-h-screen w-full bg-[#F8FAFC]">
            {{ $slot }}
        </div>
    </body>
</html>