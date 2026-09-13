---
description: Generate a structured step-by-step implementation plan based on the next checklist items in project-status.md, architecture.md, and relevant session memories.
---

# Create Implementation Plan Workflow

Follow this workflow whenever preparing to implement a new feature, module, or task:

```
Please follow the structured implementation planning workflow below:

1. Read Architecture Specifications:
   - Read `docs/architecture/architecture.md` to ground the plan in established patterns (Laravel 12, Blade + Custom CSS + jQuery, MySQL, Eloquent, Service classes, RBAC).
   - Verify table schemas, route patterns, state machines, and data isolation requirements relevant to the feature.

2. Inspect Project Status & Identify Target Checklist:
   - Read `docs/project-status/project-status.md`.
   - Locate the current active phase and extract the next unchecked items to be tackled.
   - Define the exact scope of work for the prompt.

3. Review Related Memory Context:
   - Check `docs/memory/` for recent session summaries (`MM-DD-YY-SEQUENCE-TITLE.md`) or active logs (`MM-DD-YY-SEQUENCE.md`) related to the target feature.
   - Carry forward any previous architectural decisions, naming conventions, or settled constraints.

4. Formulate the Structured Implementation Plan:
   Structure the plan into explicit, sequential steps:

   ### Step 1: [Component / Layer / Action]
   - **Files to Create / Modify:** List exact file paths (e.g., migrations, models, seeders).
   - **Details:** Schema definition, relationships, casts, and constraints.

   ### Step 2: [Business Logic / Service Layer]
   - **Files to Create / Modify:** List exact file paths (e.g., `app/Services/<ServiceName>.php`).
   - **Details:** State transitions, validation logic, calculations, and error handling.

   ### Step 3: [HTTP / Controller & Routing Layer]
   - **Files to Create / Modify:** List exact file paths (e.g., `app/Http/Controllers/...`, `routes/web.php`, `routes/api.php`).
   - **Details:** Endpoints, Form Requests, authorization policies/middleware, and JSON/view responses.

   ### Step 4: [Frontend / Blade Views, CSS & jQuery]
   - **Files to Create / Modify:** List exact file paths (e.g., `resources/views/...`, `resources/css/...`, `resources/js/...`).
   - **Details:** Blade layout integration, modular custom CSS styling, and jQuery AJAX interactions / DOM manipulation.

   ### Step 5: [Automated Testing & Documentation (MANDATORY)]
   - **Test File to Create / Update:** Mirror 1:1 class structure (e.g., `tests/Feature/Api/<ControllerName>Test.php` or `tests/Unit/Services/<ServiceName>Test.php`).
   - **Execution Command:** `php artisan test --filter=<TestName>` (Targeting 100% passing assertions).
   - **Documentation Target:** `docs/test/<domain-or-layer>/<file-name>.md` following `docs/test/TEMPLATE.md`.

   ### Step 6: [Project Status & Memory Logging]
   - **Project Status:** Check off completed items in `docs/project-status/project-status.md`.
   - **Active Memory Log:** Append prompt record to `docs/memory/MM-DD-YY-SEQUENCE.md` following `docs/memory/TEMPLATE.md`.

5. Present Plan for User Approval:
   - Present the structured plan clearly and ask the user:
     "Does this implementation plan look good to proceed?"
   - Do NOT execute source code changes until the user gives confirmation or feedback.
```
