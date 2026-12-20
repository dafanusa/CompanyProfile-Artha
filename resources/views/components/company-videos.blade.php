@props(['primary' => null, 'poster' => null])

@php
    $clips = array_filter([
        'first' => ab_video_url($primary ?: 'videos/video artha.mp4'),
        'second' => ab_video_url('videos/Video Artha 2.mp4'),
    ]);
@endphp

@if($clips || $poster)
    <div data-company-videos {{ $attributes }}>
        @foreach($clips as $key => $url)
            <video @if($poster) id="{{ $key === 'first' ? 'ab-hero-video' : 'ab-hero-video-next' }}" @endif
                   @if($key === 'first') data-cut-at="35" @endif
                   src="{{ $url }}" muted playsinline preload="{{ $poster ? 'auto' : 'none' }}"
                   aria-hidden="true" class="absolute inset-0 w-full h-full object-cover object-center"></video>
        @endforeach

        @if($poster)
            <div id="ab-hero-photo" aria-hidden="true" class="absolute inset-0 pointer-events-none">
                <img src="{{ $poster }}" alt="" width="1600" height="900" fetchpriority="high"
                     class="w-full h-full object-cover object-center">
            </div>
        @endif
        {{ $slot }}
    </div>
@endif

@pushOnce('styles')
    <style>
        [data-company-videos] video { opacity: 0; }
        [data-company-videos] video.is-playing { opacity: 1; }
        [data-video-sound][aria-pressed="true"] .sound-off,
        [data-video-sound][aria-pressed="false"] .sound-on { display: none; }
    </style>
@endPushOnce

@pushOnce('scripts')
    <script>
        document.querySelectorAll('[data-company-videos]').forEach(player => {
            const videos = [...player.querySelectorAll('video')];
            if (!videos.length) return;

            const photo = player.querySelector('#ab-hero-photo');
            const image = photo?.querySelector('img');
            const sound = player.querySelector('[data-video-sound]');
            const firstVideo = player.querySelector('[data-cut-at]');
            const playable = video => !video.error;
            let current = photo ? null : videos.find(playable);
            let inView = !('IntersectionObserver' in window);
            let timer;

            function advance() {
                current?.pause();
                const next = videos.slice(videos.indexOf(current) + 1).find(playable);
                // Only the homepage returns to a photo between cycles.
                current = next ?? (photo ? null : videos.find(playable));
                if (current) {
                    current.currentTime = 0;
                } else {
                    photo?.classList.remove('is-hidden');
                }
                syncPlayback();
            }

            function setMuted(muted) {
                videos.forEach(video => video.muted = muted);
                sound?.setAttribute('aria-pressed', String(!muted));
            }

            function syncPlayback() {
                clearTimeout(timer);
                if (!inView || document.hidden) {
                    current?.pause();
                    return;
                }
                if (!current) {
                    if (image?.complete && videos.some(playable)) {
                        timer = setTimeout(advance, image.naturalWidth ? 4000 : 0);
                    }
                    return;
                }

                const video = current;
                if (!video.paused) {
                    checkCut();
                    return;
                }
                video.play().catch(error => {
                    if (video !== current || error.name === 'AbortError') return;
                    if (error.name === 'NotAllowedError' && !video.muted) {
                        // Some browsers require a fresh user gesture for audio on the next clip.
                        setMuted(true);
                        syncPlayback();
                    } else if (video.error) {
                        advance();
                    }
                });
            }

            function checkCut() {
                if (!firstVideo || current !== firstVideo || firstVideo.paused) return;
                clearTimeout(timer);
                const remaining = Number(firstVideo.dataset.cutAt) - firstVideo.currentTime;
                if (remaining <= 0) {
                    advance();
                } else if (remaining < 1) {
                    timer = setTimeout(checkCut, Math.max(16, remaining * 1000 / firstVideo.playbackRate));
                }
            }

            setMuted(true);
            sound?.addEventListener('click', () => {
                setMuted(!videos[0].muted);
                syncPlayback();
            });
            firstVideo?.addEventListener('timeupdate', checkCut);
            videos.forEach(video => {
                video.addEventListener('playing', () => {
                    if (current !== video) return;
                    // Keep the previous frame visible until the next clip starts.
                    videos.forEach(clip => clip.classList.toggle('is-playing', clip === video));
                    photo?.classList.add('is-hidden');
                    checkCut();
                });
                const finish = () => {
                    if (current === video) advance();
                };
                video.addEventListener('ended', finish);
                video.addEventListener('error', finish);
            });
            image?.addEventListener('load', syncPlayback, { once: true });
            image?.addEventListener('error', syncPlayback, { once: true });
            document.addEventListener('visibilitychange', syncPlayback);
            window.addEventListener('pageshow', syncPlayback);

            if ('IntersectionObserver' in window) {
                if (!photo) {
                    const preload = new IntersectionObserver(([entry]) => {
                        if (!entry.isIntersecting) return;
                        videos.forEach(video => video.preload = 'auto');
                        preload.disconnect();
                    }, { rootMargin: '400px 0px' });
                    preload.observe(player);
                }
                const observer = new IntersectionObserver(([entry]) => {
                    inView = entry.isIntersecting;
                    syncPlayback();
                });
                observer.observe(player);
            } else {
                syncPlayback();
            }
        });
    </script>
@endPushOnce
