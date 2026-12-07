![BLF — Boilerplate Laravel Filament](docs/header.png)

# BLF Stack — Boilerplate Laravel Filament

Docker-based development stack for Boilerplate Laravel Filament (BLF). This
repository contains the stack, infrastructure configuration, application source,
and operational documentation.

## Contents

- [Project overview](#project-overview)
- [Stack and services](#stack-and-services)
- [Requirements](#requirements)
- [Installation](#installation)
- [Access and useful commands](#access-and-useful-commands)
- [Application features](#application-features)
- [REST API](#rest-api)
- [Testing and code quality](#testing-and-code-quality)
- [Architecture documentation](#architecture-documentation)
- [Environment and secrets](#environment-and-secrets)

## Project overview

The stack runs a Laravel application with a Filament administration panel, a
JSON-based REST API, and a MariaDB database. Docker Compose also provides Nginx,
Node/Vite, Supervisor, and Mailpit.

```text
.
├── compose.yml                 # Local services and volumes
├── infrastructure/             # Dockerfiles and service configuration
├── docs/                        # Backend and Filament architecture guidance
└── src/                         # Laravel application (separate Git repository)
```

## Stack and services

| Service | Purpose | Host access |
| --- | --- | --- |
| `laravel` | PHP-FPM application container | Internal port 9000 |
| `nginx` | Web server and application entry point | `http://localhost:8044` |
| `mysql` | MariaDB 10.5 database | Port `3328` |
| `node` | Node.js 20 and Vite asset installation/build | Internal |
| `supervisor` | Background process management | Port `9019` |
| `mail` | Mailpit SMTP and web interface | `http://localhost:8075`, SMTP `1095` |

The PHP image is based on PHP 8.5 FPM and includes the extensions used by the
application, including MySQL and SQL Server drivers. The application declares
compatibility with PHP `^8.3`.

## Requirements

- Docker Desktop or Docker Engine with Docker Compose.
- `make`.
- The application source in `src/`.

## Installation

Run these commands from the repository root.

1. Create local environment files from the safe templates:

   ```bash
   cp .env.example .env
   cp src/.env.example src/.env
   ```

2. Set local database values in the root `.env`: `DB_DATABASE`, `DB_USERNAME`,
   `DB_PASSWORD`, and `DB_ROOT_PASSWORD`. These must be local-only values.

3. In `src/.env`, set `DB_HOST=mysql` and make `DB_DATABASE`, `DB_USERNAME`, and
   `DB_PASSWORD` match the root `.env`.

4. Build and start the services:

   ```bash
   make run
   ```

5. Install PHP dependencies and initialize the application:

   ```bash
   docker compose exec laravel composer install
   docker compose exec laravel php artisan key:generate
   docker compose exec laravel php artisan migrate --seed
   ```

The Node service installs npm dependencies and builds frontend assets on startup.
The Laravel source is bind-mounted from `src/` to `/var/www` in the PHP container.

## Access and useful commands

- Application: <http://localhost:8044>
- Filament administration panel: <http://localhost:8044/admin>
- API documentation (Swagger UI): <http://localhost:8044/api/docs>
- Mailpit: <http://localhost:8075>
- MariaDB from the host: `127.0.0.1:3328`

Open an interactive shell in the Laravel container:

```bash
make app-container
```

Create an application user (the role must already exist):

```bash
docker compose exec laravel php artisan app:create-user "Name" username user@example.com admin
```

## Application features

- Administration UI built with Filament 5 and Livewire 4.
- User and role/permission management with Spatie Laravel Permission.
- JWT authentication and token refresh operations.
- REST API and interactive OpenAPI documentation powered by API Platform Laravel 5.
- Excel exports and PDF generation.
- MariaDB/MySQL persistence and a separate SQL Server data-warehouse connection.
- Application layers for Domain, Application, and Infrastructure, with a lightweight
  Command/Query bus pattern.

## REST API

API Platform discovers resources under `src/app/Infrastructure/ApiResource` and
`src/app/Domain`. The configured API prefix is `/api`; interactive documentation is
available at `/api/docs`.

Implemented authentication operations include:

- `POST /api/auth` — authenticate and obtain tokens.
- `POST /api/auth/refresh` — refresh an access token.

JSON and JSON-LD formats, pagination, Bearer token documentation, and API settings
are configured in `src/config/api-platform.php`. GraphQL is disabled.

## Testing and code quality

Run the PHPUnit suite:

```bash
docker compose exec laravel php artisan test
```

Run a filtered test or a test suite:

```bash
docker compose exec laravel php artisan test --filter=TestName
docker compose exec laravel vendor/bin/phpunit --testsuite=Unit
docker compose exec laravel vendor/bin/phpunit --testsuite=Feature
```

The PHPUnit configuration is `src/phpunit.xml`. Tests use the `boilerplate_test`
database; make sure it exists and that the test database configuration is correct.

Static analysis uses PHPStan/Larastan at level 10:

```bash
docker compose exec laravel vendor/bin/phpstan analyse --memory-limit=1G
```

Check PHP formatting with Pint:

```bash
docker compose exec laravel vendor/bin/pint --test
```

Check dependency security advisories:

```bash
docker compose exec laravel composer audit
```

Check layer dependencies with Deptrac:

```bash
docker compose exec laravel composer deptrac
```

## Architecture documentation

- [Backend architecture: DDD, layers, and use cases](docs/backend-architecture.md)
- [Filament frontend: UI, presentation boundaries, and design practices](docs/frontend-filament.md)
- [Application README](src/README.md)

## Environment and secrets

Use `.env.example` and `src/.env.example` as templates. Local `.env` files, credentials,
database dumps, shell histories, `.claude/`, and `.playwright-mcp/` are excluded from
this repository. Never commit production credentials or real secrets.
