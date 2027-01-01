@props([
    'title',
    'description' => null,
    'breadcrumbs' => [],
])

<div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
    <div class="min-w-0">
        @if(count($breadcrumbs) > 0)
            <nav aria-label="Breadcrumb" class="mb-1.5 flex flex-wrap items-center gap-1.5 text-xs text-ink-muted">
                @foreach($breadcrumbs as $crumb)
                    @if(!$loop->first)
                        <span class="text-slate-400" aria-hidden="true">/</span>
                    @endif
                    @if(!empty($crumb['url']) && !$loop->last)
                        <a href="{{ $crumb['url'] }}" class="hover:text-brand hover:underline">{{ $crumb['label'] }}</a>
                    @else
                        <span class="{{ $loop->last ? 'font-medium text-ink' : '' }}" @if($loop->last) aria-current="page" @endif>{{ $crumb['label'] }}</span>
                    @endif
                @endforeach
            </nav>
        @endif
        <h1 class="text-xl font-bold tracking-tight text-ink sm:text-2xl">{{ $title }}</h1>
        @if($description)
            <p class="mt-1 text-sm text-ink-muted">{{ $description }}</p>
        @endif
    </div>
    @isset($actions)
        <div class="flex flex-wrap items-center gap-2 shrink-0">
            {{ $actions }}
        </div>
    @endisset
</div>
