<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $companyName = $siteSettings['company_name'] ?? 'PT Artha Buana Primacoal';
        $companyLogo = $siteSettings['company_logo'] ?? 'images/logo-arthabuana.png';
        $primaryHex = $siteSettings['primary_color'] ?? '#0B1526';
        $accentHex = $siteSettings['accent_color'] ?? '#16A34A';
    @endphp

    <title>@yield('title', $companyName . ' — ' . __('ui.meta.title_suffix'))</title>
    <meta name="description" content="@yield('meta_description', ab_tr($siteSettings['footer_description'] ?? '') ?: __('ui.meta.default_description'))">
    <link rel="icon" type="image/png" href="{{ asset($companyLogo ?: 'images/logo-arthabuana.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --brand-primary: {{ $primaryHex }};
            --brand-accent: {{ $accentHex }};
        }
        @if(strtoupper($primaryHex) !== '#0B1526')
        .bg-\[\#0B1526\] { background-color: var(--brand-primary) !important; }
        .text-\[\#0B1526\] { color: var(--brand-primary) !important; }
        @endif
        @if(strtoupper($accentHex) !== '#10B981')
        .bg-emerald-600 { background-color: var(--brand-accent) !important; }
        .text-emerald-600 { color: var(--brand-accent) !important; }
        .text-emerald-400 { color: var(--brand-accent) !important; }
        @endif
    </style>

    @stack('styles')
</head>
<body class="bg-white text-slate-800 antialiased selection:bg-emerald-600 selection:text-white">
    <div id="ab-nav-progress" aria-hidden="true"></div>
    <div id="ab-scroll-meter" aria-hidden="true"></div>

    @include('layouts.partials.header')

    <main class="relative z-10 ab-page-enter">
        @yield('content')
    </main>

    @include('layouts.partials.footer')
    @include('layouts.partials.floating-whatsapp')

    @stack('scripts')
</body>
</html>
