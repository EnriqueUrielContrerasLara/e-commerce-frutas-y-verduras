# ARCHITECTURE.md — Visual Software Architecture Map

> Permanent, version-controlled visual architecture reference for the **Ecommerce** Laravel application.
> Companion document to [`AGENTS.md`](../AGENTS.md).
>
> All diagrams are written in **Mermaid** so they can be diffed, versioned, parsed by AI agents, and rendered
> directly on GitHub or any Mermaid-capable Markdown viewer. Do not replace them with static images.
>
> This document describes the **actual current implementation** of the repository at
> `C:\laragon\www\ecommerce`. It is not an idealized target architecture. Anything not yet implemented is
> explicitly marked as *future* or *pending*.

---

## 1. System Overview

### What the application is

An **administrative back office** ("panel de administración") for an ecommerce business, built as a
Laravel 11 server-rendered application using the INSPINIA Admin theme (Bootstrap 4.1).

### Purpose

Provide the visual shell and modular MVC foundation for five business areas: Dashboard, Inventory,
Customers, Pricing, and Sales Reports, ready for future business logic and persistence.

### Current development status

**Architectural foundation / scaffolding phase.** All five modules render real, styled pages through a
shared layout, but they contain **no business logic, no database persistence, and no real data**.
Tables, forms, KPI cards and chart areas are presentational placeholders.

### Technology stack (verified)

| Layer | Technology | Version | Role |
|---|---|---|---|
| Language | PHP | 8.3.25 | Runtime |
| Framework | Laravel | 11.57.2 | Routing, HTTP, Blade, Eloquent, testing |
| Template engine | Blade | (Laravel built-in) | Server-side HTML rendering |
| ORM | Eloquent | (Laravel built-in) | Model layer |
| Database | SQLite | 3.40.0 | `database/database.sqlite` |
| UI theme | INSPINIA Admin | 2.9.2 | Admin shell and components |
| CSS framework | Bootstrap | 4.1 | Bundled with INSPINIA |
| Icons | Font Awesome | 4.7 | Bundled with INSPINIA |
| JS base | jQuery | 3.1.1 | Required by INSPINIA |
| Positioning | Popper.js | (bundled) | Required by Bootstrap 4.1 |

*Present but not used by the admin UI:* Vite 6 + Tailwind CSS 3 + axios (default Laravel skeleton, only
referenced by the unused `resources/views/welcome.blade.php`). Node.js v24.20.0 is available; `node_modules/`
is absent.

### Main architectural components and interaction

- **HTTP routing** — `routes/web.php` maps URLs to controllers and named routes; `/` redirects to `/dashboard`.
- **Controllers** — five thin controllers, each exposing `index(): View` and returning a Blade view. No queries.
- **Blade views** — one module view per module, each `@extends('layouts.admin')`.
- **Shared admin layout** — `resources/views/layouts/admin.blade.php` composes the sidebar partial, navbar
  partial, content area, footer, and global INSPINIA assets.
- **Eloquent models** — `User` (real, `users` table) plus five stub models with no table (see Section 7).
- **Database** — SQLite containing only Laravel's framework tables.
- **INSPINIA assets** — static CSS/JS/fonts/images under `public/assets/inspinia/`, loaded via `asset()`.

### System architecture diagram

```mermaid
flowchart TD
    User["User / Web Browser"]
    Router["Laravel Router<br/>routes/web.php"]
    Controllers["Module Controllers<br/>5 controllers, index()"]
    Views["Blade Module Views<br/>dashboard, inventory, customers, pricing, sales-reports"]
    Layout["Shared Admin Layout<br/>layouts/admin.blade.php"]
    Inspinia["INSPINIA UI<br/>Bootstrap 4.1 + static assets"]
    Models["Eloquent Models<br/>User + 5 architectural stubs"]
    DB[("SQLite Database<br/>database/database.sqlite")]

    User -->|"HTTP GET"| Router
    Router -->|"named route"| Controllers
    Controllers -->|"return view()"| Views
    Views -->|"extends"| Layout
    Layout -->|"asset() CSS/JS"| Inspinia
    Inspinia -->|"rendered HTML"| User
    Controllers -.->|"future: not queried yet"| Models
    Models -.->|"future: not persisted yet"| DB
```

> The dotted edges represent **not-yet-implemented** behavior. In the current code controllers do not query
> models and models are not backed by ecommerce tables.

---

## 2. Complete Project Directory Tree

### Readable tree (actual repository)

The following reflects the real filesystem. Framework internals that are not relevant to the application
architecture (`vendor/`, `node_modules/`, `storage/` caches, `bootstrap/cache/`, `public/build/`) are excluded
by design. The large `plantilla/` archive (original INSPINIA download) is a development reference and is not
required at runtime.

```text
ecommerce/
├── AGENTS.md                         # Primary technical context and AI agent instructions
├── docs/
│   └── ARCHITECTURE.md               # This visual architecture document
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Controller.php        # Base abstract controller (framework-provided)
│   │   │   ├── DashboardController.php
│   │   │   ├── InventoryController.php
│   │   │   ├── CustomerController.php
│   │   │   ├── PricingController.php
│   │   │   └── SalesReportController.php
│   │   └── ...
│   ├── Models/
│   │   ├── User.php                  # Real Eloquent model (users table)
│   │   ├── Dashboard.php             # Stub (no table)
│   │   ├── Inventory.php             # Stub (no table)
│   │   ├── Customer.php              # Stub (no table)
│   │   ├── Pricing.php               # Stub (no table)
│   │   └── SalesReport.php           # Stub (no table)
│   └── Providers/
│       └── AppServiceProvider.php    # Default service provider
├── bootstrap/
│   └── app.php                       # Application bootstrap (routing, middleware, exceptions)
├── config/                           # Standard Laravel configuration
├── database/
│   ├── database.sqlite               # SQLite database file (local data; do not commit)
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
│       └── inspinia/
│           ├── css/                  # bootstrap, style, animate, patterns, plugins
│           ├── font-awesome/         # Font Awesome 4.7 CSS + fonts
│           ├── fonts/                # Glyphicons fonts
│           ├── img/                  # Theme images
│           └── js/                   # jQuery, Popper, bootstrap, inspinia.js, plugins, demo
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
│       └── welcome.blade.php         # Default Laravel welcome page (unused; / redirects)
├── routes/
│   ├── web.php                       # All application web routes
│   └── console.php                   # Console routes
├── tests/
│   ├── TestCase.php
│   ├── Feature/
│   │   ├── ExampleTest.php           # Asserts / redirects to /dashboard
│   │   └── AdminModulesTest.php      # Module routes, layout, sidebar, models
│   └── Unit/ExampleTest.php
├── plantilla/                         # Original INSPINIA template archive (dev reference only)
├── composer.json
├── package.json
├── vite.config.js
├── tailwind.config.js
├── postcss.config.js
├── phpunit.xml
└── .env                              # Local environment (git-ignored; never commit)
```

### Structure diagram

```mermaid
flowchart TD
    Root["ecommerce/"]

    Root --> App["app/"]
    Root --> Routes["routes/"]
    Root --> Resources["resources/"]
    Root --> Public["public/"]
    Root --> Database["database/"]
    Root --> Tests["tests/"]
    Root --> Docs["docs/"]
    Root --> RootFiles["composer.json, package.json, vite.config.js, phpunit.xml, AGENTS.md"]

    App --> Http["Http/"]
    App --> ModelsDir["Models/"]
    App --> Providers["Providers/"]
    Http --> ControllersDir["Controllers/ (1 base + 5 modules)"]
    ModelsDir --> ModelsFiles["User (real) + 5 stub models"]

    Routes --> WebRoute["web.php"]
    Routes --> ConsoleRoute["console.php"]

    Resources --> ViewsDir["views/"]
    Resources --> CssJs["css/, js/ (Vite, unused by admin)"]
    ViewsDir --> LayoutsDir["layouts/ (admin.blade.php)"]
    ViewsDir --> PartialsDir["partials/admin/ (sidebar, navbar)"]
    ViewsDir --> ModuleViews["dashboard/, inventory/, customers/, pricing/, sales-reports/"]

    Public --> Assets["assets/inspinia/ (css, js, fonts, font-awesome, img)"]

    Database --> Migrations["migrations/ (3 framework defaults)"]
    Database --> SqliteFile["database.sqlite"]
    Database --> Seeders["seeders/, factories/"]

    Tests --> Feature["Feature/"]
    Tests --> Unit["Unit/"]

    Docs --> Arch["ARCHITECTURE.md"]
```

### Directory responsibilities

| Path | Responsibility |
|---|---|
| `app/Http/Controllers/` | HTTP request handlers, one controller per module (thin, view-returning). |
| `app/Models/` | Eloquent models. `User` is bound to `users`; five module models are stubs. |
| `routes/` | All URL definitions (`web.php`) and console routes (`console.php`). |
| `resources/views/layouts/` | Reusable page layout (`admin.blade.php`). |
| `resources/views/partials/` | Reusable view fragments (`admin/sidebar`, `admin/navbar`). |
| `resources/views/<module>/` | One Blade view per module (`index.blade.php`). |
| `public/assets/inspinia/` | Static INSPINIA theme assets served directly by the web server. |
| `database/migrations/` | Schema migrations (currently only Laravel framework defaults). |
| `database/` | SQLite database file, seeders, factories. |
| `tests/` | PHPUnit feature and unit tests. |
| `docs/` | Visual architecture documentation (this file). |
| `plantilla/` | Original INSPINIA template archive; not read at runtime. |

---

## 3. MVC Architecture — Request Lifecycle

### Request flow diagram

```mermaid
flowchart TD
    A["1. User requests a URL"] --> B["2. Laravel receives the HTTP request"]
    B --> C["3. Router matches a route in routes/web.php"]
    C --> D["4. Matching controller index() executes"]
    D --> E["5. Controller returns view('module.index')"]
    E --> F["6. Blade view extends layouts.admin"]
    F --> G["7. Layout composes sidebar, navbar and content"]
    G --> H["8. Final HTML returned to the browser"]
    D -.->|"NOT implemented: model/database step"| X["Model query or persistence (future)"]
    X -.->|"future"| DB[("SQLite")]
```

### Responsibilities per layer

| Layer | Current responsibility | Notes |
|---|---|---|
| Routing | Map URL → controller → named route | `/` is a redirect to `/dashboard`. |
| Controller | Return a Blade view (`index(): View`) | No queries, validation, or business logic. |
| Model | Declare Eloquent classes | Only `User` is backed by a table; module models are stubs. |
| View | Presentation only | Each module view `@extends('layouts.admin')`. |
| Layout | Shared shell | Includes sidebar + navbar partials, global assets, footer. |
| Database | Store framework data | Only default Laravel tables exist. |

> **Implemented vs. future:** steps 1–8 are implemented. Step 6 in the task brief ("model is used when
> database interaction is necessary") is **not implemented** in any current module and is shown as a dotted
> future edge. Do not describe database queries as existing behavior.

---

## 4. Module Architecture

### Shared-layout diagram

```mermaid
flowchart TB
    Layout["Shared Admin Layout<br/>layouts/admin.blade.php"]

    subgraph M["Five Administrative Modules"]
        D["Dashboard Module<br/>/dashboard"]
        I["Inventory Module<br/>/inventory"]
        C["Customers Module<br/>/customers"]
        P["Pricing Module<br/>/pricing"]
        S["Sales Reports Module<br/>/sales-reports"]
    end

    D --> Layout
    I --> Layout
    C --> Layout
    P --> Layout
    S --> Layout

    Layout --> Sidebar["Sidebar Partial<br/>partials/admin/sidebar.blade.php"]
    Layout --> Navbar["Navbar Partial<br/>partials/admin/navbar.blade.php"]
```

### Summary table

| Module | Route (URL) | Route name | Controller | Method | Model | Blade view | Status |
|---|---|---|---|---|---|---|---|
| Dashboard | `/dashboard` | `dashboard` | `DashboardController` | `index` | `Dashboard` (stub) | `dashboard/index.blade.php` | Placeholder |
| Inventory | `/inventory` | `inventory.index` | `InventoryController` | `index` | `Inventory` (stub) | `inventory/index.blade.php` | Placeholder |
| Customers | `/customers` | `customers.index` | `CustomerController` | `index` | `Customer` (stub) | `customers/index.blade.php` | Placeholder |
| Pricing | `/pricing` | `pricing.index` | `PricingController` | `index` | `Pricing` (stub) | `pricing/index.blade.php` | Placeholder |
| Sales Reports | `/sales-reports` | `sales-reports.index` | `SalesReportController` | `index` | `SalesReport` (stub) | `sales-reports/index.blade.php` | Placeholder |

### 4.1 Dashboard

- **Module name:** Dashboard
- **Route:** `/dashboard` — **Route name:** `dashboard`
- **Controller:** `App\Http\Controllers\DashboardController` — **Method:** `index(): View`
- **Model:** `App\Models\Dashboard` (architectural stub, no table)
- **Blade view:** `resources/views/dashboard/index.blade.php` (extends `layouts.admin`)
- **Main purpose:** Administrative landing page and KPI overview scaffold.
- **Implementation status:** **Placeholder.** KPI cards (em-dash values), sales-evolution and category
  chart placeholders, and an empty "Recent transactions" table. No queries, no calculations.
- **Pending:** Real sales/revenue/customer/inventory totals, transactions, and charts bound to data.

### 4.2 Inventory Management

- **Module name:** Inventory Management (Control de inventario)
- **Route:** `/inventory` — **Route name:** `inventory.index`
- **Controller:** `App\Http\Controllers\InventoryController` — **Method:** `index(): View`
- **Model:** `App\Models\Inventory` (architectural stub, no table)
- **Blade view:** `resources/views/inventory/index.blade.php` (extends `layouts.admin`)
- **Main purpose:** Product/inventory administration scaffold.
- **Implementation status:** **Placeholder.** Summary cards, a GET search form (`search`, `category`) that
  only reloads the page, and an empty product table. Controller ignores query parameters.
- **Pending:** Product CRUD, filtering, categories, stock status, inventory movements.

### 4.3 Customer Management

- **Module name:** Customer Management (Gestión de clientes)
- **Route:** `/customers` — **Route name:** `customers.index`
- **Controller:** `App\Http\Controllers\CustomerController` — **Method:** `index(): View`
- **Model:** `App\Models\Customer` (architectural stub, no table)
- **Blade view:** `resources/views/customers/index.blade.php` (extends `layouts.admin`)
- **Main purpose:** Customer administration scaffold.
- **Implementation status:** **Placeholder.** Summary cards, GET search form, disabled "Nuevo cliente"
  button, and an empty customer table.
- **Pending:** Listing/search, identification/contact data, status, registration date, create/edit.

### 4.4 Price Management

- **Module name:** Price Management (Administración de precios)
- **Route:** `/pricing` — **Route name:** `pricing.index`
- **Controller:** `App\Http\Controllers\PricingController` — **Method:** `index(): View`
- **Model:** `App\Models\Pricing` (architectural stub, no table)
- **Blade view:** `resources/views/pricing/index.blade.php` (extends `layouts.admin`)
- **Main purpose:** Price administration scaffold.
- **Implementation status:** **Placeholder.** GET filter form (`search`, `price_category`), empty price table,
  and a "Historial de precios" placeholder panel.
- **Pending:** Price updates, categories, price history, calculations/persistence.

### 4.5 Sales Reports

- **Module name:** Sales Reports (Reportes de ventas)
- **Route:** `/sales-reports` — **Route name:** `sales-reports.index`
- **Controller:** `App\Http\Controllers\SalesReportController` — **Method:** `index(): View`
- **Model:** `App\Models\SalesReport` (architectural stub, no table)
- **Blade view:** `resources/views/sales-reports/index.blade.php` (extends `layouts.admin`)
- **Main purpose:** Sales reporting scaffold.
- **Implementation status:** **Placeholder.** Date-range GET form (`date_from`, `date_to`), disabled "Exportar"
  button, summary cards, chart placeholder, and two empty report tables (by product, by customer).
- **Pending:** Sales summaries/history, date filtering, product/customer reports, charts, export.

---

## 5. Frontend Architecture

### Frontend structure diagram

```mermaid
flowchart TD
    Browser["Browser"]
    Layout["layouts/admin.blade.php<br/>(shared shell)"]
    Sidebar["Sidebar Partial<br/>partials/admin/sidebar.blade.php"]
    Navbar["Navbar Partial<br/>partials/admin/navbar.blade.php"]
    Content["Content area yield content<br/>module-specific views"]
    Css["CSS: bootstrap.min.css, animate.css, style.css, font-awesome.css"]
    Js["JS: jquery, popper, bootstrap.js, metisMenu, slimScroll, inspinia.js, pace"]
    Fonts["Fonts and icons: Font Awesome 4.7, Glyphicons"]
    Plugins["INSPINIA plugins under assets/inspinia/js/plugins/"]

    Browser --> Layout
    Layout --> Sidebar
    Layout --> Navbar
    Layout --> Content
    Layout --> Css
    Layout --> Js
    Css --> Fonts
    Sidebar --> Fonts
    Navbar --> Fonts
    Js --> Plugins
```

### Shared vs. module-specific

| Asset / component | Shared | Module-specific |
|---|---|---|
| `layouts/admin.blade.php` | Yes | — |
| `partials/admin/sidebar.blade.php` | Yes | — |
| `partials/admin/navbar.blade.php` | Yes | — |
| Global CSS (`bootstrap.min.css`, `animate.css`, `style.css`, `font-awesome.css`) | Yes | — |
| Global JS (`jquery`, `popper`, `bootstrap`, `metisMenu`, `slimScroll`, `inspinia.js`, `pace`) | Yes | — |
| Fonts / icons (Font Awesome 4.7, Glyphicons) | Yes | — |
| `resources/views/<module>/index.blade.php` | — | Yes |

### How a new module reuses the layout

1. Create a controller method returning `view('<module>.index')`.
2. Create `resources/views/<module>/index.blade.php` beginning with `@extends('layouts.admin')`,
   then fill `@section('title', '...')` and `@section('content')` with content inside
   `<div class="wrapper wrapper-content animated fadeInRight">`.
3. Register a named route in `routes/web.php`.
4. Add a sidebar entry in `partials/admin/sidebar.blade.php` using `route()` and
   `request()->routeIs('<route-name>')`.
5. Add page-specific CSS/JS only via `@push('styles')` / `@push('scripts')` — never re-load global dependencies.

---

## 6. Routing Architecture

> Verified against `routes/web.php`. Only existing routes are shown.

### Routing diagram

```mermaid
flowchart LR
    Root["/"] -->|"Route::redirect"| Dash["/dashboard (dashboard)"]
    Dash --> DashCtrl["DashboardController@index"] --> DashView["dashboard/index.blade.php"]

    Inv["/inventory (inventory.index)"] --> InvCtrl["InventoryController@index"] --> InvView["inventory/index.blade.php"]
    Cus["/customers (customers.index)"] --> CusCtrl["CustomerController@index"] --> CusView["customers/index.blade.php"]
    Pri["/pricing (pricing.index)"] --> PriCtrl["PricingController@index"] --> PriView["pricing/index.blade.php"]
    Sal["/sales-reports (sales-reports.index)"] --> SalCtrl["SalesReportController@index"] --> SalView["sales-reports/index.blade.php"]

    DashView --> Layout["layouts/admin.blade.php"]
    InvView --> Layout
    CusView --> Layout
    PriView --> Layout
    SalView --> Layout
```

### Route table

| Method | URL | Route name | Controller | Method | Purpose |
|---|---|---|---|---|---|
| ANY (redirect) | `/` | — | `Route::redirect` (RedirectController) | — | Redirect to `/dashboard` |
| GET, HEAD | `/dashboard` | `dashboard` | `DashboardController` | `index` | Dashboard landing page |
| GET, HEAD | `/inventory` | `inventory.index` | `InventoryController` | `index` | Inventory interface |
| GET, HEAD | `/customers` | `customers.index` | `CustomerController` | `index` | Customer interface |
| GET, HEAD | `/pricing` | `pricing.index` | `PricingController` | `index` | Pricing interface |
| GET, HEAD | `/sales-reports` | `sales-reports.index` | `SalesReportController` | `index` | Sales reports interface |

**Framework routes not defined by the app:** `GET /up` (health check, `bootstrap/app.php`) and
`GET /storage/{path}` (local storage). These are framework-provided, not administrative modules.

---

## 7. Database Architecture

### Verified configuration

- **Engine:** SQLite 3.40.0
- **Connection:** `sqlite` (`DB_CONNECTION=sqlite`)
- **Database file:** `database/database.sqlite`
- **Migrations:** three default framework migrations (users, cache, jobs groups).
- **Tables (9):** `users`, `password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`,
  `job_batches`, `failed_jobs`, `migrations`.
- **Foreign keys:** **0** (verified via SQLite `PRAGMA foreign_key_list` on every table). No relationships
  are defined in the schema.

### Eloquent models

| Model | Table | Type |
|---|---|---|
| `App\Models\User` | `users` | Real Eloquent model (Authenticatable) |
| `App\Models\Dashboard` | none | Architectural stub |
| `App\Models\Inventory` | none | Architectural stub |
| `App\Models\Customer` | none | Architectural stub |
| `App\Models\Pricing` | none | Architectural stub |
| `App\Models\SalesReport` | none | Architectural stub |

### ER diagram (only real tables; no relationships exist)

```mermaid
erDiagram
    users {
        INTEGER id PK
        varchar name
        varchar email
        datetime email_verified_at
        varchar password
        varchar remember_token
        datetime created_at
        datetime updated_at
    }
    password_reset_tokens {
        varchar email PK
        varchar token
        datetime created_at
    }
    sessions {
        varchar id PK
        INTEGER user_id
        varchar ip_address
        text user_agent
        text payload
        INTEGER last_activity
    }
    cache {
        varchar key PK
        text value
        INTEGER expiration
    }
    cache_locks {
        varchar key PK
        varchar owner
        INTEGER expiration
    }
    jobs {
        INTEGER id PK
        varchar queue
        text payload
        INTEGER attempts
        INTEGER reserved_at
        INTEGER available_at
        INTEGER created_at
    }
    job_batches {
        varchar id PK
        varchar name
        INTEGER total_jobs
        INTEGER pending_jobs
        INTEGER failed_jobs
        text failed_job_ids
        text options
        INTEGER cancelled_at
        INTEGER created_at
        INTEGER finished_at
    }
    failed_jobs {
        INTEGER id PK
        varchar uuid
        text connection
        text queue
        text payload
        text exception
        datetime failed_at
    }
    migrations {
        INTEGER id PK
        varchar migration
        INTEGER batch
    }
```

> No relationship lines are drawn because **no foreign-key relationships exist**. `sessions.user_id` is an
> indexed but unconstrained column. Do not add relationship lines until real constraints/migrations exist.

### Pending database structures

- No ecommerce domain tables exist: products/inventory, customers, prices/price history, sales/transactions.
- The five module models are **architectural placeholders** and must not be queried until their tables and
  migrations are designed and approved.
- Any query against a stub model would currently fail (table does not exist).

---

## 8. Asset and Dependency Architecture

### INSPINIA integration

- **Original template (dev reference):** `plantilla/inspiniaadmin-292/Bootstrap 4.1/HTML5_Full_Version/`
- **Integrated assets (runtime):** `public/assets/inspinia/`
- **Bootstrap version:** 4.1 (do not upgrade to 5)
- **Theme version:** INSPINIA Admin 2.9.2

> **Version-control policy:** `plantilla/` and `public/assets/inspinia/` are intentionally **git-ignored** and
> kept local only (see `.gitignore`). They must remain present on disk for the application to work; only their
> Git tracking is excluded. `AGENTS.md` and `docs/ARCHITECTURE.md` are always tracked.

### Asset structure

| Path | Contents |
|---|---|
| `public/assets/inspinia/css/` | `bootstrap.min.css`, `bootstrap.css`, `style.css`, `animate.css`, `patterns/`, `plugins/` |
| `public/assets/inspinia/js/` | `jquery-3.1.1.min.js`, `popper.min.js`, `bootstrap.js`, `inspinia.js`, `plugins/`, `demo/` |
| `public/assets/inspinia/font-awesome/` | Font Awesome 4.7 CSS, `fonts/`, `webfonts/` |
| `public/assets/inspinia/fonts/` | Glyphicons fonts |
| `public/assets/inspinia/img/` | Theme images (e.g. `profile_small.jpg`) |

### Browser load sequence diagram

```mermaid
sequenceDiagram
    participant B as Browser
    participant L as Laravel App
    participant S as Static Assets public/assets/inspinia
    B->>L: GET /dashboard
    L-->>B: HTML page (layout + module view)
    B->>S: GET css/bootstrap.min.css
    B->>S: GET css/animate.css
    B->>S: GET css/style.css
    B->>S: GET font-awesome/css/font-awesome.css
    B->>S: GET js/jquery-3.1.1.min.js
    B->>S: GET js/popper.min.js
    B->>S: GET js/bootstrap.js
    B->>S: GET js/plugins/metisMenu/jquery.metisMenu.js
    B->>S: GET js/plugins/slimscroll/jquery.slimscroll.min.js
    B->>S: GET js/inspinia.js
    B->>S: GET js/plugins/pace/pace.min.js
    S-->>B: CSS, JS, fonts and images
```

### Asset loading conventions

- All references use Laravel's `asset()` helper: `{{ asset('assets/inspinia/...') }}`. Never use absolute
  Windows paths or template-relative paths.
- Global CSS/JS are declared **once** in `layouts/admin.blade.php`. Do not re-declare them in module views.
- Page-specific assets are added via `@push('styles')` / `@push('scripts')` (rendered at `@stack('styles')` /
  `@stack('scripts')`).
- Preserve the original folder structure; CSS plugin files reference sibling `images/`, `patterns/`, and
  `fonts/` directories by relative URL.

---

## 9. Development Workflow

### Recommended workflow diagram

```mermaid
flowchart TD
    Start(["New change request"]) --> A["1. Read AGENTS.md"]
    A --> B["2. Read docs/ARCHITECTURE.md"]
    B --> C["3. Inspect relevant source files"]
    C --> D["4. Identify affected module(s)"]
    D --> E["5. Implement the requested functionality"]
    E --> F["6. Run relevant validations<br/>tests, route:list, view:cache"]
    F --> G["7. Update AGENTS.md"]
    G --> H{"Did architecture or structure change?"}
    H -->|"Yes"| I["8. Update docs/ARCHITECTURE.md diagrams"]
    H -->|"No"| J["9. Record entry in AGENTS.md Change History"]
    I --> J
    J --> K["10. Produce technical delivery report"]
    K --> Done(["Done"])
```

This workflow is mandatory. Both `AGENTS.md` and `docs/ARCHITECTURE.md` are permanent, version-controlled
project artifacts and must never be left outdated.

---

## 10. Current Implementation Status

### Implemented architecture

- Laravel 11 MVC skeleton with routing → controllers → Blade views.
- Shared administrative layout (`layouts/admin.blade.php`) with sidebar and navbar partials.
- INSPINIA Admin 2.9.2 / Bootstrap 4.1 assets served from `public/assets/inspinia/`.
- Five independent modules, each with its own controller, stub model, view, and named route.
- Root `/` redirects to `/dashboard`.
- SQLite database with only Laravel's framework tables.

### Implemented functionality

- All five module pages render, are reachable, share the layout, and display module-specific placeholder
  content (cards, tables, forms, chart placeholders).
- Sidebar navigation with active-state highlighting via `request()->routeIs()`.
- Tests covering routes, layout usage, sidebar links, models, and root redirect (7 tests passing at last run).

### Structural placeholders

- KPI cards, summary counters, data tables, chart areas, history panel, report tables, and disabled action
  buttons (e.g. "Nuevo cliente", "Exportar").
- Search/date filter forms exist but controllers ignore their query parameters.

### Pending business logic

- CRUD operations, search/filter handling, validation, statuses, stock logic, price calculations, and exports.

### Pending database integration

- No ecommerce tables, migrations, or relationships. The five module models are stubs and are not queried.
- Schema must be designed and approved before creating migrations/models bindings.

### Future development possibilities

- Implement schema for inventory, customers, pricing/price history, and sales.
- Bind controllers to Eloquent queries and add validation/form handling.
- Add charts using INSPINIA's available chart plugins (only when page-specific assets are pushed to stacks).
- Add authentication/authorization (not currently implemented) before exposing real business data.

> Nothing in the "future" or "pending" categories is implemented. Do not present it as existing behavior.

---

## Maintenance

Update this document whenever a change affects the directory structure, modules, controllers, models,
routes, views/layouts, database schema, dependencies, external integrations, or execution flows. Consult
[`AGENTS.md`](../AGENTS.md) for conventions, rules, and the AI agent workflow.
