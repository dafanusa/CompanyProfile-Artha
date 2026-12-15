@extends('layouts.app')

@section('title', __('ui.nav.profile') . ' — ' . ($siteSettings['company_name'] ?? 'PT Artha Buana Primacoal'))

@section('content')
    @php
        $companyName = $settings['company_name'] ?? 'PT Artha Buana Primacoal';
        $comproPdf = $settings['company_profile_pdf'] ?? 'docs/company-profile-pt-artha-buana-primacoal.pdf';
        $region = ab_tr($settings['operational_region'] ?? 'Timika, Papua Tengah');
        $isEn = app()->getLocale() === 'en';

        $renderedCompany = str_contains($companyName, 'Primacoal')
            ? str_replace('Primacoal', '<span class="bg-gradient-to-r from-emerald-400 via-teal-300 to-green-400 bg-clip-text text-transparent">Primacoal</span>', e($companyName))
            : e($companyName);
    @endphp

    <!-- Grand Cinematic Profile Hero with Team Photo Showcase -->
    <section class="relative bg-[#0B1526] text-white min-h-[520px] sm:min-h-[560px] lg:min-h-[600px] flex items-center py-16 sm:py-20 lg:py-24 border-b border-slate-800 overflow-hidden">
        <!-- Background Team Photo + Clean Architectural Directional Scrim -->
        <div class="absolute inset-0">
            <img src="{{ asset('images/profile/profile-header-bg.jpg') }}"
                 alt="Tim {{ $companyName }}"
                 class="w-full h-full object-cover object-[center_35%] scale-[1.01] brightness-105 contrast-[1.03]">
            <!-- Strong readability on left for text while letting right team photo shine clearly -->
            <div class="absolute inset-0 bg-gradient-to-r from-[#0B1526]/95 via-[#0B1526]/80 lg:via-[#0B1526]/55 to-[#0B1526]/15"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-[#0B1526] via-[#0B1526]/20 to-[#0B1526]/45"></div>
            <!-- Subtle engineering grid & emerald ambient glow -->
            <div class="pointer-events-none absolute inset-0 opacity-[0.07]"
                 style="background-image: linear-gradient(to right, rgba(255,255,255,.3) 1px, transparent 1px), linear-gradient(to bottom, rgba(255,255,255,.3) 1px, transparent 1px); background-size: 48px 48px;"></div>
            <div class="pointer-events-none absolute -top-24 -left-24 w-[420px] h-[420px] rounded-full bg-emerald-500/20 blur-3xl"></div>
            <div class="pointer-events-none absolute bottom-10 right-10 w-80 h-80 rounded-full bg-teal-400/15 blur-3xl"></div>
        </div>

        <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-end">
                <div class="lg:col-span-8">
                    <!-- Breadcrumb + Eyebrow Row -->
                    <div class="flex flex-wrap items-center gap-3 mb-6">
                        <nav class="ab-hero-item inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 border border-white/15 backdrop-blur-md text-xs text-slate-200" style="--ab-delay: 20ms;">
                            <a href="{{ route('home') }}" class="hover:text-emerald-300 transition-colors">{{ __('ui.nav.home') }}</a>
                            <span class="text-slate-400">/</span>
                            <span class="text-emerald-300 font-bold">{{ __('ui.nav.profile') }}</span>
                        </nav>

                        <span class="ab-hero-item inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-500/20 border border-emerald-400/40 backdrop-blur-md text-[11px] uppercase tracking-widest font-extrabold text-emerald-300" style="--ab-delay: 60ms;">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                            {{ __('ui.sections.about_company') }}
                        </span>
                    </div>

                    <!-- Bold Executive Title -->
                    <h1 class="ab-hero-item text-4xl sm:text-6xl lg:text-[4.25rem] font-black tracking-tight leading-[1.04] text-white drop-shadow-md" style="--ab-delay: 110ms;">
                        {!! $renderedCompany !!}
                    </h1>

                    <p class="ab-hero-item mt-5 text-base sm:text-lg lg:text-xl text-slate-100/95 leading-relaxed max-w-2xl font-normal" style="--ab-delay: 170ms;">
                        {{ ab_tr($settings['footer_description'] ?? 'Kontraktor Engineering, Procurement, and Construction (EPC) berpusat di Kuala Kencana, Timika, Papua Tengah.') }}
                    </p>

                    <!-- Capability Highlights -->
                    <div class="ab-hero-item mt-6 flex flex-wrap items-center gap-2.5" style="--ab-delay: 210ms;">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white/10 border border-white/15 backdrop-blur-md text-xs font-semibold text-slate-100">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                            {{ $isEn ? 'Established 2014' : 'Berdiri Sejak 2014' }}
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white/10 border border-white/15 backdrop-blur-md text-xs font-semibold text-slate-100">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                            {{ $isEn ? 'Steel, Civil, Electrical & Pipeline' : 'Baja, Sipil, Elektrikal & Pipeline' }}
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white/10 border border-white/15 backdrop-blur-md text-xs font-semibold text-slate-100">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                            {{ $isEn ? 'Zero Accident HSE Culture' : 'Budaya K3L Zero Accident' }}
                        </span>
                    </div>

                    <!-- Action Buttons -->
                    <div class="ab-hero-item mt-8 flex flex-wrap items-center gap-3.5" style="--ab-delay: 250ms;">
                        @if($comproPdf)
                            <a href="{{ asset($comproPdf) }}" target="_blank" rel="noopener"
                               class="ab-touchable inline-flex items-center gap-2.5 px-7 py-4 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-400 hover:to-teal-400 text-[#0B1526] text-sm sm:text-base font-extrabold shadow-2xl shadow-emerald-950/50 ring-1 ring-emerald-300/50 transition-all hover:-translate-y-0.5">
                                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                </svg>
                                <span>{{ __('ui.buttons.download_company_profile') }}</span>
                            </a>
                        @endif

                        <a href="#profil-perusahaan"
                           class="ab-touchable inline-flex items-center gap-2 px-6 py-4 rounded-xl bg-white/10 hover:bg-white/20 border border-white/25 backdrop-blur-md text-white text-sm sm:text-base font-bold transition-all hover:-translate-y-0.5">
                            <span>{{ $isEn ? 'Explore Company Profile' : 'Jelajahi Sejarah & Struktur' }}</span>
                            <svg class="w-4 h-4 text-emerald-300" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Compact Corner Location Badge (leaves team photo unobscured) -->
                <div class="lg:col-span-4 flex lg:justify-end">
                    <div class="ab-hero-item inline-flex items-center gap-3 px-4 py-3 rounded-2xl bg-[#0B1526]/75 border border-white/15 backdrop-blur-md shadow-xl" style="--ab-delay: 280ms;">
                        <span class="w-9 h-9 rounded-xl bg-emerald-500/20 border border-emerald-400/35 flex items-center justify-center text-emerald-300 shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                            </svg>
                        </span>
                        <div>
                            <div class="text-[10px] uppercase tracking-widest font-bold text-emerald-300">{{ $isEn ? 'Headquarters' : 'Kantor Pusat' }}</div>
                            <div class="text-xs sm:text-sm font-bold text-white">{{ $region }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('frontend.sections.profile-tabs')
    @include('frontend.sections.menu-video-banner')
    @include('frontend.sections.certifications')
    @include('frontend.sections.partners-workshop')
    @include('frontend.sections.team')
@endsection
