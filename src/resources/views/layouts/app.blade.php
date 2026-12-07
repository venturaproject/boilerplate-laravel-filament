<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mi Sitio')</title>
    <!-- Favicon -->
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    @vite('resources/css/app.css')
    @livewireStyles
</head>

<body class="text-gray-900">

    <nav class="bg-[#ffffff] p-4 flex justify-between items-center">
        <!-- Logo y título -->
        <a href="{{ route('home') }}" class="flex items-center text-white">
            <!-- Logo -->
            <img src="{{ asset('images/project.png') }}" alt="Logo" class="h-8 mr-2">
        </a>
    </nav>

    <main class="p-12">
        @yield('content')
    </main>

    @livewireScripts

    <!-- Calendario re-render fix -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            setTimeout(() => {
                const el = document.querySelector('.fc');
                if (!el) return;

                const calendar = FullCalendar.getCalendar(el);
                if (calendar) {
                    calendar.render();
                }
            }, 500); // suficiente tiempo para modales
        });
    </script>
</body>

</html>