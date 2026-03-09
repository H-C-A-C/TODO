<x-guest-layout>
    <div class="mb-6 text-center">
        <p class="text-xs uppercase tracking-[0.22em] text-[#f2cc52]/90">{{ __('Golden Wind') }}</p>
        <h1 class="mt-2 text-2xl font-semibold text-[#f2cc52]">{{ __('Task Console') }}</h1>
        <p class="mt-2 text-sm text-[#f6f2dc]/70">{{ __('Sign in to continue your mission.') }}</p>
    </div>

    <x-auth-session-status class="mb-4 text-sm text-emerald-300" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between gap-3">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-yellow-500/40 bg-black/40 text-yellow-400 shadow-sm focus:ring-yellow-400" name="remember">
                <span class="ms-2 text-sm text-[#f6f2dc]/75">{{ __('Remember me') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm text-[#f6f2dc]/75 hover:text-[#f2cc52] underline" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif
        </div>

        <div class="pt-1">
            <x-primary-button class="w-full justify-center">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
