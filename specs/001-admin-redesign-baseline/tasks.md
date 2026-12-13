# Tasks: Admin Redesign Phase 0 — Baseline and Exact Scope

**2026-12-13 reassessment** — All 27 assessment tasks have records. The [readiness decision](evidence/readiness.md)
remains blocked. T015–T016 and parts of T018–T022 require follow-up after the invoice failure
and restricted-role access gaps are resolved. Checked boxes include documented blockers.

**Input**: Design documents from `specs/001-admin-redesign-baseline/`

**Prerequisites**: plan.md (required), spec.md (required for user stories), research.md, data-model.md, contracts/baseline-contract.md

**Tests**: No test tasks. The spec requests none and plan.md/research.md §7 require "No new test scripts"; validation here is document/count/preservation checks in the final phase only. Do not create Pest tests, browser scripts, fixtures, or seeders for this feature.

**Organization**: Tasks are grouped by user story to enable independent implementation and testing of each story. This feature creates assessment evidence only — no application files, migrations, dependencies, assets, or backend changes (FR-011, SC-004).

## Format: `[ID] [P?] [Story] Description`

- **[P]**: Can run in parallel (different files, no dependencies)
- **[Story]**: Which user story this task belongs to (e.g., US1, US2, US3)
- Include exact file paths in descriptions

## Path Conventions

- **Single project**: Laravel 12 / PHP 8.3, root at repository root; assessment records under `specs/001-admin-redesign-baseline/evidence/`
- Read-only source discovery only in `routes/admin.php`, `app/Http/Controllers/`, `app/Http/Requests/`, `app/Services/`, `app/Models/`, `resources/views/admin/`, `public/assets/admin/`

---

## Phase 1: Setup (Shared Infrastructure)

**Purpose**: Create the output location. No record files with placeholder/false evidence.

- [X] T001 Create directory `specs/001-admin-redesign-baseline/evidence/` (empty; each story task below creates/fills only its own record file listed in data-model.md)

---

## Phase 2: Foundational (Blocking Prerequisites)

**Purpose**: Provenance, safe-environment, route, and dependency facts every story depends on. Recorded in `specs/001-admin-redesign-baseline/evidence/scope.md` (ScopeRecord skeleton).

**⚠️ CRITICAL**: No user story work can begin until this phase is complete

- [X] T002 Record starting provenance in `specs/001-admin-redesign-baseline/evidence/scope.md`: run `pwd`, `git branch --show-current` (record actual branch, currently `docs/admin-redesign-plan` — not the setup script's synthetic `BRANCH=001-admin-redesign-baseline`), `git rev-parse HEAD`, `git status --short`, `git diff --name-only`, and `cat .specify/feature.json`; store revision, actual_branch, recorded_at (ISO timestamp), working_tree_inventory, environment_alias (no credentials), plus relevant file hashes/diffs — data-model.md: "Record relevant file hashes or diffs so an uncommitted application baseline is identifiable; revision alone is insufficient. No secrets or raw business records."
- [X] T003 Verify available facilities without changing them and record actual output in `specs/001-admin-redesign-baseline/evidence/scope.md`: `node --version`, `php --version`, `/usr/bin/google-chrome --version`, `npm ls puppeteer --depth=0`. Do not install packages. `tests/Browser/landing-qa.mjs` is a reference only, "not admin coverage"; do not run `composer run dev` (starts queue worker + asset server) and do not start a server against an unknown database — record access as blocked if no safe server exists.
- [X] T004 Confirm safe existing admin access/fixture/role availability (quote only aliases in `specs/001-admin-redesign-baseline/evidence/scope.md`; never credentials/tokens/cookies) and confirm data isolation before any navigation that may have side effects. Unavailable language/theme/role/access is recorded per-case as blocked in later tasks — never inferred as equivalent.
- [X] T005 Resolve the five baseline states from named routes in `routes/admin.php` (read-only; do not guess URLs) and record them in `specs/001-admin-redesign-baseline/evidence/scope.md` as representative_states: Dashboard `admin/index.blade.php` / `admin.dashboard`; Student listing `admin/Users/students/index.blade.php` / `admin.Users.students.index`; Invoice listing `admin/Finance/invoices/index.blade.php` / `admin.Finance.invoices.index`; Invoice show dialog open via existing `admin/Finance/invoices/show_modal.blade.php` through invoice listing; Attendance report `admin/Reports/attendance/index.blade.php` / `admin.Reports.reports.attendance.index`.
- [X] T006 Inventory shared shell/style/script dependencies read-only (record in `specs/001-admin-redesign-baseline/evidence/scope.md` dependency_map; edit none): `resources/views/admin/layouts/master.blade.php`, `head.blade.php`, `main-sidebar.blade.php`, `main-header.blade.php`, `footer.blade.php`, `sidebar.blade.php`, `models.blade.php`, `partials/notifications.blade.php`; treat `footer-scripts.blade.php` and `resources/views/admin/layouts/scripts/` as protected read-only behavioral dependencies; inspect actual CSS load order/ownership in `resources/views/admin/layouts/head.blade.php` and under `public/assets/admin/css/`, `public/assets/admin/css-rtl/`, `public/assets/admin/plugins/` (vendor-derived core `style.css`/skin/dark/plugin files are dependencies to assess, not approved editing targets).

**Checkpoint**: Foundation ready — provenance, environment, routes, and dependency inventory recorded; user story implementation can now begin

---

## Phase 3: User Story 1 - Establish a Protected Starting Point (Priority: P1) 🎯 MVP

**Goal**: One auditable scope record stating exactly what the next shell step may change, what it must preserve, and what is excluded — without rewriting older documents (FR-001–005, FR-011).

**Independent Test**: Review `specs/001-admin-redesign-baseline/evidence/scope.md` alone and determine the selected work item, permitted presentation surfaces, protected operations, and existing unrelated work without reconstructing prior conversations.

### Implementation for User Story 1

- [X] T007 [US1] Complete governing-document and scope-resolution section of `specs/001-admin-redesign-baseline/evidence/scope.md`: list governing documents (constitution, spec, plan, `redesing-admin-plan.md`, `desing.md`, `AGENTS.md`, `docs/agent/`); state the resolution verbatim from constitution/plan — the 2026-12-11 user-authorized boundary permits admin Blade AND first-party admin CSS (`resources/views/admin/**/*.blade.php` and first-party CSS under `public/assets/admin/css/`, `public/assets/admin/css-rtl/`; any other CSS path must be demonstrated to serve the admin surface exclusively), superseding older Blade-only wording, which is identified as conflicting/superseded **without editing those documents**; any improvement requiring behavior/business change is listed as deferred, not in styling scope.
- [X] T008 [US1] Select exactly one next work item in `specs/001-admin-redesign-baseline/evidence/scope.md` with fields work_item_id (`shared-admin-shell`), revision, actual_branch: the shared admin shell foundation (Phase 1 of the redesign plan) only; later page redesigns including the first Academic listing remain pending/unstarted (data-model.md validation: "exactly one next work item").
- [X] T009 [US1] Enumerate candidate_paths in `specs/001-admin-redesign-baseline/evidence/scope.md`, each an exact repository-relative path with reason and ownership (data-model.md: "every candidate is an exact repository-relative path"). Include only presentation files the later shell step may select from the T006 inventory; data-model.md: "read-only dependencies are distinguished from future presentation candidates" and "Future shell editing may select only necessary presentation files from this inventory, not all of them by default."
- [X] T010 [US1] Enumerate protected_paths/contracts in `specs/001-admin-redesign-baseline/evidence/scope.md`: all backend/application paths, `footer-scripts.blade.php` + `layouts/scripts/*`, vendor/plugin stylesheets, generated bundles/source maps, shared public/student/guardian/auth styling, existing dirty/untouched paths from T002, and contracts to preserve — existing IDs/classes used by scripts, data attributes, form names/actions/methods, CSRF/method conventions, translated labels, validation rendering, Yajra server-side table initialization, and chart/tooltip containers/configuration (inventory values/contracts only; store no token or credential values).
- [X] T011 [US1] Record style-dependency findings in `specs/001-admin-redesign-baseline/evidence/scope.md` (FR-005): shared style dependencies, precedence/load order from `head.blade.php`, embedded presentation, theme handling (`valex-theme`, body/root `.dark-theme`, `#theme-toggle`, sun/moon IDs in `footer-scripts.blade.php` — hooks to preserve, not edit), direction handling (EN/LTR, AR/RTL), and dependencies on existing interactive behavior. Note the later styling owner is deferred to exact scope review; no style partial/stylesheet is created in this feature.
- [X] T012 [US1] Record source-level role_variants and excluded_surfaces in `specs/001-admin-redesign-baseline/evidence/scope.md`: applicable vs unavailable permission/role variants identified from `routes/admin.php`, controllers/requests/services/models and views (label source inspection separately from runtime observation later; restricted roles are never inferred from the full-access role), plus excluded surfaces — admin login/auth shell, invoice print/PDF, exported documents — with whether shared styles could bleed into them and which later bleed checks are needed.

**Checkpoint**: US1 complete — reviewer can name the one work item, its exact candidates, protected contracts, and exclusions from `evidence/scope.md` alone (SC-001); US2 may proceed

---

## Phase 4: User Story 2 - Capture the Current Admin Experience (Priority: P2)

**Goal**: 100 base visual cases plus behavior observations for the five states, each captured with provenance or explicitly blocked (FR-006–008, FR-010).

**Independent Test**: Open `specs/001-admin-redesign-baseline/evidence/cases.md` and `specs/001-admin-redesign-baseline/evidence/behavior.md` and locate the selected screen, language, appearance mode, viewport, and observed state for each available capture, or its explicit blocker.

### Implementation for User Story 2

- [X] T013 [US2] Capture Dashboard base cases in `specs/001-admin-redesign-baseline/evidence/cases.md` (BaselineCase rows: case_id, state_id, category_tags, locale, theme, width_px, height_px, zoom_percent, role_alias, fixture_alias, revision, working_tree_reference, captured_at, browser_version, status (`pending`, `captured`, `blocked`), artifact_reference, observed_state, blocker_id): all 20 combinations EN/AR × light/dark × 1440/1024/768/390/320px. Base identity per data-model.md: "state_id + locale + theme + width_px. Five states × 20 combinations = 100 unique base identities." Heights: 900px for 1440/1024/768 widths; 844px for 390/320 widths (document justified deviations consistently). Rules: "Theme/locale must be observed, not merely requested"; "captured requires an inspectable artifact and all provenance; blocked requires a finding/reason and next action; missing artifact is not captured."
- [X] T014 [US2] Capture Student listing base cases (same 20-combination matrix, heights, and rules as T013) in `specs/001-admin-redesign-baseline/evidence/cases.md`, using safe existing/isolated records only and aliases instead of student identities; record observed state including any pre-existing overflow/clipping defect without fixing it.
- [X] T015 [US2] Capture Invoice listing base cases (same 20-combination matrix, heights, and rules as T013) in `specs/001-admin-redesign-baseline/evidence/cases.md`; never submit financial actions to obtain a screenshot.
- [X] T016 [US2] Capture Invoice show dialog open base cases (same 20-combination matrix, heights, and rules as T013) in `specs/001-admin-redesign-baseline/evidence/cases.md` through existing `admin/Finance/invoices/show_modal.blade.php` via the invoice listing, using safe existing isolated records; record modal scrolling, reachable actions, and visible state. Opening a dialog must not mark messages read, dispatch exports, or mutate records.
- [X] T017 [US2] Capture Attendance report base cases (same 20-combination matrix, heights, and rules as T013) in `specs/001-admin-redesign-baseline/evidence/cases.md`. This completes the 100 base identities (5 states × 20); verify all six categories are represented (dashboard, table, modal, student, finance, report — the same screen may satisfy multiple categories only if explicitly tagged in category_tags).
- [X] T018 [US2] Record targeted extra cases as distinct IDs in `specs/001-admin-redesign-baseline/evidence/cases.md` (never replacing base rows): true 200% browser zoom at desktop width (device scale alone is not a zoom check), 390×480 short-height, long-content, and available empty/error/loading states, plus any applicable role-variant cases; each is captured or explicitly blocked. Also record reference captures/observations of admin login and invoice print (read-only, files unchanged) for future bleed comparison; PDF checked only through already-available safe artifacts — do not dispatch exports to generate data. Artifacts must be retrievable: "A reference to a missing `/tmp` file is not durable evidence: record expiration and mark affected cases blocked if those artifacts disappear before review."
- [X] T019 [P] [US2] Record shell/table/modal behavior observations in `specs/001-admin-redesign-baseline/evidence/behavior.md` (BehaviorObservation rows: observation_id, state_id, role_alias, control_or_contract, baseline_labels/column_order, interaction_steps, expected_existing_behavior, actual_behavior, observed_at, provenance, status (`observed`, `blocked`, `not_applicable`), evidence_reference, finding_id): shell menus/sidebar/locale/theme/profile/notification controls, keyboard navigation and focus behavior, modal opening/dismissal/focus return, sidebar expanded/collapsed states. "Every not_applicable decision has a reason grounded in the selected screen/role"; label source inspection separately from runtime observation.
- [X] T020 [US2] Record data-table and plugin behavior in `specs/001-admin-redesign-baseline/evidence/behavior.md`: for student/invoice listings (and attendance report where applicable) column order/visibility, headings/visible fields, actions and order, record formatting, AJAX route and method, sanitized payload key names and response shape (never raw sensitive payloads, tokens, or row identities), page/search/order/filter capabilities, export-dialog inspection without submitting/dispatching any job ("Export control inspection is not export job completion"), permission-dependent actions/role variants, and chart/tooltip containers/configuration. No live financial, destructive, or school-record mutations (FR-008/FR-010/FR-011).

**Checkpoint**: US2 complete — 100 base cases accounted for as captured-or-blocked in `evidence/cases.md`, behavior recorded in `evidence/behavior.md` (SC-002, SC-003); US3 may proceed

---

## Phase 5: User Story 3 - Make a Safe Readiness Decision (Priority: P3)

**Goal**: Query baseline, classified findings, and a ready/blocked decision traceable to evidence (FR-009, FR-012, FR-013).

**Independent Test**: Review `specs/001-admin-redesign-baseline/evidence/readiness.md` and trace each applicable requirement to evidence or an explicit blocker, including the effect on whether visual implementation can begin.

### Implementation for User Story 3

- [X] T021 [P] [US3] Discover (do not add/enable) any existing request-associated SQL observer in `specs/001-admin-redesign-baseline/evidence/queries.md` (QueryObservation rows: observation_id, state_id/request_alias, source_or_runtime, observer_name, role_alias, fixture_alias, filters/sort/page_length, returned_rows, cache_context, observed_at, request_count, sql_count (only when measured), sanitized_query_signatures, repetition_pattern, comparison_observation_id, status, limitation/finding_reference). Do not edit providers/config/dependencies/tests or install a profiler/listener. data-model.md: "A source observation cannot fill runtime SQL count; HTTP request counts cannot satisfy the SQL gate."
- [X] T022 [US3] Record query comparisons in `specs/001-admin-redesign-baseline/evidence/queries.md` for data-heavy states (student/invoice listings, attendance report): "compare equivalent contexts at two supported result sizes when available" (e.g. 10 and 25 only if offered by the existing UI) with same filters/role/sort/cache/fixture, recording actual returned row counts, fixed/paging queries vs repeated per-record signatures, with bindings/tokens/identities redacted. data-model.md: "Missing SQL observation or a missing required comparison is unverified/blocked, not zero"; "Browser requests alone cannot establish absence of database N+1." Record source-level eager loading separately from runtime evidence; pre-existing findings are deferred backend issues — report impact, do not fix. If page lengths cannot vary, document the available comparison and limitation.
- [X] T023 [US3] Classify all findings in `specs/001-admin-redesign-baseline/evidence/findings.md` (Finding rows: finding_id, classification (`verified_fact`, `existing_defect`, `assumption`, `blocker`), affected_cases/contracts, description, evidence_reference or explicit absence reason, impact, next_action, requires_separate_authorization, status (`open`, `resolved`, `deferred`)): separate verified facts, pre-existing defects (with pre-redesign provenance), assumptions, and access gaps/blockers from T013–T022; "Deferral does not turn an unavailable required check into a pass"; "findings must separate facts from inferences; unresolved required evidence links to an open blocker."
- [X] T024 [US3] Produce the readiness decision in `specs/001-admin-redesign-baseline/evidence/readiness.md` (ReadinessDecision: work_item_id, assessed_at, scope_reference, gate_results, requirements_coverage, base_cases_expected/captured/blocked/pending, unresolved_findings, application_preservation_evidence, status (`unassessed`, `blocked`, `ready`), next_eligible_step, limitations): data-model.md validation — "counts total 100; every FR-001–013 maps to a gate/evidence reference" and "Ready requires 100 captured base cases, zero missing required checks, resolved scope, applicable role/behavior/query evidence and unchanged protected application/data surfaces." Assess exactly the seven contract gates: Scope, Preservation, Visual coverage, Behaviors/roles, Query baseline, Findings, Handoff. "An unavailable check is blocked, not passed or not_applicable." State next_eligible_step as the Phase 1 shared-shell redesign only if `ready`, otherwise the smallest next action that unblocks; "Ready never authorizes a backend change" and does not itself implement shell styling. Identify the next eligible work item and distinguish observed facts / assumptions / existing defects / unverified cases.

**Checkpoint**: US3 complete — `evidence/queries.md`, `evidence/findings.md`, and `evidence/readiness.md` give a traceable ready/blocked verdict (SC-005, FR-013)

---

## Phase 6: Polish & Cross-Cutting Concerns

**Purpose**: Preservation proof and handoff integrity. No application suite/build required; do not run the harness lifecycle blindly (its build regenerates assets) and do not run `npm run build` or `composer run dev` for this documentation feature.

- [X] T025 Verify application preservation and record results in `specs/001-admin-redesign-baseline/evidence/readiness.md`: run `git diff --check`, `git status --short`, and `git diff --name-only -- app routes resources public database config lang tests composer.json composer.lock package.json package-lock.json vite.config.js`; compare against the T002 starting-tree inventory including untracked application files. Expected: no new application-file changes from baseline work (file-preservation evidence only, not proof of data integrity — also record safe-environment/activity provenance and any observed side effects honestly).
- [X] T026 Validate record integrity across `specs/001-admin-redesign-baseline/evidence/cases.md`, `behavior.md`, `queries.md`, `findings.md`, and `readiness.md`: base counts reconcile to 100 (captured + blocked + pending = 100, extras separate), every captured case has a retrievable artifact_reference and complete provenance, every blocked case links a finding/reason and next action, and no record contains credentials, CSRF/session tokens, cookies, HAR payloads, student identities, or raw financial values.
- [X] T027 Cross-check FR-001–FR-013 and SC-001–SC-005 coverage in `specs/001-admin-redesign-baseline/evidence/readiness.md` against `specs/001-admin-redesign-baseline/spec.md`: each FR maps to gate/evidence or explicit blocker; confirm zero live destructive/financial transactions occurred and no shell/page styling was started; leave `specs/001-admin-redesign-baseline/evidence/readiness.md` status as `blocked` if any required check is missing, `ready` only when T024 criteria are fully met.

---

## Dependencies & Execution Order

### Phase Dependencies

- **Setup (Phase 1)**: No dependencies — can start immediately
- **Foundational (Phase 2)**: Depends on Setup completion — BLOCKS all user stories
- **User Stories (Phase 3+)**: All depend on Foundational phase completion
  - User stories can then proceed in priority order (P1 → P2 → P3); US1 must precede US2/US3 because cases/observations belong to the ScopeRecord, and US3 findings/readiness depend on US2 evidence
- **Polish (Final Phase)**: Depends on all desired user stories being complete

### User Story Dependencies

- **User Story 1 (P1)**: Can start after Foundational (Phase 2) — no dependencies on other stories; MVP scope
- **User Story 2 (P2)**: Can start after Foundational and US1 scope record — captures reference scope revision/state_ids
- **User Story 3 (P3)**: Can start after Foundational; query discovery (T021) may run in parallel with US2 captures (different file), but findings (T023) and readiness (T024) require US1 + US2 outputs

### Within Each User Story

- Source inspection before runtime claims; label provenance separately
- Models/services/endpoints order does not apply (no code); record files before conclusions in that story
- Story complete before moving to next priority

### Parallel Opportunities

- T019 [US2] `evidence/behavior.md` can run in parallel with the `evidence/cases.md` capture tasks T013–T018 (different files) once Foundational + US1 are done
- T021 [US3] query-observer discovery in `evidence/queries.md` can run in parallel with US2 captures (different file)
- Tasks editing the same record file (all `scope.md`, all `cases.md`, all `queries.md` tasks) are sequential — not marked [P]

---

## Parallel Example: User Story 2

```bash
# After Phase 2 + US1, in parallel (different files):
Task: "Capture Dashboard base cases in specs/001-admin-redesign-baseline/evidence/cases.md"   # T013, then T014-T018 sequentially into same file
Task: "Record shell/table/modal behavior observations in specs/001-admin-redesign-baseline/evidence/behavior.md"  # T019
```

```bash
# In parallel with US2 (different file):
Task: "Discover existing request-associated SQL observer in specs/001-admin-redesign-baseline/evidence/queries.md"  # T021
```

---

## Implementation Strategy

### MVP First (User Story 1 Only)

1. Complete Phase 1: Setup
2. Complete Phase 2: Foundational (CRITICAL — blocks all stories)
3. Complete Phase 3: User Story 1
4. **STOP and VALIDATE**: Review `evidence/scope.md` independently against SC-001
5. Do not deploy/demo application changes — this feature ships documents only

### Incremental Delivery

1. Complete Setup + Foundational → Foundation ready
2. Add User Story 1 → Test independently via scope record → MVP evidence
3. Add User Story 2 → Test independently via cases/behavior index (100 captured-or-blocked)
4. Add User Story 3 → Test independently via readiness traceability → ready/blocked handoff
5. Each story adds value without breaking previous stories; shell styling begins only under a later, separately scoped task if readiness is `ready`

### Parallel Team Strategy

With multiple developers:

1. Team completes Setup + Foundational together
2. Developer A: User Story 1 (`evidence/scope.md`)
3. Once scope states are fixed: Developer B: User Story 2 captures/behavior; Developer C: T021 query discovery in parallel
4. Developer B/C converge on User Story 3 findings/readiness

---

## Notes

- [P] tasks = different files, no dependencies
- [Story] label maps task to specific user story for traceability
- Each user story should be independently completable and testable
- Verify tests fail before implementing — N/A: no test tasks requested; do not invent test scripts
- Commit after each task or logical group — only when separately authorized; this feature authorizes no commit/push/merge
- Stop at any checkpoint to validate story independently
- Avoid: vague tasks, same file conflicts, cross-story dependencies that break independence
- Skipped by design: application tests/build, asset regeneration, seeding/resetting, login bypass, export dispatch, backend N+1 fixes, shell styling — all out of scope per FR-011 and constitution Principles I–III
