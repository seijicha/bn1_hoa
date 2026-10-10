/**
 * Sidebar Navigation & Mobile Drawer Interaction Handler
 */

const SIDEBAR_COOKIE_NAME = 'bn1_hoa_sidebar_state';

function getSavedSidebarState() {
    try {
        const match = document.cookie.match(new RegExp('(^|;\\s*)' + SIDEBAR_COOKIE_NAME + '=([^;]*)'));
        if (match && match[2]) {
            return JSON.parse(decodeURIComponent(match[2]));
        }
    } catch {
        // Fallback
    }
    return {};
}

function saveSidebarState(navId, isOpen) {
    if (!navId) return;
    try {
        const state = getSavedSidebarState();
        state[navId] = isOpen;
        const serialized = encodeURIComponent(JSON.stringify(state));
        document.cookie = `${SIDEBAR_COOKIE_NAME}=${serialized};path=/;max-age=31536000;SameSite=Lax`;
    } catch {
        // Ignore cookie write errors
    }
}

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

    // Collapsible Sidebar Navigation Sub-groups with cookie state persistence
    $(document).on('click', '[data-nav-toggle-group]', function(e) {
        e.preventDefault();
        const $button = $(this);
        const $group = $button.closest('[data-nav-group]');
        const navId = $group.attr('data-nav-id') || $button.find('span.truncate').text().trim().toLowerCase();
        const $submenu = $button.next('[data-nav-submenu]');
        const $chevron = $button.find('[data-nav-chevron]');

        $submenu.stop(true, true).slideToggle(180, function() {
            const isVisible = $submenu.is(':visible');
            $button.attr('aria-expanded', isVisible ? 'true' : 'false');
            saveSidebarState(navId, isVisible);
        });
        $chevron.toggleClass('rotate-180');
    });
}
