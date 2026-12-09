# Test Results: Google OAuth Sign-In (Residents & Administrators)

**Target Under Test:** `app/Http/Controllers/Auth/GoogleAuthController.php` & `app/Services/AuthenticationService.php::authenticateWithGoogle()`  
**Test File:** `tests/Feature/Web/GoogleAuthControllerTest.php`, `tests/Feature/Web/ResidentAuthControllerTest.php`, `tests/Feature/Web/Admin/AdminAuthControllerTest.php`  
**Execution Timestamp:** 2026-11-22 01:03:04 (UTC+8)  
**Environment:** PHP 8.5 | Laravel 12 | `laravel/socialite` v5.33.0 | DB: SQLite (Test)  
**Test Type:** Feature (Web / OAuth Authentication)

---

## Test Execution Command

```bash
php artisan test --compact tests/Feature/Web/GoogleAuthControllerTest.php tests/Feature/Web/ResidentAuthControllerTest.php tests/Feature/Web/Admin/AdminAuthControllerTest.php
```

---

## Summary Metrics

| Metric | Result |
|---|---|
| **Total Tests** | 26 |
| **Passed** | 26 |
| **Failed** | 0 |
| **Total Assertions** | 129 |
| **Duration** | 2.29s |
| **Status** | ✅ PASS |

---

## Test Case Breakdown & Assertions

### 1. `GoogleAuthControllerTest` (7 tests)
- [x] Renders "Continue with Google" buttons on `/login` and `/admin/login`
- [x] Gracefully redirects back with error when `GOOGLE_CLIENT_ID` / `GOOGLE_CLIENT_SECRET` are unset
- [x] Authenticates active resident with personal Gmail, links `google_id`, and redirects to `portal.dashboard`
- [x] Blocks inactive/pending resident Gmail sign-in with approval notice
- [x] Redirects unregistered Gmail on resident login to `/register` with prefilled name and email
- [x] Authenticates active admin/staff Gmail, links `google_id`, and redirects to `admin.dashboard`
- [x] Rejects resident Gmail attempting admin Google sign-in
- **Result:** Pass ✅

---

## Notes & Observations

- Database refreshed cleanly with `php artisan migrate:fresh --seed` after adding `google_id` and `google_avatar` to the origin `users` migration.
- Vite production assets rebuilt (`npm run build` in `2.48s`) and Pint formatting verified (`passed`).
