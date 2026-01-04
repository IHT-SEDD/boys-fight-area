<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Boys Fight Area') }}</title>

    <!-- Scripts CSS :begin -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
    <!-- Scripts CSS :end -->
</head>

<body class="font-sans antialiased">
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-vanta-black">
        <x-loading />
        <a href="/">
            <img src="{{ asset('assets/images/logos/bfa-font-logo.png') }}" class="w-full max-w-2xs" />
        </a>

        <div class="w-full sm:max-w-lg pt-12 px-6 py-4 overflow-hidden">
            {{ $slot }}
        </div>
    </div>

    <!-- Scripts JS :begin -->
    <script src="{{ asset('assets/js/vendors/jquery/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/loading.js') }}"></script>
    @stack('scripts')
    <!-- Scripts JS :end -->
</body>

</html>