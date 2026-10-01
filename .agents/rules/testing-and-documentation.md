# Automated Testing & Documentation Protocols

## 1. Test Folder Organization (1:1 Class & Controller Mirroring)

Never place test files in flat dumps or split them into single-action subdirectories. Tests MUST mirror the exact directory and class structure of the source code being tested, where one test file covers all methods/functions for that class/controller:
- **Feature & API Tests (`tests/Feature/`):**
  - API Controllers: `tests/Feature/Api/<ControllerName>Test.php` (e.g., `tests/Feature/Api/LoginControllerTest.php`, `tests/Feature/Api/IncidentControllerTest.php`, `tests/Feature/Api/BookingControllerTest.php`).
  - Web Controllers: `tests/Feature/Web/<ControllerName>Test.php` (e.g., `tests/Feature/Web/GatePassControllerTest.php`, `tests/Feature/Web/DashboardControllerTest.php`).
- **Unit Tests (`tests/Unit/`):**
  - Services: `tests/Unit/Services/<ServiceName>Test.php` (e.g., `tests/Unit/Services/BookingServiceTest.php`, `tests/Unit/Services/GatePassServiceTest.php`).
  - Models: `tests/Unit/Models/<ModelName>Test.php` (e.g., `tests/Unit/Models/UserTest.php`, `tests/Unit/Models/FacilityReservationTest.php`).
  - Helpers: `tests/Unit/Helpers/<HelperName>Test.php` (e.g., `tests/Unit/Helpers/PricingCalculatorTest.php`).

## 2. Mandatory Execution on Modification

- Execute `php artisan test` (or targeted test `php artisan test --filter=<TestName>` / `vendor/bin/pest <path>`) for every API endpoint, controller, migration, model, policy, or service creation/edit.
- Ensure **100% passing test assertions** before concluding tasks.

## 3. Mandatory Test Result Documentation

- Whenever testing is executed for an actionable prompt, create or update the corresponding test record in `docs/test/<domain-or-layer>/<file-name>.md` (e.g., `docs/test/api/IncidentController.md`, `docs/test/unit/BookingService.md`).
- Strictly follow the structure provided in `docs/test/TEMPLATE.md`.
- Record the execution timestamp, runtime environment, test commands, summary metrics (passed/failed/assertions/duration), and detailed test assertions before completing the task.
