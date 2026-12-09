# Barangay Bagong Nayon 1 HOA Service Portal
## System Architecture & Technical Specifications

---

## 1. Executive Overview & Design Philosophy

The **Barangay Bagong Nayon 1 Homeowners Association (BN1 HOA) Service Portal** is an integrated full-stack web application built on **Laravel 12 (PHP 8.5)** with **Tailwind CSS 4**, **Livewire 4**, and its bundled **Alpine.js**. Blade remains the template language. All implemented frontend screens and shared infrastructure now use this stack; legacy CSS, jQuery modules and compatibility bridges have been retired. The portal serves community administration, resident services, facility reservations, financial audits, and governance workflows.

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
| **CSS & Design System** | Tailwind CSS 4.3.3 with `@tailwindcss/vite` | Generated utilities, Tailwind Preflight and project theme tokens in the single `resources/css/app.css` entrypoint |
| **Reactive UI** | Livewire 4.4.8 and bundled Alpine.js | Public advisory search/details and administrative audit, user, role, resident and verification management through existing services; Alpine-owned controls, dialogs and local interactions |
| **Client Interactivity** | Bundled Alpine.js | Scoped controls, dialogs, form submission, pagination and notifications; jQuery and global AJAX helpers removed |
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
  - `OfficialReceiptService`: Finance official receipts registry, sequential number generation (`generateNextOrNumber`), receipt issuance (`create`) with payment sync to facility reservations and dues ledger (`DuesLedgerService::syncOfficialReceiptPayment`), voucher cancellation (`void`) with mandatory rationale and ledger reversal, amount-in-words translation, and audit telemetry.
  - `DuesLedgerService`: Dues and arrears ledger management, sequential account number generation (`ACC-BN1-XXXX`), individual assessment/charge posting (`postCharge`), batch monthly dues generation (`batchAssessMonthlyDues`), credit/debit adjustments (`postAdjustment`), Statement of Account generation (`getAccountStatement`), automatic payment credit synchronization on Official Receipt issuance, payment reversal on OR voiding, delinquency status evaluation, accounting-compliant voiding (`voidEntry`), and audit telemetry.
  - `FacilityService`: Unified community facilities directory and reservation availability management (`getReservableFacilities`, `getManagementData`, `isAvailableForSlot`, `create`, `update`, `updateAvailability`, `toggleReservationOpen`, `delete`) with audit telemetry.
  - `FacilityReservationService`: Interactive monthly facility reservation calendar grid, multi-facility slot conflict detection (`hasScheduleConflict` with `lockForUpdate()`), facility availability/blackout validation (`validateFacilityAvailability`), automated fee calculation (`calculateFees`), status/payment lifecycle transitions, and audit telemetry.
  - `ResidentPortalService`: Authenticated resident-scoped portal aggregations and workflows (`getDashboardData`, `getReceiptsData`, `findReceiptForResident`, `getReservationsData`, `findReservationForResident`, `createReservationForResident`, `cancelReservationForResident`, `getProfileData`, `updateProfile`, `updatePassword`, `resubmitVerification`), strictly enforcing `$resident->id` ownership boundaries, transaction isolation, and `AuditLogger` telemetry.
  - `DashboardService`: Permission-scoped administrative overview counts, oldest pending reviews, recent resident accounts, published community notices and chronological audit activity. Unimplemented finance/reservation/dispatch features have no fabricated data or actions.
  - `HouseholdService`: Households directory pagination and multi-facet filtering (block, street, occupancy classification, status), blocks management, summary metrics aggregation, household code formatting (`HH-B{block}L{lot}`), transactional creation, member association/dissociation, block capacity checks, and audit telemetry.
  - `UserService`: User pagination, search/role/status filters, metric calculations, password hashing, residency logic, creation, updates, self-action guards, and audit telemetry.
  - `RoleService`: Role management data, module-grouped permissions, system role guards, permission synchronization, role mutations, and audit telemetry.
  - `AuditLogService`: Audit trail filtering (search, module, action, date ranges), summary metrics calculation, and filter dropdown options.
  - `AuthenticationService`: Admin and resident authentication (password and Google OAuth via `laravel/socialite`), session management, file uploads for resident registration proofs, and login/logout audit logging. `ResidentPasswordResetController` handles email-based forgot/reset password flows (`/forgot-password`, `/reset-password/{token}`).
  - **Resident Email Notifications (`app/Mail/`):** Queued, transaction-safe (`afterCommit()`) mailables automatically notify residents by personal email for facility booking & Official Receipt issuance (`FacilityBookingReceiptMail`), newly published community advisories (`CommunityAdvisoryMail`), and approved residency verifications (`AccountVerifiedMail`). Registration requires a valid personal email address.
  - `AuditLogger`: Centralized helper providing `AuditLogger::log()` and `AuditLogger::auth()`. Automatically sanitizes sensitive keys (passwords, tokens), resolves active user IDs, and extracts client IP/user-agent metadata into `audit_logs`.
- **Eloquent API Resources (`app/Http/Resources/Api/`):**
  - `OfficialReceiptResource`: Standardizes official payment receipt payloads (`id`, `or_number`, `payor_name`, `user_id`, loaded `user`, property address, `category`, `category_label`, `facility_reservation_id`, nested `facility_reservation` summary, numeric `amount`, `formatted_amount`, spelled-out `amount_in_words`, `payment_method`, `payment_method_label`, `reference_number`, `check_bank_name`, `payment_date`, `formatted_payment_date`, `status`, `status_label`, `status_badge_variant`, `void_reason`, `voided_at`, `voided_by`, `issued_by`, `notes`, ISO timestamps).
  - `AdvisoryResource`: Standardizes public notice and administrative governance payloads (`id`, `reference_code`, `title`, `slug`, `category`, `category_type`, `category_label`, `summary`, `content`, `affected_areas`, `issuing_office`, `schedule_details`, `is_pinned`, `is_urgent`, `status`, `published_at`, `formatted_date`, author details, ISO timestamps).
  - `FacilityResource`: Standardizes community facility and reservation availability payloads (`id`, `code`, `name`, `slug`, `category`, `category_label`, `location`, `description`, `capacity_seated`, `capacity_standing`, `amenities`, `rules`, `member_rate`, `non_member_rate`, `rate_unit`, `lighting_fee`, `security_deposit`, `is_open_for_reservation`, `status`, `opening_time`, `closing_time`, `min_booking_hours`, `max_booking_hours`, `advance_lead_days`, `available_from_date`, `available_until_date`, `available_days`, `unavailable_dates`, creator metadata, and ISO timestamps).
  - `FacilityReservationResource`: Standardizes facility reservation and calendar payloads (`id`, `reference_code`, `facility_id`, nested `facility` summary, booker identity/classification/address, `event_title`, `purpose`, `reservation_date`, `start_time`, `end_time`, `duration_hours`, `attendees_count`, `with_lighting`, fee breakdown, `payment_status`, `or_number`, `status`, reviewer metadata, and ISO timestamps).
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
│   └── layouts/                    # Master layout shells (admin, app, guest, auth)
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
    │   ├── receipts/
    │   │   ├── receipt-view.blade.php      # Main view: ALWAYS named [feature]-view.blade.php
    │   │   ├── receipt-table.blade.php     # Table: ALWAYS named [feature]-table.blade.php
    │   │   ├── create-receipt-modal.blade.php # Modals: ALWAYS [operation]-[feature]-modal.blade.php
    │   │   ├── view-receipt-modal.blade.php
    │   │   └── void-receipt-modal.blade.php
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
├── app.js                   # Registers Alpine providers and starts Livewire once
├── core/                    # Application-wide UI utilities & lifecycle managers
│   ├── ui.js                # Alpine select/dropdown/modal providers
│   ├── commons.js           # Accordion, filter pills, scoped search and native pagination
│   ├── layout.js            # Alpine layout drawers, public navigation and Manila clock
│   └── notifications.js     # Safe shared notifications with timers and accessible dismissal
└── features/                # Domain-specific client logic, state management & modal hydration
    └── public.js            # Alpine public intro, video and rental preview providers
```

#### Core JavaScript Tenets (MANDATORY):
1. **One Alpine Runtime:** `app.js` imports Livewire and Alpine from Livewire's ESM bundle, registers UI providers, and calls `Livewire.start()` once. Layouts render `@livewireScriptConfig` for client runtime configuration while Livewire manages assets without redundant `@livewireStyles`. Notifications use `<x-commons.notifications>`; Laravel Notify remains a backend flash API without its published CSS/JavaScript or vendor notification view.
2. **Migrated UI Ownership:** Alpine controls select selection, menu visibility, keyboard behavior, dismissible alerts, tooltips, and modal focus/scroll state. `wire:model` modifiers and external form/data attributes are forwarded to native controls. Stateless UI primitives remain reusable Blade components.
3. **Scoped Form Behavior:** Alpine search/filter submission is attached only to the shared native search form. Livewire-bound forms own their submission; changing a registration date never triggers a global form handler.
4. **Modal Ownership:** Alpine `open` state controls visibility through `x-show` and `x-cloak`, traps focus and coordinates body scroll locking across open dialogs. Closing restores the originating control, including details-to-confirmation transitions. No class observer or legacy trigger bridge remains.
5. **Source Boundaries:** Declarative Alpine and Livewire attributes are permitted in Blade. Reusable JavaScript stays in Vite modules. Explicit `data-*` attributes identify component contracts without custom CSS classes.
6. **Feature State:** Server-backed state belongs in focused Livewire components and form objects, with domain operations and audit logging delegated to services. Existing JSON API routes, Form Requests and Resources remain available independently.
7. **Anchored Overlays:** Selects, floating dropdowns, and tooltips use the bundled Alpine Anchor plugin with fixed positioning and manual native popovers. Panels escape clipping/stacking contexts through the browser top layer. Alpine alone controls visibility. Dropdown arrows/Home/End and select typeahead manage focus; Escape returns focus without dismissing a containing modal. Closing a modal dismisses its open overlays.
8. **Form Accessibility:** Input, textarea, date, checkbox, switch, and select primitives resolve validation fields from either `name` or `wire:model`. Control IDs associate labels and helper/error messages; existing caller `aria-describedby` values are preserved. Native controls retain bindings, external form ownership, required/disabled state, change/input events, and form resets. Selects observe native attribute changes and disconnect observers/listeners when removed.


---

### 4.4 Shared Administrative Table Pagination

- All ten administrative directory tables (users, roles, residents, account verifications, audit logs, advisories, facilities, facility reservations, official receipts, and dues & arrears ledger) and the public advisories directory share `resources/views/vendor/pagination/tailwind.blade.php`. Migrated Livewire tables explicitly pass `reactive => true`; other consumers retain the default rendering.
- The shared view owns footer spacing, borders, result counts, and navigation. Each directory view renders it inside `<x-ui.card bodyClass="p-0" ...>` unconditionally for empty and single-page results as well as multi-page results; table scrolling stays inside `<x-ui.table>` while `[feature]-table.blade.php` stays focused on `<x-ui.table>` markup so pagination remains uniform and unclipped.
- Page size uses `<x-ui.select size="sm" placement="top">` with 10, 15, 25, 50, and 100 rows. All administrative services default to 15 and fall back to 15 for unsupported sizes. The selected option comes from the paginator's actual `perPage()` value.
- Livewire tables bind the select to `perPage`, use named paginator actions and reset pages on filter/size changes. Their links preserve component `#[Url]` query aliases (`q`, `street`, `sort`, `method`, `from`, `to`, `category`, `status`, `per_page`, etc.) and use named web routes, while model `scopeFilter` and service layers accept both internal and URL alias keys. Native consumers use the scoped `paginationControls` Alpine provider to update `per_page`, reset the correct named page and preserve other URL parameters. There is no global delegated handler.
- `AppServiceProvider` selects this one template for both length-aware and simple pagination. Simple pagination displays the current range/page and previous/next controls without inventing a total. Empty and single-page results keep the same footer. Alternative vendor pagination templates have been removed.
- The select primitive supports compact sizing and upward menus, associates labels with its trigger, and exposes listbox controls. The `uiSelect` Alpine provider supports keyboard opening, option navigation, selection, and dismissal.

### 4.5 Tailwind / Livewire Migration Boundary

- The UI primitives, common components, public/authentication pages, layout components/shells and all implemented administrative screens have migrated. Public advisory state uses Livewire; static content remains presentational Blade with Tailwind and local Alpine interactions.
- Tailwind is compiled through `@tailwindcss/vite` using `@import 'tailwindcss'`, including Preflight. The separate legacy reset, variables and utility files/imports have been deleted. The only custom base rule hides `[x-cloak]` during initialization.
- Brand colors and typography are declared in `@theme`; source detection includes the nonstandard `resources/components/` path, views, JavaScript, and future `app/Livewire/` components. Dynamic primitive variants use literal class maps so Tailwind can detect them.
- Legacy CSS was retained throughout partial migration and removed after the final shared infrastructure migration with explicit user authorization. New frontend work uses generated Tailwind utilities and theme tokens.
- Livewire and application JavaScript are separate Vite chunks. Alpine is supplied by Livewire, with no additional npm/CDN Alpine copy.
- Shared form controls, all 19 primitive rendering contracts, Livewire actions/errors, administrative integration, full/simple pagination and safe notification rendering are covered by focused Pest tests. Node tests cover modal, select, layout, form and notification providers. Desktop/mobile browser verification covers the Tailwind-only result.
- Shared controls use consistent compact/default sizing, focus indicators, semantic error states, and native disabled behavior. Buttons support outline/neutral aliases and an explicit loading state; Livewire's `data-loading` attribute styles requests. Disabled button links omit their destination. Badge aliases distinguish neutral, informational, warning, success, and danger states; primary/brand stat cards use the project theme tokens.

### 4.6 Shared Common Component Composition

- The common layer retains every existing component name, prop, slot, caller attribute and data hook. Advisory cards, feed panels, notices, profile containers and CTA banners compose `ui.card`; the common stat-card API adapts to `ui.stat-card`. Actions, status badges, search inputs and avatars reuse their shared UI primitives. The card primitive supports semantic surfaces and an unframed presentation for profiles; metric cards support highlighted values, danger icons and wrapping labels.
- `registerCommonComponents()` registers Alpine providers before Livewire starts. Accordions expose unique trigger/panel associations, optional exclusive groups, modelable open state and arrow/Home/End focus navigation. The contact page uses the shared accordion provider; its old page-level inquiry and accordion listeners are removed.
- Filter pills expose native disabled state, modelable selection, pressed state and group selection. Alpine owns visual/pressed state for local pill consumers; the public advisory directory now uses Livewire buttons and server-backed filtering/details. Zero-valued filter keys/counts are preserved.
- Search toolbars forward `wire:model` modifiers to the native shared input and `wire:submit` to the form. Model/submit-bound toolbars retain sole Livewire ownership. Native search forms use the scoped Alpine provider and preserve paging/filter context. Category-only searches without an explicit action stay local and expose a separate live result count. Category controls have stable scoped loop keys.
- Public headings and banners keep existing content, serif typography and brand identity with consistent spacing and readable contrast. Existing CSS utilities/imports and feature integrations remain loaded. Common rendering contracts, Livewire search actions, existing public/admin consumers and desktop/mobile keyboard behavior are verified by focused tests and browser checks.

### 4.7 Public Portal Migration

- All public route views are thin entrypoints, including login/register, whose page components live under `resources/components/public/auth/`. Public content, leadership profiles, images, serif type and green brand identity remain intact. Shared cards, controls, notices, modals and accordions provide consistent presentation and accessible states.
- `App\Livewire\Portal\AdvisoryDirectory` owns keyword/category filters, shareable `q`/`category` URL parameters, live counts and details loading. It delegates public retrieval to `AdvisoryService`; `getPublicAdvisory()` always applies the existing published scope. The selected identifier is locked, and every details action rechecks publication. Advisory HTML is displayed as escaped plain text with paragraph breaks. No new mutation API is introduced.
- `registerPublicComponents()` registers video intro/playback, rental preview, registration wizard, `aboutScrollytelling`, and `publicScrollReveal` providers before `Livewire.start()`; public navigation is registered with the shared layout providers. The About page (`resources/components/public/about/about-view.blade.php`) uses `aboutScrollytelling` for its sticky split-screen Bagong Nayon chronicle (`IntersectionObserver` chapter/charter/tier tracking, continuous native `<progress>` scroll tracking, literal Tailwind spine fill classes, keyboard arrow navigation, reduced-motion respect, and observer/listener cleanup) and `publicScrollReveal` for Vision/Mission rule-drawing and leadership tier reveals. The Home, Amenities, and Contact pages use `publicScrollReveal` for opposing split-section slides and staggered card entrances; `publicRental` includes a brief `previewPulse` feedback ring on preference updates; and `publicNav` tracks scroll elevation (`scrolled`) for subtle sticky navbar frosting. The intro respects reduced motion and session state, finishes automatically or on scroll/touch/Escape, and displays no pause/play or skip buttons. The homepage contact panel uses a translucent accent image overlay with white heading and phone text. Navigation supports outside dismissal and Escape focus return. Rental preferences are explicitly a local preview, with published rates and availability requiring office confirmation. Shared selects synchronize labels for both Alpine and Livewire models. Legacy automatic date submission skips local forms.
- Resident login/registration retain their original POST routes, CSRF protection, server validation, approval/throttling logic and multipart residency uploads. Password visibility uses the shared input primitive. Password assistance and contact inquiry clearly disclose unavailable online delivery; no fake reset, inquiry ticket or booking confirmation remains. Office phone/email links provide actual contact paths.
- The obsolete public jQuery advisory handlers and home-intro module are removed. Administrative advisory CRUD uses Livewire. The final shared migration described in 4.12 also removes the remaining compatibility bridges and legacy CSS.
- Focused Pest coverage verifies publication boundaries, query filters, escaped details, real authentication behavior, public rendering, truthful unavailable/empty states, shared components and admin compatibility. Desktop/mobile browser checks cover navigation, dialogs, passwords, video, FAQ and rental controls.

### 4.8 Shared Layout Migration

- `resources/components/layout/` and `resources/views/layouts/{admin,app,guest,auth}.blade.php` use generated Tailwind utilities and existing shared primitives. The public identity, contact details and links are preserved. Authenticated shells share fluid content padding, sticky topbars and a white navigation sidebar. All shells provide a skip link and a focusable main landmark. The public shell keeps the footer below short pages. The dedicated `layouts/auth.blade.php` shell isolates authentication views (such as the admin console login) without any navigation shells, topbars, sidebars, or footers for a distraction-free, secure sign-in experience.
- `registerLayoutComponents()` in `resources/js/core/layout.js` registers `layoutShell`, `publicNav` and `layoutClock` before Livewire starts. The authenticated drawer declares Alpine focus trapping and scroll locking, makes background content inert, supports Escape/backdrop/close controls and returns focus to the opener. Closed mobile sidebars are inert and hidden from assistive technology. Crossing the desktop breakpoint clears mobile drawer state; listeners and clock intervals are disposed on component teardown.
- `ui.dropdown` owns submenu visibility and cookie persistence. Its active group takes priority over a stored closed preference; persistence uses the component root rather than the clicked descendant. Sidebar items compose `ui.nav-link`, which supports disabled destinations without hrefs, active-page semantics and public/footer variants. Navigation loops have stable Livewire keys.
- `commons.account-menu` composes the existing dropdown and button primitives for both authenticated topbars. Identity is escaped, role labels come from the user model, and logout remains a CSRF-protected POST to the appropriate existing route. Unimplemented profile editing and notifications are labeled unavailable; no fabricated unread indicator is displayed.
- Admin modules retain existing permission checks. Unimplemented finance/facility entries are disabled. The authenticated resident portal shell (`layouts/app.blade.php` + `resources/components/layout/sidebar.blade.php`) is protected by the `resident` (`EnsureUserIsResident`) middleware under `/portal/*` (`portal.dashboard`, `portal.receipts.index`, `portal.reservations.index`, `portal.profile.index`) and mounts `App\Livewire\Portal\{ResidentDashboard,ResidentReceipts,ResidentReservations,ResidentProfile}` extending `PortalComponent`. Resident sign-in redirects active residents to `portal.dashboard`. Management links remain role-aware.
- The old jQuery sidebar module and clock initialization are removed. Layouts use the single Livewire/Alpine runtime; final compatibility bridge and legacy CSS retirement is described in 4.12.
- Focused PHP tests cover rendered navigation permissions, active/disabled states, escaped identity, logout forms and layout accessibility associations. Node's built-in test runner covers layout provider state, focus callbacks, breakpoint handling, persistence and clock cleanup without adding dependencies. Current live browser verification is pending because the computer-use tool reported no available browsers; existing screenshot artifacts served as the incumbent visual reference, not as proof of the new render.

### 4.9 Administrative Audit, User and Role Migration

- Thin feature entrypoints mount `App\Livewire\Admin\{AuditDirectory,UserDirectory,RoleDirectory}`. Their Livewire templates compose the existing `features/{audit,users,roles}` Blade components, with cohesive feature tables, forms and operation dialogs. No database, dependency or route changes are required.
- `AdministrationComponent` shares pagination, filter reset and fresh actor authorization. Initial rendering and subsequent requests require an active administrator/staff account with the module's permission; actions also recheck authorization. Selected user/role IDs and feedback are locked against client updates. Revoked permissions are checked against fresh role relationships rather than cached authentication data.
- `UserForm`, `RoleForm` and `PermissionForm` reuse the existing Form Request rules/messages. Context-aware `rulesFor()` helpers supply update uniqueness exclusions without fabricating route bindings. Existing API controllers, endpoints, Form Requests and Resources remain operational. Livewire mutations call the existing domain services inside transactions and retain their audit events.
- Users support URL search, role/status filters, details, create/edit, activation, deletion and password reset. Self-deletion/suspension protections remain enforced; editing one's own account cannot deactivate it or change its role. Password resets return the generated secret through a dialog event, keep it out of persistent component properties and audit data, and clear the local display when the dialog closes.
- Roles support search/pagination, create/edit/delete, initial permission selection and permission creation. System/assigned roles cannot be deleted, and their identifiers cannot be renamed through the migrated interface. Permission and module changes read current assignments under a role lock, preserve unrelated assignments and save through `RoleService`; administrator roles always retain all permissions. Alpine owns accessible collapsible groups and partial module checkbox display, with nearby saving/saved feedback.
- Audit search/module/event/date filters are URL-backed, with Philippine date boundaries, validation feedback and a recoverable empty state. Invalid initial dates cannot reach Carbon parsing in `AuditLogService`. Missing IPs are displayed as unrecorded; device information is available through native disclosures. `UserService` exposes `staff_total` separately so role metrics cannot overwrite the staff/security summary.
- All three tables use the same shared pagination footer and generated Tailwind classes. Compact summaries use two columns on mobile. Shared search filters support stacked labeled controls and reactive clearing; select labels/native values synchronize with Livewire during initialization, state updates and option morphing. Dialogs sit outside spacing containers so their fixed backdrops cover the viewport.
- The migrated `features/{users,roles,audit}.js` jQuery modules and initializers are removed. The final shared migration in 4.12 removes the remaining compatibility infrastructure and legacy CSS; the Livewire/Alpine runtime starts once.
- Focused PHP and Node tests cover authorization, validation, URL/pagination state, mutations, audit logging, protected accounts/roles and select hydration. Browser checks at 1440px desktop and 390px mobile cover search, filters, date errors, pagination, dialogs, inline validation, focus return, scroll lock and permission group presentation. MySQL was unavailable, so browser verification used a separate SQLite preview seeded with the existing Philippine HOA seeders; configured database settings were not changed.

### 4.10 Resident Directory and Verification Review Migration

- Thin resident and verification route views mount `App\Livewire\Admin\{ResidentDirectory,VerificationDirectory}` and compose the existing feature component folders. `ResidentForm` and `VerificationReviewForm` reuse the existing Form Request validation rules and messages; resident update uniqueness uses `UpdateResidentRequest::rulesFor()`. No dependencies or schema changes are introduced.
- The shared administrative base enforces fresh active administrator/staff authorization and the appropriate resident module permission on rendering and actions. Resident actions resolve only `User::residents()`; verification actions resolve only tickets belonging to residents. Existing resident JSON endpoints also reject administrative account targets, and review services reject nonresident applicants. Selected identifiers and confirmation status are locked.
- Resident registration, profile editing, account status changes and deletion delegate to `ResidentService` inside transactions and preserve audit events. Account verification flags remain distinct from application review outcomes. Review approval/rejection delegates to `AccountVerificationService`, retains reviewer/notes/audit behavior and activates/deactivates the resident account. Ticket deletion retains the account. Review/delete confirmations lock the current ticket and reject stale status or repeated outcomes. Daily submission counts use Philippine calendar boundaries converted to UTC.
- The authenticated, permission-protected `GET /verifications/{verification}/document` route (`admin.verifications.document`) streams only the ticket's recorded private local attachment through `Web\VerificationDocumentController`. The service accepts PDF/JPEG/PNG under `proofs_of_residency/`, rejects traversal, backslashes and null bytes, and checks the resolved file remains under the local disk root. Responses set an explicit content type, `nosniff`, sandbox policy and private/no-store caching. Client-supplied paths are ignored. Details show an unavailable message when the recorded file cannot be served; raw storage paths are never exposed.
- Both directories use URL-backed search/classification/status/street filters, the shared pagination footer, existing Tailwind theme tokens and shared form/dialog primitives. Shared search filters accept a literal two/three/four-column layout map. Alpine owns the local rejection template picker; its delegated change handler updates the Livewire form and its selection resets when reopened. Modal shells stay outside spacing containers, preserve full-viewport backdrops and return keyboard focus.
- Migrated resident and verification jQuery feature modules and initializers are removed. The final shared migration in 4.12 also retires compatibility bridges and legacy CSS. Livewire's bundled Alpine runtime starts once.
- Focused tests cover validation, permissions and revoked access, locked state, resident-only targets, mutations/audit events, stale confirmations, private document boundaries, URL filters and pagination. Desktop/mobile browser checks cover search recovery, dialogs, template population/reset, shared pagination, overflow, focus return and scroll lock. Browser checks do not submit account or review mutations; isolated automated tests cover those operations.

### 4.11 Advisory Management, Dashboard and Administrative Sign-in Migration

- `Admin\AdvisoryManager` mounts through the existing thin advisory route view, composes the feature components and inherits fresh active actor/permission checks and pagination from `AdministrationComponent`. Its URL-backed search, status, category and pinned filters share the standard table footer and page-size allowlist. Selected IDs and confirmation intent are locked; create/edit, pin, publishing status and deletion invoke `AdvisoryService` inside transactions with existing audit events. JSON routes, Form Requests and API Resources remain operational.
- `AdvisoryForm` validates against `StoreAdvisoryRequest` for complete create/edit forms, allows only validated fields and converts Philippine datetime inputs to UTC for storage. Loading a record reverses that conversion. `Advisory::plain_content` centralizes the existing public HTML-to-text conversion, preserving paragraph breaks and decoding entities; public/admin details escape its result. Legacy HTML is shown as readable text in the editor and becomes plain text only after an explicit save. Advisory pagination has a unique ID tie-breaker.
- `Admin\DashboardOverview` uses `DashboardService` and reauthorizes the current active administrative actor on requests. Service queries omit restricted metrics, resident identities, application queues, draft counts and audit activity when the corresponding module permission is absent. Published public notices remain available to staff. Lists are bounded, relations eager loaded, reviews oldest first, and recent accounts/activity sorted by recorded time with ID tie-breakers. The overview has a manual refresh control and useful empty states; it performs no account/review mutations.
- Administrator/staff dashboards compose one prop-fed workspace from shared stat cards, cards, feed panels, badges and navigation buttons. Hardcoded payments, financial targets, reservation rows, dispatch information and nonfunctional actions are removed. The unused resident partial provides a public-notice link and truthful assistance text without introducing new routes.
- Administrative sign-in is a thin guest-layout view using the existing auth feature component, shared controls, Alpine password visibility, assistance modal and submit feedback. It retains the existing CSRF-protected POST, identifier/remember fields, validation, throttling, authentication/session behavior and office contact details. No inline script or additional Alpine runtime is loaded.
- All obsolete administrative advisory jQuery handlers and initializers are removed. The only feature JavaScript module registers public Alpine providers; shared infrastructure retirement is described in 4.12.
- The retired legislative module's web/API routes, controllers, requests, resource, service/model/relationship, feature templates, JavaScript, origin migration, seeder, seeded permissions/assignments and dedicated tests/test records are removed. Its existing local MySQL table, permission/assignments and migration tracking row were removed with a focused local-only cleanup. Other development data was preserved. Existing historical audit records and session logs are retained as history. A separate SQLite database was rebuilt with `migrate:fresh --seed` and used with an isolated session cookie for browser verification.
- Focused tests cover advisory writes/validation/audits, safe content, timezone round trips, URL filters, pagination, locked state, revoked permissions, dashboard data boundaries/ordering/empty states, sign-in error rendering and absent retired routes/schema/permissions. Desktop/mobile browser checks verify layout, controls, dialogs, readable existing content, password visibility, refresh, focus and scroll behavior.

### 4.12 Final Frontend Foundation Migration

- All implemented screens have migrated, allowing the explicitly authorized removal of every `resources/css/base/` file/import. Tailwind Preflight, generated utilities and existing brand tokens now supply the complete application stylesheet. Production CSS decreased from 607.64 KB to 64.96 KB.
- Removed the jQuery npm dependency, global bootstrap/AJAX/toast helpers, unused legacy select/modal implementations and published Laravel Notify frontend assets. Application JavaScript decreased from 150.91 KB to 12.94 KB; the separate Livewire runtime remains 304.80 KB. Registration, CSRF and backend JSON APIs retain their existing behavior.
- Shared notifications adapt existing string flashes and Laravel Notify payloads, including enum severity, titles, duration and actions. Alpine renders text through `x-text`, bounds the queue, pauses expiry during hover/focus and clears timers on teardown. Dismissal returns keyboard focus. Action URLs permit only HTTP(S), mailto and tel; form actions require a same-origin URL and an allowed mutation method, with CSRF protection. Livewire/browser callers dispatch `ui-notify` with `{type, title, message, duration, actions}`. Login messages already rendered inline are skipped by the toast adapter.
- Dialogs use Alpine state instead of legacy hidden-class mutation observers. Login assistance buttons dispatch directly; native search/pagination behavior is scoped to its component. Livewire forms and controls retain one interaction owner.
- Full and simple pagination share the sole remaining vendor template and existing select primitive. Named page actions, query preservation, empty results and honest simple-paginator counts are covered by regressions.
- Verification: 247 frontend PHP tests / 932 assertions, 20 Node provider tests, Pint, Blade compilation and production build passed. Desktop/mobile browser checks covered public presentation, sign-in/notifications, assistance and resident details dialogs, focus return, scroll locking, pagination selection and registration controls. An isolated seeded SQLite preview and separate session cookie protected existing application data. See `docs/test/web/FrontendFoundationMigration.md`.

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
* **`roles`**: System role definitions (`admin`, `staff`, `resident`, or custom).
* **`permissions`**: Granular system capabilities scoped by module (`users.create`, `roles.view`, `finance.manage`).
* **`audit_logs`**: Immutable audit records storing `user_id`, `module`, `action`, `description`, `old_values` (JSON), `new_values` (JSON), `ip_address`, and `user_agent`.

### 5.2 Resident & Community Domains
* **`vehicles`**: Resident vehicle registry, plate numbers, and RFID/decal tracking.
* **`pets`**: Pet registry with vaccination tracking and renewal reminders.

### 5.3 Amenity & Operations Domains
* **`facilities`**: Unified community facilities directory storing `code` (`FAC-###`), `name`, `slug`, `category` (`court`, `hall`, `clubhouse`, `park`, `pool`, `other`), `location`, `description`, `capacity_seated`, `capacity_standing`, `amenities`, `rules`, `member_rate`, `non_member_rate`, `rate_unit` (`per_4_hours`, `per_hour`, `flat_rate`, `free_resident`), `lighting_fee`, `security_deposit`, `is_open_for_reservation`, `status` (`open`, `maintenance`, `closed`), `opening_time`, `closing_time`, `min_booking_hours`, `max_booking_hours`, `advance_lead_days`, `available_from_date`, `available_until_date`, `available_days` (JSON array of weekdays), `unavailable_dates` (blackout dates), `availability_notes`, and `created_by`.
* **`facility_reservations`**: Community facility reservations storing `reference_code` (`RES-YYYY-###`), `facility_id`, `user_id`, `booker_type` (`resident`, `non_member`, `hoa_official`), `booked_by_name`, `booked_by_phone`, `house_no`, `street_name`, `event_title`, `purpose` (`sports`, `assembly`, `private_event`, `community_program`, `other`), `reservation_date`, `start_time`, `end_time`, `duration_hours`, `attendees_count`, `with_lighting`, `base_fee`, `lighting_fee`, `security_deposit`, `total_amount`, `payment_status`, `or_number`, `status` (`pending`, `approved`, `completed`, `cancelled`, `rejected`), `notes`, `rejection_reason`, `reviewed_by`, `reviewed_at`, and `created_by`, with composite index `(facility_id, reservation_date, status, start_time, end_time)` and row-level locking to prevent double-booking.
* **`documents`**: Document repository for bylaws, financial audits, and permits with signed URL downloads.
* **`vendors` & `vendor_contracts`**: Approved vendor directory and maintenance contract lifecycles.
* **`notifications_log`**: Outbound SMS/email notification audit log for idempotency and delivery tracking.

### 5.4 Finance & Accounting Domain
* **`official_receipts`**: Official receipt vouchers storing `or_number` (`OR-YYYY-XXXX`), `payor_name`, `user_id`, `house_no`, `street_name`, `category` (`monthly_dues`, `facility_rental`, `construction_bond`, `rfid_sticker`, `clearance_certificate`, `special_assessment`, `penalty_late_fee`, `other`), `facility_reservation_id`, `amount`, `payment_method` (`cash`, `gcash`, `maya`, `bank_transfer`, `check`), `reference_number`, `check_bank_name`, `payment_date`, `status` (`issued`, `voided`), `void_reason`, `voided_at`, `voided_by`, `issued_by`, and `notes`.
* **`dues_accounts`**: Homeowner dues accounts storing `account_number` (`ACC-BN1-XXXX`), `user_id`, `house_no`, `street_name`, `monthly_due_amount`, `current_balance`, `status` (`good_standing`, `overdue`, `delinquent`), `last_assessed_at`, `last_payment_at`, and `notes`.
* **`dues_ledger_entries`**: Double-entry running ledger transactions storing `dues_account_id`, `user_id`, `official_receipt_id`, `transaction_type` (`monthly_assessment`, `special_assessment`, `penalty`, `payment`, `adjustment_credit`, `adjustment_debit`), `entry_type` (`debit`, `credit`), `period`, `due_date`, `reference_number`, `amount`, `running_balance`, `description`, `status` (`posted`, `voided`), `void_reason`, `voided_at`, `voided_by`, and `recorded_by`.

### 5.5 Governance Domain
* **`advisories`**: Community advisories, water outage announcements, security advisories, and event notices storing `reference_code`, `title`, `slug`, `category`, `summary`, `content`, `affected_areas`, `issuing_office`, `schedule_details`, `is_pinned`, `is_urgent`, `status` (`draft`, `published`, `archived`), `published_at`, `expires_at`, and `author_id`.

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
