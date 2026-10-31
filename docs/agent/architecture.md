# Architecture and boundaries

## Application model

The application is Laravel 12 / PHP 8.3. It serves several actors from separate route modules and session guards:

| Surface | Route file | Guard / purpose |
| --- | --- | --- |
| Public site | `routes/web.php` | localized landing and legal pages |
| Administration | `routes/admin.php` | `admin`; authenticated, throttled, email-verified management UI |
| Student portal | `routes/student.php` | student-facing authenticated routes |
| Guardian portal | `routes/guardian.php` | `guardian` routes |
| Authentication | `routes/auth.php` | web/student auth flow |
| API | `routes/api.php` | Sanctum-backed student API where present |
| Webhooks | `routes/webhook.php` | payment/provider callback boundary |

Localization routes are wrapped with `mcamara/laravel-localization`; public and admin URLs are locale-prefixed and use localization middleware. Do not add a route outside the appropriate locale/auth/throttle group without a reason grounded in the existing route module.

## Layer responsibilities

```text
Route → Controller → Form Request → Domain Service → Model / external service
                                      ↓
                              Job / notification / export when slow
```

- **Routes** declare middleware, URL/route names, and resource/custom endpoints. Keep the actor’s route module authoritative.
- **Controllers** are orchestration edges: receive a typed Form Request or model binding, call one service operation, and format redirect/view/JSON responses. They should not accumulate validation, query construction, ledger writes, or business workflow branches.
- **Form Requests** own validation and request authorization. Reuse validation patterns from sibling requests, including bilingual field behavior and custom messages.
- **Services** in `app/Services/<Domain>` own use cases, query assembly, DataTable transformations, transactions, cache invalidation, and external integrations. A cross-record business change belongs here.
- **Models** in `app/Models/<Domain>` own relations, casts, scopes, factories, translations, soft-delete traits, and focused model behavior. Keep the domain namespace consistent.
- **Repositories** are not a generic abstraction mandate. The repository layer is intentionally targeted at activity logs: `ActivityLogRepositoryInterface` is bound in `RepositoryServiceProvider`. Do not introduce a repository for every model without a demonstrated boundary need.
- **Jobs/exports/notifications** handle expensive reports asynchronously. Existing export jobs implement `ShouldQueue`, notify the requesting admin, and use `ExportService` for the local `exports/` storage convention.

## Domain layout

| Domain | Main responsibility |
| --- | --- |
| `Academic` | academic years, grades, classrooms, sections, enrolments |
| `Users` | students, guardians, teachers, employees, admins |
| `Students` | promotion history, promotion and graduation workflows, student grades |
| `Finance` | fees/categories, invoices, receipts, vouchers, discounts, currencies, student accounts |
| `Payments` | payment-processor strategy and gateway resolution |
| `LMS` / `Assessments` | subjects, books, teacher assignments, classes, exams and attempts |
| `HR` / `Attendance` | departments, designations, specializations, employee attendance |
| `Schedule` | days, periods, timetables and conflict checks |
| `Reports` / `Exports` | aggregate reports and queued spreadsheet/PDF generation |
| `Settings` / `CMS` / `System` | cached settings, CMS content, roles/permissions, activity logs |

## Patterns that must remain intentional

### Services and transactions

Services such as invoice, receipt, voucher, promotion, and graduation services make multiple related writes inside `DB::transaction()`. Keep the complete invariant in one transaction. Do not split it into controller writes, model events, or several uncoordinated calls.

### Payment gateway strategy

`PaymentGatewayManager` resolves a `PaymentProcessorInterface` implementation by a gateway code from `config/payment-gateways.php`. Processors inherit common behavior from `AbstractPaymentProcessor`; cash, bank transfer, and Stripe are current implementations. Add a gateway by implementing the contract and registering its code/config—not by adding gateway conditionals throughout controllers/services.

### Reports and DataTables

Typical CRUD listings build an eager-loaded Eloquent query in the service and return a Yajra DataTable there. Report services intentionally use query-builder aggregation and database expressions for grouped financial, attendance, and grades data. Preserve database-side aggregation and parameter safety; never transform a report into a per-row application loop.

### Caching and settings

`GeneralSettingService` and `ExternalApiSettingService` cache data for one day and explicitly clear cache on mutation. The global `setting()` helper goes through `GeneralSettingService`. Extend those service paths rather than bypassing caches with ad-hoc queries.

### Audit and permissions

Spatie Activitylog is used on domain models and queried through the activity-log service/repository. Spatie Permission controls admin capabilities. Preserve event/log option intent and authorization checks when altering an audited workflow.

## Data and representation conventions

- Many display attributes (`name`, and similar academic/catalogue fields) use Spatie Translatable JSON data. Never replace them with a single locale string or manually decode JSON in views.
- Models and migrations are organized by domain; new artifacts belong in the nearest established domain folder.
- Factories and seeders exist broadly across domains. New models should receive a factory and a useful seeding path when the feature needs representative data.
- File uploads follow `UploadImageTrait` and the configured public disk. Preserve old-file deletion semantics where the owning service already performs it.
