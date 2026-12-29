@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="flex items-center justify-between gap-3">
        @if ($paginator->onFirstPage())
            <span class="btn-ghost btn-sm pointer-events-none opacity-40">Sebelumnya</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="btn-ghost btn-sm">Sebelumnya</a>
        @endif

        <p class="text-sm text-ink-soft">
            Halaman <span class="font-bold text-ink">{{ $paginator->currentPage() }}</span> dari {{ $paginator->lastPage() }}
        </p>

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="btn-ghost btn-sm">Berikutnya</a>
        @else
            <span class="btn-ghost btn-sm pointer-events-none opacity-40">Berikutnya</span>
        @endif
    </nav>
@endif
