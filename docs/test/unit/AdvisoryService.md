# Test Results: AdvisoryService Domain Business Logic

**Target Under Test:** `app/Services/AdvisoryService.php`  
**Test File:** `tests/Unit/Services/AdvisoryServiceTest.php`  
**Execution Timestamp:** 2026-10-21 18:17:45 (UTC+8)  
**Environment:** PHP 8.5 | Laravel 12.x | DB: SQLite (Local Dev)  
**Test Type:** Unit (Domain Service)

---

## Test Execution Command

```bash
php artisan test --filter=AdvisoryServiceTest
```

---

## Summary Metrics

| Metric | Result |
|---|---|
| **Total Tests** | 5 |
| **Passed** | 5 |
| **Failed** | 0 |
| **Total Assertions** | 29 |
| **Duration** | 0.45s |
| **Status** | ✅ PASS |

---

## Test Case Breakdown & Assertions

### 1. `getPublicAdvisories()` — Sorting & Scope Verification
- **Goal:** Verify that only published advisories are returned, with pinned items prioritized first, followed by publication date in descending order.
- **Assertions:**
  - [x] Assert published records are retrieved while draft records are omitted
  - [x] Assert pinned notices appear at the top of the collection
- **Result:** Pass ✅

### 2. Category & Keyword Filtering
- **Goal:** Verify query filtering across advisory categories and text keywords.
- **Assertions:**
  - [x] Assert category filter restricts results to requested category
  - [x] Assert keyword search matches across title, reference code, and summary
- **Result:** Pass ✅

### 3. `create()` — Advisory Generation & Audit Telemetry
- **Goal:** Verify automatic reference code and slug generation, author attribution, and immutable audit logging.
- **Assertions:**
  - [x] Assert model created with generated reference code and slug
  - [x] Assert `audit_logs` table records `advisory.create` event under module `Governance`
- **Result:** Pass ✅

### 4. `togglePin()` — Priority State Mutation
- **Goal:** Verify toggling pinned boolean and recording state diffs in audit telemetry.
- **Assertions:**
  - [x] Assert `is_pinned` flips from false to true
  - [x] Assert `audit_logs` captures state diff (`oldValues` and `newValues`)
- **Result:** Pass ✅

### 5. `delete()` — Notice Removal
- **Goal:** Verify deletion and corresponding audit trail entry.
- **Assertions:**
  - [x] Assert advisory removed from database
  - [x] Assert `audit_logs` records `advisory.delete` event
- **Result:** Pass ✅
