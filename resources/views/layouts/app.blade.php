<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>

    {{-- CSS --}}
    <link rel="stylesheet" href="{{ asset('template/assets/css/main/app.css') }}">
    <link rel="stylesheet" href="{{ asset('template/assets/css/main/app-dark.css') }}">
    <link rel="stylesheet" href="{{ asset('template/assets/css/shared/iconly.css') }}">
    <link rel="shortcut icon" href="{{ asset('template/assets/images/logo/favicon.png') }}" type="image/png">
</head>
<body>
    <div id="app">
        {{-- Sidebar --}}
        <x-sidebar />

        {{-- Main Content --}}
        <div id="main">
            {{-- Navbar --}}
            <x-navbar />

            {{-- Page Content --}}
            <main>
                @yield('content')
            </main>

        </div>
    </div>

    {{-- JS di akhir body --}}
    <script src="{{ asset('template/assets/js/bootstrap.js') }}"></script>
    <script src="{{ asset('template/assets/js/app.js') }}"></script>

    {{-- Script tambahan (apexcharts, dashboard, dsb) --}}
    <script src="{{ asset('template/assets/extensions/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ asset('template/assets/js/pages/dashboard.js') }}"></script>

    {{-- Tempat untuk script khusus halaman --}}
    @stack('scripts')
</body>
</html>