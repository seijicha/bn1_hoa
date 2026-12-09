# Test Results: Home Page Split Scroll-Reveal Transitions

**Target Under Test:** `resources/components/public/home/home-view.blade.php` & `resources/js/features/public.js` (`publicScrollReveal`)  
**Test File:** `tests/Feature/PublicPortalControllerTest.php` & `tests/Unit/Resources/Js/Features/PublicScrollRevealTest.mjs`  
**Execution Timestamp:** 2026-11-21 23:05:35 (UTC+8)  
**Environment:** PHP 8.5 | Laravel 12 | DB: SQLite (Test) | Node.js Test Runner  
**Test Type:** Feature (Web / Blade View) & Unit (Alpine Client Provider)

---

## Test Execution Command

```bash
php artisan test --compact tests/Feature/PublicPortalControllerTest.php
node --test tests/Unit/Resources/Js/Features/PublicScrollRevealTest.mjs tests/Unit/Resources/Js/Features/PublicAboutScrollytellingTest.mjs
```

---

## Summary Metrics

| Metric | Pest Feature Suite | Node JS Unit Suite |
|---|---|---|
| **Total Tests** | 6 | 5 |
| **Passed** | 6 | 5 |
| **Failed** | 0 | 0 |
| **Total Assertions** | 76 | 25 |
| **Duration** | 1.76s | 0.10s |
| **Status** | ✅ PASS | ✅ PASS |

---

## Test Case Breakdown & Assertions

### 1. `PublicPortalControllerTest` — Home Page Split Scroll-Reveal Hooks
- **Goal:** Verify the public landing page renders `data-scroll-reveal`, `data-reveal-left`, and `data-reveal-right` hooks on the *Who We Are* and *Community Voices* split sections alongside all existing sections.
- **Assertions:**
  - [x] Assert HTTP 200 OK and `public.home.index` view
  - [x] Assert `data-scroll-reveal`, `data-reveal-left`, and `data-reveal-right` markers present
- **Result:** Pass ✅

### 2. `PublicScrollRevealTest.mjs` — `publicScrollReveal` Alpine Provider
- **Goal:** Verify intersection reveal trigger, one-shot observer disconnect, reduced-motion bypass, and `destroy()` teardown.
- **Assertions:**
  - [x] Starts `ready = true, revealed = false` and flips to `revealed = true` on intersection while disconnecting the observer
  - [x] Immediately sets `revealed = true` without creating an observer under `prefers-reduced-motion: reduce`
  - [x] Disconnects active observer on `destroy()`
- **Result:** Pass ✅

---

## Notes & Observations

- Production assets rebuilt with `npm run build` (`2.08s`) and PHP style checked with `vendor/bin/pint --dirty --format agent` (`passed`).
