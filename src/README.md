# BLF — Boilerplate Laravel Filament

Reusable Laravel starter application with a Filament administration panel and a REST
API powered by API Platform.

## Contents

- [Features](#features)
- [Technology stack](#technology-stack)
- [Architecture](#architecture)
- [Docker installation](#docker-installation)
- [Configuration and access](#configuration-and-access)
- [REST API](#rest-api)
- [Testing](#testing)
- [Static analysis and quality](#static-analysis-and-quality)
- [Architectural rules with Deptrac](#architectural-rules-with-deptrac)

## Features

- Administration panel built with Filament and Livewire.
- User, role, and permission management with Spatie Laravel Permission.
- JWT authentication and token refresh.
- REST API with automatically generated Swagger UI/OpenAPI documentation.
- Excel exports and PDF generation.
- MariaDB/MySQL database and a separate SQL Server data-warehouse connection.
- PHPUnit unit and feature/integration test suites.
- PHPStan/Larastan static analysis at level 10 and dependency checks with Deptrac.

## Technology stack

- PHP 8.3 or later (the current Docker image is based on PHP 8.5).
- Laravel 13, Filament 5, and Livewire 4.
- API Platform Laravel 5.
- MariaDB 10.5, Nginx, and Docker Compose.
- Node.js 20, npm, and Vite for frontend assets.
- PHPUnit 12, PHPStan/Larastan, Laravel Pint, and Deptrac.

## Architecture

Application code is under `src/app` and separates responsibilities into layers:

```text
src/app/
├── Application/      # Use cases, commands, queries, and handlers
├── Domain/           # Business model and rules
└── Infrastructure/   # Adapters: Filament, persistence, API, and console
```

Deptrac defines `Domain`, `Application`, `Infrastructure`, `Filament`, `Persistence`,
and `EloquentModels` layers, and restricts their allowed dependencies. Its
configuration is in `src/deptrac.php`.

## Docker installation

Requirements: Docker Desktop (or Docker Engine) with Docker Compose and `make`.

From the stack repository root:

```bash
cp .env.example .env
```

Edit the root `.env` and set at least `PROJECT_NAME`, `DB_DATABASE`, `DB_USERNAME`,
`DB_PASSWORD`, and `DB_ROOT_PASSWORD`. These example values are for local development
only and must not be used in production. Prepare the Laravel environment as well:

```bash
cp src/.env.example src/.env
```

In `src/.env`, set `DB_HOST=mysql` and use the same `DB_DATABASE`, `DB_USERNAME`, and
`DB_PASSWORD` values as in the root `.env`. Then build and start the stack:

```bash
make run
```

This builds images and starts `laravel`, `nginx`, `mysql`, `node`, `supervisor`, and
`mail`. The Node image installs npm dependencies and builds assets when it starts.

Install PHP dependencies and prepare the database from the stack root:

```bash
docker compose exec laravel composer install
docker compose exec laravel php artisan key:generate
docker compose exec laravel php artisan migrate --seed
```

Laravel source is mounted from `src/` into `/var/www` in the container. Open an
interactive shell with:

```bash
make app-container
```

## Configuration and access

The root `.env.example` configures the Docker stack; `src/.env.example` contains
Laravel-specific variables. Local `.env` files are ignored by Git. Never commit real
environment files or credentials.

With the ports defined in `compose.yml`:

- Application: <http://localhost:8044>
- Filament panel: <http://localhost:8044/admin>
- API documentation: <http://localhost:8044/api/docs>
- Mailpit: <http://localhost:8075>
- MySQL/MariaDB from the host: port `3328`

Create a user with the Artisan command `app:create-user` (the role must already exist):

```bash
docker compose exec laravel php artisan app:create-user "Name" username user@example.com admin
```

## REST API

API Platform discovers resources under `src/app/Infrastructure/ApiResource` and
`src/app/Domain`. The configured prefix is `/api`; interactive Swagger UI/OpenAPI
documentation is available at `/api/docs`.

Implemented authentication operations:

- `POST /api/auth`: authenticate and obtain tokens.
- `POST /api/auth/refresh`: refresh the access token.

JSON/JSON-LD formats, pagination, Bearer authentication documentation, and API
settings are configured in `src/config/api-platform.php`. GraphQL is disabled.

## Testing

Run the full PHPUnit suite:

```bash
docker compose exec laravel php artisan test
```

Filter by test name or run a specific suite:

```bash
docker compose exec laravel php artisan test --filter=TestName
docker compose exec laravel vendor/bin/phpunit --testsuite=Unit
docker compose exec laravel vendor/bin/phpunit --testsuite=Feature
```

PHPUnit is configured in `src/phpunit.xml` and uses the `boilerplate_test` database
on the MySQL service. Ensure that database exists before running tests.

## Static analysis and quality

PHPStan is configured in `src/phpstan.neon` with Larastan at level 10:

```bash
docker compose exec laravel vendor/bin/phpstan analyse --memory-limit=1G
```

Check PHP formatting with Laravel Pint:

```bash
docker compose exec laravel vendor/bin/pint --test
```

Check dependency security advisories:

```bash
docker compose exec laravel composer audit
```

## Architectural rules with Deptrac

Deptrac checks whether dependencies between layers follow the rules in
`src/deptrac.php`. The `composer deptrac` script is defined in `src/composer.json`:

```bash
docker compose exec laravel composer deptrac
```

The main rules keep the domain isolated, prevent Application from depending on
adapters, and allow Filament to invoke use cases and represent Eloquent models without
placing business writes in the UI layer.
