@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'font-medium text-sm text-cyan-300']) }}>
        {{ $status }}
    </div>
@endif
