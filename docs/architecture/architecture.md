# Barangay Bagong Nayon 1 HOA Service Portal
## Software Architecture

*WBDV212 – Web Development 2 | Group 8 | Front-end and Back-end Integration*

---

## Overview

A full-stack web portal built on Laravel 12 (Blade, Custom CSS, and jQuery) and MySQL that gives the residents, homeowners, visiting public, and HOA Board of Barangay Bagong Nayon 1 a single, centralized system for community services — replacing scattered Viber group chats, paper forms, and walk-in-only processing with structured online workflows, automated SMS notifications, and role-based dashboards.

The platform enables:

- Public visitors to view community advisories, browse amenity rental guidelines, and request visitor gate passes
- Residents to book facilities, request clearances and vehicle stickers, report incidents/violations, and manage their household profile, vehicles, and pets
- HOA Admin Staff to process applications, verify payments, manage the document repository, and track incidents to resolution
- HOA Board Members to review vendor contracts, financial audits, and community-wide reports
- Security Guards to verify gate passes and pre-approved visitor/delivery lists at the guardhouse via QR code or PIN
- Automated SMS notifications (via Semaphore) for approvals, reminders, and status updates — no resident is left refreshing the portal to know what happened to their request

**Target Users:** Residents & Homeowners, Visiting Public, HOA Admin Staff, HOA Board Members, Security/Guardhouse Personnel.

This document goes beyond the MVP scope in the project proposal — it lays out the fully realized system the portal is architected to grow into, with a dedicated Future Expansion section for what comes after v1.

---

## Tech Stack Summary

| Field | Type | Description |
|---|---|---|
| Backend Framework | Laravel 12 (PHP 8.2+) | MVC framework, routing, database queues, task scheduler, Eloquent ORM |
| Frontend | Blade + Custom CSS + JavaScript (jQuery) | Server-rendered Blade views styled with custom CSS and interactive client-side behavior / AJAX via jQuery |
| Database | MySQL 8 (SQLite supported in local dev) | Relational data store for all portal records |
| Client Interactivity & AJAX | jQuery 3.x | Asynchronous requests (AJAX), DOM manipulation, dynamic forms, modal dialogs, and real-time UI updates |
| SMS Gateway | Semaphore (semaphore.co) | Automated transactional SMS — approvals, reminders, alerts |
| File Storage | Laravel local/public disk | Uploaded photos, receipts, and documents stored on the app server with signed temporary URLs |
| Auth & RBAC | Laravel Session Auth + Spatie Laravel-Permission | Session authentication with role/permission-based access control across all routes |
| Queue Driver | Database queue + Worker / Supervisor | Background processing for SMS, PDFs, and report exports |
| PDF Generation | barryvdh/laravel-dompdf | Clearance certificates, receipts, and board reports |

---

## Architecture Diagram

![Architecture Diagram](./assets/architecture-diagram.png)

---

## Components

### Frontend

- **Templating:** Laravel Blade for all server-rendered views, structured into reusable layouts, components, and partials organized by role (public, resident, admin, board, guard)
- **Interactivity & AJAX:** JavaScript (jQuery) for client-side interactivity, dynamic dropdowns, modal windows, tabbed interfaces, client-side validation, and AJAX requests (for booking slot lookups, live search, and asynchronous status updates without full-page reloads)
- **Styling:** Custom Vanilla CSS with a modular structure (CSS variables, reset, utility classes, and component stylesheets) providing a responsive, mobile-first design system across all role-based dashboards
- **Charts & Data Visualizations:** Chart.js (or lightweight Canvas/SVG JS charting) initialized and manipulated via jQuery for Board community reports (dues collection trends, facility utilization, incident categories)
- **File Uploads:** Standard multipart form submissions and jQuery AJAX file uploads with client-side validation (mime types, file size limits) before processing on the server

### User Interfaces

- Public Landing & Advisory Pages (no login required)
- Resident Portal (dashboard, bookings, gate passes, vehicles, pets, incidents, documents, profile)
- Admin/Staff Console (application processing, booking management, document repository, incident case tracking, vendor management)
- Board Member Dashboard (reports, financial audit access, contract approvals)
- Guard Kiosk View (lightweight, shared-device UI for gate pass and visitor list verification)
- Super Admin Console (user & role management, module/system configuration)

### Backend

- **Framework:** Laravel 12 — Controllers, Form Requests (validation), Policies (authorization), Jobs (background work), Events/Listeners
- **ORM:** Eloquent (MySQL / SQLite)
- **Authentication & RBAC:** Laravel session auth with Spatie Laravel-Permission for role/permission middleware enforced on every route group server-side
- **Storage:** Laravel local/public disk — private disk for sensitive uploads (ID documents, violation photos) served through signed, temporary URLs rather than direct public paths
- **Background Jobs:** Laravel Queue (database driver) run via background workers / Supervisor — handles SMS dispatch, PDF generation, report exports, and reminder scheduling (Laravel Scheduler / cron)
- **Asynchronous Updates:** Lightweight jQuery AJAX polling and JSON endpoints for dynamic booking availability, gate pass status, and incident updates
- **SMS Integration:** Semaphore REST API called from a queued Notification Job (never inline in the request cycle) with delivery status logged for auditing

### Database

Technology: MySQL 8 (with SQLite supported for local dev), hosted alongside the application (single VPS) for v1; can be split to a managed MySQL instance later without code changes since access is entirely through Eloquent.

---

## Data Models

Beyond the MVP scope, the schema is designed so every module (bookings, gate passes, documents, incidents, directory, vendors) is a first-class, independently extensible set of tables rather than a single catch-all "requests" table — this is what lets the portal grow into the Future Expansion items without a schema rewrite.

### users

Base account for every person who can log in.

| Field | Type | Description |
|---|---|---|
| id | bigint | Primary key |
| name | string | Full name |
| email | string | Unique |
| mobile_number | string | Used for Semaphore SMS delivery |
| password | string | Hashed |
| household_id | bigint (nullable) | FK → households, null for public/staff accounts |
| status | enum | active, suspended, pending_verification |
| email_verified_at | timestamp | |
| created_at / updated_at | timestamp | |

Roles & permissions (resident, admin_staff, board_member, guard, super_admin) are managed via the Spatie Laravel-Permission pivot tables (roles, permissions, model_has_roles) rather than a single role column — this allows a user to hold more than one role (e.g. a Board Member who is also a resident).

### households

A residential unit (lot/block/address) — the tenant boundary for resident-side data.

| Field | Type | Description |
|---|---|---|
| id | bigint | Primary key |
| block_lot_no | string | Official address identifier |
| ownership_type | enum | owner, tenant |
| move_in_date | date | |
| status | enum | active, inactive |

### vehicles

Registered vehicles per household, tied to RFID/decal issuance.

| Field | Type | Description |
|---|---|---|
| id | bigint | Primary key |
| household_id | bigint | FK → households |
| plate_number | string | |
| make_model | string | |
| rfid_tag_no | string (nullable) | Issued after approval |
| decal_no | string (nullable) | Issued after approval |
| status | enum | pending, approved, rejected, expired |
| approved_at | timestamp | |

### pets

Household pet registry with vaccination compliance.

| Field | Type | Description |
|---|---|---|
| id | bigint | Primary key |
| household_id | bigint | FK → households |
| name | string | |
| species_breed | string | |
| photo_path | string | Local storage path |
| vaccination_record_path | string | Local storage path (PDF/image) |
| vaccination_expiry | date | Used for renewal reminders |

### facilities

Bookable amenities (clubhouse, courts, halls).

| Field | Type | Description |
|---|---|---|
| id | bigint | Primary key |
| name | string | |
| description | text | |
| capacity | integer | |
| hourly_rate | decimal | |
| security_deposit | decimal | |
| usage_rules | text | Displayed at booking time |
| is_active | boolean | |

### facility_reservations

Bookings against a facility, with double-booking prevention enforced at the DB and application layer.

| Field | Type | Description |
|---|---|---|
| id | bigint | Primary key |
| facility_id | bigint | FK → facilities |
| household_id | bigint | FK → households |
| date | date | |
| start_time / end_time | time | Composite-indexed with facility_id + date; unique constraint window prevents overlap |
| status | enum | pending, approved, rejected, cancelled, completed |
| fee_amount / deposit_amount | decimal | |
| payment_reference | string (nullable) | Manual transaction reference for v1 |
| receipt_upload_path | string (nullable) | Uploaded proof of payment |
| created_at / updated_at | timestamp | |

### gate_passes

Visitor and delivery pre-registration for guardhouse verification.

| Field | Type | Description |
|---|---|---|
| id | bigint | Primary key |
| household_id | bigint | FK → households (requestor) |
| type | enum | visitor, delivery |
| visitor_name | string | |
| vehicle_plate | string (nullable) | |
| valid_date | date | |
| access_code | string | QR payload / 6-digit PIN, unique per pass |
| status | enum | pending, approved, used, expired, revoked |
| verified_by | bigint (nullable) | FK → users (guard who scanned it) |
| verified_at | timestamp | |

### documents

Centralized repository for bylaws, master deeds, meeting minutes, and audits.

| Field | Type | Description |
|---|---|---|
| id | bigint | Primary key |
| title | string | |
| category | string | bylaws, minutes, financial_audit, advisory, other |
| file_path | string | Local storage path |
| visibility | enum | public, private |
| version | integer | Incremented on re-upload |
| uploaded_by | bigint | FK → users |
| created_at | timestamp | |

### incident_reports

Rule-infraction and violation reports with an admin case-tracking workflow.

| Field | Type | Description |
|---|---|---|
| id | bigint | Primary key |
| reporter_id | bigint | FK → users |
| category | string | parking, noise, property, other |
| description | text | |
| location | string | Free-text or lot/block reference |
| photo_paths | json | Array of local storage paths |
| status | enum | submitted, under_review, resolved, dismissed |
| assigned_to | bigint (nullable) | FK → users (admin staff) |
| resolution_notes | text (nullable) | |

### vendors

Directory of approved community service providers.

| Field | Type | Description |
|---|---|---|
| id | bigint | Primary key |
| name | string | |
| service_type | string | landscaping, plumbing, security, etc. |
| contact_info | string | |
| status | enum | pending, approved, blacklisted |
| performance_rating | decimal (nullable) | Rolling average from logged reviews |

### vendor_contracts

RFP/bidding and contract lifecycle tracking.

| Field | Type | Description |
|---|---|---|
| id | bigint | Primary key |
| vendor_id | bigint | FK → vendors |
| project_name | string | |
| contract_value | decimal | |
| start_date / end_date | date | |
| renewal_reminder_date | date | |
| status | enum | draft, active, renewal_due, renewed, terminated |
| approved_by | bigint (nullable) | FK → users (Board Member) |

### notifications_log

Immutable record of every outbound SMS/email/in-app alert, keyed for idempotency.

| Field | Type | Description |
|---|---|---|
| id | bigint | Primary key |
| user_id | bigint | FK → users |
| channel | enum | sms, email, in_app |
| related_type / related_id | string / bigint | Polymorphic link to the triggering record (reservation, gate pass, incident, etc.) |
| message | text | |
| semaphore_message_id | string (nullable) | Returned by Semaphore for delivery tracking |
| status | enum | queued, sent, failed |
| sent_at | timestamp | |

### audit_logs

Immutable trail of every approval, rejection, and status change across modules.

| Field | Type | Description |
|---|---|---|
| id | bigint | Primary key |
| user_id | bigint | FK → users (actor) |
| action | string | e.g. reservation.approved, gate_pass.revoked |
| subject_type / subject_id | string / bigint | Polymorphic link to the affected record |
| before_state / after_state | json | Snapshot for accountability |
| ip_address | string | |
| created_at | timestamp | |

---

## Route / API Design

Since the app is server-rendered with Blade and uses jQuery for dynamic client-side interactions and AJAX requests, most interactions are standard web routes (session auth, CSRF-protected) paired with JSON/partial endpoints for asynchronous operations. A versioned JSON API (Sanctum token auth) is included in the architectural plan so that the Future Expansion mobile app doesn't require a backend rework.

### Web Routes (session auth)

| Method | Route | Purpose |
|---|---|---|
| GET | `/`, `/advisories`, `/amenities/guidelines` | Public landing, advisories, rental guidelines |
| GET/POST | `/gate-pass/request` | Public visitor gate pass request form |
| GET/POST | `/register`, `/login` | Resident/staff authentication |
| GET | `/dashboard` | Role-aware dashboard (resident/admin/board/guard) |
| GET/POST | `/bookings`, `/bookings/{facility}` | Booking calendar view & AJAX reservation submission |
| GET | `/bookings/check-availability` | AJAX endpoint returning unavailable slots for a date |
| GET/POST | `/gate-passes` | Resident gate pass management |
| GET/POST | `/vehicles`, `/pets` | Household vehicle & pet registration |
| GET/POST | `/incidents` | Incident/violation reporting & tracking |
| GET | `/documents` | Document repository (scoped by visibility) |
| GET/PATCH | `/admin/applications/{id}` | Staff review & approval workflow |
| GET/PATCH | `/admin/incidents/{id}` | Staff case tracking dashboard |
| GET | `/board/reports`, `/board/contracts` | Board dashboards & contract approvals |
| POST | `/guard/verify` | Guard kiosk QR/PIN lookup and check-in |

### API Routes (Sanctum token auth — future mobile app)

| Method | Route | Purpose |
|---|---|---|
| POST | `/api/v1/auth/login` | Token issuance |
| GET | `/api/v1/bookings` | List/create reservations |
| GET | `/api/v1/gate-passes` | List/create gate passes |
| GET | `/api/v1/incidents` | List/create incident reports |
| GET | `/api/v1/notifications` | In-app notification feed |

---

## Business Logic & Security

### Role-Based Access Control

- Every route group protected by Spatie role/permission middleware; authorization double-checked in Policies at the model level (defense in depth)
- A single login system serves all roles — the dashboard and navigation render conditionally based on the user's role(s)
- Guard kiosk sessions use a restricted "kiosk" permission set: verification and check-in only, no access to resident PII beyond what's needed to confirm a pass

### Household / Data Isolation

- Resident-side queries are always scoped to the authenticated user's `household_id` via a global Eloquent scope
- Private documents and violation evidence are served through temporary signed URLs, never a public, guessable path

### Workflow State Machines

- **Facility Reservation:** pending → approved / rejected → completed / cancelled
- **Gate Pass:** pending → approved → used / expired / revoked
- **Vehicle / Sticker Application:** pending → approved / rejected → expired (renewal reminder before expiry)
- **Incident Report:** submitted → under_review → resolved / dismissed
- **Vendor Contract:** draft → active → renewal_due → renewed / terminated

All transitions are validated server-side inside dedicated Service classes (e.g. `BookingService`, `GatePassService`) — never mutated directly from a controller — so business rules stay in one place per module.

### Double-Booking Prevention

- A composite DB index on `(facility_id, date, start_time, end_time)` plus a row-level lock during the reservation transaction prevents two residents from booking overlapping slots, even under concurrent requests
- The client-side booking calendar uses jQuery AJAX to dynamically fetch and display reserved slots upon date selection, giving immediate feedback and disabling conflicting time slots before submission

### Automated SMS Notifications (Semaphore)

SMS is a first-class channel in this architecture, not a limitation — the Notification Service dispatches a queued job to the Semaphore API for every key event:

- Facility reservation approved / rejected, with date & time reminder 24 hours before
- Gate pass approved and ready to present at the guardhouse
- Vehicle sticker / clearance application approved and ready for pickup
- Incident report status change (received, under review, resolved)
- Vaccination or vehicle sticker renewal reminders

Each dispatch is queued (never sent inline during the request) and logged to `notifications_log` with the Semaphore message ID, so delivery status can be reconciled and duplicate sends avoided (idempotency check against the log before dispatch).

### Financial Safety (v1, manual-verification model)

- Reservation fees and deposits are recorded with a `payment_reference` and an uploaded receipt; a reservation cannot move to `approved` without both fields present
- Only `admin_staff` or `board_member` roles can mark a payment as verified; every verification is written to `audit_logs`

### Audit Trail

Every approval, rejection, and status change across all modules writes an immutable record to `audit_logs`, capturing the actor, the before/after state, and a timestamp — this is what makes board-level financial and operational reports trustworthy.

---

## Client-Side Interactivity & Asynchronous Layer

Client-side dynamic behaviors and asynchronous updates are managed using modular jQuery scripts and AJAX endpoints:

- **Dynamic Availability Lookups:** Asynchronous AJAX requests fetch real-time facility reservation availability as users select dates, updating slot selectors instantly.
- **Asynchronous Form Submissions & Modals:** Application dialogs, quick status toggles, and multi-step forms submit via jQuery AJAX with inline validation and flash feedback, avoiding disruptive full-page reloads.
- **Console Polling & Refresh:** Staff and guard console views feature lightweight jQuery periodic polling (or manual refresh triggers) against JSON status endpoints to display new incoming passes and reports.
- *(Optional / Future Expansion: WebSocket broadcasting via Laravel Echo and Pusher/Soketi can be enabled if real-time push subscriptions are required at scale).*

---

## Performance Considerations

- Eager-loading (Eloquent `with()`) on all list views to avoid N+1 queries across household/reservation/document relations
- Composite indexes on high-traffic lookup columns: `facility_reservations(facility_id, date)`, `gate_passes(access_code)`, `incident_reports(status)`
- Query result caching (Laravel Cache, file/database driver for v1) for public advisories and the document listing, invalidated on write
- All admin/board listing views paginated server-side
- Uploaded images resized/optimized on ingestion (Intervention Image) before being written to disk
- Heavy operations — PDF generation, SMS batches, report exports — always run as queued jobs, never inline in a request

---

## Deployment Strategy — Recommendation

Because this architecture utilizes background queue workers and scheduled tasks, a VPS or cloud hosting environment is recommended to ensure persistent daemon processes.

**Recommended:** A single low-cost VPS (e.g. DigitalOcean or Vultr, ~1–2 vCPU / 2GB RAM droplet, or a Hostinger VPS plan if a PH-billed provider is preferred) running Ubuntu 22.04.

- Web/App: Nginx / Apache + PHP-FPM (PHP 8.2+) serving Laravel 12
- Database: MySQL 8 on the same VPS for v1 (can move to a managed MySQL instance later with zero code changes)
- Process management: Supervisor keeps the queue worker (`php artisan queue:work`) running and auto-restarting
- Scheduled tasks: Laravel Scheduler wired to a single system cron entry (`* * * * * php artisan schedule:run`) for renewal and booking reminders
- SSL: Let's Encrypt (Certbot), auto-renewing
- Backups: Nightly `mysqldump` + storage folder archive, pushed off-site (e.g. to a low-cost object storage bucket) on a cron schedule
- Environments: separate `.env` configs for local, staging, and production; migrations run via `php artisan migrate --force` on deploy

If budget or ops experience is a constraint, a managed platform like Cloudways or Laravel Forge on top of the same VPS removes most of the manual server setup while keeping the same architecture.

---

## Future Expansion

Once the fully-developed v1 above is live, the architecture is intentionally built (versioned API, service-layer separation, polymorphic notification log) so the following can be added without re-architecting:

- **Native Mobile App:** Resident and Guard apps (Flutter or React Native) consuming the existing `/api/v1` endpoints via Sanctum tokens
- **Online Payment Gateway:** GCash / Maya / PayMongo integration to automate reservation fees and monthly HOA dues collection, replacing the manual receipt-upload flow
- **Automated Dues Billing:** Recurring monthly invoicing per household with SMS payment reminders and overdue escalation
- **Gate Hardware Integration:** RFID reader / automated barrier integration at the guardhouse, and optional license-plate recognition (LPR) for vehicle logging
- **Visitor Self-Check-In Kiosk:** A dedicated tablet/kiosk UI with a QR scanner for walk-up visitor verification
- **AI-Assisted Analytics:** Incident auto-categorization and a Board-facing analytics suite — dues collection trends, facility utilization, incident hotspots
- **E-Signature Integration:** Digital signing for vendor contracts and resident applications (e.g. DocuSign-style flow)
- **Push Notifications:** Web Push and mobile push as an additional channel alongside SMS and email
- **Government e-Services Integration:** Cross-verification with barangay clearance / local government records
- **Multi-HOA / Multi-Tenant SaaS:** Generalizing the architecture (agency-style tenant isolation, as in a multi-property model) to offer the same portal as a subscription product to other homeowners' associations
