# Library System API

Laravel REST API for a library management system.

## Docker Setup

This repository includes a hardened local Docker setup with:

- `app` service (Laravel API on port `8000`)
- `postgres` service (PostgreSQL on port `5432`)
- healthchecks for both services
- persistent Postgres data volume
- startup entrypoint that waits for DB and can auto-run migrations

### Prerequisites

- Docker Desktop (or Docker Engine + Compose)

### Start Services

```bash
docker compose up --build
```

API base URL:

- `http://localhost:8000`

Health endpoint:

- `http://localhost:8000/up`

### Stop Services

```bash
docker compose down
```

To also remove volumes:

```bash
docker compose down -v
```

## Notes

- Compose uses `${VAR}` substitution with safe defaults directly in `docker-compose.yml`.
- Docker uses dedicated variables to avoid conflicts with local Laravel `.env` values:
  - `DOCKER_DB_CONNECTION`, `DOCKER_DB_HOST`, `DOCKER_DB_PORT`, `DOCKER_DB_DATABASE`, `DOCKER_DB_USERNAME`, `DOCKER_DB_PASSWORD`
  - `DOCKER_POSTGRES_DB`, `DOCKER_POSTGRES_USER`, `DOCKER_POSTGRES_PASSWORD`
- Host port publishing is controlled by `POSTGRES_PORT` (default: `5432`).
- You can override these via shell environment variables.
- Migrations are controlled by `RUN_MIGRATIONS` (default: `true`).


run - to seed
docker compose exec app php artisan db:seed