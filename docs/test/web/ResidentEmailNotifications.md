# Test Results: Resident Email Notifications & Password Reset

**Target Under Test:** `app/Mail/{FacilityBookingReceiptMail,CommunityAdvisoryMail,AccountVerifiedMail}.php`, `app/Http/Controllers/Auth/ResidentPasswordResetController.php`, `app/Http/Requests/Auth/{ForgotPasswordRequest,ResetPasswordRequest,ResidentRegisterRequest}.php`, `app/Services/{ResidentPortalService,OfficialReceiptService,AdvisoryService,AccountVerificationService}.php`  
**Test File:** `tests/Feature/Web/ResidentEmailNotificationsTest.php`, `tests/Feature/Web/ResidentAuthControllerTest.php`, `tests/Feature/Web/GoogleAuthControllerTest.php`, `tests/Feature/Livewire/Portal/ResidentPortalModulesTest.php`, `tests/Unit/Services/{AccountVerificationServiceTest,AdvisoryServiceTest,OfficialReceiptServiceTest}.php`  
**Execution Timestamp:** 2026-11-22 02:06:49 (UTC+8)  
**Environment:** PHP 8.5 | Laravel 12 | DB: SQLite (Test)  
**Test Type:** Feature (Web / Mail / Auth) & Unit (Domain Services)

---

## Test Execution Command

```bash
php artisan test --compact tests/Feature/Web/ResidentEmailNotificationsTest.php tests/Feature/Web/ResidentAuthControllerTest.php tests/Feature/Web/GoogleAuthControllerTest.php tests/Feature/Livewire/Portal/ResidentPortalModulesTest.php tests/Unit/Services/AccountVerificationServiceTest.php tests/Unit/Services/AdvisoryServiceTest.php tests/Unit/Services/OfficialReceiptServiceTest.php
```

---

## Summary Metrics

| Metric | Result |
|---|---|
| **Total Tests** | 38 |
| **Passed** | 38 |
| **Failed** | 0 |
| **Total Assertions** | 195 |
| **Duration** | 4.50s |
| **Status** | ✅ PASS |

---

## Test Case Breakdown & Assertions

### 1. `ResidentEmailNotificationsTest` (5 tests)
- [x] Enforces required personal email address during resident registration
- [x] Queues `FacilityBookingReceiptMail` on facility reservation creation and Official Receipt issuance
- [x] Queues `CommunityAdvisoryMail` only to active residents when published (not on drafts or inactive residents)
- [x] Queues `AccountVerifiedMail` on verification approval (and not on rejection)
- [x] Dispatches Laravel password reset notification and resets resident password with valid token
- **Result:** Pass ✅

---

## Notes & Observations

- Vite production build (`npm run build` in `2.88s`) and Pint (`passed`) succeeded cleanly.
- Quoted `MAIL_PASSWORD` in `.env` so dotenv parses spaces in the Gmail App Password cleanly.
