@php
    $companyDisplay = strtoupper($settings['company_name'] ?? 'PT ARTHA BUANA PRIMACOAL');
    $heroBadge = ab_tr($settings['hero_badge'] ?? 'EP&C Contractor • Timika, Papua Tengah');
    $heroHeadline = ab_tr($settings['hero_headline'] ?? 'Mitra Terpercaya Rekayasa Konstruksi & Infrastruktur Industri');
    $heroSubheadline = ab_tr($settings['hero_subheadline'] ?? 'ArthaBuana Primacoal hadir memberikan layanan konstruksi baja, teknik kelistrikan, sipil bangunan, dan pemeliharaan industri berkualitas tinggi dengan standar keselamatan (K3) dan profesionalisme terbaik di Indonesia Timur.');
    $heroBg = $settings['hero_background_image'] ?? 'images/hero/arthabuana-team-hero.jpg';
    $rawHeroVideo = $settings['company_video_path'] ?? 'videos/video artha.mp4';
    $hasHeroVideo = $rawHeroVideo && file_exists(public_path($rawHeroVideo));
    $heroVideoUrl = $hasHeroVideo
        ? route('media.video', ['path' => ltrim($rawHeroVideo, '/')])
        : null;
    $heroVideoExt = $hasHeroVideo ? (strtolower(pathinfo($rawHeroVideo, PATHINFO_EXTENSION)) ?: 'mp4') : 'mp4';
    $heroVideoMime = match ($heroVideoExt) {
        'webm' => 'video/webm',
        'ogg', 'ogv' => 'video/ogg',
        default => 'video/mp4',
    };

    $primaryCta = ab_tr($settings['hero_primary_cta_text'] ?? 'Pelajari Jasa Layanan');
    $secondaryCta = ab_tr($settings['hero_secondary_cta_text'] ?? 'Konsultasi Penawaran');
    $featureCards = is_array($settings['hero_feature_cards'] ?? null)
        ? $settings['hero_feature_cards']
        : [
            ['icon' => 'shield-check', 'title' => 'Patuh Standar K3', 'description' => 'Inspeksi keselamatan harian & prosedur zero accident di setiap site.'],
            ['icon' => 'wrench-screwdriver', 'title' => 'Peralatan Mandiri', 'description' => 'Didukung armada alat berat & workshop fabrikasi mandiri.'],
            ['icon' => 'academic-cap', 'title' => 'Tim Tersertifikasi', 'description' => 'Tenaga ahli sipil, elektrikal, dan welder bersertifikat ASME IX & LPJK.'],
        ];

    $renderedCompanyTitle = str_contains($companyDisplay, 'PRIMACOAL')
        ? str_replace('PRIMACOAL', '<span class="bg-gradient-to-r from-emerald-400 to-green-400 bg-clip-text text-transparent">PRIMACOAL</span>', e($companyDisplay))
        : e($companyDisplay);
@endphp

<!-- 3. FULL-VIEWPORT VIDEO HERO (FULL BLEED FROM Y=0 + PAL-STYLE TRANSPARENT OVERLAY + ARTHA BUANA IDENTITY) -->
<section id="beranda" class="relative pt-28 sm:pt-32 bg-[#0B1526] text-white overflow-hidden min-h-screen flex flex-col justify-between">
    <!-- Pure Bright Full-Bleed Background Video (No Navy Overlay) -->
    <div class="absolute inset-0 bg-[#0B1526]">
        @if($heroVideoUrl)
            <video id="ab-hero-video"
                   autoplay
                   muted
                   loop
                   playsinline
                   preload="auto"
                   fetchpriority="high"
                   aria-hidden="true"
                   class="w-full h-full object-cover object-center opacity-100">
                <source src="{{ $heroVideoUrl }}" type="{{ $heroVideoMime }}">
            </video>
        @endif
    </div>

    <!-- Upper Open Video Zone with Subtle Corner Experience Mark (Right-Middle, Unobtrusive) -->
    <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 sm:pt-6 flex justify-end">
        <div class="hidden sm:inline-flex items-center gap-3 px-4 py-2.5 rounded-2xl bg-[#0B1526]/75 border border-white/15 shadow-lg">
            <span class="text-2xl font-extrabold tracking-tight text-emerald-400 leading-none">12+</span>
            <div class="leading-tight border-l border-white/20 pl-3">
                <span class="block text-[10px] font-bold uppercase tracking-widest text-emerald-300">{{ app()->getLocale() === 'en' ? 'Years Since 2014' : 'Tahun Sejak 2014' }}</span>
                <span class="block text-xs font-semibold text-white">EPC & Civil Infrastructure</span>
            </div>
        </div>
    </div>

    <!-- Bottom-Anchored 2-Column Editorial Hero Layout -->
    <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-24 sm:pt-32 lg:pt-40 pb-10 sm:pb-14 lg:pb-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-12 items-end">
            <!-- Bottom-Left: Bold Company Brand Title -->
            <div class="lg:col-span-7">
                <div class="ab-hero-item inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#0B1526]/80 border border-emerald-400/45 shadow-lg text-[11px] font-bold uppercase tracking-widest text-emerald-300 mb-3 sm:mb-4" style="--ab-delay: 40ms;">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>{{ $heroBadge }}</span>
                </div>

                <h1 class="ab-hero-item text-3xl sm:text-5xl lg:text-[50px] xl:text-[58px] font-extrabold tracking-tight leading-[1.06] text-white uppercase drop-shadow-md" style="--ab-delay: 110ms;">
                    {!! $renderedCompanyTitle !!}
                </h1>
            </div>

            <!-- Bottom-Right: Corporate Overview Paragraph + Crisp Action Buttons -->
            <div class="lg:col-span-5 space-y-4">
                <div class="ab-hero-item rounded-2xl bg-[#0B1526]/75 border border-white/15 px-4 py-3.5 sm:px-5 sm:py-4 shadow-xl" style="--ab-delay: 180ms;">
                    <p class="text-xs sm:text-sm lg:text-[15px] text-white font-medium leading-relaxed">
                        {{ $heroSubheadline }}
                    </p>
                </div>

                <div class="ab-hero-item flex flex-wrap items-center gap-3" style="--ab-delay: 250ms;">
                    <a href="{{ route('services.index') }}"
                       class="ab-touchable inline-flex items-center gap-2 px-5 sm:px-6 py-3 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs sm:text-sm shadow-lg shadow-emerald-950/50 transition-all hover:-translate-y-0.5">
                        <span>{{ $primaryCta }}</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                    <a href="{{ route('contact.index') }}"
                       class="ab-touchable inline-flex items-center gap-2 px-5 sm:px-6 py-3 rounded-lg bg-[#0B1526]/80 hover:bg-white text-white hover:text-[#0B1526] border border-white/30 font-bold text-xs sm:text-sm shadow-lg transition-all hover:-translate-y-0.5">
                        <span>{{ $secondaryCta }}</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3 FEATURE CARDS PT ARTHA BUANA (TERPISAH RAPI DI BAWAH HERO VIDEO) -->
<section class="bg-white py-10 sm:py-12 border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            @foreach(array_slice($featureCards, 0, 3) as $card)
                <div class="rounded-2xl bg-white border border-slate-200/90 p-6 shadow-md shadow-slate-900/5 hover:border-emerald-400 hover:-translate-y-1 transition-all duration-300">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-xl bg-[#0B1526] text-emerald-400 flex items-center justify-center shrink-0 shadow-sm">
                            <x-icon :name="$card['icon'] ?? 'shield-check'" class="w-6 h-6" />
                        </div>
                        <div>
                            <h3 class="text-base font-extrabold text-[#0B1526]">{{ ab_tr($card['title'] ?? '') }}</h3>
                            <p class="mt-1.5 text-sm text-slate-600 leading-relaxed">{{ ab_tr($card['description'] ?? '') }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

@if($heroVideoUrl)
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const heroVideo = document.getElementById('ab-hero-video');
                if (!heroVideo) return;

                const MAX_SECONDS = 35;
                heroVideo.defaultMuted = true;
                heroVideo.muted = true;

                const rewindAndPlay = function () {
                    try {
                        heroVideo.currentTime = 0;
                    } catch (e) {}
                    if (heroVideo.paused) {
                        heroVideo.play().catch(function () {});
                    }
                };

                const enforceLoopWindow = function () {
                    if (heroVideo.currentTime >= MAX_SECONDS) {
                        rewindAndPlay();
                    }
                };

                heroVideo.addEventListener('timeupdate', enforceLoopWindow);
                heroVideo.addEventListener('ended', rewindAndPlay);

                if ('IntersectionObserver' in window) {
                    const visObserver = new IntersectionObserver(function (entries) {
                        entries.forEach(function (entry) {
                            if (entry.isIntersecting) {
                                if (heroVideo.paused) heroVideo.play().catch(function () {});
                            } else {
                                heroVideo.pause();
                            }
                        });
                    }, { threshold: 0.05 });
                    visObserver.observe(heroVideo);
                }

                heroVideo.play().catch(function () {});
            });
        </script>
    @endpush
@endif
