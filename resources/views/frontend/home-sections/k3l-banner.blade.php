@php
    $k3Badge = ab_tr($settings['k3l_badge'] ?? 'KOMITMEN K3');
    $k3Title = ab_tr($settings['k3l_title'] ?? 'Keselamatan Kerja Adalah Prioritas Tanpa Kompromi');
    $k3Desc = ab_tr($settings['k3l_description'] ?? 'Kami membangun budaya kerja preventif melalui evaluasi risiko harian (JSA) dan inspeksi berkala.');
    $k3Quote = ab_tr($settings['k3l_quote'] ?? 'Menolak Kerja Jika Tidak Aman');
    $k3Subtext = ab_tr($settings['k3l_quote_subtext'] ?? 'Stop Work Authority — Setiap pekerja berhak menghentikan pekerjaan bila ditemukan kondisi tidak aman.');

    $tallPhotoPrimary = file_exists(public_path('images/hse/k3l-hero-bg.jpg')) ? 'images/hse/k3l-hero-bg.jpg' : 'images/hero/arthabuana-team-hero.jpg';
    $tallPhotoHover = file_exists(public_path('images/articles/articles-hero-bg.jpg')) ? 'images/articles/articles-hero-bg.jpg' : $tallPhotoPrimary;
    $widePhotoPrimary = file_exists(public_path('images/services/services-hero-bg.jpg')) ? 'images/services/services-hero-bg.jpg' : 'images/projects/projects-hero-bg.jpg';
    $widePhotoHover = file_exists(public_path('images/projects/projects-hero-bg.jpg')) ? 'images/projects/projects-hero-bg.jpg' : $widePhotoPrimary;
@endphp

<!-- HIGHLIGHT KOMITMEN K3L & WORK PROCESS (PAL-STYLE SPLIT NAVY/WHITE ASYMMETRIC BAND + ARTHA EMERALD) -->
<section class="relative bg-[#0B1526] pt-16 sm:pt-20 pb-16">
    <div class="pointer-events-none absolute top-0 right-0 w-96 h-96 rounded-full bg-emerald-500/15 blur-3xl"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
            <!-- Left Column: Tall Vertical Photo Overlapping Cleanly Down into White Band Below -->
            <div class="lg:col-span-5 lg:-mb-24 relative z-20">
                <div class="group relative rounded-2xl overflow-hidden bg-[#0B1526] border border-slate-700/70 shadow-2xl aspect-[4/5]">
                    <img src="{{ asset($tallPhotoPrimary) }}"
                         alt="{{ $k3Title }}"
                         class="w-full h-full object-cover object-[center_35%] transition-all duration-700 group-hover:scale-105 group-hover:opacity-0">
                    <img src="{{ asset($tallPhotoHover) }}"
                         alt="{{ $k3Title }}"
                         class="absolute inset-0 w-full h-full object-cover object-center opacity-0 scale-105 transition-all duration-700 group-hover:opacity-100 group-hover:scale-100">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0B1526]/85 via-transparent to-transparent"></div>
                    <div class="absolute bottom-5 left-5 right-5 flex items-center justify-between gap-2">
                        <span class="px-3 py-1.5 rounded-lg bg-emerald-600/95 text-white text-[11px] font-extrabold uppercase tracking-widest shadow">
                            {{ $k3Badge }}
                        </span>
                        <span class="px-2.5 py-1 rounded-lg bg-white/15 backdrop-blur-md border border-white/20 text-[11px] font-bold text-white">
                            Zero Accident
                        </span>
                    </div>
                </div>
            </div>

            <!-- Right Column: 100% Inside Dark Navy Zone (Heading, Quote Card, Single-Line CTA & Landscape Preview) -->
            <div class="lg:col-span-7 text-white space-y-6">
                <div class="space-y-4">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-emerald-500/20 border border-emerald-400/35 text-[11px] uppercase tracking-widest font-extrabold text-emerald-300">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                        {{ $k3Badge }}
                    </span>

                    <h2 class="text-3xl sm:text-4xl lg:text-[42px] font-extrabold tracking-tight leading-[1.12] text-white">
                        {{ $k3Title }}
                    </h2>

                    <p class="text-sm sm:text-base text-slate-300 leading-relaxed max-w-2xl">
                        {{ $k3Desc }}
                    </p>
                </div>

                <!-- Principle Quote Card -->
                <div class="rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 p-5 sm:p-6 relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-1.5 h-full bg-emerald-500"></div>
                    <div class="text-[11px] uppercase tracking-widest font-extrabold text-emerald-300 mb-1.5">{{ __('ui.sections.k3l_principle') }}</div>
                    <blockquote class="text-xl sm:text-2xl font-extrabold text-white tracking-tight">
                        “{{ $k3Quote }}”
                    </blockquote>
                    <p class="mt-2 text-xs sm:text-sm text-slate-200/90 leading-relaxed">
                        {{ $k3Subtext }}
                    </p>
                </div>

                <!-- Clean Action Row + Landscape Showcase (Completely Inside Navy Zone) -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-5 pt-1">
                    <a href="{{ route('hse.index') }}"
                       class="ab-touchable inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-extrabold shadow-lg shadow-emerald-950/50 transition-all hover:-translate-y-0.5 whitespace-nowrap shrink-0 self-start sm:self-center">
                        <span>{{ __('ui.buttons.see_hse') }}</span>
                        <span aria-hidden="true">→</span>
                    </a>

                    <div class="w-full sm:w-64 md:w-72 shrink-0">
                        <div class="group relative rounded-2xl overflow-hidden border border-slate-700/70 shadow-xl aspect-[16/9] bg-[#0B1526]">
                            <img src="{{ asset($widePhotoPrimary) }}"
                                 alt="{{ $k3Title }}"
                                 class="w-full h-full object-cover object-center transition-all duration-700 group-hover:scale-105 group-hover:opacity-0">
                            <img src="{{ asset($widePhotoHover) }}"
                                 alt="{{ $k3Title }}"
                                 class="absolute inset-0 w-full h-full object-cover object-center opacity-0 scale-105 transition-all duration-700 group-hover:opacity-100 group-hover:scale-100">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- White Bridge Receiving Tall Photo Overlap on Desktop -->
<div class="hidden lg:block h-10 bg-white"></div>
