@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-semibold text-sm text-fuchsia-200 tracking-wide']) }}>
    {{ $value ?? $slot }}
</label>
