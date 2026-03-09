@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-yellow-400 text-start text-base font-medium text-[#f2cc52] bg-black/35 focus:outline-none focus:text-yellow-300 focus:bg-black/45 focus:border-yellow-300 transition duration-150 ease-in-out'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-[#f6f2dc]/75 hover:text-[#f2cc52] hover:bg-black/30 hover:border-yellow-500/30 focus:outline-none focus:text-[#f2cc52] focus:bg-black/30 focus:border-yellow-500/30 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
