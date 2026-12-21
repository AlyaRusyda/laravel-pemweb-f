@props(['product'])

@php($sold = $product->status === 'sold')

<a href="{{ route('products.show', $product) }}" class="group block overflow-hidden rounded-2xl border border-line bg-white transition duration-200 hover:-translate-y-0.5 hover:shadow-lift">
    <div class="relative aspect-[4/3] overflow-hidden bg-paper">
        <x-product-image :product="$product" class="{{ $sold ? 'grayscale ' : '' }}transition duration-300 group-hover:scale-[1.03]" />

        <span class="tag-price absolute bottom-3 left-0 drop-shadow-sm">{{ $product->formatted_price }}</span>

        @if ($sold)
            <span class="absolute right-3 top-3 rounded-full bg-ink px-2.5 py-1 text-xs font-semibold text-white">Terjual</span>
        @endif
    </div>

    <div class="p-4">
        <p class="text-xs font-medium text-ink-soft">{{ $product->category->name }}</p>
        <h3 class="mt-1 line-clamp-2 min-h-[2.75rem] text-base font-bold leading-snug text-ink">{{ $product->title }}</h3>
        <div class="mt-3 flex items-center justify-between gap-2 text-xs text-ink-soft">
            <span class="truncate">{{ $product->condition_label }}</span>
            <span class="shrink-0">{{ $product->created_at->diffForHumans(short: true) }}</span>
        </div>
    </div>
</a>
