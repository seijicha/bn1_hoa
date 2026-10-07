/**
 * Sidebar Navigation & Mobile Drawer Interaction Handler
 */

export function initSidebar() {
    $(document).on('click', '[data-toggle="sidebar"]', function(e) {
        e.preventDefault();
        const $sidebar = $('[data-sidebar]');
        const $overlay = $('[data-sidebar-overlay]');

        $sidebar.toggleClass('-translate-x-full translate-x-0');
        $overlay.toggleClass('hidden');
    });

    $(document).on('click', '[data-sidebar-overlay]', function() {
        $('[data-sidebar]').addClass('-translate-x-full').removeClass('translate-x-0');
        $(this).addClass('hidden');
    });

    // Close on ESC key
    $(document).on('keydown', function(e) {
        if (e.key === 'Escape' && $('[data-sidebar]').hasClass('translate-x-0')) {
            $('[data-sidebar]').addClass('-translate-x-full').removeClass('translate-x-0');
            $('[data-sidebar-overlay]').addClass('hidden');
        }
    });

    // Collapsible Sidebar Navigation Sub-groups
    $(document).on('click', '[data-nav-toggle-group]', function(e) {
        e.preventDefault();
        const $button = $(this);
        const $submenu = $button.next('[data-nav-submenu]');
        const $chevron = $button.find('[data-nav-chevron]');

        $submenu.slideToggle(180);
        $chevron.toggleClass('rotate-180');
        $button.attr('aria-expanded', $submenu.is(':visible') ? 'true' : 'false');
    });
}
