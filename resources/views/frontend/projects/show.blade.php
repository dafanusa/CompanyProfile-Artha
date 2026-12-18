@extends('layouts.app')

@section('title', ab_tr($project->title) . ' — ' . ($siteSettings['company_name'] ?? 'PT Artha Buana Primacoal'))
@section('meta_description', ab_tr($project->short_description))

@section('content')
    <section class="bg-[#0B1526] text-white py-14 sm:py-18 border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-xs text-slate-400 mb-6">
                <a href="{{ route('home') }}" class="hover:text-emerald-400">{{ __('ui.nav.home') }}</a>
                <span>/</span>
                <a href="{{ route('projects.index') }}" class="hover:text-emerald-400">{{ __('ui.nav.projects') }}</a>
                <span>/</span>
                <span class="text-emerald-400 font-semibold truncate">{{ ab_tr($project->title) }}</span>
            </nav>

            <div class="flex flex-wrap items-center gap-3 mb-4">
                <span class="px-3 py-1 rounded-full bg-emerald-600 text-white text-xs font-bold uppercase tracking-wider">
                    {{ ab_tr($project->category->name ?? 'Proyek EPC') }}
                </span>
                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider {{ $project->status === 'ongoing' ? 'bg-emerald-400/20 text-emerald-300 border border-emerald-400/40' : 'bg-emerald-500/20 text-emerald-300 border border-emerald-400/40' }}">
                    {{ $project->status === 'ongoing' ? __('ui.labels.status_ongoing') : __('ui.labels.status_completed') }}
                </span>
            </div>

            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight max-w-4xl leading-tight">
                {{ ab_tr($project->title) }}
            </h1>

            <div class="mt-6 grid grid-cols-2 sm:grid-cols-4 gap-4 max-w-3xl">
                <div class="p-3.5 rounded-xl bg-white/5 border border-white/10">
                    <span class="block text-[10px] uppercase tracking-wider text-slate-400 font-bold">{{ __('ui.labels.client') }}</span>
                    <span class="text-sm font-bold text-white">{{ $project->client_name ?: '-' }}</span>
                </div>
                <div class="p-3.5 rounded-xl bg-white/5 border border-white/10">
                    <span class="block text-[10px] uppercase tracking-wider text-slate-400 font-bold">{{ __('ui.labels.location') }}</span>
                    <span class="text-sm font-bold text-white">{{ ab_tr($project->location ?: '-') }}</span>
                </div>
                <div class="p-3.5 rounded-xl bg-white/5 border border-white/10">
                    <span class="block text-[10px] uppercase tracking-wider text-slate-400 font-bold">{{ __('ui.labels.year') }}</span>
                    <span class="text-sm font-bold text-white">{{ $project->completion_year ?: '-' }}</span>
                </div>
                <div class="p-3.5 rounded-xl bg-white/5 border border-white/10">
                    <span class="block text-[10px] uppercase tracking-wider text-slate-400 font-bold">{{ __('ui.labels.documentation') }}</span>
                    <span class="text-sm font-bold text-emerald-400">{{ $project->images->count() }} {{ __('ui.labels.photos') }}</span>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <!-- Description + Highlights -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <div class="lg:col-span-8 rounded-2xl border border-slate-200 bg-[#F8FAFC] p-7 sm:p-9 space-y-4">
                    <h2 class="text-2xl font-extrabold text-slate-900">{{ __('ui.labels.project_summary') }}</h2>
                    <p class="text-sm sm:text-base text-slate-700 leading-relaxed font-medium">
                        {{ ab_tr($project->short_description) }}
                    </p>
                    @if($project->description)
                        <div class="text-sm sm:text-base text-slate-600 leading-relaxed space-y-3 pt-2 border-t border-slate-200">
                            @foreach(preg_split('/\r\n\r\n|\n\n/', trim(ab_tr($project->description))) as $p)
                                <p>{{ $p }}</p>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="lg:col-span-4 space-y-5">
                    @if(is_array($project->scope_highlights) && count($project->scope_highlights) > 0)
                        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                            <h3 class="text-sm font-extrabold uppercase tracking-wider text-slate-900 mb-4">{{ __('ui.labels.achievement_highlights') }}</h3>
                            <ul class="space-y-3">
                                @foreach($project->scope_highlights as $hl)
                                    <li class="flex items-center gap-3 text-sm font-bold text-slate-800">
                                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 shrink-0"></span>
                                        <span>{{ ab_tr($hl) }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="rounded-2xl bg-[#0B1526] text-white p-6">
                        <h3 class="text-lg font-extrabold">{{ __('ui.labels.similar_project_title') }}</h3>
                        <p class="mt-2 text-xs text-slate-300 leading-relaxed">
                            {{ __('ui.labels.similar_project_desc') }}
                        </p>
                        <a href="{{ route('contact.index') }}"
                           class="mt-4 inline-flex items-center justify-center w-full px-4 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-bold transition-colors">
                            {{ __('ui.buttons.submit_consultation') }}
                        </a>
                    </div>
                </div>
            </div>

            <!-- Gallery Grid (Clickable Lightbox) -->
            @php
                $detailPhotos = $project->images->map(fn ($img) => [
                    'url' => asset($img->image_path),
                    'caption' => ab_tr($project->title),
                ])->values()->all();
                $detailGalleryPayload = [
                    'title' => ab_tr($project->title),
                    'category' => ab_tr($project->category->name ?? 'Proyek EPC'),
                    'images' => $detailPhotos,
                ];
            @endphp
            <div x-data="{
                    lightboxOpen: false,
                    activeGallery: @js($detailGalleryPayload),
                    activeIndex: 0,
                    openGallery(idx = 0) {
                        if (!this.activeGallery.images.length) return;
                        this.activeIndex = idx;
                        this.lightboxOpen = true;
                        document.body.classList.add('overflow-hidden');
                    },
                    closeGallery() {
                        this.lightboxOpen = false;
                        document.body.classList.remove('overflow-hidden');
                    },
                    nextPhoto() {
                        this.activeIndex = (this.activeIndex + 1) % this.activeGallery.images.length;
                    },
                    prevPhoto() {
                        const len = this.activeGallery.images.length;
                        this.activeIndex = (this.activeIndex - 1 + len) % len;
                    }
                 }"
                 @keydown.window.escape="if (lightboxOpen) closeGallery()"
                 @keydown.window.arrow-right="if (lightboxOpen) nextPhoto()"
                 @keydown.window.arrow-left="if (lightboxOpen) prevPhoto()">
                <h2 class="text-2xl font-extrabold text-slate-900 mb-6">{{ __('ui.labels.field_gallery') }}</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    @foreach($project->images as $idx => $img)
                        <button type="button"
                                @click="openGallery({{ $idx }})"
                                class="group rounded-2xl overflow-hidden border border-slate-200 bg-white shadow-sm hover:shadow-xl hover:border-emerald-400 transition-all text-left cursor-pointer">
                            <div class="aspect-[16/10] bg-[#0B1526] overflow-hidden">
                                <img src="{{ asset($img->image_path) }}"
                                     alt="{{ ab_tr($project->title) }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            </div>
                        </button>
                    @endforeach
                </div>

                @include('frontend.projects._lightbox')
            </div>
        </div>
    </section>
@endsection
