<div class="rounded-xl border border-emerald-100 bg-emerald-50 p-4">
    <h4 class="text-xs font-extrabold uppercase tracking-wider text-emerald-800">
        {{ $isEn ? 'Required Application Documents' : 'Persyaratan Berkas Lamaran' }}
    </h4>
    <ul class="mt-2 space-y-1.5 text-sm text-slate-700">
        @foreach($documents as $document)
            <li class="flex items-start gap-2">
                <svg aria-hidden="true" class="mt-0.5 w-4 h-4 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                </svg>
                <span class="min-w-0 wrap-anywhere">{{ ab_tr(\App\Support\LocaleTranslator::listItem($document)) }}</span>
            </li>
        @endforeach
    </ul>
</div>
