@props(['name' => 'image', 'autoSubmit' => false])

<input {{ $attributes->only('id') }} type="file" name="{{ $name }}"
       accept="{{ \App\Support\AdminPhoto::ACCEPT }}"
       data-max-mb="{{ \App\Support\AdminPhoto::MAX_MB }}"
       data-max-edge="{{ \App\Support\AdminPhoto::MAX_EDGE }}"
       @click="if (busy) $event.preventDefault()"
       @change="handleFile($event, @js($autoSubmit))"
       class="hidden">
@if($autoSubmit)
    <p x-cloak x-show="busy" class="mt-1 text-xs text-slate-600" role="status">Memproses foto…</p>
@endif
