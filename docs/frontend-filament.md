# Administrative frontend: Filament

In this application, “frontend” primarily means the Filament and Livewire
administration panel. Panel and component code lives under
`src/app/Infrastructure/Filament`.

## Presentation responsibilities

- Resources describe navigation, forms, tables, and UI actions.
- Pages and Widgets compose screens and adapt user interactions.
- HTTP controllers coordinate requests and responses; they are not a place for
  business rules or direct write access to models.
- Filament components, callbacks, and Actions may validate/normalize presentation
  input and dispatch a use case. They must not become implicit business services.

## Writes and actions

For creating, updating, deleting, or performing a business operation:

1. Collect and validate input in the presentation layer.
2. Build the appropriate Application Command.
3. Dispatch it through `CommandBusInterface`.
4. Keep rules, invariants, and coordination in the Handler and Domain.
5. Present the result or errors in a way that makes sense for Filament.

Do not implement business logic in `action()`, `using()`, closures, Controllers, or
Pages. Avoid direct Eloquent writes from those locations as well. Actions should be
small, explicit, and delegate to a use case.

For reads, use Queries and `QueryBusInterface` when a reusable application use case is
appropriate. Presentation-only read requirements may adapt query results but must not
change domain state.

## Forms, tables, and validation

- Use declarative Filament components and configure field validation alongside fields.
- Treat form validation as UI feedback, not a replacement for Domain invariants or
  use-case validation.
- Use consistent labels, actionable messages, and suitable locale formats (the
  application is configured for Spanish).
- Keep tables focused on users' tasks; paginate collections and avoid N+1 queries.
- Confirm destructive operations, explain their impact, and provide accessible
  success/error feedback.
- Enforce authorization on the server/policies; hiding a button is not access control.

## Visual design and UX

- Prioritize clear hierarchy, scanability, and consistency across Resources.
- Group fields by purpose and avoid long forms without clear sections or steps.
- Use primary actions sparingly and distinguish destructive actions visually.
- Keep interfaces responsive, keyboard accessible, and clear about labels and states.
- Prefer native Filament APIs over custom CSS/components when they meet the need. If
  customization is necessary, encapsulate styles and avoid coupling to internal markup.
- Reuse navigation, iconography, spacing, and feedback patterns across the panel.

## Testing and review

- Test permissions, primary flows, validation errors, and sensitive operations with
  Filament Feature tests.
- Keep use cases testable independently of the panel.
- Review actions to ensure they do not write directly or concentrate domain logic.
- Run Pint, PHPStan, tests, and Deptrac before integration.

Project examples include `CustomerResource`, `ProductResource`, `OrderResource`, and
their Pages under `src/app/Infrastructure/Filament/Resources`. Some existing
callbacks dispatch Commands directly; new code should preserve that boundary and
extract complex coordination into Application use cases.
