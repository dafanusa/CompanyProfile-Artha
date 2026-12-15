@extends('layouts.app')

@section('title', __('ui.sections.insights') . ' — ' . ($siteSettings['company_name'] ?? 'PT Artha Buana Primacoal'))

@section('content')
    <!-- Cinematic Articles Page Header with Field Briefing Photo Background -->
    <section class="relative bg-[#0B1526] text-white pt-14 pb-24 sm:pt-20 sm:pb-28 border-b border-slate-800 overflow-hidden">
        <!-- Briefing Photo + Directional Scrim -->
        <div class="absolute inset-0">
            <img src="{{ asset('images/articles/articles-hero-bg.jpg') }}"
                 alt="{{ __('ui.sections.insights_page_title') }}"
                 class="w-full h-full object-cover object-[center_45%] opacity-85">
            <div class="absolute inset-0 bg-gradient-to-r from-[#0B1526]/95 via-[#0B1526]/75 lg:via-[#0B1526]/58 to-[#0B1526]/25"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-[#0B1526] via-[#0B1526]/35 to-[#0B1526]/45"></div>
            <div class="pointer-events-none absolute -top-20 right-0 w-96 h-96 rounded-full bg-emerald-500/15 blur-3xl"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="ab-hero-item inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 border border-white/15 backdrop-blur-md text-xs text-slate-200 mb-6" style="--ab-delay: 20ms;">
                <a href="{{ route('home') }}" class="hover:text-emerald-300 transition-colors">{{ __('ui.nav.home') }}</a>
                <span class="text-slate-400">/</span>
                <span class="text-emerald-300 font-bold">{{ __('ui.nav.articles') }}</span>
            </nav>

            <div class="max-w-2xl">
                <span class="ab-hero-item inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-emerald-500/20 border border-emerald-400/35 backdrop-blur-sm text-[11px] uppercase tracking-widest font-extrabold text-emerald-300" style="--ab-delay: 70ms;">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    {{ __('ui.sections.insights') }}
                </span>

                <h1 class="ab-hero-item mt-4 text-3xl sm:text-5xl font-extrabold tracking-tight text-white drop-shadow-sm" style="--ab-delay: 130ms;">
                    {{ __('ui.sections.insights_page_title') }}
                </h1>

                <p class="ab-hero-item mt-4 text-sm sm:text-base text-slate-200/95 max-w-xl leading-relaxed" style="--ab-delay: 190ms;">
                    {{ __('ui.sections.insights_page_subtitle') }}
                </p>
            </div>
        </div>
    </section>

    <section class="pb-16 bg-white">
        <!-- Overlapping White Filter & Search -->
        <div class="relative z-20 -mt-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-10">
            <div class="rounded-2xl bg-white border border-slate-200 p-4 sm:p-5 shadow-xl shadow-slate-900/5 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('articles.index') }}"
                       class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold border {{ empty($categorySlug) ? 'bg-[#0B1526] text-white border-[#0B1526]' : 'bg-slate-100 text-slate-700 border-slate-200 hover:bg-slate-200' }}">
                        {{ __('ui.labels.all') }}
                    </a>
                    @foreach($categories as $cat)
                        <a href="{{ route('articles.index', ['kategori' => $cat->slug, 'q' => $search]) }}"
                           class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold border {{ $categorySlug === $cat->slug ? 'bg-[#0B1526] text-white border-[#0B1526]' : 'bg-slate-100 text-slate-700 border-slate-200 hover:bg-slate-200' }}">
                            {{ ab_tr($cat->name) }} ({{ $cat->articles_count }})
                        </a>
                    @endforeach
                </div>

                <form action="{{ route('articles.index') }}" method="GET" class="flex items-center gap-2">
                    @if($categorySlug)
                        <input type="hidden" name="kategori" value="{{ $categorySlug }}">
                    @endif
                    <input type="text"
                           name="q"
                           value="{{ $search }}"
                           placeholder="{{ __('ui.labels.search_articles_placeholder') }}"
                           class="px-4 py-2 rounded-xl border border-slate-300 bg-[#F8FAFC] text-sm focus:outline-none focus:bg-white focus:ring-2 focus:ring-emerald-500">
                    <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold cursor-pointer">
                        {{ __('ui.buttons.search') }}
                    </button>
                </form>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                @forelse($articles as $article)
                    <article class="group rounded-2xl bg-white border border-slate-200 overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col">
                        <div class="relative h-48 bg-[#0B1526] overflow-hidden">
                            <img src="{{ asset($article->featured_image ?: 'images/articles/asme-welding-ndt.svg') }}"
                                 alt="{{ ab_tr($article->title) }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <span class="absolute top-3 left-3 px-2.5 py-1 rounded-lg bg-[#0B1526]/90 text-white text-[10px] font-bold uppercase tracking-wider">
                                {{ ab_tr($article->category->name ?? 'Artikel') }}
                            </span>
                        </div>
                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div>
                                <div class="text-xs text-slate-500 font-medium">
                                    {{ optional($article->published_at)->translatedFormat('d M Y') }} • {{ $article->reading_time_minutes }} {{ __('ui.labels.min_read') }}
                                </div>
                                <h2 class="mt-2 text-lg font-extrabold text-slate-900 group-hover:text-emerald-600 transition-colors line-clamp-2">
                                    <a href="{{ route('articles.show', $article) }}">{{ ab_tr($article->title) }}</a>
                                </h2>
                                <p class="mt-2 text-sm text-slate-600 line-clamp-3">{{ \Illuminate\Support\Str::limit(strip_tags(ab_tr($article->content)), 160) }}</p>
                            </div>
                            <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                                <span class="font-semibold text-slate-700">{{ $article->author_name }}</span>
                                <a href="{{ route('articles.show', $article) }}" class="font-bold text-emerald-600 hover:text-emerald-700">{{ __('ui.buttons.read') }} →</a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-2xl bg-white border border-slate-200 p-10 text-center text-slate-600">
                        {{ __('ui.labels.no_articles') }}
                    </div>
                @endforelse
            </div>

            <div class="mt-10">
                {{ $articles->links() }}
            </div>
        </div>
    </section>

    @include('frontend.sections.menu-video-banner')
@endsection
