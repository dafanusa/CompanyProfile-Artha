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
                'images' => $images,
            ],
        ];
    });
@endphp

<!-- PREVIEW 3 PROYEK PILIHAN -->
<section class="py-20 bg-white"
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
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
            <div>
                <span class="text-xs uppercase tracking-widest font-semibold text-emerald-600">{{ __('ui.sections.portfolio') }}</span>
                <h2 class="mt-2 text-3xl sm:text-4xl font-extrabold tracking-tight text-slate-900">
                    {{ __('ui.sections.portfolio_home_title') }}
                </h2>
                <p class="mt-2.5 text-sm sm:text-base text-slate-600 xl:whitespace-nowrap">
                    {{ __('ui.sections.portfolio_home_subtitle') }}
                </p>
            </div>
            <a href="{{ route('projects.index') }}"
               class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-[#0B1526] hover:bg-emerald-700 text-white text-sm font-bold shadow-sm transition-colors shrink-0 self-start md:self-auto">
                <span>{{ __('ui.buttons.see_all_projects') }}</span>
                <span aria-hidden="true">→</span>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
            @foreach($projects as $project)
                @include('frontend.projects._card', ['project' => $project])
            @endforeach
        </div>
    </div>

    @include('frontend.projects._lightbox')
</section>
