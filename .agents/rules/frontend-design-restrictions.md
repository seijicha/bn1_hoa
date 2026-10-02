# Frontend Design Restrictions & Utility Styling

## 1. Strict Utility-First Policy

- All Blade templates, components, and page views must be styled **exclusively using utility classes** from `resources/css/base/utilities.css` (and its modular utilities under `resources/css/base/utilities/`).
- **NEVER write inline styles (`style="..."`).**
- **NEVER create new CSS stylesheets or style tags** for individual views, pages, or components.

## 2. Authentic Tailwind-Only Vocabulary (MANDATORY)

- All utility classes must be authentic utilities that **actually exist in official Tailwind CSS**.
- **DO NOT create custom-made or invented utility classes** (e.g., `.required::after`, `.accent-primary`, `.text-main`, `.text-light`, custom component-like helpers).
- If a page or component requires specific visual styling, use authentic Tailwind utilities (e.g. `text-slate-800`, `text-slate-600`, `bg-emerald-50`, `border-slate-200`, `accent-emerald-600`).
- If a visual indicator is required (such as an asterisk for required inputs), compose official Tailwind utilities directly in Blade templates:
  ```html
  <!-- Correct -->
  <label class="block text-sm font-medium text-slate-700">
      Email Address <span class="text-red-500 ml-0.5" aria-hidden="true">*</span>
  </label>

  <!-- Incorrect -->
  <label class="required">Email Address</label>
  ```

## 3. No Arbitrary Pixel Values & Standard Scale Mapping (MANDATORY)

- **Strict Ban on Arbitrary Pixel / Bracket Values:**
  - **DO NOT use custom pixel or arbitrary values** in utility classes.
  - NEVER write: `h-[72px]`, `top-[72px]`, `min-h-[100px]`, `max-h-[90vh]`, `text-[0.7rem]`, `w-[350px]`, `p-[13px]`, etc.
- **Always Map to Nearest Standard Tailwind Utility Scale:**
  - `h-[72px]` → `h-16` (64px) or `h-18` (72px standard scale)
  - `top-[72px]` → `top-16` or `top-18`
  - `min-h-[100px]` → `min-h-24` (96px)
  - `max-h-[90vh]` → `max-h-screen` or `max-h-full`
  - `text-[0.7rem]` → `text-xs`
  - `w-[350px]` → `w-80` or `w-96`
- **Missing Standard Utilities in Base:**
  - If a standard Tailwind scale value is missing from `resources/css/base/utilities/`, add only the authentic standard Tailwind scale class (e.g., `.h-18 { height: 4.5rem; }`, `.top-18 { top: 4.5rem; }`, `.min-h-24 { min-height: 6rem; }`).
  - Never add arbitrary bracketed pixel selectors to CSS modules.

## 4. Brand-First Color Tokens vs. Semantic / Neutral Colors

- **Brand-First Utility Tokens (`resources/css/base/variables.css`):**
  - All UI components (`resources/views/components/ui/`) and layout components (`resources/views/components/layout/`) **MUST use brand theme token utility classes** for all brand-related coloring:
    - Backgrounds: `bg-primary`, `bg-primary-hover`, `bg-primary-light`, `bg-secondary`, `bg-secondary-hover`, `bg-secondary-light`, `bg-accent`, `bg-accent-hover`
    - Typography: `text-primary`, `text-primary-hover`, `text-secondary`, `text-accent`
    - Borders: `border-primary`, `border-secondary`, `border-accent`
    - Form accents & focus rings: `accent-primary`, `focus:border-primary`, `focus:ring-primary`
  - **DO NOT use generic Tailwind color scale classes** (e.g., `bg-emerald-600`, `text-emerald-800`, `border-emerald-200`, `accent-emerald-600`, `bg-amber-600`, `hover:bg-amber-700`) for brand-related styling in UI and layout components.
- **Exception — Semantic Status Colors:**
  - Standard Tailwind color classes ARE permitted for status-specific semantics that are NOT brand-related:
    - Success: `emerald` / `green` (e.g., `bg-emerald-50`, `text-emerald-700`, `border-emerald-200`)
    - Danger / Rejected: `red` (e.g., `bg-red-50`, `text-red-700`, `border-red-200`)
    - Warning / Pending: `amber` (e.g., `bg-amber-50`, `text-amber-800`, `border-amber-200`)
    - Information / Under Review: `blue` (e.g., `bg-blue-50`, `text-blue-700`, `border-blue-200`)
  - Status colors must remain distinct from brand colors.
- **Exception — Neutral & Structural Colors:**
  - Standard Tailwind `slate-*`, `white`, `black`, and opacity modifiers (e.g., `text-slate-900`, `text-slate-600`, `bg-slate-50`, `border-slate-200`, `text-white`, `bg-white/85`) are permitted for neutral text, backgrounds, borders, and structural elements.

## 5. Visual Rhythm, Layout Harmony & Sibling Page Consistency (MANDATORY)

- **Mandatory Sibling Page Reference:**
  - Before designing, building, or refactoring any page view (e.g. public views, admin views, resident dashboard views), **ALWAYS inspect existing sibling pages in that same layout domain** (e.g., inspect `resources/views/public/*.blade.php` and `resources/components/features/public/*.blade.php` when working on public views).
- **Harmonized Layout Rhythms Across Sibling Views:**
  - **Outer Container & Max Width:** Maintain identical wrapper container constraints and horizontal padding across all sibling views (e.g., `max-w-7xl mx-auto px-4 sm:px-6 lg:px-8` or `max-w-6xl mx-auto px-4 sm:px-6`).
  - **Section Spacing & Vertical Rhythm:** Sibling pages must use uniform vertical rhythm between sections (e.g., `space-y-12 sm:space-y-16`, or `py-12 sm:py-16` / `py-8 sm:py-12`). Never use arbitrary or disparate section margins on different pages within the same group.
  - **Typography Hierarchy (Header & Body Sizes, Leading, Tracking):**
    - **Page Hero / Main Title:** `text-3xl sm:text-4xl font-bold tracking-tight text-slate-900 leading-tight` (or `text-4xl sm:text-5xl font-extrabold tracking-tight`).
    - **Section Header Titles:** `text-2xl sm:text-3xl font-bold tracking-tight text-slate-900`.
    - **Section Subtitles / Lead Text:** `text-base sm:text-lg text-slate-600 leading-relaxed`.
    - **Card Titles & Subheadings:** `text-lg sm:text-xl font-semibold text-slate-900`.
    - **Body Copy:** `text-sm sm:text-base text-slate-600 leading-relaxed`.
    - **Caption / Meta Info:** `text-xs sm:text-sm text-slate-500`.
  - **Component Paddings & Radii:**
    - Standard card containers must use identical padding (`p-6 sm:p-8`), rounded corners (`rounded-2xl` or `rounded-xl`), and borders (`border border-slate-200/80 shadow-sm`).
    - Callout boxes, alerts, and feature panels must share uniform padding (`p-4 sm:p-5`) and radius (`rounded-xl`).
  - **Button & Form Control Symmetry:**
    - Form inputs, selects, textareas, search bars, filter pills, and action buttons must have uniform heights, inner paddings (`px-4 py-2.5 sm:py-3`), text sizes (`text-sm`), and focus rings (`focus:ring-2 focus:ring-primary/20 focus:border-primary`).
- **Visual Appeal Standard:**
  - Navigating between different pages of the application must feel visually harmonious, coherent, and polished to the eye with consistent layout proportions and scale.

