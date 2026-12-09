# Session Memory: Advisory Search & Filter Alignment & Gap Fix

**Date:** October 28, 2026
**Sequence:** 10-28-26-7
**Focus:** Fix alignment and 0px collapsed gap between the advisory directory search bar and category filter pill buttons.

## Context & Problem
In `resources/views/livewire/portal/advisory-directory.blade.php`, the card body used Tailwind class `space-y-4` while the child search component `<x-ui.input>` carried `wrapperClass="m-0"`. In Tailwind CSS v4, `space-y-*` applies via `:where(.space-y-4 > :not(:last-child))` which carries zero CSS specificity `(0, 0, 0)`. The `.m-0` class on the search wrapper carries class specificity `(0, 1, 0)` and completely neutralized the `margin-block-end` spacing, causing the category filter pill buttons to sit directly touching (0px gap) against the bottom border of the search input box.

## Changes Made
1. **[advisory-directory.blade.php](file:///c:/Users/USER/Documents/bn1_hoa/resources/views/livewire/portal/advisory-directory.blade.php)**:
   - Changed `bodyClass` from `p-4 sm:p-5 space-y-4` to `p-4 sm:p-5 flex flex-col gap-4`. Flexbox gap provides robust, un-collapsible 16px (1rem) spacing between the search input, category filters, and result count badge without relying on fragile child margins.
   - Added `items-center` to the category filter group container for consistent vertical alignment of filter pills.
2. **[search-filter.blade.php](file:///c:/Users/USER/Documents/bn1_hoa/resources/components/commons/search-filter.blade.php)**:
   - Proactively updated `:bodyClass` and the category form wrapper from `space-y-4` to `flex flex-col gap-4` to prevent identical margin-collapse behavior when category filters are enabled.

## Verification
- Verified visually in the browser subagent via screenshots at `http://127.0.0.1:8000/advisories`: clear, uniform 16px vertical gap between the search input and the filter buttons, matching the design system and count badge spacing.
- Executed Pest tests: `vendor/bin/pest tests/Feature/Livewire/Portal/AdvisoryDirectoryTest.php` (8/8 passed, 23 assertions).
- Ran code formatter: `vendor/bin/pint --dirty --format agent` (passed).
