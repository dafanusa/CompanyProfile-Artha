@extends('layouts.app')

@section('title', __('ui.nav.equipment') . ' — ' . ($siteSettings['company_name'] ?? 'PT Artha Buana Primacoal'))

@section('content')
    <!-- Cinematic Equipment Page Header with Machinery Photo Background -->
    <section class="relative bg-[#0B1526] text-white pt-14 pb-24 sm:pt-20 sm:pb-28 border-b border-slate-800 overflow-hidden">
        <!-- Machinery Photo + Directional Scrim -->
        <div class="absolute inset-0">
            <img src="{{ asset('images/equipments/equipments-hero-bg.jpg') }}"
                 alt="{{ __('ui.sections.equipment_title') }}"
                 class="w-full h-full object-cover object-center opacity-85">
            <div class="absolute inset-0 bg-gradient-to-r from-[#0B1526]/95 via-[#0B1526]/75 lg:via-[#0B1526]/58 to-[#0B1526]/25"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-[#0B1526] via-[#0B1526]/35 to-[#0B1526]/45"></div>
            <div class="pointer-events-none absolute -top-20 right-0 w-96 h-96 rounded-full bg-emerald-500/15 blur-3xl"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="ab-hero-item inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 border border-white/15 backdrop-blur-md text-xs text-slate-200 mb-6" style="--ab-delay: 20ms;">
                <a href="{{ route('home') }}" class="hover:text-emerald-300 transition-colors">{{ __('ui.nav.home') }}</a>
                <span class="text-slate-400">/</span>
                <span class="text-emerald-300 font-bold">{{ __('ui.nav.equipment') }}</span>
            </nav>

            <div class="max-w-2xl">
                <span class="ab-hero-item inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-emerald-500/20 border border-emerald-400/35 backdrop-blur-sm text-[11px] uppercase tracking-widest font-extrabold text-emerald-300" style="--ab-delay: 70ms;">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    {{ __('ui.sections.equipment_eyebrow') }}
                </span>

                <h1 class="ab-hero-item mt-4 text-3xl sm:text-5xl font-extrabold tracking-tight text-white drop-shadow-sm" style="--ab-delay: 130ms;">
                    {{ __('ui.sections.equipment_title') }}
                </h1>

                <p class="ab-hero-item mt-4 text-sm sm:text-base text-slate-200/95 max-w-xl leading-relaxed" style="--ab-delay: 190ms;">
                    {{ __('ui.sections.equipment_subtitle') }}
                </p>
            </div>
        </div>
    </section>

    <!-- Overlapping White Filter Bar -->
    <div class="relative z-10 -mt-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rounded-2xl bg-white border border-slate-200 p-4 sm:p-5 shadow-xl flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('equipments.index') }}"
                   class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold border transition-all {{ empty($activeCategory) ? 'bg-[#0B1526] text-white border-[#0B1526]' : 'bg-slate-100 text-slate-700 border-slate-200 hover:bg-slate-200' }}">
                    {{ __('ui.labels.all_categories') }}
                </a>
                @foreach($categories as $cat)
                    <a href="{{ route('equipments.index', ['kategori' => $cat]) }}"
                       class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold border transition-all {{ $activeCategory === $cat ? 'bg-[#0B1526] text-white border-[#0B1526]' : 'bg-slate-100 text-slate-700 border-slate-200 hover:bg-slate-200' }}">
                        {{ ab_tr($cat) }}
                    </a>
                @endforeach
            </div>

            <a href="{{ route('contact.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition-colors">
                <span>{{ __('ui.buttons.check_mobilization') }}</span>
                <span aria-hidden="true">→</span>
            </a>
        </div>
    </div>

    <!-- Equipment Catalog Grid -->
    @php
        $equipmentGalleries = $equipments->mapWithKeys(fn ($eq) => [
            $eq->id => [
                'title' => ab_tr($eq->name),
                'category' => ab_tr($eq->category),
                'images' => $eq->images->map(fn ($image) => ['url' => asset($image->image_path), 'caption' => ab_tr($eq->name)])->values()->all(),
            ],
        ])->all();
    @endphp
    <section class="py-16 bg-white" x-data="{
        galleries: @js($equipmentGalleries),
        activeGallery: null,
        activeIndex: 0,
        openGallery(id) {
            this.activeGallery = this.galleries[id];
            if (!this.activeGallery || !this.activeGallery.images.length) return;
            this.activeIndex = 0;
            document.body.classList.add('overflow-hidden');
        },
        closeGallery() {
            this.activeGallery = null;
            document.body.classList.remove('overflow-hidden');
        },
        nextPhoto() { this.activeIndex = (this.activeIndex + 1) % this.activeGallery.images.length; },
        prevPhoto() { this.activeIndex = (this.activeIndex - 1 + this.activeGallery.images.length) % this.activeGallery.images.length; }
    }" @keydown.window.escape="if (activeGallery) closeGallery()"
       @keydown.window.arrow-right="if (activeGallery) nextPhoto()"
       @keydown.window.arrow-left="if (activeGallery) prevPhoto()">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if($equipments->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                    @foreach($equipments as $eq)
                        <article class="group rounded-2xl bg-white border border-slate-200 overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col">
                            <div class="relative h-52 bg-[#0B1526] overflow-hidden">
                                <img src="{{ asset($eq->coverPath() ?: 'images/equipments/mobile-crane.svg') }}"
                                     alt="{{ ab_tr($eq->name) }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                <div class="absolute top-3 left-3 right-3 flex items-center justify-between gap-2">
                                    <span class="px-3 py-1 rounded-lg bg-[#0B1526]/90 text-emerald-400 text-[11px] font-bold uppercase tracking-wider border border-slate-700">
                                        {{ ab_tr($eq->category) }}
                                    </span>
                                    <span class="px-2.5 py-1 rounded-lg bg-emerald-600 text-white text-[11px] font-bold">
                                        {{ $eq->quantity }} {{ __('ui.labels.unit') }}
                                    </span>
                                </div>
                            </div>

                            <div class="p-6 flex-1 flex flex-col justify-between">
                                <div>
                                    <h2 class="text-lg font-extrabold text-[#0B1526] group-hover:text-emerald-600 transition-colors">
                                        {{ ab_tr($eq->name) }}
                                    </h2>
                                    <div class="mt-2 px-3 py-2 rounded-xl bg-[#F8FAFC] border border-slate-200 text-xs font-bold text-emerald-700">
                                        {{ ab_tr($eq->capacity_spec) }}
                                    </div>
                                    @if($eq->description)
                                        <p class="mt-3 text-sm text-slate-600 leading-relaxed">{{ ab_tr($eq->description) }}</p>
                                    @endif
                                </div>

                                @if($eq->images->isNotEmpty())
                                    <button type="button" @click="openGallery({{ $eq->id }})" class="mt-4 self-start text-xs font-bold text-emerald-700 hover:underline cursor-pointer">
                                        Lihat Galeri ({{ $eq->images->count() }} Foto)
                                    </button>
                                @endif
                                <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                                    <span class="inline-flex items-center gap-1.5 font-bold text-emerald-700">
                                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                        {{ ab_tr($eq->condition_status) }}
                                    </span>
                                    <a href="{{ route('contact.index') }}" class="font-bold text-[#0B1526] hover:text-emerald-600">
                                        {{ __('ui.buttons.project_consultation') }} →
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                @php $isEn = app()->getLocale() === 'en'; @endphp
                <div class="max-w-2xl mx-auto rounded-3xl bg-[#F8FAFC] border border-slate-200 p-8 sm:p-12 text-center shadow-sm">
                    <div class="w-14 h-14 mx-auto rounded-2xl bg-[#0B1526] text-emerald-400 flex items-center justify-center shadow-md mb-5">
                        <x-icon name="wrench-screwdriver" class="w-7 h-7" />
                    </div>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-[#0B1526]">
                        {{ $isEn ? 'Equipment & Fleet Catalog Is Currently Unavailable' : 'Data Alat Berat & Workshop Belum Tersedia' }}
                    </h2>
                    <p class="mt-2.5 text-sm text-slate-600 leading-relaxed">
                        {{ $isEn
                            ? 'There are currently no heavy equipment or workshop units listed in this catalog. Please check back later or contact our operations team for fleet availability and mobilization inquiries.'
                            : 'Saat ini belum ada daftar unit alat berat maupun fasilitas workshop yang ditampilkan. Silakan hubungi tim operasional kami untuk informasi ketersediaan armada dan jadwal mobilisasi.' }}
                    </p>
                    <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                        <a href="{{ route('contact.index') }}"
                           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold shadow-sm transition-colors">
                            <span>{{ __('ui.buttons.check_mobilization') }}</span>
                            <span aria-hidden="true">→</span>
                        </a>
                        @if(!empty($activeCategory))
                            <a href="{{ route('equipments.index') }}"
                               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white border border-slate-300 hover:border-[#0B1526] text-[#0B1526] text-sm font-bold transition-colors">
                                <span>{{ __('ui.labels.all_categories') }}</span>
                            </a>
                        @endif
                    </div>
                </div>
            @endif
        </div>
        <div x-show="activeGallery" x-cloak x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/90 backdrop-blur-sm p-4 sm:p-6">
            <div @click.outside="closeGallery()" class="w-full max-w-4xl rounded-2xl bg-[#132036] border border-slate-700 shadow-2xl overflow-hidden text-white">
                <div class="flex items-center justify-between gap-4 px-5 py-4">
                    <div class="min-w-0"><span class="text-xs text-emerald-400" x-text="activeGallery?.category"></span><h3 class="font-bold truncate" x-text="activeGallery?.title"></h3></div>
                    <button type="button" @click="closeGallery()" class="p-2 rounded-lg bg-slate-800" aria-label="Tutup galeri">✕</button>
                </div>
                <div class="relative bg-black aspect-[16/10] flex items-center justify-center">
                    <template x-if="activeGallery"><img :src="activeGallery.images[activeIndex].url" :alt="activeGallery.images[activeIndex].caption" class="w-full h-full object-contain"></template>
                    <button type="button" x-show="activeGallery?.images.length > 1" @click="prevPhoto()" class="absolute left-3 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-black/60 hover:bg-emerald-600" aria-label="Foto sebelumnya">←</button>
                    <button type="button" x-show="activeGallery?.images.length > 1" @click="nextPhoto()" class="absolute right-3 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-black/60 hover:bg-emerald-600" aria-label="Foto berikutnya">→</button>
                </div>
                <div class="p-4 bg-[#0B1526]">
                    <p class="text-right text-xs text-emerald-400" x-text="activeGallery ? `${activeIndex + 1} / ${activeGallery.images.length}` : ''"></p>
                    <div class="flex gap-2 overflow-x-auto mt-2" x-show="activeGallery?.images.length > 1">
                        <template x-for="(img, index) in (activeGallery?.images || [])" :key="index">
                            <button type="button" @click="activeIndex = index" :class="activeIndex === index ? 'ring-2 ring-emerald-500' : 'opacity-60'" class="w-16 h-12 rounded-lg overflow-hidden shrink-0"><img :src="img.url" :alt="img.caption" class="w-full h-full object-cover"></button>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('frontend.sections.menu-video-banner')
@endsection
