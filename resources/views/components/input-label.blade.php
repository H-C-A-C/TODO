@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-medium text-sm text-[#f6f2dc]/85']) }}>
    {{ $value ?? $slot }}
</label>
