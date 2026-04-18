# Library System API

Laravel JSON API for managing library catalogues, patron accounts, and rentals.

## Table of contents

| Section | Description |
| --- | --- |
| [Introduction](#introduction) | What this project is and who it is for |
| [Business logic](#business-logic) | Roles, books, rentals, and core rules |
| [Architecture design](#architecture-design) | Layers, patterns, and API paradigm choice |
| [Setup instructions](#setup-instructions) | Run locally with PHP or with Docker Compose |
| [Testing](#testing) | PHPUnit feature and unit tests |
| [API documentation](#api-documentation) | Interactive OpenAPI docs (Scramble) |

---

## Introduction

This service backs a **library management** product: staff maintain the catalogue, patrons discover books and manage their own loans. The API is **stateless over HTTP**, uses **Laravel Sanctum** for token authentication, and persists data in **PostgreSQL** (recommended for production and for parity with migration-level constraints).

The codebase favours **clear HTTP resources**, **Form Request validation**, **policies for authorization**, and **domain services** behind small interfaces so rules stay testable and easy to change.

---

## Business logic

### Roles

| Role | Typical use |
| --- | --- |
| **admin** | Full system access, user administration |
| **staff** | Catalogue management (books), operational tasks (e.g. marking overdue) |
| **user** | Patron: browse eligible books, borrow and return own rentals |

### Books

- Staff and admins can **create, update, and delete** books.
- Patrons can **list and view** books; **lists exclude titles with no available copies** (`available_copies` must be greater than zero), while staff and admins see the full catalogue.
- Listing supports **filters and sorting** (e.g. search across title, author, genre, publisher, ISBN) without requiring extra query packages.

### Rentals (patron self-service)

- A patron **creates** their own rental; **`user_id` is never taken from the client**—it is always the authenticated user.
- **Loan period** is applied server-side (fixed duration from rent date).
- **Extensions** follow product rules (staged extension lengths and a maximum number of extensions); **overdue** rentals cannot be extended.
- **Business constraints** include a **maximum number of concurrent active loans**, **no new loans while the patron has any overdue rental**, and **availability** enforced when stock is reserved.
- **Rental activity** is recorded for auditing and patron history.

### Cross-cutting behaviour

- **Rate limiting** is applied by route group (public auth, authenticated API, admin) with env-tunable limits.
- **Scheduled command** marks due rentals as overdue (see `routes/console.php` and `rentals:mark-overdue`).

---

## Architecture design

### Layers (high level)

| Layer | Responsibility |
| --- | --- |
| **HTTP** | Routes, controllers, Form Requests, API Resources |
| **Application / domain** | Services implementing contracts (e.g. rentals, books, auth) |
| **Infrastructure** | Eloquent models, database, Sanctum tokens, console commands |

Controllers stay thin: validate input, authorize via policies, delegate to services, return resources or HTTP responses.

### API paradigm choice: REST (Option A)

This project is implemented as a **REST-style JSON API** (resources such as `/api/books`, `/api/rentals`, nested actions where appropriate). **GraphQL (Option B)** and **CQRS / strict Clean Architecture (Option C)** were considered; below is a concise comparison and why REST fits best here.

#### Option A — REST API (chosen)

| Pros | Cons / trade-offs |
| --- | --- |
| First-class fit with **Laravel** (routing, middleware, policies, Eloquent, HTTP caching semantics). | Clients may need **several requests** for rich screens (mitigated by pragmatic resource payloads and pagination). |
| **Simple mental model** for contributors and integrators; easy to cache and debug with standard tools. | **Over- or under-fetching** vs GraphQL if a client needs many shapes of the same entity. |
| **Operational clarity**: logs, proxies, and API gateways understand paths and methods. | Versioning and large public surfaces require discipline (naming, deprecation headers, docs). |

#### Option B — GraphQL API (not chosen)

| Pros | Cons / trade-offs |
| --- | --- |
| Clients fetch **exactly the tree** they need in one round trip. | Extra stack (schema, resolvers, N+1 risk, complexity) for a **domain that is still CRUD-centric**. |
| Strong typing at the query boundary. | Caching and authz are **harder** than path-based REST at the edge. |

**Verdict:** GraphQL pays off when many heterogeneous clients need arbitrary projections. This product’s contracts are **resource-shaped and policy-bound**; REST keeps cost and complexity lower.

#### Option C — CQRS / strict Clean Architecture (not chosen)

| Pros | Cons / trade-offs |
| --- | --- |
| Clear **read vs write** models and potential to scale reads independently. | **Heavy ceremony** (commands, events, buses, projections) for a mid-sized Laravel API. |
| Enforces boundaries between domain and infrastructure. | Steeper onboarding; risk of **over-engineering** before product constraints stabilize. |

**Verdict:** The app already uses **service interfaces and focused services** (pragmatic separation) without full CQRS. Evolving toward event sourcing or read models remains possible if traffic or reporting demands it.

**Summary:** **REST** matches the team size, Laravel strengths, and current requirements. Alternatives remain valid **if** the client ecosystem or scale later demands them.

---

## Setup instructions

### Prerequisites

- **PHP 8.2+**, **Composer**
- **PostgreSQL** (recommended) for local development, or **Docker** (see below)
- Optional: **Node** / **npm** if you work on front-end assets

### Local (PHP, without Docker)

1. Clone the repository and install PHP dependencies:

   ```bash
   composer install
   ```

2. Environment file:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. Configure **`.env`** for PostgreSQL (example):

   - `DB_CONNECTION=pgsql`
   - `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`

4. Run migrations and seeders:

   ```bash
   php artisan migrate
   php artisan db:seed
   ```

5. Start the application:

   ```bash
   php artisan serve
   ```

   Default URL: `http://127.0.0.1:8000`

### Docker (Compose)

1. Ensure **`.env`** contains values the Compose file expects: **`APP_KEY`**, **`APP_PORT`** (e.g. `8000` for the host port mapped to the app), **`DB_*`** aligned with the `postgres` service, and **`RUN_MIGRATIONS`** if you want migrations on startup (`true` / `false`). For the `app` container, set **`DB_HOST=postgres`** (the Compose service name) so Laravel resolves the database over the Docker network.

2. Start the stack:

   ```bash
   docker compose up --build
   ```

3. The API is exposed on **`http://localhost:${APP_PORT:-8000}`** (see `docker-compose.yml` ports mapping `${APP_PORT}:8000`).

4. Health check: **`/up`**

5. Seed the database (optional, after containers are healthy):

   ```bash
   docker compose exec app php artisan db:seed
   ```

6. Stop:

   ```bash
   docker compose down
   ```

   Remove the database volume as well:

   ```bash
   docker compose down -v
   ```

**Compose notes**

- Postgres is published as **`${DB_PORT}:5432`** on the host; pick a host port that does not clash with a local Postgres instance.
- Migrations on container start are controlled by **`RUN_MIGRATIONS`** (see your `.env` / Compose environment).

---

## Testing

```bash
php artisan test
```

Feature tests use **`phpunit.xml`** defaults (including SQLite in memory when **`pdo_sqlite`** is enabled). Some migrations use **PostgreSQL-specific** SQL; if SQLite migrations fail, run tests against a **Postgres test database** by overriding `DB_*` for the test run.

---

## API documentation

Interactive API docs are provided via **Scramble** when installed and configured, for example:

- **`/docs/api`** (HTML)
- **`/docs/api.json`** (OpenAPI)

Adjust paths if your `config/scramble.php` or route prefix differs.
