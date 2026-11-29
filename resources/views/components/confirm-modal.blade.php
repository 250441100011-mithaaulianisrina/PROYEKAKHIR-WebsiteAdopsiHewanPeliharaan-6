{{-- UNIVERSAL LUXURY CONFIRMATION MODAL --}}
<div
    x-data="{
        isOpen: false,
        title: 'Konfirmasi Tindakan',
        message: 'Apakah Anda yakin ingin melanjutkan tindakan ini?',
        confirmText: 'Ya, Lanjutkan',
        cancelText: 'Batal',
        confirmType: 'danger', // 'danger', 'primary', 'warning'
        roleTheme: 'default', // 'member', 'petugas', 'super-admin', 'default'
        identity: '',
        roleLabel: '',
        iconName: '',
        targetForm: null,
        callback: null,
        openModal(detail) {
            const resolvedTarget = detail.targetForm || (detail.formId ? '#' + String(detail.formId).replace(/^#/, '') : null);
            if (resolvedTarget) {
                const targetEl = document.querySelector(resolvedTarget);
                if (targetEl && typeof targetEl.reportValidity === 'function' && !targetEl.reportValidity()) {
                    return;
                }
            }
            this.title = detail.title || 'Konfirmasi Tindakan';
            this.message = detail.message || 'Apakah Anda yakin ingin melanjutkan?';
            this.confirmText = detail.confirmText || 'Ya, Lanjutkan';
            this.cancelText = detail.cancelText || 'Batal';
            this.confirmType = detail.confirmType || 'danger';
            this.roleTheme = detail.roleTheme || 'default';
            this.identity = detail.identity || '';
            this.roleLabel = detail.roleLabel || '';
            this.iconName = detail.iconName || '';
            this.targetForm = resolvedTarget;
            this.callback = detail.callback || null;
            this.isOpen = true;
        },
        confirm() {
            this.isOpen = false;
            if (this.targetForm) {
                const form = document.querySelector(this.targetForm);
                if (form) {
                    if (typeof form.requestSubmit === 'function') {
                        form.requestSubmit();
                    } else {
                        form.submit();
                    }
                }
            } else if (typeof this.callback === 'function') {
                this.callback();
            }
        }
    }"
    @open-confirm-modal.window="openModal($event.detail)"
    @keydown.escape.window="isOpen = false"
    x-cloak
    x-show="isOpen"
    class="fixed inset-0 z-[100] overflow-y-auto"
    aria-labelledby="modal-title"
    role="dialog"
    aria-modal="true"
>
    {{-- Backdrop Blur & Dark Dim --}}
    <div
        x-show="isOpen"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-[#0d1914]/80 backdrop-blur-sm transition-opacity"
        @click="isOpen = false"
    ></div>

    {{-- Modal Box --}}
    <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
        <div
            x-show="isOpen"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            class="relative transform overflow-hidden rounded-2xl text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md border"
            :class="{
                'bg-[#4a1428] border-rose-300/30': roleTheme === 'member',
                'bg-[#0f1e36] border-sky-300/30': roleTheme === 'petugas',
                'bg-[#162922] border-[#f3c87b]/25': roleTheme !== 'member' && roleTheme !== 'petugas'
            }"
            @click.away="isOpen = false"
        >
            {{-- Top accent strip --}}
            <div class="h-1.5 w-full"
                 :class="{
                    'bg-gradient-to-r from-[#86254a] via-pink-400 to-[#f3c87b]': roleTheme === 'member',
                    'bg-gradient-to-r from-[#1e3a6d] via-sky-400 to-[#f3c87b]': roleTheme === 'petugas',
                    'bg-gradient-to-r from-[#6c1d2f] via-rose-500 to-[#f3c87b]': roleTheme !== 'member' && roleTheme !== 'petugas' && confirmType === 'danger',
                    'bg-gradient-to-r from-[#193027] via-emerald-500 to-[#f3c87b]': roleTheme !== 'member' && roleTheme !== 'petugas' && confirmType === 'primary',
                    'bg-gradient-to-r from-[#5c3c10] via-amber-500 to-[#f3c87b]': roleTheme !== 'member' && roleTheme !== 'petugas' && confirmType === 'warning'
                 }"></div>

            <div class="p-6">
                <div class="flex items-start gap-4">
                    {{-- Icon Box --}}
                    <div
                        class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-2xl shadow-lg border"
                        :class="{
                            'bg-[#6b1d3b] text-pink-200 border-pink-300/35': roleTheme === 'member',
                            'bg-[#173058] text-sky-200 border-sky-300/35': roleTheme === 'petugas',
                            'bg-[#4a1525] text-rose-200 border-rose-400/30': roleTheme !== 'member' && roleTheme !== 'petugas' && confirmType === 'danger',
                            'bg-[#1f4435] text-[#f3c87b] border-[#f3c87b]/30': roleTheme !== 'member' && roleTheme !== 'petugas' && confirmType === 'primary',
                            'bg-[#4d3312] text-amber-200 border-amber-400/30': roleTheme !== 'member' && roleTheme !== 'petugas' && confirmType === 'warning'
                        }"
                    >
                        <template x-if="iconName === 'log-out'">
                            <x-lucide-icon name="log-out" size="22" />
                        </template>
                        <template x-if="iconName !== 'log-out' && confirmType === 'danger'">
                            <x-lucide-icon name="alert-triangle" size="22" />
                        </template>
                        <template x-if="iconName !== 'log-out' && confirmType === 'primary'">
                            <x-lucide-icon name="check-circle-2" size="22" />
                        </template>
                        <template x-if="iconName !== 'log-out' && confirmType === 'warning'">
                            <x-lucide-icon name="alert-circle" size="22" />
                        </template>
                    </div>

                    <div class="flex-1 min-w-0">
                        <h3 class="text-lg font-bold text-white font-serif tracking-tight" id="modal-title" x-text="title"></h3>

                        {{-- Dynamic User Identity Card (for Logout & personal actions) --}}
                        <template x-if="identity">
                            <div class="mt-2.5 flex items-center gap-2.5 px-3 py-2 rounded-xl border border-white/10"
                                 :class="{
                                     'bg-[#320c1b]': roleTheme === 'member',
                                     'bg-[#0a1526]': roleTheme === 'petugas',
                                     'bg-[#0f1e18]': roleTheme !== 'member' && roleTheme !== 'petugas'
                                 }">
                                <span class="w-7 h-7 rounded-lg bg-[#f3c87b]/15 text-[#f3c87b] flex items-center justify-center shrink-0">
                                    <x-lucide-icon name="user-check" size="15" />
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs font-bold text-[#f3c87b] truncate" x-text="identity"></p>
                                    <p class="text-[11px] text-white/75 truncate" x-show="roleLabel" x-text="'Role: ' + roleLabel"></p>
                                </div>
                            </div>
                        </template>

                        <p class="mt-3 text-sm text-white/85 leading-relaxed" x-text="message"></p>
                    </div>
                </div>
            </div>

            {{-- Modal Action Buttons --}}
            <div class="px-6 py-4 flex flex-col-reverse sm:flex-row sm:justify-end gap-2.5 border-t border-white/10"
                 :class="{
                     'bg-[#380d1e]': roleTheme === 'member',
                     'bg-[#0a1526]': roleTheme === 'petugas',
                     'bg-[#101f19]': roleTheme !== 'member' && roleTheme !== 'petugas'
                 }">
                <button
                    type="button"
                    class="w-full sm:w-auto inline-flex justify-center items-center rounded-xl bg-white/10 px-4 py-2.5 text-sm font-semibold text-white border border-white/15 hover:bg-white/20 transition focus:outline-none"
                    @click="isOpen = false"
                    x-text="cancelText"
                >
                    Batal
                </button>
                <button
                    type="button"
                    class="w-full sm:w-auto inline-flex justify-center items-center gap-2 rounded-xl px-5 py-2.5 text-sm font-bold shadow-lg transition focus:outline-none"
                    :class="{
                        'bg-pink-600 hover:bg-pink-500 text-white shadow-pink-950/50': roleTheme === 'member',
                        'bg-blue-600 hover:bg-blue-500 text-white shadow-blue-950/50': roleTheme === 'petugas',
                        'bg-emerald-600 hover:bg-emerald-500 text-white shadow-emerald-950/50': roleTheme === 'super-admin',
                        'bg-rose-600 hover:bg-rose-500 text-white shadow-rose-900/40': roleTheme === 'default' && confirmType === 'danger',
                        'bg-[#f3c87b] hover:bg-[#e7b863] text-[#152820] shadow-amber-900/30': roleTheme === 'default' && confirmType === 'primary',
                        'bg-amber-600 hover:bg-amber-500 text-white shadow-amber-900/40': roleTheme === 'default' && confirmType === 'warning'
                    }"
                    @click="confirm()"
                    x-text="confirmText"
                >
                    Ya, Lanjutkan
                </button>
            </div>
        </div>
    </div>
</div>
