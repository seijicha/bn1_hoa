# Frontend & UI Architecture Guidelines

## UI Component Reuse & Creation (MANDATORY)

- **Inspect & Reuse:** Always inspect `resources/views/components/ui/` (e.g. `button`, `input`, `textarea`, `card`, `badge`, `modal`, `alert`, `table`, `accordion-item`, `section-header`, `page-hero`, etc.) before creating or modifying any page, view, or component. Maximize reuse of existing UI components rather than duplicating HTML markup or styles.
- **Abstract & Create:** When designing or implementing views that introduce generic, recurring UI patterns (e.g. custom pills, status chips, summary stat widgets, notice boxes, avatar groups), abstract them into reusable Blade components in `resources/views/components/ui/` styled **strictly with pure CSS utility classes** directly in Blade markup without writing new component CSS files.

## Icons (MANDATORY)

- Always use Blade Lucide icons via `<x-ui.icon name="..." />` (or `<x-lucide-...>`) from `mallardduck/blade-lucide-icons` instead of hardcoding raw inline SVG markup.

## Utility-First Pure CSS Architecture (MANDATORY)

- **Strict Utility-First Policy:**
  - All Blade templates, components, and page views must be styled **exclusively using utility classes** from `resources/css/base/utilities.css` (and its modular utilities under `resources/css/base/utilities/`).
  - **DO NOT create custom CSS files.** Never create component stylesheets in `resources/css/components/` or page stylesheets in `resources/css/public/`, `resources/css/admin/`, `resources/css/resident/`.
- **Strict Tailwind-Only Utility Vocabulary (MANDATORY):**
  - All utility classes must be authentic utilities that **actually exist in official Tailwind CSS**.
  - **DO NOT create custom-made or invented utility classes** (e.g., `.required::after`, `.accent-primary`, `.text-main`, `.text-light`, custom component-like helpers).
  - If a page or component requires a specific visual styling, use authentic Tailwind utilities (e.g. `text-slate-800`, `text-slate-600`, `bg-emerald-50`, `border-slate-200`, `accent-emerald-600`, etc.).
  - If a visual indicator is required (such as an asterisk for required inputs), compose official Tailwind utilities directly in Blade templates (e.g., `<span class="text-red-500 ml-0.5" aria-hidden="true">*</span>`) rather than inventing custom pseudo-element classes.
- **Missing Style Resolution (Authentic Tailwind Only):**
  - Whenever a page, layout, view, or component requires a style, CSS property, or state variant that cannot currently be found in `resources/css/base/utilities/`, **NEVER write inline styles (`style="..."`) and NEVER create a new CSS file.**
  - **Only add the class if it actually exists in Tailwind CSS** (following Tailwind's exact class naming, values, and specifications) directly to the appropriate utility module under `resources/css/base/utilities/`.
  - Do NOT invent arbitrary or proprietary utility names.
- **No Arbitrary Pixel Values & Nearest Standard Utility Scale (MANDATORY):**
  - **DO NOT use custom pixel or arbitrary values** in utility classes (e.g., NEVER write `h-[72px]`, `top-[72px]`, `min-h-[100px]`, `max-h-[90vh]`, `text-[0.7rem]`, `w-[350px]`).
  - **Always map to the closest standard Tailwind utility scale class** (e.g., use `h-16` or `h-18` instead of `h-[72px]`, `top-16` or `top-18` instead of `top-[72px]`, `min-h-24` instead of `min-h-[100px]`, `max-h-screen` or `max-h-full` instead of `max-h-[90vh]`, `text-xs` instead of `text-[0.7rem]`, `w-80` or `w-96` instead of `w-[350px]`).
  - If a required standard scale class does not yet exist in `resources/css/base/utilities/`, add only authentic standard Tailwind scale values (e.g., `.h-18 { height: 4.5rem; }`, `.top-18 { top: 4.5rem; }`, `.min-h-24 { min-height: 6rem; }`). Never add arbitrary bracketed pixel selectors.
- **Brand-First Color Usage (MANDATORY):**
  - All UI components (`resources/views/components/ui/`) and layout components (`resources/views/components/layout/`) **MUST use brand theme token utility classes** (`bg-primary`, `bg-primary-hover`, `bg-primary-light`, `bg-secondary`, `bg-secondary-hover`, `bg-secondary-light`, `bg-accent`, `bg-accent-hover`, `text-primary`, `text-primary-hover`, `text-secondary`, `text-accent`, `border-primary`, `border-secondary`, `border-accent`, `accent-primary`, `focus:border-primary`, `focus:ring-primary`) defined in `resources/css/base/variables.css` for all brand-related coloring.
  - **DO NOT use generic Tailwind color scale classes** (e.g., `bg-emerald-600`, `text-emerald-800`, `border-emerald-200`, `accent-emerald-600`, `bg-amber-600`, `hover:bg-amber-700`) for brand-related styling in UI and layout components. Always map to the corresponding brand token utility instead.
  - **Exception — Semantic Status Colors:** Standard Tailwind color classes ARE permitted for status-specific semantics that are NOT brand-related: `success` (emerald/green), `danger`/`rejected` (red), `warning`/`pending` (amber), `info`/`under-review` (blue). These must remain visually distinct from the brand palette.
  - **Exception — Neutral/Structural Colors:** Standard Tailwind `slate-*`, `white`, `black`, and opacity modifiers (e.g., `text-slate-600`, `bg-slate-50`, `border-slate-200`, `text-white`, `bg-white/85`) are permitted for neutral text, backgrounds, borders, and structural elements.

## JavaScript & Client-Side Scripting

- The project standardizes on **jQuery (`^4.0.0`)** for client-side DOM manipulation, event handling, dynamic interactions, and AJAX workflows.
- **Clean Class Attributes & Data-Attribute DOM Targeting (MANDATORY):**
  - **Class Attribute Purity:** The `class` attribute on all HTML elements and Blade components is reserved **exclusively for authentic Tailwind CSS utility classes**.
  - **Prohibition of Class-Based DOM Selection:** NEVER invent or attach custom CSS classes for JavaScript targeting, jQuery event listeners, or dynamic DOM manipulation (e.g., do NOT use `.btn-submit`, `.faq-toggle-btn`, `.modal-close-btn`, `.filter-pill-btn`, `.is-invalid`, `.active-tab`).
  - **Data-Attribute Standardization:** Always use explicit `data-*` attributes (or standard semantic/ARIA attributes) to query elements, bind event handlers, and track state:
    - DOM element querying: `data-accordion-trigger`, `data-accordion-content`, `data-modal-target`, `data-modal-close`, `data-filter-pill`, `data-action="dismiss"`.
    - Component state: `data-state="open"` / `data-state="closed"`, `data-active="true"`, `data-invalid="true"`, `aria-expanded="true"`, `aria-hidden="true"`.
  - **Dynamic State Class Toggling:** When toggling visual visibility or styles dynamically in JavaScript, toggle standard Tailwind utility classes (e.g. `.toggleClass('hidden')`, `.addClass('rotate-180')`) rather than inventing custom CSS state classes.
- **Script Placement (MANDATORY):** Always place component- and page-specific scripts directly within the respective Blade component or page view (via `@push('scripts')` or component script tags) to keep views self-contained, rather than moving/splitting them into subfolders in `resources/js/`.
- Keep `resources/js/` reserved strictly for global bootstrap (`resources/js/bootstrap.js`, `resources/js/app.js`) and core reusable utilities (`resources/js/core/`).
- Inside Blade script blocks, use jQuery ready patterns (e.g. `document.addEventListener('DOMContentLoaded', function() { $(...); })` or `$(function() { ... })`) to execute DOM operations and event listeners safely.
- Global jQuery (`window.$` / `window.jQuery`) and automatic CSRF headers for `$.ajaxSetup()` are configured in `resources/js/bootstrap.js`.
