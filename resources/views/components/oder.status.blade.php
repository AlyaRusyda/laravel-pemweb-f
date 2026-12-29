@props(['status'])

@php
    $styles = [
        'pending'   => 'bg-wait-wash text-wait',
        'confirmed' => 'bg-denim-wash text-denim',
        'completed' => 'bg-ok-wash text-ok',
        'cancelled' => 'bg-bad-wash text-bad',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold ' . ($styles[$status] ?? 'bg-paper text-ink-soft')]) }}>
    <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
    {{ \App\Models\Order::STATUSES[$status] ?? $status }}
</span>
git 