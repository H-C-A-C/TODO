@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'rounded-xl border border-yellow-500/30 bg-black/50 text-[#f6f2dc] placeholder:text-[#f6f2dc]/35 focus:border-yellow-400 focus:ring-yellow-400']) }}>
