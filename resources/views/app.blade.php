<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="csrf-token" content="{{ csrf_token() }}" />

        {{-- Aplica el tema antes del primer paint para evitar el flash claro/oscuro.
             Mantener sincronizado con resources/js/modules/shared/components/theme/ThemeProvider.tsx --}}
        <script>
            (function () {
                try {
                    let guardado = localStorage.getItem('theme');
                    let tema = ['light', 'dark', 'system'].indexOf(guardado) !== -1 ? guardado : 'system';
                    let oscuro = tema === 'dark' || (tema === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);
                    let raiz = document.documentElement;

                    raiz.classList.toggle('dark', oscuro);
                    raiz.classList.toggle('light', !oscuro);
                    raiz.style.colorScheme = oscuro ? 'dark' : 'light';
                } catch (error) {
                    // Sin acceso a localStorage: se usa el tema del sistema.
                    console.log('Local Storage Error:', error);
                }
            })();
        </script>

        {{-- Gestión automática de recursos en desarrollo y producción --}}
        @viteReactRefresh
        @vite(['resources/css/app.css', 'resources/js/app.tsx'])

        <x-inertia::head />
    </head>

    <body>
        <x-inertia::app />
    </body>
</html>