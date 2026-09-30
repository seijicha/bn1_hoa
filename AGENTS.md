<laravel-boost-guidelines>
=== foundation rules ===

# Laravel Boost Guidelines

The Laravel Boost guidelines are specifically curated by Laravel maintainers for this application. These guidelines should be followed closely to ensure the best experience when building Laravel applications.

## Foundational Context

This application is a Laravel application running on PHP 8.2. You are an expert with the Laravel ecosystem. Always use the APIs that match the installed major version of each package — do not assume a version.

Before relying on a package's API, confirm its installed version:
- PHP packages: run `composer show --direct` to list direct dependencies with versions, or `composer show <vendor/package>` for a single package.
- JS packages: check `package.json` for the installed versions.

## Skills Activation

This project has domain-specific skills available in `**/skills/**`. You MUST activate the relevant skill whenever you work in that domain—don't wait until you're stuck.

## Conventions

- You must follow all existing code conventions used in this application. When creating or editing a file, check sibling files for the correct structure, approach, and naming.
- **UI Component Reuse & Creation (MANDATORY):**
  - **Inspect & Reuse:** Always inspect `resources/views/components/ui/` (e.g. `button`, `input`, `textarea`, `card`, `badge`, `modal`, `alert`, `table`, `accordion-item`, `section-header`, `page-hero`, etc.) before creating or modifying any page, view, or component. Maximize reuse of existing UI components rather than duplicating HTML markup or styles.
  - **Abstract & Create:** When designing or implementing views that introduce generic, recurring UI patterns (e.g. custom pills, status chips, summary stat widgets, notice boxes, avatar groups), abstract them into reusable Blade components in `resources/views/components/ui/` styled **strictly with pure CSS utility classes** directly in Blade markup without writing new component CSS files.
- **Icons (MANDATORY):** Always use Blade Lucide icons via `<x-ui.icon name="..." />` (or `<x-lucide-...>`) from `mallardduck/blade-lucide-icons` instead of hardcoding raw inline SVG markup.

## Verification Scripts

- Do not create verification scripts or tinker when tests cover that functionality and prove they work. Unit and feature tests are more important.

## Application Structure & Architecture

- Stick to existing directory structure; don't create new base folders without approval.
- Do not change the application's dependencies without approval.

## Frontend Bundling

- If the user doesn't see a frontend change reflected in the UI, it could mean they need to run `npm run build`, `npm run dev`, or `composer run dev`. Ask them.

## Utility-First Pure CSS Architecture (MANDATORY)

- **Strict Utility-First Policy:**
  - All Blade templates, components, and page views must be styled **exclusively using utility classes** from `resources/css/base/utilities.css` (and its modular utilities under `resources/css/base/utilities/`).
  - **DO NOT create new custom CSS files.** Never create new component stylesheets in `resources/css/components/` or page stylesheets in `resources/css/public/`, `resources/css/admin/`, `resources/css/resident/`.
  - **DO NOT delete existing CSS files:** All existing CSS files in `resources/css/` must remain untouched as reference specifications for progressively migrating existing designs to pure utilities.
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
- **Temporary Legacy Components Utility Notice:**
  - `resources/css/base/utilities/components.css` is strictly a temporary compatibility bridge for legacy unmigrated pages/sections (e.g., legacy `.container`, `.table`, and public presentation classes).
  - **DO NOT add any new classes to `components.css`.**
  - Once all pages, layouts, and domain views are migrated to pure Tailwind utilities, `components.css` will be removed entirely.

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

## Documentation Files

- You must only create documentation files if explicitly requested by the user or required by the session protocols below.

## Replies

- Be concise in your explanations - focus on what's important rather than explaining obvious details.

=== session & memory rules ===

# Session Protocols, Memory Logging & Test Documentation

## Start of Session / First Turn

- **Read Architecture & Project Status First:** If you are new to the session or workspace, you MUST read `docs/architecture/architecture.md` and `docs/project-status/project-status.md` before performing tasks.
- **Review Related Memory:** Per prompt, check `docs/memory/` for recent session summaries or relevant active logs (`MM-DD-YY-SEQUENCE.md`) to maintain continuous context.

## Per-Prompt Memory Logging (MANDATORY)

For EVERY standard coding/feature prompt in a session, create or append to an active uncompacted memory log:
- **Location:** `docs/memory/MM-DD-YY-SEQUENCE.md` (e.g., `docs/memory/08-29-26-1.md`).
- **Template:** Strictly follow the format defined in `docs/memory/TEMPLATE.md`.
- **Contents:**
  ```markdown
  ## Prompt [Number]: [Title]
  **Timestamp:** YYYY-MM-DD HH:MM:SS (UTC+X)
  ### Prompt Goals
  ### Key Decisions & Rationale
  ### Files Created / Modified / Deleted
  ```
- **Exclusion Rule:** Do NOT log prompts that are purely informational questions, explanations, design discussions, clarifications, agent workflow executions, or operational slash commands (e.g., `/git-push`, `/end-session`) into the memory log. Memory logging is strictly reserved for actionable prompts involving code changes, feature implementations, bug fixes, refactoring, and architectural decisions.

## Session Compaction (/end-session)

When the user runs `/end-session` (or triggers `.agents/workflows/end-session.md`):
- Synthesize and consolidate the active `MM-DD-YY-SEQUENCE.md` log.
- Create a permanent titled summary: `docs/memory/MM-DD-YY-SEQUENCE-TITLE.md` (e.g., `docs/memory/08-29-26-1-workspace-and-architecture-init.md`).
- Clean up the raw sequence log.

## Automated Testing & Documentation Protocols (MANDATORY)

### 5.1 Test Folder Organization (1:1 Class & Controller Mirroring)
Never place test files in flat dumps or split them into single-action subdirectories. Tests MUST mirror the exact directory and class structure of the source code being tested, where one test file covers all methods/functions for that class/controller:
- **Feature & API Tests (`tests/Feature/`):**
  - API Controllers: `tests/Feature/Api/<ControllerName>Test.php` (e.g., `tests/Feature/Api/LoginControllerTest.php`, `tests/Feature/Api/IncidentControllerTest.php`, `tests/Feature/Api/BookingControllerTest.php`).
  - Web Controllers: `tests/Feature/Web/<ControllerName>Test.php` (e.g., `tests/Feature/Web/GatePassControllerTest.php`, `tests/Feature/Web/DashboardControllerTest.php`).
- **Unit Tests (`tests/Unit/`):**
  - Services: `tests/Unit/Services/<ServiceName>Test.php` (e.g., `tests/Unit/Services/BookingServiceTest.php`, `tests/Unit/Services/GatePassServiceTest.php`).
  - Models: `tests/Unit/Models/<ModelName>Test.php` (e.g., `tests/Unit/Models/UserTest.php`, `tests/Unit/Models/FacilityReservationTest.php`).
  - Helpers: `tests/Unit/Helpers/<HelperName>Test.php` (e.g., `tests/Unit/Helpers/PricingCalculatorTest.php`).

### 5.2 Mandatory Execution on Modification
- Execute `php artisan test` (or targeted test `php artisan test --filter=<TestName>` / `vendor/bin/pest <path>`) for every API endpoint, controller, migration, model, policy, or service creation/edit.
- Ensure **100% passing test assertions** before concluding tasks.

### 5.3 Mandatory Test Result Documentation
- Whenever testing is executed for an actionable prompt, create or update the corresponding test record in `docs/test/<domain-or-layer>/<file-name>.md` (e.g., `docs/test/api/IncidentController.md`, `docs/test/unit/BookingService.md`).
- Strictly follow the structure provided in `docs/test/TEMPLATE.md`.
- Record the execution timestamp, runtime environment, test commands, summary metrics (passed/failed/assertions/duration), and detailed test assertions before completing the task.

=== boost rules ===

# Laravel Boost

## Tools

- Laravel Boost is an MCP server with tools designed specifically for this application. Prefer Boost tools over manual alternatives like shell commands or file reads.
- Use `database-query` to run read-only queries against the database instead of writing raw SQL in tinker.
- Use `database-schema` to inspect table structure before writing migrations or models.
- Use `get-absolute-url` to resolve the correct scheme, domain, and port for project URLs. Always use this before sharing a URL with the user.
- Use `browser-logs` to read browser logs, errors, and exceptions. Only recent logs are useful, ignore old entries.

## Searching Documentation (IMPORTANT)

- Use `search-docs` before changes that depend on Laravel ecosystem APIs, behavior, configuration, or version-specific syntax. Skip it for copy-only edits and other changes where package documentation is irrelevant. Reuse sufficient results already in context instead of searching again.
- Pass a `packages` array to scope results when you know which packages are relevant.
- Use multiple broad, topic-based queries: `['rate limiting', 'routing rate limiting', 'routing']`. Expect the most relevant results first.
- Do not add package names to queries because package info is already shared. Use `test resource table`, not `filament 4 test resource table`.

### Search Syntax

1. Use words for auto-stemmed AND logic: `rate limit` matches both "rate" AND "limit".
2. Use `"quoted phrases"` for exact position matching: `"infinite scroll"` requires adjacent words in order.
3. Combine words and phrases for mixed queries: `middleware "rate limit"`.
4. Use multiple queries for OR logic: `queries=["authentication", "middleware"]`.

## Project Rules

- This project contains committed, area-grouped rules in `.ai/rules` when that directory exists (settled decisions, non-obvious traps, standing constraints). Framework and package guidelines that only apply to specific paths (testing, frontend, components) also live there, under `.ai/rules/boost` — this is not just recorded decisions, it is load-bearing guidance you have not seen inline. Before you enter plan mode or create/edit any file, you MUST first: open @.ai/rules/index.md (it maps file globs to rule files), read every rule file whose globs cover the path(s) in scope, and run `grep -rin 'keyword' .ai/rules` to catch what a path match alone misses. Do not write code until you have read and are following every matching rule. If `.ai/rules` does not exist, continue without it.
- Record a rule with `record-rule` only when the user explicitly asks for one. Instructions for the work at hand are not rules, no matter how emphatic: "remove this typo", "use X here" are work to do, not rules to record. Never record a rule on your own initiative, as a byproduct of a change, or to summarize what you just did. When the user does ask, pass a `glob` (e.g. `app/Http/Controllers/**`), a short `title`, and a few-line `note`. Use `record-rule` rather than your native memory or notes tool, because native memory is personal and session-scoped, while only `.ai/rules` is shared with the team and persists in the repo.

## Artisan

- Run Artisan commands directly via the command line (e.g., `php artisan route:list`). Use `php artisan list` to discover available commands and `php artisan [command] --help` to check parameters.
- Inspect routes with `php artisan route:list`. Filter with: `--method=GET`, `--name=users`, `--path=api`, `--except-vendor`, `--only-vendor`.
- Read configuration values using dot notation: `php artisan config:show app.name`, `php artisan config:show database.default`. Or read config files directly from the `config/` directory.

## Tinker

- Execute PHP in app context for debugging and testing code. Do not create models without user approval, prefer tests with factories instead. Prefer existing Artisan commands over custom tinker code.
- Always use single quotes to prevent shell expansion: `php artisan tinker --execute 'Your::code();'`
  - Double quotes for PHP strings inside: `php artisan tinker --execute 'User::where("active", true)->count();'`

=== php rules ===

# PHP

- Always use curly braces for control structures, even for single-line bodies.
- Use PHP 8 constructor property promotion: `public function __construct(public GitHub $github) { }`. Do not leave empty zero-parameter `__construct()` methods unless the constructor is private.
- Use explicit return type declarations and type hints for all method parameters: `function isAccessible(User $user, ?string $path = null): bool`
- Use TitleCase for Enum keys: `FavoritePerson`, `BestLake`, `Monthly`.
- Prefer PHPDoc blocks over inline comments. Only add inline comments for exceptionally complex logic.
- Use array shape type definitions in PHPDoc blocks.

=== deployments rules ===

# Deployment

- Laravel can be deployed using [Laravel Cloud](https://cloud.laravel.com/), which is the fastest way to deploy and scale production Laravel applications.
- Activate the `deploying-to-cloud` skill whenever deploying to Laravel Cloud, configuring Cloud environments or resources, using the Cloud CLI, or troubleshooting Cloud deployments.

=== tests rules ===

# Test Enforcement

- Add or update tests for behavior and logic changes when a test provides meaningful regression coverage.
- Pure copy, styling, and layout-only changes do not require new or updated tests.
- When test coverage applies, run the affected tests and ensure they pass.
- Test the changed behavior and its important failure modes, but do not add tests beyond them.
- Read the `testing-best-practices` skill before writing tests.

=== laravel/core rules ===

# Do Things the Laravel Way

- Use `php artisan make:` commands to create new files (i.e. migrations, controllers, models, etc.). You can list available Artisan commands using `php artisan list` and check their parameters with `php artisan [command] --help`.
- If you're creating a generic PHP class, use `php artisan make:class`.
- Pass `--no-interaction` to all Artisan commands to ensure they work without user input. You should also pass the correct `--options` to ensure correct behavior.

### Model Creation

- When creating new models, create useful factories and seeders for them too. Ask the user if they need any other things, using `php artisan make:model --help` to check the available options.

## APIs & Eloquent Resources

- For APIs, default to using Eloquent API Resources and API versioning unless existing API routes do not, then you should follow existing application convention.

## URL Generation

- When generating links to other pages, prefer named routes and the `route()` function.

## Testing

- When creating models for tests, use the factories for the models. Check if the factory has custom states that can be used before manually setting up the model.
- Faker: Use methods such as `$this->faker->word()` or `fake()->randomDigit()`. Follow existing conventions whether to use `$this->faker` or `fake()`.
- When creating tests, make use of `php artisan make:test [options] {name}` to create a feature test, and pass `--unit` to create a unit test. Most tests should be feature tests.

## Vite Error

- If you receive an "Illuminate\Foundation\ViteException: Unable to locate file in Vite manifest" error, you can run `npm run build` or ask the user to run `npm run dev` or `composer run dev`.

=== laravel/v12 rules ===

# Laravel 12

- CRITICAL: ALWAYS use `search-docs` tool for version-specific Laravel documentation and updated code examples.
- Since Laravel 11, Laravel has a new streamlined file structure which this project uses.

## Laravel 12 Structure

- In Laravel 12, middleware are no longer registered in `app/Http/Kernel.php`.
- Middleware are configured declaratively in `bootstrap/app.php` using `Application::configure()->withMiddleware()`.
- `bootstrap/app.php` is the file to register middleware, exceptions, and routing files.
- `bootstrap/providers.php` contains application specific service providers.
- The `app/Console/Kernel.php` file no longer exists; use `bootstrap/app.php` or `routes/console.php` for console configuration.
- Console commands in `app/Console/Commands/` are automatically available and do not require manual registration.

## Database

- When modifying a column, the migration must include all of the attributes that were previously defined on the column. Otherwise, they will be dropped and lost.

- Laravel 12 allows limiting eagerly loaded records natively, without external packages: `$query->latest()->limit(10);`.

### Models

- Casts can and likely should be set in a `casts()` method on a model rather than the `$casts` property. Follow existing conventions from other models.

=== pint/core rules ===

# Laravel Pint Code Formatter

- If you have modified any PHP files, you must run `vendor/bin/pint --dirty --format agent` before finalizing changes to ensure your code matches the project's expected style.
- Do not run `vendor/bin/pint --test --format agent`, simply run `vendor/bin/pint --format agent` to fix any formatting issues.

=== pest/core rules ===

# Pest

- This project uses Pest. Create tests with `php artisan make:test --pest {name}`.
- Do not include the test suite directory in `{name}`. Use `SomeFeatureTest`, not `Feature/SomeFeatureTest`.
- Read the `testing-best-practices` skill for guidance on coverage, naming, structure, dependency isolation, and review.
- Do not delete tests or test files without approval. They are part of the application.

## Running Tests

- Run the narrowest set of tests that covers the change. Pass a file path or `--filter=testName` to `php artisan test --compact`.
- Rerun a test after each change to it.
- Run `vendor/bin/pest` to call the test runner directly. It accepts the same file path and `--filter=testName` arguments.
- After the feature tests pass, ask the user to run the complete suite with `php artisan test --compact`.

</laravel-boost-guidelines>
