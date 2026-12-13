# Scope Record — Admin Redesign Phase 0 Baseline

## Final permission and conditional checks

On 2026-12-13 UTC, the follow-up revision below was exercised on another private copy,
CHECKS. The source still had only one administrator. To perform the requested test-account
comparisons, this disposable copy included one temporary VIEWER matching the viewer pattern
in AdminListingTest. Its new Viewer role had no inherited permissions. Its direct permissions
were `view_students`, `view_invoices` and `view_attendanceReports`. No existing user, role or
permission was modified. This one-off test setup adds no project fixture or seeder. Both
accounts used normal login forms in separate Chrome contexts. The historical access
limitations below are superseded by [the final browser observations](behavior.md).

The same socket isolation, loopback-only web server and blocked external traffic applied.
Connection failures and latency were introduced only in the browser for the indicated
cases. No response body, DOM, application script or server configuration was patched.
The role comparisons were read-only. No exports or financial operations were submitted.

## Follow-up revision for the two service fixes

The separately requested fixes were verified on 582aa49 plus the following working tree
changes. The application changes are limited to these services. AdminListingTest is new
regression coverage. The initial scope and restrictions on future styling still apply.

| File | SHA-256 |
| --- | --- |
| app/Services/Finance/InvoiceService.php | 99e81a84d6e07fa6883614131b959485409c8f893f135d6e6dfdc185847167fe |
| app/Services/Users/StudentService.php | a87a829bf0a14a6d3ddaa076341571ed1f44e211b30c0bd32e3d7c059afed153 |

The retest used a fresh isolated copy under the conditions below. The earlier evidence
is retained separately. No browser permission changes or live transactions were made.

**Reassessment on 2026-12-13** — The initial discovery below predates the isolated browser run.
The new run used the same revision and all 15 hashes matched. See [readiness](readiness.md)
for the current decision. Earlier T004 and T012 availability notes describe the original attempt.

## Isolated run

The source was the existing local development MySQL dataset. Read-only consistent dumps copied
the schema and selected data tables into a temporary private MySQL 8.0.46 instance with TCP
disabled. No source records were changed. The application resolved the private socket before
the loopback server started. Sessions, cache, notifications and jobs began empty in the copy.
Mail used the array transport. No worker, new fixtures, role edits, bypass or asset build ran.
Chrome blocked external network requests. These conditions limit comparisons to this local run.

The existing seeded administrator signed in through the standard form. Alias FULL has access to
the selected screens. The source has one admin account. A restricted-role comparison therefore
remains unavailable. Fixture alias LOCAL-COPY includes 651 students, 4,927 invoices and 32,673
attendance records. All captures are private local files outside version control. Capture IDs,
timestamps and conditions appear in [cases](cases.md). Do not publish the original images.

## Provenance (T002)

| Field | Value |
| --- | --- |
| recorded_at | `2026-12-11T19:47:25Z` |
| pwd | `~/laravel-projects/School` |
| actual_branch | `docs/admin-redesign-plan` (actual `git branch --show-current`; not the setup script's synthetic `BRANCH=001-admin-redesign-baseline`) |
| revision | `582aa49c99f9fe4bd2aecbbde654671dd6eb79a0` |
| feature_pointer | `.specify/feature.json` → `"feature_directory": "specs/001-admin-redesign-baseline"` |
| environment_alias | `local-workstation` (no credentials recorded) |

working_tree_inventory at recording time (before this file was created):

```text
$ git status --short
?? specs/001-admin-redesign-baseline/tasks.md

$ git diff --name-only
(empty — no tracked-file modifications)
```

Notes: `specs/001-admin-redesign-baseline/evidence/` existed but was empty and is
therefore invisible to Git. Creating this `scope.md` is a feature-document change,
not an application change. Existing dirty work: only the untracked `tasks.md`
above; nothing reverted or overwritten.

Relevant file hashes (sha256) — so an uncommitted application baseline is
identifiable; revision alone is insufficient:

```text
03381644052afa32c9c4afac0bec9bf3c389f50aaf6fcbc20e4b96e04c0bc61a  resources/views/admin/layouts/master.blade.php
66672d60b12a44bd1db06bf22b0fc2ed482bab9ffcb1e0c23af52857b7ef91f8  resources/views/admin/layouts/head.blade.php
2217ba3a8eaadeecde00df7890278eab4df54c2edb7f413030d235808421efd7  resources/views/admin/layouts/main-sidebar.blade.php
3dd9a10cca76724b7175663568ff7d6c2429a3d83a1402c01966076ca740b806  resources/views/admin/layouts/main-header.blade.php
f111eb8e2be318237961de277aa6d62068f6dfb2aa7f81e5dd58fe1d68c2f944  resources/views/admin/layouts/footer.blade.php
b283b0f58b53687357792aa3bcd20915b716d0f6071bb89dc23c0d55434dd4be  resources/views/admin/layouts/sidebar.blade.php
ae629811a353c5c39d88b5bb3128f3de7f3c88c9c8c1b1fc566d10a0d1c284c1  resources/views/admin/layouts/models.blade.php
511a45ed6a44668c8271666f1946d8ba3355eadc3463b33179ebd0b771abdd7a  resources/views/admin/layouts/partials/notifications.blade.php
3b42ec897f2c5604a0eedfcc41153e1df6e7676dda75742491ecfd54dd7c7f2a  resources/views/admin/layouts/footer-scripts.blade.php
75b78d4126a09530740fb162d7a3dd823dd5ed44be8fc713c19dfe97dc6f3139  resources/views/admin/index.blade.php
baa471bf84a49ced34b95111dd825501daab3cae2a59d1567597a7eac1559cbe  resources/views/admin/Users/students/index.blade.php
b65bf4bb850c193e3081c5881888fc7b8648c501e2201536d7df5e5cd5b6984c  resources/views/admin/Finance/invoices/index.blade.php
3c12027632f06946cfd1791c7544e2cdd9b4967f51b71b83615fd815503aebf3  resources/views/admin/Finance/invoices/show_modal.blade.php
64761700184f6fd648d63a28298373283b1da525af92d0b6c378206a69bbbd94  resources/views/admin/Reports/attendance/index.blade.php
266fc85c2dbdf7165c454fd2924f293c0b98c74758caf25bd146712fb68be2bc  routes/admin.php
```

## Execution environment / tools (T003)

Recorded without installing anything; no server started by this assessment.

| Check | Actual output |
| --- | --- |
| `node --version` | `v22.23.3` |
| `php --version` | `PHP 8.4.28 (cli) (built: Nov 19 2026 20:03:32) (NTS)` |
| `/usr/bin/google-chrome --version` | `Google Chrome 158.0.8127.88` |
| `npm ls puppeteer --depth=0` | `puppeteer@24.40.0` |

Notes: `tests/Browser/landing-qa.mjs` is a public-landing reference only, not
admin coverage. `composer run dev` was not run (it also starts a queue worker
and asset server).

## Safe access availability (T004)

**Status: NOT VERIFIED / BLOCKED for authenticated capture.**

- No `artisan serve` listener was running (`ss -ltn`: nothing on 8000/5173/3000;
  running PHP processes were php-fpm and `artisan boost:mcp` only).
- No server was started by this assessment: the resolved database/environment
  of an ad-hoc server is unknown, and starting one "against an unknown DB" is
  prohibited by quickstart.md.
- No credentials, tokens, or cookies were used or recorded; no role/fixture
  aliases are confirmed. Data isolation is therefore **unconfirmed**.

Consequence recorded for later phases: every authenticated US2 capture
(language/theme/role/fixture variant) is blocked until the owner provides an
existing safe admin environment with approved representative access. Missing
variants must be marked blocked per-case — never inferred as equivalent
(spec.md Edge Cases; FR-004/FR-007). Read-only source discovery (US1, and the
source-inspection parts of US2/US3) may continue without it.

## Representative states (T005)

Resolved from named routes in `routes/admin.php` (read-only). Outer groups:
locale prefix `LaravelLocalization::setLocale()` (`routes/admin.php:53-58`) →
`Route::prefix('admin')->name('admin.')` (`routes/admin.php:60`) →
`auth:admin` + `throttle:admin` + `admin.verified` (`routes/admin.php:93-95`).
URLs are localized by LaravelLocalization; resolve via named routes at capture
time, do not guess paths.

| state_id (proposed) | Category tags | View | Named route | Route evidence |
| --- | --- | --- | --- | --- |
| `dashboard` | dashboard | `resources/views/admin/index.blade.php` | `admin.dashboard` | `routes/admin.php:98` `Route::get('/', [DashboardController::class, 'index'])->name('dashboard')` |
| `students-listing` | student, table | `resources/views/admin/Users/students/index.blade.php` | `admin.Users.students.index` | `routes/admin.php:142` `Route::resource('students', StudentController::class)->names('Users.students')` |
| `invoices-listing` | finance, table | `resources/views/admin/Finance/invoices/index.blade.php` | `admin.Finance.invoices.index` | `routes/admin.php:206` `Route::resource('invoices', InvoiceController::class)->names('Finance.invoices')`; datatable `routes/admin.php:203`, print `routes/admin.php:204` |
| `invoice-show-modal` | modal, finance | `resources/views/admin/Finance/invoices/show_modal.blade.php` | *(none — dialog opened through invoice listing)* | View exists; no dedicated named route found in `routes/admin.php` |
| `attendance-report` | report | `resources/views/admin/Reports/attendance/index.blade.php` | `admin.Reports.reports.attendance.index` | `routes/admin.php:243` prefix/name `Reports.reports.` → `:257` `attendance.` → `:258` `->name('index')` |

All five view files exist on disk (hashes above). Six required categories
(dashboard, table, modal, student, finance, report) are covered by these five
states, with multi-category tags as tabled.

## Dependency map (T006) — read-only inventory, nothing edited

Shell include chain (`resources/views/admin/layouts/master.blade.php`):

```text
:10  @include('admin.layouts.head')
:19  @include('admin.layouts.main-sidebar')
:22  @include('admin.layouts.main-header')
:27  @include('admin.layouts.sidebar')
:28  @include('admin.layouts.models')
:29  @include('admin.layouts.footer')
:30  @include('admin.layouts.footer-scripts')
```

(`layouts/partials/notifications.blade.php` exists and is part of the shell
inventory; its inclusion point is recorded here as a known partial, detailed
inventory deferred to US1/US2 behavior capture.)

Protected read-only behavioral dependencies:

- `resources/views/admin/layouts/footer-scripts.blade.php` — theme toggle:
  `$('#theme-toggle')` (`:39`), `localStorage.getItem('valex-theme')` (`:43`),
  `.dark-theme` class on body + `documentElement` (`:45-68`), persists
  `valex-theme` = `light`/`dark`.
- `resources/views/admin/layouts/scripts/` — `datatable_config.blade.php`,
  `delete_script.blade.php`, `restore_script.blade.php`,
  `roles_permissions.blade.php`.

CSS load order in `resources/views/admin/layouts/head.blade.php` (actual,
top to bottom):

| Order | Asset | Lines |
| --- | --- | --- |
| 1 | `assets/admin/css/icons.css` | `:10` |
| 2 | `assets/admin/plugins/mscrollbar/jquery.mCustomScrollbar.css` | `:12` |
| 3 | `assets/admin/plugins/sidebar/sidebar.css` | `:14` |
| 4 | locale sidemenu: `css-rtl/sidemenu.css` if `ar`, else `css/sidemenu.css` | `:17-21` |
| 5 | `assets/admin/css/header-icons-fix.css` | `:24` |
| 6 | `assets/admin/css/System/notifications/notifications.css` | `:26` |
| 7 | `@yield('css')` — page CSS injection point | `:28` |
| 8 | locale core: `css-rtl/style.css` if `ar`, else `css/style.css` | `:30-34` |
| 9 | `assets/admin/css-rtl/style-dark.css` (always RTL path, both locales) | `:36` |
| 10 | `assets/admin/css-rtl/skin-modes.css` (always RTL path, both locales) | `:38` |
| — | theme init script: `valex-theme` → `dark-theme` on `documentElement` immediately, on `body` at `DOMContentLoaded` | `:40-51` |

Existing asset trees (inventory only): `public/assets/admin/css/` (incl.
`style.css`, `style-dark.css`, `sidemenu.css`, `skin-modes.css`, `icons.css`,
`header-icons-fix.css`, feature subdirs, plus `.scss`/`.map`/`.bak` siblings),
`public/assets/admin/css-rtl/` (locale mirrors incl. `style.css`,
`style-dark.css`, `sidemenu.css`, `skin-modes.css`), `public/assets/admin/plugins/`
(bootstrap, datatable, jquery, select2, sidebar, mscrollbar, etc.). Per
plan.md/research.md these theme/plugin files are existing dependencies to
assess — not Phase 0 editing targets; exact first-party ownership is a US1
scope question (T011), not decided here.

## Governing documents and scope resolution (T007)

| Document | Role in this feature | Key clause |
| --- | --- | --- |
| `.specify/memory/constitution.md` (v1.0.0) | Governing principles I–V for the redesign | Principle I allows admin Blade **and** first-party admin CSS; Sync Impact Report: "the user's 2026-12-11 instruction permits admin Blade AND CSS edits, superseding earlier Blade-only restrictions" |
| `specs/001-admin-redesign-baseline/spec.md` | This feature's requirements FR-001–013, SC-001–005 | Phase 0 = baseline package only; no implementation |
| `specs/001-admin-redesign-baseline/plan.md` | Execution design for Phase 0 | Five states / 100 cases; candidates are future eligibility, not edit authorization |
| `redesing-admin-plan.md` | Page queue + verification gates | Blade-only implementation boundary (`:12-14`, `:126`, `:130`); shell foundation precedes page queue |
| `desing.md` | Visual design direction | "Blade-only styling architecture" (`:105-113`): edit only `resources/views/admin/**/*.blade.php`, one shared Blade style partial, literal opt-in class; `:111` "Do not opt `master2` authentication pages into the redesign accidentally" |
| `AGENTS.md` | Project agent guardrails | `:60` redesign "authorizes presentation edits only in `resources/views/admin/**/*.blade.php`. Do not modify backend PHP, routes, translations, tests, external CSS/JS, public assets…" |
| `docs/agent/frontend.md` | Frontend rules | `:5` redesign "restricted to presentation changes inside admin Blade files; scripts and executable Blade remain protected even inside those files" |

**Resolution (recorded, not rewritten):** the 2026-12-11 user-authorized
boundary in the constitution governs this redesign: presentation edits may
target `resources/views/admin/**/*.blade.php` **and** first-party CSS files
serving the admin interface (`public/assets/admin/css/`,
`public/assets/admin/css-rtl/`; any other CSS path must be demonstrated to
serve the admin surface exclusively before inclusion). This supersedes the
older Blade-only clauses in `AGENTS.md:60`, `redesing-admin-plan.md`,
`desing.md:105-113`, and `docs/agent/frontend.md:5` **for CSS-file edits
only**. Their other protections remain applicable: page queue order,
behavioral-hook preservation, verification gates, and the ban on backend/
behavior changes. The CSS allowance implies no JavaScript, SCSS, build
configuration, package, or generated-asset changes. No governing document was
edited in Phase 0; reconciliation of the older clauses is a separately
requested documentation step (constitution Sync Impact Report).

**Deferred, not in styling scope:** any improvement requiring behavior or
business-layer change is deferred and requires separate authorization —
examples already identified in governing docs: backend N+1/query fixes
(Principle III), body-appended plugin-popup opt-in if it needs new conditional
behavior (`desing.md:111`), and any visual requirement needing a protected
change (Principle II). Phase 0 adds no new deferred items beyond the findings
register (Phase 5).

## Selected work item (T008)

- work_item_id: `shared-admin-shell`
- revision: `582aa49c99f9fe4bd2aecbbde654671dd6eb79a0` (T002)
- actual_branch: `docs/admin-redesign-plan` (T002)

Exactly one next work item (data-model.md: "exactly one next work item"): the
**shared admin shell foundation** (Phase 1 of `redesing-admin-plan.md`). All
later page redesigns — including the first Academic listing — remain
pending/unstarted and are not authorized by this record. A `ready` readiness
decision (Phase 5) makes this work item eligible for its own later
implementation scope; this record itself changes no application files.

## Candidate paths (T009)

Eligibility is not selection: "Future shell editing may select only necessary
presentation files from this inventory, not all of them by default" (plan.md).
Every row below is an exact repository-relative path. Read-only dependencies
are distinguished from future presentation candidates.

### A. Candidates the later shell step may select from (selectively)

| Path | Reason it belongs to the shell work item |
| --- | --- |
| `resources/views/admin/layouts/master.blade.php` | Root authenticated layout; owns the include chain (`:10-30`) |
| `resources/views/admin/layouts/head.blade.php` | Owns CSS load order, `@yield('css')`, theme-init script (`:10-51`). Also included by auth shell `master2.blade.php:10` — bleed check required (see Excluded surfaces) |
| `resources/views/admin/layouts/main-sidebar.blade.php` | Primary navigation frame rendered on every admin page (41 `@can` gates, T012) |
| `resources/views/admin/layouts/main-header.blade.php` | Header frame: locale/theme/profile/notification controls (behavior inventory in US2) |
| `resources/views/admin/layouts/sidebar.blade.php` | Secondary sidebar frame in the include chain (`master.blade.php:27`) |
| `resources/views/admin/layouts/models.blade.php` | Shared modal-container markup (`master.blade.php:28`) |
| `resources/views/admin/layouts/footer.blade.php` | Page footer frame (`master.blade.php:29`) |
| `resources/views/admin/layouts/partials/notifications.blade.php` | Shared notification partial; shell widget dependency |

### B. Eligible under the constitution, but NOT selected here (deferred to later exact-scope review)

These serve the admin surface and may be listed in a later task's explicit
file list; Phase 0 selects none of them. The later shell task must first
distinguish first-party rules from vendor-derived theme files (research.md §4).

| Path | Why deferred |
| --- | --- |
| `public/assets/admin/css/header-icons-fix.css` | First-party-looking fix loaded at `head.blade.php:24`; ownership to confirm at shell scope review |
| `public/assets/admin/css/System/notifications/notifications.css` | Loaded at `head.blade.php:26`; page/feature-level, not shell-core |
| `public/assets/admin/css/Academic/` … `public/assets/admin/css/Users/` (feature subdirectories: Academic, CMS, Dashboard, Exams, Finance, HR, LMS, Reports, Schedule, Settings, Students, System, Users) | Page-level styles served via `@yield('css')`; belong to later queue rows, not the shared-shell item |
| `public/assets/admin/css-rtl/` (mirrors) | RTL counterparts of the above; same deferral |

### C. Not candidates in Phase 0 (protected dependencies, see T010)

| Path | Classification |
| --- | --- |
| `public/assets/admin/css/style.css`, `public/assets/admin/css/style-dark.css`, `public/assets/admin/css/sidemenu.css`, `public/assets/admin/css/skin-modes.css`, `public/assets/admin/css/icons.css` (+ `public/assets/admin/css-rtl/` mirrors) | Core theme stylesheets — dependencies to assess, not approved Phase 0 targets (plan.md §1); vendor-derived per plan/research.md |
| `public/assets/admin/plugins/**` | Vendor/plugin stylesheets and scripts — must not be edited (Principle I) |
| `public/assets/admin/css/*.scss`, `*.css.map`, `*.css.bak` siblings | Source-map/backup artifacts; no SCSS/build changes implied by the CSS allowance |
| `resources/views/admin/layouts/footer-scripts.blade.php`, `resources/views/admin/layouts/scripts/**` | Behavioral scripts — protected read-only (T010) |

## Protected paths and contracts (T010)

Protected paths (Phase 0 changes none of these; a later shell task may edit
only its own explicitly listed candidate paths from T009-A/B):

| Scope | Paths |
| --- | --- |
| Backend/domain (Principle II) | `routes/`, `app/Http/Controllers/`, `app/Http/Requests/`, `app/Http/Middleware/`, `app/Services/` (no `app/Policies/` directory exists in this codebase; authorization is via middleware + `@can` gates, see T012), `app/Models/`, `app/Contracts/`, `app/DTOs/`, `app/Jobs/`, `app/Exports/`, `database/migrations/`, `database/factories/`, `database/seeders/`, `config/`, `lang/en/`, `lang/ar/`, `composer.json`, `composer.lock`, `package.json`, `package-lock.json`, `vite.config.js` |
| Behavioral shell scripts | `resources/views/admin/layouts/footer-scripts.blade.php`; `resources/views/admin/layouts/scripts/datatable_config.blade.php`, `delete_script.blade.php`, `restore_script.blade.php`, `roles_permissions.blade.php` |
| Vendor/plugin/generated assets | `public/assets/admin/plugins/**`; `*.css.map`; `*.css.bak`; Vite bundles under `public/build/` and source maps; theme `*.scss` siblings under `public/assets/admin/css/` and `public/assets/admin/css-rtl/` |
| Other portals / shared styling | `resources/views/site/`, `resources/views/student/`, `resources/views/guardian/`, `resources/views/components/`; shared public/landing assets; admin auth surfaces listed under Excluded surfaces |
| Existing work at baseline | Tracked tree clean at `582aa49…` (T002); untracked `specs/001-admin-redesign-baseline/tasks.md` and this `evidence/` package are the only additions. Provenance sha256 table (T002) is the preservation baseline for T025 |

Contracts to preserve (inventory only; no token/credential values recorded):

- Existing routes, LaravelLocalization locale behavior, `auth:admin` /
  permission model, and shell control hooks.
- IDs/classes consumed by scripts — e.g. `#theme-toggle`, `#theme-icon-moon`,
  `#theme-icon-sun` (`footer-scripts.blade.php:39-41`), `.dark-theme` — plus
  data attributes, form names/actions/methods, CSRF (`<meta name="csrf-token">`
  at `head.blade.php:15`; values never recorded), method conventions,
  translated labels (`lang/en`, `lang/ar`), and validation rendering.
- Yajra/server-side DataTables initialization and contracts: AJAX
  endpoint/method, sanitized payload key names, response shape, column
  mappings, action hooks, page/search/order/filter/export capabilities
  (detailed inventory in US2 `behavior.md`).
- Chart/tooltip containers and data configuration — no calculation or
  display-data change.
- Profile/notification/theme/sidebar/locale interactions: opening a control
  is not authorization to mark messages read, save settings, or mutate records.

## Style-dependency findings (T011, FR-005)

Source-level findings (load order verified in T006 from
`resources/views/admin/layouts/head.blade.php`); runtime appearance is US2.

- **Precedence:** `icons.css` (`:10`) → plugin scroll/sidebar CSS (`:12-14`)
  → locale sidemenu (`:17-21`) → `header-icons-fix.css` (`:24`) →
  notifications CSS (`:26`) → `@yield('css')` page styles (`:28`) → locale
  core `style.css` (`:30-34`) → `css-rtl/style-dark.css` (`:36`) →
  `css-rtl/skin-modes.css` (`:38`). Factual consequence: page `@yield('css')`
  styles load **before** core `style.css`, so cascade decisions for any later
  override must be made deliberately at shell scope review.
- **Direction handling:** sidemenu and core `style.css` switch between
  `css/` (en) and `css-rtl/` (ar); `style-dark.css` and `skin-modes.css`
  always load the `css-rtl/` path in both locales (`:36`, `:38`) — recorded
  as-is, not redesigned here.
- **Theme handling:** pre-paint init reads `localStorage` `valex-theme` and
  adds `.dark-theme` to `documentElement` immediately and `body` on
  `DOMContentLoaded` (`head.blade.php:40-51`). Toggle in
  `footer-scripts.blade.php` uses `#theme-toggle` (`:39`), sun/moon icons
  `#theme-icon-moon` / `#theme-icon-sun` (`:40-41`), toggles `.dark-theme` and
  persists `valex-theme` (`:43-68`). These are behavioral hooks to preserve,
  not presentation candidates.
- **Embedded presentation:** per-page `@yield('css')` sections and any inline
  styles in the five state views are inventoried at runtime in US2; Phase 0
  creates/changes none.
- **Interactive dependencies:** `footer-scripts.blade.php` and
  `layouts/scripts/*` (DataTables config, delete, restore, roles/permissions)
  consume existing classes/IDs — per Principle I, CSS-class consumers must be
  inspected before any later class change.
- **Later styling owner:** deferred. No style partial or stylesheet is created
  in this feature. `desing.md`'s shared-Blade-partial proposal is the older
  Blade-only approach; the constitution states a shared partial is an option,
  not a requirement, where an eligible first-party admin CSS file already owns
  the rules. The shell task's exact scope review decides the owner.

## Role variants — source-level only (T012)

This initial inventory is supplemented by the FULL and VIEWER comparisons above.

- **Authentication boundary (source):** guest routes are only
  login/forgot-password/reset-password (`routes/admin.php:65-78`); everything
  else sits behind `auth:admin` (`:83`), `throttle:admin` + `admin.verified`
  (`:93-95`). The only unauthenticated variant is therefore the login surface.
- **Permission gates found in source (`@can`/`@canany`):**

  | Surface | Gates (source) |
  | --- | --- |
  | Dashboard `resources/views/admin/index.blade.php` | none found (0 matches) |
  | Student listing `resources/views/admin/Users/students/index.blade.php` | `view-archived_students` (`:44`), `create_students` (`:52`), `view_students`/`edit_students`/`delete_students` (`:147`), `edit_students`/`delete_students` (`:251`) |
  | Invoice listing `resources/views/admin/Finance/invoices/index.blade.php` | `create_invoices` (`:25`) |
  | Invoice show modal `resources/views/admin/Finance/invoices/show_modal.blade.php` | none found (0 matches) |
  | Attendance report `resources/views/admin/Reports/attendance/index.blade.php` | `export_attendance-reports` (`:48`) |
  | Shell sidebar `resources/views/admin/layouts/main-sidebar.blade.php` | 41 `@can`/`@canany` matches (`view_grades`, `view_students`, `promote_students`, `view_roles`, …) — navigation itself is permission-shaped |
  | `layouts/head.blade.php`, `layouts/main-header.blade.php` | none found |

- The attendance filter partial checks `export_attendanceReports` for the buttons.
  The listing checks `export_attendance-reports` for the modal includes.
  Both were absent for VIEWER. This comparison does not cover a role with just one of those keys.

## Excluded surfaces (T012)

| Surface | Paths / route | Bleed risk from shell work | Later check needed |
| --- | --- | --- | --- |
| Admin login / auth shell | `resources/views/admin/Auth/login.blade.php`, `forgot-password.blade.php`, `reset-password.blade.php`, `verify-email.blade.php`; layout `resources/views/admin/layouts/master2.blade.php` | **Yes** — `master2.blade.php` includes the same `admin.layouts.head` (`:10`) and `footer-scripts` (`:20`) as the authenticated shell; `desing.md:111` warns not to opt `master2` pages into the redesign accidentally | US2 login reference capture (T018); later diff review must show auth pages unchanged visually |
| Invoice print | `resources/views/admin/Finance/invoices/print.blade.php` (standalone HTML document, own `<head>`, locale `dir`); route `admin.Finance.invoices.print` (`routes/admin.php:204`) | Low via master layout (print does not extend it), but possible via any shared CSS file it loads — its `<head>` asset list is not yet inventoried | US2 reference check of print `<head>` assets (T018); no print dispatch in Phase 0 |
| Exported PDF / downloads | `admin.exports.attendance`, `admin.exports.attendance-pdf`, grades/financial equivalents (`routes/admin.php:336-343`) | Possible if shared styles feed PDF templates; exports are queued jobs — **do not dispatch** in Phase 0 | Check only already-available safe artifacts (T018); otherwise record limitation |
| Error documents | Separately scoped surfaces (constitution: print/PDF, standalone auth, and error documents remain separately scoped) | Unknown until inventoried | Recorded exclusion; no checks invented in Phase 0 |
