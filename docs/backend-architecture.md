# Backend: DDD and architecture

The Laravel backend lives in `src/`. Its organization applies layered architecture
inspired by Domain-Driven Design (DDD), lightweight CQRS, and separation between
business rules and adapters. This is not intended to be exhaustive tactical DDD;
new code should remain consistent with the patterns already used in the application.

## Layers

```text
src/app/
├── Domain/          # Business model and rules
├── Application/     # Use cases and operation coordination
└── Infrastructure/  # Laravel, Eloquent, Filament, API, console, integrations
```

### Domain

- Contains entities, value objects, domain events, and repository contracts.
- Owns business invariants, not the UI or Laravel/Eloquent implementation details.
- Avoids dependencies on `Illuminate`, Filament, HTTP, SQL, and concrete adapters.
- Validates invariants when entities are created or changed; avoid setters that allow
  invalid states.

### Application

- Expresses use cases through Commands/Queries and their Handlers.
- Coordinates the domain and depends on ports/contracts for external capabilities.
- Defines transaction boundaries and use-case authorization where appropriate.
- Does not contain presentation code or depend on Resources, Pages, or Controllers.
- Keeps handlers focused on one application use case.

### Infrastructure

- Implements persistence, repositories, buses, Laravel services, API, and console
  adapters.
- Translates framework input/output to the types used by Application and Domain.
- Keeps Eloquent and SQL details in persistence adapters.
- HTTP controllers should be thin: validate or transform the request, invoke a use
  case, and build the response. They must not implement business rules.

## Recommended write flow

```text
HTTP / API / Filament
        ↓
Command (Application)
        ↓
Handler (Application)
        ↓
Domain + contracts
        ↓
Infrastructure adapters (for example, an Eloquent repository)
```

Business writes should go through a use case. Do not change business state with
`Model::update()`, direct queries, or business conditionals in Controllers, Filament
Resources/Pages, form callbacks, or actions. The presentation layer may adapt input
and dispatch Commands; the Handler should perform the operation through the domain.

For reads, use Queries/QueryHandlers when application logic or a reusable query is
needed. Presentation-only queries may use Eloquent where the module's existing pattern
calls for it, but must not become business writes.

## CQRS, domain, and tests

- Commands represent an intent to change state; Queries represent data retrieval.
- The `CommandBus` and `QueryBus` in `src/app/Infrastructure/Bus` resolve handlers.
- Domain events represent relevant facts; do not replace them with hidden cross-module
  calls.
- Test domain invariants and behavior with unit tests.
- Test handlers and adapters with application/integration tests, and endpoints or
  panels with Feature tests.
- Prefer explicit dependencies and Application/Domain interfaces so adapters can be
  replaced and use cases tested independently.

## Modules and dependencies

Group code by business context/capability within each layer and avoid generic modules
that accumulate unrelated responsibilities. Dependencies should point toward the
domain: Domain does not depend on Application or Infrastructure; Application may
depend on Domain; Infrastructure implements contracts and connects the framework.

`src/deptrac.php` enforces rules between `Domain`, `Application`, `Infrastructure`,
`Filament`, `Persistence`, and `EloquentModels`. After changing dependencies or adding
a layer, run:

```bash
docker compose exec laravel composer deptrac
```

Use this together with PHPStan/Larastan (`src/phpstan.neon`) and tests. Architectural
exceptions should be intentional, small, and documented; do not weaken global rules
just to silence an incorrect dependency.
