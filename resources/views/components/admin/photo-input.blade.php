@props(['name' => 'image', 'autoSubmit' => false])

@once
    <script src="{{ asset('js/admin-photo-input.js') }}?v={{ filemtime(public_path('js/admin-photo-input.js')) }}"></script>
@endonce

<input {{ $attributes->only('id') }} type="file" name="{{ $name }}"
       accept="{{ \App\Support\AdminPhoto::ACCEPT }}"
       data-max-mb="{{ \App\Support\AdminPhoto::MAX_MB }}"
       data-max-edge="{{ \App\Support\AdminPhoto::MAX_EDGE }}"
       @click="if (busy @if($autoSubmit) || uploading @endif) $event.preventDefault()"
       @change="handleFile($event, @js($autoSubmit))"
       class="hidden">
@if($autoSubmit)
    <p x-cloak x-show="busy || uploading" class="mt-1 text-xs text-slate-600" role="status"
       x-text="uploading ? 'Mengunggah foto…' : 'Memproses foto…'"></p>
@endif
