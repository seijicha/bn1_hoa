# Test Results: FacilityController API, Web & Livewire Endpoints

**Target Under Test:** `app/Http/Controllers/Api/FacilityController.php`, `app/Livewire/Admin/FacilityManager.php`  
**Test Files:** `tests/Feature/Api/FacilityControllerTest.php`, `tests/Feature/Web/FacilityControllerTest.php`, `tests/Feature/Livewire/Admin/FacilityManagerTest.php`  
**Execution Timestamp:** 2026-10-31 02:39:50 (UTC+8)  
**Environment:** PHP 8.5 | Laravel 12.x | DB: SQLite (Local Dev)  
**Test Type:** Feature (API Controller, Web Views & Livewire Component)

---

## Test Execution Command

```bash
php artisan test --compact tests/Feature/Api/FacilityControllerTest.php tests/Feature/Web/FacilityControllerTest.php tests/Feature/Livewire/Admin/FacilityManagerTest.php
```

---

## Summary Metrics

| Metric | Result |
|---|---|
| **Total Tests** | 20 |
| **Passed** | 20 |
| **Failed** | 0 |
| **Total Assertions** | 124 |
| **Duration** | 5.42s |
| **Status** | ✅ PASS |

---

## Test Case Breakdown & Assertions

### 1. `index()` — Administrative Directory & Metrics Access
- **Goal:** Verify that unauthenticated guests and unauthorized residents are rejected, while authorized facilities officers can retrieve paginated facilities and summary metrics.
- **Assertions:**
  - [x] Assert 401 Unauthorized for unauthenticated API requests
  - [x] Assert 403 Forbidden for residents without `facilities.manage` permission
  - [x] Assert 200 OK for staff with `facilities.manage` permission
  - [x] Assert JSON structure matches API specification (`facilities`, `metrics`, `categories`)
  - [x] Assert keyword query and category filter return matching facilities
- **Result:** Pass ✅

### 2. `store()` — Facility Creation & Availability Configuration
- **Goal:** Verify input validation and successful creation of any community facility with custom reservation date/time availability.
- **Assertions:**
  - [x] Assert 422 Unprocessable Content when required fields (`name`, `category`, `location`, `description`, `capacity_seated`, `capacity_standing`, `member_rate`, `non_member_rate`, `rate_unit`, `status`, `opening_time`, `closing_time`, `available_days`) are missing
  - [x] Assert 201 Created on valid submission with custom `opening_time`, `closing_time`, `available_from_date`, `available_until_date`, and `available_days`
  - [x] Assert database record created in `facilities` table with `is_open_for_reservation = true`
- **Result:** Pass ✅

### 3. `show()` — Facility Profile & Availability Retrieval
- **Goal:** Verify single facility retrieval via JSON API endpoint.
- **Assertions:**
  - [x] Assert 200 OK with accurate facility `code`, rates, and availability schedule
- **Result:** Pass ✅

### 4. `update()` & `updateAvailability()` — Facility & Schedule Modification
- **Goal:** Verify updating facility details as well as dedicated date/time availability schedules (`opening_time`, `closing_time`, `available_days`, `available_from_date`, `available_until_date`, `unavailable_dates`, `min_booking_hours`, `max_booking_hours`, `advance_lead_days`).
- **Assertions:**
  - [x] Assert 200 OK on full profile update and dedicated availability update
  - [x] Assert database state and audit trail (`facility.update`, `facility.update_availability`) recorded
- **Result:** Pass ✅

### 5. `toggleReservation()` & `destroy()` — Reservation Toggle & Deletion
- **Goal:** Verify toggling whether a facility is open for reservation and deleting a facility.
- **Assertions:**
  - [x] Assert 200 OK on `toggle-reservation` and flipped `is_open_for_reservation` boolean
  - [x] Assert 200 OK on `destroy` and record removed from `facilities` table
- **Result:** Pass ✅

### 6. Web View (`admin.facilities.index`) & Livewire (`FacilityManager`)
- **Goal:** Verify admin web view rendering, Livewire modal workflows, locked properties, and dynamic RBAC enforcement.
- **Assertions:**
  - [x] Assert guest and unauthorized resident are redirected to `admin.login`
  - [x] Assert 200 OK for authorized admin with `Facilities & Reservation Availability` view
  - [x] Assert Livewire `FacilityManager` creates, updates, configures availability, toggles weekdays, toggles reservation status, and deletes facilities with `AuditLog` entries
  - [x] Assert `selectedFacilityId` is `#[Locked]` against client tampering
- **Result:** Pass ✅

