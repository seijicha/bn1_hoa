# Frontend Interaction Ownership

## Frontend Stack
- Livewire 4 owns server-backed reactive feature state; Alpine from Livewire's bundle owns local UI behavior.
- Register Alpine providers before starting Livewire. Layouts use `@livewireStyles` and `@livewireScriptConfig` with the Vite-bundled runtime.
- Never load a second Alpine instance or combine `@livewireScripts` with manual ESM runtime startup.

## UI Primitives
- Alpine owns the select, dropdown, modal shell, dismissible alert, and tooltip.
- Keep stateless primitives as presentational Blade components with generated Tailwind classes and forwarded `wire:*` attributes.
- Use declarative `x-*` and `wire:*` directives. Keep reusable behavior in registered Alpine providers in `resources/js/core/`.
- Support keyboard operation, focus return, accessible state, and cleanup of observers or event subscriptions.

## Native Control Semantics
- Preserve native input, change, and form semantics. Forward external form IDs, data attributes, disabled/required state, and Livewire model modifiers to real form controls.
- Keep reactive filter submission and pagination query preservation working.
- Use explicit `data-*` attributes for JavaScript selectors. Do not add custom CSS classes for JavaScript targeting.

## Feature Responsibilities
- Keep services responsible for transactions, authorization-sensitive domain operations, and audit logging.
- Use Livewire validation/form objects and authorization on server actions; existing JSON endpoints retain Form Requests and API Resources.
- Let Livewire manage its own framework update endpoint.
