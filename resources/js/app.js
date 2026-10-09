import './bootstrap';
import { AjaxHelper } from './core/ajax-helper';
import { Toast } from './core/toast';
import { initSidebar } from './core/sidebar';
import { initModals } from './core/modal';
import { initCustomSelects } from './core/custom-select';
import { initUserManagement } from './features/users';
import { initRoleManagement } from './features/roles';

// Initialize core client-side modules on DOM ready
$(document).ready(function() {
    Toast.initDomToasts();
    initSidebar();
    initModals();
    initCustomSelects();
    initUserManagement();
    initRoleManagement();

    // Public mobile navbar menu toggle
    $(document).on('click', '[data-nav-toggle], #publicNavToggle', function(e) {
        e.stopPropagation();
        const $drawer = $('[data-nav-links], #publicNavLinks');
        const isHidden = $drawer.hasClass('hidden');
        $drawer.toggleClass('hidden');
        $(this).attr('aria-expanded', isHidden ? 'true' : 'false');
    });

    $(document).on('click', function(e) {
        if (!$(e.target).closest('[data-nav-links], #publicNavLinks, [data-nav-toggle], #publicNavToggle').length) {
            $('[data-nav-links], #publicNavLinks').addClass('hidden');
            $('[data-nav-toggle], #publicNavToggle').attr('aria-expanded', 'false');
        }
    });

    // Universal dropdown menu toggle
    $(document).on('click', '[data-dropdown-toggle]', function(e) {
        e.preventDefault();
        e.stopPropagation();
        const targetSelector = $(this).attr('data-dropdown-toggle');
        const $menu = targetSelector && $(targetSelector).length ? $(targetSelector) : $(this).siblings('[data-dropdown-menu]');
        $('[data-dropdown-menu]').not($menu).addClass('hidden');
        $menu.toggleClass('hidden');
    });

    $(document).on('click', function(e) {
        if (!$(e.target).closest('[data-dropdown-menu], [data-dropdown-toggle]').length) {
            $('[data-dropdown-menu]').addClass('hidden');
        }
    });

    // Live Manila timezone clock ticker
    function updateLiveClock() {
        const $clock = $('[data-live-clock]');
        if (!$clock.length) return;

        const now = new Date();
        const timeOptions = {
            timeZone: 'Asia/Manila',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: true,
        };
        const dateOptions = {
            timeZone: 'Asia/Manila',
            month: 'short',
            day: 'numeric',
            year: 'numeric',
        };

        $clock.find('[data-clock-time]').text(new Intl.DateTimeFormat('en-US', timeOptions).format(now));
        $clock.find('[data-clock-date]').text(new Intl.DateTimeFormat('en-US', dateOptions).format(now));
    }

    if ($('[data-live-clock]').length) {
        updateLiveClock();
        setInterval(updateLiveClock, 1000);
    }

    // Auto-dismiss session flash alerts after 5 seconds
    setTimeout(function() {
        $('.flash-alert').fadeOut(400);
    }, 5000);

    // Automatic filter application on dropdown & date modification & debounced search input
    let searchFilterDebounce;

    function submitFilterForm(el) {
        const formId = $(el).attr('form');
        const $form = formId ? $('#' + formId) : $(el).closest('form');
        if ($form.length) {
            $form.submit();
        }
    }

    $(document).on('change', 'form[data-auto-submit="true"] select, form[data-auto-submit="true"] input[type="date"], select[form], input[type="date"][form], [data-date-input]', function() {
        submitFilterForm(this);
    });

    $(document).on('input', 'form[data-auto-submit="true"] input[type="text"], form[data-auto-submit="true"] input[name="q"], form[data-auto-submit="true"] [data-search-input] input, input[form][data-search-input]', function() {
        clearTimeout(searchFilterDebounce);
        const el = this;
        searchFilterDebounce = setTimeout(function() {
            submitFilterForm(el);
        }, 400);
    });
});
