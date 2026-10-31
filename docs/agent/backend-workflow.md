# Backend implementation playbook

## Safe implementation sequence

1. Identify the actor and route module. Read the route, its controller, request, service, model, migration, and closest view as one feature slice.
2. State the owning domain and preserve that namespace. Reuse existing service operations or add a focused method to the owning service.
3. Add/update the appropriate Form Request. Keep controllers limited to dependency injection, delegation, and response handling.
4. Build queries with eager loading for every relation read by a view, DataTable callback, export, API resource, or later service step.
5. Put a multi-row write in `DB::transaction()` at the service boundary. Model the rollback/delete path as carefully as the create path.
6. Add the named route in the relevant middleware/locale/guard group. Preserve resource route naming conventions and route model binding.
7. Add localized labels/messages, reuse an existing view structure, then write focused tests.

## Database and Eloquent

- Inspect the original migration and current constraints before changing a table. Foreign-key delete behavior is domain intent, not incidental boilerplate.
- Add a new timestamped migration for every schema change. Its `down()` must reverse only its own changes. Never edit historical migrations.
- When altering a Laravel column, repeat every existing modifier (nullable/default/precision/index-related requirements) so it is not silently lost.
- Add indexes for demonstrated query patterns, especially scope/filter columns used by DataTables and reports; do not add speculative indexes blindly.
- Use Eloquent relations with return types for normal domain work. Define casts for booleans, dates, decimals, and JSON where the model convention uses them.
- Use `with()`, `load()`, relation constraints, `exists()`, `withCount()`, chunking, or cursor strategies appropriate to the use case. Never call a relation in a loop where an eager load would serve.
- Existing report services use `DB::table` and raw expressions for grouped, aggregate SQL. Keep that work parameterized, localized safely, and database-side.

## Validation, authorization, and error handling

- Match the sibling feature’s request class and validation syntax. Form Request authorization should reflect the route’s actor/permission model rather than a controller-side afterthought.
- Use route model binding and named-route redirects. Preserve old input and the established translated flash-message style on failure.
- Keep authorization close to the HTTP boundary and preserve `auth:admin`, `admin.verified`, throttling, signed URL, and permission middleware already protecting routes.
- Validate IDs and relationship compatibility. For example, never accept a section/classroom/grade combination without the same relationship checks used by comparable academic forms/services.
- Use exceptions for exceptional domain failures and let the existing exception/response conventions handle them. Do not swallow transaction, gateway, or export exceptions.

## Service design

- Prefer one service method per meaningful business operation: e.g. create/delete receipt, promote/rollback student, generate report dataset.
- Services may return a model, typed DTO, builder, DataTable response, or small lookup array where that is the local convention. Avoid an artificial generic response wrapper.
- Keep external provider knowledge inside the relevant gateway/provider service. Depend on contracts where polymorphism exists.
- Clear relevant cache through the owner service immediately after a successful persistent setting/configuration mutation.
- Avoid hidden writes in view composers, accessors, scopes, or generic model events when an explicit service workflow already conveys the business event.

## Queue, file, and integration work

- Use `ShouldQueue` for long-running exports/PDF work. Follow the existing job conventions: retries, timeout/backoff, `failed()` notification/logging, and tags.
- Generate/download/clean report files only through `ExportService` and its `local` `exports/` convention unless an approved storage architecture change is required.
- Use the public-disk upload trait/service pattern for image uploads and delete superseded files only after the owning record flow has succeeded.
- For webhooks, validate provider signatures and use processor callback verification. Design persistence to tolerate provider retries without duplicate finance records.

## Creating files and dependencies

- Use `php artisan make:* --no-interaction` for Laravel artifacts, after checking available options where necessary. Place the result in the established domain namespace, then adapt it to local conventions.
- Do not add Composer/NPM dependencies or change versions without user approval. Check installed capabilities first; this project already has Laravel Localization, Spatie Translatable/Permission/Activitylog, Yajra DataTables, Maatwebsite Excel, Browsershot, Stripe, Alpine, ApexCharts, and Tailwind.
- Do not introduce new base folders or a new architectural layer without approval. A new service/domain class is appropriate only when it has a clear owner and does not duplicate an existing service.
