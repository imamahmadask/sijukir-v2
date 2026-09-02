<div x-data="toastManager()"
    @notify.window="add($event.detail)"
    @toast.window="add($event.detail)"
    @flash.window="add($event.detail)"
    class="fixed top-5 right-5 z-[99999] flex flex-col gap-3 max-w-sm sm:max-w-md w-full pointer-events-none px-4 sm:px-0">

    <template x-for="toast in toasts" :key="toast.id">
        <div x-show="toast.visible"
            x-transition:enter="transition ease-out duration-300 transform"
            x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-4 scale-95"
            x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0 scale-100"
            x-transition:leave="transition ease-in duration-200 transform"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="pointer-events-auto w-full bg-white dark:bg-slate-900 border rounded-2xl shadow-xl overflow-hidden relative flex flex-col transition-all duration-200 group"
            :class="{
                'border-emerald-200/90 dark:border-emerald-800/70 shadow-emerald-500/5': toast.type === 'success',
                'border-rose-200/90 dark:border-rose-800/70 shadow-rose-500/5': toast.type === 'error' || toast.type === 'danger',
                'border-amber-200/90 dark:border-amber-800/70 shadow-amber-500/5': toast.type === 'warning',
                'border-blue-200/90 dark:border-blue-800/70 shadow-blue-500/5': toast.type === 'info'
            }"
            @mouseenter="pause(toast)"
            @mouseleave="resume(toast)">

            <div class="flex items-start gap-3.5 p-4">
                <!-- Icon Indicator -->
                <div class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0"
                    :class="{
                        'bg-emerald-50 text-emerald-600 dark:bg-emerald-950/60 dark:text-emerald-400': toast.type === 'success',
                        'bg-rose-50 text-rose-600 dark:bg-rose-950/60 dark:text-rose-400': toast.type === 'error' || toast.type === 'danger',
                        'bg-amber-50 text-amber-600 dark:bg-amber-950/60 dark:text-amber-400': toast.type === 'warning',
                        'bg-blue-50 text-blue-600 dark:bg-blue-950/60 dark:text-blue-400': toast.type === 'info'
                    }">
                    
                    <!-- Success Icon -->
                    <template x-if="toast.type === 'success'">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </template>

                    <!-- Error Icon -->
                    <template x-if="toast.type === 'error' || toast.type === 'danger'">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </template>

                    <!-- Warning Icon -->
                    <template x-if="toast.type === 'warning'">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                        </svg>
                    </template>

                    <!-- Info Icon -->
                    <template x-if="toast.type === 'info'">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                        </svg>
                    </template>
                </div>

                <!-- Text Content -->
                <div class="flex-1 min-w-0 pt-0.5">
                    <h4 class="text-xs font-bold text-slate-900 dark:text-white tracking-tight" x-text="toast.title"></h4>
                    <p class="text-xs text-slate-600 dark:text-slate-300 mt-0.5 leading-relaxed break-words" x-text="toast.message"></p>
                </div>

                <!-- Close Button -->
                <button type="button" @click="remove(toast.id)"
                    class="p-1 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg transition-colors cursor-pointer shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Progress Bar -->
            <div class="w-full bg-slate-100 dark:bg-slate-800/80 h-1 overflow-hidden">
                <div class="h-full transition-all duration-100 ease-linear"
                    :style="`width: ${toast.progress}%`"
                    :class="{
                        'bg-emerald-500 dark:bg-emerald-400': toast.type === 'success',
                        'bg-rose-500 dark:bg-rose-400': toast.type === 'error' || toast.type === 'danger',
                        'bg-amber-500 dark:bg-amber-400': toast.type === 'warning',
                        'bg-blue-500 dark:bg-blue-400': toast.type === 'info'
                    }"></div>
            </div>
        </div>
    </template>
</div>

<script>
    function toastManager() {
        return {
            toasts: [],
            init() {
                // Check for standard Laravel session flashes on page load
                @if (session()->has('success'))
                    this.add({ type: 'success', message: '{{ addslashes(session('success')) }}' });
                @endif
                @if (session()->has('message'))
                    this.add({ type: 'success', message: '{{ addslashes(session('message')) }}' });
                @endif
                @if (session()->has('error'))
                    this.add({ type: 'error', message: '{{ addslashes(session('error')) }}' });
                @endif
                @if (session()->has('warning'))
                    this.add({ type: 'warning', message: '{{ addslashes(session('warning')) }}' });
                @endif
                @if (session()->has('info'))
                    this.add({ type: 'info', message: '{{ addslashes(session('info')) }}' });
                @endif
                @if (session()->has('status'))
                    this.add({ type: 'info', message: '{{ addslashes(session('status')) }}' });
                @endif
            },
            add(data) {
                if (!data) return;

                let payload = {};
                if (typeof data === 'string') {
                    payload = { message: data, type: 'success' };
                } else if (Array.isArray(data) && data.length > 0) {
                    payload = typeof data[0] === 'object' ? data[0] : { message: data[0], type: 'success' };
                } else if (typeof data === 'object') {
                    payload = data;
                }

                const type = payload.type || 'success';
                const message = payload.message || payload.msg || 'Aksi berhasil diproses.';
                const defaultTitle = {
                    'success': 'Berhasil!',
                    'error': 'Terjadi Kesalahan',
                    'danger': 'Terjadi Kesalahan',
                    'warning': 'Peringatan',
                    'info': 'Informasi'
                }[type] || 'Notifikasi';

                const title = payload.title || defaultTitle;
                const duration = payload.duration || 4500;
                const id = Date.now() + Math.random();

                const toast = {
                    id,
                    type,
                    title,
                    message,
                    visible: true,
                    duration,
                    progress: 100,
                    interval: null,
                    isPaused: false
                };

                this.toasts.push(toast);

                const stepTime = 50;
                const step = (100 / (duration / stepTime));

                toast.interval = setInterval(() => {
                    if (!toast.isPaused) {
                        toast.progress -= step;
                        if (toast.progress <= 0) {
                            clearInterval(toast.interval);
                            this.remove(id);
                        }
                    }
                }, stepTime);
            },
            pause(toast) {
                toast.isPaused = true;
            },
            resume(toast) {
                toast.isPaused = false;
            },
            remove(id) {
                const index = this.toasts.findIndex(t => t.id === id);
                if (index !== -1) {
                    this.toasts[index].visible = false;
                    clearInterval(this.toasts[index].interval);
                    setTimeout(() => {
                        this.toasts = this.toasts.filter(t => t.id !== id);
                    }, 250);
                }
            }
        };
    }
</script>
