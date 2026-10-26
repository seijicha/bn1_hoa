# Frontend UI Components & Design System Reuse

## 1. Inspect & Reuse (MANDATORY)

- **Mandatory Catalog Inspection:**
  - Always inspect `resources/components/commons/` and `resources/components/ui/` before creating, designing, or modifying any view or component.
  - **Primitive Element & Base UI (`resources/components/ui/`):**
    - Only atomic, primitive UI elements and standardized base controls reside here:
      - `button`: Primary, secondary, outline, danger variants with size and icon props.
      - `input`: Text, email, password, search, number inputs with state borders.
      - `textarea`: Standardized multi-line text input.
      - `select`: Standardized form select dropdown.
      - `checkbox`: Accessible form checkbox.
      - `toggle`: Switch / toggle input.
      - `label`: Standardized form label with required indicator support.
      - `card`: Basic surface container wrapper with header, body, footer slots and customizable `bodyClass`.
      - `stat-card`: Standardized KPI/metric card widget encapsulating 3-tier symmetrical layout, trend indicators, progress bars, and status dots.
      - `dropdown`: Unified dropdown component handling both floating action/profile menus (`variant="menu"`) and collapsible sidebar navigation accordions (`variant="nav"`), supporting headers, items array, and trigger slots.
      - `nav-link`: Reusable top-level and subnav sidebar navigation item encapsulating active states, icons, and badges.
      - `badge`: Status chips and labels (success, warning, danger, info, brand).
      - `modal`: Accessible dialog overlay with trigger, backdrop, header, body, footer.
      - `alert`: Dismissible and inline feedback banners.
      - `table`: Standardized table layout and cell wrappers.
      - `tooltip`: Reusable hover tooltip wrapper component (`<x-ui.tooltip text="...">`) for icon buttons and contextual help.
      - `icon`: Standardized Lucide icon wrapper.
  - **Common Composite Components (`resources/components/commons/`):**
    - Non-primitive, composite, or compound components reused across pages reside here:
      - `step-card`: Sequential numbered process cards.
      - `profile-card`: Officer, leader, and resident profile card with avatar rings.
      - `section-header`: Section title, subtitle, and action alignment.
      - `page-hero`: Standard page header banners with breadcrumbs, titles, and actions.
      - `cta-banner`: Call-to-action cards and full-width promo banners.
      - `notice-box`: Highlight callout / advisory message boxes.
      - `filter-pill`: Category and tag filter pill buttons.
      - `accordion-item`: Collapsible question/detail panel with toggle indicators.
      - `flash-messages`: Session flash notification alerts wrapper.
      - `search-filter`: Reusable search input with category filter pill bar and item counter.
      - `advisory-card`: Reusable community announcement card.
      - `feed-panel`: Activity log / telemetry list container.
- **Strict Prohibition of UI Duplication:**
  - Maximize reuse of existing UI elements (`<x-ui.*>`) and common components (`<x-commons.*>`) rather than duplicating primitive markup, button styles, or inputs.

## 2. Component-Driven Encapsulation & Prop-Fed Design (MANDATORY)

- **Component Encapsulation Rule:**
  - All visual cards, metric widgets, and navigation dropdowns must encapsulate their internal layout, spacing, typography, and border treatments inside their dedicated component definition (e.g. `<x-ui.stat-card>`, `<x-ui.dropdown variant="nav">`, `<x-ui.dropdown>`).
  - **Views and page templates must NEVER write raw card markup, manual flex tiers, or duplicated metric layouts.**
  - **Views strictly feed props** into the component:
    ```blade
    {{-- Correct: View only feeds props into encapsulated component --}}
    <x-ui.stat-card
        title="Monthly Collections"
        value="₱142,500"
        icon="banknote"
        variant="brand"
        trend="+8.4% vs last month"
        trend-icon="trending-up"
        trend-variant="success"
    />

    {{-- Incorrect: Writing raw card wrappers, manual flex dividers, or duplicate KPI styling in views --}}
    <div class="bg-white p-6 rounded-xl border border-slate-200">
        <div class="flex justify-between">...</div>
        <div class="text-2xl font-bold">...</div>
    </div>
    ```

- **Stat / Metric Card Layout Hierarchy (Adapted Design):**
  - Metric cards (`<x-ui.stat-card>`) maintain a clean two-column layout:
    1. **Left Column (Stacked Metric Hierarchy):**
       - **Top Label:** Metric title text (`text-xs font-semibold uppercase tracking-wider text-slate-500`).
       - **Center Value:** Prominent metric number / monetary amount (`text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-950`).
       - **Bottom Context / Trend / Progress:** Trend indicator with icon (e.g. `text-xs font-medium text-emerald-600`), progress bar, or status dot directly below the metric.
    2. **Right Column (Larger Icon Badge):**
       - Prominent rounded container (`w-12 h-12 sm:w-13 sm:h-13 rounded-xl`) with soft pastel background (`bg-blue-50 text-blue-600`, `bg-emerald-50 text-emerald-600`, etc.) housing a larger icon (`size="24"`).
  - Card padding must remain compact and structured (`p-4 sm:p-5`).

- **Navigation & Dropdown Standards:**
  - **Sidebar Sub-Navigation:** Must use `<x-ui.dropdown variant="nav">` for collapsible navigation groups (e.g., Transactions, Operations) with active child highlighting.
  - **Topbar Actions & Profile:** Must use `<x-ui.dropdown>` for profile avatars, notifications, and floating action menus (no inline logout links or bulky bottom-sidebar profile containers).

## 3. Feature Component Architecture & Naming Conventions (MANDATORY)

- **Feature-Based Folder Mapping (`resources/components/features/<feature-name>/`):**
  - Features are mapped into `resources/components/features/<feature-name>/`.
  - Inside each feature folder:
    - **Main Feature View Component:** Must ALWAYS be named `[feature]-view.blade.php` (e.g., `user-view.blade.php`, `role-view.blade.php`, `audit-view.blade.php`). Invocation: `<x-features.<feature>.<feature>-view />`.
    - **Table Component:** When creating a dedicated table component, it must ALWAYS be named `[feature]-table.blade.php` (e.g., `user-table.blade.php`, `role-table.blade.php`, `audit-table.blade.php`). Invocation: `<x-features.<feature>.<feature>-table />`.
    - **Modal Components:** Modals belonging to that feature must ALWAYS follow `[operation]-[feature]-modal.blade.php` (e.g., `create-user-modal.blade.php`, `edit-user-modal.blade.php`, `reset-password-user-modal.blade.php`, `create-role-modal.blade.php`). Invocation: `<x-features.<feature>.<operation>-<feature>-modal />`.
    - **Other Subcomponents:** Subcomponents follow the same uniform convention: `[feature]-[subpart].blade.php` or `[operation]-[feature]-[subpart].blade.php`.
  - **No Micro Code Splitting:** Do NOT over-split every tiny label or row into micro-snippets. Keep components cohesive and readable.
- **Views Route Entrypoint Naming (`resources/views/`):**
  - View pages must ALWAYS be named `index.blade.php` located inside their feature folder (e.g., `resources/views/features/users/index.blade.php`, `resources/views/features/roles/index.blade.php`).
- **Proactive Common Abstraction (`resources/components/commons/`):**
  - If a generic widget/pattern is truly reused across multiple distinct features/pages, place it in `resources/components/commons/`.

## 4. Lucide Icon Standardization (MANDATORY)

- **Always Use Blade Lucide Icons:**
  - Render icons using `<x-ui.icon name="..." />` (or `<x-lucide-...>`) provided by `mallardduck/blade-lucide-icons`.
  - Pass Tailwind sizing and color utilities directly on the icon component (e.g., `<x-ui.icon name="check-circle" class="w-5 h-5 text-emerald-600" />`).
- **Prohibition of Inline SVGs:**
  - **DO NOT** hardcode raw inline `<svg>` markup inside Blade templates or components.

