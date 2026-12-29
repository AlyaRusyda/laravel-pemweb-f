<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#F3F5F8">

        <title>{{ isset($title) ? $title . ' | ' : '' }}{{ config('app.name', 'Thriftory') }}</title>

        <link rel="icon" href="/favicon.ico" sizes="32x32">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=bricolage-grotesque:600,700,800|plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen font-sans">
        @include('layouts.navigation')

        {{-- Notifikasi: hilang otomatis, bisa ditutup --}}
        @if (session('success') || session('error'))
            @php($isError = (bool) session('error'))
            <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 6000)" x-show="show" x-cloak
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="-translate-y-3 opacity-0"
                 x-transition:enter-end="translate-y-0 opacity-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 role="status" aria-live="polite"
                 class="fixed inset-x-4 top-20 z-[70] mx-auto max-w-md md:left-auto md:right-6 md:top-20 md:mx-0">
                <div class="flex items-start gap-3 rounded-2xl border bg-white p-4 shadow-lift {{ $isError ? 'border-bad/30' : 'border-ok/30' }}">
                    <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full {{ $isError ? 'bg-bad-wash text-bad' : 'bg-ok-wash text-ok' }}">
                        @if ($isError)
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M12 7v6M12 17h.01"/></svg>
                        @else
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 13 4 4L19 7"/></svg>
                        @endif
                    </span>
                    <p class="flex-1 text-sm font-medium text-ink">{{ session('error') ?? session('success') }}</p>
                    <button type="button" @click="show = false" class="-m-1 rounded-lg p-1 text-ink-faint hover:text-ink" aria-label="Tutup notifikasi">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg>
                    </button>
                </div>
            </div>
        @endif

        <main class="pb-28 md:pb-0">
            {{ $slot }}
        </main>

        <footer class="hidden border-t border-line bg-white md:block">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-8 py-8 text-sm text-ink-soft">
                <div class="flex items-center gap-2.5">
                    <x-application-logo class="h-6 w-6 text-tag" />
                    <span class="font-display text-base font-extrabold text-ink">thriftory</span>
                    <span class="ml-2">Jual beli barang bekas antar-mahasiswa.</span>
                </div>
                <p>Kelompok 6, Pemrograman Web Berbasis Framework, UMS</p>
            </div>
        </footer>
    </body>
</html>
