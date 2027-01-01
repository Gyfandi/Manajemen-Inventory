@props([
    'icon' => 'box',
    'title' => 'Belum ada data',
    'description' => null,
    'actionHref' => null,
    'actionLabel' => null,
])

<div class="flex flex-col items-center justify-center px-6 py-12 text-center">
    <span class="mb-3 inline-flex h-11 w-11 items-center justify-center rounded-lg border border-line bg-subtle text-ink-subtle" aria-hidden="true">
        <x-icon :name="$icon" class="h-5 w-5" />
    </span>
    <p class="text-sm font-semibold text-ink">{{ $title }}</p>
    @if($description)
        <p class="mt-1 max-w-sm text-sm text-ink-muted">{{ $description }}</p>
    @endif
    @if($actionHref && $actionLabel)
        <a href="{{ $actionHref }}" class="ui-btn ui-btn-primary mt-4">
            <x-icon name="plus" class="h-4 w-4" />
            <span>{{ $actionLabel }}</span>
        </a>
    @endif
    @isset($action)
        <div class="mt-4">{{ $action }}</div>
    @endisset
</div>
