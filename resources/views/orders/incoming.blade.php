<x-app-layout title="Pesanan: penjualan">
    <div class="mx-auto max-w-4xl px-4 py-8 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-extrabold sm:text-4xl">Pesanan</h1>
        <p class="mb-6 mt-1 text-sm text-ink-soft">Pesanan dari pembeli untuk barang yang kamu jual.</p>

        @include('orders._tabs', ['mode' => 'sell'])

        @if ($orders->isNotEmpty())
            <ul class="space-y-4">
                @foreach ($orders as $order)
                    @php
                        $buyer = $order->buyer;
                        $waText = urlencode('Halo, soal pesanan "' . $order->product->title . '" di Thriftory.');
                    @endphp
                    <li class="rounded-2xl border bg-white p-4 sm:p-5 {{ $order->status === 'pending' ? 'border-tag' : 'border-line' }}">
                        <div class="flex gap-4">
                            <a href="{{ route('products.show', $order->product) }}" class="h-20 w-20 shrink-0 overflow-hidden rounded-xl bg-paper sm:h-24 sm:w-24">
                                <x-product-image :product="$order->product" class="!text-3xl" />
                            </a>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-start justify-between gap-2">
                                    <a href="{{ route('products.show', $order->product) }}" class="line-clamp-2 min-w-0 flex-1 basis-40 font-bold leading-snug hover:underline">{{ $order->product->title }}</a>
                                    <x-order-status :status="$order->status" />
                                </div>
                                <p class="mt-1 text-sm text-ink-soft">Pembeli: <span class="font-semibold text-ink">{{ $buyer->name }}</span></p>
                                <p class="mt-2 font-display text-lg font-extrabold">{{ $order->formatted_total }}</p>
                                <p class="text-xs text-ink-faint">Masuk {{ $order->created_at->translatedFormat('d F Y, H:i') }}</p>
                            </div>
                        </div>

                        @if ($order->note)
                            <p class="mt-4 rounded-xl bg-paper px-4 py-3 text-sm text-ink-soft"><span class="font-semibold text-ink">Catatan pembeli:</span> {{ $order->note }}</p>
                        @endif

                        @if ($order->seller_note)
                            <p class="mt-3 rounded-xl bg-denim-wash px-4 py-3 text-sm text-ink-soft"><span class="font-semibold text-denim">Pesanmu ke pembeli:</span> {{ $order->seller_note }}</p>
                        @endif

                        @if (in_array($order->status, ['pending', 'confirmed']))
                            <div class="mt-4 flex flex-wrap gap-2 border-t border-line pt-4">
                                @if ($order->status === 'pending')
                                    <x-confirm-form :action="route('orders.update', $order)" method="PATCH" :fields="['status' => 'confirmed']"
                                        title="Terima pesanan ini?"
                                        message="Barang akan berubah menjadi Terjual. Pesanan lain yang menunggu untuk barang ini otomatis dibatalkan."
                                        :textarea="['name' => 'seller_note', 'label' => 'Pesan untuk pembeli', 'placeholder' => 'Contoh: Ketemu di depan perpustakaan kampus, Jumat jam 14.00. Bisa bayar tunai.', 'required' => true]"
                                        confirm="Ya, terima" class="btn-primary btn-sm">Terima pesanan</x-confirm-form>
                                    <x-confirm-form :action="route('orders.update', $order)" method="PATCH" :fields="['status' => 'cancelled']" tone="danger"
                                        title="Tolak pesanan ini?"
                                        message="Pembeli akan melihat pesanannya berstatus Dibatalkan."
                                        :textarea="['name' => 'seller_note', 'label' => 'Alasan (opsional)', 'placeholder' => 'Contoh: Maaf, barang sudah dijanjikan ke orang lain.']"
                                        confirm="Ya, tolak" class="btn-danger-ghost btn-sm">Tolak</x-confirm-form>
                                @else
                                    <x-confirm-form :action="route('orders.update', $order)" method="PATCH" :fields="['status' => 'completed']"
                                        title="Tandai transaksi selesai?"
                                        message="Lakukan ini setelah barang diserahkan kepada pembeli."
                                        confirm="Ya, selesai" class="btn-primary btn-sm">Tandai selesai</x-confirm-form>
                                    <x-confirm-form :action="route('orders.update', $order)" method="PATCH" :fields="['status' => 'cancelled']" tone="danger"
                                        title="Batalkan transaksi ini?"
                                        message="Pesanan menjadi Dibatalkan dan barang kembali tersedia di katalog."
                                        :textarea="['name' => 'seller_note', 'label' => 'Alasan (opsional)', 'placeholder' => 'Contoh: Pembeli tidak bisa bertemu.']"
                                        confirm="Ya, batalkan" class="btn-danger-ghost btn-sm">Batalkan</x-confirm-form>
                                @endif

                                @if ($buyer->whatsapp_number)
                                    <a href="https://wa.me/{{ $buyer->whatsapp_number }}?text={{ $waText }}" target="_blank" rel="noopener" class="btn-ghost btn-sm">Hubungi pembeli</a>
                                @endif
                            </div>
                        @endif
                    </li>
                @endforeach
            </ul>

            <div class="mt-6">{{ $orders->links() }}</div>
        @else
            <div class="rounded-2xl border border-dashed border-line bg-white px-6 py-16 text-center">
                <p class="text-lg font-bold">{{ $status ? 'Tidak ada pesanan dengan status ini' : 'Belum ada pesanan masuk' }}</p>
                <p class="mx-auto mt-1 max-w-sm text-sm text-ink-soft">Saat pembeli memesan barangmu, pesanannya muncul di sini untuk kamu konfirmasi.</p>
                <a href="{{ route('products.my') }}" class="btn-ghost mt-5">Lihat barang saya</a>
            </div>
        @endif
    </div>
</x-app-layout>
