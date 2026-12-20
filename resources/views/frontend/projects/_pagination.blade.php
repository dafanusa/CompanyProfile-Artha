@if ($paginator->hasPages())
    @php
        $current = $paginator->currentPage();
        $mobileStart = max(1, min($current - 1, $paginator->lastPage() - 2));
        $button = 'h-10 w-10 items-center justify-center rounded-xl border font-bold';
        $link = 'bg-white border-slate-200 text-slate-700 hover:bg-blue-50 transition-colors';
        $disabled = 'bg-slate-100 border-slate-200 text-slate-400 cursor-not-allowed';
        $english = app()->isLocale('en');
    @endphp

    <nav aria-label="{{ __('ui.footer.nav_title') }}" class="mt-10 flex flex-col md:flex-row flex-wrap items-center justify-between gap-4 text-sm">
        <p class="text-slate-500">
            {{ $paginator->firstItem() ?? 0 }}–{{ $paginator->lastItem() ?? 0 }}
            {{ $english ? 'of' : 'dari' }} {{ $paginator->total() }} {{ $english ? 'projects' : 'proyek' }}
        </p>
        <div class="flex items-center justify-center gap-2">
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" class="inline-flex text-xl {{ $button }} {{ $disabled }}">‹</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="{{ $english ? 'Previous page' : 'Halaman sebelumnya' }}"
                   class="inline-flex text-xl {{ $button }} {{ $link }}">‹</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span aria-hidden="true" class="hidden sm:inline-flex text-slate-500">…</span>
                @else
                    @foreach ($element as $page => $url)
                        @if ($page === $current)
                            <span aria-current="page" class="inline-flex {{ $button }} bg-blue-600 border-blue-600 text-white shadow-sm ring-2 ring-blue-600/20">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" aria-label="{{ $english ? 'Page' : 'Halaman' }} {{ $page }}"
                               class="{{ $page >= $mobileStart && $page < $mobileStart + 3 ? 'inline-flex' : 'hidden sm:inline-flex' }} {{ $button }} {{ $link }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="{{ $english ? 'Next page' : 'Halaman berikutnya' }}"
                   class="inline-flex text-xl {{ $button }} {{ $link }}">›</a>
            @else
                <span aria-disabled="true" class="inline-flex text-xl {{ $button }} {{ $disabled }}">›</span>
            @endif
        </div>
    </nav>
@endif
