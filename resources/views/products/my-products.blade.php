<x-app-layout title="Barang saya">
    <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-3xl font-extrabold sm:text-4xl">Barang saya</h1>
                <p class="mt-1 text-sm text-ink-soft">{{ $counts['available'] }} tersedia, {{ $counts['sold'] }} terjual</p>
            </div>
            <a href="{{ route('products.create') }}" class="btn-tag">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                Jual barang
            </a>
        </div>

        @if ($products->isNotEmpty())
            <ul class="divide-y divide-line overflow-hidden rounded-2xl border border-line bg-white">
                @foreach ($products as $product)
                    <li class="flex flex-wrap items-center gap-x-4 gap-y-3 p-4">
                        <a href="{{ route('products.show', $product) }}" class="h-20 w-20 shrink-0 overflow-hidden rounded-xl bg-paper">
                            <x-product-image :product="$product" class="{{ $product->isAvailable() ? '' : 'grayscale' }} !text-3xl" />
                        </a>

                        <div class="min-w-0 flex-1 basis-48">
                            <a href="{{ route('products.show', $product) }}" class="line-clamp-2 font-bold leading-snug hover:underline">{{ $product->title }}</a>
                            <p class="mt-0.5 text-sm text-ink-soft">{{ $product->category->name }} &middot; {{ $product->condition_label }}</p>
                            <div class="mt-2 flex flex-wrap items-center gap-2">
                                <span class="font-display font-extrabold">{{ $product->formatted_price }}</span>
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $product->isAvailable() ? 'bg-ok-wash text-ok' : 'bg-paper text-ink-soft' }}">
                                    <span class="h-1.5 w-1.5 rounded-full bg-current"></span>{{ $product->isAvailable() ? 'Tersedia' : 'Terjual' }}
                                </span>
                                @if ($product->pending_orders_count > 0)
                                    <a href="{{ route('orders.incoming', ['status' => 'pending']) }}" class="rounded-full bg-wait-wash px-2.5 py-0.5 text-xs font-semibold text-wait">{{ $product->pending_orders_count }} pesanan menunggu</a>
                                @endif
                            </div>
                        </div>

                        @if ($product->isAvailable())
                            <div class="flex w-full gap-2 sm:w-auto">
                                <a href="{{ route('products.edit', $product) }}" class="btn-ghost btn-sm flex-1 sm:flex-none">Ubah</a>
                                <x-confirm-form :action="route('products.destroy', $product)" method="DELETE" tone="danger"
                                    title="Hapus “{{ \Illuminate\Support\Str::limit($product->title, 40) }}”?"
                                    message="Barang akan hilang dari katalog. Tindakan ini tidak bisa dibatalkan."
                                    confirm="Ya, hapus" class="btn-danger-ghost btn-sm">Hapus</x-confirm-form>
                            </div>
                        @endif
                    </li>
                @endforeach
            </ul>

            <div class="mt-6">{{ $products->links() }}</div>
        @else
            <div class="rounded-2xl border border-dashed border-line bg-white px-6 py-16 text-center">
                <p class="text-lg font-bold">Kamu belum memasang barang</p>
                <p class="mx-auto mt-1 max-w-sm text-sm text-ink-soft">Barang kuliah yang sudah tidak terpakai bisa dapat pemilik baru.</p>
                <a href="{{ route('products.create') }}" class="btn-tag mt-5">Pasang barang pertama</a>
            </div>
        @endif
    </div>
</x-app-layout>
