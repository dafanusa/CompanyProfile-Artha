@php
    $rawVideoPath = $settings['company_video_path'] ?? 'videos/video artha.mp4';
    $videoTitle = ab_tr($settings['company_video_title'] ?? 'Mengenal Lebih Dekat PT Artha Buana Primacoal');
    $videoPoster = $settings['hero_background_image'] ?? 'images/hero/arthabuana-team-hero.jpg';

    $videoUrl = ab_video_url($rawVideoPath) ?? route('media.video', ['path' => ltrim($rawVideoPath, '/')]);
    $videoExt = strtolower(pathinfo($rawVideoPath, PATHINFO_EXTENSION)) ?: 'mp4';
    $videoMime = match ($videoExt) {
        'webm' => 'video/webm',
        'ogg', 'ogv' => 'video/ogg',
        default => 'video/mp4',
    };
@endphp

@if($rawVideoPath && file_exists(public_path($rawVideoPath)))
    <!-- VIDEO PROFIL PERUSAHAAN (JUDUL SATU BARIS + AUTOPLAY ON SCROLL + LOGO SUARA TRANSPARAN DI TENGAH) -->
    <section id="video-perusahaan"
             class="py-14 sm:py-20 bg-[#0B1526] text-white border-y border-slate-800 relative overflow-hidden"
             x-data="{
                muted: true,
                showSoundIcon: false,
                hideTimer: null,
                shownHintOnce: false,
                observer: null,
                flashIcon(delay = 1400) {
                    clearTimeout(this.hideTimer);
                    this.showSoundIcon = true;
                    this.hideTimer = setTimeout(() => {
                        this.showSoundIcon = false;
                    }, delay);
                },
                initPlayer() {
                    const video = this.$refs.companyVideo;
                    if (!video) return;
                    video.muted = true;
                    video.volume = 1;

                    this.preloadObserver = new IntersectionObserver((entries) => {
                        entries.forEach((entry) => {
                            if (entry.isIntersecting) {
                                video.preload = 'auto';
                                this.preloadObserver.disconnect();
                            }
                        });
                    }, { rootMargin: '500px 0px' });
                    this.preloadObserver.observe(video);

                    this.observer = new IntersectionObserver((entries) => {
                        entries.forEach((entry) => {
                            if (entry.isIntersecting) {
                                video.preload = 'auto';
                                const playPromise = video.play();
                                if (playPromise && typeof playPromise.catch === 'function') {
                                    playPromise.catch(() => {
                                        video.muted = true;
                                        this.muted = true;
                                        video.play().catch(() => {});
                                    });
                                }
                                if (!this.shownHintOnce) {
                                    this.shownHintOnce = true;
                                    this.flashIcon(1600);
                                }
                            } else {
                                video.pause();
                                clearTimeout(this.hideTimer);
                                this.showSoundIcon = false;
                            }
                        });
                    }, { threshold: 0.35 });

                    this.observer.observe(video);
                },
                toggleSound() {
                    const video = this.$refs.companyVideo;
                    if (!video) return;
                    this.muted = !this.muted;
                    video.muted = this.muted;
                    video.volume = 1;
                    if (video.paused) {
                        video.play().catch(() => {});
                    }
                    this.flashIcon(1200);
                }
             }"
             x-init="initPlayer()">
        <div class="pointer-events-none absolute -top-24 left-1/4 w-96 h-96 rounded-full bg-emerald-500/10 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 right-1/4 w-96 h-96 rounded-full bg-sky-500/10 blur-3xl"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Judul Section Satu Baris -->
            <div class="text-center max-w-6xl mx-auto mb-8 sm:mb-10">
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-500/15 border border-emerald-400/30 text-emerald-300 text-[11px] font-extrabold uppercase tracking-widest">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    {{ __('ui.sections.video_badge') }}
                </span>
                <h2 class="mt-3 text-xl sm:text-3xl lg:text-[34px] font-extrabold tracking-tight text-white xl:whitespace-nowrap">
                    {{ $videoTitle }}
                </h2>
            </div>

            <!-- Pemutar Video Full Width (Klik Video untuk Toggle Suara + Ikon Transparan di Tengah) -->
            <div @click="toggleSound()"
                 role="button"
                 tabindex="0"
                 @keydown.space.prevent="toggleSound()"
                 @keydown.enter.prevent="toggleSound()"
                 :aria-label="muted ? 'Aktifkan Suara Video' : 'Bisukan Suara Video'"
                 class="relative rounded-2xl sm:rounded-3xl overflow-hidden bg-black border border-slate-700/80 shadow-2xl aspect-video cursor-pointer select-none">
                <video x-ref="companyVideo"
                       muted
                       loop
                       playsinline
                       preload="none"
                       poster="{{ asset($videoPoster) }}"
                       class="w-full h-full object-contain bg-black">
                    <source src="{{ $videoUrl }}" type="{{ $videoMime }}">
                    Browser Anda tidak mendukung pemutaran video HTML5.
                    <a href="{{ $videoUrl }}" class="text-emerald-400 underline">Unduh Video</a>.
                </video>

                <!-- Logo Suara Transparan di Tengah (Hilang Otomatis saat Tidak Ditekan) -->
                <div x-show="showSoundIcon"
                     x-cloak
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 scale-90"
                     x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-300"
                     x-transition:leave-start="opacity-100 scale-100"
                     x-transition:leave-end="opacity-0 scale-90"
                     class="absolute inset-0 z-10 flex items-center justify-center pointer-events-none">
                    <span class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-black/25 border border-white/25 backdrop-blur-xs flex items-center justify-center text-white/95 shadow-lg">
                        <!-- Icon Muted -->
                        <svg x-show="muted" class="w-8 h-8 sm:w-9 sm:h-9" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 9.75 19.5 12m0 0 2.25 2.25M19.5 12l2.25-2.25M19.5 12l-2.25 2.25m-10.5-6 4.72-4.72a.75.75 0 0 1 1.28.53v15.88a.75.75 0 0 1-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.009 9.009 0 0 1 2.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75Z" />
                        </svg>
                        <!-- Icon Unmuted -->
                        <svg x-show="!muted" x-cloak class="w-8 h-8 sm:w-9 sm:h-9 text-emerald-300" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.114 5.636a9 9 0 0 1 0 12.728M16.463 8.288a5.25 5.25 0 0 1 0 7.424M6.75 8.25l4.72-4.72a.75.75 0 0 1 1.28.53v15.88a.75.75 0 0 1-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.009 9.009 0 0 1 2.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75Z" />
                        </svg>
                    </span>
                </div>
            </div>
        </div>
    </section>
@endif
