# School — Agent Operating Guide

This is a production-oriented Laravel 12 school-management system. It is not a starter application. Preserve its domain boundaries, accounting history, localization, authorization, and established Blade UI patterns. Make the smallest coherent change that satisfies the request.

## Start here — required reading before an edit

1. Read [docs/agent/README.md](docs/agent/README.md).
2. Read the document(s) selected by its task map **before** inspecting or changing implementation files.
3. Read the closest existing feature end to end: route, controller, Form Request, service, model/migration, view and its partials/scripts. Reuse that pattern; do not introduce a second architecture for one feature.
4. Check `git status --short` first. Treat unrelated dirty files as user work: do not revert, reformat, or overwrite them.

The documents in `docs/agent/` are the project-specific source of truth. Update the relevant document in the same change only when a durable architectural rule, domain invariant, or directory convention changes. Do not create documentation for ordinary feature work.

## Non-negotiable guardrails

- Keep controllers thin: authorize/validate, delegate to a domain service, then return the response. Put workflow and persistence orchestration in `app/Services/<Domain>`.
- Use dedicated Form Requests for input validation and authorization. Do not put validation arrays in controllers.
- Respect boundaries already in use: services for application workflows, models for relations/scopes/casts, `ActivityLogRepository` only for activity-log persistence, jobs for slow exports, and payment processors for gateway-specific behavior.
- Preserve atomic workflows. Multi-record writes—especially enrolment, promotion/graduation, invoices, receipts, vouchers, and payment callbacks—must remain inside a database transaction at the service boundary.
- Never write a `StudentAccount` ledger row directly from a controller, observer, or view. Follow the finance service workflows. An invoice creates its matching debit; a verified receipt creates its matching credit in base currency, excluding surcharge.
- Do not bypass `PaymentGatewayManager`/`PaymentProcessorInterface`, hard-code gateway codes/secrets, or mark an online payment successful before its callback is verified.
- Preserve soft-delete/archive/restore/force-delete behavior where the feature already has it. Never silently replace it with `delete()` or add a force delete without examining relationships and the existing archive flow.
- Eager-load relations used by views, DataTables, exports, or API responses. Use server-side DataTables in the service layer for existing admin listings. Complex aggregate reports may use the query builder intentionally; do not “simplify” them into N+1 Eloquent loops.
- Keep data localized. Translatable model attributes are JSON via Spatie Translatable; use the existing translation APIs and update both `lang/en` and `lang/ar` for user-facing text.
- Use named routes, route model binding, framework authorization, escaped output, CSRF protection, and the existing guards/middleware. Do not add raw HTML to a DataTable without escaping dynamic values first.
- Do not add dependencies, change package versions, move broad folders, regenerate assets, or make destructive schema/data changes without explicit approval.

## Project shape

| Concern | Primary location |
| --- | --- |
| Route entrypoints | `routes/{web,admin,student,guardian,auth,api,webhook}.php` |
| HTTP boundary | `app/Http/Controllers`, `app/Http/Requests`, `app/Http/Middleware` |
| Domain workflows | `app/Services/{Academic,Finance,Students,Users,LMS,HR,Schedule,Exams,Reports,Settings,System,CMS,Payments}` |
| Domain models | `app/Models/{Academic,Attendance,Assessments,Cms,Finance,HumanResources,Scheduling,Settings,SystemData,Users}` |
| Strategies/contracts/DTOs | `app/Contracts`, `app/Services/Payments`, `app/DTOs` |
| Background work | `app/Jobs`, `app/Exports`, `app/Notifications`, `app/Services/Exports` |
| Schema/test data | `database/migrations`, `database/factories`, `database/seeders` |
| Admin UI | `resources/views/admin` (feature partials/modals plus shared layout scripts) |
| Student/guardian/public UI | `resources/views/{student,guardian,site,components}` |
| Frontend entrypoints | `resources/{css,js}`, `vite.config.js` |
| Localization | `lang/{en,ar}` |

## Laravel and PHP rules

- PHP 8.3/Laravel 12. Use strict, explicit parameter and return types on new code; use constructor property promotion and `readonly` dependencies where appropriate. Always use braces for control structures.
- Follow the local style in the file being changed. Do not opportunistically modernize unrelated legacy code, rename namespaces, or normalize formatting outside task scope.
- Prefer Eloquent relationships, scopes, constrained eager loading, and model factories. Use the query builder only for deliberately complex reporting/aggregation work.
- Use `php artisan make:* --no-interaction` when creating Laravel artifacts; inspect available command options first when uncertain.
- New schema changes are additive migrations. Never edit an applied migration. Preserve every existing column modifier when altering a column, retain constraints/indexes, and write a safe `down()` migration.
- Use `config()` outside config files; never call `env()` in app code. Configuration changes must include cache/invalidation implications.
- Cache-backed settings are invalidated through their services. Do not read around or mutate those caches ad hoc.
- Activity logging is deliberate. Preserve `LogsActivity` configuration and use the repository/service path for activity-log work.

## UI rules

### Admin redesign: binding scope for future sessions

- Before admin redesign work, read [redesing-admin-plan.md](redesing-admin-plan.md) and [desing.md](desing.md). Follow their sequential page queue and acceptance gates.
- This redesign authorizes presentation edits only in `resources/views/admin/**/*.blade.php`. Do not modify backend PHP, routes, translations, tests, external CSS/JS, public assets, dependencies, Vite configuration or other portals. Do not regenerate assets. Documentation/rule changes in this planning task do not authorize future documentation edits during implementation.
- A Blade extension is not permission to change behavior: preserve executable PHP/Blade, authorization, translations/content, routes, forms, data attributes, IDs, JavaScript/Alpine bindings, scripts and plugin configuration. Search CSS-class consumers before changing classes; retain behavioral hooks. Do not hide or remove real content to simplify the design.
- Work on one page with its dependent modal/presentation partials at a time. Shared shell/style changes require regression checks across previously migrated pages. Preserve EN/AR, RTL/LTR, existing dark mode and accessibility.
- If a visual change needs files or behavior outside this scope, defer that part and report the exact constraint. Only an explicit user instruction can widen this redesign scope. These restrictions apply to the admin redesign, not unrelated future tasks.

- The admin interface is established Blade plus Bootstrap-style templates, reusable partials, modal views, server-side DataTables, and `@push('scripts')`. Match that structure and existing route/name casing.
- The landing/auth component layer uses Blade components, Alpine, and Tailwind v4. Reuse an existing component before adding another. Do not migrate an admin screen to a new frontend stack as part of a feature.
- Vite inputs are explicit in `vite.config.js`: `app.css`, `landing.css`, `guardian.css`, and `app.js`. Add an entry only when truly necessary; use the matching layout’s existing `@vite` call.
- Before styling, inspect the sibling view/layout and existing CSS. Keep RTL (`ar`) and LTR behavior, responsive layouts, accessibility, and focus handling intact.
- Do not inline unescaped request/model content into JavaScript or HTML. For server-rendered DataTable HTML, use `e()` for dynamic values and list only intentional columns in `rawColumns()`.

## Quality gate

- For every behavior change, add or update focused Pest coverage unless a meaningful test cannot be written; say why if not. Use factories and test the service/HTTP boundary that owns the behavior.
- Run the narrowest relevant test first, then `php artisan test --compact` when the change has broad impact. Do not delete tests without approval.
- Run `vendor/bin/pint --dirty` before handoff for PHP changes.
- Run `npm run build` when changing frontend assets or Vite configuration.
- Report changed files, verification actually run, and any test/build limitation. Never claim checks that were not run.

## Required tool/skill behavior

- Use Laravel Boost tools when available. Search the installed-version documentation before Laravel, Pest, or Tailwind implementation changes; use the database query/tinker tools for read-only diagnosis as appropriate.
- Activate `laravel-best-practices` for Laravel PHP work, `pest-testing` for any test work, and `tailwindcss-development` for UI/Tailwind work. Read their instructions before acting.
- Do not create ad-hoc verification scripts when a focused Pest test proves the requirement.

## Commands

```bash
php artisan test --compact
php artisan test --compact --filter=RelevantTest
vendor/bin/pint --dirty
npm run build
composer run dev
```

For task-specific decisions and invariants, follow the linked documentation rather than guessing.

<!-- project-harness:start -->
## Agent Harness

This repository uses a portable project harness. Read `.harness/project.json`,
`.harness/features.json`, and `.harness/progress.md` before changing code.

### Work rules

- Work on one feature at a time; do not start another until the current one is verified.
- Inspect existing patterns before editing and keep changes within the active feature.
- Do not claim completion without recorded verification evidence.
- Treat unavailable checks and failed checks as incomplete, not passing.
- Preserve unrelated work and report blockers explicitly.

### Lifecycle

```bash
~/.copilot/skills/project-harness/scripts/harness verify
~/.copilot/skills/project-harness/scripts/harness handoff
```

Review detected commands in `.harness/project.json`; update them when project
tooling changes.
<!-- project-harness:end -->
