@props([
    'variant' => 'dark', // 'dark' (footer) | 'light' (contact card) | 'topbar' (utility header bar)
    'settings' => [],
])

@php
    $site = !empty($settings) ? $settings : ($siteSettings ?? []);
    $igUrl = $site['social_instagram_url'] ?? 'https://www.instagram.com/arthabuanaprimacoal?fqnt=MTVxa21tbWl4dnkwdw==';
    $liUrl = $site['social_linkedin_url'] ?? 'https://www.linkedin.com/company/pt-artha-buana-primacoal/';
    $fbUrl = $site['social_facebook_url'] ?? 'https://www.facebook.com/share/19vWwTPpKY/';

    $socials = array_filter([
        [
            'name' => 'Instagram',
            'url' => $igUrl,
            'hoverBg' => ($variant === 'dark' || $variant === 'topbar') ? 'hover:bg-gradient-to-tr hover:from-amber-500 hover:via-rose-500 hover:to-purple-600 hover:border-rose-400/50' : 'hover:border-rose-400 hover:bg-rose-50/70 hover:text-rose-700',
            'iconHover' => ($variant === 'dark' || $variant === 'topbar') ? '' : 'group-hover:bg-gradient-to-tr group-hover:from-amber-500 group-hover:via-rose-500 group-hover:to-purple-600 group-hover:text-white',
            'key' => 'ig',
        ],
        [
            'name' => 'LinkedIn',
            'url' => $liUrl,
            'hoverBg' => ($variant === 'dark' || $variant === 'topbar') ? 'hover:bg-[#0A66C2] hover:border-[#388FE8]' : 'hover:border-[#0A66C2]/60 hover:bg-sky-50 hover:text-[#0A66C2]',
            'iconHover' => ($variant === 'dark' || $variant === 'topbar') ? '' : 'group-hover:bg-[#0A66C2] group-hover:text-white',
            'key' => 'li',
        ],
        [
            'name' => 'Facebook',
            'url' => $fbUrl,
            'hoverBg' => ($variant === 'dark' || $variant === 'topbar') ? 'hover:bg-[#1877F2] hover:border-[#4592F5]' : 'hover:border-[#1877F2]/60 hover:bg-blue-50 hover:text-[#1877F2]',
            'iconHover' => ($variant === 'dark' || $variant === 'topbar') ? '' : 'group-hover:bg-[#1877F2] group-hover:text-white',
            'key' => 'fb',
        ],
    ], fn ($item) => !empty($item['url']));
@endphp

@if(!empty($socials))
    @if($variant === 'topbar')
        <div class="inline-flex items-center gap-1.5">
            @foreach($socials as $soc)
                <a href="{{ $soc['url'] }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   aria-label="{{ $soc['name'] }} PT Artha Buana Primacoal"
                   title="{{ $soc['name'] }}"
                   class="ab-touchable w-7 h-7 rounded-lg bg-white/10 border border-white/15 text-slate-200 hover:text-white flex items-center justify-center transition-all duration-200 hover:-translate-y-0.5 {{ $soc['hoverBg'] }}">
                    @if($soc['key'] === 'ig')
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="2.5" y="2.5" width="19" height="19" rx="5.5" />
                            <circle cx="12" cy="12" r="4.2" />
                            <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none" />
                        </svg>
                    @elseif($soc['key'] === 'li')
                        <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M19 3A2 2 0 0 1 21 5v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77Z" />
                        </svg>
                    @else
                        <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5Z" />
                        </svg>
                    @endif
                </a>
            @endforeach
        </div>
    @elseif($variant === 'dark')
        <div class="pt-2">
            <span class="block text-[11px] font-bold uppercase tracking-widest text-emerald-400 mb-2.5">{{ __('ui.sections.follow_us') }}</span>
            <div class="flex items-center gap-2.5">
                @foreach($socials as $soc)
                    <a href="{{ $soc['url'] }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       aria-label="{{ $soc['name'] }} PT Artha Buana Primacoal"
                       title="{{ $soc['name'] }}"
                       class="ab-touchable ab-touch-btn w-10 h-10 rounded-xl bg-white/10 border border-white/15 text-slate-200 hover:text-white flex items-center justify-center shadow-sm hover:-translate-y-0.5 transition-all duration-200 {{ $soc['hoverBg'] }}">
                        @if($soc['key'] === 'ig')
                            <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="2.5" y="2.5" width="19" height="19" rx="5.5" />
                                <circle cx="12" cy="12" r="4.2" />
                                <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none" />
                            </svg>
                        @elseif($soc['key'] === 'li')
                            <svg class="w-4.5 h-4.5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M19 3A2 2 0 0 1 21 5v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77Z" />
                            </svg>
                        @else
                            <svg class="w-4.5 h-4.5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5Z" />
                            </svg>
                        @endif
                    </a>
                @endforeach
            </div>
        </div>
    @else
        <div class="pt-3 border-t border-slate-100">
            <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-2.5">{{ __('ui.sections.follow_us') }}</span>
            <div class="grid grid-cols-3 gap-2.5">
                @foreach($socials as $soc)
                    <a href="{{ $soc['url'] }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="ab-touchable ab-touch-btn group flex items-center justify-center gap-2 px-3 py-2.5 rounded-xl bg-[#F8FAFC] border border-slate-200 text-xs font-bold text-[#0B1526] hover:-translate-y-0.5 hover:shadow-sm transition-all duration-200 {{ $soc['hoverBg'] }}">
                        <span class="w-6 h-6 rounded-lg bg-[#0B1526] text-emerald-400 flex items-center justify-center shrink-0 transition-colors duration-200 {{ $soc['iconHover'] }}">
                            @if($soc['key'] === 'ig')
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="2.5" y="2.5" width="19" height="19" rx="5.5" />
                                    <circle cx="12" cy="12" r="4.2" />
                                    <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none" />
                                </svg>
                            @elseif($soc['key'] === 'li')
                                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M19 3A2 2 0 0 1 21 5v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77Z" />
                                </svg>
                            @else
                                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5Z" />
                                </svg>
                            @endif
                        </span>
                        <span class="truncate">{{ $soc['name'] }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
@endif
