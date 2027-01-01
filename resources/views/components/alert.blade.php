@props([
    'type' => 'info',
    'dismissible' => true,
])

@php
    $map = [
        'success' => ['class' => 'ui-alert-success', 'icon' => 'check-circle', 'iconColor' => 'text-green-700', 'role' => 'status'],
        'danger' => ['class' => 'ui-alert-danger', 'icon' => 'alert-circle', 'iconColor' => 'text-red-700', 'role' => 'alert'],
        'error' => ['class' => 'ui-alert-danger', 'icon' => 'alert-circle', 'iconColor' => 'text-red-700', 'role' => 'alert'],
        'warning' => ['class' => 'ui-alert-warning', 'icon' => 'alert-triangle', 'iconColor' => 'text-amber-700', 'role' => 'status'],
        'info' => ['class' => 'ui-alert-info', 'icon' => 'info', 'iconColor' => 'text-accent', 'role' => 'status'],
    ];
    $cfg = $map[$type] ?? $map['info'];
@endphp

<div
    x-data="{ show: true }"
    x-show="show"
    role="{{ $cfg['role'] }}"
    {{ $attributes->merge(['class' => 'ui-alert ' . $cfg['class']]) }}
>
    <x-icon :name="$cfg['icon']" class="h-5 w-5 mt-0.5 {{ $cfg['iconColor'] }}" />
    <div class="min-w-0 flex-1 leading-5">
        {{ $slot }}
    </div>
    @if($dismissible)
        <button
            type="button"
            @click="show = false"
            aria-label="Tutup pemberitahuan"
            class="-my-1 -me-1 rounded p-1.5 text-current opacity-70 hover:opacity-100 focus-visible:outline-2"
        >
            <x-icon name="close" class="h-4 w-4" />
        </button>
    @endif
</div>
