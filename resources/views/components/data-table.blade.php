@props([
    'paginator' => null,
])

<div {{ $attributes->merge(['class' => 'rounded-3xl bg-surface border border-line shadow-card overflow-hidden']) }}>
    @if (isset($toolbar))
        <div class="p-4 sm:p-5 border-b border-line bg-surface-muted/45">
            {{ $toolbar }}
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            @if (isset($head))
                <thead class="bg-surface-muted/70 border-b border-line text-xs font-semibold uppercase tracking-wider text-ink-secondary">
                    {{ $head }}
                </thead>
            @endif
            <tbody class="divide-y divide-line/80 text-sm text-ink-body">
                {{ $slot }}
            </tbody>
        </table>
    </div>

    @if ($paginator && $paginator->hasPages())
        <div class="px-4 sm:px-6 py-4 border-t border-line bg-surface-muted/30 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <p class="text-xs sm:text-sm text-ink-secondary">
                Menampilkan <span class="font-semibold text-ink">{{ $paginator->firstItem() }}</span>–<span class="font-semibold text-ink">{{ $paginator->lastItem() }}</span> dari <span class="font-semibold text-ink">{{ $paginator->total() }}</span> data
            </p>
            <div>
                {{ $paginator->links() }}
            </div>
        </div>
    @endif
</div>

