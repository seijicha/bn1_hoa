# Barangay Bagong Nayon 1 HOA Service Portal
## System Architecture & Technical Specifications

---

## 1. Executive Overview & Design Philosophy

The **Barangay Bagong Nayon 1 Homeowners Association (BN1 HOA) Service Portal** is an integrated full-stack web application built on **Laravel 12 (PHP 8.5)**, **Blade Components**, and **jQuery**. It serves as the primary digital operations platform for community administration, resident services, facility reservations, financial audits, and governance workflows.

### Architectural Tenets
1. **Flexible, Modular Evolution:** Built around domain services, atomic UI primitives, and clear layer boundaries that facilitate rapid, agile feature iteration without rigid phase dependencies.
2. **Server-Rendered Component Architecture:** Adopts a Next.js App Router-style component organization inside Laravel Blade, separating thin route entrypoints from cohesive feature components and reusable UI primitives.
3. **Decoupled API & View Routes:** Complete separation of route concerns—`routes/web.php` handles authenticated Blade page rendering, while `routes/api.php` manages JSON mutations, state toggles, and data APIs.
4. **Native, Extensible RBAC:** Granular database-backed Role-Based Access Control (`roles`, `permissions`, `permission_role`) with Gate-level Superadmin bypass and runtime middleware enforcement.
5. **Tamper-Evident Auditability:** Built-in immutable audit logging (`AuditLogger` service) capturing state diffs, actors, client IPs, and device user-agents across all sensitive platform mutations.
6. **Utility-First Design System:** 100% styled via authentic Tailwind CSS utilities and brand design tokens with strict avoidance of ad-hoc or custom stylesheets.

---

## 2. Technology Stack & Topology

| Layer / Concern | Technology | Architectural Role |
|---|---|---|
| **Runtime & Framework** | PHP 8.5 / Laravel 12 | Core MVC framework, dependency injection, Eloquent ORM, queued jobs |
| **Database** | MySQL 8.x *(SQLite for local dev)* | Relational database with composite indexing and foreign key constraints |
| **Frontend Templating** | Laravel Blade | Server-side templating organized into Next.js-style feature modules |
| **CSS & Design System** | Tailwind CSS Utility Architecture | Modular utilities (`resources/css/base/utilities.css`) and brand tokens (`variables.css`) |
| **Client Interactivity** | jQuery (`^4.0.0`) & Ajax | Unobtrusive DOM manipulation, dynamic modals, instant reactive filtering, AJAX mutations |
| **Icons** | Blade Lucide (`mallardduck/blade-lucide-icons`) | Standardized SVG iconography via `<x-ui.icon>` |
| **Authentication & RBAC** | Native Laravel Session Auth + Dynamic RBAC | Multi-guard session authentication, dynamic permissions matrix, and role middleware |
| **Audit & Logging** | Dedicated `AuditLogger` Service | Centralized telemetry, security event logging, and mutation diff capture |
| **SMS Gateway** | Semaphore API *(Queued)* | Asynchronous transactional SMS notifications for approvals and alerts |
| **Code Style & QA** | Laravel Pint & Pest | Automated code formatting and 1:1 mirrored feature/unit test suites |

---

## 3. Application Architecture & Layer Boundaries

```
[ Browser / Client ]
       │
       ├── (GET Views) ─────────► routes/web.php  ──► Thin Web Controllers ──► Blade Layouts & Views
       │                                                    │
       └── (AJAX / JSON) ──────► routes/api.php  ──► Thin API Controllers (Traffic Directors)
                                                            │
                                                     Form Requests (Validation & Authorization)
                                                            │
                                                     Domain Services (Business Logic & Transactions)
                                                            │
                                                     AuditLogger (Immutable State Telemetry)
                                                            │
                                                     Eloquent Models (Schema & Scopes)
                                                            │
                                                     Eloquent API Resources (JSON Contracts)
```

### 3.1 Strict Backend Code Splitting & Layer Responsibilities
Controllers must **NEVER** serve as catch-all dump files for multi-layer backend logic. Every concern is isolated:
1. **Thin Controllers (`app/Http/Controllers/`):** Pure HTTP orchestrators. They receive HTTP requests, inject Form Requests, invoke Domain Services, and return Blade views or API Resources. Controllers never contain inline validation arrays, raw business calculations, multi-model transactions (`DB::transaction`), or manual JSON transformations.
2. **Form Requests (`app/Http/Requests/`):** Dedicated classes for input validation rules, custom error messages, and authorization checks (`authorize()`). Organized in feature folders (`app/Http/Requests/Api/<Feature>/` and `app/Http/Requests/<Feature>/`).
3. **Domain Services (`app/Services/`):** Encapsulate all business rules, calculations, multi-model database transactions, and audit telemetry (`AuditLogger::log()`). Grouped in `app/Services/` or `app/Services/<Feature>/`.
4. **Eloquent API Resources (`app/Http/Resources/`):** Standardize JSON API response payloads, ensuring uniform attributes and hiding sensitive model fields.
5. **Eloquent Models (`app/Models/`):** Represent relational tables, foreign key relationships, casts, and query scopes. Business workflows must not be embedded in models.

### 3.2 Routing & Controller Segregation
- **Web Routes (`routes/web.php`):** Exclusively dedicated to `GET` view rendering (`/dashboard`, `/residents`, `/users`, `/roles`, `/audit`). Protected by session authentication (`auth`) and view-level authorization (`permission:module.action`).
- **API Routes (`routes/api.php`):** Centralized under the `/api` prefix without redundant `/admin` segments. Dedicated to mutations (POST, PUT, PATCH, DELETE) and JSON datasets, protected by `EnsureUserHasPermission` middleware.

### 3.3 Domain Service Layer & Eloquent API Resources
- **Domain Services (`app/Services/`):** Business logic, metrics aggregation, state transitions, and database transactions reside in dedicated service classes:
  - `ResidentService`: Homeowner and tenant directory pagination, multi-facet filtering (residency type, street, status, verification), metrics aggregation, resident registrations, updates, active state toggles, deletions, and audit telemetry.
  - `AccountVerificationService`: Account verification directory filtering (status, classification, street), summary metrics aggregation, verification creation, transactional approvals with account activation, rejections with mandatory rationale, ticket deletions, and audit telemetry.
  - `AdvisoryService`: Public community notices retrieval and keyword/category filtering, featured homepage split-grid advisories, administrative pagination and metrics, notice drafting and creation, priority pin toggles, lifecycle status transitions, and audit telemetry.
  - `BoardResolutionService`: Legislative resolutions directory pagination, multi-facet filtering (category, series year, meeting type, status), summary metrics, sequential number generation (`BR-YYYY-NNN`), status transitions, and audit telemetry.
  - `HouseholdService`: Households directory pagination and multi-facet filtering (block, street, occupancy classification, status), blocks management, summary metrics aggregation, household code formatting (`HH-B{block}L{lot}`), transactional creation, member association/dissociation, block capacity checks, and audit telemetry.
  - `UserService`: User pagination, search/role/status filters, metric calculations, password hashing, residency logic, creation, updates, self-action guards, and audit telemetry.
  - `RoleService`: Role management data, module-grouped permissions, system role guards, permission synchronization, role mutations, and audit telemetry.
  - `AuditLogService`: Audit trail filtering (search, module, action, date ranges), summary metrics calculation, and filter dropdown options.
  - `AuthenticationService`: Admin and resident authentication, session management, file uploads for resident registration proofs, and login/logout audit logging.
  - `AuditLogger`: Centralized helper providing `AuditLogger::log()` and `AuditLogger::auth()`. Automatically sanitizes sensitive keys (passwords, tokens), resolves active user IDs, and extracts client IP/user-agent metadata into `audit_logs`.
- **Eloquent API Resources (`app/Http/Resources/Api/`):**
  - `AdvisoryResource`: Standardizes public notice and administrative governance payloads (`id`, `reference_code`, `title`, `slug`, `category`, `category_type`, `category_label`, `summary`, `content`, `affected_areas`, `issuing_office`, `schedule_details`, `is_pinned`, `is_urgent`, `status`, `published_at`, `formatted_date`, author details, ISO timestamps).
  - `BoardResolutionResource`: Standardizes legislative board resolution payloads (`id`, `resolution_number`, `title`, `slug`, `series_year`, `category`, `category_label`, `summary`, `content`, `status`, `status_label`, `meeting_type`, `meeting_type_label`, `voting_result`, `signatories`, `adopted_at`, `formatted_adopted_at`, `effective_date`, `formatted_effective_date`, `attachment_path`, author details, ISO timestamps).
  - `HouseholdResource`: Standardizes household API payloads (`id`, `household_code`, `name`, `block_id`, `block_number`, `lot_number`, `street_name`, `full_address`, `short_address`, `occupancy_type`, `occupancy_type_label`, `occupancy_status`, `occupancy_status_label`, `status_badge_variant`, `members_count`, `vehicles_count`, `pets_count`, `contact_number`, `emergency_contact_name`, `emergency_contact_phone`, `move_in_date`, `notes`, loaded `head`, `members`, and `block` details, ISO timestamps).
  - `BlockResource`: Standardizes community block API payloads (`id`, `block_number`, `formatted_name`, `street_name`, `phase`, `total_lots`, `occupied_lots`, `vacant_lots`, `occupancy_rate`, `description`, ISO timestamps).
  - `ResidentResource`: Standardizes resident API payloads (`id`, `name`, `username`, `email`, `mobile_number`, `house_no`, `street_name`, `full_address`, `residency_type`, `residency_type_label`, `is_active`, `is_verified`, `emergency_contact_name`, `emergency_contact_phone`, `move_in_date`, ISO timestamps).
  - `AccountVerificationResource`: Standardizes account verification API payloads (`id`, `user_id`, `status`, `status_label`, `status_badge_variant`, `document_type`, `document_type_label`, `document_path`, `has_document`, `admin_notes`, `rejection_reason`, `reviewed_by`, `reviewer_name`, `reviewed_at`, `submitted_at`, nested `applicant` details, ISO timestamps).
  - `UserResource`: Standardizes user API payloads (`id`, `name`, `username`, `email`, `role`, `role_label`, `is_active`, `residency_type`, ISO timestamps).
  - `RoleResource`: Standardizes role payloads (`id`, `name`, `display_name`, `is_system`, loaded permissions and counts).
  - `AuditLogResource`: Standardizes immutable audit trail entries (`action`, `module`, `description`, `old_values`, `new_values`, `ip_address`, `formatted_created_at`).

### 3.4 Dynamic RBAC Architecture
- **Roles & Permissions:** Granular capabilities align with the 6 core navigation modules:
  `Finance`, `Residents`, `Facilities`, `Security`, `Governance`, `Administration`.
- **Authorization Engine:**
  - `Gate::before` registered in `AppServiceProvider` allows the Superadmin (`admin`) to bypass permission checks.
  - Staff and custom roles are evaluated via `$user->hasPermissionTo($ability)`.
  - Routes enforce capabilities using `permission:module.action` middleware.

---

## 4. Frontend Component & Design System Architecture

The frontend follows a **Next.js App Router-style component model**:

```
resources/
├── views/                          # Thin route wrappers (@extends, @section('title'))
│   ├── features/                   # Authenticated feature view folders
│   │   ├── residents/
│   │   │   └── index.blade.php     # Route views MUST ALWAYS be named index.blade.php
│   │   ├── verifications/
│   │   │   └── index.blade.php
│   │   ├── users/
│   │   │   └── index.blade.php
│   │   ├── roles/
│   │   │   └── index.blade.php
│   │   ├── audit/
│   │   │   └── index.blade.php
│   │   └── dashboard/
│   │       └── index.blade.php
│   ├── public/                     # Public portal & auth view folders
│   │   ├── home/
│   │   │   └── index.blade.php
│   │   ├── about/
│   │   │   └── index.blade.php
│   │   ├── auth/
│   │   │   ├── login/
│   │   │   │   └── index.blade.php
│   │   │   └── register/
│   │   │       └── index.blade.php
│   └── layouts/                    # Master layout shells (admin, app, guest)
└── components/                     # Blade component registry (Blade::anonymousComponentPath)
    ├── ui/                         # Primitive atomic elements (<x-ui.*>)
    │   ├── button.blade.php        # Standardized button variants
    │   ├── input.blade.php         # Form inputs with focus rings
    │   ├── date.blade.php          # Consolidated date & date-range input
    │   ├── modal.blade.php         # Accessible dialog overlay
    │   ├── dropdown.blade.php      # Floating menu & nav accordion
    │   └── toast.blade.php         # Top-right notification toasts
    ├── commons/                    # Composite shared components (<x-commons.*>)
    │   ├── search-filter.blade.php # Reactive filter toolbar with debounced search
    │   ├── stat-card.blade.php     # Standardized KPI metric widget
    │   └── page-hero.blade.php     # Page headers and breadcrumbs
    ├── features/                   # Feature modules (<x-features.<feature>.*>)
    │   ├── auth/
    │   │   └── auth-view.blade.php         # Admin authentication view component
    │   ├── residents/
    │   │   ├── resident-view.blade.php     # Main view: ALWAYS named [feature]-view.blade.php
    │   │   ├── resident-table.blade.php    # Table: ALWAYS named [feature]-table.blade.php
    │   │   ├── create-resident-modal.blade.php # Modals: ALWAYS [operation]-[feature]-modal.blade.php
    │   │   ├── view-resident-modal.blade.php
    │   │   ├── edit-resident-modal.blade.php
    │   │   └── delete-resident-modal.blade.php
    │   ├── verifications/
    │   │   ├── verification-view.blade.php
    │   │   ├── verification-table.blade.php
    │   │   ├── view-verification-modal.blade.php
    │   │   ├── approve-verification-modal.blade.php
    │   │   ├── reject-verification-modal.blade.php
    │   │   └── delete-verification-modal.blade.php
    │   ├── advisories/
    │   │   ├── advisory-view.blade.php
    │   │   ├── advisory-table.blade.php
    │   │   ├── create-advisory-modal.blade.php
    │   │   ├── edit-advisory-modal.blade.php
    │   │   ├── view-advisory-modal.blade.php
    │   │   └── delete-advisory-modal.blade.php
    │   ├── users/                  
    │   │   ├── user-view.blade.php         # Main view: ALWAYS named [feature]-view.blade.php
    │   │   ├── user-table.blade.php        # Table: ALWAYS named [feature]-table.blade.php
    │   │   ├── create-user-modal.blade.php # Modals: ALWAYS [operation]-[feature]-modal.blade.php
    │   │   └── edit-user-modal.blade.php
    │   ├── roles/                  
    │   │   ├── role-view.blade.php
    │   │   ├── create-role-modal.blade.php
    │   │   └── edit-role-modal.blade.php
    │   └── audit/                  
    │       ├── audit-view.blade.php
    │       └── audit-table.blade.php
    └── layout/                     # Shared layout elements (sidebar, topbar, footer)
```

### Component & View Naming Guidelines (MANDATORY)
1. **Route View Pages (`resources/views/`):** When creating a view page, it MUST ALWAYS be named `index.blade.php` inside its feature directory (e.g. `resources/views/features/users/index.blade.php`, `resources/views/public/about/index.blade.php`).
2. **Main Feature View (`resources/components/features/<feature>/`):** The primary view component MUST ALWAYS be named `[feature]-view.blade.php` (e.g. `user-view.blade.php`, `role-view.blade.php`, `audit-view.blade.php`). Invocation: `<x-features.<feature>.<feature>-view />`.
3. **Feature Tables:** Dedicated table components MUST ALWAYS be named `[feature]-table.blade.php` (e.g. `user-table.blade.php`, `role-table.blade.php`, `audit-table.blade.php`). Invocation: `<x-features.<feature>.<feature>-table />`.
4. **Feature Modals:** Modals belonging to a feature MUST ALWAYS follow `[operation]-[feature]-modal.blade.php` (e.g. `create-user-modal.blade.php`, `edit-user-modal.blade.php`, `reset-password-user-modal.blade.php`). Invocation: `<x-features.<feature>.<operation>-<feature>-modal />`.
5. **Other Sub-elements:** Subcomponents follow the same uniform convention: `[feature]-[part].blade.php` or `[operation]-[feature]-[part].blade.php`.
6. **Atomic UI Reuse:** All buttons, inputs, selects, and dialogs must utilize `<x-ui.*>` primitives to guarantee visual consistency.
7. **Data-Attribute Scripting:** Client scripts bind exclusively via `data-*` attributes (`data-modal-target`, `data-action`, `data-accordion-trigger`). Never use CSS utility classes for DOM selectors.
8. **Reactive Auto-Submitting:** Filter and search inputs automatically trigger instant asynchronous submissions without manual "Apply" or "Filter" buttons.

### 4.3 Client-Side JavaScript Architecture & State Management (`resources/js/`)

All interactive browser behavior is organized into a modular, Vite-compiled architecture strictly within `resources/js/`:

```
resources/js/
├── app.js                   # Root entrypoint: initializes core services & features on DOM ready
├── bootstrap.js             # Global jQuery (window.$), Axios, and CSRF token bootstrap
├── core/                    # Application-wide UI utilities & lifecycle managers
│   ├── ajax-helper.js       # Standardized AJAX wrapper with error handling
│   ├── custom-select.js     # Custom select dropdown UI synchronizer
│   ├── modal.js             # Universal modal open/dismiss, backdrop & scroll locking
│   ├── sidebar.js           # Admin sidebar accordion and responsiveness
│   └── toast.js             # Toast notification engine (success, error, warning)
└── features/                # Domain-specific client logic, state management & modal hydration
    ├── residents.js         # Homeowners & tenants modal population, dossier hydration, AJAX CRUD
    ├── verifications.js     # Resident application review, proof document inspection, approval/rejection AJAX
    ├── roles.js             # Dynamic role & permission matrix state transitions
    └── users.js             # User account modal population, password resets, status toggles
```

#### Core JavaScript Tenets (MANDATORY):
1. **Strict Prohibition of Inline Scripts:** Inline `<script>` tags and `@push('scripts')` blocks are prohibited in Blade views. Because Vite loads bundles as deferred ES modules (`type="module"`), inline scripts evaluate prematurely before jQuery is bound, causing fatal `$ is not defined` errors. All interactive code must be compiled via Vite (`npm run build`).
2. **Modular Export Contract:** Each feature script under `resources/js/features/<feature>.js` exports an explicit initializer function (`export function init<Feature>Management()`), invoked centrally within `$(document).ready()` in `resources/js/app.js`.
3. **Pure `data-*` DOM Querying:** DOM manipulation and event delegation rely strictly on `data-*` attributes (`data-action`, `data-modal-target`, `data-resident-*`). Never query or toggle elements using custom CSS classes.
4. **Universal Document Event Delegation:** Event listeners must bind to `$(document).on(...)` to ensure resilience across dynamic DOM replacement, pagination, and AJAX updates.
5. **Modal Hydration & Form Synchronization:** Table action buttons pass state via `data-*` attributes. Modals read these attributes on click, hydrate form fields (`.val()`), trigger change events on custom selects (`.trigger('change')`), and manage scroll locking (`overflow: hidden`).
6. **AJAX Error Handling & Toast Feedback:** Mutations pass `X-CSRF-TOKEN` headers, toggle button loading states with disabled opacity, display feedback via `Toast.success()` / `Toast.error()`, and parse validation errors directly from `xhr.responseJSON.errors`.


---

### 4.4 Shared Administrative Table Pagination

- Users, residents, account verifications, audit logs, advisories, and board resolutions render `links()` using the default `resources/views/vendor/pagination/tailwind.blade.php` view.
- The shared view owns footer spacing, borders, result counts, and navigation. Each module renders it for empty and single-page results as well as multi-page results; table scrolling stays inside `<x-ui.table>` so the pagination dropdown is not clipped.
- Page size uses `<x-ui.select size="sm" placement="top">` with 10, 15, 25, 50, and 100 rows. All six services default to 15 and fall back to 15 for unsupported sizes. The selected option comes from the paginator's actual `perPage()` value.
- A delegated change handler in `resources/js/app.js` updates `per_page`, resets the paginator's page parameter to 1, and preserves the current URL filters. Services retain query parameters through `withQueryString()`.
- The select primitive supports compact sizing and upward menus, associates labels with its trigger, and exposes listbox controls. Shared custom-select scripting supports keyboard opening, option navigation, selection, and dismissal.

## 5. Core Data Models & Database Architecture

Every domain entity is backed by an Eloquent model, strict foreign keys, and dedicated database seeders in `database/seeders/`.

### 5.1 Identity, Access & Telemetry

```
[ users ] ──1:N── [ audit_logs ]
    │
    └──N:M── [ permission_role ] ──N:M── [ permissions ]
    │
    └──1:N── [ roles ]
```

* **`users`**: Base credentials, names, mobile numbers, roles, and status (`active`, `suspended`, `pending_verification`).
* **`account_verifications`**: Resident registration verification tickets storing `user_id`, `status` (`pending`, `approved`, `rejected`), `document_type`, `document_path`, `admin_notes`, `rejection_reason`, `reviewed_by`, `reviewed_at`, and `submitted_at`.
* **`roles`**: System role definitions (`admin`, `staff`, `resident`, `guard`, or custom).
* **`permissions`**: Granular system capabilities scoped by module (`users.create`, `roles.view`, `finance.manage`).
* **`audit_logs`**: Immutable audit records storing `user_id`, `module`, `action`, `description`, `old_values` (JSON), `new_values` (JSON), `ip_address`, and `user_agent`.

### 5.2 Resident & Community Domains
* **`vehicles`**: Resident vehicle registry, plate numbers, and RFID/decal tracking.
* **`pets`**: Pet registry with vaccination tracking and renewal reminders.

### 5.3 Amenity & Operations Domains
* **`facilities`**: Amenity listings (clubhouse, basketball court, pavilion) with hourly rates and rules.
* **`facility_reservations`**: Amenity bookings with composite indexes `(facility_id, date, start_time, end_time)` and row-level locking to prevent double-booking.
* **`documents`**: Document repository for bylaws, financial audits, and permits with signed URL downloads.
* **`vendors` & `vendor_contracts`**: Approved vendor directory and maintenance contract lifecycles.
* **`notifications_log`**: Outbound SMS/email notification audit log for idempotency and delivery tracking.

### 5.4 Governance Domain
* **`advisories`**: Community advisories, water outage announcements, security advisories, and event notices storing `reference_code`, `title`, `slug`, `category`, `summary`, `content`, `affected_areas`, `issuing_office`, `schedule_details`, `is_pinned`, `is_urgent`, `status` (`draft`, `published`, `archived`), `published_at`, `expires_at`, and `author_id`.
* **`board_resolutions`**: Official HOA Board of Directors enactments and policy directives storing `resolution_number`, `title`, `slug`, `series_year`, `category`, `summary`, `content`, `status` (`draft`, `approved`, `repealed`, `archived`), `meeting_type`, `voting_result`, `signatories`, `adopted_at`, `effective_date`, `attachment_path`, and `author_id`.

---

## 6. Development Conventions & Quality Standards

1. **Database Schema Maintenance:**
   - In active development, origin migrations are modified directly. Alter migrations (`add_column_*`) are prohibited.
   - Run `php artisan migrate:fresh --seed` to rebuild and reseed schema modifications.
   - Every entity must provide a seeder in `database/seeders/` populated with realistic Philippine HOA data.
2. **Automated Testing Protocols:**
   - Tested via **Pest** with 1:1 namespace mirroring:
     - `tests/Feature/Api/<ControllerName>Test.php`
     - `tests/Feature/Web/<ControllerName>Test.php`
     - `tests/Unit/Services/<ServiceName>Test.php`
   - All feature and API mutations require passing tests before concluding tasks.
3. **Code Style Formatting:**
   - All PHP code must adhere to project standards verified via `vendor/bin/pint --dirty --format agent`.
