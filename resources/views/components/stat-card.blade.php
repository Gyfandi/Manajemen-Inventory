@props([
    'label',
    'value',
    'meta' => null,
    'icon' => null,
    'tone' => 'default',
    'size' => 'md',
])

@php
    $valueClass = match ($size) {
        'lg' => 'text-2xl sm:text-[26px] font-bold tracking-tight',
        'sm' => 'text-lg font-bold tracking-tight',
        default => 'text-2xl font-bold tracking-tight',
    };
    $accentClass = match ($tone) {
        'brand' => 'text-brand',
        'success' => 'text-green-800',
        'warning' => 'text-amber-800',
        'danger' => 'text-red-800',
        'accent' => 'text-accent',
        default => 'text-ink',
    };
    $iconWrap = match ($tone) {
        'brand' => 'bg-brand-soft text-brand',
        'success' => 'bg-green-50 text-green-700',
        'warning' => 'bg-amber-50 text-amber-700',
        'danger' => 'bg-red-50 text-red-700',
        'accent' => 'bg-accent-soft text-accent',
        default => 'bg-subtle text-ink-muted',
    };
@endphp

<section {{ $attributes->merge(['class' => 'ui-card p-5']) }}>
    <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
            <p class="text-xs font-medium text-ink-muted">{{ $label }}</p>
            <p class="mt-2 num {{ $valueClass }} {{ $accentClass }} break-words">{{ $value }}</p>
            @if($meta)
                <p class="mt-1.5 text-xs text-ink-muted">{{ $meta }}</p>
            @endif
        </div>
        @if($icon)
            <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-md {{ $iconWrap }}" aria-hidden="true">
                <x-icon :name="$icon" class="h-[18px] w-[18px]" />
            </span>
        @endif
    </div>
</section>
