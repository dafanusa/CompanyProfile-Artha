@extends('layouts.app')

@section('title', __('ui.nav.hse') . ' — ' . ($siteSettings['company_name'] ?? 'PT Artha Buana Primacoal'))

@section('content')
    <!-- Cinematic HSE / K3L Page Header with Toolbox Meeting Photo Background -->
    <section class="relative bg-[#0B1526] text-white pt-14 pb-24 sm:pt-20 sm:pb-28 border-b border-slate-800 overflow-hidden">
        <!-- Toolbox Meeting Photo + Directional Scrim -->
        <div class="absolute inset-0">
            <img src="{{ asset('images/hse/k3l-briefing.jpg') }}"
                 alt="{{ __('ui.sections.hse_page_title') }}"
                 class="w-full h-full object-cover opacity-85"
                 style="object-position: center 33%">
            <div class="absolute inset-0 bg-gradient-to-r from-[#0B1526]/95 via-[#0B1526]/75 lg:via-[#0B1526]/58 to-[#0B1526]/25"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-[#0B1526] via-[#0B1526]/35 to-[#0B1526]/45"></div>
            <div class="pointer-events-none absolute -top-20 right-0 w-96 h-96 rounded-full bg-emerald-500/15 blur-3xl"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="ab-hero-item inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 border border-white/15 backdrop-blur-md text-xs text-slate-200 mb-6" style="--ab-delay: 20ms;">
                <a href="{{ route('home') }}" class="hover:text-emerald-300 transition-colors">{{ __('ui.nav.home') }}</a>
                <span class="text-slate-400">/</span>
                <span class="text-emerald-300 font-bold">{{ __('ui.nav.hse') }}</span>
            </nav>

            <div class="max-w-2xl">
                <span class="ab-hero-item inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-emerald-500/20 border border-emerald-400/35 backdrop-blur-sm text-[11px] uppercase tracking-widest font-extrabold text-emerald-300" style="--ab-delay: 70ms;">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    HEALTH, SAFETY & ENVIRONMENT
                </span>

                <h1 class="ab-hero-item mt-4 text-3xl sm:text-5xl font-extrabold tracking-tight text-white drop-shadow-sm" style="--ab-delay: 130ms;">
                    {{ __('ui.sections.hse_page_title') }}
                </h1>

                <p class="ab-hero-item mt-4 text-sm sm:text-base text-slate-200/95 max-w-xl leading-relaxed" style="--ab-delay: 190ms;">
                    {{ __('ui.sections.hse_page_subtitle') }}
                </p>
            </div>
        </div>
    </section>

    @include('frontend.sections.k3l')
    @include('frontend.sections.menu-video-banner')
    @include('frontend.sections.certifications')
@endsection
