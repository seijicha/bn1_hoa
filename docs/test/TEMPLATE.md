# Test Results: [Target Controller / Service / Class]

**Target Under Test:** `[e.g., app/Http/Controllers/Api/IncidentController.php]`  
**Test File:** `[e.g., tests/Feature/Api/IncidentControllerTest.php]`  
**Execution Timestamp:** YYYY-MM-DD HH:MM:SS (UTC+X)  
**Environment:** PHP [Version] | Laravel [Version] | DB: [MySQL/SQLite]  
**Test Type:** [Feature (API / Controller) / Unit (Service / Model / Helper)]

---

## Test Execution Command

```bash
php artisan test --filter=IncidentControllerTest
```

---

## Summary Metrics

| Metric | Result |
|---|---|
| **Total Tests** | [e.g., 6] |
| **Passed** | [e.g., 6] |
| **Failed** | [e.g., 0] |
| **Total Assertions** | [e.g., 22] |
| **Duration** | [e.g., 0.42s] |
| **Status** | ✅ PASS / ❌ FAIL |

---

## Test Case Breakdown & Assertions (All Controller / Class Methods)

### 1. `index()` / List & Filter Method
- **Goal:** [Verify listing and filtering functionality]
- **Assertions:**
  - [x] Assert HTTP 200 OK / returns paginated list
  - [x] Assert JSON payload conforms to expected schema
- **Result:** Pass ✅

### 2. `store()` / Creation & Validation Method
- **Goal:** [Verify store endpoint, payload validation, and database insertion]
- **Assertions:**
  - [x] Assert HTTP 201 Created on valid input
  - [x] Assert database record created in table
  - [x] Assert 422 Unprocessable Content when required fields are missing
- **Result:** Pass ✅

### 3. `show()` / Retrieval Method
- **Goal:** [Verify single item retrieval and not-found handling]
- **Assertions:**
  - [x] Assert HTTP 200 OK with correct record details
  - [x] Assert 404 Not Found for non-existent record
- **Result:** Pass ✅

### 4. `update()` & `destroy()` / Modification & Authorization
- **Goal:** [Verify status update, role authorization, and deletion]
- **Assertions:**
  - [x] Assert HTTP 200 OK on authorized update
  - [x] Assert 403 Forbidden when unauthorized role attempts action
- **Result:** Pass ✅

---

## Notes & Observations

- [Any remarks on mock data, database transactions, query performance, or external services]
