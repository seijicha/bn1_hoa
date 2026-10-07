# Session Summary: Role-Based Access Control (RBAC), Permissions Matrix, API Segregation, and Dynamic Toast System
**Date:** 10-08-26
**Sequence:** 2
**Topic:** RBAC Architecture, Roles & Permissions Matrix, API Route Segregation, and Top-Right Toast Component

## Executive Summary
Engineered a comprehensive Role-Based Access Control (RBAC) architecture and dynamic permissions matrix for Barangay Bagong Nayon 1 HOA. Migrated and structured permissions matching the 7 core sidebar navigation modules (`Finance`, `Residents`, `Facilities`, `Security`, `Maintenance`, `Governance`, `Administration`). Segregated API endpoints to `routes/api.php` without `/admin` prefixes and kept `routes/web.php` strictly for view pages. Designed a reusable `<x-ui.toast />` Blade UI component and client-side JavaScript notification engine positioned at the top-right, integrated with session flash messages and AJAX mutations.

## Key Architectural & Technical Decisions
* **Fixed Module Permissions & Dynamic Matrix:** Created `permissions` and `permission_role` database tables with seeder definitions aligning with all 7 sidebar navigation domains. Implemented an accordion permissions matrix with collapsible groups, active role tabs, and batch toggle functionality in `role-management.blade.php`.
* **Superadmin Bypass & Granular Gate Enforcement:** Registered `Gate::before` in `AppServiceProvider` for automatic superadmin (`admin`) pass-through while evaluating `$user->hasPermissionTo($ability)` for staff and other roles. Registered route middleware `permission:module.action` in `bootstrap/app.php`.
* **API Route Segregation (Prefix-Free):** Relocated all CRUD/mutation actions (`users`, `roles`, `toggle-status`, `reset-password`, `permissions/sync`) to `routes/api.php` under `/api/...` without `/admin` prefixes, while keeping `routes/web.php` strictly for `GET` page view rendering (`/dashboard`, `/users`, `/roles`).
* **Multi-Format Middleware Support:** Enhanced `EnsureUserHasPermission` and `EnsureUserIsAdmin` to return JSON `401 Unauthorized` / `403 Forbidden` responses for API requests and standard web redirects / aborts for browser navigation.
* **Top-Right Dynamic Toast System:** Built `<x-ui.toast />` Blade component with emerald, red, amber, and sky status badges, Lucide icons, and animated progress bars. Built `resources/js/core/toast.js` with `window.Toast` API (`Toast.success()`, `Toast.error()`, etc.), hover-to-pause timers, and placed top-right toast containers across `admin.blade.php`, `app.blade.php`, and `guest.blade.php`.

## Cumulative File Changes
* (new) - `database/migrations/2026_10_08_000000_create_permissions_tables.php` - Migration for `permissions` and `permission_role` pivot tables.
* (new) - `app/Models/Permission.php` - Eloquent model representing granular system capabilities and module relationships.
* (new) - `database/seeders/PermissionSeeder.php` - Database seeder populating permissions for the 7 sidebar modules.
* (new) - `app/Http/Middleware/EnsureUserHasPermission.php` - Middleware verifying user role permissions with JSON/Web response formatting.
* (new) - `app/Http/Controllers/Api/RoleController.php` - Controller managing role directories, permissions matrix synchronization, and JSON API payloads.
* (new) - `app/Http/Requests/Api/Role/StoreRoleRequest.php` - Validation request for creating roles.
* (new) - `app/Http/Requests/Api/Role/UpdateRoleRequest.php` - Validation request for editing roles.
* (new) - `app/Http/Requests/Api/Role/SyncRolePermissionsRequest.php` - Validation request for bulk permission synchronization.
* (new) - `app/Http/Requests/Api/Role/StorePermissionRequest.php` - Validation request for storing permissions.
* (new) - `routes/api.php` - Centralized API routes for users and roles protected by RBAC permissions without `/admin` prefixes.
* (new) - `resources/views/admin/roles/index.blade.php` - View template hosting role management feature.
* (new) - `resources/components/features/roles/role-management.blade.php` - Roles directory table and bottom accordion permissions matrix with batch toggle.
* (new) - `resources/components/features/roles/create-role-modal.blade.php` - Modal for creating custom roles.
* (new) - `resources/components/features/roles/edit-role-modal.blade.php` - Modal for modifying existing role metadata.
* (new) - `resources/components/ui/toast.blade.php` - Reusable Blade toast notification component with animated countdown bar.
* (new) - `resources/js/core/toast.js` - Dynamic JavaScript toast engine with auto-dismiss and container management.
* (new) - `resources/js/features/roles.js` - Client-side feature script handling role modals, accordion toggles, and async permissions sync.
* (new) - `tests/Feature/RoleControllerTest.php` - Feature tests covering role management, permissions sync, and validation.
* (new) - `tests/Feature/RBACTest.php` - Comprehensive feature tests for RBAC across API and web endpoints.
* (modified) - `app/Models/Role.php` - Added `permissions()` belongsToMany relationship and `hasPermission()` helper.
* (modified) - `app/Models/User.php` - Added `roleModel()` relationship and `hasPermissionTo()` permission evaluator.
* (modified) - `app/Providers/AppServiceProvider.php` - Configured `Gate::before` superadmin bypass and permission resolution.
* (modified) - `bootstrap/app.php` - Registered `permission` route middleware alias and `api.php` route file.
* (modified) - `routes/web.php` - Streamlined web routes to view-only pages and removed `/admin` prefix from console routes.
* (modified) - `app/Http/Middleware/EnsureUserIsAdmin.php` - Added JSON API response handling for unauthenticated and unauthorized requests.
* (modified) - `app/Http/Controllers/Api/UserController.php` - Updated redirects and JSON API responses for users management.
* (modified) - `resources/components/layout/admin-sidebar.blade.php` - Dynamic RBAC sidebar hiding unauthorized links and dropdown sections.
* (modified) - `resources/components/commons/flash-messages.blade.php` - Converted session flash alerts to dynamic toast components.
* (modified) - `resources/components/features/users/user-management.blade.php` - Updated form actions to use `api.users.*` routes.
* (modified) - `resources/components/features/users/create-user-modal.blade.php` - Updated form action to `api.users.store`.
* (modified) - `resources/views/layouts/admin.blade.php` - Configured top-right toast container with flash message integration.
* (modified) - `resources/views/layouts/app.blade.php` - Configured top-right toast container.
* (modified) - `resources/views/layouts/guest.blade.php` - Configured top-right toast container.
* (modified) - `resources/js/app.js` - Registered `Toast`, `initDomToasts()`, and `initRoleManagement()`.
* (modified) - `resources/js/core/ajax-helper.js` - Integrated `AjaxHelper.toast()` with the `Toast` engine.
* (modified) - `tests/Feature/UserControllerTest.php` - Updated route bindings to `api.users.*` and `admin.users.index`.
* (modified) - `docs/project-status/project-status.md` - Marked Phase 2 authentication and RBAC items as completed.
