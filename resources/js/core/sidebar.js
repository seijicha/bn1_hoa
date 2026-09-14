/**
 * Sidebar Navigation & Mobile Drawer Interaction Handler
 */

export function initSidebar() {
    $(document).on('click', '.sidebar-toggle-btn, [data-toggle="sidebar"]', function(e) {
        e.preventDefault();
        const $sidebar = $('.portal-sidebar');
        const $overlay = $('.sidebar-overlay');

        $sidebar.toggleClass('open');
        $overlay.toggleClass('active');
    });

    $(document).on('click', '.sidebar-overlay', function() {
        $('.portal-sidebar').removeClass('open');
        $(this).removeClass('active');
    });

    // Close on ESC key
    $(document).on('keydown', function(e) {
        if (e.key === 'Escape' && $('.portal-sidebar').hasClass('open')) {
            $('.portal-sidebar').removeClass('open');
            $('.sidebar-overlay').removeClass('active');
        }
    });
}
