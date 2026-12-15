<!-- PREVIEW 3 ARTIKEL TERBARU + NEWSLETTER (PAL-STYLE CENTERED EDITORIAL GRID) -->
<section id="artikel" class="py-20 bg-[#F8FAFC] border-t border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Centered Section Header (Matching PAL Latest News Rhythm) -->
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-xs uppercase tracking-widest font-bold text-emerald-700">
                {{ __('ui.sections.insights') }}
            </span>
            <h2 class="mt-3 text-3xl sm:text-4xl lg:text-[42px] font-extrabold tracking-tight text-[#0B1526]">
                {{ __('ui.sections.insights_home_title') }}
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
            @foreach($latestArticles as $article)
                <article class="group rounded-2xl bg-white border border-slate-200 overflow-hidden shadow-sm hover:shadow-xl hover:border-emerald-300 hover:-translate-y-1 transition-all duration-300 flex flex-col">
                    <div class="relative aspect-[4/3] bg-[#0B1526] overflow-hidden">
                        <img src="{{ asset($article->featured_image ?: 'images/articles/asme-welding-ndt.svg') }}"
                             alt="{{ ab_tr($article->title) }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="p-6 flex-1 flex flex-col justify-between">
                        <div>
                            <div class="flex flex-wrap items-center gap-2 text-xs font-bold uppercase tracking-wider">
                                <span class="text-emerald-600">{{ ab_tr($article->category->name ?? 'Artikel') }}</span>
                                <span class="text-slate-300">•</span>
                                <span class="text-slate-500 font-semibold normal-case tracking-normal">{{ optional($article->published_at)->translatedFormat('d M Y') }}</span>
                            </div>
                            <h3 class="mt-2.5 text-lg sm:text-xl font-extrabold text-[#0B1526] group-hover:text-emerald-600 transition-colors leading-snug line-clamp-2">
                                <a href="{{ route('articles.show', $article) }}">{{ ab_tr($article->title) }}</a>
                            </h3>
                            <p class="mt-2 text-sm text-slate-600 line-clamp-2 leading-relaxed">{{ \Illuminate\Support\Str::limit(strip_tags(ab_tr($article->content)), 135) }}</p>
                        </div>
                        <div class="mt-5 pt-3.5 border-t border-slate-100 flex items-center justify-between text-xs">
                            <span class="font-semibold text-slate-500">{{ $article->reading_time_minutes }} {{ __('ui.labels.min_read') }}</span>
                            <a href="{{ route('articles.show', $article) }}" class="inline-flex items-center gap-1.5 font-extrabold text-emerald-600 hover:text-emerald-700">
                                <span>{{ __('ui.buttons.read') }}</span>
                                <span aria-hidden="true">→</span>
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <!-- Centered Read More CTA -->
        <div class="mt-10 text-center">
            <a href="{{ route('articles.index') }}"
               class="ab-touchable inline-flex items-center gap-2 px-7 py-3.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-extrabold shadow-md shadow-emerald-950/10 transition-all hover:-translate-y-0.5">
                <span>{{ __('ui.buttons.see_all_articles') }}</span>
                <span aria-hidden="true">→</span>
            </a>
        </div>
    </div>
</section>
