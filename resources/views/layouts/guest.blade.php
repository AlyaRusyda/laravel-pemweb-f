<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ isset($title) ? $title . ' | ' : '' }}{{ config('app.name', 'Thriftory') }}</title>

        <link rel="icon" href="/favicon.ico" sizes="32x32">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=bricolage-grotesque:600,700,800|plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen font-sans">
        <div class="grid min-h-screen lg:grid-cols-[1fr_1.1fr]">
            {{-- Panel merek (desktop) --}}
            <aside class="relative hidden overflow-hidden bg-ink p-12 text-white lg:flex lg:flex-col lg:justify-between" aria-hidden="true">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                    <x-application-logo class="h-9 w-9 text-tag" />
                    <span class="font-display text-2xl font-extrabold tracking-tight">thriftory</span>
                </a>

                <div class="relative mx-auto my-10 h-72 w-full max-w-sm">
                    <div class="absolute left-0 top-4 w-56 -rotate-6 rounded-2xl bg-white p-4 text-ink shadow-lift">
                        <span class="mx-auto mb-3 block h-2.5 w-2.5 rounded-full bg-paper ring-1 ring-line"></span>
                        <p class="text-xs text-ink-soft">Perlengkapan kuliah</p>
                        <p class="mt-1 font-bold leading-snug">Kalkulator ilmiah Casio fx-991</p>
                        <span class="tag-price mt-3">Rp 120.000</span>
                    </div>
                    <div class="absolute right-0 top-24 w-56 rotate-3 rounded-2xl bg-tag-wash p-4 text-ink shadow-lift">
                        <span class="mx-auto mb-3 block h-2.5 w-2.5 rounded-full bg-paper ring-1 ring-line"></span>
                        <p class="text-xs text-ink-soft">Pakaian</p>
                        <p class="mt-1 font-bold leading-snug">Jaket denim ukuran L</p>
                        <span class="tag-price mt-3">Rp 85.000</span>
                    </div>
                    <div class="absolute bottom-0 left-10 w-52 -rotate-2 rounded-2xl bg-denim-wash p-4 text-ink shadow-lift">
                        <span class="mx-auto mb-3 block h-2.5 w-2.5 rounded-full bg-white ring-1 ring-line"></span>
                        <p class="text-xs text-ink-soft">Perlengkapan kos</p>
                        <p class="mt-1 font-bold leading-snug">Lampu belajar LED</p>
                        <span class="tag-price mt-3">Rp 35.000</span>
                    </div>
                </div>

                <p class="max-w-sm font-display text-3xl font-bold leading-tight">Masih bagus, tinggal pindah tangan.</p>
            </aside>

            {{-- Form --}}
            <div class="flex flex-col px-5 pb-10 pt-6 sm:px-10 lg:justify-center lg:px-16">
                <a href="{{ route('home') }}" class="mb-8 flex items-center gap-2 lg:hidden">
                    <x-application-logo class="h-8 w-8 text-tag" />
                    <span class="font-display text-xl font-extrabold tracking-tight text-ink">thriftory</span>
                </a>

                <div class="mx-auto w-full max-w-md">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
