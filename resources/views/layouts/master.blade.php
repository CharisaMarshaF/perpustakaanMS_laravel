<!DOCTYPE html>
<html lang="en" class="light">
<head>
    <meta charset="utf-8">
    <link href="{{ asset('template/dist/images/logo.svg') }}" rel="shortcut icon">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Tinker admin is super flexible, powerful, clean & modern responsive tailwind admin template with unlimited possibilities.">
    <meta name="keywords" content="admin template, dashboard template">
    <meta name="author" content="LEFT4CODE">
<!-- layouts/app.blade.php -->
<title>
    @hasSection('title')
        @yield('title') - Perpustakaan System
    @else
        Perpustakaan System
    @endif
</title>

    {{-- CSS --}}
    <link rel="stylesheet" href="{{ asset('template/dist/css/app.css') }}">
</head>
<body class="py-5 md:py-0 bg-black/[0.15] dark:bg-transparent">

    {{-- Mobile Menu --}}
    @include('partials.mobile-menu')

    <div class="flex mt-[4.7rem] md:mt-0 overflow-hidden">
        {{-- Sidebar --}}
        @include('partials.sidebar')

        {{-- Content --}}
        <div class="content">
            {{-- Navbar / Top Bar --}}
            @include('partials.navbar')

            {{-- Main Content --}}
            <div class="relative">
                @yield('content')
            </div>
        </div>
    </div>

    {{-- JS --}}
    <script src="https://developers.google.com/maps/documentation/javascript/examples/markerclusterer/markerclusterer.js"></script>
    <script src="https://maps.googleapis.com/maps/api/js?key=[your-google-map-api]&libraries=places"></script>
    <script src="{{ asset('template/dist/js/app.js') }}"></script>
   
</body>
</html>
