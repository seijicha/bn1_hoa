# Frontend Folder Boundaries & Architecture

## Frontend Stack
- The stack is Tailwind CSS 4, Livewire 4, and Livewire's bundled Alpine.js.

## Component and View Boundaries
- `resources/components/ui/`: presentational Blade primitives styled with generated Tailwind utilities; Alpine owns local UI state. Stateless buttons, icons, labels, badges, and cards do not need a Livewire server component.
- `resources/components/commons/`: reusable composite components.
- `resources/components/features/<feature>/`: feature components, tables, and modals.
- `resources/views/features/<feature>/index.blade.php` and `resources/views/public/<feature>/index.blade.php`: thin page entrypoints.
- `resources/views/layouts/` and `resources/components/layout/`: layout templates and structural shells.
- Livewire uses Blade templates. New server-backed feature state belongs in focused Livewire components, while business operations remain in domain services.
- Preserve `<x-ui.*>`, `<x-commons.*>`, and `<x-features.*>` caller APIs. Forward Livewire bindings and form attributes to actual controls.

## JavaScript Boundaries
- Keep reusable Alpine providers in `resources/js/core/`, registered before `Livewire.start()`.
- Use the Alpine instance exported by Livewire's ESM bundle. Do not install, import, or start a second Alpine runtime.
- Declarative Alpine expressions and Livewire directives are allowed in Blade. Keep complex or reusable JavaScript in Vite modules; do not add inline script blocks.
- Rebuild with `npm run build` whenever source styles, JavaScript, or component class usage changes.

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
     - **Main View Component:** Must ALWAYS be named `[feature]-view.blade.php` (e.g., `user-view.blade.php`, `role-view.blade.php`, `audit-view.blade.php`). Invocation syntax: `<x-features.<feature>.<feature>-view />`.
     - **Table Component:** When creating a dedicated table component, it must ALWAYS be named `[feature]-table.blade.php` (e.g., `user-table.blade.php`, `role-table.blade.php`, `audit-table.blade.php`). Invocation syntax: `<x-features.<feature>.<feature>-table />`.
     - **Modals:** Any dedicated dialogs/modals belonging to that feature must ALWAYS follow the naming pattern `[operation]-[feature]-modal.blade.php` (e.g., `create-user-modal.blade.php`, `edit-user-modal.blade.php`, `reset-password-user-modal.blade.php`, `create-role-modal.blade.php`). Invocation syntax: `<x-features.<feature>.<operation>-<feature>-modal />`.
     - **Other Subcomponents:** Follow the same consistent pattern: `[feature]-[part].blade.php` or `[operation]-[feature]-[part].blade.php`.

4. **Views / Route Entrypoints (`resources/views/features/<feature>/index.blade.php` or `resources/views/public/<feature>/index.blade.php`):**
   - When creating a view page, it MUST ALWAYS be named `index.blade.php` inside its dedicated feature folder (e.g., `resources/views/features/users/index.blade.php`, `resources/views/features/roles/index.blade.php`, `resources/views/features/audit/index.blade.php`, `resources/views/public/about/index.blade.php`).
   - Thin route wrappers (equivalent to Next.js `page.tsx`).
   - Responsible only for layout extension (`@extends`), page title/meta (`@section('title')`, `@section('page_title')`), and invoking the corresponding whole page feature view component `<x-features.<feature>.<feature>-view />` (with role conditionals where applicable).
   - Example (`resources/views/features/users/index.blade.php`):
     ```blade
     @extends('layouts.admin')

     @section('title', 'User Management — Admin Console')
     @section('page_title', 'User Management')

     @section('content')
         <x-features.users.user-view :users="$users" :metrics="$metrics" :roles="$roles ?? null" />
     @endsection
     ```

5. **Domain-Specific Scoped Public Pages (`resources/components/public/`):**
   - Public portal marketing and guest pages (`components/public/about/`, `components/public/amenities/`, etc.).

6. **Structural Layouts (`resources/views/layouts/` & `resources/components/layout/`):**
   - Layout templates (`layouts/admin.blade.php`, `layouts/app.blade.php`, `layouts/guest.blade.php`).
   - Layout shells (`components/layout/navbar.blade.php`, `components/layout/sidebar.blade.php`, `components/layout/footer.blade.php`).
