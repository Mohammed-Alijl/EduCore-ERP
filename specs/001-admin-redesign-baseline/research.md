# Research: Admin Baseline Assessment

Date: 2026-12-11. Read-only repository research, including delegated browser/query-tool discovery.
No baseline capture, authentication, database query or application mutation was performed.

## 1. Preserve the current branch and feature directory

**Decision**: Keep Git branch `docs/admin-redesign-plan`; use
`specs/001-admin-redesign-baseline` for feature artifacts and the local feature pointer.

**Rationale**: `setup-plan.sh --json` resolved the correct paths but reported a synthetic
`BRANCH=001-admin-redesign-baseline`. Actual `git branch --show-current` still reports the
existing docs branch. The specification already decouples branch naming from feature numbering.

**Alternatives considered**: Switching branches or renaming the feature to match the helper.
Neither is necessary; both would obscure the current uncommitted constitution/specification.

## 2. Assess one shared-shell work item

**Decision**: Prepare scope for the shared shell; use dashboard, students, invoices, an invoice
show modal and attendance report as five baseline states covering six required categories.

**Rationale**: The shell affects every admin page; these existing views exercise shell, Yajra
listings, student information, finance, dialogs and report partials. Route declarations are in
`routes/admin.php`; the attendance report name includes `Reports.reports.attendance.index`.
Student and invoice views explicitly retain server-side DataTable initialization.

**Alternatives considered**: Starting the first Academic queue row or capturing every admin
page now. The former skips prerequisites; the latter expands this representative baseline into
the entire redesign. Four pages plus one modal state need 100 base capture cases.

## 3. Resolve styling scope without editing rules

**Decision**: Use the constitution's latest explicit admin Blade/CSS allowance; identify older
Blade-only wording as superseded for this task without modifying those documents.

**Rationale**: The user expanded the scope on 2026-12-11. Phase 0 itself still changes no
application files. The phase's evidence is assessment documentation, not runtime architecture.

**Alternatives considered**: Rewriting AGENTS and design docs during planning, or interpreting
CSS permission as backend authorization. Both exceed the requested feature scope.

## 4. Inspect the existing cascade and interaction boundaries

**Decision**: Inventory styles and hooks read-only; defer the exact later styling owner until
scope review distinguishes first-party rules from vendor-derived theme files.

**Rationale**: `resources/views/admin/layouts/head.blade.php` loads locale-specific sidemenu
styles, header-icon/notification fixes, page CSS, core locale styles, RTL dark styles and skins,
then initializes the saved theme. `footer-scripts.blade.php` handles the existing theme toggle
using `valex-theme`, body/root `.dark-theme`, `#theme-toggle` and sun/moon IDs. Stylesheet
location alone does not establish safe ownership. The same head serves an alternate auth shell.

**Alternatives considered**: Editing core theme files blindly, migrating frameworks, replacing
scripts or choosing a global reset before the baseline. These risk behavioral or cross-surface
regressions and are unnecessary for assessment.

## 5. Reuse installed browser facilities

**Decision**: Use an existing safe authenticated admin environment with installed Chrome/browser
facilities for manual capture and devtools observation. Do not add or edit automation scripts.

**Rationale**: `package.json` declares Puppeteer; delegated local inspection found installed
Puppeteer 24.40.0 and Chrome 158.0.8127.88. `tests/Browser/landing-qa.mjs` is hardcoded to a
public landing QA server on port 8765 and is not admin coverage. The port does not establish a
currently running server or safe database. Recheck versions/access at baseline execution.

**Alternatives considered**: Treating landing QA as admin evidence, installing packages, writing
a new test suite or seeding the production-connected application. None is needed or authorized.

## 6. Keep SQL evidence distinct from HTTP observations

**Decision**: Use existing runtime SQL instrumentation only if accessible. Otherwise record a
blocked query gate and continue independent source/visual discovery without claiming readiness.

**Rationale**: Delegated searches found no query listeners, query-count tests, lazy-loading
prevention or configured Debugbar/Telescope in application/config/test sources and manifests.
Laravel Boost is declared, but dependency installation is not evidence that its tools are exposed
in the current agent session. Discover available tools at execution; a raw query tool observes
its own query, not automatically all queries made during an HTTP request. A suitable existing
request profiler/external observation must associate SQL with the actual assessed request.
Network panels cannot detect hidden row-level database queries. Source eager loading is useful
but cannot substitute for runtime evidence. No absence-of-N+1 claim is supported by this research.

**Alternatives considered**: Adding a listener/provider, enabling a new profiler or asserting
safety from static source/HTTP counts. These violate scope or overstate evidence.

## 7. Limit verification to the feature's changes

**Decision**: Planning validates documents. Baseline execution validates evidence coverage,
application-file preservation and readiness, using existing isolated tests only when applicable.

**Rationale**: `.harness/project.json` includes test/lint/build and unconfigured smoke/typecheck.
Running the lifecycle blindly regenerates assets. Existing feature tests cover landing/CMS/contact;
they cannot prove admin behavior. `phpunit.xml` describes an isolated SQLite testing setup, but
runtime dependencies and resolved configuration must be checked before execution. Do not invoke
`composer run dev` for baseline setup: it also launches a queue worker and asset development.

**Alternatives considered**: Full build/dependency setup or synthetic new regression tests for a
documentation assessment. They add mutation risk without validating the baseline requirement.

## Resolved design questions and execution dependencies

No unresolved planning choices remain. Safe admin URL, credentials/representative roles, fixture
coverage, browser access and per-request SQL observation are execution dependencies. Record their
actual availability during tasks; lack of access is a blocker rather than a reason to alter
backend code. Research completion is independent of baseline completion.
