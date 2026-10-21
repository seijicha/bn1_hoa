# Test Results: AdvisoryController API & Web Endpoints

**Target Under Test:** `app/Http/Controllers/Api/AdvisoryController.php`  
**Test Files:** `tests/Feature/Api/AdvisoryControllerTest.php`, `tests/Feature/Web/AdvisoryControllerTest.php`  
**Execution Timestamp:** 2026-10-21 18:17:45 (UTC+8)  
**Environment:** PHP 8.5 | Laravel 12.x | DB: SQLite (Local Dev)  
**Test Type:** Feature (API Controller & Web Views)

---

## Test Execution Command

```bash
php artisan test --filter=AdvisoryControllerTest
```

---

## Summary Metrics

| Metric | Result |
|---|---|
| **Total Tests** | 14 |
| **Passed** | 14 |
| **Failed** | 0 |
| **Total Assertions** | 58 |
| **Duration** | 0.85s |
| **Status** | ✅ PASS |

---

## Test Case Breakdown & Assertions

### 1. `index()` — Administrative & Public Data Access
- **Goal:** Verify that unauthenticated guests and unauthorized residents are rejected, while authorized governance officers can retrieve paginated advisories and metrics.
- **Assertions:**
  - [x] Assert 401 Unauthorized for unauthenticated API requests
  - [x] Assert 403 Forbidden for residents without `governance.advisories` permission
  - [x] Assert 200 OK for staff with permission
  - [x] Assert JSON structure matches API specification (records, metrics, categories)
  - [x] Assert keyword query filters title and summary correctly
- **Result:** Pass ✅

### 2. `store()` — Notice Creation & Validation
- **Goal:** Verify input validation and successful advisory creation with database persistence.
- **Assertions:**
  - [x] Assert 422 Unprocessable Content when required fields (title, category, summary, content, affected areas, office) are missing
  - [x] Assert 201 Created on valid submission with correct JSON structure
  - [x] Assert database record created in `advisories` table with correct attributes
- **Result:** Pass ✅

### 3. `show()` — Notice Dossier Retrieval
- **Goal:** Verify single advisory retrieval via JSON API endpoint.
- **Assertions:**
  - [x] Assert 200 OK with accurate reference code and attributes
- **Result:** Pass ✅

### 4. `update()` — Notice Modification
- **Goal:** Verify updating advisory details, category, and priority flags.
- **Assertions:**
  - [x] Assert 200 OK on update
  - [x] Assert database state updated in `advisories` table
- **Result:** Pass ✅

### 5. `togglePin()` & `setStatus()` — State Transitions
- **Goal:** Verify pinning/unpinning and status changes (draft, published, archived).
- **Assertions:**
  - [x] Assert 200 OK on toggle pin
  - [x] Assert database updated with flipped `is_pinned` boolean
  - [x] Assert 200 OK on status transition to `archived`
  - [x] Assert database status updated
- **Result:** Pass ✅

### 6. `destroy()` — Deletion
- **Goal:** Verify permanent deletion of advisory records.
- **Assertions:**
  - [x] Assert 200 OK on delete
  - [x] Assert record removed from `advisories` table
- **Result:** Pass ✅

### 7. Web View Access (`admin.advisories.index`)
- **Goal:** Verify admin web view rendering and guest/resident access guards.
- **Assertions:**
  - [x] Assert guest is redirected to `admin.login`
  - [x] Assert unauthorized resident is redirected to `admin.login`
  - [x] Assert 200 OK for authorized admin and view rendered with table, stat cards, and modal components
- **Result:** Pass ✅
