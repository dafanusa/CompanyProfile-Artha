@php
    $attachmentUrl = route('careers.attachment', $job);
    $isPdf = $job->hasPdfAttachment();
    $label = $isPdf
        ? ($isEn ? 'Job announcement (PDF)' : 'Pengumuman lowongan (PDF)')
        : ($isEn ? 'Job poster' : 'Poster lowongan');
    $description = $job->isFileOnly() ? $label : $label.' — '.$jobTitle;
@endphp

<div class="border-b border-slate-200 bg-slate-50 p-3 sm:p-5">
    <div class="flex flex-wrap items-center justify-between gap-2 mb-3 text-xs sm:text-sm font-bold">
        <span class="text-slate-700">{{ $label }}</span>
        <a href="{{ $attachmentUrl }}" target="_blank" rel="noopener" class="text-emerald-700 hover:underline">
            {{ $isEn ? 'Open in new tab' : 'Buka di tab baru' }} <span aria-hidden="true">↗</span>
        </a>
    </div>
    @if($isPdf)
        <div data-career-pdf="{{ $attachmentUrl }}" role="region" aria-label="{{ $description }}" tabindex="0"
             class="overflow-auto rounded-xl border border-slate-200 bg-slate-200 p-2 sm:p-4 max-h-[70vh] focus-visible:outline-emerald-600">
            <p role="status" class="py-6 text-center text-sm text-slate-700"
               data-error="{{ $isEn ? 'Preview unavailable. Open the PDF in a new tab.' : 'Pratinjau tidak tersedia. Buka PDF di tab baru.' }}">
                {{ $isEn ? 'Loading PDF…' : 'Memuat PDF…' }}
            </p>
        </div>
    @else
        <a href="{{ $attachmentUrl }}" target="_blank" rel="noopener" class="block">
            <img src="{{ $attachmentUrl }}" alt="{{ $description }}" loading="lazy" decoding="async"
                 class="block mx-auto max-w-full h-auto max-h-[85vh] rounded-lg shadow-sm">
        </a>
    @endif
</div>
