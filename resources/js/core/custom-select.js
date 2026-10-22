/**
 * Custom Select Dropdown UI & Arrow Animation Handler
 */

export function initCustomSelects() {
    // Toggle custom select menu & arrow animation on trigger click
    $(document).on('click', '[data-custom-select-trigger]', function(e) {
        e.preventDefault();
        e.stopPropagation();

        const $container = $(this).closest('[data-custom-select]');
        const $menu = $container.find('[data-custom-select-menu]');
        const $chevron = $(this).find('[data-custom-select-chevron]');
        const isCurrentlyOpen = !$menu.hasClass('hidden');

        // Close all other open custom select menus and reset chevrons & z-indexes
        $('[data-custom-select-menu]').addClass('hidden');
        $('[data-custom-select-chevron]').removeClass('rotate-180');
        $('[data-custom-select-trigger]').attr('aria-expanded', 'false');
        $('[data-custom-select]').removeClass('z-50');

        if (!isCurrentlyOpen) {
            $menu.removeClass('hidden');
            $chevron.addClass('rotate-180');
            $container.addClass('z-50');
            $(this).attr('aria-expanded', 'true');
        }
    });

    // Handle option selection
    $(document).on('click', '[data-custom-select-option]', function(e) {
        e.preventDefault();
        e.stopPropagation();

        const $option = $(this);
        const value = $option.attr('data-value');
        const label = $option.attr('data-label') || $option.text().trim();
        const $container = $option.closest('[data-custom-select]');
        const $nativeSelect = $container.find('[data-custom-select-native]');
        const $trigger = $container.find('[data-custom-select-trigger]');
        const $menu = $container.find('[data-custom-select-menu]');
        const $chevron = $trigger.find('[data-custom-select-chevron]');

        // Update trigger label
        $container.find('[data-custom-select-label]').text(label);

        // Update active highlight and checkmark on options
        $container.find('[data-custom-select-option]')
            .removeClass('bg-primary/10 text-primary font-semibold')
            .addClass('text-slate-700 hover:bg-slate-100 hover:text-slate-900')
            .attr('aria-selected', 'false')
            .find('[data-option-check]').remove();

        $option
            .addClass('bg-primary/10 text-primary font-semibold')
            .removeClass('text-slate-700 hover:bg-slate-100 hover:text-slate-900')
            .attr('aria-selected', 'true');

        if (!$option.find('[data-option-check]').length) {
            $option.append('<svg class="w-3.5 h-3.5 text-primary shrink-0 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" data-option-check><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>');
        }

        // Close menu, reset z-index & reset arrow rotation
        $menu.addClass('hidden');
        $chevron.removeClass('rotate-180');
        $container.removeClass('z-50');
        $trigger.attr('aria-expanded', 'false');
        $trigger.trigger('focus');

        // Update native select and trigger change event for form handling / auto-submit
        if ($nativeSelect.val() !== value) {
            $nativeSelect.val(value).trigger('change');
        }
    });

    // Sync custom select UI when native select is modified programmatically
    $(document).on('change', '[data-custom-select-native]', function() {
        const $native = $(this);
        const val = $native.val();
        const $container = $native.closest('[data-custom-select]');
        const $matchingOption = $container.find(`[data-custom-select-option][data-value="${val}"]`);

        if ($matchingOption.length) {
            const label = $matchingOption.attr('data-label') || $matchingOption.text().trim();
            $container.find('[data-custom-select-label]').text(label);

            $container.find('[data-custom-select-option]')
                .removeClass('bg-primary/10 text-primary font-semibold')
                .addClass('text-slate-700 hover:bg-slate-100 hover:text-slate-900')
                .attr('aria-selected', 'false')
                .find('[data-option-check]').remove();

            $matchingOption
                .addClass('bg-primary/10 text-primary font-semibold')
                .removeClass('text-slate-700 hover:bg-slate-100 hover:text-slate-900')
                .attr('aria-selected', 'true')
                .append('<svg class="w-3.5 h-3.5 text-primary shrink-0 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" data-option-check><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>');
        }
    });

    // Keep the custom listbox usable from the keyboard.
    $(document).on('keydown', '[data-custom-select-trigger], [data-custom-select-option]', function(e) {
        const $container = $(this).closest('[data-custom-select]');
        const $trigger = $container.find('[data-custom-select-trigger]');
        const $menu = $container.find('[data-custom-select-menu]');
        const $options = $menu.find('[data-custom-select-option]');

        if (e.key === 'Tab' || e.key === 'Escape') {
            $menu.addClass('hidden');
            $container.removeClass('z-50');
            $trigger.attr('aria-expanded', 'false').find('[data-custom-select-chevron]').removeClass('rotate-180');
            if (e.key === 'Escape') {
                e.preventDefault();
                $trigger.trigger('focus');
            }
            return;
        }

        if (!['ArrowDown', 'ArrowUp', 'Home', 'End', 'Enter', ' '].includes(e.key)) {
            return;
        }

        e.preventDefault();

        if ($(this).is('[data-custom-select-trigger]')) {
            if ($menu.hasClass('hidden')) {
                $trigger.trigger('click');
            }
            const $selected = $options.filter('[aria-selected="true"]');
            ($selected.length ? $selected : $options.first()).trigger('focus');
            return;
        }

        if (e.key === 'Enter' || e.key === ' ') {
            $(this).trigger('click');
            return;
        }

        const index = $options.index(this);
        let nextIndex = index;
        if (e.key === 'Home') {
            nextIndex = 0;
        } else if (e.key === 'End') {
            nextIndex = $options.length - 1;
        } else {
            nextIndex = (index + (e.key === 'ArrowDown' ? 1 : -1) + $options.length) % $options.length;
        }
        $options.eq(nextIndex).trigger('focus');
    });

    // Close all open custom select menus when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('[data-custom-select]').length) {
            $('[data-custom-select-menu]').addClass('hidden');
            $('[data-custom-select-chevron]').removeClass('rotate-180');
            $('[data-custom-select]').removeClass('z-50');
            $('[data-custom-select-trigger]').attr('aria-expanded', 'false');
        }
    });

    // Close on Escape key
    $(document).on('keydown', function(e) {
        if (e.key === 'Escape') {
            $('[data-custom-select-menu]').addClass('hidden');
            $('[data-custom-select-chevron]').removeClass('rotate-180');
            $('[data-custom-select]').removeClass('z-50');
            $('[data-custom-select-trigger]').attr('aria-expanded', 'false');
        }
    });
}
