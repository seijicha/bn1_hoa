# Frontend Client-Side Scripting & DOM Standards

## 1. Core Library Standardization

- The application standardizes on **jQuery (`^4.0.0`)** for client-side DOM manipulation, event binding, dynamic UI state transitions, and AJAX communication.
- Global jQuery (`window.$` and `window.jQuery`) and automatic CSRF header configuration (`$.ajaxSetup()`) are initialized in `resources/js/bootstrap.js`.

## 2. Clean Class Attributes & Data-Attribute DOM Targeting (MANDATORY)

- **Class Attribute Purity:**
  - The `class` attribute on all HTML elements and Blade components is reserved **exclusively for authentic Tailwind CSS utility classes**.
- **Strict Prohibition of Class-Based DOM Selection:**
  - **NEVER** invent or attach custom CSS classes for JavaScript targeting, jQuery event listeners, or dynamic DOM manipulation.
  - Prohibited examples: `.btn-submit`, `.faq-toggle-btn`, `.modal-close-btn`, `.filter-pill-btn`, `.is-invalid`, `.active-tab`, `.sidebar-toggle`.
- **Data-Attribute Standardization:**
  - Always use explicit `data-*` attributes (or standard semantic/ARIA attributes) to query elements, bind event handlers, and track state:
    - **DOM Querying & Actions:** `data-accordion-trigger`, `data-accordion-content`, `data-modal-target="#modalId"`, `data-modal-close`, `data-filter-pill`, `data-action="dismiss"`.
    - **Component State:** `data-state="open"` / `data-state="closed"`, `data-active="true"` / `data-active="false"`, `data-invalid="true"`.
    - **Accessibility Attributes:** `aria-expanded="true"`, `aria-hidden="true"`, `aria-controls="..."`.
- **Dynamic State Class Toggling:**
  - When toggling visual visibility or styles dynamically in JavaScript, toggle standard Tailwind utility classes directly (e.g. `.toggleClass('hidden')`, `.addClass('rotate-180')`, `.removeClass('opacity-0')`) rather than inventing custom CSS state classes.

## 3. Script Placement & Execution Safety

- **Placement Inside Blade Views (MANDATORY):**
  - Place component- and page-specific scripts directly within the respective Blade component or page view via `@push('scripts')` or component `<script>` tags.
  - Do not create fragmented script files under `resources/js/` for individual pages or components.
- **Safe Execution Pattern:**
  - Wrap script execution in jQuery ready or DOMContentLoaded blocks:
    ```javascript
    $(function() {
        $('[data-accordion-trigger]').on('click', function() {
            const target = $(this).attr('data-accordion-trigger');
            $(target).toggleClass('hidden');
        });
    });
    ```
