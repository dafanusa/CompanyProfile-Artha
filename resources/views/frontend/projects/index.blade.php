@extends('layouts.app')

@section('title', __('ui.nav.projects') . ' — ' . ($siteSettings['company_name'] ?? 'PT Artha Buana Primacoal'))

@section('content')
    @php
        $projectGalleriesJson = $projects->mapWithKeys(function ($project) {
            $images = $project->images->map(fn ($img) => [
                'url' => asset($img->image_path),
                'caption' => ab_tr($project->title),
            ])->values()->all();

            if (empty($images) && $project->featured_image) {
                $images = [[
                    'url' => asset($project->featured_image),
                    'caption' => ab_tr($project->title),
                ]];
            }

            return [
                $project->id => [
                    'title' => ab_tr($project->title),
                    'category' => ab_tr($project->category->name ?? ''),
                    'location' => ab_tr($project->location ?? ''),
                    'images' => $images,
                ],
            ];
        });
    @endphp

    <!-- Cinematic Projects Page Header with Aerial Photo Background -->
    <section class="relative bg-[#0B1526] text-white pt-14 pb-24 sm:pt-20 sm:pb-28 border-b border-slate-800 overflow-hidden">
        <!-- Aerial Photo + Directional Scrim -->
        <div class="absolute inset-0">
            <img src="{{ asset('images/projects/projects-hero-bg.jpg') }}"
                 alt="{{ __('ui.sections.portfolio_page_title') }}"
                 class="w-full h-full object-cover object-center opacity-85">
            <div class="absolute inset-0 bg-gradient-to-r from-[#0B1526]/95 via-[#0B1526]/75 lg:via-[#0B1526]/60 to-[#0B1526]/25"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-[#0B1526] via-[#0B1526]/35 to-[#0B1526]/45"></div>
            <div class="pointer-events-none absolute -top-20 right-0 w-96 h-96 rounded-full bg-emerald-500/15 blur-3xl"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="ab-hero-item inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 border border-white/15 backdrop-blur-md text-xs text-slate-200 mb-6" style="--ab-delay: 20ms;">
                <a href="{{ route('home') }}" class="hover:text-emerald-300 transition-colors">{{ __('ui.nav.home') }}</a>
                <span class="text-slate-400">/</span>
                <span class="text-emerald-300 font-bold">{{ __('ui.nav.projects') }}</span>
            </nav>

            <div class="max-w-2xl">
                <span class="ab-hero-item inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-emerald-500/20 border border-emerald-400/35 backdrop-blur-sm text-[11px] uppercase tracking-widest font-extrabold text-emerald-300" style="--ab-delay: 70ms;">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    {{ __('ui.sections.portfolio_page_eyebrow') }}
                </span>
                <h1 class="ab-hero-item mt-4 text-3xl sm:text-5xl font-extrabold tracking-tight text-white drop-shadow-sm" style="--ab-delay: 130ms;">
                    {{ __('ui.sections.portfolio_page_title') }}
                </h1>
                <p class="ab-hero-item mt-4 text-sm sm:text-base text-slate-200/95 max-w-xl leading-relaxed" style="--ab-delay: 190ms;">
                    {{ __('ui.sections.portfolio_page_subtitle') }}
                </p>
            </div>
        </div>
    </section>

    <section class="pb-16 bg-white"
             x-data="{
                galleries: @js($projectGalleriesJson),
                lightboxOpen: false,
                activeGallery: null,
                activeIndex: 0,
                openGallery(projectId, startIndex = 0) {
                    const gallery = this.galleries[projectId];
                    if (!gallery || !gallery.images.length) return;
                    this.activeGallery = gallery;
                    this.activeIndex = Math.min(startIndex, gallery.images.length - 1);
                    this.lightboxOpen = true;
                    document.body.classList.add('overflow-hidden');
                },
                closeGallery() {
                    this.lightboxOpen = false;
                    document.body.classList.remove('overflow-hidden');
                },
                nextPhoto() {
                    if (!this.activeGallery) return;
                    this.activeIndex = (this.activeIndex + 1) % this.activeGallery.images.length;
                },
                prevPhoto() {
                    if (!this.activeGallery) return;
                    const len = this.activeGallery.images.length;
                    this.activeIndex = (this.activeIndex - 1 + len) % len;
                }
             }"
             @keydown.window.escape="if (lightboxOpen) closeGallery()"
             @keydown.window.arrow-right="if (lightboxOpen) nextPhoto()"
             @keydown.window.arrow-left="if (lightboxOpen) prevPhoto()"
    >
        <!-- Overlapping White Filter Bar -->
        <div class="relative z-20 -mt-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-10">
            <div class="rounded-2xl bg-white border border-slate-200 p-4 sm:p-5 shadow-xl shadow-slate-900/5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('projects.index', array_filter(['status' => $status])) }}"
                       class="px-4 py-2 rounded-xl border text-xs sm:text-sm font-bold transition-all {{ empty($categorySlug) ? 'bg-[#0B1526] text-white border-[#0B1526]' : 'bg-slate-100 text-slate-700 border-slate-200 hover:bg-slate-200' }}">
                        {{ __('ui.labels.all_categories') }}
                    </a>
                    @foreach($categories as $cat)
                        <a href="{{ route('projects.index', array_filter(['kategori' => $cat->slug, 'status' => $status])) }}"
                           class="px-4 py-2 rounded-xl border text-xs sm:text-sm font-bold transition-all {{ $categorySlug === $cat->slug ? 'bg-[#0B1526] text-white border-[#0B1526]' : 'bg-slate-100 text-slate-700 border-slate-200 hover:bg-slate-200' }}">
                            {{ ab_tr($cat->name) }} ({{ $cat->projects_count }})
                        </a>
                    @endforeach
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    @php
                        $statusFilters = [
                            '' => [
                                'label' => __('ui.labels.filter_all'),
                                'active' => 'bg-blue-600 text-white border-blue-600 shadow-sm shadow-blue-600/25 ring-2 ring-blue-600/20',
                                'inactive' => 'bg-blue-50 text-blue-700 border-blue-200 hover:bg-blue-100',
                            ],
                            'ongoing' => [
                                'label' => __('ui.labels.filter_progress'),
                                'active' => 'bg-amber-400 text-[#0B1526] border-amber-400 shadow-sm shadow-amber-400/30 ring-2 ring-amber-400/25',
                                'inactive' => 'bg-amber-50 text-amber-700 border-amber-200 hover:bg-amber-100',
                            ],
                            'completed' => [
                                'label' => __('ui.labels.filter_completed'),
                                'active' => 'bg-emerald-600 text-white border-emerald-600 shadow-sm shadow-emerald-600/25 ring-2 ring-emerald-600/20',
                                'inactive' => 'bg-emerald-50 text-emerald-700 border-emerald-200 hover:bg-emerald-100',
                            ],
                        ];
                    @endphp
                    @foreach($statusFilters as $stVal => $stCfg)
                        <a href="{{ route('projects.index', array_filter(['kategori' => $categorySlug, 'status' => $stVal])) }}"
                           class="px-4 py-2 rounded-xl border text-xs font-extrabold transition-all {{ ($status ?? '') === $stVal ? $stCfg['active'] : $stCfg['inactive'] }}">
                            {{ $stCfg['label'] }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                @forelse($projects as $project)
                    @include('frontend.projects._card', ['project' => $project])
                @empty
                    <div class="col-span-full rounded-2xl border border-slate-200 bg-slate-50 p-10 text-center text-slate-600">
                        {{ __('ui.labels.no_projects') }}
                    </div>
                @endforelse
            </div>

            <div class="mt-10">{{ $projects->links() }}</div>
        </div>

        @include('frontend.projects._lightbox')
    </section>

    @include('frontend.sections.menu-video-banner')
@endsection
