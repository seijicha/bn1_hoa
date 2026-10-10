# Test Results: ResidentController

**Target Under Test:** `app/Http/Controllers/Api/ResidentController.php`  
**Test File:** `tests/Feature/Api/ResidentControllerTest.php`  
**Execution Timestamp:** 2026-10-10 04:54:30 (UTC+8)  
**Environment:** PHP 8.5.0 | Laravel 12.x | DB: SQLite (Local)  
**Test Type:** Feature (API & Web Controller)

---

## Test Execution Command

```bash
vendor/bin/pest tests/Feature/Api/ResidentControllerTest.php
```

---

## Summary Metrics

| Metric | Result |
|---|---|
| **Total Tests** | 12 |
| **Passed** | 12 |
| **Failed** | 0 |
| **Total Assertions** | 64 |
| **Duration** | 0.95s |
| **Status** | ✅ PASS |

---

## Test Case Breakdown & Assertions (All Controller Methods)

### 1. `index()` / View Rendering & Authorization
- **Goal:** Verify that guest and unprivileged users are blocked, and authorized administrators can render the view page.
- **Assertions:**
  - [x] Assert redirect to login for unauthenticated visitors
  - [x] Assert redirect with error message for resident users without `residents.directory` permission
  - [x] Assert HTTP 200 OK and view `features.residents.index` rendered with `residents`, `metrics`, `streets` data
- **Result:** Pass ✅

### 2. `index()` / JSON API Listing & Multi-Filter
- **Goal:** Verify JSON API pagination structure, KPI metrics aggregation, and query filtering.
- **Assertions:**
  - [x] Assert HTTP 200 OK with standardized JSON structure (`success`, `residents.data`, `residents.links`, `residents.meta`, `metrics`, `streets`)
  - [x] Assert filtering by `residency_type` (e.g. `tenant`) isolates tenant records
  - [x] Assert filtering by search query `q` and `street` returns matching residents
- **Result:** Pass ✅

### 3. `store()` / Resident Registration & Validation
- **Goal:** Verify resident account creation, password hashing, and input validation.
- **Assertions:**
  - [x] Assert HTTP 201 Created and JSON payload containing created resident
  - [x] Assert database insertion in `users` with `role = 'resident'`, address, and emergency contact details
  - [x] Assert HTTP 422 Unprocessable Content when required fields (`name`, `email`, `mobile_number`, `residency_type`, `house_no`, `street_name`) fail validation
- **Result:** Pass ✅

### 4. `show()` / Profile Dossier Retrieval
- **Goal:** Verify single resident detail retrieval via Eloquent API Resource.
- **Assertions:**
  - [x] Assert HTTP 200 OK with formatted resident attributes (`id`, `name`, `full_address`, etc.)
- **Result:** Pass ✅

### 5. `update()` / Profile Updates
- **Goal:** Verify updating resident attributes, tenancy type, and emergency contacts.
- **Assertions:**
  - [x] Assert HTTP 200 OK on valid update request
  - [x] Assert database record reflected with updated attributes
- **Result:** Pass ✅

### 6. `toggleStatus()` / State Transition
- **Goal:** Verify toggling resident active/suspended status via PATCH.
- **Assertions:**
  - [x] Assert HTTP 200 OK and `is_active` toggled from true to false
  - [x] Assert subsequent toggle reactivates account
- **Result:** Pass ✅

### 7. `destroy()` / Resident Removal
- **Goal:** Verify deleting a resident record.
- **Assertions:**
  - [x] Assert HTTP 200 OK on deletion
  - [x] Assert database record removed from `users`
- **Result:** Pass ✅

---

## Notes & Observations

- RBAC permission enforcement (`residents.directory`) functions properly via `EnsureUserHasPermission` middleware.
- Response serialization leverages `ResidentResource` guaranteeing standardized API payloads.
