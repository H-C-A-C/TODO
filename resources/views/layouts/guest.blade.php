<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="gw-body font-sans antialiased">
        <div class="gw-pattern"></div>

        <div class="relative z-10 min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 px-4">
            <div class="absolute top-4 right-4 inline-flex rounded-lg border border-yellow-500/30 bg-black/40 p-1 text-xs">
                <a href="{{ route('locale.switch', 'ja') }}"
                    class="px-2 py-1 rounded {{ app()->getLocale() === 'ja' ? 'bg-yellow-400 text-black' : 'text-[#f6f2dc]/80 hover:text-[#f2cc52]' }}">JA</a>
                <a href="{{ route('locale.switch', 'en') }}"
                    class="px-2 py-1 rounded {{ app()->getLocale() === 'en' ? 'bg-yellow-400 text-black' : 'text-[#f6f2dc]/80 hover:text-[#f2cc52]' }}">EN</a>
            </div>

            <div>
                <a href="/">
                    <x-application-logo class="w-20 h-20 fill-current text-[#f2cc52]" />
                </a>
            </div>

            <div class="gw-panel w-full sm:max-w-md mt-6 px-6 py-4 overflow-hidden sm:rounded-2xl">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
