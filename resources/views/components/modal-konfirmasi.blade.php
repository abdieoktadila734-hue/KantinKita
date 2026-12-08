@props([
    'name' => 'confirm-delete',
    'title' => 'Konfirmasi Tindakan',
    'message' => 'Apakah Anda yakin ingin melanjutkan tindakan ini? Data yang dihapus tidak dapat dikembalikan.',
    'confirmText' => 'Ya, Lanjutkan',
    'cancelText' => 'Batal',
    'method' => 'DELETE',
    'danger' => true,
])

<div
    x-data="confirmDialog({ title: @js($title), message: @js($message) })"
    @open-confirm.window="showModal($event.detail)"
    @keydown.escape.window="close()"
    @keydown.tab="trapFocus($event)"
    x-show="open"
    x-cloak
    class="fixed inset-0 z-[75] flex items-center justify-center p-4"
    role="dialog"
    aria-modal="true"
    :aria-labelledby="@js($name . '_title')"
>
    <div
        x-show="open"
        x-transition.opacity.duration.200ms
        @click="close()"
        class="fixed inset-0 bg-overlay backdrop-blur-xs"
    ></div>

    <div
        x-ref="panel"
        tabindex="-1"
        x-show="open"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95 translate-y-2"
        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="relative w-full max-w-md rounded-3xl bg-surface border border-line p-6 shadow-elevated z-10"
    >
        <div class="flex items-start gap-4">
            <div class="h-11 w-11 rounded-2xl flex items-center justify-center shrink-0 {{ $danger ? 'bg-danger-soft text-danger' : 'bg-warning-soft text-warning' }}">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z" />
                    <path d="M12 9v4M12 17h.01" />
                </svg>
            </div>
            <div class="flex-1">
                <h3 id="{{ $name }}_title" class="text-lg font-display font-bold text-ink" x-text="customTitle"></h3>
                <p class="mt-1.5 text-sm text-ink-secondary leading-relaxed" x-text="customMessage"></p>
            </div>
        </div>

        <form :action="action" method="POST" @submit="submitting = true" class="mt-6 flex items-center justify-end gap-3">
            @csrf
            @if (strtoupper($method) !== 'POST')
                @method($method)
            @endif

            <button
                type="button"
                @click="open = false"
                class="min-h-[44px] px-4 py-2 rounded-xl border border-line bg-surface hover:bg-surface-muted text-sm font-medium text-ink transition-colors cursor-pointer"
            >
                {{ $cancelText }}
            </button>

            <button
                type="submit"
                :disabled="submitting"
                class="min-h-[44px] px-5 py-2 rounded-xl text-sm font-semibold text-on-brand transition-opacity cursor-pointer disabled:opacity-50 {{ $danger ? 'bg-danger hover:opacity-90' : 'bg-brand hover:bg-brand-hover' }}"
            >
                <span x-show="!submitting">{{ $confirmText }}</span>
                <span x-show="submitting" x-cloak>Memproses...</span>
            </button>
        </form>
    </div>
</div>
