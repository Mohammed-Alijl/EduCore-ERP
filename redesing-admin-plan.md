# Admin redesign implementation plan

Status: planning complete; all implementation steps pending. Branch: `docs/admin-redesign-plan`.
Design contract: [desing.md](desing.md). Preserve the requested filenames.

## Objective and absolute boundary

Restyle the admin workspace into a restrained, consistent school operations interface without changing information or behavior. Implementation edits are restricted to `resources/views/admin/**/*.blade.php`, including a presentation-only shared style partial when necessary. No other application files may change under this redesign authorization.

Inside allowed Blade files, preserve byte-for-byte where practical: PHP/Blade expressions and control flow, variables, loops, authorization directives, translation keys and text, route/asset expressions, includes except the explicit style-only include, CSRF/method fields, forms and their contracts, IDs, names, values, href/action attributes, data attributes, JS/Alpine bindings, script blocks, chart configuration and shared script partials. Existing CSS classes can be JS hooks: search their consumers before removing or renaming them. Prefer adding presentation classes. Do not rearrange form controls, table columns, navigation or workflow steps. Do not reformat whole files.

Allowed changes: static presentation classes, static decorative styles, narrowly necessary noninteractive wrappers and CSS in Blade style sections/one shared style partial. New wrappers require checking descendant selectors, plugin DOM assumptions, focus order and responsive behavior. Do not alter dynamic style expressions (progress widths, computed values, etc.). Do not remove existing elements or hide actual content. If a desired visual result requires forbidden changes, record it as deferred and finish the safe styling work; do not widen scope.

Documentation created in this planning task is a one-time exception to the future Blade-only implementation boundary. Updating rules, tests, tracking files or this plan in future implementation sessions requires separately stated authorization. Existing tests and browser checks may be run read-only; do not generate tracked assets or test files as a workaround.

## Evidence available

Working tree was clean before planning. Source inspected: admin layout/head/sidebar/header and alternate auth shell, dashboard, Academic grades listing with modal/script wiring, invoice print layout, asset cascade/font declarations and the full admin Blade path inventory. No application code changed. No authenticated browser baseline was available during planning; all visual targets remain to be verified against real pages.

This plan does not claim a full end-to-end audit of every feature. Before editing each page, follow `docs/agent/README.md`, inspect its route, controller, Form Request, service, model and relevant views/scripts read-only, and record the actual render/data flow. Read `architecture.md`, `backend-workflow.md` and relevant domain invariants first when tracing those implementation layers. No backend cleanup is authorized.

## Phase 0 — baseline and exact scope

1. Read AGENTS, frontend rules, design spec and this plan. Check branch, status and existing diffs; preserve unrelated work.
2. Choose exactly one row from the queue. List exact Blade paths, including dependent modals and partials, before editing. Identify permission variants and shared dependencies.
3. Capture authenticated EN/AR screenshots in both themes and representative viewports. Record existing problems separately; do not silently fix functional defects.
4. Record visible fields, columns, actions, permissions, routes, form contracts, IDs and JS hooks. Inspect CSS load order, feature assets, inline styles, chart scripts and body-mounted plugin widgets.
5. Use existing safe test accounts/fixtures. Never seed/reset the production database or complete real financial/deletion workflows for visual QA. Use an isolated test environment for writes. If access is unavailable, mark visual/interaction checks blocked, not passed.

## Phase 1 — shared shell and style foundation

Create a minimal shared Blade style partial and include it after the existing stylesheet links; preserve existing theme initialization and asset order. Scope all tokens/rules using explicit opt-in classes as specified in desing.md. Style the authenticated shell only: sidebar, header, content canvas and footer. Preserve navigation order, branding assets, role visibility, notification/profile/locale/theme/fullscreen interactions and all collapse hooks.

Before accepting the shell, check the dashboard, one table, one modal, student records, finance and reports in both locales/themes. Check authentication and independent print/PDF output for accidental bleed. Shared shell changes have broad impact even when the diff is small.

## Phase 2 — dashboard pilot

Restyle `admin/index.blade.php`: plain heading, neutral KPI cards, consistent sections, restrained borders and spacing. Preserve each metric, growth sign, date, academic-year display, chart/sparkline ID, data binding, link and existing content. Neutralize decorative CSS motion and glass/gradient treatment without removing JS bindings. Preserve functional loading feedback. Chart configuration and JS-driven decoration that cannot safely be styled remain documented exceptions.

Review screenshots of this pilot against the specification before adopting its styling across pages. Do not use the pilot to create a second layout or a new component system.

## Phase 3 — page-by-page queue

Each row is a separate work item; do not batch whole domains. For a row, include its existing add/edit/show modals and presentation partials in the same review. An archive or secondary screen gets its own row. Reuse established shared styles; do not clone the pilot CSS into each feature. All paths below are relative to `resources/views/admin/`.

| Order | Page | Status |
| --- | --- | --- |
| 01 | `Academic/academic_years/index.blade.php` | Pending |
| 02 | `Academic/classrooms/archived.blade.php` | Pending |
| 03 | `Academic/classrooms/index.blade.php` | Pending |
| 04 | `Academic/grades/archived.blade.php` | Pending |
| 05 | `Academic/grades/index.blade.php` | Pending |
| 06 | `Academic/sections/archived.blade.php` | Pending |
| 07 | `Academic/sections/index.blade.php` | Pending |
| 08 | `Academic/subjects/archived.blade.php` | Pending |
| 09 | `Academic/subjects/index.blade.php` | Pending |
| 10 | `CMS/index.blade.php` | Pending |
| 11 | `CMS/legal/edit.blade.php` | Pending |
| 12 | `CMS/legal/index.blade.php` | Pending |
| 13 | `CMS/sections/edit.blade.php` | Pending |
| 14 | `Exams/exams/attempts.blade.php` | Pending |
| 15 | `Exams/exams/index.blade.php` | Pending |
| 16 | `Finance/currencies/index.blade.php` | Pending |
| 17 | `Finance/fee_categories/index.blade.php` | Pending |
| 18 | `Finance/fees/index.blade.php` | Pending |
| 19 | `Finance/invoices/index.blade.php` | Pending |
| 20 | `Finance/payment_gateways/index.blade.php` | Pending |
| 21 | `Finance/payment_vouchers/index.blade.php` | Pending |
| 22 | `Finance/receipts/index.blade.php` | Pending |
| 23 | `Finance/student_discounts/index.blade.php` | Pending |
| 24 | `HR/attendances/index.blade.php` | Pending |
| 25 | `HR/departments/index.blade.php` | Pending |
| 26 | `HR/designations/index.blade.php` | Pending |
| 27 | `HR/specializations/index.blade.php` | Pending |
| 28 | `LMS/library/index.blade.php` | Pending |
| 29 | `LMS/online_classes/index.blade.php` | Pending |
| 30 | `LMS/teacher_assignments/index.blade.php` | Pending |
| 31 | `Reports/attendance/index.blade.php` | Pending |
| 32 | `Reports/finance/outstanding_balances.blade.php` | Pending |
| 33 | `Reports/grades/index.blade.php` | Pending |
| 34 | `Schedule/class_periods/index.blade.php` | Pending |
| 35 | `Schedule/timetables/index.blade.php` | Pending |
| 36 | `Settings/days_of_week/index.blade.php` | Pending |
| 37 | `Settings/external-api/index.blade.php` | Pending |
| 38 | `Settings/general/index.blade.php` | Pending |
| 39 | `Students/graduations/index.blade.php` | Pending |
| 40 | `Students/promotions/history.blade.php` | Pending |
| 41 | `System/activity_logs/index.blade.php` | Pending |
| 42 | `System/activity_logs/show.blade.php` | Pending |
| 43 | `System/roles/create.blade.php` | Pending |
| 44 | `System/roles/edit.blade.php` | Pending |
| 45 | `System/roles/index.blade.php` | Pending |
| 46 | `Users/admins/index.blade.php` | Pending |
| 47 | `Users/employees/archived.blade.php` | Pending |
| 48 | `Users/employees/index.blade.php` | Pending |
| 49 | `Users/guardians/archived.blade.php` | Pending |
| 50 | `Users/guardians/index.blade.php` | Pending |
| 51 | `Users/students/archived.blade.php` | Pending |
| 52 | `Users/students/grades.blade.php` | Pending |
| 53 | `Users/students/index.blade.php` | Pending |
| 54 | `Users/students/promotions.blade.php` | Pending |
| 55 | `Users/teachers/archived.blade.php` | Pending |
| 56 | `Users/teachers/index.blade.php` | Pending |

Queue order starts with Academic reference screens, then CMS, Exams, Finance, HR, LMS, Reports, Schedule, Settings, student lifecycle, System and Users. Keep high-risk finance and student lifecycle screens isolated. Roles create/edit are independent pages; preserve permission trees and their scripts. CMS field partials must preserve input indexes and saved-content contracts. Report charts/scripts and action partials may be dependencies but are not permission to edit script logic. Confirm every route's rendered page appears in the inventory before implementation; filenames alone do not prove route coverage.

## Phase 4 — separately reviewed surfaces

After the authenticated workspace passes, review `Auth/profile.blade.php` as its own item. Login, forgot/reset password, verify email, `master2`, 403/404/500, finance print documents, report `pdf_view` files and attendance `_print_attendance` remain deferred. They need explicit scope selection, isolated screenshots and output-specific checks before styling. Do not apply screen tokens indiscriminately to print/PDF output, or change PDF dimensions/page breaks/content. Shared header styles must not unintentionally restyle auth pages.

## Per-page acceptance gate

A page passes only when all applicable items have recorded evidence:

- Diff includes only declared admin Blade paths and presentation changes; review script blocks, directives, route expressions and form attributes against the baseline. Search changed classes/DOM wrappers for JS consumers. `git diff --check` passes.
- All existing facts, headings, fields, table columns, totals and actions remain; nothing is invented, removed, reordered or hidden for appearance.
- EN/AR, light/dark screenshots at 1440, 1024, 768, 390 and 320px show readable content, sane wrapping, no page-level horizontal overflow and no clipped modal actions. Include 200% zoom and a short-height phone check.
- Keyboard focus is visible; tab order, menus, sidebar, modal open/close/escape/return focus and existing accessible names still work. Verify long names, empty states, errors, loading, disabled and validation states using available safe fixtures.
- Existing DataTable search/sort/pagination/filters, export controls, AJAX actions, Select2, datepickers and chart tooltips still operate where present. No new console errors or failed requests compared with baseline.
- Links and permissions match baseline for representative authorized/restricted users. Preserve archive/restore/confirmation affordances. Exercise write flows only in isolated test data with existing tests or established QA procedures.
- Run the narrowest relevant existing test first; shared shell/style changes warrant the existing full suite (`php artisan test --compact`). Tests passing do not substitute for browser checks. Do not add snapshot tests that merely mirror CSS.
- Use `php artisan view:cache` only in a local/test environment to check Blade compilation; clear local compiled views afterward with `php artisan view:clear`. Compilation does not validate runtime data or interactions.

Pure style changes introduce no intentional behavior change, so existing tests plus browser regression are the default. A discovered behavior defect is a separate task requiring focused Pest coverage and its own authorization. No test-file edits are permitted in the styling-only task.

Do not run Pint across Blade or unrelated dirty PHP. No external asset/Vite changes are allowed, so asset regeneration is not part of this rollout. If a separately authorized change touches frontend assets, the project build requirement applies. The harness verify command includes an asset build: inspect it before running; do not invoke it blindly under a Blade-only/no-regeneration scope. Record actual targeted evidence and unavailable checks in the session handoff rather than claiming the harness passed.

## Session handoff and rollback

Finish one page before starting another. In the final session handoff state: page and exact paths, before/after evidence locations, commands and actual results, locale/theme/viewport cases, limitations, outstanding CSS/JS constraints, and next pending row. Do not mark a page complete if required browser access or checks were unavailable. Future sessions use this handoff plus the queue; updating tracked progress documents needs separate authorization under the strict Blade-only rule.

Keep one reviewable diff per page; do not commit, push or merge unless asked. Roll back only that task's own presentation hunks after inspecting the diff; never reset unrelated work. If a shared rule regresses an earlier page, fix the shared cause, rerun affected-page checks and stop advancing the queue until resolved. Existing backend correctness always takes priority over visual uniformity.

## Definition of completion

The chosen authenticated pages meet the design spec and acceptance gate, all required checks have evidence, protected logic/data contracts match the baseline, only authorized Blade files changed during implementation, and deferred surfaces/constraints are explicitly listed. Documentation completion in this branch does not mean redesign implementation or browser verification is complete.

## Planning verification record

- Created branch `docs/admin-redesign-plan`; initial working tree was clean.
- Verified all 56 queue paths exist and are unique; verified relative Markdown links in the four changed documents resolve.
- `git diff --check` passed. Changed files: this plan, `desing.md`, `AGENTS.md`, `docs/agent/frontend.md` only.
- No application, Blade, asset, dependency or database changes made. No tests, build, Pint, browser QA or harness lifecycle commands run for this documentation-only change. Redesign implementation and rendered visual verification remain pending.
