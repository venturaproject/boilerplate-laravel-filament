# Agent instructions

## Working rules

- Follow the most specific `AGENTS.md` that applies to the files being changed;
  more local instructions supplement these repository rules.
- Keep changes within the requested scope. Avoid unrelated refactors and review the
  final diff for accidental changes.
- Consult backend or Filament guidance only when changing those areas. Treat the
  focused guides as the source of truth; do not duplicate all their details here.

## Repository boundaries

- This repository contains the complete project snapshot: Docker stack and
  infrastructure at the root, application source under `src/`, and documentation.
- A pre-existing nested Git history is present locally in `src/.git`; it is ignored
  and must not be added to the root repository. Do not initialize, reset, reconfigure,
  or otherwise rewrite that nested history.
- Root Git tracks the `src/` working tree. Keep changes scoped to the user's request
  and distinguish application changes from stack changes in summaries.

## Safety and local configuration

- Never read, print, copy into documentation, or commit real `.env` values or other
  secrets. Use `.env.example` files as templates and placeholder values only.
- Keep `.playwright-mcp/`, `.claude/`, local environment files, shell histories, and
  database dumps out of Git.
- Do not delete, overwrite, or move persistent data without explicit authorization.
- Before modifying Compose services, inspect existing volumes, ports, networks, and
  service dependencies. Validate configuration with
  `docker compose --env-file .env.example config --quiet` when possible.
- Do not start, stop, recreate, or migrate running services unless the task requires
  it or the user explicitly asks.

## Backend and Filament guidance

- Before backend changes, read `docs/backend-architecture.md` for the layer
  boundaries and existing DDD/CQRS patterns.
- Before Filament UI changes, read `docs/frontend-filament.md` for presentation,
  design, accessibility, and testing guidance.
- Preserve inward dependency direction: Domain stays independent, Application
  coordinates use cases, and Infrastructure provides framework/adaptor details.
- Keep Controllers, Filament Resources/Pages, callbacks, and UI Actions thin. They
  may adapt input and dispatch use cases, but must not own business logic or perform
  direct business writes.
- Respect the existing Deptrac rules in `src/deptrac.php`; do not weaken architecture
  rules merely to make an analysis pass.
- Treat these as rules for incremental changes, not permission for unrelated rewrites.
  Do not assume the documented architecture is fully implemented everywhere; verify
  existing code and call out legacy exceptions.

## Documentation and verification

- Write and maintain repository documentation in English. Keep the root `README.md`
  as the primary stack overview and link to focused guides in `docs/`.
- Use concise, accurate statements and verify commands, ports, service names, paths,
  and dependency versions against the current configuration before documenting them.
- For stack-only edits, run relevant Compose validation and `git diff --check`.
- For application edits, use the Laravel project's tests and quality tools where
  practical, without changing unrelated files.
- Do not create commits unless the user asks.
