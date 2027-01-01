@props(['tone' => 'neutral'])

@php
    $classes = match ($tone) {
        'brand' => 'ui-badge-brand',
        'accent' => 'ui-badge-accent',
        'success' => 'ui-badge-success',
        'warning' => 'ui-badge-warning',
        'danger' => 'ui-badge-danger',
        default => 'ui-badge-neutral',
    };
@endphp

<span {{ $attributes->merge(['class' => 'ui-badge ' . $classes]) }}>
    {{ $slot }}
</span>
