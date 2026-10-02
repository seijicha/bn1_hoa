# Frontend Folder Boundaries & Architecture

## 1. Stylesheet Boundaries (`resources/css/`)

- **Strict No-Custom-CSS Boundary:**
  - **DO NOT create custom CSS files.**
  - Never create component stylesheets in `resources/css/components/`.
  - Never create page or role-specific stylesheets in `resources/css/public/`, `resources/css/admin/`, or `resources/css/resident/`.
- **Approved Stylesheet Locations:**
  - All styling must originate exclusively from `resources/css/base/utilities.css` and its modular definitions under `resources/css/base/utilities/` (e.g., `layout.css`, `typography.css`, `colors.css`, `borders.css`, `effects.css`).
  - Brand theme tokens and design variables are defined exclusively in `resources/css/base/variables.css`.

## 2. JavaScript Boundaries & Script Placement (`resources/js/` vs Blade)

- **Dedicated Global JS Directory (`resources/js/`):**
  - Keep `resources/js/` reserved strictly for:
    - Global application bootstrap (`resources/js/bootstrap.js`, `resources/js/app.js`).
    - Core reusable shared utilities (`resources/js/core/`).
  - **DO NOT** create page-specific, section-specific, or role-based script folders in `resources/js/`.
- **Blade Self-Contained Script Placement:**
  - When a feature needs interactive JavaScript, place scripts directly inside the feature component or modal via `@push('scripts')` or component `<script>` tags.

## 3. Blade Component & View Architecture (`resources/views/` & `resources/components/` Next.js-Style Pattern)

The application follows a **Next.js App Router-style component architecture**:
- `resources/views/` functions like the Next.js `app/` folder (thin route/page entrypoints).
- `resources/components/` contains all components registered via `Blade::anonymousComponentPath(resource_path('components'))`.
- `resources/components/features/<feature-name>/` contains the **whole page component** and any associated **modals**.
- **DO NOT over-split or micro code-split every tiny section/paragraph into separate files.** Keep the full page structure cohesive within its whole page feature component.

### Hierarchy & Categories:

1. **Primitive Element UI (`resources/components/ui/`):**
   - Fundamental atomic design system elements only:
     - `button`, `input`, `textarea`, `select`, `checkbox`, `toggle`, `label`, `badge`, `card`, `modal`, `alert`, `table`, `icon`.
   - Invocation syntax: `<x-ui.button>`, `<x-ui.input>`, `<x-ui.card>`, etc.

2. **Common Reusable Components (`resources/components/commons/`):**
   - Compound, multi-part widgets and elements reused across multiple distinct pages/features:
     - `stat-card`, `step-card`, `profile-card`, `section-header`, `page-hero`, `cta-banner`, `notice-box`, `filter-pill`, `accordion-item`, `flash-messages`, `search-filter`, `advisory-card`.
   - Invocation syntax: `<x-commons.stat-card>`, `<x-commons.section-header>`, etc.

3. **Feature Page Components & Modals (`resources/components/features/<feature-name>/`):**
   - Each feature encapsulates:
     - **Whole Page Component(s):** The full view/experience for that feature or role (e.g., `admin-dashboard.blade.php`, `staff-dashboard.blade.php`, `resident-dashboard.blade.php`, `user-management.blade.php`).
     - **Modals:** Any dedicated dialogs/modals belonging to that feature (e.g. `payment-modal.blade.php`, `create-user-modal.blade.php`).
   - Invocation syntax: `<x-features.dashboard.admin-dashboard />`, `<x-features.dashboard.payment-modal />`.

4. **Views / Route Entrypoints (`resources/views/<feature-name>/`):**
   - Thin route wrappers (equivalent to Next.js `page.tsx`).
   - Responsible only for layout extension (`@extends`), page title/meta (`@section('title')`), and invoking the corresponding whole page feature component (with role conditionals where applicable).
   - Example (`resources/views/dashboard/index.blade.php`):
     ```blade
     @extends(auth()->user()?->role === \App\Models\User::ROLE_RESIDENT ? 'layouts.app' : 'layouts.admin')

     @section('title', 'Dashboard — Bagong Nayon 1 HOA')

     @section('content')
         @if(auth()->user()?->role === \App\Models\User::ROLE_ADMIN)
             <x-features.dashboard.admin-dashboard />
         @elseif(auth()->user()?->role === \App\Models\User::ROLE_STAFF)
             <x-features.dashboard.staff-dashboard />
         @else
             <x-features.dashboard.resident-dashboard />
         @endif
     @endsection
     ```

5. **Domain-Specific Scoped Public Pages (`resources/components/public/`):**
   - Public portal marketing and guest pages (`components/public/about/`, `components/public/amenities/`, etc.).

6. **Structural Layouts (`resources/views/layouts/` & `resources/components/layout/`):**
   - Layout templates (`layouts/admin.blade.php`, `layouts/app.blade.php`, `layouts/guest.blade.php`).
   - Layout shells (`components/layout/navbar.blade.php`, `components/layout/sidebar.blade.php`, `components/layout/footer.blade.php`).
