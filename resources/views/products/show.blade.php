<x-app-layout :title="$product->title">
    @php
        $isOwner = auth()->check() && auth()->id() === $product->user_id;
        $sold = ! $product->isAvailable();
        $waNumber = $product->user->whatsapp_number;
        $waText = urlencode('Halo, saya tertarik dengan "' . $product->title . '" di Thriftory.');
    @endphp

    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
        <nav class="mb-5 flex items-center gap-2 text-sm text-ink-soft" aria-label="Breadcrumb">
            <a href="{{ route('products.index') }}" class="font-semibold hover:text-ink">Jelajah</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('products.index', ['category' => $product->category_id]) }}" class="hover:text-ink">{{ $product->category->name }}</a>
        </nav>

        <div class="grid gap-8 lg:grid-cols-[1.05fr_.95fr] lg:gap-12">
            {{-- Foto --}}
            <div>
                <div class="relative aspect-square overflow-hidden rounded-2xl border border-line bg-paper lg:sticky lg:top-24">
                    <x-product-image :product="$product" class="{{ $sold ? 'grayscale' : '' }}" />
                    @if ($sold)
                        <span class="absolute left-4 top-4 rounded-full bg-ink px-3.5 py-1.5 text-sm font-bold text-white">Terjual</span>
                    @endif
                </div>
            </div>

            {{-- Informasi --}}
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold {{ $sold ? 'bg-paper text-ink-soft' : 'bg-ok-wash text-ok' }}">
                        <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                        {{ $sold ? 'Terjual' : 'Tersedia' }}
                    </span>
                    <span class="text-sm text-ink-soft">Dipasang {{ $product->created_at->diffForHumans() }}</span>
                </div>

                <h1 class="mt-3 text-3xl font-extrabold leading-tight sm:text-4xl">{{ $product->title }}</h1>

                <div class="mt-5">
                    <span class="tag-price tag-price-lg">{{ $product->formatted_price }}</span>
                </div>

                <dl class="mt-6 grid grid-cols-2 gap-x-6 gap-y-3 border-y border-line py-5 text-sm">
                    <div>
                        <dt class="text-ink-soft">Kondisi</dt>
                        <dd class="mt-0.5 font-semibold">{{ $product->condition_label }}</dd>
                    </div>
                    <div>
                        <dt class="text-ink-soft">Kategori</dt>
                        <dd class="mt-0.5 font-semibold">{{ $product->category->name }}</dd>
                    </div>
                </dl>

                <div class="mt-5">
                    <h2 class="text-base font-bold">Deskripsi</h2>
                    <p class="mt-2 max-w-prose whitespace-pre-line text-[15px] leading-relaxed text-ink-soft">{{ $product->description }}</p>
                </div>

                {{-- Penjual --}}
                <div class="mt-6 flex items-center gap-3 rounded-2xl border border-line bg-white p-4">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-denim text-lg font-bold text-white">{{ mb_strtoupper(mb_substr($product->user->name, 0, 1)) }}</span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate font-bold">{{ $product->user->name }}{{ $isOwner ? ' (kamu)' : '' }}</p>
                        <p class="text-sm text-ink-soft">{{ $sellerActive }} barang tersedia, bergabung {{ $product->user->created_at->translatedFormat('F Y') }}</p>
                    </div>
                    @auth
                        @if (! $isOwner && $waNumber)
                            <a href="https://wa.me/{{ $waNumber }}?text={{ $waText }}" target="_blank" rel="noopener" class="btn-ghost btn-sm shrink-0">WhatsApp</a>
                        @endif
                    @endauth
                </div>

                {{-- Aksi --}}
                <div class="mt-6">
                    @guest
                        <div class="rounded-2xl bg-tag-wash p-5">
                            <p class="font-bold">Mau memesan barang ini?</p>
                            <p class="mt-1 text-sm text-ink-soft">Masuk dulu supaya penjual tahu siapa yang memesan.</p>
                            <div class="mt-4 flex gap-2">
                                <a href="{{ route('login') }}" class="btn-primary">Masuk</a>
                                <a href="{{ route('register') }}" class="btn-ghost">Daftar</a>
                            </div>
                        </div>
                    @else
                        @if ($isOwner)
                            @if ($pendingCount > 0)
                                <a href="{{ route('orders.incoming', ['status' => 'pending']) }}" class="mb-3 flex items-center justify-between rounded-2xl bg-wait-wash p-4 text-sm font-semibold text-wait">
                                    <span>{{ $pendingCount }} pesanan menunggu konfirmasimu</span>
                                    <span class="underline underline-offset-4">Tinjau</span>
                                </a>
                            @endif

                            @if ($sold)
                                <p class="rounded-2xl bg-paper p-4 text-sm text-ink-soft">Barang ini sudah terjual, jadi tidak bisa diubah atau dihapus karena tercatat di riwayat transaksi.</p>
                            @else
                                <div class="flex flex-wrap gap-2">
                                    <a href="{{ route('products.edit', $product) }}" class="btn-primary flex-1">Ubah barang</a>
                                    <x-confirm-form :action="route('products.destroy', $product)" method="DELETE" tone="danger"
                                        title="Hapus barang ini?"
                                        message="Barang akan hilang dari katalog. Tindakan ini tidak bisa dibatalkan."
                                        confirm="Ya, hapus" class="btn-danger-ghost h-full">Hapus</x-confirm-form>
                                </div>
                            @endif
                        @elseif ($sold)
                            @if ($myOrder && $myOrder->status === 'confirmed')
                                <div class="rounded-2xl bg-denim-wash p-5">
                                    <p class="font-bold text-denim">Pesananmu sudah dikonfirmasi penjual</p>
                                    <p class="mt-1 text-sm text-ink-soft">Atur serah terima barang dengan penjual.</p>
                                    <a href="{{ route('orders.index') }}" class="btn-primary mt-4">Lihat pesanan</a>
                                </div>
                            @else
                                <button type="button" disabled class="btn-ghost w-full py-3.5">Barang sudah terjual</button>
                            @endif
                        @elseif ($myOrder)
                            <div class="rounded-2xl bg-wait-wash p-5">
                                <p class="font-bold text-wait">Pesananmu menunggu konfirmasi penjual</p>
                                <p class="mt-1 text-sm text-ink-soft">Barang tetap tampil sampai penjual menerima satu pesanan.</p>
                                <div class="mt-4 flex flex-wrap gap-2">
                                    <a href="{{ route('orders.index') }}" class="btn-primary btn-sm">Lihat pesanan</a>
                                    <x-confirm-form :action="route('orders.destroy', $myOrder)" method="DELETE" tone="danger"
                                        title="Batalkan pesanan?"
                                        message="Pesananmu untuk barang ini akan dibatalkan."
                                        confirm="Ya, batalkan" class="btn-danger-ghost btn-sm">Batalkan</x-confirm-form>
                                </div>
                            </div>
                        @else
                            <div x-data="{ open: {{ $errors->has('note') ? 'true' : 'false' }}, busy: false }">
                                <button type="button" x-show="!open" @click="open = true; $nextTick(() => $refs.note.focus())" class="btn-primary w-full py-3.5 text-base">Pesan barang ini</button>

                                <form x-show="open" x-cloak x-transition action="{{ route('orders.store', $product) }}" method="POST"
                                      @submit="busy = true"
                                      class="rounded-2xl border border-line bg-white p-5">
                                    @csrf
                                    <label for="note" class="label">Catatan untuk penjual <span class="font-normal text-ink-soft">(opsional)</span></label>
                                    <textarea x-ref="note" id="note" name="note" rows="3" maxlength="500" placeholder="Contoh: Bisa bertemu di perpustakaan kampus hari Jumat?" class="field">{{ old('note') }}</textarea>
                                    <x-input-error :messages="$errors->get('note')" />
                                    <p class="hint">Barang belum dianggap terjual sampai penjual mengonfirmasi pesananmu.</p>

                                    <div class="mt-4 flex gap-2">
                                        <button type="submit" :disabled="busy" class="btn-primary flex-1">Kirim pesanan</button>
                                        <button type="button" @click="open = false" class="btn-ghost">Batal</button>
                                    </div>
                                </form>
                            </div>
                        @endif
                    @endguest
                </div>
            </div>
        </div>

        @if ($moreFromSeller->isNotEmpty())
            <section class="mt-14">
                <h2 class="mb-5 text-xl font-extrabold">Barang lain dari {{ $product->user->name }}</h2>
                <div class="grid grid-cols-2 gap-3 sm:gap-5 lg:grid-cols-4">
                    @foreach ($moreFromSeller as $other)
                        <x-product-card :product="$other" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-app-layout>
