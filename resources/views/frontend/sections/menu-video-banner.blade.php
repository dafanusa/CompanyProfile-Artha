<x-company-videos :primary="$settings['company_video_path'] ?? $siteSettings['company_video_path'] ?? null"
                  class="relative w-full h-[220px] sm:h-[320px] md:h-[400px] lg:h-[480px] xl:h-[540px] 2xl:h-[600px] bg-[#0B1526] overflow-hidden border-b border-slate-200/80">
    <button type="button" data-video-sound aria-pressed="false"
            aria-label="{{ app()->getLocale() === 'en' ? 'Video sound' : 'Suara video' }}"
            class="absolute inset-0 w-full h-full cursor-pointer select-none">
        <span class="absolute left-4 sm:left-8 lg:left-12 top-1/2 -translate-y-1/2 z-10">
            <span class="w-11 h-11 sm:w-12 sm:h-12 rounded-full bg-black/45 hover:bg-black/65 border border-white/30 backdrop-blur-xs flex items-center justify-center text-white shadow-lg transition-all">
                <svg class="sound-off w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 9.75 19.5 12m0 0 2.25 2.25M19.5 12l2.25-2.25M19.5 12l-2.25 2.25m-10.5-6 4.72-4.72a.75.75 0 0 1 1.28.53v15.88a.75.75 0 0 1-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.009 9.009 0 0 1 2.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75Z" />
                </svg>
                <svg class="sound-on w-5 h-5 text-emerald-300" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.114 5.636a9 9 0 0 1 0 12.728M16.463 8.288a5.25 5.25 0 0 1 0 7.424M6.75 8.25l4.72-4.72a.75.75 0 0 1 1.28.53v15.88a.75.75 0 0 1-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.009 9.009 0 0 1 2.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75Z" />
                </svg>
            </span>
        </span>
    </button>
</x-company-videos>
