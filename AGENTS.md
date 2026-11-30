# AGENTS.md — Project Technical Context

> Central, permanent source of truth for the **Ecommerce** Laravel administrative application.
> This document is intended for developers (including **Axel**) and AI coding agents such as
> **OpenAI Codex**, **OpenCode**, and any other AGENTS.md-compatible agent.
>
> Read this entire file before changing code. Keep it updated as part of every implementation task.

---

## 1. PROJECT OVERVIEW

- **Project name:** Ecommerce (Laravel administrative panel). The application display name comes from `config('app.name')`, which reads `APP_NAME` from `.env` (currently `Laravel`).
- **Repository root:** `C:\laragon\www\ecommerce`
- **Purpose:** Provide the administrative back office for an ecommerce business. It establishes the visual shell (INSPINIA Admin) and a modular MVC foundation for five business areas: Dashboard, Inventory, Customers, Pricing, and Sales Reports.
- **Current development status:** Architectural foundation / scaffolding phase. All five modules render real, styled pages through a shared layout, but they contain **no business logic, no database persistence, and no real data**. Forms and tables are presentational skeletons prepared for future implementation. See Section 5 for the precise implemented vs. pending breakdown.
- **Main technologies:** Laravel 11 (PHP 8.3), Blade templating, Eloquent ORM, SQLite, Bootstrap 4.1 via INSPINIA Admin 2.9.2.
- **Frontend architecture:** Server-rendered Blade views. The administrative UI is built on the INSPINIA Admin template (Bootstrap 4.1) delivered as static assets under `public/assets/inspinia/`. **No** React, Vue, Angular, or other JS framework is used for the admin UI. A default Laravel Vite + Tailwind scaffold exists in the repository but is only referenced by the unused `welcome.blade.php` (see Section 2).
- **Backend architecture:** Classic Laravel MVC. `routes/web.php` maps URLs to thin controllers; controllers return Blade views; models are Eloquent classes. No service/repository layers exist yet.
- **Database technology:** SQLite (file database at `database/database.sqlite`). Only Laravel's default framework tables exist. No ecommerce tables exist yet.
- **Main template and design system:** INSPINIA Admin 2.9.2, Bootstrap 4.1, Font Awesome 4.7 icon set.

**How the pieces interact:** A browser request hits a route in `routes/web.php`, which invokes a controller `index()` method. The controller returns a Blade view found under `resources/views/<module>/index.blade.php`. That view `@extends('layouts.admin')`, which composes the shared sidebar (`partials/admin/sidebar.blade.php`) and top navbar (`partials/admin/navbar.blade.php`), injects CSS/JS via `asset()`, and renders the page content from `@yield('content')`. Models exist as Eloquent classes but are not yet queried.

**Repository state note:** At the time of writing, the working tree contains the INSPINIA integration and this documentation as **uncommitted changes** (`git status` shows them as modified/untracked). No commit has been made by the documentation task. The original template archive lives under `plantilla/` and is not required at runtime.

---

## 2. TECHNOLOGY STACK

> Only technologies actually present in the repository are listed. Versions were verified against the installed environment (`php artisan --version`, `php -v`, `composer.json`, `package.json`, `database/database.sqlite`).

### Backend
- **PHP 8.3.25** — Runtime language. Required constraint in `composer.json`: `^8.2`.
- **Laravel Framework 11.57.2** — Application framework (routing, HTTP, Blade, Eloquent, testing). Constraint: `^11.31`.
- **Eloquent ORM** — Laravel's built-in ActiveRecord ORM (part of the framework). Used by `app/Models/*`.
- **Laravel Tinker `^2.9`** — REPL for ad-hoc inspection (dev dependency of the framework install).
- **Blade** — Laravel's server-side templating engine. All admin views use Blade.

### Data
- **SQLite 3.40.0** — Database engine. Connection name `sqlite`; database file `database/database.sqlite`.

### Frontend (administrative UI)
- **INSPINIA Admin 2.9.2** — Admin theme providing layout, components, and plugins (static HTML/CSS/JS).
- **Bootstrap 4.1** — CSS/JS framework bundled with INSPINIA (`public/assets/inspinia/css/bootstrap.min.css`, `js/bootstrap.js`). Compatibility must be preserved; do **not** upgrade to Bootstrap 5.
- **Font Awesome 4.7** — Icon set (`public/assets/inspinia/font-awesome/`).
- **jQuery 3.1.1** — Required by INSPINIA and its plugins (`js/jquery-3.1.1.min.js`).
- **Popper.js** — Positioning engine required by Bootstrap 4.1 (`js/popper.min.js`).
- **INSPINIA JS + plugins** — `js/inspinia.js`, `metisMenu` (sidebar menu), `slimScroll` (scrollbars), `pace` (page load progress). Additional plugins are available under `public/assets/inspinia/js/plugins/` but are not loaded globally.

### Frontend tooling present but NOT used by the admin UI
- **Vite 6 / laravel-vite-plugin** (`vite.config.js`), **Tailwind CSS 3** (`tailwind.config.js`, `postcss.config.js`), **axios**, **concurrently** — These are part of the default Laravel 11 skeleton. They are **only** referenced by `resources/views/welcome.blade.php` (the unused default welcome page via `@vite(...)`). The administrative layout does **not** use Vite or Tailwind. `node_modules/` is currently absent.
  - Do not wire the admin UI into Vite/Tailwind unless explicitly requested; the established convention is static INSPINIA assets via `asset()`.

### Development environment
- **OS:** Windows (Laragon local stack).
- **Node.js:** v24.20.0 available on PATH (not required to run the admin UI).
- **Tests:** PHPUnit 11 (via `php artisan test`).
- **Code style:** Laravel Pint (dev dependency).

---

## 3. PROJECT DIRECTORY STRUCTURE

> Synchronized with the actual repository. Only relevant application paths are shown.

```text
ecommerce/
├── AGENTS.md                         # This file (project technical context)
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── Controller.php        # Base abstract controller
│   │       ├── DashboardController.php
│   │       ├── InventoryController.php
│   │       ├── CustomerController.php
│   │       ├── PricingController.php
│   │       └── SalesReportController.php
│   ├── Models/
│   │   ├── User.php                  # Default Laravel authenticatable model (users table)
│   │   ├── Dashboard.php             # Stub model (no table)
│   │   ├── Inventory.php             # Stub model (no table)
│   │   ├── Customer.php              # Stub model (no table)
│   │   ├── Pricing.php               # Stub model (no table)
│   │   └── SalesReport.php           # Stub model (no table)
│   └── Providers/
│       └── AppServiceProvider.php    # Default service provider
├── bootstrap/
│   └── app.php                       # Application bootstrap (routing, middleware, exceptions)
├── config/                           # Standard Laravel configuration
├── database/
│   ├── database.sqlite               # SQLite database file (git-ignored by default? see note)
│   ├── factories/
│   │   └── UserFactory.php
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 0001_01_01_000001_create_cache_table.php
│   │   └── 0001_01_01_000002_create_jobs_table.php
│   └── seeders/
│       └── DatabaseSeeder.php
├── public/
│   └── assets/
│       └── inspinia/                 # Integrated INSPINIA static assets (runtime)
│           ├── css/                  # bootstrap.min.css, style.css, animate.css, patterns/, plugins/
│           ├── font-awesome/         # Icon font CSS + fonts
│           ├── fonts/                # Glyphicons fonts
│           ├── img/                  # Theme images (profile_small.jpg, etc.)
│           └── js/                   # jquery, popper, bootstrap, inspinia.js, plugins/, demo/
├── resources/
│   ├── css/app.css                   # Default Vite entry (not used by admin)
│   ├── js/{app.js, bootstrap.js}     # Default Vite entry (not used by admin)
│   └── views/
│       ├── layouts/
│       │   └── admin.blade.php       # Shared administrative layout
│       ├── partials/
│       │   └── admin/
│       │       ├── sidebar.blade.php # Shared sidebar navigation
│       │       └── navbar.blade.php  # Shared top navbar
│       ├── dashboard/index.blade.php
│       ├── inventory/index.blade.php
│       ├── customers/index.blade.php
│       ├── pricing/index.blade.php
│       ├── sales-reports/index.blade.php
│       └── welcome.blade.php         # Default Laravel welcome page (unused; root redirects)
├── routes/
│   ├── web.php                       # All application web routes
│   └── console.php                   # Console routes
├── tests/
│   ├── TestCase.php
│   ├── Feature/
│   │   ├── ExampleTest.php           # Asserts `/` redirects to `/dashboard`
│   │   └── AdminModulesTest.php      # Module routes, layout, sidebar, models
│   └── Unit/ExampleTest.php
├── plantilla/
│   └── inspiniaadmin-292/...         # Original INSPINIA template archive (dev reference, not runtime)
├── composer.json
├── package.json
├── vite.config.js
├── tailwind.config.js
├── postcss.config.js
├── phpunit.xml
└── .env                              # Local environment (tracked? NO — git-ignored)
```

**Directory purposes:**
- `app/Http/Controllers/` — HTTP request handlers (one controller per module).
- `app/Models/` — Eloquent models (business data classes).
- `routes/web.php` — Web route definitions; the single source of URLs.
- `resources/views/layouts/` — Reusable page layouts.
- `resources/views/partials/` — Reusable view fragments (sidebar, navbar).
- `resources/views/<module>/` — One folder per module holding its Blade views.
- `public/assets/inspinia/` — Static theme assets served directly by the web server.
- `database/` — Migrations, seeders, factories, and the SQLite file.
- `tests/` — PHPUnit feature and unit tests.
- `plantilla/` — Original template download used as design reference. Runtime does **not** read from it.

**Note on `.gitignore`:** `.env` is ignored (never commit secrets). `database/database.sqlite` is not explicitly listed in `.gitignore` in this repository, so treat it carefully and do not commit local data. The original template (`plantilla/`) and the integrated theme assets (`public/assets/inspinia/`) are intentionally ignored and kept local only. `AGENTS.md` and `docs/ARCHITECTURE.md` are **not** ignored and must always be tracked.

---

## 4. APPLICATION ARCHITECTURE

The application follows Laravel's standard MVC pattern with an emphasis on a shared Blade layout.

### Layer responsibilities
- **Routing (`routes/web.php`):** Declares every application URL and binds it to a controller method and a named route. The root `/` is a redirect to `/dashboard`.
- **Controllers (`app/Http/Controllers/`):** Thin handlers. Each module controller exposes a single `index(): View` that returns its Blade view via `view('<module>.index')`. No data queries, validation, or business logic exist yet.
- **Views (`resources/views/`):** Blade templates responsible for presentation only. Module views `@extends('layouts.admin')` and fill `@section('title')` and `@section('content')`.
- **Models (`app/Models/`):** Eloquent classes. `User` is the framework default tied to the `users` table. The five module models are **architectural stubs** with no table or relationship (see Section 8).
- **Layout & partials (`resources/views/layouts/`, `resources/views/partials/`):** `layouts.admin` is the single reusable administrative shell. It `@include`s the sidebar and navbar partials so navigation is defined once and shared by every module.

### Request flow
1. Browser requests a URL (e.g. `/inventory`).
2. `routes/web.php` matches it to `InventoryController@index` (named `inventory.index`).
3. The controller returns the view `inventory.index`.
4. `inventory/index.blade.php` extends `layouts.admin`.
5. `layouts.admin` renders the `<head>` (CSS via `asset()`), sidebar partial, navbar partial, the module `@yield('content')`, footer, and scripts (via `asset()` and `@stack('scripts')`).
6. The response is plain HTML with static assets served from `public/assets/inspinia/`.

### Asset loading
- Global CSS and JS are declared once in `layouts/admin.blade.php` using `{{ asset('assets/inspinia/...') }}`.
- Page-specific CSS/JS should be pushed from a view using Blade stacks:
  - `@push('styles') ... @endpush` (rendered at `@stack('styles')` in `<head>`).
  - `@push('scripts') ... @endpush` (rendered at `@stack('scripts')` before `</body>`).
- Never re-declare globally loaded dependencies (jQuery, Bootstrap, etc.) inside a view.

### Shared components
- Sidebar and navbar live only in `resources/views/partials/admin/`. Do not copy their markup into module views.
- The active sidebar item is derived with `request()->routeIs('<route-name>')` inside the sidebar partial.

---

## 5. MODULE DOCUMENTATION

> Status legend: **Implemented = present and working. Placeholder = presentational only, no data/business logic.**

### 5.1 Dashboard

1. **Module name:** Dashboard
2. **Purpose:** Main administrative landing page and KPI overview scaffold.
3. **Route (URL):** `/dashboard`
4. **Route name:** `dashboard`
5. **Controller:** `App\Http\Controllers\DashboardController@index`
6. **Model:** `App\Models\Dashboard` (stub, no table)
7. **Main Blade view:** `resources/views/dashboard/index.blade.php`
8. **Current implementation status:** **Placeholder.** Renders a styled dashboard shell.
9. **Existing functionality:** Shared layout with KPI cards (values shown as em-dash placeholders), a sales-evolution chart placeholder, a category-distribution chart placeholder, and a "Recent transactions" table with an empty state. An informational alert states data will appear once sources are connected.
10. **Pending functionality:** Sales summary, revenue indicators, customer/inventory totals, recent transactions, charts, and KPI calculations bound to real data.
11. **Relevant dependencies:** `layouts.admin`, sidebar/navbar partials, INSPINIA CSS/JS. No database.

### 5.2 Inventory Management

1. **Module name:** Inventory Management (Control de inventario)
2. **Purpose:** Inventory/product administration interface scaffold.
3. **Route (URL):** `/inventory`
4. **Route name:** `inventory.index`
5. **Controller:** `App\Http\Controllers\InventoryController@index`
6. **Model:** `App\Models\Inventory` (stub, no table)
7. **Main Blade view:** `resources/views/inventory/index.blade.php`
8. **Current implementation status:** **Placeholder.**
9. **Existing functionality:** Summary cards (total products, low stock, out of stock, categories — all placeholders), a search form (GET to `inventory.index` with `search` and `category` inputs), and a product table with columns Producto / Código-SKU / Categoría / Stock / Estado / Acciones and an empty state.
10. **Pending functionality:** Product CRUD, search filtering logic, categories, stock levels/status, inventory movements. Note: the GET form currently only reloads the page; the controller ignores query parameters.
11. **Relevant dependencies:** `layouts.admin`, INSPINIA. No database.

### 5.3 Customer Management

1. **Module name:** Customer Management (Gestión de clientes)
2. **Purpose:** Customer administration interface scaffold.
3. **Route (URL):** `/customers`
4. **Route name:** `customers.index`
5. **Controller:** `App\Http\Controllers\CustomerController@index`
6. **Model:** `App\Models\Customer` (stub, no table)
7. **Main Blade view:** `resources/views/customers/index.blade.php`
8. **Current implementation status:** **Placeholder.**
9. **Existing functionality:** Summary cards (total, active, registered this month — placeholders), a search form (GET `search`), a disabled "Nuevo cliente" button, and a customer table with columns Cliente / Identificación / Correo / Teléfono / Estado / Fecha de registro / Acciones and an empty state.
10. **Pending functionality:** Customer listing/search, identification and contact data, status, registration date, create/edit forms and persistence.
11. **Relevant dependencies:** `layouts.admin`, INSPINIA. No database.

### 5.4 Price Management

1. **Module name:** Price Management (Administración de precios)
2. **Purpose:** Price administration interface scaffold.
3. **Route (URL):** `/pricing`
4. **Route name:** `pricing.index`
5. **Controller:** `App\Http\Controllers\PricingController@index`
6. **Model:** `App\Models\Pricing` (stub, no table)
7. **Main Blade view:** `resources/views/pricing/index.blade.php`
8. **Current implementation status:** **Placeholder.**
9. **Existing functionality:** A search/filter form (GET `search`, `price_category`), a price table with columns Producto / Categoría de precio / Precio actual / Precio anterior / Última actualización / Acciones and an empty state, plus a "Historial de precios" placeholder panel.
10. **Pending functionality:** Price updates, price categories, price history, and any price calculations/persistence.
11. **Relevant dependencies:** `layouts.admin`, INSPINIA. No database.

### 5.5 Sales Reports

1. **Module name:** Sales Reports (Reportes de ventas)
2. **Purpose:** Sales reporting interface scaffold.
3. **Route (URL):** `/sales-reports`
4. **Route name:** `sales-reports.index`
5. **Controller:** `App\Http\Controllers\SalesReportController@index`
6. **Model:** `App\Models\SalesReport` (stub, no table)
7. **Main Blade view:** `resources/views/sales-reports/index.blade.php`
8. **Current implementation status:** **Placeholder.**
9. **Existing functionality:** A date-range filter form (GET `date_from`, `date_to`), a disabled "Exportar" button, summary cards (sales, revenue, average ticket — placeholders), a sales chart placeholder, and two empty report tables (by product and by customer).
10. **Pending functionality:** Sales summaries/history, date filtering logic, product- and customer-based reports, revenue indicators, charts, and export functionality.
11. **Relevant dependencies:** `layouts.admin`, INSPINIA. No database.

---

## 6. INSPINIA TEMPLATE INTEGRATION

- **Original template location (development reference):** `plantilla/inspiniaadmin-292/Bootstrap 4.1/HTML5_Full_Version/`
- **Integrated asset location (runtime):** `public/assets/inspinia/`
- **Bootstrap version:** **4.1** (bundled with INSPINIA). Do not upgrade to Bootstrap 5.
- **Template version:** INSPINIA Admin 2.9.2.

### Layout and partials
- **Main layout:** `resources/views/layouts/admin.blade.php` — the single administrative shell.
- **Sidebar partial:** `resources/views/partials/admin/sidebar.blade.php` — INSPINIA sidebar with the five menu items and active-state highlighting.
- **Navbar partial:** `resources/views/partials/admin/navbar.blade.php` — INSPINIA top navigation bar.

### Global CSS dependencies (loaded in `layouts/admin.blade.php`)
- `assets/inspinia/css/bootstrap.min.css`
- `assets/inspinia/font-awesome/css/font-awesome.css`
- `assets/inspinia/css/animate.css`
- `assets/inspinia/css/style.css`

### Global JavaScript dependencies (loaded in `layouts/admin.blade.php`)
- `assets/inspinia/js/jquery-3.1.1.min.js`
- `assets/inspinia/js/popper.min.js`
- `assets/inspinia/js/bootstrap.js`
- `assets/inspinia/js/plugins/metisMenu/jquery.metisMenu.js`
- `assets/inspinia/js/plugins/slimscroll/jquery.slimscroll.min.js`
- `assets/inspinia/js/inspinia.js`
- `assets/inspinia/js/plugins/pace/pace.min.js`

Each dependency above is loaded **exactly once** by the layout. Do not re-add any of them in individual views.

### Asset loading conventions
- Always reference theme assets with the Laravel helper: `{{ asset('assets/inspinia/...') }}`. Never hardcode absolute filesystem paths, Windows paths, or template-relative paths.
- Preserve the original INSPINIA folder organization under `public/assets/inspinia/` (CSS plugin assets reference sibling `images/`, `patterns/`, and `fonts/` directories by relative URL; moving files can break them).

### Blade integration strategy
- Module pages extend the layout and provide only their content:
  ```blade
  @extends('layouts.admin')

  @section('title', 'My Page Title')

  @section('content')
      <div class="wrapper wrapper-content animated fadeInRight">
          <!-- INSPINIA content here -->
      </div>
  @endsection
  ```
- Add **page-specific** CSS/JS without duplicating global dependencies:
  ```blade
  @push('styles')
      <link href="{{ asset('assets/inspinia/css/plugins/.../plugin.css') }}" rel="stylesheet">
  @endpush

  @push('scripts')
      <script src="{{ asset('assets/inspinia/js/plugins/.../plugin.js') }}"></script>
  @endpush
  ```
- To add a new administrative page: create a controller returning the view, a view extending `layouts.admin`, a named route in `routes/web.php`, and a menu entry in the sidebar partial (using `route()` and `request()->routeIs()`).

### UI language
The administrative UI text is written in **Spanish** (e.g. "Control de inventario"). Keep user-facing labels in Spanish for consistency. Code identifiers (classes, methods, variables, route names) remain in **English**.

---

## 7. ROUTING SYSTEM

> Source of truth: `routes/web.php`. Keep this table synchronized with that file.

| HTTP Method | URL | Route Name | Controller | Method | Purpose |
|---|---|---|---|---|---|
| ANY (redirect) | `/` | — | `Illuminate\Routing\RedirectController` (via `Route::redirect`) | — | Redirects `/` to `/dashboard`. This is the application entry point. |
| GET, HEAD | `/dashboard` | `dashboard` | `DashboardController` | `index` | Render the dashboard landing page. |
| GET, HEAD | `/inventory` | `inventory.index` | `InventoryController` | `index` | Render inventory management interface. |
| GET, HEAD | `/customers` | `customers.index` | `CustomerController` | `index` | Render customer management interface. |
| GET, HEAD | `/pricing` | `pricing.index` | `PricingController` | `index` | Render price administration interface. |
| GET, HEAD | `/sales-reports` | `sales-reports.index` | `SalesReportController` | `index` | Render sales reporting interface. |

**Framework routes (not defined by the app):**
- GET `/up` — Laravel health-check endpoint (configured in `bootstrap/app.php`).
- GET `/storage/{path}` — Local storage file route.

**Root behavior:** `Route::redirect('/', '/dashboard')` makes the dashboard the default landing page. Never reintroduce a direct `welcome` view route for `/`.

---

## 8. DATABASE ARCHITECTURE

> Verified against `config/database.php`, `.env`, `database/migrations/`, and a live `php artisan db:show`. Never document credentials, passwords, or keys.

- **Database engine:** SQLite 3.40.0.
- **Connection:** name `sqlite`; `DB_CONNECTION=sqlite`. Database file: `database/database.sqlite` (path resolved by `config/database.php` via `database_path('database.sqlite')`).
- **Framework defaults:** `SESSION_DRIVER=database`, `QUEUE_CONNECTION=database`, `CACHE_STORE=database`.

### Existing migrations (framework defaults only)
| Migration | Tables created |
|---|---|
| `0001_01_01_000000_create_users_table.php` | `users`, `password_reset_tokens`, `sessions` |
| `0001_01_01_000001_create_cache_table.php` | `cache`, `cache_locks` |
| `0001_01_01_000002_create_jobs_table.php` | `jobs`, `job_batches`, `failed_jobs` |

### Existing tables in the database (9 total, including `migrations`)
`users`, `password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `migrations`.

### Existing Eloquent models
- **`App\Models\User`** — Real model bound to the `users` table. Extends `Illuminate\Foundation\Auth\User`, uses `HasFactory` and `Notifiable`. Fillable: `name`, `email`, `password`. Hidden: `password`, `remember_token`.
- **`App\Models\Dashboard`, `Inventory`, `Customer`, `Pricing`, `SalesReport`** — **Architectural stubs only.** They extend `Illuminate\Database\Eloquent\Model` but deliberately define **no `$table`, no migrations, no columns, and no relationships**, because the corresponding ecommerce tables do not exist yet. Controllers do **not** query these models. Their docblocks state this explicitly.

### Implemented relationships
- None beyond what Laravel's default `User` model provides (none defined explicitly).

### Pending database design decisions
- The ecommerce domain schema is **not designed yet**: products/inventory, customers, prices/price history, and sales/transactions have no tables.
- Before implementing any module's functionality, design and confirm the schema, then create migrations and wire the models. Never invent fields or relationships that have not been agreed.

### Critical distinction
The presence of the five module models does **not** imply persisted data. They are placeholders for future domains. Any query against them without a created table will fail until migrations are added.

---

## 9. DEVELOPMENT CONVENTIONS AND RULES

All developers and AI agents must follow these rules.

### Architecture
- Preserve the existing Laravel 11 architecture; do not replace or reorganize it.
- Follow Laravel conventions (naming, directory layout, PSR-4 autoloading).
- Maintain strict MVC separation: routes → controllers → views → models.
- Use Blade for all server-side frontend rendering.
- Every administrative page must reuse `layouts.admin`; never build a standalone HTML page for an admin module.
- Do not duplicate the sidebar, navbar, layout, or any shared component. Shared markup belongs in `resources/views/partials/`.
- Keep controllers focused; move business logic to dedicated classes when it grows beyond simple orchestration.

### Routing and URLs
- Use **named routes** for every route.
- Use Laravel's `route()` helper in Blade and PHP instead of hardcoded application URLs.
- Keep `/` redirecting to `/dashboard`.
- Keep `routes/web.php` and Section 7 of this document synchronized.

### Assets and frontend
- Use Laravel's `asset()` helper for all static assets.
- Reference INSPINIA assets under `public/assets/inspinia/`; never use Windows or template-relative paths.
- Do not load the same CSS/JS dependency twice; global dependencies are already in the layout.
- Maintain **Bootstrap 4.1** compatibility; do not upgrade to Bootstrap 5.
- Do not introduce React, Vue, Angular, or other frontend frameworks.
- Preserve responsiveness and the INSPINIA design language; avoid unnecessary visual redesigns.

### Models and database
- Use Eloquent models appropriately.
- Do not invent database tables, columns, migrations, or relationships to make stubs "look functional."
- Before adding persistence, design/confirm the schema and create proper migrations.
- Do not modify database configuration unnecessarily. Never commit secrets, `.env` values, credentials, or keys.

### Dependencies and scope
- Do not install unnecessary dependencies.
- Do not upgrade or downgrade Laravel (or other core packages) without explicit authorization.
- Implement only the requested functionality; avoid opportunistic refactoring.
- Do not modify unrelated modules or existing functionality.
- Preserve backward compatibility where applicable.

### Quality and naming
- Follow existing naming conventions: controllers end with `Controller`, models are singular PascalCase, route names are dot-namespaced (`module.action`), views live in kebab/plural folders matching their module.
- Keep user-facing UI text in Spanish; keep code identifiers in English.
- Run relevant tests and validation before finishing any task.

### Discovered conventions (from the current codebase)
- Controllers return `Illuminate\Contracts\View\View` and use `view('<module>.index')`.
- Module views open with `<div class="wrapper wrapper-content animated fadeInRight">`.
- Sidebar active state uses `request()->routeIs('<route-name>')`.
- Placeholder values use the em-dash (`&mdash;`) with explicit empty states rather than fabricated data.

---

## 10. Instructions for AI Coding Agents

> These instructions are **mandatory** for Codex, OpenCode, and any compatible agent on every task.

### BEFORE modifying code
1. Read `AGENTS.md` completely and consult [`docs/ARCHITECTURE.md`](docs/ARCHITECTURE.md) for the visual architecture map.
2. Inspect the relevant existing files (routes, controllers, views, models, partials, config).
3. Understand the current implementation before proposing changes.
4. Identify dependencies and potential impacts of the change.
5. Determine whether the request affects other modules or shared components.
6. Preserve the established architecture and conventions described in Section 9.

### WHILE modifying code
1. Implement only the requested functionality.
2. Avoid unnecessary refactoring.
3. Reuse existing components (layout, partials, helpers) instead of creating new ones.
4. Do not duplicate existing logic or markup.
5. Preserve backward compatibility whenever applicable.
6. Do not overwrite or remove unrelated functionality.
7. Keep the implementation consistent with the documented architecture (Section 4) and conventions (Section 9).

### AFTER modifying code
1. Update `AGENTS.md` and `docs/ARCHITECTURE.md` as part of the same task.
2. Document new files and architecturally relevant modified files.
3. Update the affected module documentation (Section 5).
4. Update route documentation (Section 7) whenever routes change.
5. Update database documentation (Section 8) whenever migrations or schema change.
6. Update the technology stack (Section 2) when dependencies change.
7. Record important architectural decisions.
8. Record the implementation status of the affected functionality.
9. Execute relevant tests and validation commands.
10. Document the **actual** test results (never fabricate).
11. Add a `## Change History` entry (see below).

If a task cannot be fully tested, explicitly state that validation remains pending. Never finish a coding task while leaving `AGENTS.md` outdated.

### Mandatory Documentation Synchronization

> **`AGENTS.md` is mandatory for every task. It is the primary source of truth for project context, conventions, and the workflows agents must follow.**
>
> **`docs/ARCHITECTURE.md` must remain synchronized with the actual architecture of the system.**

1. Before implementation, read `AGENTS.md` and consult `docs/ARCHITECTURE.md` when architectural context is required.
2. After implementation, update the affected Mermaid diagrams and explanatory sections of `docs/ARCHITECTURE.md` whenever a change affects any of the following:
   - system structure or module boundaries;
   - routes, controllers, or services;
   - models, database schema, or relationships;
   - views, layout, or shared partials;
   - dependencies, assets, or external integrations;
   - request, data, or execution flows.
3. Documentation updates must be included in the **same task** as the code change and recorded in the `## Change History` below.
4. Never leave either document outdated. Document the **actual** implementation — never fabricate structure, data, routes, or test results.

---

## Visual Architecture Documentation

> The complete visual architecture map of this project is maintained in [`docs/ARCHITECTURE.md`](docs/ARCHITECTURE.md).

It contains Mermaid diagrams covering the system overview, full directory structure, MVC request lifecycle, module architecture, frontend architecture, routing, database ER model, asset/dependency loading, development workflow, and the current implementation status.

Treat `docs/ARCHITECTURE.md` as part of the single source of truth alongside `AGENTS.md`. When code changes affect the architecture or structure, update the relevant diagrams in the same task.

---

## Change History

> Append a concise entry for every implementation. Do not fabricate dates, files, or results. Use the format below.

### 2026-11-30 — Initial INSPINIA integration and five-module foundation

**Description:**
Integrated INSPINIA Admin 2.9.2 (Bootstrap 4.1) into the Laravel 11 application and created the initial MVC foundation for five administrative modules. Added a reusable admin layout with shared sidebar/navbar partials, five thin controllers, five Eloquent model stubs, five module views, named routes, and the root-to-dashboard redirect. Theme assets were copied into `public/assets/inspinia/` preserving their original structure.

**Reason:**
Establish a scalable, conventional Laravel administrative back office on the existing INSPINIA design, without business logic or fabricated data.

**Files created:**
- `resources/views/layouts/admin.blade.php`
- `resources/views/partials/admin/sidebar.blade.php`
- `resources/views/partials/admin/navbar.blade.php`
- `app/Http/Controllers/DashboardController.php`
- `app/Http/Controllers/InventoryController.php`
- `app/Http/Controllers/CustomerController.php`
- `app/Http/Controllers/PricingController.php`
- `app/Http/Controllers/SalesReportController.php`
- `app/Models/Dashboard.php`, `app/Models/Inventory.php`, `app/Models/Customer.php`, `app/Models/Pricing.php`, `app/Models/SalesReport.php`
- `resources/views/dashboard/index.blade.php`
- `resources/views/inventory/index.blade.php`
- `resources/views/customers/index.blade.php`
- `resources/views/pricing/index.blade.php`
- `resources/views/sales-reports/index.blade.php`
- `tests/Feature/AdminModulesTest.php`
- `public/assets/inspinia/{css,js,fonts,font-awesome,img}/` (copied template assets)

**Files modified:**
- `routes/web.php` (added module routes and `/` → `/dashboard` redirect)
- `tests/Feature/ExampleTest.php` (assert `/` redirects instead of returning 200)

**Affected modules:**
- Dashboard, Inventory, Customers, Pricing, Sales Reports; shared admin layout and navigation.

**Database changes:**
- None. No ecommerce tables, migrations, or relationships were created. The five module models are intentional stubs with no table.

**Validation:**
- `php artisan route:list` — verified all six application routes and names.
- `php artisan view:clear` and `php artisan view:cache` — completed successfully.
- `php artisan test` — 7 tests passed (32 assertions).
- Live HTTP smoke test (temporary `artisan serve`) — `/dashboard`, `/inventory`, `/customers`, `/pricing`, `/sales-reports`, and sample CSS/JS/image assets returned HTTP 200.
- Laravel Pint (`--test`) on all new/modified PHP files — passed.

**Technical decisions:**
- Thin controllers with no queries; models are stubs to avoid incorrect database dependencies.
- Shared sidebar/navbar extracted into partials to prevent duplication.
- Static INSPINIA assets loaded via `asset()`; no Vite/Tailwind in the admin UI.
- Placeholders use em-dashes and empty states instead of invented data.

---

### 2026-11-30 — Establish permanent AGENTS.md documentation system

**Description:**
Created `AGENTS.md` at the repository root as the centralized, AI-readable and human-readable technical context for the project. It documents the verified stack, directory structure, MVC architecture, all five modules, the INSPINIA integration, the routing table, the database reality (framework tables only; module models are stubs), development conventions, and mandatory AI-agent workflow. Added this Change History section for ongoing maintenance.

**Reason:**
Enable multiple developers (including Axel) and AI agents (Codex, OpenCode, etc.) to understand the project without relying on prior conversation history, and ensure documentation stays current with every future task.

**Files created:**
- `AGENTS.md`

**Files modified:**
- None (no application code changed).

**Affected modules:**
- All (documentation only).

**Database changes:**
- None.

**Validation:**
- Verified technology versions via `php artisan --version` (Laravel 11.57.2) and `php -v` (PHP 8.3.25).
- Verified routes against `routes/web.php` and `php artisan route:list`.
- Verified database engine, file location, migrations, and the 9 existing tables via `php artisan db:show` and migration inspection.
- Verified all documented paths, controllers, models, and views exist.
- Confirmed `AGENTS.md` is not excluded by `.gitignore`.
- `php artisan test` — 7 tests passed (32 assertions); no application code was modified.

**Technical decisions:**
- Single centralized documentation file (no competing docs).
- Explicitly distinguished implemented functionality from architectural placeholders and documented the uncommitted working-tree state.
- Recorded only the current repository reality; future schema/feature work must update Sections 5, 7, and 8 and append a new Change History entry.

---

### 2026-11-30 — Visual architecture documentation (Mermaid)

**Description:**
Created `docs/ARCHITECTURE.md` as the permanent visual architecture map of the application using Mermaid diagrams, and wired it into the AI agent workflow. The document covers the system overview, complete directory tree, MVC request lifecycle, module architecture (with per-module detail), frontend/layout composition, routing, database ER model of the actual tables, asset/dependency loading, development workflow, and current implementation status. Updated `AGENTS.md` with a clearly visible `## Visual Architecture Documentation` section and a mandatory `### Mandatory Documentation Synchronization` rule set, and referenced `docs/ARCHITECTURE.md` in the agent BEFORE/AFTER checklists.

**Reason:**
Give developers and AI agents a maintained, version-controlled, diffable visual map of the real architecture, and enforce keeping documentation synchronized with code so the single source of truth never drifts from the implementation.

**Files created:**
- `docs/ARCHITECTURE.md`

**Files modified:**
- `AGENTS.md` (added `## Visual Architecture Documentation`, `### Mandatory Documentation Synchronization`, architecture-doc references in the agent workflow, and this entry; no application code changed)

**Affected modules:**
- All (documentation only).

**Database changes:**
- None. The ER diagram documents the existing 9 framework tables only; verified via SQLite `PRAGMA foreign_key_list` that there are **0** foreign keys, so no relationships are drawn.

**Validation:**
- Confirmed `routes/web.php` route table, controllers, models, views, layout/partials, migrations, and `public/assets/inspinia/` paths against the repository.
- Confirmed actual table columns for all 9 tables via SQLite `PRAGMA table_info` and `PRAGMA foreign_key_list` (0 foreign keys).
- Mermaid diagrams reviewed manually for syntax and use only conservative constructs (`flowchart`, `sequenceDiagram`, `erDiagram`). No Mermaid CLI/renderer is installed and no packages were added, so diagrams were **not** machine-rendered; rendering on GitHub/VS Code is expected but unverified here.
- No application code was modified.

**Technical decisions:**
- Kept diagrams in Mermaid source (no static images) so they stay diffable and AI-parseable.
- Marked all not-yet-implemented behavior with dotted edges and explicit wording; no fabricated routes, entities, or relationships.
- Documented the ER model using the real framework tables and explicitly stated the absence of foreign keys instead of inventing relations.

---

### 2026-11-30 — Git ignore policy for INSPINIA assets; docs always tracked

**Description:**
Updated `.gitignore` to exclude the original INSPINIA template (`/plantilla/`) and the integrated theme assets (`/public/assets/inspinia/`) from version control while keeping them locally. Confirmed `AGENTS.md` and `docs/ARCHITECTURE.md` are not ignored and remain stageable. Both INSPINIA directories were already untracked, so no index removal (`git rm --cached`) was required. Updated `AGENTS.md` and `docs/ARCHITECTURE.md` to document the policy.

**Reason:**
Keep the repository lightweight and avoid uploading heavy template files, while guaranteeing shared technical documentation is always versioned.

**Files modified:**
- `.gitignore`
- `AGENTS.md`
- `docs/ARCHITECTURE.md`

**Affected modules:**
- All (repository and documentation only).

**Database changes:**
- None.

**Validation:**
- `git check-ignore -v AGENTS.md` and `git check-ignore -v docs/ARCHITECTURE.md` — no match (exit 1, not ignored); `git add --dry-run` stages both successfully.
- `git check-ignore -v plantilla/...` and `git check-ignore -v public/assets/inspinia/css/style.css` — matched `/plantilla/` and `/public/assets/inspinia/` respectively.
- `git ls-files plantilla/` and `git ls-files public/assets/inspinia/` — 0 tracked files.
- Local directories and `style.css` still present; layout still references `assets/inspinia/...`; `php artisan test` — 7 passed (32 assertions).
- No commits or pushes were performed.

**Technical decisions:**
- Did not add negation rules because no existing rule ignores the documentation; a clarifying comment in `.gitignore` records the "always track" policy instead.
- No `git rm --cached` was needed because the INSPINIA directories were never tracked in this repository.

---

<!--
MAINTENANCE REMINDER:
Every future implementation MUST update this file in the same task:
- Update Section 5 (module status) for affected modules.
- Update Section 7 (routes) if routes change.
- Update Section 8 (database) if migrations/schema change.
- Update Section 2 (stack) if dependencies change.
- Update `docs/ARCHITECTURE.md` (diagrams and explanatory sections) whenever architecture or structure changes.
- Append a new dated "Change History" entry with real files, decisions, and executed test results.
-->
