# School — Engineering Instructions

This is a mature Laravel 12 school-management application. Preserve existing architecture and domain behavior. Make narrow, evidence-based changes; do not treat the repository as a blank Laravel application.

## Required orientation

Before editing, read [docs/agent/README.md](docs/agent/README.md), then the documents it selects for the task. Inspect the closest complete sibling feature (route → controller → Form Request → service → model/migration → view/partials) before choosing a pattern. Check `git status --short`; unrelated changes belong to the user.

## Critical rules

- Controllers coordinate only; Form Requests validate/authorize; domain services own use cases and multi-model writes.
- Maintain the existing service domains, payment strategy (`PaymentGatewayManager` + `PaymentProcessorInterface`), targeted activity-log repository, queued export jobs, and Blade partial/component architecture. Do not introduce competing patterns casually.
- Keep finance and academic history correct: ledger entries are created/deleted by their finance services inside transactions; invoices debit the student ledger; verified receipts credit its base amount only (not surcharge). Do not process online payments as successful before callback verification.
- Preserve soft deletes, archival, restoration, audit logging, translation data, guards, route middleware, permission checks, and database foreign-key intent.
- Prevent N+1 queries with eager loading. Keep existing server-side DataTables in services. Query-builder aggregate reports are intentional and should not become in-memory loops.
- Use named routes, route model binding, CSRF, escaped output, and Laravel authorization. Do not add unsafe raw DataTable HTML.
- Existing user-facing text is bilingual. Update `lang/en` and `lang/ar`; translatable model fields use Spatie’s JSON translation APIs.
- Do not alter applied migrations, dependencies, package versions, broad directory structure, or user-owned dirty files without approval.

## Implementation and verification

- Follow local code conventions; use explicit types, constructor promotion, braces, Form Requests, Eloquent relations, transactions, and additive reversible migrations.
- Respect the established frontend split: admin Blade/partials/modals/DataTables versus landing/auth Blade components with Alpine/Tailwind. Preserve RTL and the explicit Vite entrypoints.
- Add/update focused Pest tests for changed behavior, run relevant tests, `vendor/bin/pint --dirty` for PHP, and `npm run build` for frontend changes. State exactly what you ran.
- Use installed-version Laravel/Pest/Tailwind documentation and the relevant project skill before implementing in those areas.

## Detailed project map

- [Documentation index and task map](docs/agent/README.md)
- [Architecture and boundaries](docs/agent/architecture.md)
- [Domain invariants](docs/agent/domain-invariants.md)
- [Backend implementation playbook](docs/agent/backend-workflow.md)
- [Blade, frontend, and localization rules](docs/agent/frontend.md)
- [Testing and verification](docs/agent/verification.md)
