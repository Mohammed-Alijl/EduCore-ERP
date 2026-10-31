# Agent documentation index

This directory records the project’s **existing** architecture and the rules for changing it safely. It is deliberately split so an agent can load the relevant context rather than a large generic instruction file.

Read this file first. Then use the task map below and inspect a complete adjacent feature before editing.

## Task map

| If the task involves | Read first |
| --- | --- |
| Any implementation, an unfamiliar feature, routes, controllers, services, or models | [Architecture and boundaries](architecture.md) and [Backend workflow](backend-workflow.md) |
| Students, enrolment, promotion, graduation, fees, invoices, receipts, vouchers, payment gateways, settings, or audit trails | [Domain invariants](domain-invariants.md) before any code |
| Blade, DataTables, modal forms, JavaScript, CSS, Tailwind, Alpine, landing pages, or translated text | [Frontend, Blade, and localization](frontend.md) |
| Migrations, query performance, queues/exports, automated tests, formatting, or build checks | [Backend workflow](backend-workflow.md) and [Testing and verification](verification.md) |
| A change to a durable project convention | Update the relevant document here in the same change |

## First-pass map

```text
routes/                 HTTP entrypoints split by actor/surface
app/Http/               controllers, requests, middleware
app/Services/           application workflows grouped by domain
app/Models/             Eloquent models grouped by domain
app/Services/Payments/  strategy implementations for payment gateways
app/Jobs + Exports/     queued report generation and delivery
resources/views/        admin, student, guardian, site, and reusable components
resources/{js,css}/     explicit Vite assets
lang/{en,ar}/           bilingual UI copy
database/               migrations, factories, seeders
```

## Documentation maintenance

Update these files only when the application’s enduring structure, invariants, or engineering workflow changes. A normal CRUD feature, a one-off bug fix, or a local implementation detail does not need a new document. Keep statements factual, link to the owning code where useful, and remove rules that cease to be true.
