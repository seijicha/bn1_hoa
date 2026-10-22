import './bootstrap';
import { AjaxHelper } from './core/ajax-helper';
import { Toast } from './core/toast';
import { initSidebar } from './core/sidebar';
import { initModals } from './core/modal';
import { initCustomSelects } from './core/custom-select';
import { initUserManagement } from './features/users';
import { initRoleManagement } from './features/roles';
import { initResidentManagement } from './features/residents';
import { initVerificationManagement } from './features/verifications';
import { initAuditManagement } from './features/audit';
import { initHomeIntroTransition } from './features/home-intro';
import { initPublicAdvisories, initAdvisoryManagement } from './features/advisories';
import { initResolutionManagement } from './features/resolutions';

// Initialize core client-side modules on DOM ready
$(document).ready(function() {
    Toast.initDomToasts();
    initSidebar();
    initModals();
    initCustomSelects();
    initUserManagement();
    initRoleManagement();
    initResidentManagement();
    initVerificationManagement();
    initAuditManagement();
    initHomeIntroTransition();
    initPublicAdvisories();
    initAdvisoryManagement();
    initResolutionManagement();

    $(document).on('change', '[data-pagination] [data-custom-select-native]', function() {
        const pageName = $(this).closest('[data-pagination]').attr('data-page-name');
        const url = new URL(window.location.href);
        url.searchParams.set('per_page', $(this).val());
        url.searchParams.set(pageName, '1');
        window.location.assign(url.toString());
    });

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

    // Universal dropdown menu toggle with smart boundary detection
    $(document).on('click', '[data-dropdown-toggle], [data-dropdown-trigger]', function(e) {
        e.preventDefault();
        e.stopPropagation();
        const targetSelector = $(this).attr('data-dropdown-toggle') || $(this).attr('data-dropdown-trigger');
        const $menu = targetSelector && $(targetSelector).length
            ? $(targetSelector)
            : $(this).siblings('[data-dropdown-menu]').add($(this).closest('[data-dropdown]').find('[data-dropdown-menu]')).first();

        $('[data-dropdown-menu]').not($menu).addClass('hidden');

        const isHidden = $menu.hasClass('hidden');
        $menu.toggleClass('hidden');

        if (isHidden) {
            // Intelligent positioning: if close to bottom of table or window, open upwards
            const menuHeight = $menu.outerHeight() || 135;
            const toggleRect = this.getBoundingClientRect();
            const spaceBelow = window.innerHeight - toggleRect.bottom;

            const $tr = $(this).closest('tr');
            const $table = $(this).closest('table, [data-table], [data-table-wrapper]');
            let isNearTableBottom = false;
            if ($tr.length && $table.length) {
                const tableRect = $table[0].getBoundingClientRect();
                isNearTableBottom = (tableRect.bottom - toggleRect.bottom) < (menuHeight + 15);
            }

            if (isNearTableBottom || spaceBelow < menuHeight + 30) {
                $menu.removeClass('mt-1.5 mt-2 top-full origin-top-right').addClass('mb-1.5 bottom-full origin-bottom-right');
            } else {
                $menu.removeClass('mb-1.5 bottom-full origin-bottom-right').addClass('mt-1.5 top-full origin-top-right');
            }
        }
    });


    $(document).on('click', function(e) {
        if (!$(e.target).closest('[data-dropdown-menu], [data-dropdown-toggle], [data-dropdown-trigger]').length) {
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
