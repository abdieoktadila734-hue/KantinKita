@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="flex items-center gap-1.5">
        {{-- Sebelumnya --}}
        @if ($paginator->onFirstPage())
            <span
                aria-disabled="true"
                aria-label="Halaman sebelumnya"
                class="inline-flex h-11 w-11 items-center justify-center rounded-xl border border-line bg-surface-muted text-ink-muted opacity-55 cursor-not-allowed"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m15 18-6-6 6-6" />
                </svg>
            </span>
        @else
            <a
                href="{{ $paginator->previousPageUrl() }}"
                rel="prev"
                aria-label="Halaman sebelumnya"
                class="inline-flex h-11 w-11 items-center justify-center rounded-xl border border-line bg-surface text-ink-body hover:bg-surface-muted hover:text-ink transition-colors"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m15 18-6-6 6-6" />
                </svg>
            </a>
        @endif

        {{-- Ringkasan halaman untuk layar kecil --}}
        <span class="sm:hidden px-2 text-sm font-medium text-ink-secondary tabular-nums">
            {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}
        </span>

        {{-- Nomor halaman untuk layar besar --}}
        <div class="hidden sm:flex items-center gap-1.5">
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="inline-flex h-11 min-w-11 items-center justify-center px-2 text-sm font-medium text-ink-muted">
                        {{ $element }}
                    </span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span
                                aria-current="page"
                                aria-label="Halaman {{ $page }}, halaman aktif"
                                class="inline-flex h-11 min-w-11 items-center justify-center rounded-xl border border-brand bg-brand px-3 text-sm font-semibold text-on-brand tabular-nums"
                            >
                                {{ $page }}
                            </span>
                        @else
                            <a
                                href="{{ $url }}"
                                aria-label="Ke halaman {{ $page }}"
                                class="inline-flex h-11 min-w-11 items-center justify-center rounded-xl border border-line bg-surface px-3 text-sm font-medium text-ink-body hover:bg-surface-muted hover:text-ink transition-colors tabular-nums"
                            >
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach
        </div>

        {{-- Berikutnya --}}
        @if ($paginator->hasMorePages())
            <a
                href="{{ $paginator->nextPageUrl() }}"
                rel="next"
                aria-label="Halaman berikutnya"
                class="inline-flex h-11 w-11 items-center justify-center rounded-xl border border-line bg-surface text-ink-body hover:bg-surface-muted hover:text-ink transition-colors"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m9 18 6-6-6-6" />
                </svg>
            </a>
        @else
            <span
                aria-disabled="true"
                aria-label="Halaman berikutnya"
                class="inline-flex h-11 w-11 items-center justify-center rounded-xl border border-line bg-surface-muted text-ink-muted opacity-55 cursor-not-allowed"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m9 18 6-6-6-6" />
                </svg>
            </span>
        @endif
    </nav>
@endif
