<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Administrativo - Geli')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 antialiased">

    <div id="admin-wrapper" class="flex min-h-screen">
        {{-- Menú lateral administrativo --}}
        @include('partials.admin.sidebar')

        <div class="flex-1 flex flex-col min-w-0">
            {{-- Barra superior administrativa --}}
            @include('partials.admin.navbar')

            {{-- Contenido del panel --}}
            <main class="flex-1 p-6">
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>