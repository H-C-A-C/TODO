<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 rounded-xl font-semibold text-xs uppercase tracking-widest text-rose-100 bg-rose-500/20 border border-rose-400/50 hover:bg-rose-500/30 active:bg-rose-600/35 focus:outline-none focus:ring-2 focus:ring-rose-400 focus:ring-offset-2 focus:ring-offset-black transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
