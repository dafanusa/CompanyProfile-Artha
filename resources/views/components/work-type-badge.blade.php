@props(['type', 'locale' => null])

@php
    [$background, $color] = match ($type) {
        'renovation' => ['#fef08a', '#854d0e'],
        'maintenance' => ['#fee2e2', '#b91c1c'],
        default => ['#eff6ff', '#1d4ed8'],
    };
@endphp

<span {{ $attributes->class('inline-block px-2.5 py-0.5 rounded-md') }}
      style="background-color: {{ $background }}; color: {{ $color }}">
    {{ __('ui.labels.work_types.'.$type, [], $locale) }}
</span>
