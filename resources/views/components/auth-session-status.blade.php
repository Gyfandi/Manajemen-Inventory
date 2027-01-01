@props(['status'])

@if ($status)
    <x-alert type="success" {{ $attributes->merge(['class' => 'mb-4']) }}>
        {{ $status }}
    </x-alert>
@endif
