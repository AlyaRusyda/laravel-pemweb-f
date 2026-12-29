@php
    $me = auth()->user();
    $pendingIncoming = 0;
    if ($me) {
        $pendingIncoming = \App\Models\Order::where('status', 'pending')
            ->whereHas('product', function ($q) use ($me) {
                $q->where('user_id', $me->id);
            })->count();
    }
    $linkBase = 'relative inline-flex h-16 items-center border-b-2 px-1 text-sm font-semibold transition';
    $linkOn = 'border-tag text-ink';
    $linkOff = 'border-transparent text-ink-soft hover:text-ink';
@endphp

{{-- Header --}}
<header x-data="{ search: false }" class="sticky top-0 z-40 border-b border-line bg-white/90 backdrop-blur" style="padding-top: env(safe-area-inset-top)">
    <div class="mx-auto flex h-16 max-w-7xl items-center gap-4 px-4 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2" aria-label="Thriftory, ke beranda">
            <x-application-logo class="h-8 w-8 text-tag" />
            <span class="font-display text-xl font-extrabold tracking-tight text-ink">thriftory</span>
        </a>

        {{-- Pencarian (desktop) --}}
        <form action="{{ route('products.index') }}" method="GET" class="relative ml-2 hidden max-w-md flex-1 md:block" role="search">
            <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-faint" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
            <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari buku, laptop, jaket..." class="field rounded-full bg-paper pl-10" aria-label="Cari barang">
        </form>

        @auth
            <nav class="ml-auto hidden items-center gap-6 md:flex" aria-label="Menu utama">
                <a href="{{ route('products.index') }}" class="{{ $linkBase }} {{ request()->routeIs('products.index', 'products.show') ? $linkOn : $linkOff }}">Jelajah</a>
                <a href="{{ route('products.my') }}" class="{{ $linkBase }} {{ request()->routeIs('products.my') ? $linkOn : $linkOff }}">Barang saya</a>
                <a href="{{ route('orders.index') }}" class="{{ $linkBase }} {{ request()->routeIs('orders.*') ? $linkOn : $linkOff }}">
                    Pesanan
                    @if ($pendingIncoming > 0)
                        <span class="absolute -right-3 top-3.5 flex h-4 min-w-4 items-center justify-center rounded-full bg-bad px-1 text-[10px] font-bold text-white">{{ $pendingIncoming }}</span>
                    @endif
                </a>

                <a href="{{ route('products.create') }}" class="btn-tag btn-sm">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                    Jual barang
                </a>

                <x-dropdown align="right">
                    <x-slot name="trigger">
                        <button type="button" class="flex items-center gap-2 rounded-full border border-line bg-white py-1 pl-1 pr-3 text-sm font-semibold text-ink transition hover:border-ink/30" aria-label="Menu akun">
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-denim text-sm font-bold text-white">{{ mb_strtoupper(mb_substr($me->name, 0, 1)) }}</span>
                            <span class="max-w-[7rem] truncate">{{ $me->name }}</span>
                            <svg class="h-4 w-4 text-ink-faint" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="border-b border-line px-4 py-3">
                            <p class="truncate text-sm font-bold text-ink">{{ $me->name }}</p>
                            <p class="truncate text-xs text-ink-soft">{{ $me->email }}</p>
                        </div>
                        <x-dropdown-link :href="route('dashboard')">Dashboard</x-dropdown-link>
                        <x-dropdown-link :href="route('orders.incoming')">Pesanan masuk</x-dropdown-link>
                        <x-dropdown-link :href="route('profile.edit')">Profil</x-dropdown-link>
                        @if ($me->is_admin)
                            <x-dropdown-link :href="route('categories.index')">Kelola kategori</x-dropdown-link>
                        @endif
                        <form method="POST" action="{{ route('logout') }}" class="border-t border-line">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">Keluar</x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </nav>
        @else
            <nav class="ml-auto hidden items-center gap-2 md:flex" aria-label="Menu tamu">
                <a href="{{ route('products.index') }}" class="px-3 text-sm font-semibold text-ink-soft hover:text-ink">Jelajah</a>
                <a href="{{ route('login') }}" class="btn-ghost btn-sm">Masuk</a>
                <a href="{{ route('register') }}" class="btn-primary btn-sm">Daftar</a>
            </nav>
        @endauth

        {{-- Aksi mobile --}}
        <div class="ml-auto flex items-center gap-2 md:hidden">
            <button type="button" @click="search = ! search; $nextTick(() => $refs.mobileSearch.focus())" class="flex h-10 w-10 items-center justify-center rounded-full text-ink hover:bg-paper" aria-label="Cari barang">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
            </button>
            @guest
                <a href="{{ route('login') }}" class="btn-ghost btn-sm">Masuk</a>
                <a href="{{ route('register') }}" class="btn-primary btn-sm">Daftar</a>
            @endguest
        </div>
    </div>

    {{-- Pencarian (mobile) --}}
    <form x-show="search" x-cloak x-transition action="{{ route('products.index') }}" method="GET" class="border-t border-line px-4 py-3 md:hidden" role="search">
        <input x-ref="mobileSearch" type="search" name="search" value="{{ request('search') }}" placeholder="Cari buku, laptop, jaket..." class="field rounded-full bg-paper" aria-label="Cari barang">
    </form>
</header>

{{-- Navigasi bawah (mobile, hanya setelah login) --}}
@auth
    <nav x-data="{ account: false }" class="fixed inset-x-0 bottom-0 z-40 border-t border-line bg-white/95 backdrop-blur md:hidden" style="padding-bottom: env(safe-area-inset-bottom)" aria-label="Navigasi bawah">
        @php
            $tab = 'flex flex-col items-center justify-center gap-0.5 py-2 text-[11px] font-semibold transition';
        @endphp
        <div class="grid grid-cols-5 items-end">
            <a href="{{ route('products.index') }}" class="{{ $tab }} {{ request()->routeIs('products.index', 'products.show', 'home') ? 'text-ink' : 'text-ink-faint' }}">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                Jelajah
            </a>
            <a href="{{ route('dashboard') }}" class="{{ $tab }} {{ request()->routeIs('dashboard') ? 'text-ink' : 'text-ink-faint' }}">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 11 12 4l8 7v9H4v-9Z"/></svg>
                Dashboard
            </a>
            <a href="{{ route('products.create') }}" class="flex flex-col items-center pb-2 text-[11px] font-semibold text-ink" aria-label="Jual barang">
                <span class="-mt-5 flex h-14 w-14 items-center justify-center rounded-full border-4 border-white bg-tag text-ink shadow-lift">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                </span>
                Jual
            </a>
            <a href="{{ route('orders.index') }}" class="{{ $tab }} relative {{ request()->routeIs('orders.*') ? 'text-ink' : 'text-ink-faint' }}">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 7h12l-1 13H7L6 7Z"/><path d="M9 7a3 3 0 0 1 6 0"/></svg>
                Pesanan
                @if ($pendingIncoming > 0)
                    <span class="absolute right-[22%] top-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-bad px-1 text-[10px] font-bold text-white">{{ $pendingIncoming }}</span>
                @endif
            </a>
            <button type="button" @click="account = true" class="{{ $tab }} {{ request()->routeIs('profile.*', 'products.my', 'categories.*') ? 'text-ink' : 'text-ink-faint' }}">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
                Akun
            </button>
        </div>

        {{-- Lembar akun --}}
        <div x-show="account" x-cloak class="fixed inset-0 z-50" @keydown.escape.window="account = false">
            <div x-show="account" x-transition.opacity @click="account = false" class="absolute inset-0 bg-ink/50"></div>
            <div x-show="account"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="translate-y-full"
                 x-transition:enter-end="translate-y-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="translate-y-0"
                 x-transition:leave-end="translate-y-full"
                 class="absolute inset-x-0 bottom-0 rounded-t-3xl bg-white px-5 pt-3" style="padding-bottom: calc(1.25rem + env(safe-area-inset-bottom))">
                <div class="mx-auto mb-4 h-1 w-10 rounded-full bg-line"></div>
                <div class="mb-3 flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-full bg-denim text-base font-bold text-white">{{ mb_strtoupper(mb_substr($me->name, 0, 1)) }}</span>
                    <div class="min-w-0">
                        <p class="truncate font-bold text-ink">{{ $me->name }}</p>
                        <p class="truncate text-sm text-ink-soft">{{ $me->email }}</p>
                    </div>
                </div>
                <div class="divide-y divide-line text-[15px] font-semibold">
                    <a href="{{ route('products.my') }}" class="block py-3.5">Barang saya</a>
                    <a href="{{ route('orders.incoming') }}" class="flex items-center justify-between py-3.5">
                        Pesanan masuk
                        @if ($pendingIncoming > 0)
                            <span class="rounded-full bg-bad px-2 py-0.5 text-xs text-white">{{ $pendingIncoming }}</span>
                        @endif
                    </a>
                    <a href="{{ route('profile.edit') }}" class="block py-3.5">Profil</a>
                    @if ($me->is_admin)
                        <a href="{{ route('categories.index') }}" class="block py-3.5">Kelola kategori</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block w-full py-3.5 text-left text-bad">Keluar</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>
@endauth
