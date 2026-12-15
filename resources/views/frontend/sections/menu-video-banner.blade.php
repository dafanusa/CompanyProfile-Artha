@php
    $rawVideoPath = ($settings['company_video_path'] ?? null) ?: ($siteSettings['company_video_path'] ?? 'videos/video artha.mp4');
    $hasMenuVideo = $rawVideoPath && file_exists(public_path($rawVideoPath));
    $menuVideoUrl = $hasMenuVideo
        ? route('media.video', ['path' => ltrim($rawVideoPath, '/')])
        : null;
    $menuVideoExt = $hasMenuVideo ? (strtolower(pathinfo($rawVideoPath, PATHINFO_EXTENSION)) ?: 'mp4') : 'mp4';
    $menuVideoMime = match ($menuVideoExt) {
        'webm' => 'video/webm',
        'ogg', 'ogv' => 'video/ogg',
        default => 'video/mp4',
    };
@endphp

@if($menuVideoUrl)
    <!-- Full-Width Landscape Menu Video Banner (35s Loop, Click to Toggle Sound) -->
    <section class="relative w-full bg-[#0B1526] overflow-hidden border-b border-slate-200/80"
             x-data="{
                muted: true,
                maxSeconds: 35,
                initBanner() {
                    const video = this.$refs.menuVideo;
                    if (!video) return;

                    video.defaultMuted = true;
                    video.muted = true;
                    video.volume = 1;

                    const rewindAndPlay = () => {
                        try {
                            video.currentTime = 0;
                        } catch (e) {}
                        if (video.paused) {
                            video.play().catch(() => {});
                        }
                    };

                    const enforceWindow = () => {
                        if (video.currentTime >= this.maxSeconds) {
                            rewindAndPlay();
                        }
                    };

                    video.addEventListener('timeupdate', enforceWindow);
                    video.addEventListener('ended', rewindAndPlay);
                    video.addEventListener('canplay', () => {
                        if (video.paused) {
                            video.play().catch(() => {});
                        }
                    });

                    setInterval(enforceWindow, 250);

                    const preloadObserver = new IntersectionObserver((entries) => {
                        entries.forEach((entry) => {
                            if (entry.isIntersecting) {
                                video.preload = 'auto';
                                preloadObserver.disconnect();
                            }
                        });
                    }, { rootMargin: '400px 0px' });
                    preloadObserver.observe(video);

                    const observer = new IntersectionObserver((entries) => {
                        entries.forEach((entry) => {
                            if (entry.isIntersecting) {
                                video.preload = 'auto';
                                video.play().catch(() => {});
                            } else {
                                video.pause();
                            }
                        });
                    }, { threshold: 0.1 });

                    observer.observe(video);
                },
                toggleSound() {
                    const video = this.$refs.menuVideo;
                    if (!video) return;
                    this.muted = !this.muted;
                    video.muted = this.muted;
                    video.volume = 1;
                    if (video.paused) {
                        video.play().catch(() => {});
                    }
                }
             }"
             x-init="initBanner()">
        <div @click="toggleSound()"
             role="button"
             tabindex="0"
             @keydown.space.prevent="toggleSound()"
             @keydown.enter.prevent="toggleSound()"
             :aria-label="muted ? 'Aktifkan Suara Video' : 'Bisukan Suara Video'"
             class="relative w-full h-[220px] sm:h-[320px] md:h-[400px] lg:h-[480px] xl:h-[540px] 2xl:h-[600px] overflow-hidden cursor-pointer select-none">
            <video x-ref="menuVideo"
                   muted
                   playsinline
                   preload="none"
                   class="w-full h-full object-cover object-center brightness-110 contrast-[1.02]">
                <source src="{{ $menuVideoUrl }}" type="{{ $menuVideoMime }}">
            </video>

            <!-- Translucent Circular Mute / Unmute Toggle Button -->
            <div class="absolute left-4 sm:left-8 lg:left-12 top-1/2 -translate-y-1/2 z-10">
                <span class="w-11 h-11 sm:w-12 sm:h-12 rounded-full bg-black/45 hover:bg-black/65 border border-white/30 backdrop-blur-xs flex items-center justify-center text-white shadow-lg transition-all">
                    <svg x-show="muted" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 9.75 19.5 12m0 0 2.25 2.25M19.5 12l2.25-2.25M19.5 12l-2.25 2.25m-10.5-6 4.72-4.72a.75.75 0 0 1 1.28.53v15.88a.75.75 0 0 1-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.009 9.009 0 0 1 2.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75Z" />
                    </svg>
                    <svg x-show="!muted" x-cloak class="w-5 h-5 text-emerald-300" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.114 5.636a9 9 0 0 1 0 12.728M16.463 8.288a5.25 5.25 0 0 1 0 7.424M6.75 8.25l4.72-4.72a.75.75 0 0 1 1.28.53v15.88a.75.75 0 0 1-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.009 9.009 0 0 1 2.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75Z" />
                    </svg>
                </span>
            </div>
        </div>
    </section>
@endif
