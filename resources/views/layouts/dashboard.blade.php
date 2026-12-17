<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Pelamar')</title>
    <!-- Tailwind CSS (Local first, CDN fallback) -->
    <script src="{{ asset('js/tailwindcss.js') }}"></script>
    <script>
        if (typeof tailwind === 'undefined') {
            document.write('<script src="https://cdn.tailwindcss.com"><\/script>');
        }
    </script>
    <!-- Alpine.js (Local first, CDN fallback) -->
    <script defer src="{{ asset('js/alpine.min.js') }}"></script>
    <script>
        window.addEventListener('DOMContentLoaded', () => {
            if (typeof Alpine === 'undefined') {
                const s = document.createElement('script');
                s.src = 'https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js';
                s.defer = true;
                document.head.appendChild(s);
            }
        });
    </script>
    <style>
        [x-cloak] { display: none !important; }
        svg { max-width: 100%; vertical-align: middle; }
    </style>
</head>
<body class="bg-slate-50 font-sans antialiased">
    @yield('content')
</body>
</html>
