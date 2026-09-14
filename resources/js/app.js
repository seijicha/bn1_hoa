import './bootstrap';
import { AjaxHelper } from './core/ajax-helper';
import { initSidebar } from './core/sidebar';
import { initModals } from './core/modal';

// Initialize core client-side modules on DOM ready
$(document).ready(function() {
    initSidebar();
    initModals();

    // Public mobile navbar menu toggle
    $('#publicNavToggle').on('click', function(e) {
        e.stopPropagation();
        $('#publicNavLinks').toggleClass('open');
    });

    $(document).on('click', function(e) {
        if (!$(e.target).closest('#publicNavLinks, #publicNavToggle').length) {
            $('#publicNavLinks').removeClass('open');
        }
    });

    // Auto-dismiss session flash alerts after 5 seconds
    setTimeout(function() {
        $('.flash-alert').fadeOut(400);
    }, 5000);
});
