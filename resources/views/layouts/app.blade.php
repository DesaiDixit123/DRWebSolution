<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'DnrCodex | Software, Mobile App & Web Development Ahmedabad')</title>
    @include('partials.seo_head')

    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon.png') }}?v=8">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon.png') }}?v=8">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=8">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}?v=8">

    <!-- Fonts: Manrope + Inter + JetBrains Mono + Material Symbols Outlined -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Vite Tailwind v4 -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            background-color: #040914 !important;
            color: #FFFFFF !important;
            font-family: 'Inter', ui-sans-serif, system-ui, sans-serif !important;
        }
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Manrope', ui-sans-serif, system-ui, sans-serif;
            color: #FFFFFF;
        }
        a {
            text-decoration: none;
        }
    </style>
</head>
<body class="bg-surface text-on-surface antialiased overflow-x-hidden selection:bg-primary/25 selection:text-white">
    <div class="relative flex min-h-screen w-full flex-col overflow-x-hidden">
        @include('partials.navbar')

        <main id="page-content" class="flex-1">
            @yield('content')
        </main>

        @include('partials.site_footer')
    </div>

    @stack('scripts')
</body>
</html>
