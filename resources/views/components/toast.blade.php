@php
    $sessionFlashes = [];
    foreach (['success', 'error', 'warning', 'info'] as $type) {
        if (session()->has($type)) {
            $sessionFlashes[] = ['type' => $type, 'message' => session($type)];
        }
    }
    if ($errors->any()) {
        $sessionFlashes[] = [
            'type' => 'error',
            'message' => $errors->first(),
        ];
    }
@endphp

<div
    x-data
    x-init='@json($sessionFlashes).forEach(f => $store.toast.push(f.type, f.message))'
    class="fixed top-4 right-4 z-[80] flex flex-col gap-2.5 w-[calc(100vw-2rem)] max-w-sm pointer-events-none"
    aria-live="polite"
    aria-atomic="true"
>
    <template x-for="item in $store.toast.items" :key="item.id">
        <div
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-2 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="pointer-events-auto flex items-start gap-3 p-4 rounded-2xl bg-surface border shadow-elevated text-sm"
            :class="{
                'border-success/40': item.type === 'success',
                'border-danger/40': item.type === 'error',
                'border-warning/40': item.type === 'warning',
                'border-info/40': item.type === 'info',
            }"
            role="status"
        >
            <span
                class="mt-0.5 h-2.5 w-2.5 rounded-full shrink-0"
                :class="{
                    'bg-success': item.type === 'success',
                    'bg-danger': item.type === 'error',
                    'bg-warning': item.type === 'warning',
                    'bg-info': item.type === 'info',
                }"
            ></span>
            <p class="flex-1 text-ink font-medium leading-snug" x-text="item.message"></p>
            <button
                type="button"
                @click="$store.toast.remove(item.id)"
                aria-label="Tutup notifikasi"
                class="text-ink-muted hover:text-ink p-1 -m-1 rounded-lg cursor-pointer transition-colors"
            >
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <path d="M18 6 6 18M6 6l12 12" />
                </svg>
            </button>
        </div>
    </template>
</div>
