/**
 * Modal Open & Dismiss Interactions Handler
 */

export function initModals() {
    // Open modal via trigger button
    $(document).on('click', '[data-modal-target]', function(e) {
        e.preventDefault();
        const targetSelector = $(this).attr('data-modal-target');
        const $target = $(targetSelector);

        if ($target.length) {
            $target.addClass('show');
            $('body').css('overflow', 'hidden');
        }
    });

    // Close modal via close button or backdrop click
    $(document).on('click', '.modal-backdrop, .modal-close-btn, [data-modal-close]', function(e) {
        if ($(e.target).hasClass('modal-backdrop') || $(e.target).closest('.modal-close-btn, [data-modal-close]').length) {
            const $backdrop = $(this).closest('.modal-backdrop');
            $backdrop.removeClass('show');
            $('body').css('overflow', '');
        }
    });

    // Close modal on ESC key
    $(document).on('keydown', function(e) {
        if (e.key === 'Escape') {
            const $openModal = $('.modal-backdrop.show');
            if ($openModal.length) {
                $openModal.removeClass('show');
                $('body').css('overflow', '');
            }
        }
    });
}
