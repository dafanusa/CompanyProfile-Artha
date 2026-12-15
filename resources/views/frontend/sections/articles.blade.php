<!-- 10. SECTION INSIGHTS & ARTIKEL (Layout Editorial) -->
<section id="artikel" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-10">
            <div>
                <span class="text-xs uppercase tracking-widest font-semibold text-emerald-600">INSIGHTS & ARTIKEL</span>
                <h2 class="mt-2 text-3xl sm:text-4xl font-extrabold tracking-tight text-slate-900">
                    Wawasan Teknik, Bisnis & K3L
                </h2>
            </div>

            <!-- Filter Kategori Artikel -->
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('home') }}#artikel"
                   class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold border transition-all {{ empty($activeArticleCategory) ? 'bg-[#0B1526] text-white border-[#0B1526]' : 'bg-slate-100 text-slate-700 border-slate-200 hover:bg-slate-200' }}">
                    Semua
                </a>
                @foreach($articleCategories as $cat)
                    <a href="{{ route('home', ['artikel_kategori' => $cat->slug]) }}#artikel"
                       class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold border transition-all {{ $activeArticleCategory === $cat->slug ? 'bg-[#0B1526] text-white border-[#0B1526]' : 'bg-slate-100 text-slate-700 border-slate-200 hover:bg-slate-200' }}">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>
        </div>

        <!-- 1 Kartu Artikel Utama (Featured) Ukuran Besar -->
        @if($featuredArticle && empty($activeArticleCategory))
            <article class="mb-12 rounded-2xl border border-slate-200 bg-[#F8FAFC] overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300">
                <div class="grid grid-cols-1 lg:grid-cols-12">
                    <div class="lg:col-span-6 relative min-h-[260px] lg:min-h-[360px] bg-[#0B1526] overflow-hidden">
                        <img src="{{ asset($featuredArticle->featured_image ?: 'images/articles/asme-welding-ndt.svg') }}"
                             alt="{{ ab_tr($featuredArticle->title) }}"
                             class="w-full h-full object-cover">
                        <span class="absolute top-4 left-4 px-3 py-1 rounded-full bg-emerald-600 text-white text-[11px] font-bold uppercase tracking-wider shadow">
                            Artikel Pilihan
                        </span>
                    </div>
                    <div class="lg:col-span-6 p-7 sm:p-10 flex flex-col justify-between">
                        <div>
                            <div class="flex flex-wrap items-center gap-3 text-xs text-slate-500 font-semibold">
                                <span class="px-2.5 py-1 rounded-lg bg-[#0B1526] text-white uppercase tracking-wider text-[10px]">
                                    {{ ab_tr($featuredArticle->category->name ?? 'Insight') }}
                                </span>
                                <span>{{ optional($featuredArticle->published_at)->translatedFormat('d M Y') }}</span>
                                <span>•</span>
                                <span>{{ $featuredArticle->reading_time_minutes }} menit baca</span>
                            </div>

                            <h3 class="mt-4 text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900 leading-snug">
                                <a href="{{ route('articles.show', $featuredArticle) }}" class="hover:text-emerald-600 transition-colors">
                                    {{ ab_tr($featuredArticle->title) }}
                                </a>
                            </h3>

                            <p class="mt-3.5 text-sm sm:text-base text-slate-600 leading-relaxed line-clamp-3">
                                {{ \Illuminate\Support\Str::limit(strip_tags(ab_tr($featuredArticle->content)), 200) }}
                            </p>
                        </div>

                        <div class="mt-6 pt-5 border-t border-slate-200 flex items-center justify-between gap-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-[#0B1526] text-emerald-400 font-extrabold text-xs flex items-center justify-center">
                                    {{ strtoupper(substr($featuredArticle->author_name, 0, 2)) }}
                                </div>
                                <div class="text-xs">
                                    <span class="block font-bold text-slate-900">{{ $featuredArticle->author_name }}</span>
                                    <span class="text-slate-500">Kontributor Teknis</span>
                                </div>
                            </div>

                            <a href="{{ route('articles.show', $featuredArticle) }}"
                               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold transition-colors">
                                <span>Baca</span>
                                <span aria-hidden="true">→</span>
                            </a>
                        </div>
                    </div>
                </div>
            </article>
        @endif

        <!-- 2 Kolom Utama: Kiri 8 Kolom Grid Artikel + Kanan 4 Kolom Sidebar -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Kiri: 8 Kolom Grid Artikel -->
            <div class="lg:col-span-8">
                @if($articles->count() > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        @foreach($articles as $article)
                            <article class="group rounded-2xl bg-white border border-slate-200 overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col">
                                <div class="relative h-48 bg-[#0B1526] overflow-hidden">
                                    <img src="{{ asset($article->featured_image ?: 'images/articles/stop-work-authority.svg') }}"
                                         alt="{{ ab_tr($article->title) }}"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-lg bg-[#0B1526]/90 text-white text-[10px] font-bold uppercase tracking-wider">
                                        {{ ab_tr($article->category->name ?? 'Artikel') }}
                                    </span>
                                </div>

                                <div class="p-5 flex-1 flex flex-col justify-between">
                                    <div>
                                        <div class="flex items-center gap-2 text-xs text-slate-500 font-medium">
                                            <span>{{ optional($article->published_at)->translatedFormat('d M Y') }}</span>
                                            <span>•</span>
                                            <span>{{ $article->reading_time_minutes }} mnt baca</span>
                                        </div>
                                        <h3 class="mt-2 text-base sm:text-lg font-extrabold text-slate-900 leading-snug group-hover:text-emerald-600 transition-colors line-clamp-2">
                                            <a href="{{ route('articles.show', $article) }}">{{ ab_tr($article->title) }}</a>
                                        </h3>
                                        <p class="mt-2 text-sm text-slate-600 line-clamp-2 leading-relaxed">
                                            {{ \Illuminate\Support\Str::limit(strip_tags(ab_tr($article->content)), 135) }}
                                        </p>
                                    </div>

                                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                                        <span class="font-semibold text-slate-700">{{ $article->author_name }}</span>
                                        <a href="{{ route('articles.show', $article) }}" class="font-bold text-emerald-600 hover:text-emerald-700">
                                            Baca →
                                        </a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div class="mt-8">
                        {{ $articles->fragment('artikel')->links() }}
                    </div>
                @else
                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-10 text-center">
                        <p class="text-sm font-semibold text-slate-600">Belum ada artikel pada kategori ini.</p>
                        <a href="{{ route('home') }}#artikel" class="inline-block mt-3 text-sm font-bold text-emerald-600 hover:underline">
                            Tampilkan semua artikel
                        </a>
                    </div>
                @endif
            </div>

            <!-- Kanan: 4 Kolom Sidebar -->
            <aside class="lg:col-span-4 space-y-6">
                <!-- Artikel Terbaru -->
                <div class="rounded-2xl border border-slate-200 bg-[#F8FAFC] p-6">
                    <h3 class="text-sm font-extrabold uppercase tracking-wider text-slate-900 mb-4">Artikel Terbaru</h3>
                    <div class="space-y-4">
                        @foreach($latestArticles as $latest)
                            <a href="{{ route('articles.show', $latest) }}" class="group flex items-start gap-3">
                                <img src="{{ asset($latest->featured_image ?: 'images/articles/asme-welding-ndt.svg') }}"
                                     alt="{{ $latest->title }}"
                                     class="w-16 h-14 rounded-xl object-cover shrink-0 border border-slate-200">
                                <div class="min-w-0">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-600">{{ $latest->category->name ?? '' }}</span>
                                    <h4 class="text-xs sm:text-sm font-bold text-slate-900 group-hover:text-emerald-600 transition-colors line-clamp-2 leading-snug">
                                        {{ $latest->title }}
                                    </h4>
                                    <span class="text-[11px] text-slate-500">{{ optional($latest->published_at)->translatedFormat('d M Y') }}</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- Kategori Terpopuler -->
                <div class="rounded-2xl border border-slate-200 bg-[#F8FAFC] p-6">
                    <h3 class="text-sm font-extrabold uppercase tracking-wider text-slate-900 mb-4">Kategori Terpopuler</h3>
                    <ul class="space-y-2.5">
                        @foreach($articleCategories as $cat)
                            <li>
                                <a href="{{ route('home', ['artikel_kategori' => $cat->slug]) }}#artikel"
                                   class="flex items-center justify-between px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 hover:border-emerald-400 text-sm font-semibold text-slate-700 hover:text-emerald-700 transition-all">
                                    <span>{{ $cat->name }}</span>
                                    <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-700 text-xs font-bold">
                                        {{ $cat->articles_count }}
                                    </span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Form Langganan Newsletter (Clean Light Card) -->
                <div class="rounded-2xl bg-emerald-50/70 border border-emerald-200 text-[#0B1526] p-6 shadow-sm">
                    <span class="text-[11px] font-bold uppercase tracking-widest text-emerald-700">BULETIN INFORMASI</span>
                    <h3 class="mt-1.5 text-lg font-extrabold text-[#0B1526]">Langganan Newsletter</h3>
                    <p class="mt-2 text-xs text-slate-600 leading-relaxed">
                        Dapatkan pembaruan proyek EPC, standar K3 terbaru, dan artikel teknis langsung ke email Anda.
                    </p>

                    @if(session('newsletter_success'))
                        <div class="mt-4 p-3 rounded-xl bg-emerald-100 border border-emerald-300 text-emerald-800 text-xs font-medium">
                            {{ session('newsletter_success') }}
                        </div>
                    @endif

                    @error('email')
                        <div class="mt-4 p-3 rounded-xl bg-rose-100 border border-rose-300 text-rose-800 text-xs font-medium">
                            {{ $message }}
                        </div>
                    @enderror

                    <form action="{{ route('newsletter.store') }}" method="POST" class="mt-4 space-y-3">
                        @csrf
                        <input type="email"
                               name="email"
                               required
                               placeholder="nama@perusahaan.co.id"
                               value="{{ old('email') }}"
                               class="w-full px-4 py-2.5 rounded-xl bg-white border border-slate-300 text-[#0B1526] placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                        <button type="submit"
                                class="w-full px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold transition-colors cursor-pointer">
                            Langganan Sekarang
                        </button>
                    </form>
                </div>
            </aside>
        </div>
    </div>
</section>
