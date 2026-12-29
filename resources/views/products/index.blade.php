<x-app-layout title="Jelajah barang">
    @php
        $conditions = \App\Models\Product::CONDITIONS;

        // Chip filter aktif, masing-masing bisa dilepas satu per satu
        $chips = [];
        if (request()->filled('search')) {
            $chips['search'] = '“' . request('search') . '”';
        }
        if (request()->filled('category')) {
            $activeCategory = $categories->firstWhere('id', (int) request('category'));
            if ($activeCategory) {
                $chips['category'] = $activeCategory->name;
            }
        }
        if (request()->filled('condition') && isset($conditions[request('condition')])) {
            $chips['condition'] = $conditions[request('condition')];
        }
        if (request()->filled('min_price')) {
            $chips['min_price'] = 'Min. Rp ' . number_format((int) request('min_price'), 0, ',', '.');
        }
        if (request()->filled('max_price')) {
            $chips['max_price'] = 'Maks. Rp ' . number_format((int) request('max_price'), 0, ',', '.');
        }

        $sidebarFilterCount = collect($chips)->except('search')->count();

        $categoryOptions = array_merge(
            [['', 'Semua kategori']],
            $categories->map(function ($c) {
                return [(string) $c->id, $c->name];
            })->all()
        );
        $conditionOptions = ['' => 'Semua kondisi'] + $conditions;
    @endphp

    <div x-data="{ filters: false }" class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-3xl font-extrabold sm:text-4xl">Jelajah barang</h1>
                <p class="mt-1 text-sm text-ink-soft">{{ $products->total() }} barang tersedia{{ count($chips) ? ' sesuai filter' : '' }}</p>
            </div>
            <a href="{{ route('products.create') }}" class="btn-tag hidden sm:inline-flex">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                Jual barang
            </a>
        </div>

        {{-- Pencarian, urutan, dan tombol filter (mobile) --}}
        <div class="mb-4 flex flex-col gap-3 sm:flex-row">
            <div class="relative flex-1">
                <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-faint" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                <input form="filter-form" type="search" name="search" value="{{ request('search') }}" placeholder="Cari nama atau deskripsi barang" class="field pl-10" aria-label="Cari barang">
            </div>
            <div class="flex gap-2">
                <select form="filter-form" name="sort" onchange="this.form.submit()" class="field w-full sm:w-52" aria-label="Urutkan">
                    <option value="latest" @selected(request('sort', 'latest') === 'latest')>Terbaru</option>
                    <option value="price_asc" @selected(request('sort') === 'price_asc')>Harga terendah</option>
                    <option value="price_desc" @selected(request('sort') === 'price_desc')>Harga tertinggi</option>
                </select>
                <button type="button" @click="filters = true" class="btn-ghost shrink-0 lg:hidden">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h16M7 12h10M10 18h4"/></svg>
                    Filter
                    @if ($sidebarFilterCount)
                        <span class="flex h-5 min-w-5 items-center justify-center rounded-full bg-ink px-1 text-[11px] text-white">{{ $sidebarFilterCount }}</span>
                    @endif
                </button>
            </div>
        </div>

        @if (count($chips))
            <div class="mb-5 flex flex-wrap items-center gap-2">
                @foreach ($chips as $key => $label)
                    <a href="{{ route('products.index', collect(request()->query())->except([$key, 'page'])->all()) }}" class="chip chip-active" aria-label="Hapus filter {{ $label }}">
                        {{ $label }}
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg>
                    </a>
                @endforeach
                <a href="{{ route('products.index') }}" class="px-2 text-sm font-semibold text-ink-soft underline underline-offset-4">Hapus semua</a>
            </div>
        @endif

        <div class="lg:flex lg:items-start lg:gap-8">
            {{-- Overlay filter (mobile) --}}
            <div x-show="filters" x-cloak x-transition.opacity @click="filters = false" class="fixed inset-0 z-[60] bg-ink/50 lg:hidden"></div>

            {{-- Filter: panel samping di desktop, lembar bawah di mobile --}}
            <aside :class="filters ? 'translate-y-0' : 'translate-y-full lg:translate-y-0'"
                   @keydown.escape.window="filters = false"
                   class="fixed inset-x-0 bottom-0 z-[70] max-h-[85vh] overflow-y-auto rounded-t-3xl bg-white p-5 pb-8 transition-transform duration-300 lg:sticky lg:inset-x-auto lg:bottom-auto lg:top-24 lg:z-auto lg:max-h-none lg:w-64 lg:shrink-0 lg:rounded-2xl lg:border lg:border-line lg:pb-5"
                   aria-label="Filter barang">
                <form id="filter-form" action="{{ route('products.index') }}" method="GET">
                    <div class="mb-4 flex items-center justify-between lg:hidden">
                        <h2 class="text-lg font-bold">Filter</h2>
                        <button type="button" @click="filters = false" class="rounded-full p-2 hover:bg-paper" aria-label="Tutup filter">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg>
                        </button>
                    </div>

                    <fieldset>
                        <legend class="mb-2 text-sm font-bold">Kategori</legend>
                        <div class="space-y-0.5">
                            @foreach ($categoryOptions as [$value, $label])
                                <label class="block cursor-pointer">
                                    <input type="radio" name="category" value="{{ $value }}" class="peer sr-only" onchange="this.form.submit()" @checked((string) request('category') === (string) $value)>
                                    <span class="block rounded-lg px-3 py-2 text-sm text-ink-soft transition hover:bg-paper peer-checked:bg-denim-wash peer-checked:font-semibold peer-checked:text-denim peer-focus-visible:ring-2 peer-focus-visible:ring-denim">{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>

                    <fieldset class="mt-5 border-t border-line pt-5">
                        <legend class="mb-2 text-sm font-bold">Kondisi</legend>
                        <div class="space-y-0.5">
                            @foreach ($conditionOptions as $value => $label)
                                <label class="block cursor-pointer">
                                    <input type="radio" name="condition" value="{{ $value }}" class="peer sr-only" onchange="this.form.submit()" @checked((string) request('condition') === (string) $value)>
                                    <span class="block rounded-lg px-3 py-2 text-sm text-ink-soft transition hover:bg-paper peer-checked:bg-denim-wash peer-checked:font-semibold peer-checked:text-denim peer-focus-visible:ring-2 peer-focus-visible:ring-denim">{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>

                    <fieldset class="mt-5 border-t border-line pt-5">
                        <legend class="mb-2 text-sm font-bold">Rentang harga</legend>
                        <div class="flex items-center gap-2">
                            <input type="number" name="min_price" value="{{ request('min_price') }}" min="0" step="1000" inputmode="numeric" placeholder="Min" class="field px-3" aria-label="Harga minimum (Rp)">
                            <span class="text-ink-faint">–</span>
                            <input type="number" name="max_price" value="{{ request('max_price') }}" min="0" step="1000" inputmode="numeric" placeholder="Maks" class="field px-3" aria-label="Harga maksimum (Rp)">
                        </div>
                        @error('min_price') <p class="mt-1 text-xs font-medium text-bad">{{ $message }}</p> @enderror
                        @error('max_price') <p class="mt-1 text-xs font-medium text-bad">{{ $message }}</p> @enderror
                    </fieldset>

                    <div class="mt-6 flex gap-2">
                        <button type="submit" class="btn-primary flex-1">Terapkan</button>
                        @if (count($chips))
                            <a href="{{ route('products.index') }}" class="btn-ghost">Reset</a>
                        @endif
                    </div>
                </form>
            </aside>

            {{-- Hasil --}}
            <div class="mt-2 min-w-0 flex-1 lg:mt-0">
                @if ($products->isNotEmpty())
                    <div class="grid grid-cols-2 gap-3 sm:gap-5 xl:grid-cols-3">
                        @foreach ($products as $product)
                            <x-product-card :product="$product" />
                        @endforeach
                    </div>

                    <div class="mt-8">{{ $products->links() }}</div>
                @else
                    <div class="rounded-2xl border border-dashed border-line bg-white px-6 py-16 text-center">
                        <p class="text-lg font-bold">Tidak ada barang yang cocok</p>
                        <p class="mx-auto mt-1 max-w-sm text-sm text-ink-soft">
                            {{ count($chips) ? 'Coba longgarkan filter atau ganti kata kunci pencarian.' : 'Belum ada barang yang dipasang. Jadilah yang pertama.' }}
                        </p>
                        @if (count($chips))
                            <a href="{{ route('products.index') }}" class="btn-ghost mt-5">Hapus semua filter</a>
                        @else
                            <a href="{{ route('products.create') }}" class="btn-tag mt-5">Pasang barang</a>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
