<x-app-layout title="Ubah barang">
    <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-extrabold sm:text-4xl">Ubah barang</h1>
        <p class="mb-8 mt-1 text-sm text-ink-soft">{{ $product->title }}</p>

        @include('products._form')
    </div>
</x-app-layout>
