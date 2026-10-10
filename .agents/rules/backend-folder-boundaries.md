# Backend Architecture, Folder Boundaries & Code Splitting

## 1. Single Responsibility & Strict Code Splitting Principle

Controllers must **NEVER** serve as catch-all dump files for backend logic. Every backend concern must be strictly split into its dedicated layer:

```
[ HTTP Request ]
       │
       ▼
1. Form Request (`app/Http/Requests/`)        ──► Validation, Authorization & Input Rules
       │
       ▼
2. Controller (`app/Http/Controllers/`)       ──► Thin HTTP Traffic Director (Coordinator)
       │
       ▼
3. Domain Service (`app/Services/`)            ──► Business Logic, DB Transactions & State
       │                                            │
       │                                            ├──► AuditLogger (State Telemetry)
       ▼                                            └──► Notifications / External APIs
4. Eloquent Model (`app/Models/`)             ──► Schema, Relationships, Casts & Scopes
       │
       ▼
5. Eloquent Resource (`app/Http/Resources/`)   ──► JSON Transformation & API Contracts
       │
       ▼
[ HTTP Response / View ]
```

---

## 2. Layer Responsibilities & Strict Boundaries

### A. Controller Layer (`app/Http/Controllers/`) — Thin HTTP Orchestrators Only
- **Role:** Pure traffic coordinators. They receive incoming HTTP requests, delegate validation to Form Requests, invoke Domain Services for business operations, and return HTTP responses (Blade view or JSON).
- **STRICT PROHIBITIONS (DO NOT DUMP IN CONTROLLERS):**
  - **NO inline validation arrays:** NEVER call `$request->validate([...])` inside a controller method.
  - **NO direct business logic:** No calculations, multi-step domain workflows, or business condition checks.
  - **NO direct transaction handling:** No `DB::transaction(...)` blocks dumped inside controller actions; wrap these inside Domain Services.
  - **NO direct multi-model mutations:** Do not instantiate, update, or delete multiple related models directly in the controller.
  - **NO manual JSON formatting:** Do not return ad-hoc associative arrays for API JSON data; use Eloquent API Resources.

### B. Form Request Layer (`app/Http/Requests/`) — Dedicated Validation & Authorization
- **Role:** Offloads all input validation rules, custom validation messages, authorization checks (`authorize()`), and sanitized input extraction (`$request->validated()`).
- **Organization & Namespacing:**
  - **Strict No-Flat-Request Dumps:** Form Requests MUST be organized in dedicated feature subfolders matching their domain:
    - API Requests: `app/Http/Requests/Api/<Feature>/` (e.g. `App\Http\Requests\Api\User\StoreUserRequest`)
    - Web / Portal Requests: `app/Http/Requests/<Feature>/` (e.g. `App\Http\Requests\Auth\ResidentLoginRequest`)
- **Prohibitions:** Never execute database mutations, business calculations, or notifications inside Form Requests.

### C. Domain Service Layer (`app/Services/`) — Encapsulated Business Logic & Transactions
- **Role:** Encapsulates core domain business logic, multi-model orchestrations, database transactions, state transitions, external service integrations (e.g. SMS gateway), and audit logging.
- **Organization:**
  - Placed in `app/Services/` or feature folders `app/Services/<Feature>/` (e.g. `AuditLogger`, `UserService`, `RoleService`, `FacilityService`).
  - Accept strongly-typed primitive parameters, validated arrays, or DTOs.
  - Return Eloquent models, collections, or typed action results.
  - Trigger `AuditLogger::log()` or `AuditLogger::auth()` to record state differences and audit trails.

### D. Eloquent API Resource Layer (`app/Http/Resources/`) — Response Transformation
- **Role:** Transforms Eloquent models and query collections into standardized, secure JSON response payloads.
- **Organization:**
  - API Resources reside in `app/Http/Resources/Api/<Feature>/` or `app/Http/Resources/<Feature>/`.
  - Format dates, filter out hidden/sensitive attributes, compute virtual attributes, and guarantee consistent response shapes.
  - Controllers returning API JSON must return API Resources (e.g. `return new UserResource($user);` or `UserResource::collection($users);`).

### E. Eloquent Model Layer (`app/Models/`) — Data Integrity & Schema Mapping
- **Role:** Maps database tables to PHP objects, defines model relationships (`hasMany`, `belongsTo`, `belongsToMany`), attribute casts (`casts()`), mutators/accessors, and reusable query scopes (`scopeActive()`).
- **Prohibitions:** Do not dump complex multi-model business workflows or dispatch HTTP requests inside models.

---

## 3. Controller Method Anatomy Standard

Every controller method MUST follow this concise pattern:

```php
// Example: Thin API Controller Action
public function store(StoreUserRequest $request, UserService $userService): JsonResponse
{
    $user = $userService->create($request->validated());

    return (new UserResource($user))
        ->response()
        ->setStatusCode(Response::HTTP_CREATED);
}

// Example: Thin Web Controller Action
public function index(Request $request, UserService $userService): View
{
    $data = $userService->getManagementViewData($request->query());

    return view('features.users.index', $data);
}
```
