<x-app-layout title="Jual beli barang bekas mahasiswa">
    {{-- Hero --}}
    <section class="relative overflow-hidden border-b border-line bg-white">
        <div class="mx-auto grid max-w-7xl items-center gap-10 px-4 py-12 sm:px-6 md:py-16 lg:grid-cols-[1.1fr_.9fr] lg:px-8 lg:py-20">
            <div>
                <h1 class="text-4xl font-extrabold leading-[1.05] text-ink sm:text-5xl lg:text-6xl">
                    Barang bekas anak kampus, dicari dan dijual di satu tempat.
                </h1>
                <p class="mt-5 max-w-xl text-base leading-relaxed text-ink-soft sm:text-lg">
                    Buku, laptop, jaket, sampai perlengkapan kos dari sesama mahasiswa. Lihat kondisinya, kirim pesanan, dan pantau statusnya. Satu akun untuk membeli dan menjual.
                </p>

                <form action="{{ route('products.index') }}" method="GET" class="mt-8 flex max-w-xl gap-2" role="search">
                    <input type="search" name="search" placeholder="Cari barang, misalnya kalkulator" class="field h-12 flex-1 rounded-full bg-paper px-5" aria-label="Cari barang">
                    <button type="submit" class="btn-primary h-12 rounded-full px-6">Cari</button>
                </form>

                @if ($categories->isNotEmpty())
                    <div class="mt-5 flex flex-wrap gap-2">
                        @foreach ($categories as $category)
                            <a href="{{ route('products.index', ['category' => $category->id]) }}" class="chip">
                                {{ $category->name }}
                                <span class="text-xs text-ink-faint">{{ $category->available_count }}</span>
                            </a>
                        @endforeach
                    </div>
                @endif

                @guest
                    <p class="mt-8 text-sm text-ink-soft">
                        Punya barang yang sudah tidak terpakai?
                        <a href="{{ route('register') }}" class="font-semibold text-denim underline underline-offset-4">Daftar dan mulai jual</a>
                    </p>
                @endguest
            </div>

            {{-- Label harga yang menggantung dari barang terbaru --}}
            <div class="relative mx-auto hidden h-[27rem] w-full max-w-md lg:block">
                @foreach ($latest->take(3) as $i => $item)
                    @php
                        $pos = [
                            'left-0 top-6 -rotate-6 bg-white',
                            'right-0 top-32 rotate-3 bg-tag-wash',
                            'left-10 bottom-0 -rotate-2 bg-denim-wash',
                        ][$i];
                    @endphp
                    <a href="{{ route('products.show', $item) }}" class="group absolute w-60 rounded-2xl border border-line p-5 shadow-lift transition duration-300 hover:z-10 hover:-translate-y-1.5 hover:rotate-0 {{ $pos }}">
                        <span class="absolute -top-7 left-1/2 h-8 w-px bg-ink/25"></span>
                        <span class="mx-auto mb-4 block h-3 w-3 rounded-full bg-paper ring-1 ring-ink/20"></span>
                        <p class="text-xs font-medium text-ink-soft">{{ $item->category->name }}</p>
                        <p class="mt-1 line-clamp-2 min-h-[2.75rem] font-bold leading-snug text-ink">{{ $item->title }}</p>
                        <p class="mt-1 text-xs text-ink-soft">{{ $item->condition_label }}</p>
                        <span class="tag-price mt-4">{{ $item->formatted_price }}</span>
                    </a>
                @endforeach

                @if ($latest->isEmpty())
                    <div class="absolute inset-x-8 top-16 rotate-2 rounded-2xl border border-dashed border-ink/20 bg-paper p-8 text-center">
                        <span class="mx-auto mb-4 block h-3 w-3 rounded-full bg-white ring-1 ring-ink/20"></span>
                        <p class="font-bold text-ink">Belum ada barang</p>
                        <p class="mt-1 text-sm text-ink-soft">Barang pertama yang kamu pasang akan tergantung di sini.</p>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- Barang terbaru --}}
    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="mb-6 flex items-end justify-between gap-4">
            <div>
                <h2 class="text-2xl font-extrabold sm:text-3xl">Baru dipasang</h2>
                <p class="mt-1 text-sm text-ink-soft">{{ $availableTotal }} barang tersedia saat ini</p>
            </div>
            <a href="{{ route('products.index') }}" class="text-sm font-semibold text-denim underline underline-offset-4">Lihat semua</a>
        </div>

        @if ($latest->isNotEmpty())
            <div class="grid grid-cols-2 gap-3 sm:gap-5 lg:grid-cols-4">
                @foreach ($latest as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        @else
            <div class="rounded-2xl border border-dashed border-line bg-white px-6 py-14 text-center">
                <p class="font-bold">Belum ada barang yang dipasang</p>
                <p class="mt-1 text-sm text-ink-soft">Jadilah yang pertama menjual di Thriftory.</p>
                <a href="{{ auth()->check() ? route('products.create') : route('register') }}" class="btn-tag mt-5">Pasang barang</a>
            </div>
        @endif
    </section>

    {{-- Cara kerja --}}
    <section class="border-t border-line bg-white">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-extrabold sm:text-3xl">Cara kerjanya</h2>

            <div class="mt-8 grid gap-10 md:grid-cols-2 md:gap-16">
                @php
                    $flows = [
                        'Saat kamu membeli' => [
                            'Cari dengan kata kunci, kategori, rentang harga, dan kondisi barang.',
                            'Kirim pesanan, boleh disertai catatan untuk penjual.',
                            'Penjual mengonfirmasi, lalu barang berubah menjadi Terjual.',
                            'Pantau statusnya di halaman Pesanan.',
                        ],
                        'Saat kamu menjual' => [
                            'Pasang barang dengan foto, harga, dan kondisi yang jujur.',
                            'Pesanan masuk muncul di halaman Pesanan, tab Penjualan.',
                            'Terima satu pesanan. Pesanan lain untuk barang itu otomatis dibatalkan.',
                            'Tandai selesai setelah barang diserahkan.',
                        ],
                    ];
                @endphp

                @foreach ($flows as $heading => $steps)
                    <div>
                        <h3 class="text-xl font-bold">{{ $heading }}</h3>
                        <ol class="mt-5 space-y-4 border-l-2 border-tag pl-6">
                            @foreach ($steps as $n => $step)
                                <li class="relative text-[15px] leading-relaxed text-ink-soft">
                                    <span class="absolute -left-[2.15rem] top-0 flex h-6 w-6 items-center justify-center rounded-full bg-tag text-xs font-extrabold text-ink">{{ $n + 1 }}</span>
                                    {{ $step }}
                                </li>
                            @endforeach
                        </ol>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-app-layout>
