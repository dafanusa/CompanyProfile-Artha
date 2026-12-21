@php
    $attachmentUrl = route('careers.attachment', $job);
    $isPdf = $job->hasPdfAttachment();
    $label = $isPdf
        ? ($isEn ? 'Job announcement (PDF)' : 'Pengumuman lowongan (PDF)')
        : ($isEn ? 'Job poster' : 'Poster lowongan');
    $standalone = $job->isFileOnly();
    $description = $standalone ? $label : $label.' — '.$jobTitle;
    $openLabel = $isEn ? 'Open in new tab' : 'Buka di tab baru';
    $action = $isPdf ? ($isEn ? 'Open PDF' : 'Buka PDF') : ($isEn ? 'View poster' : 'Lihat poster');
@endphp

<div @class([
    'relative',
    'border-b border-slate-200 bg-slate-50 p-3 sm:p-5' => $standalone,
    'career-poster min-w-0' => ! $standalone,
])>
    @if($standalone)
        <div class="flex flex-wrap items-center justify-between gap-2 mb-3 text-xs sm:text-sm font-bold">
            <span class="text-slate-700">{{ $label }}</span>
            <a href="{{ $attachmentUrl }}" target="_blank" rel="noopener"
               @class(['text-emerald-700 hover:underline', 'after:absolute after:inset-0' => ! $isPdf])>
                {{ $openLabel }} <span aria-hidden="true">↗</span>
            </a>
        </div>
    @endif
    @if($isPdf)
        <div data-career-pdf="{{ $attachmentUrl }}" role="region" aria-label="{{ $description }}"
             @if($standalone) tabindex="0" @endif
             @class([
                 'overflow-auto rounded-xl border border-slate-200 bg-slate-200 p-2 sm:p-4 max-h-[70vh] focus-visible:outline-emerald-600' => $standalone,
                 'overflow-hidden rounded-lg shadow-md ring-1 ring-slate-900/10 bg-slate-100 [&>iframe]:relative [&>iframe]:z-10' => ! $standalone,
             ])>
            <p role="status" @class([
                   'text-center text-slate-700',
                   'py-6 text-sm' => $standalone,
                   'grid place-items-center aspect-[210/297] p-2 text-xs sm:text-sm' => ! $standalone,
               ])
               data-error="{{ $isEn ? 'Preview unavailable. Open the PDF in a new tab.' : 'Pratinjau tidak tersedia. Buka PDF di tab baru.' }}">
                {{ $isEn ? 'Loading PDF…' : 'Memuat PDF…' }}
            </p>
        </div>
    @else
        <img src="{{ $attachmentUrl }}" alt="{{ $description }}" loading="lazy" decoding="async"
             @class([
                 'block mx-auto max-w-full h-auto rounded-lg',
                 'max-h-[85vh] shadow-sm' => $standalone,
                 'max-h-[30rem] shadow-md ring-1 ring-slate-900/10' => ! $standalone,
             ])>
    @endif
    @unless($standalone)
        <div class="mt-2 flex flex-wrap items-center justify-center gap-x-3 gap-y-1 text-[11px] sm:text-xs font-bold">
            @if($isPdf)
                <div data-pdf-controls hidden class="relative z-10 flex items-center justify-between gap-1 text-slate-700 md:mr-auto">
                    @foreach(['prev' => $isEn ? 'Previous page' : 'Halaman sebelumnya', 'next' => $isEn ? 'Next page' : 'Halaman berikutnya'] as $direction => $text)
                        <button type="button" data-pdf-{{ $direction }} aria-label="{{ $text }}"
                                class="grid size-7 sm:size-8 place-items-center rounded-lg bg-slate-100 hover:bg-emerald-50 hover:text-emerald-700 cursor-pointer disabled:opacity-40 disabled:cursor-default">
                            <svg aria-hidden="true" class="size-4 {{ $loop->last ? 'rotate-180' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6" />
                            </svg>
                        </button>
                        @if($loop->first)
                            <span data-pdf-count aria-live="polite" class="tabular-nums whitespace-nowrap sm:px-1"></span>
                        @endif
                    @endforeach
                </div>
            @endif
            <a data-attachment-link href="{{ $attachmentUrl }}" target="_blank" rel="noopener" title="{{ $openLabel }}"
               aria-label="{{ $action }} — {{ $jobTitle }} ({{ $openLabel }})"
               class="inline-flex items-center gap-1 py-1.5 text-emerald-700 hover:underline after:absolute after:inset-0">
                {{ $action }}
                <svg aria-hidden="true" class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 4h6v6m0-6L10 14m0-9H5a1 1 0 0 0-1 1v13a1 1 0 0 0 1 1h13a1 1 0 0 0 1-1v-5" />
                </svg>
            </a>
        </div>
    @endunless
</div>
