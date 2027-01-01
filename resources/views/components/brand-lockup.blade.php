@props([
    'collapsed' => false,
    'size' => 'md',
    'light' => false,
])

@php
    $iconClass = $size === 'lg' ? 'h-10 w-10 shrink-0' : 'h-8 w-8 shrink-0';
    $titleClass = $light ? 'text-white' : 'text-ink';
    $subClass = $light ? 'text-sky-200' : 'text-accent';
@endphp

<span class="inline-flex items-center gap-2.5 min-w-0">
    <x-application-logo :class="$iconClass" />
    <span class="flex flex-col leading-none min-w-0" x-show="!({{ $collapsed ? 'true' : 'false' }})" x-cloak>
        <span class="text-sm font-bold tracking-tight {{ $titleClass }} truncate">Inventory</span>
        <span class="mt-0.5 text-[10px] font-semibold uppercase tracking-[0.08em] {{ $subClass }} truncate">Gudang</span>
    </span>
</span>
