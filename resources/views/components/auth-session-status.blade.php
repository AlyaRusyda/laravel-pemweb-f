@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'rounded-xl bg-ok-wash px-4 py-3 text-sm font-medium text-ok']) }}>
        {{ $status }}
    </div>
@endif
