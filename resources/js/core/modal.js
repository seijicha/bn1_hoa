/**
 * Modal Open & Dismiss Interactions Handler
 */

export function initModals() {
    // Relocate all modal elements directly to body to escape nested stacking contexts
    $('[data-modal]').each(function() {
        if (!$(this).parent().is('body')) {
            $(this).appendTo('body');
        }
    });

    // Open modal via trigger button
    $(document).on('click', '[data-modal-target]', function(e) {
        e.preventDefault();
        const targetSelector = $(this).attr('data-modal-target');
        const $target = $(targetSelector);

        if ($target.length) {
            if (!$target.parent().is('body')) {
                $target.appendTo('body');
            }
            $target.removeClass('hidden').addClass('flex show');
            $('body').css('overflow', 'hidden');
        }
    });

    // Close modal via explicit close/cancel buttons (static backdrop preventing dismissal on background click)
    $(document).on('click', '.modal-close-btn, [data-modal-close]', function(e) {
        e.preventDefault();
        const $modal = $(this).closest('[data-modal], [data-modal-backdrop], .modal-backdrop');
        if ($modal.length) {
            $modal.addClass('hidden').removeClass('flex show');
            $('body').css('overflow', '');
        }
    });

    // Close modal on ESC key
    $(document).on('keydown', function(e) {
        if (e.key === 'Escape') {
            const $openModal = $('[data-modal]:not(.hidden), .modal-backdrop.show');
            if ($openModal.length) {
                $openModal.addClass('hidden').removeClass('flex show');
                $('body').css('overflow', '');
            }
        }
    });
}
