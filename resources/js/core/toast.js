/**
 * Dynamic Toast Notification System — Laravel Notify UI Compatible
 * Barangay Bagong Nayon 1 HOA Service Portal
 */

export const Toast = {
    /**
     * Get or create toast container in the DOM matching Laravel Notify's layout
     */
    getContainer() {
        let $container = $('[data-notify-container]');
        if (!$container.length) {
            const $wrapper = $(`
                <div class="fixed inset-0 flex items-end px-4 py-6 pointer-events-none sm:p-6 sm:items-start z-50" aria-live="assertive">
                    <div class="w-full flex flex-col items-center space-y-4 sm:items-end" data-notify-container></div>
                </div>
            `).appendTo('body');
            $container = $wrapper.find('[data-notify-container]');
        }
        return $container;
    },

    /**
     * Display a Laravel Notify styled toast notification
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
            <div class="max-w-sm w-full bg-white shadow-lg rounded-lg pointer-events-auto border-l-4 ${config.border} overflow-hidden transform transition-all duration-300 -translate-y-2 opacity-0" role="alert" data-notify-toast>
                <div class="p-4">
                    <div class="flex items-start">
                        <div class="shrink-0 ${config.iconColor}">
                            ${config.svg}
                        </div>
                        <div class="ms-3 w-0 flex-1">
                            <p class="text-sm font-medium text-gray-900 m-0">${title}</p>
                            ${message ? `<p class="mt-1 text-sm text-gray-500 m-0 leading-snug">${message}</p>` : ''}
                        </div>
                        <div class="ms-4 flex shrink-0">
                            <button type="button" class="bg-white rounded-md inline-flex text-gray-400 hover:text-gray-500 focus:outline-none cursor-pointer border-0 p-0" data-notify-close aria-label="Close notification">
                                <svg class="size-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `);

        $container.append($toast);

        // Animate entrance
        requestAnimationFrame(() => {
            $toast.removeClass('-translate-y-2 opacity-0').addClass('translate-y-0 opacity-100');
        });

        // Close button
        $toast.find('[data-notify-close]').on('click', () => {
            this.dismiss($toast);
        });

        // Auto dismiss
        if (duration > 0) {
            const timer = setTimeout(() => {
                this.dismiss($toast);
            }, duration);

            $toast.data('toast-timer', timer);

            $toast.on('mouseenter', () => {
                clearTimeout($toast.data('toast-timer'));
            }).on('mouseleave', () => {
                $toast.data('toast-timer', setTimeout(() => this.dismiss($toast), 1500));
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
        return this.show({ type: 'error', title, message, duration });
    },

    warning(message, title = 'Warning', duration = 4500) {
        return this.show({ type: 'warning', title, message, duration });
    },

    info(message, title = 'Notification', duration = 4000) {
        return this.show({ type: 'info', title, message, duration });
    },

    getDefaultTitle(type) {
        switch (type) {
            case 'danger':
            case 'error': return 'Error';
            case 'warning': return 'Warning';
            case 'info': return 'Notification';
            default: return 'Success';
        }
    },

    getTypeConfig(type) {
        switch (type) {
            case 'danger':
            case 'error':
                return {
                    border: 'border-red-500',
                    iconColor: 'text-red-500',
                    svg: '<svg class="size-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>'
                };
            case 'warning':
                return {
                    border: 'border-yellow-500',
                    iconColor: 'text-yellow-500',
                    svg: '<svg class="size-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>'
                };
            case 'info':
                return {
                    border: 'border-blue-500',
                    iconColor: 'text-blue-500',
                    svg: '<svg class="size-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>'
                };
            default:
                return {
                    border: 'border-green-500',
                    iconColor: 'text-green-400',
                    svg: '<svg class="size-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>'
                };
        }
    },

    initDomToasts() {
        // Handled by Laravel Notify
    }
};

window.Toast = Toast;
