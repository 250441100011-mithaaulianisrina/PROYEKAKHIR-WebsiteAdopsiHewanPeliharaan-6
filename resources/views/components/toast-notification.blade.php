{{-- TOAST NOTIFICATION STACK --}}
<div
    x-data="{
        toasts: [],
        addToast(message, type = 'success') {
            const id = Date.now();
            this.toasts.push({ id, message, type });
            setTimeout(() => {
                this.removeToast(id);
            }, 4500);
        },
        removeToast(id) {
            this.toasts = this.toasts.filter(t => t.id !== id);
        }
    }"
    x-init="
        @if (session('success'))
            addToast(@js(session('success')), 'success');
        @endif
        @if (session('error'))
            addToast(@js(session('error')), 'error');
        @endif
        @if (session('warning'))
            addToast(@js(session('warning')), 'warning');
        @endif
        @if (session('status'))
            addToast(@js(session('status')), 'info');
        @endif
        @if (session('info'))
            addToast(@js(session('info')), 'info');
        @endif
        @if (isset($errors) && $errors->any())
            addToast(@js($errors->first()), 'error');
        @endif
    "
    @show-toast.window="addToast($event.detail.message, $event.detail.type || 'success')"
    class="fixed top-20 right-5 z-[90] flex flex-col gap-2.5 max-w-sm w-full pointer-events-none"
    aria-live="polite"
>
    <template x-for="toast in toasts" :key="toast.id">
        <div
            x-show="true"
            x-transition:enter="transform ease-out duration-300 transition"
            x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
            x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="pointer-events-auto rounded-2xl p-4 shadow-xl border flex items-start gap-3 backdrop-blur-md transition-all"
            :class="{
                'bg-emerald-900/95 text-white border-emerald-700 shadow-emerald-950/20': toast.type === 'success',
                'bg-rose-900/95 text-white border-rose-700 shadow-rose-950/20': toast.type === 'error',
                'bg-amber-900/95 text-white border-amber-700 shadow-amber-950/20': toast.type === 'warning',
                'bg-slate-900/95 text-white border-slate-700 shadow-slate-950/20': toast.type === 'info'
            }"
        >
            <div class="shrink-0 mt-0.5">
                <span x-show="toast.type === 'success'" class="text-emerald-300"><x-lucide-icon name="check-circle-2" size="18" /></span>
                <span x-show="toast.type === 'error'" class="text-rose-300"><x-lucide-icon name="x-circle" size="18" /></span>
                <span x-show="toast.type === 'warning'" class="text-amber-300"><x-lucide-icon name="alert-triangle" size="18" /></span>
                <span x-show="toast.type === 'info'" class="text-sky-300"><x-lucide-icon name="info" size="18" /></span>
            </div>

            <div class="flex-1 text-xs sm:text-sm leading-relaxed">
                <p class="font-medium" x-text="toast.message"></p>
            </div>

            <button
                type="button"
                @click="removeToast(toast.id)"
                class="shrink-0 text-white/60 hover:text-white transition p-1"
                aria-label="Tutup notifikasi"
            >
                ✕
            </button>
        </div>
    </template>
</div>
