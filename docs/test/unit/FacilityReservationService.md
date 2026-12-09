# Test Results: FacilityReservationService Domain Service

**Target Under Test:** `app/Services/FacilityReservationService.php`  
**Test File:** `tests/Unit/Services/FacilityReservationServiceTest.php`  
**Execution Timestamp:** 2026-10-31 03:11:00 (UTC+8)  
**Environment:** PHP 8.5 | Laravel 12.x | DB: SQLite (Local Dev)  
**Test Type:** Unit (Domain Service Layer)

---

## Test Execution Command

```bash
php artisan test --compact tests/Unit/Services/FacilityReservationServiceTest.php
```

---

## Summary Metrics

| Metric | Result |
|---|---|
| **Total Tests** | 2 |
| **Passed** | 2 |
| **Failed** | 0 |
| **Total Assertions** | 10 |
| **Duration** | 0.48s |
| **Status** | ✅ PASS |

---

## Test Case Breakdown & Assertions

### 1. `calculateFees()` — Facility Rate Schedule & Classification Fee Calculation
- **Goal:** Verify accurate computation of `base_fee`, `lighting_fee`, `security_deposit`, and `total_amount` for residents (`member_rate`), guests (`non_member_rate`), and HOA officials (fee waived).
- **Assertions:**
  - [x] Assert member 4-hour block with lighting computes `base_fee = 3500`, `lighting_fee = 400`, `security_deposit = 2000`, `total_amount = 5900`
  - [x] Assert non-member 8-hour booking (2 blocks) computes `base_fee = 11000`, `total_amount = 13000`
  - [x] Assert `hoa_official` booking waives all fees (`total_amount = 0.00`)
- **Result:** Pass ✅

### 2. `validateFacilityAvailability()` — Facility Schedule, Weekday, Blackout & Duration Enforcement
- **Goal:** Verify that reservation requests are validated against the target `Facility`'s `available_days`, `unavailable_dates`, `opening_time`–`closing_time`, and `min_booking_hours`–`max_booking_hours`.
- **Assertions:**
  - [x] Assert valid Saturday booking succeeds and generates `RES-YYYY-###` reference code
  - [x] Assert `ValidationException` thrown when booking on an excluded weekday
  - [x] Assert `ValidationException` thrown when booking on a listed blackout date
  - [x] Assert `ValidationException` thrown when booking duration is shorter than `min_booking_hours`
- **Result:** Pass ✅

