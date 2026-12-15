@php
    $comproPdf = $settings['company_profile_pdf'] ?? 'docs/company-profile-pt-artha-buana-primacoal.pdf';
    $showcaseImage = file_exists(public_path('images/profile/profile-header-bg.jpg'))
        ? 'images/profile/profile-header-bg.jpg'
        : ($leadProfile->media_path ?: 'images/profile/sejarah-workshop.svg');
@endphp

<!-- PREVIEW PROFIL PERUSAHAAN (PAL-INSPIRED CENTERED SHOWCASE + CORPORATE TAGLINE BAND IN ARTHA NAVY & EMERALD) -->
@if($leadProfile)
    <section class="relative bg-white pt-16 sm:pt-20 overflow-hidden">
        <!-- Subtle Architectural Grid Lines Backdrop (PAL-Style Clean Texture) -->
        <div class="pointer-events-none absolute inset-x-0 top-0 h-80 opacity-45"
             style="background-image: linear-gradient(to right, #e2e8f0 1px, transparent 1px), linear-gradient(to bottom, #e2e8f0 1px, transparent 1px); background-size: 64px 64px; mask-image: linear-gradient(to bottom, rgba(0,0,0,0.45), transparent);"></div>

        <!-- Centered Visual Showcase -->
        <div class="relative z-10 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-4">
                <span class="text-base sm:text-xl font-extrabold tracking-widest uppercase text-emerald-600">
                    {{ __('ui.sections.company_profile') }}
                </span>
            </div>

            <div class="rounded-2xl overflow-hidden border border-slate-200 bg-white shadow-2xl shadow-slate-900/10">
                <div class="relative aspect-[16/9] sm:aspect-[21/10] bg-[#0B1526] overflow-hidden">
                    <img src="{{ asset($showcaseImage) }}"
                         alt="{{ ab_tr($leadProfile->title) }}"
                         class="w-full h-full object-cover object-[center_40%]">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0B1526]/70 via-transparent to-transparent"></div>

                    <div class="absolute bottom-4 left-4 right-4 sm:bottom-6 sm:left-6 sm:right-6 flex flex-wrap items-end justify-between gap-3">
                        @if($leadProfile->highlight_metric)
                            <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-emerald-600/95 text-white text-xs font-extrabold uppercase tracking-wider shadow-md">
                                <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                                {{ ab_tr($leadProfile->highlight_metric) }}
                            </span>
                        @endif

                        @if($leadProfile->quote_caption)
                            <span class="hidden md:inline-block max-w-xl px-4 py-2 rounded-xl bg-[#0B1526]/80 backdrop-blur-md border border-white/15 text-xs italic text-slate-100">
                                {{ ab_tr($leadProfile->quote_caption) }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Corporate Tagline & Achievements Band (#F8FAFC) -->
        <div class="relative -mt-12 sm:-mt-16 pt-20 sm:pt-24 pb-16 sm:pb-20 bg-[#F8FAFC] border-y border-slate-200">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h2 class="text-3xl sm:text-4xl lg:text-[44px] font-extrabold tracking-tight text-[#0B1526] leading-tight">
                    {{ ab_tr($leadProfile->title) }}
                </h2>

                <p class="mt-4 text-sm sm:text-base lg:text-lg text-slate-600 leading-relaxed max-w-3xl mx-auto">
                    {{ ab_tr($leadProfile->narrative) }}
                </p>

                @if(is_array($leadProfile->achievements) && count($leadProfile->achievements) > 0)
                    <div class="mt-8 grid grid-cols-1 sm:grid-cols-3 gap-4 text-left">
                        @foreach(array_slice($leadProfile->achievements, 0, 3) as $item)
                            <div class="rounded-xl bg-white border border-slate-200 p-4 shadow-2xs flex items-start gap-3">
                                <span class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                    </svg>
                                </span>
                                <span class="text-xs sm:text-sm font-semibold text-slate-700 leading-snug">{{ ab_tr($item) }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif

                <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                    <a href="{{ route('profile.index') }}"
                       class="ab-touchable inline-flex items-center gap-2 px-6 py-3.5 rounded-xl bg-[#0B1526] hover:bg-emerald-600 text-white text-sm font-bold shadow-sm transition-colors">
                        <span>{{ __('ui.buttons.see_profile') }}</span>
                        <span aria-hidden="true">→</span>
                    </a>
                    @if($comproPdf)
                        <a href="{{ asset($comproPdf) }}" target="_blank" rel="noopener"
                           class="ab-touchable inline-flex items-center gap-2 px-5 py-3.5 rounded-xl bg-white hover:bg-emerald-50 text-[#0B1526] border border-slate-300 hover:border-emerald-400 text-sm font-bold transition-colors">
                            {{ __('ui.buttons.download_compro') }}
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endif
