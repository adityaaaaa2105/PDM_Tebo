<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('images/logo.png') }}">
    <title>@yield('title', 'Pimpinan Daerah Muhammadiyah Tebo')</title>
    @vite(['resources/css/pdm.css', 'resources/js/pdm.js'])
    @stack('styles')
</head>
<body>
    @include('partials.header')

    <main id="top">
        @yield('content')
    </main>

    @include('partials.footer')

    @stack('scripts')
</body>
</html>
