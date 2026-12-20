@php
    $companyDisplay = strtoupper($settings['company_name'] ?? 'PT ARTHA BUANA PRIMACOAL');
    $heroBadge = ab_tr($settings['hero_badge'] ?? 'EP&C Contractor • Timika, Papua Tengah');
    $heroHeadline = ab_tr($settings['hero_headline'] ?? 'Mitra Terpercaya Rekayasa Konstruksi & Infrastruktur Industri');
    $heroSubheadline = ab_tr($settings['hero_subheadline'] ?? 'ArthaBuana Primacoal hadir memberikan layanan konstruksi baja, teknik kelistrikan, sipil bangunan, dan pemeliharaan industri berkualitas tinggi dengan standar keselamatan (K3) dan profesionalisme terbaik di Indonesia Timur.');
    $heroPoster = asset(is_file(public_path('images/hero/hero.webp'))
        ? 'images/hero/hero.webp'
        : (($settings['hero_background_image'] ?? null) ?: 'images/hero/arthabuana-team-hero.jpg'));
    $heroVideos = array_filter([
        'ab-hero-video' => ab_video_url($settings['company_video_path'] ?? 'videos/video artha.mp4'),
        'ab-hero-video-next' => ab_video_url('videos/Video Artha 2.mp4'),
    ]);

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

@push('styles')
    <link rel="preload" as="image" href="{{ $heroPoster }}" fetchpriority="high">
    <style>
        #ab-hero-photo { transition: opacity 400ms ease; }
        #ab-hero-photo::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgb(11 21 38 / 28%), transparent 35%, rgb(11 21 38 / 52%));
        }
        #beranda video { opacity: 0; }
        #beranda video.is-playing { opacity: 1; }
        #ab-hero-photo.is-hidden { opacity: 0; }
        @media (prefers-reduced-motion: reduce) {
            #ab-hero-photo { transition: none; }
        }
    </style>
@endpush

<section id="beranda" class="relative pt-28 sm:pt-32 bg-[#0B1526] text-white overflow-hidden min-h-screen flex flex-col justify-between">
    <div class="absolute inset-0 bg-[#0B1526]">
        @foreach ($heroVideos as $videoId => $videoUrl)
            <video id="{{ $videoId }}"
                   src="{{ $videoUrl }}"
                   muted
                   playsinline
                   preload="auto"
                   aria-hidden="true"
                   class="absolute inset-0 w-full h-full object-cover object-center"></video>
        @endforeach
        <div id="ab-hero-photo" aria-hidden="true" class="absolute inset-0 pointer-events-none">
            <img src="{{ $heroPoster }}" alt="" width="1600" height="900" fetchpriority="high"
                 class="w-full h-full object-cover object-center">
        </div>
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

@if($heroVideos)
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const videos = [...document.querySelectorAll('#beranda video')];
                const firstVideo = document.getElementById('ab-hero-video');
                const photo = document.getElementById('ab-hero-photo');
                const image = photo.querySelector('img');

                const PHOTO_MS = 4000;
                const FIRST_VIDEO_SECONDS = 35;
                let inView = !('IntersectionObserver' in window);
                let current = null;
                let photoTimer;
                let cutTimer;

                function advance() {
                    clearTimeout(cutTimer);
                    current?.pause();
                    const nextIndex = videos.indexOf(current) + 1;
                    current = videos.slice(nextIndex).find(video => !video.error) ?? null;
                    if (current) {
                        current.currentTime = 0;
                    } else {
                        photo.classList.remove('is-hidden');
                    }
                    syncPlayback();
                }

                function syncPlayback() {
                    clearTimeout(photoTimer);
                    if (!inView || document.hidden) {
                        clearTimeout(cutTimer);
                        current?.pause();
                        return;
                    }
                    if (!current) {
                        if (image.complete && videos.some(video => !video.error)) {
                            photoTimer = setTimeout(advance, image.naturalWidth ? PHOTO_MS : 0);
                        }
                        return;
                    }

                    const video = current;
                    if (video.paused) {
                        video.play().catch(error => {
                            if (video === current && error.name !== 'AbortError') advance();
                        });
                    }
                }

                function checkFirstVideo() {
                    clearTimeout(cutTimer);
                    if (current !== firstVideo || firstVideo.paused) return;
                    const remaining = FIRST_VIDEO_SECONDS - firstVideo.currentTime;
                    if (remaining <= 0) {
                        advance();
                    } else if (remaining < 1) {
                        cutTimer = setTimeout(checkFirstVideo, Math.max(16, remaining * 1000 / firstVideo.playbackRate));
                    }
                }

                firstVideo?.addEventListener('timeupdate', checkFirstVideo);
                videos.forEach(video => {
                    video.muted = true;
                    video.addEventListener('playing', () => {
                        if (current !== video) return;
                        // Keep the previous frame visible until the next clip starts.
                        videos.forEach(clip => clip.classList.toggle('is-playing', clip === video));
                        photo.classList.add('is-hidden');
                    });
                    const finish = () => {
                        if (current === video) advance();
                    };
                    video.addEventListener('ended', finish);
                    video.addEventListener('error', finish);
                });
                image.addEventListener('load', syncPlayback, { once: true });
                image.addEventListener('error', syncPlayback, { once: true });
                document.addEventListener('visibilitychange', syncPlayback);
                window.addEventListener('pageshow', syncPlayback);

                if ('IntersectionObserver' in window) {
                    const observer = new IntersectionObserver(([entry]) => {
                        inView = entry.isIntersecting;
                        syncPlayback();
                    });
                    observer.observe(photo);
                } else {
                    syncPlayback();
                }
            });
        </script>
    @endpush
@endif
