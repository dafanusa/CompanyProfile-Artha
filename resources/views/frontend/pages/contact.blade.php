@extends('layouts.app')

@section('title', __('ui.nav.contact') . ' — ' . ($siteSettings['company_name'] ?? 'PT Artha Buana Primacoal'))

@section('content')
    @php
        $defaultRoadmapUrl = 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1500!2d136.8855133!3d-4.5686032!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6823793948edba6b%3A0x77ce39be41526a22!2sPT.%20Artha%20Buana%20Primacoal!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid';
        $mapsUrl = $settings['google_maps_embed_url'] ?? $defaultRoadmapUrl;
        $satelliteUrl = str_contains($mapsUrl, '!5e0!') ? str_replace('!5e0!', '!5e1!', $mapsUrl) : $mapsUrl;
        $mapsDirectUrl = $settings['google_maps_direct_url'] ?? 'https://maps.app.goo.gl/a4zw4h8JJwPmG2Dv6';
        $coords = '-4.5686032, 136.8855133';
    @endphp

    <!-- Cinematic Contact Page Header with Office Lounge Photo Background -->
    <section class="relative bg-[#0B1526] text-white pt-14 pb-24 sm:pt-20 sm:pb-28 border-b border-slate-800 overflow-hidden">
        <!-- Interior Office Photo + Directional Scrim -->
        <div class="absolute inset-0">
            <img src="{{ asset('images/contact/contact-hero-bg.jpg') }}"
                 alt="{{ __('ui.sections.contact_page_title') }}"
                 class="w-full h-full object-cover object-center opacity-85">
            <div class="absolute inset-0 bg-gradient-to-r from-[#0B1526]/95 via-[#0B1526]/75 lg:via-[#0B1526]/58 to-[#0B1526]/25"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-[#0B1526] via-[#0B1526]/35 to-[#0B1526]/45"></div>
            <div class="pointer-events-none absolute -top-20 right-0 w-96 h-96 rounded-full bg-emerald-500/15 blur-3xl"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="ab-hero-item inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 border border-white/15 backdrop-blur-md text-xs text-slate-200 mb-6" style="--ab-delay: 20ms;">
                <a href="{{ route('home') }}" class="hover:text-emerald-300 transition-colors">{{ __('ui.nav.home') }}</a>
                <span class="text-slate-400">/</span>
                <span class="text-emerald-300 font-bold">{{ __('ui.nav.contact') }}</span>
            </nav>

            <div class="max-w-2xl">
                <span class="ab-hero-item inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-emerald-500/20 border border-emerald-400/35 backdrop-blur-sm text-[11px] uppercase tracking-widest font-extrabold text-emerald-300" style="--ab-delay: 70ms;">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    {{ __('ui.sections.contact_page_eyebrow') }}
                </span>

                <h1 class="ab-hero-item mt-4 text-3xl sm:text-5xl font-extrabold tracking-tight text-white drop-shadow-sm" style="--ab-delay: 130ms;">
                    {{ __('ui.sections.contact_page_title') }}
                </h1>

                <p class="ab-hero-item mt-4 text-sm sm:text-base text-slate-200/95 max-w-xl leading-relaxed" style="--ab-delay: 190ms;">
                    {{ __('ui.sections.contact_page_subtitle') }}
                </p>
            </div>
        </div>
    </section>

    @include('frontend.sections.contact')
    @include('frontend.sections.menu-video-banner')

    <!-- Lokasi Workshop & Kantor (Latar Section Putih + Card Info Lokasi Biru Navy) -->
    <section class="py-16 sm:py-20 bg-white border-t border-slate-200"
             x-data="{
                mapMode: 'roadmap',
                copied: false,
                roadmapUrl: @js($mapsUrl),
                satelliteUrl: @js($satelliteUrl),
                copyCoords() {
                    navigator.clipboard?.writeText(@js($coords));
                    this.copied = true;
                    setTimeout(() => this.copied = false, 2000);
                }
             }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
                <div>
                    <span class="text-xs uppercase tracking-widest font-semibold text-emerald-600">{{ __('ui.sections.map_verified') }}</span>
                    <h2 class="mt-1.5 text-2xl sm:text-3xl font-extrabold tracking-tight text-[#0B1526]">
                        {{ __('ui.sections.map_title') }}
                    </h2>
                    <p class="mt-1 text-sm text-slate-600">
                        {{ __('ui.sections.map_subtitle') }}
                    </p>
                </div>

                <!-- Switcher Peta Jalan / Satelit -->
                <div class="inline-flex items-center gap-1 p-1 rounded-xl bg-slate-100 border border-slate-200 self-start">
                    <button type="button"
                            @click="mapMode = 'roadmap'"
                            :class="mapMode === 'roadmap' ? 'bg-[#0B1526] text-white shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                            class="px-4 py-2 rounded-lg text-xs font-bold transition-all cursor-pointer">
                        {{ __('ui.sections.map_roadmap') }}
                    </button>
                    <button type="button"
                            @click="mapMode = 'satellite'"
                            :class="mapMode === 'satellite' ? 'bg-[#0B1526] text-white shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                            class="px-4 py-2 rounded-lg text-xs font-bold transition-all cursor-pointer">
                        {{ __('ui.sections.map_satellite') }}
                    </button>
                </div>
            </div>

            <div class="rounded-2xl overflow-hidden border border-slate-200 shadow-xl bg-white grid grid-cols-1 lg:grid-cols-12">
                <!-- Left: Deep Navy Location Info Panel -->
                <div class="lg:col-span-4 p-6 sm:p-8 bg-gradient-to-b from-[#132238] to-[#0B1526] border-b lg:border-b-0 lg:border-r border-slate-700/80 flex flex-col justify-between gap-6">
                    <div class="space-y-5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-500/15 border border-emerald-400/30 text-emerald-300 text-[11px] font-extrabold">
                                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                {{ __('ui.sections.map_badge_verified') }}
                            </span>
                            <span class="inline-flex items-center gap-1 text-xs font-extrabold text-white">
                                <svg class="w-4 h-4 text-amber-400 fill-current" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                                5.0
                            </span>
                        </div>

                        <div>
                            <h3 class="text-lg font-extrabold text-white">PT. Artha Buana Primacoal</h3>
                            <p class="mt-1.5 text-xs sm:text-sm text-slate-200 leading-relaxed">
                                Jl. Poros Makmur Jaya, Inauga, Kec. Mimika Baru, Kabupaten Mimika, Papua Tengah 99971
                            </p>
                            @if(!empty($settings['office_address']))
                                <p class="mt-2.5 text-xs text-slate-300/80 leading-relaxed">
                                    <span class="font-bold text-emerald-300">{{ __('ui.sections.map_service_area') }}</span> {{ ab_tr($settings['office_address']) }}
                                </p>
                            @endif
                        </div>

                        <div class="space-y-3 pt-4 border-t border-slate-700/80 text-xs">
                            <div class="flex items-start gap-2.5 text-slate-200">
                                <svg class="w-4 h-4 text-emerald-400 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                                <div>
                                    <span class="block font-bold text-white">{{ __('ui.sections.map_hours_title') }}</span>
                                    <span class="text-slate-300">{{ __('ui.sections.map_hours_value') }}</span>
                                </div>
                            </div>

                            <div class="flex items-center justify-between gap-2 p-3 rounded-xl bg-[#0B1526]/85 border border-slate-700/80">
                                <div class="min-w-0">
                                    <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">{{ __('ui.sections.map_gps_coords') }}</span>
                                    <span class="font-mono text-xs font-bold text-white">{{ $coords }}</span>
                                </div>
                                <button type="button"
                                        @click="copyCoords()"
                                        class="px-3 py-1.5 rounded-lg bg-[#162944] hover:bg-emerald-600 text-slate-100 border border-slate-600/80 text-[11px] font-bold transition-colors cursor-pointer shrink-0">
                                    <span x-show="!copied">{{ __('ui.sections.map_copy') }}</span>
                                    <span x-show="copied" x-cloak class="text-emerald-300">{{ __('ui.sections.map_copied') }}</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-2.5 pt-2">
                        <a href="https://www.google.com/maps/dir/?api=1&destination=-4.5686032,136.8855133"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs sm:text-sm font-bold shadow-lg shadow-emerald-950/40 transition-colors">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 6.75V15m6-6v8.25m.503 3.498 4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 0 0-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0Z" />
                            </svg>
                            <span>{{ __('ui.sections.map_directions') }}</span>
                        </a>
                        <a href="{{ $mapsDirectUrl }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/15 text-white border border-white/15 text-xs font-bold transition-colors">
                            <span>{{ __('ui.sections.map_open_gmaps') }} ↗</span>
                        </a>
                    </div>
                </div>

                <!-- Right: Full-Bleed Map Iframe -->
                <div class="lg:col-span-8 min-h-[380px] sm:min-h-[450px] bg-slate-900 relative">
                    <iframe :src="mapMode === 'satellite' ? satelliteUrl : roadmapUrl"
                            class="w-full h-full min-h-[380px] sm:min-h-[450px] border-0"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            title="Peta Lokasi PT. Artha Buana Primacoal"></iframe>
                </div>
            </div>
        </div>
    </section>

    @include('frontend.sections.faq')
@endsection
