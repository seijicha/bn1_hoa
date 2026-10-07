# Backend Folder Boundaries & Request Architecture

## 1. Form Request Organization (`app/Http/Requests/`)

- **Strict No-Flat-Request Dumps:**
  - **DO NOT** place Form Request classes directly in flat root directories like `app/Http/Requests/` or `app/Http/Requests/Api/`.
  - Every Form Request MUST be grouped within a dedicated feature subfolder matching its functional domain or controller feature (e.g., `User/`, `Auth/`, `Advisory/`, `Booking/`, `Payment/`).

- **Directory Structure & Namespacing Conventions:**
  - **API Form Requests (`app/Http/Requests/Api/<Feature>/`):**
    - Namespace: `App\Http\Requests\Api\<Feature>`
    - Examples:
      - `app/Http/Requests/Api/User/StoreUserRequest.php` (`App\Http\Requests\Api\User\StoreUserRequest`)
      - `app/Http/Requests/Api/User/UpdateUserRequest.php` (`App\Http\Requests\Api\User\UpdateUserRequest`)
      - `app/Http/Requests/Api/User/ResetUserPasswordRequest.php` (`App\Http\Requests\Api\User\ResetUserPasswordRequest`)
      - `app/Http/Requests/Api/Auth/AdminLoginRequest.php` (`App\Http\Requests\Api\Auth\AdminLoginRequest`)
  - **Web / Portal Form Requests (`app/Http/Requests/<Feature>/`):**
    - Namespace: `App\Http\Requests\<Feature>`
    - Examples:
      - `app/Http/Requests/Auth/ResidentLoginRequest.php` (`App\Http\Requests\Auth\ResidentLoginRequest`)
      - `app/Http/Requests/Auth/ResidentRegisterRequest.php` (`App\Http\Requests\Auth\ResidentRegisterRequest`)

- **1:1 Feature & Controller Alignment:**
  - Form Requests belonging to a specific controller/domain (e.g., `UserController`, `AdminAuthController`, `ResidentAuthController`) must be organized within their respective feature folder.

## 2. Controller Boundaries (`app/Http/Controllers/`)

- **Domain Separation:**
  - Public & web routes: `app/Http/Controllers/` or dedicated feature controllers.
  - Administrative & API management endpoints: `app/Http/Controllers/Api/`.
- **Validation Offloading:**
  - All form submissions, mutations, and authentication requests must offload validation rules, authorization checks, and custom messages to dedicated Form Request classes rather than inline controller validation arrays.
