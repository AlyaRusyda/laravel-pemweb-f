{{-- Tab Pembelian / Penjualan + filter status. Variabel: $mode ('buy'|'sell'), $counts, $status --}}
@php
    $me = auth()->user();
    $pendingIncoming = \App\Models\Order::where('status', 'pending')
        ->whereHas('product', function ($q) use ($me) {
            $q->where('user_id', $me->id);
        })->count();

    $routeName = $mode === 'buy' ? 'orders.index' : 'orders.incoming';
    $total = collect($counts)->sum();
@endphp

<div class="mb-6 inline-flex rounded-full border border-line bg-white p-1" role="tablist">
    <a href="{{ route('orders.index') }}" role="tab" aria-selected="{{ $mode === 'buy' ? 'true' : 'false' }}"
       class="rounded-full px-5 py-2 text-sm font-semibold transition {{ $mode === 'buy' ? 'bg-ink text-white' : 'text-ink-soft hover:text-ink' }}">Pembelian</a>
    <a href="{{ route('orders.incoming') }}" role="tab" aria-selected="{{ $mode === 'sell' ? 'true' : 'false' }}"
       class="flex items-center gap-2 rounded-full px-5 py-2 text-sm font-semibold transition {{ $mode === 'sell' ? 'bg-ink text-white' : 'text-ink-soft hover:text-ink' }}">
        Penjualan
        @if ($pendingIncoming > 0)
            <span class="flex h-5 min-w-5 items-center justify-center rounded-full bg-bad px-1 text-[11px] font-bold text-white">{{ $pendingIncoming }}</span>
        @endif
    </a>
</div>

<div class="-mx-4 mb-5 flex gap-2 overflow-x-auto px-4 pb-1 sm:mx-0 sm:px-0">
    <a href="{{ route($routeName) }}" class="chip shrink-0 {{ ! $status || ! array_key_exists($status, \App\Models\Order::STATUSES) ? 'chip-active' : '' }}">
        Semua <span class="text-xs opacity-70">{{ $total }}</span>
    </a>
    @foreach (\App\Models\Order::STATUSES as $key => $label)
        <a href="{{ route($routeName, ['status' => $key]) }}" class="chip shrink-0 {{ $status === $key ? 'chip-active' : '' }}">
            {{ $label }} <span class="text-xs opacity-70">{{ $counts[$key] ?? 0 }}</span>
        </a>
    @endforeach
</div>
