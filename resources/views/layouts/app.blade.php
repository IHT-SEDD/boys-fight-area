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
    <div class="min-h-screen bg-vanta-black">
        <div class="fixed w-full left-0 top-0 z-50 pb-4" id="navWrapper">
            @include('layouts.navigation')
        </div>

        <!-- Page Content -->
        <main class="pt-10 w-full mx-auto">
            <x-loading />
            {{ $slot }}
        </main>
    </div>

    <footer class="mt-auto">
        @include('layouts.footer')
    </footer>

    <!-- Scripts JS :begin -->
    <script src="{{ asset('assets/js/vendors/jquery/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/loading.js') }}"></script>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
        const nav = document.getElementById('navWrapper');
        const main = document.querySelector('main');

        main.style.paddingTop = nav.offsetHeight + 'px';
    });
    </script>
    @stack('scripts')
    <!-- Scripts JS :end -->
</body>

</html>