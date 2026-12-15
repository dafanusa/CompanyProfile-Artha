@php
    $projectGalleriesJson = $projects->mapWithKeys(function ($project) {
        $images = $project->images->map(fn ($img) => [
            'url' => asset($img->image_path),
            'caption' => ab_tr($project->title),
        ])->values()->all();

        if (empty($images) && $project->featured_image) {
            $images = [[
                'url' => asset($project->featured_image),
                'caption' => $project->title,
            ]];
        }

        return [
            $project->id => [
                'title' => $project->title,
                'category' => $project->category->name ?? '',
                'location' => $project->location ?? '',
                'images' => $images,
            ],
        ];
    });
@endphp

<!-- 8. SECTION AKTIVITAS PROYEK / DOKUMENTASI LAPANGAN -->
<section id="aktivitas-proyek"
         class="py-20 bg-white"
         x-data="{
            activeCategory: 'all',
            galleries: @js($projectGalleriesJson),
            lightboxOpen: false,
            activeGallery: null,
            activeIndex: 0,
            openGallery(projectId) {
                const gallery = this.galleries[projectId];
                if (!gallery || !gallery.images.length) return;
                this.activeGallery = gallery;
                this.activeIndex = 0;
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
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-10">
            <div>
                <span class="text-xs uppercase tracking-widest font-semibold text-emerald-600">AKTIVITAS PROYEK & DOKUMENTASI LAPANGAN</span>
                <h2 class="mt-2 text-3xl sm:text-4xl font-extrabold tracking-tight text-slate-900">
                    Portofolio Eksekusi Lapangan
                </h2>
                <p class="mt-2.5 text-sm sm:text-base text-slate-600 max-w-2xl">
                    Rekam jejak pekerjaan konstruksi umum, proyek khusus, dan pemeliharaan fasilitas kawasan yang telah dan sedang kami tangani.
                </p>
            </div>

            <!-- Bar Filter Kategori Interaktif -->
            <div class="flex flex-wrap gap-2">
                <button type="button"
                        @click="activeCategory = 'all'"
                        :class="activeCategory === 'all' ? 'bg-[#0B1526] text-white border-[#0B1526]' : 'bg-slate-100 text-slate-700 border-slate-200 hover:bg-slate-200'"
                        class="px-4 py-2.5 rounded-xl border text-xs sm:text-sm font-bold transition-all cursor-pointer">
                    Semua
                </button>
                @foreach($projectCategories as $cat)
                    <button type="button"
                            @click="activeCategory = @js($cat->slug)"
                            :class="activeCategory === @js($cat->slug) ? 'bg-[#0B1526] text-white border-[#0B1526]' : 'bg-slate-100 text-slate-700 border-slate-200 hover:bg-slate-200'"
                            class="px-4 py-2.5 rounded-xl border text-xs sm:text-sm font-bold transition-all cursor-pointer">
                        {{ $cat->name }}
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Grid 3 Kolom Kartu Proyek -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
            @foreach($projects as $project)
                @php
                    $thumb = $project->featured_image ?: ($project->images->first()?->image_path ?? 'images/projects/gudang-baja-1.svg');
                    $photoCount = $project->images_count > 0 ? $project->images_count : ($project->featured_image ? 1 : 0);
                    $catSlug = $project->category->slug ?? '';
                @endphp
                <article
                    x-show="activeCategory === 'all' || activeCategory === @js($catSlug)"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                    class="group rounded-2xl bg-white border border-slate-200 overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col"
                >
                    <div class="relative h-56 bg-[#0B1526] overflow-hidden">
                        <img src="{{ asset($thumb) }}"
                             alt="{{ $project->title }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#0B1526]/80 via-transparent to-[#0B1526]/30"></div>

                        <!-- Badge Kategori Pojok Atas -->
                        <div class="absolute top-3 left-3 right-3 flex items-center justify-between gap-2">
                            <span class="px-3 py-1 rounded-lg bg-[#0B1526]/90 backdrop-blur-sm text-white text-[11px] font-bold tracking-wide">
                                {{ $project->category->name ?? 'Proyek EPC' }}
                            </span>
                            <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold uppercase tracking-wider {{ $project->status === 'ongoing' ? 'bg-emerald-500 text-[#0B1526]' : 'bg-emerald-500 text-white' }}">
                                {{ $project->status === 'ongoing' ? 'Berjalan' : 'Selesai' }}
                            </span>
                        </div>

                        <!-- Badge Jumlah Foto Pojok Bawah -->
                        <div class="absolute bottom-3 left-3 right-3 flex items-center justify-between text-xs text-white">
                            @if($project->location)
                                <span class="inline-flex items-center gap-1 text-[11px] font-medium text-slate-200">
                                    <svg class="w-3.5 h-3.5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                    </svg>
                                    {{ $project->location }}
                                </span>
                            @endif
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-black/65 backdrop-blur-sm text-white text-[11px] font-bold ml-auto">
                                <svg class="w-3.5 h-3.5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                                </svg>
                                {{ $photoCount }} Foto
                            </span>
                        </div>
                    </div>

                    <div class="p-6 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="text-lg font-extrabold text-slate-900 leading-snug group-hover:text-emerald-600 transition-colors">
                                <a href="{{ route('projects.show', $project) }}">{{ $project->title }}</a>
                            </h3>
                            <p class="mt-2.5 text-sm text-slate-600 leading-relaxed line-clamp-3">
                                {{ $project->short_description }}
                            </p>
                        </div>

                        <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
                            <button type="button"
                                    @click="openGallery({{ $project->id }})"
                                    class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white border border-emerald-200 hover:border-emerald-600 text-xs font-bold transition-all cursor-pointer">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3.75v4.5m0-4.5h4.5m-4.5 0L9 9M3.75 20.25v-4.5m0 4.5h4.5m-4.5 0L9 15M20.25 3.75h-4.5m4.5 0v4.5m0-4.5L15 9m5.25 11.25h-4.5m4.5 0v-4.5m0 4.5L15 15" />
                                </svg>
                                Lihat Gallery
                            </button>

                            <a href="{{ route('projects.show', $project) }}"
                               class="text-xs font-bold text-slate-600 hover:text-[#0B1526] transition-colors">
                                Detail Proyek →
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
        <div class="mt-10 text-center">
            <a href="{{ route('projects.index') }}"
               class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-[#0B1526] hover:bg-emerald-700 text-white text-sm font-bold shadow-sm transition-colors">
                <span>Jelajahi Seluruh Portofolio Proyek</span>
                <span aria-hidden="true">→</span>
            </a>
        </div>
    </div>

    <!-- Lightbox / Modal Galeri Foto -->
    <div x-show="lightboxOpen"
         x-cloak
         x-transition.opacity
         class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/90 backdrop-blur-sm p-4 sm:p-6">
        <div @click.outside="closeGallery()"
             class="relative w-full max-w-4xl rounded-2xl bg-[#132036] border border-slate-700 shadow-2xl overflow-hidden text-white">
            <!-- Header -->
            <div class="flex items-center justify-between gap-4 px-5 py-4 border-b border-slate-800">
                <div class="min-w-0">
                    <span class="text-[11px] font-bold uppercase tracking-widest text-emerald-400" x-text="activeGallery?.category"></span>
                    <h3 class="text-base sm:text-lg font-bold text-white truncate" x-text="activeGallery?.title"></h3>
                </div>
                <button type="button"
                        @click="closeGallery()"
                        class="p-2 rounded-xl bg-slate-800/80 hover:bg-slate-700 text-slate-300 hover:text-white transition-colors cursor-pointer"
                        aria-label="Tutup galeri">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Main Image -->
            <div class="relative bg-black aspect-[16/10] flex items-center justify-center">
                <template x-if="activeGallery && activeGallery.images.length">
                    <img :src="activeGallery.images[activeIndex].url"
                         :alt="activeGallery.images[activeIndex].caption"
                         class="w-full h-full object-contain">
                </template>

                <!-- Prev / Next Buttons -->
                <button type="button"
                        x-show="activeGallery && activeGallery.images.length > 1"
                        @click="prevPhoto()"
                        class="absolute left-3 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-black/60 hover:bg-emerald-600 text-white flex items-center justify-center transition-colors cursor-pointer"
                        aria-label="Foto sebelumnya">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                    </svg>
                </button>
                <button type="button"
                        x-show="activeGallery && activeGallery.images.length > 1"
                        @click="nextPhoto()"
                        class="absolute right-3 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-black/60 hover:bg-emerald-600 text-white flex items-center justify-center transition-colors cursor-pointer"
                        aria-label="Foto berikutnya">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                    </svg>
                </button>
            </div>

            <!-- Caption & Thumbnails -->
            <div class="p-4 sm:p-5 bg-[#0B1526] border-t border-slate-800 space-y-3">
                <div class="flex items-center justify-between gap-4 text-xs sm:text-sm">
                    <p class="text-slate-200 font-medium" x-text="activeGallery?.images[activeIndex]?.caption"></p>
                    <span class="shrink-0 text-emerald-400 font-bold"
                          x-text="activeGallery ? `${activeIndex + 1} / ${activeGallery.images.length}` : ''"></span>
                </div>
                <div class="flex items-center gap-2 overflow-x-auto pb-1" x-show="activeGallery && activeGallery.images.length > 1">
                    <template x-for="(img, idx) in (activeGallery?.images || [])" :key="idx">
                        <button type="button"
                                @click="activeIndex = idx"
                                :class="activeIndex === idx ? 'ring-2 ring-emerald-500 opacity-100' : 'opacity-55 hover:opacity-90'"
                                class="w-16 h-12 rounded-lg overflow-hidden shrink-0 transition-all cursor-pointer">
                            <img :src="img.url" :alt="img.caption" class="w-full h-full object-cover">
                        </button>
                    </template>
                </div>
            </div>
        </div>
    </div>
</section>
