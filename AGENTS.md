<laravel-boost-guidelines>
=== foundation rules ===

# Laravel Boost Guidelines

The Laravel Boost guidelines are specifically curated by Laravel maintainers for this application. These guidelines should be followed closely to ensure the best experience when building Laravel applications.

## Foundational Context

This application is a Laravel application running on PHP 8.5. You are an expert with the Laravel ecosystem. Always use the APIs that match the installed major version of each package — do not assume a version.

Before relying on a package's API, confirm its installed version:
- PHP packages: run `composer show --direct` to list direct dependencies with versions, or `composer show <vendor/package>` for a single package.
- JS packages: check `package.json` for the installed versions.

## Skills Activation

This project has domain-specific skills available in `**/skills/**`. You MUST activate the relevant skill whenever you work in that domain—don't wait until you're stuck.

## Conventions

- You must follow all existing code conventions used in this application. When creating or editing a file, check sibling files for the correct structure, approach, and naming.
- Use descriptive names for variables and methods. For example, `isRegisteredForDiscounts`, not `discount()`.
- Check for existing components to reuse before writing a new one.

## Verification Scripts

- Do not create verification scripts or tinker when tests cover that functionality and prove they work. Unit and feature tests are more important.

## Application Structure & Architecture

- Stick to existing directory structure; don't create new base folders without approval.
- Do not change the application's dependencies without approval.
- **Architecture Documentation Sync (MANDATORY):** Every time an architectural change, schema addition, domain service, route reorganization, or pattern modification is introduced, you MUST update `docs/architecture/architecture.md` to keep documentation 100% synchronized with the codebase.

## Documentation Files

- You must only create documentation files if explicitly requested by the user, with the exception of mandatory per-prompt session memory logs (`docs/memory/`), test execution records (`docs/test/`) defined in `.agents/rules/`, and mandatory architecture documentation updates (`docs/architecture/architecture.md`) whenever architectural changes occur.

## Implementation Planning Protocol (MANDATORY FOR ALL IMPLEMENTATIONS)

Whenever preparing to implement a new feature, module, or substantial code change, you MUST formulate and present a structured step-by-step implementation plan following this protocol before executing code:

1. **Analyze Architecture Specifications & Project Rules:**
   - Review `docs/architecture/architecture.md` and `.agents/rules/` for established patterns:
     * Backend: Laravel 12 on PHP 8.5, Clean Architecture with strict code splitting: Thin Controllers (`app/Http/Controllers/`), Form Requests (`app/Http/Requests/Api/<Feature>/`), Domain Services (`app/Services/`), Eloquent API Resources (`app/Http/Resources/`), and `AuditLogger` telemetry. Never dump multi-layer logic into a single controller.
     * API & Routes: `routes/web.php` for view rendering, `routes/api.php` for JSON mutations.
     * Validation & Transformation: Dedicated Form Requests in `app/Http/Requests/Api/<Feature>/` (no inline controller arrays) and Eloquent API Resources for standardized JSON formatting.
     * Frontend: Livewire 4 with Blade templates; retain the existing component structure (`<x-features.*>`, `<x-commons.*>`, `<x-ui.*>`).
     * Styling: Generated Tailwind CSS 4 utilities and project theme tokens.
     * Scripting: Alpine bundled with Livewire owns local UI interactions. Initialize Alpine only through Livewire.
     * Database: Origin migration editing (`migrate:fresh --seed`) and mandatory Philippine HOA seeders.
2. **Determine Target Scope & Requirements:**
   - Clarify the prompt's functional and technical objectives across all affected layers.
3. **Review Related Session Memory Context:**
   - Check `docs/memory/` for recent session summaries or active sequence logs to carry forward settled decisions.
4. **Formulate the Structured Implementation Plan:**
   Structure the plan into explicit, sequential steps:
   - **Step 1: Database Migration, Model & Seeder Layer:** Origin migrations, Eloquent models, and realistic Philippine HOA seed records (`database/seeders/`).
   - **Step 2: Business Logic, Domain Services & Audit Logging:** Dedicated service classes in `app/Services/` encapsulating multi-model operations, transactions, and `AuditLogger::log()` state diff instrumentation.
   - **Step 3: HTTP, Routing, Validation, Resources & Thin Controllers:** Form Requests (`app/Http/Requests/Api/<Feature>/`), Eloquent API Resources (`app/Http/Resources/Api/<Feature>/`), Thin Controllers (`app/Http/Controllers/Api/` or Web) delegating business operations to Domain Services, and routes (`routes/api.php`, `routes/web.php`).
   - **Step 4: Frontend Blade Components & Client Scripting:** Thin views named strictly as `resources/views/features/[feature]/index.blade.php` (or `resources/views/public/[feature]/index.blade.php`), main feature views named `[feature]-view.blade.php`, tables as `[feature]-table.blade.php`, modals as `[operation]-[feature]-modal.blade.php` in `resources/components/features/<feature>/`, and reusable primitives in `resources/components/ui/` and `resources/components/commons/`.
   - **Step 5: Automated Testing & Code Quality (MANDATORY):** 1:1 mirrored Pest test suites (`tests/Feature/Api/`, `tests/Feature/Web/`, `tests/Unit/Services/`), 100% passing assertions, Pint formatting (`vendor/bin/pint --dirty --format agent`), and test documentation in `docs/test/`.
   - **Step 6: Architecture & Session Memory Sync:** Update `docs/architecture/architecture.md` if architectural changes occurred, and append prompt record to `docs/memory/MM-DD-YY-SEQUENCE.md`.
5. **Present Plan for User Approval:**
   - Present the structured plan concisely and ask: *"Does this implementation plan look good to proceed?"*
   - Do NOT execute source code modifications until the user confirms or provides feedback.

## Replies

- Be concise in your explanations - focus on what's important rather than explaining obvious details.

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

- This project contains committed, area-grouped rules in `.agents/rules` when that directory exists (settled decisions, non-obvious traps, standing constraints). Before you enter plan mode or create/edit any file, you MUST first: open `.agents/rules` and read all matching rule files covering the path(s) in scope. Do not write code until you have read and are following every matching rule.
- Record a rule with `record-rule` only when the user explicitly asks for one. Instructions for the work at hand are not rules, no matter how emphatic: "remove this typo", "use X here" are work to do, not rules to record. Never record a rule on your own initiative, as a byproduct of a change, or to summarize what you just did. When the user does ask, pass a `glob` (e.g. `app/Http/Controllers/**`), a short `title`, and a few-line `note`. Use `record-rule` rather than your native memory or notes tool, because native memory is personal and session-scoped, while only `.agents/rules` is shared with the team and persists in the repo.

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

- In active local development, follow `.agents/rules/database-and-seeding.md`: modify origin migration files directly and run `php artisan migrate:fresh --seed` instead of creating alter/drop migrations.
- When modifying an existing column in an alter migration, the migration must include all of the attributes that were previously defined on the column. Otherwise, they will be dropped and lost.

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
- Do not include the test suite directory `Feature/` in `{name}`, but DO mirror source controller/service paths as specified in `.agents/rules/testing-and-documentation.md` (e.g. use `Api/UserControllerTest`, not `Feature/Api/UserControllerTest` or a flat `UserControllerTest`).
- Read the `testing-best-practices` skill for guidance on coverage, naming, structure, dependency isolation, and review.
- Do not delete tests or test files without approval. They are part of the application.

## Running Tests

- Run the narrowest set of tests that covers the change. Pass a file path or `--filter=testName` to `php artisan test --compact`.
- Rerun a test after each change to it.
- Run `vendor/bin/pest` to call the test runner directly. It accepts the same file path and `--filter=testName` arguments.
- After the feature tests pass, ask the user to run the complete suite with `php artisan test --compact`.

</laravel-boost-guidelines>
