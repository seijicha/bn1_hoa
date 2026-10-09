# Barangay Bagong Nayon 1 HOA Service Portal
## System Architecture & Technical Specifications

---

## 1. Executive Overview & Design Philosophy

The **Barangay Bagong Nayon 1 Homeowners Association (BN1 HOA) Service Portal** is an integrated full-stack web application built on **Laravel 12 (PHP 8.5)**, **Blade Components**, and **jQuery**. It serves as the primary digital operations platform for community administration, resident services, security gate management, facility reservations, financial audits, and governance workflows.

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
       ├── (GET Views) ─────────► routes/web.php  ──► Blade Layouts & Feature Components
       │                                                    │
       └── (AJAX / JSON) ──────► routes/api.php  ──► API Controllers (app/Http/Controllers/Api/)
                                                            │
                                                     Form Requests (Validation)
                                                            │
                                                     Domain Services (Business Logic)
                                                            │
                                                     AuditLogger (Immutable Telemetry)
                                                            │
                                                     Eloquent Models ──► MySQL / SQLite
```

### 3.1 Routing & Controller Segregation
- **Web Routes (`routes/web.php`):** Exclusively dedicated to `GET` view rendering (`/dashboard`, `/users`, `/roles`, `/audit`). Protected by session authentication (`auth`) and view-level authorization (`permission:module.action`).
- **API Routes (`routes/api.php`):** Centralized under the `/api` prefix without redundant `/admin` segments. Dedicated to mutations (POST, PUT, PATCH, DELETE) and JSON datasets, protected by `EnsureUserHasPermission` middleware.
- **Form Request Isolation:** Form Requests reside in feature subfolders under `app/Http/Requests/Api/<Feature>/` (e.g., `User/StoreUserRequest.php`, `Role/SyncRolePermissionsRequest.php`). Controllers never write inline validation arrays.

### 3.2 Service Layer & Audit Logger
- **Domain Services (`app/Services/`):** Business logic and multi-model transactions reside in dedicated service classes rather than bloated controllers.
- **Audit Logger (`app/Services/AuditLogger.php`):** Centralized helper providing `AuditLogger::log()` and `AuditLogger::auth()`. Automatically sanitizes sensitive keys (passwords, tokens), resolves active user IDs, and extracts client IP/user-agent metadata into `audit_logs`.

### 3.3 Dynamic RBAC Architecture
- **Roles & Permissions:** Granular capabilities align with the 7 core navigation modules:
  `Finance`, `Residents`, `Facilities`, `Security`, `Maintenance`, `Governance`, `Administration`.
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
│   │   ├── users/
│   │   │   └── index.blade.php     # Route views MUST ALWAYS be named index.blade.php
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
│   │   └── gate-pass/
│   │       └── index.blade.php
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

---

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
* **`roles`**: System role definitions (`admin`, `staff`, `resident`, `guard`, or custom).
* **`permissions`**: Granular system capabilities scoped by module (`users.create`, `roles.view`, `finance.manage`).
* **`audit_logs`**: Immutable audit records storing `user_id`, `module`, `action`, `description`, `old_values` (JSON), `new_values` (JSON), `ip_address`, and `user_agent`.

### 5.2 Community & Household Domains
* **`households`**: Residential lot/block units representing the tenant boundary.
* **`vehicles`**: Household vehicle registry, plate numbers, and RFID/decal tracking.
* **`pets`**: Pet registry with vaccination tracking and renewal reminders.

### 5.3 Amenity & Operations Domains
* **`facilities`**: Amenity listings (clubhouse, basketball court, pavilion) with hourly rates and rules.
* **`facility_reservations`**: Amenity bookings with composite indexes `(facility_id, date, start_time, end_time)` and row-level locking to prevent double-booking.
* **`gate_passes`**: Visitor pre-authorizations with 6-digit access PINs and QR codes verified at guard kiosks.
* **`documents`**: Document repository for bylaws, financial audits, and permits with signed URL downloads.
* **`incident_reports`**: Community violations and incident cases with photo attachments and admin resolution notes.
* **`vendors` & `vendor_contracts`**: Approved vendor directory and maintenance contract lifecycles.
* **`notifications_log`**: Outbound SMS/email notification audit log for idempotency and delivery tracking.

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
