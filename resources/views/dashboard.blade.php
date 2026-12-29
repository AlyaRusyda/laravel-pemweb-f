<x-app-layout title="Dashboard">
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-3xl font-extrabold sm:text-4xl">Halo, {{ \Illuminate\Support\Str::of(auth()->user()->name)->before(' ') }}</h1>
                <p class="mt-1 text-sm text-ink-soft">Ringkasan jual beli kamu di Thriftory.</p>
            </div>
            <a href="{{ route('products.create') }}" class="btn-tag">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                Jual barang
            </a>
        </div>

        {{-- Ringkasan --}}
        <div class="grid grid-cols-2 gap-px overflow-hidden rounded-2xl border border-line bg-line lg:grid-cols-4">
            <a href="{{ route('products.my') }}" class="bg-white p-5 transition hover:bg-paper">
                <p class="text-sm text-ink-soft">Barang tersedia</p>
                <p class="mt-2 font-display text-4xl font-extrabold">{{ $stats['available'] }}</p>
            </a>
            <a href="{{ route('products.my') }}" class="bg-white p-5 transition hover:bg-paper">
                <p class="text-sm text-ink-soft">Barang terjual</p>
                <p class="mt-2 font-display text-4xl font-extrabold">{{ $stats['sold'] }}</p>
            </a>
            <a href="{{ route('orders.incoming', ['status' => 'pending']) }}" class="p-5 transition {{ $stats['pending_incoming'] > 0 ? 'bg-tag-wash hover:brightness-95' : 'bg-white hover:bg-paper' }}">
                <p class="text-sm {{ $stats['pending_incoming'] > 0 ? 'font-semibold text-tag-deep' : 'text-ink-soft' }}">Pesanan perlu dikonfirmasi</p>
                <p class="mt-2 font-display text-4xl font-extrabold">{{ $stats['pending_incoming'] }}</p>
            </a>
            <a href="{{ route('orders.index') }}" class="bg-white p-5 transition hover:bg-paper">
                <p class="text-sm text-ink-soft">Pembelian berjalan</p>
                <p class="mt-2 font-display text-4xl font-extrabold">{{ $stats['active_purchases'] }}</p>
            </a>
        </div>

        <div class="mt-10 grid gap-10 lg:grid-cols-2">
            {{-- Sisi penjual --}}
            <section>
                <div class="mb-3 flex items-baseline justify-between gap-3">
                    <h2 class="text-xl font-extrabold">Pesanan masuk</h2>
                    <a href="{{ route('orders.incoming') }}" class="text-sm font-semibold text-denim underline underline-offset-4">Lihat semua</a>
                </div>
                <p class="mb-3 text-sm text-ink-soft">Nilai penjualan terkonfirmasi: <span class="font-bold text-ink">Rp {{ number_format($stats['revenue'], 0, ',', '.') }}</span></p>

                @if ($incomingOrders->isNotEmpty())
                    <ul class="divide-y divide-line overflow-hidden rounded-2xl border border-line bg-white">
                        @foreach ($incomingOrders as $order)
                            <li>
                                <a href="{{ route('orders.incoming', ['status' => $order->status]) }}" class="flex items-center gap-3 p-4 transition hover:bg-paper">
                                    <span class="h-12 w-12 shrink-0 overflow-hidden rounded-lg bg-paper"><x-product-image :product="$order->product" class="!text-xl" /></span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block truncate font-semibold">{{ $order->product->title }}</span>
                                        <span class="block truncate text-sm text-ink-soft">{{ $order->buyer->name }}, {{ $order->formatted_total }}</span>
                                    </span>
                                    <x-order-status :status="$order->status" class="shrink-0" />
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="rounded-2xl border border-dashed border-line bg-white px-6 py-10 text-center text-sm text-ink-soft">
                        Belum ada pesanan masuk. Pasang barang agar pembeli bisa memesan.
                    </div>
                @endif
            </section>

            {{-- Sisi pembeli --}}
            <section>
                <div class="mb-3 flex items-baseline justify-between gap-3">
                    <h2 class="text-xl font-extrabold">Pembelian terbaru</h2>
                    <a href="{{ route('orders.index') }}" class="text-sm font-semibold text-denim underline underline-offset-4">Lihat semua</a>
                </div>
                <p class="mb-3 text-sm text-ink-soft">Barang yang kamu pesan dari penjual lain.</p>

                @if ($purchases->isNotEmpty())
                    <ul class="divide-y divide-line overflow-hidden rounded-2xl border border-line bg-white">
                        @foreach ($purchases as $order)
                            <li>
                                <a href="{{ route('orders.index', ['status' => $order->status]) }}" class="flex items-center gap-3 p-4 transition hover:bg-paper">
                                    <span class="h-12 w-12 shrink-0 overflow-hidden rounded-lg bg-paper"><x-product-image :product="$order->product" class="!text-xl" /></span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block truncate font-semibold">{{ $order->product->title }}</span>
                                        <span class="block truncate text-sm text-ink-soft">{{ $order->product->user->name }}, {{ $order->formatted_total }}</span>
                                    </span>
                                    <x-order-status :status="$order->status" class="shrink-0" />
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="rounded-2xl border border-dashed border-line bg-white px-6 py-10 text-center text-sm text-ink-soft">
                        Belum ada pembelian.
                        <a href="{{ route('products.index') }}" class="font-semibold text-denim underline underline-offset-4">Jelajah barang</a>
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
