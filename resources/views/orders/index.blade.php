<x-app-layout title="Pesanan: pembelian">
    <div class="mx-auto max-w-4xl px-4 py-8 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-extrabold sm:text-4xl">Pesanan</h1>
        <p class="mb-6 mt-1 text-sm text-ink-soft">Barang yang kamu pesan dari penjual lain.</p>

        @include('orders._tabs', ['mode' => 'buy'])

        @if ($orders->isNotEmpty())
            <ul class="space-y-4">
                @foreach ($orders as $order)
                    @php
                        $seller = $order->product->user;
                        $waText = urlencode('Halo, saya pembeli "' . $order->product->title . '" di Thriftory.');
                    @endphp
                    <li class="rounded-2xl border border-line bg-white p-4 sm:p-5">
                        <div class="flex gap-4">
                            <a href="{{ route('products.show', $order->product) }}" class="h-20 w-20 shrink-0 overflow-hidden rounded-xl bg-paper sm:h-24 sm:w-24">
                                <x-product-image :product="$order->product" class="!text-3xl" />
                            </a>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-start justify-between gap-2">
                                    <a href="{{ route('products.show', $order->product) }}" class="line-clamp-2 min-w-0 flex-1 basis-40 font-bold leading-snug hover:underline">{{ $order->product->title }}</a>
                                    <x-order-status :status="$order->status" />
                                </div>
                                <p class="mt-1 text-sm text-ink-soft">Penjual: {{ $seller->name }}</p>
                                <p class="mt-2 font-display text-lg font-extrabold">{{ $order->formatted_total }}</p>
                                <p class="text-xs text-ink-faint">Dipesan {{ $order->created_at->translatedFormat('d F Y, H:i') }}</p>
                            </div>
                        </div>

                        @if ($order->note)
                            <p class="mt-4 rounded-xl bg-paper px-4 py-3 text-sm text-ink-soft"><span class="font-semibold text-ink">Catatanmu:</span> {{ $order->note }}</p>
                        @endif

                        @if ($order->status === 'confirmed')
                            <div class="mt-4 rounded-xl bg-denim-wash px-4 py-3 text-sm">
                                <p class="font-semibold text-denim">Penjual menerima pesananmu</p>
                                @if ($order->seller_note)
                                    <p class="mt-1 text-ink-soft">{{ $order->seller_note }}</p>
                                @else
                                    <p class="mt-1 text-ink-soft">Atur serah terima barang dengan penjual.</p>
                                @endif
                            </div>
                        @elseif ($order->status === 'cancelled' && $order->seller_note)
                            <p class="mt-4 rounded-xl bg-bad-wash px-4 py-3 text-sm text-ink-soft"><span class="font-semibold text-bad">Pesan dari penjual:</span> {{ $order->seller_note }}</p>
                        @endif

                        @if (in_array($order->status, ['pending', 'confirmed', 'cancelled']))
                            <div class="mt-4 flex flex-wrap gap-2 border-t border-line pt-4">
                                @if ($order->status === 'confirmed' && $seller->whatsapp_number)
                                    <a href="https://wa.me/{{ $seller->whatsapp_number }}?text={{ $waText }}" target="_blank" rel="noopener" class="btn-primary btn-sm">Hubungi penjual</a>
                                @endif

                                @if ($order->status === 'pending')
                                    <x-confirm-form :action="route('orders.destroy', $order)" method="DELETE" tone="danger"
                                        title="Batalkan pesanan?"
                                        message="Pesananmu untuk barang ini akan dibatalkan. Kamu masih bisa memesannya lagi selama barang tersedia."
                                        confirm="Ya, batalkan" class="btn-danger-ghost btn-sm">Batalkan pesanan</x-confirm-form>
                                @elseif ($order->status === 'cancelled')
                                    <x-confirm-form :action="route('orders.destroy', $order)" method="DELETE" tone="danger"
                                        title="Hapus dari riwayat?"
                                        message="Pesanan yang dibatalkan ini akan dihapus dari riwayatmu."
                                        confirm="Ya, hapus" class="btn-ghost btn-sm">Hapus dari riwayat</x-confirm-form>
                                @endif
                            </div>
                        @endif
                    </li>
                @endforeach
            </ul>

            <div class="mt-6">{{ $orders->links() }}</div>
        @else
            <div class="rounded-2xl border border-dashed border-line bg-white px-6 py-16 text-center">
                <p class="text-lg font-bold">{{ $status ? 'Tidak ada pesanan dengan status ini' : 'Belum ada pembelian' }}</p>
                <p class="mx-auto mt-1 max-w-sm text-sm text-ink-soft">Pesanan yang kamu kirim ke penjual akan muncul di sini beserta statusnya.</p>
                <a href="{{ route('products.index') }}" class="btn-primary mt-5">Jelajah barang</a>
            </div>
        @endif
    </div>
</x-app-layout>
