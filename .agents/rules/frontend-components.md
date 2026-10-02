# Frontend UI Components & Design System Reuse

## 1. Inspect & Reuse (MANDATORY)

- **Mandatory Catalog Inspection:**
  - Always inspect `resources/components/commons/` and `resources/components/ui/` before creating, designing, or modifying any view or component.
  - **Primitive Element UI (`resources/components/ui/`):**
    - Only atomic, primitive UI elements and base controls reside here:
      - `button`: Primary, secondary, outline, danger variants with size and icon props.
      - `input`: Text, email, password, search, number inputs with state borders.
      - `textarea`: Standardized multi-line text input.
      - `select`: Standardized form select dropdown.
      - `checkbox`: Accessible form checkbox.
      - `toggle`: Switch / toggle input.
      - `label`: Standardized form label with required indicator support.
      - `card`: Basic surface container wrapper with header, body, footer slots.
      - `badge`: Status chips and labels (success, warning, danger, info, brand).
      - `modal`: Accessible dialog overlay with trigger, backdrop, header, body, footer.
      - `alert`: Dismissible and inline feedback banners.
      - `table`: Standardized table layout and cell wrappers.
      - `icon`: Standardized Lucide icon wrapper.
  - **Common Composite Components (`resources/components/commons/`):**
    - Non-primitive, composite, or compound components reused across pages reside here:
      - `stat-card`: Summary metrics and KPI display widgets.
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
- **Sibling Layout & Metric Standardization:**
  - Common and feature components must share identical inner paddings, header typography, and border treatments across all sibling views so that all pages exhibit seamless visual harmony.


## 2. Feature Component Architecture (Next.js-Style Pattern)

- **Feature-Based Folder Mapping (`resources/components/features/<feature-name>/`):**
  - Features are mapped into `resources/components/features/<feature-name>/`.
  - Inside each feature folder:
    - **Whole Page Component(s):** The full page is contained in its whole page component (e.g. `admin-dashboard.blade.php`, `staff-dashboard.blade.php`, `resident-dashboard.blade.php`, `user-management.blade.php`).
    - **Modals:** Any dedicated dialogs/modals belonging to that feature (e.g., `payment-modal.blade.php`, `create-user-modal.blade.php`).
  - **No Micro Code Splitting:** Do NOT split the page into endless tiny sub-snippet files (such as splitting every table row, metric block, or paragraph into individual components). Keep whole page components cohesive and readable.
- **Proactive Common Abstraction (`resources/components/commons/`):**
  - If a generic widget/pattern is truly reused across multiple distinct features/pages, place it in `resources/components/commons/`.

## 3. Lucide Icon Standardization (MANDATORY)

- **Always Use Blade Lucide Icons:**
  - Render icons using `<x-ui.icon name="..." />` (or `<x-lucide-...>`) provided by `mallardduck/blade-lucide-icons`.
  - Pass Tailwind sizing and color utilities directly on the icon component (e.g., `<x-ui.icon name="check-circle" class="w-5 h-5 text-emerald-600" />`).
- **Prohibition of Inline SVGs:**
  - **DO NOT** hardcode raw inline `<svg>` markup inside Blade templates or components.
