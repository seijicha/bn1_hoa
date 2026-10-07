/**
 * Modern Dynamic Toast Notification System
 * Barangay Bagong Nayon 1 HOA Service Portal
 */

export const Toast = {
    /**
     * Get or create toast container in the DOM
     */
    getContainer() {
        let $container = $('[data-toast-container]');
        if (!$container.length) {
            $container = $('<div class="toast-container fixed top-5 right-5 z-50 flex flex-col gap-2 pointer-events-none" data-toast-container></div>').appendTo('body');
        }
        return $container;
    },

    /**
     * Display a toast notification
     *
     * @param {Object} options - { type, title, message, duration }
     */
    show(options = {}) {
        const type = options.type || 'success';
        const title = options.title || this.getDefaultTitle(type);
        const message = options.message || '';
        const duration = options.duration !== undefined ? options.duration : 4000;

        const config = this.getTypeConfig(type);
        const $container = this.getContainer();

        const $toast = $(`
            <div class="pointer-events-auto w-full max-w-sm overflow-hidden rounded-xl border bg-white shadow-lg transition-all duration-300 transform -translate-y-2 opacity-0 ${config.border}" role="alert" data-toast data-toast-type="${type}">
                <div class="p-3.5 flex items-start gap-3">
                    <div class="shrink-0 w-8 h-8 rounded-full flex items-center justify-center ${config.iconBg}">
                        ${config.svg}
                    </div>
                    <div class="flex-1 min-w-0 pt-0.5">
                        <p class="text-xs font-bold text-slate-900 tracking-tight leading-tight m-0">${title}</p>
                        <p class="text-xs text-slate-600 leading-relaxed mt-0.5 mb-0">${message}</p>
                    </div>
                    <button type="button" class="shrink-0 text-slate-400 hover:text-slate-600 p-1 rounded-md transition duration-150 border-0 bg-transparent cursor-pointer" data-toast-close aria-label="Close">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                    </button>
                </div>
                ${duration > 0 ? `
                    <div class="h-0.5 w-full bg-slate-100 overflow-hidden">
                        <div class="h-full ${config.progress} transition-all" data-toast-progress style="width: 100%;"></div>
                    </div>
                ` : ''}
            </div>
        `);

        $container.append($toast);

        // Entrance animation
        requestAnimationFrame(() => {
            $toast.removeClass('-translate-y-2 opacity-0').addClass('translate-y-0 opacity-100');
        });

        // Close button click
        $toast.find('[data-toast-close]').on('click', () => {
            this.dismiss($toast);
        });

        // Progress countdown and auto-dismiss
        if (duration > 0) {
            const $progress = $toast.find('[data-toast-progress]');
            $progress.css({
                transition: `width ${duration}ms linear`,
                width: '0%'
            });

            const timer = setTimeout(() => {
                this.dismiss($toast);
            }, duration);

            $toast.data('toast-timer', timer);

            // Pause on hover
            $toast.on('mouseenter', () => {
                clearTimeout($toast.data('toast-timer'));
                const currentWidth = $progress.width();
                $progress.stop().css('width', currentWidth + 'px');
            }).on('mouseleave', () => {
                const remainingRatio = $progress.width() / $toast.width();
                const remainingTime = Math.max(duration * remainingRatio, 1000);
                $progress.css({
                    transition: `width ${remainingTime}ms linear`,
                    width: '0%'
                });
                $toast.data('toast-timer', setTimeout(() => this.dismiss($toast), remainingTime));
            });
        }

        return $toast;
    },

    dismiss($toast) {
        if (!$toast || !$toast.length) return;
        clearTimeout($toast.data('toast-timer'));
        $toast.removeClass('translate-y-0 opacity-100').addClass('translate-y-2 opacity-0');
        setTimeout(() => {
            $toast.remove();
        }, 300);
    },

    success(message, title = 'Success', duration = 4000) {
        return this.show({ type: 'success', title, message, duration });
    },

    error(message, title = 'Error', duration = 5000) {
        return this.show({ type: 'danger', title, message, duration });
    },

    warning(message, title = 'Warning', duration = 4500) {
        return this.show({ type: 'warning', title, message, duration });
    },

    info(message, title = 'Notice', duration = 4000) {
        return this.show({ type: 'info', title, message, duration });
    },

    getDefaultTitle(type) {
        switch (type) {
            case 'danger':
            case 'error': return 'Error';
            case 'warning': return 'Warning';
            case 'info': return 'Information';
            default: return 'Success';
        }
    },

    getTypeConfig(type) {
        switch (type) {
            case 'danger':
            case 'error':
                return {
                    border: 'border-red-200',
                    iconBg: 'bg-red-100 text-red-600',
                    progress: 'bg-red-500',
                    svg: '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m15 9-6 6"/><path d="m9 9 6 6"/></svg>'
                };
            case 'warning':
                return {
                    border: 'border-amber-200',
                    iconBg: 'bg-amber-100 text-amber-600',
                    progress: 'bg-amber-500',
                    svg: '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><line x1="12" x2="12" y1="9" y2="13"/><line x1="12" x2="12.01" y1="17" y2="17"/></svg>'
                };
            case 'info':
                return {
                    border: 'border-sky-200',
                    iconBg: 'bg-sky-100 text-sky-600',
                    progress: 'bg-sky-500',
                    svg: '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>'
                };
            default:
                return {
                    border: 'border-emerald-200',
                    iconBg: 'bg-emerald-100 text-emerald-600',
                    progress: 'bg-emerald-500',
                    svg: '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>'
                };
        }
    },

    /**
     * Initialize any static toasts present in DOM
     */
    initDomToasts() {
        $('[data-toast]').each((_, el) => {
            const $toast = $(el);
            const duration = parseInt($toast.data('duration'), 10) || 4000;

            $toast.find('[data-toast-close]').on('click', () => {
                this.dismiss($toast);
            });

            if (duration > 0) {
                const $progress = $toast.find('[data-toast-progress]');
                if ($progress.length) {
                    $progress.css({
                        transition: `width ${duration}ms linear`,
                        width: '0%'
                    });
                }

                const timer = setTimeout(() => {
                    this.dismiss($toast);
                }, duration);

                $toast.data('toast-timer', timer);
            }
        });
    }
};

window.Toast = Toast;
