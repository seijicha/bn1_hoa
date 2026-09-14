/**
 * Global AJAX Helper for jQuery Requests
 * Provides structured error handling, toast triggers, and JSON wrappers
 */

export const AjaxHelper = {
    /**
     * Submit an asynchronous request with standard error handling
     */
    request(options) {
        const defaults = {
            method: 'GET',
            dataType: 'json',
            beforeSend: function() {
                if (options.loadingElement) {
                    $(options.loadingElement).prop('disabled', true).addClass('loading');
                }
            },
            complete: function() {
                if (options.loadingElement) {
                    $(options.loadingElement).prop('disabled', false).removeClass('loading');
                }
            },
            error: function(xhr, status, error) {
                if (options.onError) {
                    options.onError(xhr, status, error);
                } else {
                    let message = 'An unexpected error occurred. Please try again.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        message = xhr.responseJSON.message;
                    }
                    console.error('[AJAX Error]', message, xhr);
                }
            }
        };

        return $.ajax($.extend(true, {}, defaults, options));
    },

    /**
     * Display a floating toast notification dynamically
     */
    toast(message, type = 'info', duration = 4000) {
        let $container = $('.toast-container');
        if ($container.length === 0) {
            $container = $('<div class="toast-container"></div>').appendTo('body');
        }

        const icons = {
            success: '✓',
            danger: '✕',
            warning: '⚠',
            info: 'ℹ'
        };

        const $toast = $(`
            <div class="alert alert-${type} shadow-lg" role="alert">
                <div class="alert-icon">${icons[type] || 'ℹ'}</div>
                <div class="alert-content">${message}</div>
                <button type="button" class="alert-close" aria-label="Close">&times;</button>
            </div>
        `);

        $toast.find('.alert-close').on('click', function() {
            $toast.fadeOut(200, function() { $(this).remove(); });
        });

        $container.append($toast);

        if (duration > 0) {
            setTimeout(function() {
                $toast.fadeOut(300, function() { $(this).remove(); });
            }, duration);
        }
    }
};

window.AjaxHelper = AjaxHelper;
