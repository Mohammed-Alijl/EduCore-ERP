<!--
Sync Impact Report — temporary review material; remove before committing this amendment.
Version change: unratified scaffold → 1.0.0 (initial project-specific adoption).
Modified principles: five unnamed template slots replaced by:
  I. Presentation-Only Admin Redesign
  II. Backend and Domain Integrity
  III. Query Safety and Existing Yajra DataTables
  IV. Established UI, Localization and Accessibility
  V. Small, Sequential and Verified Changes
Added sections: Redesign Scope and Compatibility; Delivery and Verification Workflow;
  concrete Governance rules.
Removed sections: template examples and unused placeholders only.
Scope clarification: the user's 2026-12-11 instruction permits admin Blade AND CSS edits,
  superseding earlier Blade-only restrictions for this redesign.
Follow-up: AGENTS.md, docs/agent/frontend.md, redesing-admin-plan.md and desing.md still
  describe the earlier Blade-only scope/style-partial approach. Reconcile those clauses
  in a separately requested documentation step; do not modify them in this command.
Template synchronization: no template or command edits; consumers read this file at runtime.
Deferred placeholders: none.
Validation: resolved active constitution template; checked dates, version, placeholder absence,
  Markdown structure and whitespace. Application tests/builds are not applicable to this update.
-->
# School Constitution

## Core Principles

### I. Presentation-Only Admin Redesign

The admin redesign MUST change appearance only. Implementation edits MUST be limited to
`resources/views/admin/**/*.blade.php` and first-party CSS files serving the admin interface.
Admin styles currently live under `public/assets/admin/css/` and
`public/assets/admin/css-rtl/`; any other CSS path MUST be demonstrated to serve the admin
surface exclusively before being included in a task's explicit file list. Vendor/plugin
stylesheets, generated bundles and source maps MUST NOT be edited. Shared public, student,
guardian and authentication styling MUST NOT be changed as collateral work.

Allowed work consists of typography, colors, spacing, borders, responsive presentation and
static styling classes. Blade eligibility MUST NOT authorize edits to executable PHP, directives,
loops, permissions, translations, data expressions, form contracts, routes, scripts, Alpine
bindings, chart configuration or interaction logic. Existing IDs, names, data attributes and
behavioral class hooks MUST be preserved. CSS-class consumers MUST be inspected before classes
are changed. Legitimate content MUST NOT be hidden, removed or reordered for visual simplicity.
This boundary protects the application's established behavior while its appearance improves.

### II. Backend and Domain Integrity

Redesign work MUST NOT modify routes, controllers, Form Requests, services, models, policies,
middleware, migrations, database records, jobs, exports, payment processors, configuration,
dependencies or language files. It MUST NOT introduce queries or business logic into views.
Existing transaction boundaries, ledger entries and historical amounts, payment verification,
authorization, escaped output, CSRF protection, archive/restore behavior and audit logging MUST
remain intact. No refactoring, opportunistic cleanup or architecture replacement is authorized.
If a visual requirement needs a protected change, that part MUST be deferred and reported for
a separate user-authorized task. Production correctness takes priority over visual uniformity.

### III. Query Safety and Existing Yajra DataTables

Existing Yajra DataTables integrations MUST remain in use where already established. Preserve
server-side filtering, sorting, pagination, AJAX endpoints, request/response contracts, column
mappings, action hooks, exports and permission-dependent actions. Do not replace them with
client-side full-dataset rendering, another table library or per-row requests.

Existing eager loading, selected fields, counts, aggregates and service-owned query assembly
MUST be preserved. Blade changes MUST NOT add model queries, relationship method calls,
lazy-loaded relationship access, per-row lookups or additional data requests. Do not add display
fields that require new backend data. Reports MUST retain database-side aggregation.

For affected data-heavy screens, verification MUST compare query/request behavior against an
unchanged baseline using existing instrumentation and equivalent safe fixtures. Where available,
compare more than one result size to detect row-proportional relationship queries; separate
expected fixed queries and pagination/count queries from repeated row lookups. A pre-existing
N+1 finding MUST be reported with its owning path and evidence, without modifying the backend
under this redesign. Missing instrumentation or fixtures MUST be recorded as unverified;
presentation-only diffs alone MUST NOT be claimed to prove the entire application is N+1-free.

### IV. Established UI, Localization and Accessibility

The admin MUST retain its established Blade, Bootstrap-style, modal and shared partial structure.
A framework migration, new dependency, parallel component architecture or replacement JavaScript
workflow MUST NOT be introduced. CSS MUST be scoped to the intended admin surface and reuse
existing patterns. Shared styling MUST avoid duplicated feature overrides and global resets that
affect other portals. Follow `desing.md` for visual tokens and component treatment, subject to
the updated CSS allowance in this constitution.

All existing information, labels, translation keys, navigation order and capabilities MUST remain.
English/LTR, Arabic/RTL, existing light/dark modes and mixed-direction identifiers MUST remain
usable. Preserve semantic markup, keyboard operation, accessible names, visible focus, error
feedback and modal focus behavior. Responsive styling MUST keep controls reachable and critical
data readable without hiding records or actions. Pure decoration MUST NOT interfere with
loading indicators or interaction feedback.

### V. Small, Sequential and Verified Changes

Agents MUST inspect the current status and preserve unrelated work. Each implementation task
MUST name one page and its dependent modal/presentation partials, or one shared shell/style
foundation step, before editing. Existing feature structure and data flow MUST be read end to
end without modifying protected layers. Work MUST proceed through the queue in
`redesing-admin-plan.md`, completing the applicable verification gate before advancing.

Diffs MUST remain limited to necessary presentation changes; broad formatting and unrelated
cleanup are forbidden. Shared shell/CSS changes MUST trigger regression checks of previously
migrated pages and representative table, modal, finance, student and report screens. Completion
MUST cite actual verification evidence and identify unavailable or failed checks. A constrained
or unverified item MUST NOT be marked passed.

## Redesign Scope and Compatibility

This constitution governs the admin redesign and preserves the project's existing production
invariants; it does not grant redesign authority over unrelated features. Backend architecture
and domain rules remain defined in `AGENTS.md` and `docs/agent/`.

The user's 2026-12-11 instruction explicitly allows admin Blade and CSS files. That allowance
supersedes the earlier Blade-only clauses in `AGENTS.md`, `docs/agent/frontend.md`,
`redesing-admin-plan.md` and `desing.md` for this redesign only. Their behavioral protections,
page queue and verification requirements remain applicable. A shared Blade style partial is an
option, not a requirement to duplicate rules already owned by an eligible admin CSS file.

No JavaScript, SCSS, build configuration, package or generated asset changes are implied by the
CSS allowance. Existing directly served first-party admin CSS may be restyled. Asset regeneration,
new font downloads, destructive actions and changes outside the permitted surface require
explicit user authorization. Print/PDF, standalone authentication and error documents remain
separately scoped surfaces under the existing plan.

## Delivery and Verification Workflow

1. Read `docs/agent/README.md`, the selected task documents, this constitution, the design spec,
   the redesign plan and harness state. Check `git status --short` before edits.
2. Declare exact permitted paths, inspect the existing feature and its CSS/JS consumers, and
   capture baseline screenshots and relevant behavior/query evidence in a safe environment.
3. Make the smallest coherent presentation change for the selected page. Preserve all protected
   expressions, hooks, contracts and data access. Do not seed/reset or mutate real school data
   for visual verification.
4. Review the diff for scope and protected-content preservation; run `git diff --check` and
   the narrowest relevant existing tests. Shared changes require the existing full suite.
   Test-file edits are outside styling scope; behavior defects require a separate task.
5. Verify EN/AR and light/dark presentation at 1440, 1024, 768, 390 and 320px, keyboard focus,
   200% zoom, long/empty/error states and affected modal/table/plugin interactions. Compare
   data requests and query evidence where applicable under Principle III. Record unavailable
   browser or instrumentation access explicitly.
6. Run applicable existing build/check commands only within authorized asset-regeneration scope;
   inspect harness commands first. If a required check would exceed that scope, record the
   limitation rather than silently running it or claiming it passed. Documentation-only
   constitution updates require document validation, not application builds or database access.
7. Hand off exact changed paths, evidence, actual command results, limitations and the next page.
   Do not commit, push, merge or deploy without authorization covering that action.

## Governance

This is the first ratified project constitution, adopted on 2026-12-11 from the user's supplied
redesign principles and the existing project guardrails. Version 1.0.0 replaces an unfilled
scaffold; it is not a claim of a prior ratified version.

Every redesign specification, implementation plan, task and review MUST check compliance with
these principles. Direct user instructions take precedence; agents MUST NOT infer expanded
backend or behavioral authority from styling requests. The CSS scope clarification above is
explicitly grounded in the latest user instruction.

Amendments MUST state the reason, affected principles, scope implications and verification
requirements. They MUST carry a semantic version and amendment date: MAJOR for incompatible
principle changes/removals, MINOR for added principles or materially expanded guidance, PATCH
for non-semantic clarifications. Preserve the original ratification date. Conflicting dependent
documents MUST be identified for reconciliation; constitution commands MUST edit only this file
and MUST NOT silently rewrite templates, application code or other governance documents.

**Version**: 1.0.0 | **Ratified**: 2026-12-11 | **Last Amended**: 2026-12-11
