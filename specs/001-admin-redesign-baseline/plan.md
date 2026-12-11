# Implementation Plan: Admin Redesign Phase 0 — Baseline and Exact Scope

**Branch**: `docs/admin-redesign-plan` | **Date**: 2026-12-11 | **Spec**: [spec.md](spec.md)

**Input**: Feature specification from `specs/001-admin-redesign-baseline/spec.md`

## Summary

Prepare one auditable baseline package for the shared admin shell before changing its appearance.
Inventory exact presentation candidates and protected contracts; capture representative screens;
record interactions and available query evidence; issue an evidence-backed ready/blocked decision.
No application changes, migrations, fixtures, authentication bypasses or backend fixes belong to
this feature. Planning produces documents only; later task execution produces assessment evidence.

The Spec Kit planning workflow's research/design phases describe planning artifacts. They do not
mean the redesign's Phase 0 baseline capture or Phase 1 shell implementation has been executed.

## Technical Context

**Language/Version**: Assessment documents in Markdown; existing application is Laravel 12 and
PHP 8.3 per project guide (Composer constraint is ^8.2, not a runtime-version measurement).

**Primary Dependencies**: Existing Blade/Bootstrap admin, jQuery plugins, Yajra DataTables,
Laravel Localization and existing dark-theme handling. Puppeteer is declared in package.json.
No new dependencies or framework choices.

**Storage**: Markdown assessment records under this feature's future `evidence/` directory;
sanitary screenshots under a restricted local artifact directory referenced by the index. No
new application persistence or schema. Avoid checking identifiable captures into Git.

**Testing**: Document consistency and scope checks for this planning step. Baseline execution
uses authenticated browser observation and existing query instrumentation where available;
existing application tests only in a confirmed isolated test environment. No new test scripts.

**Target Platform**: Existing admin browser interface; English/Arabic, light/dark, desktop/mobile.
Record actual browser/OS/version at execution rather than assuming compatibility from source.

**Project Type**: Internal readiness assessment for an existing web application.

**Performance Goals**: Preserve baseline request/query patterns; document repeated row-level
loads using comparable safe data and two supported page sizes where available. No performance
SLA or N+1-free certification is invented.

**Constraints**: No application-file edits during baseline; no real financial/deletion workflows;
no secret capture, dependency installation, asset build, seeding or production data resets.
Unavailable required evidence blocks readiness, not independent read-only discovery.

**Scale/Scope**: Four representative pages plus one modal state cover six required categories.
Twenty base language/theme/width cases per selected page/state: 100 base cases, plus targeted
interaction, role, zoom, short-height and excluded-surface bleed checks. This is a representative
shared-shell gate, not verification of all 56 later queue pages.

## Constitution Check

*GATE: Must pass before research. Re-check after design.*

| Principle | Before research | After design | Evidence/design obligation |
| --- | --- | --- | --- |
| I. Presentation-only | Pass | Pass | This feature edits assessment docs only; future candidates are not edit authorization |
| II. Backend/domain integrity | Pass | Pass | Existing logic and real data remain unchanged; no writes needed for captures |
| III. Query safety/Yajra | Pass | Pass | Preserve request contracts; existing instrumentation only; missing query evidence blocks applicable gate |
| IV. Established UI/localization | Pass | Pass | EN/AR and theme matrix, plugin/keyboard inventory, no replacement architecture |
| V. Sequential verified changes | Pass | Pass | One shared-shell readiness item; exact scope, evidence index and decision required |

These are design-compliance results, not runtime gate passes. Runtime readiness remains unassessed.
The constitution's explicit admin CSS allowance resolves older Blade-only clauses; do not edit
AGENTS, the old plan, the design spec or frontend docs in this feature. Record that resolution.

## Project Structure

### Documentation (this feature)

```text
specs/001-admin-redesign-baseline/
├── spec.md
├── checklists/requirements.md
├── plan.md
├── research.md
├── data-model.md
├── contracts/baseline-contract.md
├── quickstart.md
├── tasks.md                       # Future speckit-tasks output
└── evidence/                      # Future baseline execution, not created as fake evidence
    ├── scope.md
    ├── cases.md
    ├── behavior.md
    ├── queries.md
    ├── findings.md
    └── readiness.md
```

### Source Code (repository root)

```text
routes/admin.php                   # Read-only route discovery
app/Http/Controllers/              # Read-only feature boundary discovery
app/Http/Requests/                 # Read-only contracts
app/Services/                     # Read-only query/workflow ownership
app/Models/                       # Read-only relationship discovery
resources/views/admin/
├── layouts/                      # Shared shell assessment target
├── index.blade.php                # Dashboard baseline
├── Users/students/                # Student and server-side table baseline
├── Finance/invoices/              # Finance and show-modal baseline
└── Reports/attendance/            # Report baseline
public/assets/admin/
├── css/                          # Read-only cascade/dependency inventory
├── css-rtl/                      # Read-only RTL/theme inventory
└── plugins/                      # Protected widget dependencies
```

**Structure Decision**: Reuse the existing application unchanged. The only new structure is the
Spec Kit feature documentation/evidence directory. No application model, route or service is added.

## Execution Design

### 1. Record scope and starting point — FR-001–005, FR-011

Record revision, actual branch, working-tree changes and nonsecret fixture/environment identity.
The setup script reports `BRANCH=001-admin-redesign-baseline` based on feature discovery; Git
reports `docs/admin-redesign-plan`. Use the actual Git branch for provenance and preserve it.

Enumerate shell dependencies: `layouts/master.blade.php`, `head.blade.php`,
`main-sidebar.blade.php`, `main-header.blade.php`, `footer.blade.php`, `sidebar.blade.php`,
`models.blade.php` and `partials/notifications.blade.php`. Treat `footer-scripts.blade.php` and
`layouts/scripts/*` as protected read-only behavioral dependencies. Future shell editing may
select only necessary presentation files from this inventory, not all of them by default.

Inspect actual CSS ownership and load order; vendor-derived core `style.css`, skin/dark styles
and plugin files are dependencies to assess, not approved editing targets. Prefer a narrowly
scoped first-party presentation owner in the later shell task, subject to its exact scope review.
No style partial or stylesheet is created here.

Read the route/controller/request/service/model and relevant view/script chains for selected
screens before assessment. Inventory actual guards/permissions and preserve every form/data hook.
Use source evidence to identify candidates; do not claim runtime behavior from source alone.

### 2. Build evidence matrix — FR-006–008

Use these existing screens; resolve localized URLs from named routes rather than guessing paths:

| Baseline state | Category | Owning view / named route |
| --- | --- | --- |
| Dashboard | Dashboard | `admin/index.blade.php` / `admin.dashboard` |
| Student listing | Student, table | `admin/Users/students/index.blade.php` / `admin.Users.students.index` |
| Invoice listing | Finance | `admin/Finance/invoices/index.blade.php` / `admin.Finance.invoices.index` |
| Invoice show dialog open | Modal | Existing `Finance/invoices/show_modal.blade.php` through invoice listing |
| Attendance report | Report | `admin/Reports/attendance/index.blade.php` / `admin.Reports.reports.attendance.index` |

Capture each state at EN/AR × light/dark × 1440/1024/768/390/320px: 100 cases.
Declare normal viewport heights in the evidence index and retain them for later comparisons;
use 900px for desktop/tablet widths and 844px for 390/320px widths unless the existing safe browser
requires another documented value. Add targeted 390×480 short-height and true 200% browser zoom
checks at desktop width. Device scale alone is not a zoom check. Do not count extras as base cases.

Record reference captures of admin login and invoice print for future bleed comparisons without
changing their files. PDF output is checked only through already available safe artifacts; do
not dispatch exports merely to generate baseline data. Additional missing output evidence is
recorded as a scoped limitation/gate where the shell could affect it.

### 3. Record behavior and data access — FR-004, FR-008–010

Observe shell menus/sidebar/locale/theme/profile/notification controls and keyboard behavior.
For tables record column order/visibility, AJAX route and method, payload keys and response
shape, page/search/order/filter/export capabilities and role-dependent actions. Keep sanitized
metadata only; never save CSRF/session tokens, cookies or row payloads with student identities.
Inspect export dialogs without submitting queue jobs. Confirm functional write workflows only
through existing isolated evidence; mark any unavailable behavior unverified.

Use installed observation tools without changing providers/configuration or adding listeners.
Record source-level eager loading separately from runtime query evidence. Compare supported
page lengths (e.g. 10 and 25 only if offered), same filters/role/cache conditions, recording
returned row counts and repeated query signatures with bindings redacted. Browser requests alone
cannot establish absence of database N+1. No instrumentation means an explicit query gate blocker.
Pre-existing N+1 findings are deferred backend issues; retain baseline and report impact rather
than trying to fix them. Refresh observations if code or fixture context changes.

### 4. Assess readiness and hand off — FR-012–013

Use the record schemas and acceptance contract in the companion documents. Readiness requires:
exact scope resolved, all 100 base cases captured, applicable behavior/role/query gates evidenced,
no protected application/data changes, and every finding classified. Each unavailable required
case remains blocked. Existing visual defects may remain documented without blocking discovery;
an existing defect that prevents a required assessment blocks that assessment.

Generate tasks separately with `speckit-tasks`. Their execution completes the baseline package;
only a ready package makes the subsequent shell redesign eligible for its own implementation
scope. Do not start shell implementation as part of this feature.

## Complexity Tracking

No constitutional violations or complexity exceptions. No new runtime components or APIs.

## Planning Validation

Validated document structure, cross-artifact links, FR coverage, case arithmetic, actual branch
provenance, scope boundaries and absence of unresolved template tokens. Research resolves design
choices; browser access, safe fixtures and runtime observation remain execution prerequisites,
not claims of completed verification. No application tests/builds or baseline captures run here.
