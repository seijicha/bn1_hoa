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
        if (window.Toast) {
            return window.Toast.show({ type, message, duration });
        }
    }
};

window.AjaxHelper = AjaxHelper;
