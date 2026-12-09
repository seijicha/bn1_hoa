# Test Results: FacilityService Domain Service

**Target Under Test:** `app/Services/FacilityService.php`  
**Test File:** `tests/Unit/Services/FacilityServiceTest.php`  
**Execution Timestamp:** 2026-10-31 02:39:50 (UTC+8)  
**Environment:** PHP 8.5 | Laravel 12.x | DB: SQLite (Local Dev)  
**Test Type:** Unit (Domain Service Layer)

---

## Test Execution Command

```bash
php artisan test --compact tests/Unit/Services/FacilityServiceTest.php
```

---

## Summary Metrics

| Metric | Result |
|---|---|
| **Total Tests** | 2 |
| **Passed** | 2 |
| **Failed** | 0 |
| **Total Assertions** | 9 |
| **Duration** | 0.45s |
| **Status** | ✅ PASS |

---

## Test Case Breakdown & Assertions

### 1. `create()` — Sequential Facility Code & Slug Generation
- **Goal:** Verify that creating a facility automatically assigns a unique `FAC-###` code, generates a unique URL slug, normalizes operating hours and weekdays, and records an audit log entry.
- **Assertions:**
  - [x] Assert generated `code` starts with `FAC-`
  - [x] Assert `slug` matches `bagong-nayon-1-covered-court`
  - [x] Assert `is_open_for_reservation` is persisted accurately
- **Result:** Pass ✅

### 2. `isAvailableForSlot()` — Date & Time Slot Availability Evaluation
- **Goal:** Verify that `isAvailableForSlot()` checks `is_open_for_reservation`, operational status, `available_from_date`, `available_until_date`, `unavailable_dates` blackout list, allowed `available_days` of the week, and daily `opening_time` / `closing_time`.
- **Assertions:**
  - [x] Assert `true` when date and time slot fall within allowed date range, allowed weekday, and operating hours
  - [x] Assert `false` when date is listed in `unavailable_dates` blackout list
  - [x] Assert `false` when date falls on a weekday excluded from `available_days`
  - [x] Assert `false` when requested start/end time is outside `opening_time`–`closing_time`
  - [x] Assert `false` when requested date is outside `available_from_date`–`available_until_date`
  - [x] Assert `false` after facility reservation status is toggled closed via `toggleReservationOpen()`
- **Result:** Pass ✅

