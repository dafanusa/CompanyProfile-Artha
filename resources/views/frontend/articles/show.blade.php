@extends('layouts.app')

@section('title', ab_tr($article->title) . ' — ' . ($siteSettings['company_name'] ?? 'PT Artha Buana Primacoal'))
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags(ab_tr($article->content)), 160))

@section('content')
    <section class="bg-[#0B1526] text-white py-14 border-b border-slate-800">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-xs text-slate-400 mb-6">
                <a href="{{ route('home') }}" class="hover:text-emerald-400">{{ __('ui.nav.home') }}</a>
                <span>/</span>
                <a href="{{ route('articles.index') }}" class="hover:text-emerald-400">{{ __('ui.nav.articles') }}</a>
                <span>/</span>
                <span class="text-emerald-400 font-semibold">{{ ab_tr($article->category->name ?? 'Insight') }}</span>
            </nav>

            <span class="inline-block px-3 py-1 rounded-full bg-emerald-600 text-white text-[11px] font-bold uppercase tracking-wider mb-4">
                {{ ab_tr($article->category->name ?? 'Artikel') }}
            </span>

            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight leading-tight">
                {{ ab_tr($article->title) }}
            </h1>

            <div class="mt-5 flex flex-wrap items-center gap-4 text-xs sm:text-sm text-slate-300">
                <span class="font-bold text-white">{{ $article->author_name }}</span>
                <span>•</span>
                <span>{{ optional($article->published_at)->translatedFormat('d F Y') }}</span>
                <span>•</span>
                <span>{{ $article->reading_time_minutes }} {{ __('ui.labels.minutes_read') }}</span>
                <span>•</span>
                <span>{{ number_format($article->views_count) }} {{ __('ui.labels.readers') }}</span>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
                <article class="lg:col-span-8 space-y-8">
                    <div class="rounded-2xl overflow-hidden border border-slate-200 aspect-[16/9] bg-[#0B1526] shadow-md">
                        <img src="{{ asset($article->featured_image ?: 'images/articles/asme-welding-ndt.svg') }}"
                             alt="{{ ab_tr($article->title) }}"
                             class="w-full h-full object-cover">
                    </div>

                    <div class="text-slate-700 leading-relaxed space-y-5 text-base">
                        @foreach(preg_split('/\r\n\r\n|\n\n/', trim(ab_tr($article->content))) as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>

                    @if($relatedArticles->count() > 0)
                        <div class="pt-10 border-t border-slate-200">
                            <h2 class="text-xl font-extrabold text-slate-900 mb-5">{{ __('ui.labels.related_articles') }}</h2>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                                @foreach($relatedArticles as $rel)
                                    <a href="{{ route('articles.show', $rel) }}"
                                       class="group rounded-2xl border border-slate-200 p-4 hover:border-emerald-400 hover:shadow-md transition-all">
                                        <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-600">{{ ab_tr($rel->category->name ?? '') }}</span>
                                        <h3 class="mt-1.5 text-sm font-extrabold text-slate-900 group-hover:text-emerald-600 line-clamp-2">
                                            {{ ab_tr($rel->title) }}
                                        </h3>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </article>

                <aside class="lg:col-span-4 space-y-6">
                    <div class="rounded-2xl border border-slate-200 bg-[#F8FAFC] p-6">
                        <h3 class="text-sm font-extrabold uppercase tracking-wider text-slate-900 mb-4">{{ __('ui.labels.latest_articles') }}</h3>
                        <div class="space-y-4">
                            @foreach($latestArticles as $latest)
                                <a href="{{ route('articles.show', $latest) }}" class="group block pb-3 border-b border-slate-200 last:border-0 last:pb-0">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-600">{{ ab_tr($latest->category->name ?? '') }}</span>
                                    <h4 class="text-sm font-bold text-slate-900 group-hover:text-emerald-600 line-clamp-2">{{ ab_tr($latest->title) }}</h4>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-[#F8FAFC] p-6">
                        <h3 class="text-sm font-extrabold uppercase tracking-wider text-slate-900 mb-4">{{ __('ui.labels.categories') }}</h3>
                        <div class="space-y-2">
                            @foreach($categories as $cat)
                                <a href="{{ route('articles.index', ['kategori' => $cat->slug]) }}"
                                   class="flex items-center justify-between px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-sm font-semibold text-slate-700 hover:border-emerald-400">
                                    <span>{{ ab_tr($cat->name) }}</span>
                                    <span class="text-xs font-bold text-slate-500">{{ $cat->articles_count }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection
