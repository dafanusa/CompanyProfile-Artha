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
    <script src="{{ asset('js/company-videos.js') }}?v={{ filemtime(public_path('js/company-videos.js')) }}"></script>
@endPushOnce
