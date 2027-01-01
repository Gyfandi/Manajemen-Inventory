@props([
    'href',
    'label',
    'icon' => 'box',
    'active' => false,
    'mobile' => false,
])

<a
    href="{{ $href }}"
    title="{{ $label }}"
    aria-label="{{ $label }}"
    @if($active) aria-current="page" @endif
    @class([
        'group relative flex items-center gap-3 rounded-md text-sm font-medium transition-colors duration-150 min-h-[40px]',
        'px-3 py-2' => $mobile,
        'bg-brand-soft text-brand font-semibold' => $active,
        'text-ink-muted hover:bg-subtle hover:text-ink' => ! $active,
    ])
    @if(!$mobile)
        :class="$store.shell.collapsed ? 'justify-center px-2 py-2' : 'px-3 py-2'"
    @endif
>
    @if($active)
        <span class="absolute left-0 top-1.5 bottom-1.5 w-[3px] rounded-r bg-brand" aria-hidden="true"></span>
    @endif
    <x-icon :name="$icon" @class([
        'h-[18px] w-[18px] shrink-0',
        'text-brand' => $active,
        'text-ink-subtle group-hover:text-ink' => ! $active,
    ]) />
    <span
        class="truncate"
        @if(!$mobile) x-show="!$store.shell.collapsed" x-cloak @endif
    >{{ $label }}</span>
</a>
