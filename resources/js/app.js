import './bootstrap';
import { AjaxHelper } from './core/ajax-helper';
import { initSidebar } from './core/sidebar';
import { initModals } from './core/modal';

// Initialize core client-side modules on DOM ready
$(document).ready(function() {
    initSidebar();
    initModals();

    // Public mobile navbar menu toggle
    $(document).on('click', '[data-nav-toggle], #publicNavToggle', function(e) {
        e.stopPropagation();
        $('[data-nav-links], #publicNavLinks').toggleClass('hidden flex');
    });

    $(document).on('click', function(e) {
        if (!$(e.target).closest('[data-nav-links], #publicNavLinks, [data-nav-toggle], #publicNavToggle').length) {
            $('[data-nav-links], #publicNavLinks').addClass('hidden').removeClass('flex');
        }
    });

    // Auto-dismiss session flash alerts after 5 seconds
    setTimeout(function() {
        $('.flash-alert').fadeOut(400);
    }, 5000);
});
