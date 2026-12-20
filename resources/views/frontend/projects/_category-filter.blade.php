@php
    $options = $categories->map(fn ($category) => [
        'slug' => $category->slug,
        'name' => ab_tr($category->name),
        'count' => $category->projects_count,
    ])->prepend([
        'slug' => null,
        'name' => __('ui.labels.all_categories'),
        'count' => $categories->sum('projects_count'),
    ]);
    $selected = $options->firstWhere('slug', $categorySlug) ?? $options->first();
@endphp

@push('styles')
    <style>
        .project-categories summary::-webkit-details-marker { display: none; }
        .project-categories[open] summary { border-color: #059669; }
        .project-categories[open] summary svg:last-child { transform: rotate(180deg); }
        .project-categories input { padding-left: 2.25rem; }
        .project-categories :is(summary, input, a):focus-visible {
            outline: 2px solid #059669;
            outline-offset: -2px;
        }
    </style>
@endpush

<div class="min-w-0 flex-1">
    <p id="project-category-label" class="mb-2 text-xs font-bold text-slate-600">{{ __('ui.labels.project_category') }}</p>
    <details class="project-categories relative"
             x-data="{
                 empty: false,
                 filter(value) {
                     const query = value.trim().toLowerCase();
                     for (const item of this.$refs.options.children) {
                         item.hidden = !item.dataset.name.toLowerCase().includes(query);
                     }
                     this.empty = !this.$refs.options.querySelector('a:not([hidden])');
                     this.$refs.options.scrollTop = 0;
                 },
                 move(step) {
                     const items = [this.$refs.search, ...this.$refs.options.querySelectorAll('a:not([hidden])')];
                     const index = items.indexOf(document.activeElement);
                     items[(index + step + items.length) % items.length].focus();
                 }
             }"
             @toggle="if ($el.open) {
                 $refs.search.value = '';
                 filter('');
                 if (window.matchMedia('(pointer: fine)').matches) $refs.search.focus({ preventScroll: true });
             }"
             @click.outside="$el.open = false"
             @focusin.window="if (!$el.contains($event.target)) $el.open = false"
             @keydown.escape.prevent="$el.open = false; $refs.trigger.focus()">
        <summary x-ref="trigger" aria-labelledby="project-category-label project-category-value"
                 class="flex items-center gap-3 h-11 px-3 rounded-xl border border-slate-300 bg-white cursor-pointer hover:border-emerald-500 transition-colors"
                 @keydown.arrow-down.prevent="$root.open = true; $refs.search.focus()">
            <svg aria-hidden="true" class="w-5 h-5 shrink-0 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <rect x="3" y="3" width="7" height="7" rx="1.5" />
                <rect x="14" y="3" width="7" height="7" rx="1.5" />
                <rect x="3" y="14" width="7" height="7" rx="1.5" />
                <rect x="14" y="14" width="7" height="7" rx="1.5" />
            </svg>
            <span id="project-category-value" class="flex-1 truncate text-sm font-bold text-slate-900" title="{{ $selected['name'] }}">{{ $selected['name'] }}</span>
            <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-bold text-emerald-700">{{ $selected['count'] }}</span>
            <svg aria-hidden="true" class="w-4 h-4 shrink-0 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m6 9 6 6 6-6" />
            </svg>
        </summary>

        <div class="absolute top-full left-0 z-30 mt-2 w-full rounded-xl bg-white border border-slate-200 shadow-xl p-2"
             @keydown.arrow-down.prevent="move(1)" @keydown.arrow-up.prevent="move(-1)">
            <div x-cloak class="relative mb-2">
                <svg aria-hidden="true" class="pointer-events-none absolute left-3 top-3 w-4 h-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <circle cx="10.5" cy="10.5" r="7" />
                    <path d="m16 16 5 5" />
                </svg>
                <input x-ref="search" type="search" autocomplete="off"
                       aria-label="{{ __('ui.labels.search_categories') }}" placeholder="{{ __('ui.labels.search_categories') }}"
                       class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-base sm:text-sm text-slate-900"
                       @input="filter($el.value)"
                       @keydown.enter.prevent="$refs.options.querySelector('a:not([hidden])')?.click()">
            </div>
            <div x-ref="options" class="overflow-y-auto" style="max-height: min(18rem, 42dvh); overscroll-behavior: contain">
                @foreach ($options as $option)
                    @php $active = $option['slug'] === $selected['slug']; @endphp
                    <a href="{{ route('projects.index', array_filter(['kategori' => $option['slug'], 'status' => $status])) }}"
                       data-name="{{ $option['name'] }}" @if ($active) aria-current="true" @endif
                       class="flex items-center gap-2 px-3 py-2.5 rounded-lg text-sm font-semibold {{ $active ? 'bg-emerald-50 text-emerald-700' : 'text-slate-700 hover:bg-slate-50' }}">
                        <span class="flex-1 min-w-0" style="overflow-wrap: anywhere">{{ $option['name'] }}</span>
                        <span class="text-xs">{{ $option['count'] }}</span>
                        <svg aria-hidden="true" class="w-4 h-4 shrink-0 {{ $active ? '' : 'opacity-0' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m5 12 4 4L19 6" />
                        </svg>
                    </a>
                @endforeach
            </div>
            <p x-cloak x-show="empty" role="status" class="p-4 text-center text-sm text-slate-500">{{ __('ui.labels.no_categories_found') }}</p>
        </div>
    </details>
</div>
