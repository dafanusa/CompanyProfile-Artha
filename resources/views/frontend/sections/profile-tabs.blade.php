@php
    $legalLabel = $isEn ? 'Legal' : 'Legalitas';
    $tabLabels = [];
    foreach ($profileTabs as $tab) {
        $tabLabels[$tab->slug] = ab_tr($tab->tab_label);
        if ($tab->slug === 'struktur' && $legalities) {
            $tabLabels['legalitas'] = $legalLabel;
        }
    }
    if ($legalities) {
        $tabLabels['legalitas'] ??= $legalLabel;
    }
    $firstTabSlug = $legalities && request('tab') === 'legalitas' ? 'legalitas' : array_key_first($tabLabels);
@endphp

@if($tabLabels)

@push('styles')
    <style>
        #profil-perusahaan .ab-profile-tabs {
            display: grid;
            grid-auto-flow: column;
            grid-auto-columns: minmax(0, 1fr);
            width: min(100%, 42rem);
            gap: .5rem;
            padding: .5rem;
        }
        #profil-perusahaan .ab-profile-tabs button {
            min-width: 0;
            min-height: 44px;
            padding: .75rem .375rem;
            line-height: 1.3;
            overflow-wrap: anywhere;
        }
        @media (max-width: 639px) {
            #profil-perusahaan .ab-profile-tabs {
                grid-auto-flow: row;
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
    </style>
@endpush

<section id="profil-perusahaan" class="py-16 sm:py-20 bg-[#F8FAFC] border-t border-slate-200" x-data="{ activeTab: @js($firstTabSlug) }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-8">
            <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-xs uppercase tracking-widest font-bold text-emerald-700">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                {{ __('ui.sections.company_profile') }}
            </span>
            <h2 class="mt-3 text-3xl sm:text-4xl font-extrabold tracking-tight text-[#0B1526]">
                {{ __('ui.sections.profile_tabs_title') }}
            </h2>
        </div>

        <div class="flex justify-center mb-10">
            <div class="ab-profile-tabs rounded-2xl bg-white border-2 border-emerald-200/80 shadow-lg shadow-emerald-950/5"
                 role="group" aria-label="{{ __('ui.sections.company_profile') }}">
                @foreach($tabLabels as $slug => $label)
                    <button type="button"
                            aria-controls="profile-panel-{{ $slug }}"
                            :aria-pressed="activeTab === @js($slug)"
                            @click="activeTab = @js($slug)"
                            :class="activeTab === @js($slug)
                                ? 'bg-gradient-to-r from-emerald-600 to-teal-600 text-white shadow-md shadow-emerald-600/30 border-transparent sm:scale-[1.02]'
                                : 'bg-slate-50/90 text-[#0B1526] border-slate-200/80 hover:border-emerald-300 hover:bg-emerald-50/70 hover:text-emerald-700'"
                            class="ab-touchable inline-flex items-center justify-center gap-1 sm:gap-2 rounded-xl border text-sm md:text-base font-extrabold tracking-tight transition-all duration-200 cursor-pointer">
                        @if($slug === 'legalitas')
                            <svg width="16" height="16" class="shrink-0" :class="activeTab === 'legalitas' ? 'text-emerald-100' : 'text-emerald-600'" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6Zm0 0v6h6M8 14l3 3 5-5"/>
                            </svg>
                        @elseif($slug === 'sejarah')
                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 shrink-0" :class="activeTab === @js($slug) ? 'text-emerald-100' : 'text-emerald-600'" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                        @elseif($slug === 'visi-misi')
                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 shrink-0" :class="activeTab === @js($slug) ? 'text-emerald-100' : 'text-emerald-600'" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                            </svg>
                        @else
                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 shrink-0" :class="activeTab === @js($slug) ? 'text-emerald-100' : 'text-emerald-600'" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                            </svg>
                        @endif
                        <span>{{ $label }}</span>
                    </button>
                @endforeach
            </div>
        </div>

        @foreach($profileTabs as $tab)
            <div id="profile-panel-{{ $tab->slug }}" x-show="activeTab === @js($tab->slug)"
                 x-cloak
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="rounded-2xl border border-slate-200 bg-[#F8FAFC] p-6 sm:p-10 shadow-sm">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
                    <!-- Left: Milestone, Narrative & Key Achievements -->
                    <div class="lg:col-span-5 space-y-5">
                        <div class="flex flex-wrap items-baseline gap-3">
                            @if($tab->highlight_metric)
                                <span class="text-3xl sm:text-4xl font-extrabold tracking-tight text-emerald-600">
                                    {{ ab_tr($tab->highlight_metric) }}
                                </span>
                            @endif
                            @if($tab->highlight_subtitle)
                                <span class="text-xs uppercase tracking-widest font-bold text-slate-500">
                                    {{ ab_tr($tab->highlight_subtitle) }}
                                </span>
                            @endif
                        </div>

                        <h3 class="text-2xl font-extrabold tracking-tight text-slate-900 leading-snug">
                            {{ ab_tr($tab->title) }}
                        </h3>

                        <div class="text-slate-600 text-sm sm:text-base leading-relaxed space-y-3">
                            @foreach(preg_split('/\r\n\r\n|\n\n/', trim(ab_tr($tab->narrative))) as $paragraph)
                                <p>{{ $paragraph }}</p>
                            @endforeach
                        </div>

                        @if(is_array($tab->achievements) && count($tab->achievements) > 0)
                            @php
                                $listHeading = match ($tab->slug) {
                                    'visi-misi' => __('ui.sections.our_core_missions'),
                                    'struktur' => __('ui.sections.org_command_lines'),
                                    default => __('ui.sections.key_achievements'),
                                };
                            @endphp
                            <div class="pt-2">
                                <h4 class="text-xs uppercase tracking-widest font-bold text-slate-900 mb-3.5">{{ $listHeading }}</h4>
                                <ul class="space-y-2.5">
                                    @foreach($tab->achievements as $achievement)
                                        <li class="flex items-start gap-3 text-sm text-slate-700">
                                            <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5">
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                                </svg>
                                            </span>
                                            <span>{{ ab_tr($achievement) }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>

                    <!-- Right: Media Frame & Quote Caption -->
                    <div class="lg:col-span-7">
                        <div class="rounded-2xl overflow-hidden border border-slate-200 bg-white shadow-md">
                            @if($tab->media_type === 'video' && $tab->video_url)
                                <div class="aspect-video bg-[#0B1526]">
                                    <iframe src="{{ $tab->video_url }}" class="w-full h-full" allowfullscreen></iframe>
                                </div>
                            @else
                                @if($tab->slug === 'struktur')
                                    <div class="h-[340px] sm:h-[440px] lg:h-[520px] bg-white p-2 sm:p-3 overflow-hidden flex items-center justify-center">
                                        <img src="{{ asset($tab->media_path ?: 'images/profile/struktur-tim.svg') }}"
                                             alt="{{ ab_tr($tab->title) }}"
                                             class="w-full h-full object-contain rounded-xl">
                                    </div>
                                @else
                                    <div class="h-[340px] sm:h-[440px] lg:h-[520px] bg-[#0B1526] overflow-hidden">
                                        <img src="{{ asset($tab->media_path ?: 'images/profile/sejarah-workshop.svg') }}"
                                             alt="{{ ab_tr($tab->title) }}"
                                             class="w-full h-full object-cover">
                                    </div>
                                @endif
                            @endif

                            @if($tab->quote_caption)
                                <div class="p-4 sm:p-5 bg-[#0B1526] text-slate-200 border-t border-slate-800">
                                    <p class="text-xs sm:text-sm italic leading-relaxed">{{ ab_tr($tab->quote_caption) }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        @if($legalities)
            @include('frontend.sections.profile-legalities')
        @endif

        @if(request()->routeIs('home'))
            <div class="mt-8 flex justify-end">
                <a href="{{ route('profile.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-emerald-700 hover:text-emerald-800">
                    <span>Lihat Halaman Profile Perusahaan, Legalitas & Tim Lengkap</span>
                    <span aria-hidden="true">→</span>
                </a>
            </div>
        @endif
    </div>
</section>
@endif
