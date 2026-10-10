# Frontend Client-Side Scripting, JS Wiring & State Management Standards

## 1. Core Library Standardization

- The application standardizes on **jQuery (`^4.0.0`)** for client-side DOM manipulation, event binding, dynamic UI state transitions, modal population, and AJAX communication.
- Global jQuery (`window.$` and `window.jQuery`) and automatic CSRF header configuration (`$.ajaxSetup()`) are initialized in `resources/js/bootstrap.js`.

---

## 2. Directory Architecture & Code Splitting (`resources/js/`)

All client-side JavaScript must reside strictly within `resources/js/` under a structured modular architecture:

```
resources/js/
├── app.js                   # Root Vite entry point & DOM ready initializers
├── bootstrap.js             # Global dependencies, window.$, and CSRF setup
├── core/                    # Application-wide reusable utilities & primitives
│   ├── ajax-helper.js       # Standardized AJAX wrapper
│   ├── custom-select.js     # Custom dropdown select UI behavior
│   ├── modal.js             # Global modal open, backdrop, and dismiss lifecycle
│   ├── sidebar.js           # Admin sidebar collapse & navigation toggles
│   └── toast.js             # Toast notification engine (success, error, warning)
└── features/                # Domain-specific client logic & state management
    ├── residents.js         # Homeowners & tenants modal population and CRUD
    ├── roles.js             # Role & permission matrix state management
    └── users.js             # User directory modal population and actions
```

### Module Export & Initialization Contract
- Each feature script under `resources/js/features/<feature>.js` must export an explicit initialization function:
  ```javascript
  export function init<Feature>Management() {
      // Event delegation, modal wiring, and AJAX handlers
  }
  ```
- Import and execute all feature initializers inside `$(document).ready(...)` in `resources/js/app.js`:
  ```javascript
  import { initResidentManagement } from './features/residents';
  // ...
  $(document).ready(function() {
      initResidentManagement();
  });
  ```

---

## 3. Strict Prohibition of Inline Scripts & `@push('scripts')` (MANDATORY)

- **NEVER use inline `<script>` tags or Blade `@push('scripts')` blocks** for feature business logic, modal wiring, or AJAX handlers.
- **Root Trap (Vite Deferred Module Execution):** Vite loads `resources/js/app.js` using `<script type="module">` in the document `<head>`. ES modules are deferred by the browser by design. Inline scripts in Blade evaluate before the deferred ES module bundle finishes loading, resulting in `$ is not defined` fatal errors and unattached event handlers.
- **All JavaScript code MUST be bundled via Vite** in `resources/js/core/` or `resources/js/features/` and compiled using `npm run build`.

---

## 4. Clean Class Attributes & Data-Attribute Targeting (MANDATORY)

- **Class Attribute Purity:**
  - The `class` attribute on all HTML elements and Blade components is reserved **exclusively for authentic Tailwind CSS utility classes**.
- **Strict Prohibition of Class-Based DOM Selection:**
  - **NEVER** invent or attach custom CSS classes for JavaScript targeting, jQuery event listeners, or dynamic DOM manipulation.
  - Prohibited examples: `.btn-submit`, `.faq-toggle-btn`, `.modal-close-btn`, `.filter-pill-btn`, `.is-invalid`, `.active-tab`, `.sidebar-toggle`.
- **Data-Attribute Standardization:**
  - Always use explicit `data-*` attributes (or standard semantic/ARIA attributes) to query elements, bind event handlers, and track state:
    - **DOM Querying & Actions:** `data-action="view-resident"`, `data-action="edit-resident"`, `data-action="delete-resident"`, `data-modal-target="#view-resident-modal"`, `data-modal-close`.
    - **Component State:** `data-state="open"` / `data-state="closed"`, `data-active="true"` / `data-active="false"`, `data-invalid="true"`.
    - **Accessibility Attributes:** `aria-expanded="true"`, `aria-hidden="true"`, `aria-controls="..."`.
- **Dynamic State Class Toggling:**
  - When toggling visual visibility or styles dynamically in JavaScript, toggle standard Tailwind utility classes directly (e.g. `.toggleClass('hidden')`, `.addClass('rotate-180')`, `.removeClass('opacity-0')`) rather than inventing custom CSS state classes.

---

## 5. JavaScript Wiring & Event Delegation Pattern

- **Universal Document Delegation:**
  - Always use delegated event listeners on `document` rather than binding directly to elements:
    ```javascript
    // CORRECT: Resilient to dynamically rendered or paginated DOM nodes
    $(document).on('click', '[data-action="view-resident"]', function(e) { ... });

    // INCORRECT: Breaks on DOM replacement or dynamic pagination
    $('[data-action="view-resident"]').on('click', function(e) { ... });
    ```
- **Preventing Event Collisions & Default Submissions:**
  - Always call `e.preventDefault()` on button action triggers.
  - When opening a modal from inside a dropdown menu (`<x-ui.dropdown>`), close all open floating dropdown menus immediately:
    ```javascript
    $('[data-dropdown-menu]').addClass('hidden');
    ```
- **Dual Modal Trigger Attributes:**
  - Action buttons inside tables that trigger a modal must include both the target modal selector AND the action identifier:
    ```html
    <button
        type="button"
        data-modal-target="#edit-resident-modal"
        data-action="edit-resident"
        data-resident-id="{{ $resident->id }}"
        ...
    >
    ```

---

## 6. Client-Side State Management & Modal Hydration

- **Data Attribute Transfer Contract:**
  - Table action buttons store model state directly on the element via explicit `data-resident-*` attributes (e.g., `data-resident-id`, `data-resident-name`, `data-resident-email`, `data-resident-active`).
  - Handlers must read data safely using `$btn.attr('data-...') || $btn.data('...')`.
- **Modal Input Pre-filling & Clearing:**
  - Input values must be populated cleanly into modal form elements via `.val()`.
  - When populating custom `<x-ui.select>` elements, always trigger `.trigger('change')` to notify the custom select UI wrapper to synchronize its displayed value.
  - Always clear sensitive input fields (e.g., password inputs) when opening or closing modals.
- **Visual Badge & State Hydration:**
  - Update status text, badge containers, and dot indicators using standard Tailwind classes (e.g., `bg-emerald-500` vs `bg-slate-400`).
- **Modal Scroll Lock:**
  - When showing a modal, add `.flex.show` and remove `.hidden`, and lock background page scrolling via `$('body').css('overflow', 'hidden')`.
  - When closing a modal, add `.hidden` and remove `.flex.show`, and restore page scrolling via `$('body').css('overflow', '')`.

---

## 7. AJAX Communication, CSRF & Error Handling Standards

- **CSRF Token Header:**
  - Extract the CSRF token from the document head:
    ```javascript
    const $csrfToken = $('meta[name="csrf-token"]').attr('content');
    ```
  - Pass `'X-CSRF-TOKEN': $csrfToken` and `'X-Requested-With': 'XMLHttpRequest'` on all mutation requests (`POST`, `PUT`, `PATCH`, `DELETE`).
- **Button Loading States:**
  - During AJAX requests, disable the submit button and apply opacity to indicate processing:
    ```javascript
    const $submitBtn = $form.find('button[type="submit"]');
    $submitBtn.prop('disabled', true).addClass('opacity-70');
    ```
  - Always re-enable the button in both `success` and `error` callbacks.
- **Feedback via Toast Notifications:**
  - Use `Toast.success(message, title)` and `Toast.error(message, title)` from `resources/js/core/toast.js`.
  - **NEVER use browser `alert()` or `confirm()` dialogs.**
- **Standardized Error Formatting:**
  - Extract validation errors from Laravel Form Requests (`xhr.responseJSON?.errors`):
    ```javascript
    const errors = xhr.responseJSON?.errors;
    let msg = xhr.responseJSON?.message || 'An unexpected error occurred.';
    if (errors) {
        msg = Object.values(errors).flat().join('<br>');
    }
    Toast.error(msg, 'Validation Error');
    ```
- **State Transition & Page Refresh:**
  - For full-record mutations (Create, Edit, Delete), close the modal, display the toast notification, and trigger a clean page refresh after a brief delay:
    ```javascript
    Toast.success(response.message, 'Success');
    setTimeout(() => window.location.reload(), 600);
    ```
  - For inline lightweight toggles (e.g., active status toggle), update DOM elements optimistically without reloading the full page.

---

## 8. Reactive Filter Auto-Submission & Debouncing

- Forms configured with `data-auto-submit="true"` automatically submit on filter select change or after debounced text input.
- Global listeners in `resources/js/app.js` handle:
  - Immediate submission on `change` events for `select`, `input[type="date"]`, and `[data-date-input]`.
  - 400ms debounced submission on `input` events for search inputs (`input[name="q"]`, `[data-search-input]`).

---

## 9. Vite Asset Compilation Mandate (MANDATORY)

- Whenever any JavaScript file in `resources/js/` is created, modified, or reorganized, you **MUST** run:
  ```bash
  npm run build
  ```
- This ensures syntax validation, module bundling, and cache-busted manifest updates for production and local environments.
