<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Aether — Ragnarok Online Control Panel & Theme Studio')</title>
    <meta name="description" content="Build, customize, and manage your Ragnarok Online server with AetherCP and professionally designed free and premium themes.">

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#08090D] text-slate-100 antialiased selection:bg-violet-500/30 selection:text-white">
    <div class="relative flex min-h-screen flex-col overflow-x-clip">
        @include('partials.navbar')

        <main class="flex-1">
            @yield('content')
        </main>

        @include('partials.footer')
    </div>

    @include('partials.modals')
</body>
</html>
