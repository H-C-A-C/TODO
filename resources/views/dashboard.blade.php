<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-[#f2cc52] leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="gw-panel rounded-2xl">
                <div class="p-6 text-[#f6f2dc]">
                    {{ __('You are logged in. Continue with your task list from the quick link below.') }}
                </div>
            </div>

            <div>
                <a href="{{ route('tasks.index') }}"
                    class="inline-flex items-center rounded-xl px-4 py-2.5 font-semibold text-black bg-yellow-400 hover:bg-yellow-300 transition">
                    {{ __('Open Tasks') }}
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
