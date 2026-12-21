{{-- Foto barang; bila belum ada foto tampil blok warna dengan inisial kategori --}}
@props(['product'])

@if ($product->image_url)
    <img src="{{ $product->image_url }}" alt="{{ $product->title }}" loading="lazy" {{ $attributes->merge(['class' => 'h-full w-full object-cover']) }}>
@else
    @php
        $palettes = ['bg-denim-wash text-denim', 'bg-tag-wash text-tag-deep', 'bg-ok-wash text-ok', 'bg-bad-wash text-bad', 'bg-paper text-ink-soft'];
        $palette = $palettes[$product->category_id % count($palettes)];
    @endphp
    <div role="img" aria-label="{{ $product->title }} (belum ada foto)" {{ $attributes->merge(['class' => 'flex h-full w-full items-center justify-center font-display text-5xl font-extrabold ' . $palette]) }}>
        {{ mb_strtoupper(mb_substr($product->category->name ?? $product->title, 0, 1)) }}
    </div>
@endif
