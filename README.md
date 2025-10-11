# Blog API — DDD Laravel 12 (Docker/Sail)

A clean, Domain‑Driven Laravel 12 API with Sanctum auth, Pest tests, PHPStan static analysis, and auto‑generated OpenAPI docs via Scramble.

---
[![PHPStan](https://github.com/hardcod3r/laravel-rest-blog/actions/workflows/phpstan.yml/badge.svg)](https://github.com/hardcod3r/laravel-rest-blog/actions/workflows/phpstan.yml)
[![Tests](https://github.com/hardcod3r/laravel-rest-blog/actions/workflows/tests.yml/badge.svg)](https://github.com/hardcod3r/laravel-rest-blog/actions/workflows/tests.yml)
[![Pint](https://github.com/hardcod3r/laravel-rest-blog/actions/workflows/pint.yml/badge.svg)](https://github.com/hardcod3r/laravel-rest-blog/actions/workflows/pint.yml)
[![Security Audit](https://github.com/hardcod3r/laravel-rest-blog/actions/workflows/security.yml/badge.svg)](https://github.com/hardcod3r/laravel-rest-blog/actions/workflows/security.yml)
[![Composer Validate](https://github.com/hardcod3r/laravel-rest-blog/actions/workflows/composer-validate.yml/badge.svg)](https://github.com/hardcod3r/laravel-rest-blog/actions/workflows/composer-validate.yml)

[![codecov](https://codecov.io/github/hardcod3r/laravel-rest-blog/graph/badge.svg?token=RK3MQ2EDT9)](https://codecov.io/github/hardcod3r/laravel-rest-blog)
## Quickstart (Docker + Sail)

> Requirements: Docker Desktop (or Docker Engine + Compose). No local PHP needed.

```bash
# 1) Clone
git clone https://github.com/hardcod3r/laravel-rest-blog blog-api
cd blog-api

# 2) Copy env
cp .env.example .env

# 3) Install Composer deps inside Sail (no local PHP required)
docker run --rm   -u "$(id -u):$(id -g)"   -v "$(pwd)":/var/www/html   -w /var/www/html   laravelsail/php84-composer:latest   composer install --no-interaction --prefer-dist --no-progress

# 4) Bring containers up
./vendor/bin/sail up -d

# 5) Generate app key
./vendor/bin/sail artisan key:generate
```

### Sail alias (optional)
Add this to your shell profile to use `sail` as a short alias:
```bash
alias sail='[ -f sail ] && bash sail || bash vendor/bin/sail'
```
Then you can use `sail` instead of `./vendor/bin/sail`:

```bash
sail up -d
sail artisan key:generate
```

### Environment
Default Sail DB settings (already in `.env.example`):
```
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=sail
DB_USERNAME=sail
DB_PASSWORD=password
```

---

## One‑shot install: migrate fresh + seed

Run the provided command to reset and seed the DB:

```bash
sail artisan app:install --force
```
- `--force` allows running in non‑local envs (e.g., CI).
- Uses `migrate:fresh` then `db:seed`. You can pass `--database=` and `--class=` if needed.

---

## Tests (Pest)

Run the full Feature + Unit suite:
```bash
sail artisan test
# or
sail test --testsuite=Feature
```

Common filters:
```bash
sail test --filter=PostsReadTest
```

---

## Static Analysis (PHPStan)

```bash
sail php -d memory_limit=1G vendor/bin/phpstan analyse --no-progress
```
- Configure `phpstan.neon` at project root (recommended level 10–max).

---

## API Documentation (OpenAPI + Scramble)

- Human‑readable UI: `http://localhost/docs/api`
- Machine‑readable JSON: `http://localhost/docs/api.json`

### Postman
Import the OpenAPI JSON directly via URL:
```
http://localhost/docs/api.json
```
Authentication:
- Obtain a token via `POST /api/auth/login` or `POST /api/auth/register`.
- Use header `Authorization: Bearer <token>` for secured endpoints.



---

## Architecture: DDD in brief

This codebase follows the Dependency Rule: **outer layers depend on inner layers**, never the opposite.

```
Domain (Core)  ←  Application  ←  Infrastructure  ←  Interface (HTTP)
```

### Domain
- **Entities** and **Value Objects** that encode business rules.
- **Repository Interfaces** that express required persistence behavior.
- **Policies / Domain Services** when logic spans entities.
- Pure PHP. No framework imports.

### Application
- **Use Cases / Services** orchestrating domain operations.
- Transaction boundaries, validation at the application level, events.
- Depends only on **Domain** abstractions.

### Infrastructure
- **Framework adapters**: Eloquent models, repository implementations, mappers.
- **Providers**, factories, observers, external clients (HTTP, queues).
- Converts persistence details to domain objects. Depends on **Application** and **Domain** as needed.

### Interface (HTTP)
- **Controllers**, **FormRequests**, **Resources** (transformers), routing.
- Input/Output only. No business logic.
- Calls **Application** services. Uses **Resources** to shape responses.

**Separation of concerns**
- Business rules live in **Domain**.
- Use‑case flow in **Application**.
- Database and I/O in **Infrastructure**.
- HTTP edges in **Interface**.

This design enables testable, replaceable infrastructure and a stable domain model, while keeping controllers slim and focused.

---

## Local Developer Tasks

```bash
# Up / down
sail up -d
sail down

# Refresh DB + seed
sail artisan app:install --force

# Run tests
sail artisan test

# PHPStan
sail php -d memory_limit=1G vendor/bin/phpstan analyse

# (Optional) Format with Pint (if installed)
sail vendor/bin/pint
```

---
## API Playground (CLI)

An interactive CLI playground for all `api/*` endpoints built with **Laravel Prompts**.  
It lets you set a base URL, log in as an existing user from the database (with a default password), fetch a Bearer token, and test endpoints with path params, query strings, headers, and JSON bodies.  
Responses include HTTP status, headers, formatted JSON, and a ready-to-copy cURL command.  
Session and history are stored locally for convenience.

![image](screens/1.png)
![image](screens/2.png)
---

### Start playground
- Run command: `sail artisan playground`

---
## CI (GitHub Actions)

Two workflows are included:

- **tests.yml** — spins up MySQL service, installs deps, migrates, and runs Pest
- **phpstan.yml** — runs static analysis

They trigger on pushes and pull requests.

---


## Troubleshooting

- **419 / CSRF** in docs “Try it”: use Bearer token; API routes do not require CSRF.
- **MySQL connection**: ensure containers are healthy; `DB_HOST=mysql`, `DB_USERNAME=sail`, `DB_PASSWORD=password`.
- **Port conflicts**: change published ports in `docker-compose.yml` generated by Sail.
- **Key missing**: run `sail artisan key:generate`.
- **Permissions**: on Linux, run Composer as your UID (as shown above) to avoid root‑owned files.

---

