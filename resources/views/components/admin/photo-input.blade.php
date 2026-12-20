@props(['name' => 'image', 'autoSubmit' => false])

<input type="file" name="{{ $name }}"
       accept="{{ \App\Support\AdminPhoto::ACCEPT }}"
       data-max-mb="{{ \App\Support\AdminPhoto::MAX_MB }}"
       data-max-edge="{{ \App\Support\AdminPhoto::MAX_EDGE }}"
       @click="if (busy) $event.preventDefault()"
       @change="handleFile($event, @js($autoSubmit))"
       class="hidden">
