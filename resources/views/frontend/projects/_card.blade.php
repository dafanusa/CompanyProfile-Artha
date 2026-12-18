@php
    $thumb = $project->featured_image ?: ($project->images->first()?->image_path ?? 'images/projects/gudang-baja-1.svg');
    $cardPhotos = $project->images->map(fn ($img) => [
        'url' => asset($img->image_path),
        'caption' => ab_tr($project->title),
    ])->values()->all();

    if (empty($cardPhotos)) {
        $cardPhotos = [[
            'url' => asset($thumb),
            'caption' => ab_tr($project->title),
        ]];
    }
    $photoCount = count($cardPhotos);
@endphp

<article x-data="{ selectedIdx: 0, photos: @js($cardPhotos) }"
         class="group rounded-2xl bg-white border border-slate-200 overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col">
    <!-- Top Active Image (Uniform 16:10 Frame — Click opens Lightbox at selectedIdx) -->
    <div @click="openGallery({{ $project->id }}, selectedIdx)"
         class="relative aspect-[16/10] w-full bg-[#0B1526] overflow-hidden cursor-pointer">
        <img :src="photos[selectedIdx]?.url || @js(asset($thumb))"
             alt="{{ ab_tr($project->title) }}"
             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
        <div class="absolute inset-0 bg-gradient-to-t from-[#0B1526]/45 via-transparent to-transparent pointer-events-none"></div>

        <div class="absolute top-3 right-3">
            <span class="px-2.5 py-1 rounded-lg text-[10px] font-extrabold uppercase tracking-wider shadow-sm {{ $project->status === 'ongoing' ? 'bg-amber-400 text-[#0B1526]' : 'bg-emerald-600 text-white' }}">
                {{ $project->status === 'ongoing' ? __('ui.labels.status_ongoing') : __('ui.labels.status_completed') }}
            </span>
        </div>

        @if($project->location)
            <span class="absolute bottom-3 left-3 px-2.5 py-1 rounded-lg bg-[#0B1526]/75 backdrop-blur-xs text-[11px] font-medium text-slate-200">
                {{ ab_tr($project->location) }}
            </span>
        @endif

        <span class="absolute bottom-3 right-3 px-2.5 py-1 rounded-lg bg-black/65 text-white text-[11px] font-bold">
            {{ $photoCount }} {{ __('ui.labels.photos') }}
        </span>
    </div>

    <!-- Card Body (Pill Thumbnails -> Category Pill -> Project/Status Pill -> Title -> Desc -> Footer) -->
    <div class="p-5 sm:p-6 flex-1 flex flex-col justify-between">
        <div>
            <!-- Pill Thumbnail Strip -->
            @if($photoCount > 0)
                <div class="flex items-center gap-2 overflow-x-auto pb-1 mb-4">
                    @foreach(array_slice($cardPhotos, 0, 5) as $pIdx => $photoItem)
                        <button type="button"
                                @click="selectedIdx = {{ $pIdx }}"
                                :class="selectedIdx === {{ $pIdx }}
                                    ? 'border-emerald-500 ring-2 ring-emerald-500/30 opacity-100 scale-102'
                                    : 'border-slate-200 opacity-75 hover:opacity-100 hover:border-slate-300'"
                                class="h-9 w-16 sm:w-[68px] rounded-full overflow-hidden shrink-0 border-2 transition-all cursor-pointer bg-slate-100"
                                aria-label="Pilih foto {{ $pIdx + 1 }}">
                            <img src="{{ $photoItem['url'] }}"
                                 alt="{{ $photoItem['caption'] }}"
                                 class="w-full h-full object-cover">
                        </button>
                    @endforeach
                </div>
            @endif

            <!-- Stacked Category & Project Tag Pills -->
            <div class="space-y-2 mb-3">
                <div>
                    <span class="inline-block px-3 py-1 rounded-md bg-emerald-50 text-emerald-700 text-[11px] font-extrabold uppercase tracking-wide">
                        {{ ab_tr($project->category->name ?? 'PROYEK EPC') }}
                    </span>
                </div>
                <div class="flex flex-wrap items-center gap-1.5">
                    <span class="inline-block px-2.5 py-0.5 rounded-md bg-blue-50 text-blue-600 text-[11px] font-extrabold uppercase tracking-wide">
                        {{ __('ui.labels.project_tag') }}
                    </span>
                    <span class="inline-block px-2.5 py-0.5 rounded-md text-[11px] font-extrabold uppercase tracking-wide {{ $project->status === 'ongoing' ? 'bg-amber-50 text-amber-700' : 'bg-slate-100 text-slate-700' }}">
                        {{ $project->status === 'ongoing' ? __('ui.labels.status_ongoing') : __('ui.labels.status_completed') }}
                    </span>
                </div>
            </div>

            <!-- Project Title & Short Description -->
            <h2 class="text-lg sm:text-xl font-extrabold text-[#0B1526] leading-snug group-hover:text-emerald-600 transition-colors">
                <a href="{{ route('projects.show', $project) }}">{{ ab_tr($project->title) }}</a>
            </h2>
            <p class="mt-2 text-sm text-slate-600 leading-relaxed line-clamp-2">
                {{ ab_tr($project->short_description) }}
            </p>
        </div>

        <!-- Bottom Author/Client + Action Row -->
        <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
            <div class="inline-flex items-center gap-1.5 text-xs text-slate-400 font-medium min-w-0">
                <svg class="w-4 h-4 shrink-0 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                </svg>
                <span class="truncate">{{ __('ui.labels.by_admin') }}</span>
            </div>

            <div class="flex items-center gap-3 shrink-0">
                <button type="button"
                        @click="openGallery({{ $project->id }}, selectedIdx)"
                        class="text-xs font-bold text-emerald-700 hover:text-emerald-600 cursor-pointer">
                    {{ __('ui.buttons.view_gallery') }}
                </button>
                <a href="{{ route('projects.show', $project) }}"
                   class="text-xs font-bold text-[#0B1526] hover:text-emerald-600">
                    {{ __('ui.buttons.project_detail') }} →
                </a>
            </div>
        </div>
    </div>
</article>
