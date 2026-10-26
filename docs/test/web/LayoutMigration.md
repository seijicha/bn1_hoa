# Test Results: Shared Layout Migration

**Target Under Test:** Layout components/shells, account menu, navigation primitives and Alpine layout providers  
**Test Files:** `tests/Feature/Views/LayoutComponentsTest.php`, `tests/Unit/Resources/Js/Core/LayoutStateTest.mjs`, affected view/Livewire/auth/admin suites  
**Execution Timestamp:** 2026-10-23 13:23:00 (UTC+8)  
**Environment:** PHP 8.5.11 | Laravel 12.69.2 | Livewire 4.4.8 | Tailwind 4.3.3 | Node 24.20.0 | SQLite testing database  
**Test Type:** Feature (Web/Views), JavaScript provider behavior and compatibility regression

## Test Execution Command

```bash
php artisan test --compact tests/Feature/Views tests/Feature/Livewire tests/Feature/PublicPortalControllerTest.php tests/Feature/Web/ResidentAuthControllerTest.php tests/Feature/Web/Admin tests/Feature/Web/UserControllerTest.php tests/Feature/Web/ResidentControllerTest.php tests/Feature/Web/AccountVerificationControllerTest.php tests/Feature/Web/AdvisoryControllerTest.php tests/Feature/Web/BoardResolutionControllerTest.php tests/Feature/Web/AuditLogControllerTest.php tests/Feature/RoleControllerTest.php
node --test tests/Unit/Resources/Js/Core/LayoutStateTest.mjs
```

## Summary Metrics

| Metric | PHP regression suite | JavaScript provider tests |
|---|---|---|
| Total tests | 152 | 6 |
| Passed | 152 | 6 |
| Failed | 0 | 0 |
| Assertions | 567 | Node strict assertions |
| Duration | 12.93s | 99.579ms |
| Status | PASS | PASS |

Final component compilation/Livewire subset after stable navigation keys: 53 tests, 145 assertions, 2.80s. New layout file alone: 11 tests, 58 assertions, 1.32s.

## Test Case Breakdown & Assertions

### Navigation rendering and permissions
- Current admin route has exactly one active sidebar link.
- Seven unfinished admin destinations are disabled and have no href.
- Staff sees only modules granted by its role.
- The portal shell renders without missing resident route exceptions or nonexistent service hrefs; resident users do not receive admin navigation.
- Public navigation identifies the active route; real footer email and emergency telephone links remain intact.

### Identity, logout and accessibility contracts
- User-provided identity is escaped.
- Both account-menu variants retain the correct POST logout destination and CSRF input.
- Guest users receive no account/logout controls.
- Disabled navigation is non-navigable and never marked current.
- Drawer triggers point to the correct sidebar; main/sidebars declare inert bindings, close controls and skip-link associations.

### Alpine providers
- Opening the mobile drawer focuses its close control; closing returns focus and closes overlays once.
- Desktop resize clears drawer state without returning focus to a hidden mobile trigger.
- Desktop public navigation closes the mobile disclosure; Escape focus callbacks only run for an open disclosure.
- Active submenus override stale closed preferences; descendant activation saves the correct root group and preserves other groups.
- Malformed saved state falls back safely.
- Clock formats a fixed UTC instant as the correct Manila date/time and clears its interval on teardown.

## Notes & Observations

- `npm run build`, `php vendor/bin/pint --dirty --format agent` and `git diff --check` passed.
- Impeccable reported three warnings for the existing Inter font in the three shells. Retained deliberately: this is an incumbent refinement, and the skill prioritizes the established brief/identity; Operate guidance also permits a familiar interface sans. No detector configuration or ignores were changed.
- Livewire version-matched documentation was read through Boost; manual ESM bundling and one shared Alpine runtime remain intact.
- Browser verification could not run: the computer-use browser inventory was empty. Existing admin/public screenshots were reviewed as visual references. Fresh desktop/mobile screenshots, native focus trapping/scroll locking and console inspection remain unverified; provider tests do not substitute for real browser rendering.
- No dependencies, database schema, backend routes or legacy CSS utilities/imports changed in this batch. Other uncommitted work was preserved.
