# Tasks: Phase 1 — Shared admin shell and style foundation

**Input** — [Plan](plan.md), [specification](spec.md), [research](research.md), [state model](data-model.md), [UI contract](contracts/shell-ui.md) and [validation guide](quickstart.md).

**Organization** — All six checklist phases belong to one redesign work item, the authenticated shell. Dashboard content remains queued for redesign Phase 2.

**Verification** — Use the existing tests and browser comparisons required by the plan. Keep evidence private and record outcomes in the handoff. No new tests or instrumentation.

## Format and path conventions

Paths are relative to the repository root. Only `resources/views/admin/layouts/master.blade.php` and `resources/views/admin/layouts/partials/shell-styles.blade.php` may change in the application. Every other referenced path is read-only. Run tasks in order except for the explicitly paired `[P]` observations. Check off a task only after its required evidence is available.

## Phase 1: Setup (Shared Infrastructure)

**Goal** — Establish a safe and reproducible before state.

- [x] T001 Record the branch, starting SHA, staged and unstaged diffs and untracked files. Read `AGENTS.md`, `docs/agent/README.md`, the mapped guides, harness state, `.specify/memory/constitution.md`, `redesing-admin-plan.md` and `desing.md`. Confirm the two application paths in `specs/002-redesign-admin-shell/plan.md` and preserve unrelated changes.
- [x] T002 [P] Verify the private case references and checksums in `specs/001-admin-redesign-baseline/evidence/cases.md` against `specs/001-admin-redesign-baseline/evidence/scope.md`. Identify stale captures and missing role, zoom, print or PDF references before comparing.
- [ ] T003 [P] Confirm isolated database, sessions, cache, queue and mail settings, existing FULL and VIEWER access, browser, installed assets and request-associated SQL observation per `specs/002-redesign-admin-shell/quickstart.md` §1. Review `.harness/project.json` without running its asset build.
- [x] T004 Trace the dashboard, Students, Invoices, invoice dialog and Attendance from `routes/admin.php` through existing controllers, data services and views using `specs/001-admin-redesign-baseline/evidence/behavior.md`. Record current hooks, role differences and known defects from `specs/001-admin-redesign-baseline/evidence/findings.md`.
- [ ] T005 Refresh affected before states on the unstyled revision using `specs/002-redesign-admin-shell/data-model.md` evidence keys. Establish comparable browser requests and warmed SQL samples per `specs/001-admin-redesign-baseline/evidence/queries.md`. Keep raw data outside Git and report unavailable checks.

**Checkpoint** — Confirm matching inputs, isolation and protected paths before styling. No new accounts, permission edits, real transactions or export dispatch.

## Phase 2: Foundational (Blocking Prerequisites)

**Goal** — Apply one shared style foundation exclusively to authenticated screens.

- [x] T006 Inspect `resources/views/admin/layouts/master.blade.php`, `resources/views/admin/layouts/head.blade.php` and `resources/views/admin/layouts/master2.blade.php` against `specs/002-redesign-admin-shell/research.md`. Record computed style order, theme startup, content offsets, nested containers and class consumers in both locales. Confirm the proposed markers are unused.
- [x] T007 Create `resources/views/admin/layouts/partials/shell-styles.blade.php` with one static screen-only style block. Scope `--admin-ui-` tokens from `desing.md` to `body.admin-ui-shell`, with dark values for both the marked dark body and the marked body beneath `html.dark-theme`. Avoid global resets and inherited page-wide typography.
- [x] T008 In `resources/views/admin/layouts/master.blade.php` append `admin-ui-shell` to the existing body and `admin-ui-workspace` to the existing content container only. Include `admin.layouts.partials.shell-styles` once immediately after the head include. Preserve every other expression and element. “Only the authenticated layout opts in. Preserve the page's existing language and theme selection.”
- [x] T009 In `resources/views/admin/layouts/partials/shell-styles.blade.php` apply the neutral canvas and logical workspace gutters of 24 px at 992 px and above, 20 px at 768–991 px and 16 px below 768 px. “Only the surrounding canvas and gutters change. Preserve forms, tables, column order, dialogs and chart dimensions within their available space.”
- [ ] T010 Verify the rendered `resources/views/admin/layouts/master.blade.php` on dashboard and Students in both directions and themes. Measure net gutters after grid offsets. Confirm login via `resources/views/admin/Auth/login.blade.php` has neither marker nor partial. Check for additional requests, altered icon rendering and page-wide overflow.

**Checkpoint** — All foundation tasks must pass before starting a story. Keep existing theme logic, scripts, structural classes and assets intact.

## Phase 3: User Story 1 — Find the current section and move between tasks (Priority: P1, MVP)

**Goal** — Make current location, permitted destinations and navigation states recognizable.

**Independent test** — From the dashboard reach Students, Invoices and Attendance as FULL and VIEWER. Toggle and reopen navigation. Identify the current destination without color and confirm the same permitted links, order and interaction counts as before.

### Acceptance preparation

- [x] T011 [P] [US1] Compare `resources/views/admin/layouts/main-sidebar.blade.php` against FULL and VIEWER menu inventories. Record logo variants, visible groups, destinations and current item for each route. “A visible child retains its parent and original order. Use existing selection, permission and expansion signals.”
- [x] T012 [P] [US1] Map the URL matching, parent and sibling traversal, slide and sub-slide toggles, hover, overlay and resize transitions in `public/assets/admin/plugins/side-menu/sidemenu.js`. Compare with `public/assets/admin/css/sidemenu.css` and `public/assets/admin/css-rtl/sidemenu.css`.

### Implementation

- [x] T013 [US1] Style the primary sidebar surface, section labels, navigation text and muted icons in `resources/views/admin/layouts/partials/shell-styles.blade.php`. Preserve logo swaps, icon fonts, scrolling and existing 240 px expanded and 80 px compact widths where applicable.
- [x] T014 [US1] In `resources/views/admin/layouts/partials/shell-styles.blade.php` distinguish current, expanded, hovered and keyboard-focused items. Use the guide's blue selection treatment and a non-color cue such as an inset leading line. Target actual menu items and preserve all plugin-owned state classes.
- [ ] T015 [US1] Run the independent navigation test against `specs/001-admin-redesign-baseline/evidence/behavior.md` in English and Arabic, light and dark. Check expanded, compact, temporary hover and mobile overlay states at 767/768 and 1024/1025 px. Confirm closing the menu restores page access.

**Checkpoint** — US1 demonstrates the navigation MVP. Record differences before styling the header.

## Phase 4: User Story 2 — Use the header in either language and theme (Priority: P2)

**Goal** — Keep account, notification, language and display controls readable and reachable.

**Independent test** — On the dashboard, navigate by keyboard, open and dismiss each supported menu, change language, toggle theme and reload, then enter and exit fullscreen where supported. Compare visibility, focus and behavior in all four language/theme combinations.

### Acceptance preparation

- [x] T016 [P] [US2] Map direct anchors, siblings, responsive visibility, sticky placement and fullscreen behavior from `resources/views/admin/layouts/main-header.blade.php` and `public/assets/admin/js/custom.js`. “A control retains its original target, input methods and dismissal behavior. Search, mail and account links keep their content.”
- [x] T017 [P] [US2] Inspect `resources/views/admin/layouts/partials/notifications.blade.php` and `public/assets/admin/js/notifications.js` for dynamic list, indicator, count, loading and empty states. “Preserve displayed values and updates. Opening the menu never authorizes performing an action during QA.”

### Implementation

- [x] T018 [US2] In `resources/views/admin/layouts/partials/shell-styles.blade.php` style the top bar with a neutral surface, lower divider, consistent 36–40 px icon targets and legible text. Preserve sticky behavior, search, mail, logo variants, language switch, theme icon visibility and fullscreen control.
- [x] T019 [US2] Refine only verified header menu descendants in `resources/views/admin/layouts/partials/shell-styles.blade.php` for profile, language and notification presentation. Keep positioning, scrolling, counts, unread indicators, existing display rules, focus and dismissal intact. Avoid global dropdown, icon and SVG overrides.
- [ ] T020 [US2] Execute the independent header test per `specs/002-redesign-admin-shell/contracts/shell-ui.md`. Check Tab and Shift+Tab, supported activation, outside dismissal, theme startup and persistence, long names, mixed identifiers, counts and reachable controls near screen edges. Preserve notification state.

**Checkpoint** — US2 passes independently and navigation remains usable after language and theme changes.

## Phase 5: User Story 3 — Keep working on small screens and at high zoom (Priority: P3)

**Goal** — Keep records, dialogs, footer and last actions reachable on narrow or enlarged displays.

**Independent test** — At 390×480 and separately at true 200% browser zoom, reach the last menu link, search Students, open and dismiss invoice details, reset Attendance and reach the footer without a lingering overlay or whole-page horizontal scroll.

### Acceptance preparation

- [x] T021 [P] [US3] Inspect `resources/views/admin/layouts/footer.blade.php` and measure wrapped content against its height utilities on short and long pages. “All text and links remain readable and reachable after content, including at 200% zoom.”
- [x] T022 [P] [US3] Inspect `resources/views/admin/Finance/invoices/show_modal.blade.php` against `specs/001-admin-redesign-baseline/evidence/cases.md`. Record the existing dialog, overlay, scroll and close behavior. Identify the table trigger states and original focus-return issue before making responsive adjustments.

### Implementation

- [x] T023 [US3] In `resources/views/admin/layouts/partials/shell-styles.blade.php` style the footer surface, divider, links and secondary text. Where measurements show clipping, allow natural wrapping and use the existing height as a minimum. Preserve translated text, year and owner links.
- [x] T024 [US3] In `resources/views/admin/layouts/partials/shell-styles.blade.php` resolve measured shell spacing and wrapping conflicts in both directions. Check the 991/992 px gutter transition separately from sidebar thresholds. Retain existing local table scrolling, overlay placement and sticky offsets without hiding content or introducing stacking contexts.
- [ ] T025 [US3] Execute the independent short-height and zoom test from `specs/002-redesign-admin-shell/quickstart.md`. Resize with navigation open and closed. Verify the last row, dialog footer, final controls and footer links are reachable and no invisible layer intercepts input.

**Checkpoint** — US3 works on its own and all three stories are ready for shared regression checks.

## Phase 6: Polish & Cross-Cutting Concerns

**Goal** — Establish whether the whole shell can be accepted before the dashboard pilot.

- [x] T026 Review `resources/views/admin/layouts/partials/shell-styles.blade.php` against `desing.md` and remove duplicate or leaking rules. Check actionable text at least 14 px, Arabic shaping, regular and Arabic line heights, icon families, reduced motion and functional feedback. Measure a visible 2 px focus outline with 2 px offset, text contrast of at least 4.5:1 and large text and essential indicators at least 3:1 in both themes.
- [x] T027 Audit `resources/views/admin/layouts/master.blade.php` and `resources/views/admin/layouts/partials/shell-styles.blade.php` against the starting tree. Inspect untracked files plus staged and unstaged diffs, run `git diff --check` and `git diff --cached --check`, and confirm only the two markers, one include and scoped styling changed. Preserve all backend code, directives, forms, data attributes, scripts and permissions.
- [x] T028 Run `php artisan test --compact --filter=AdminListingTest` for `tests/Feature/AdminListingTest.php` followed by `php artisan test --compact` in the confirmed isolated test environment. Record actual outcomes. Leave test files and generated assets untouched.
- [ ] T029 Compare all 100 IDs in `specs/001-admin-redesign-baseline/evidence/cases.md` using dashboard, Students, Invoices, invoice details and Attendance, EN/AR, light/dark, 1440×900, 1024×900, 768×900, 390×844 and 320×844. Record computed direction, theme, offsets, clipping, document width, wrapping and private before/after references.
- [ ] T030 Reconcile all 35 extra IDs per `specs/002-redesign-admin-shell/quickstart.md` §3. Reuse matching story observations, compare role-specific actions and exports, and check slow, empty, interrupted and recovered states. Verify the invoice trigger is absent until rows exist. Retain the historical 500 evidence without recreating a backend defect.
- [ ] T031 Verify excluded surfaces per `specs/001-admin-redesign-baseline/evidence/scope.md` using safe sign-in, standalone error, public, student and guardian references, independent invoice print preview and existing PDF output. Record missing references as unverified. Do not dispatch an export.
- [ ] T032 Compare original Yajra requests, response keys, results, ordering, filters, paging and row actions against `specs/001-admin-redesign-baseline/evidence/queries.md`. Follow `specs/002-redesign-admin-shell/quickstart.md` §4 for isolated warmed SQL samples at 10 and 25 rows plus 100 for Students and Invoices. Investigate variance from 26 student, 24 invoice and 18 attendance executions. Require no added requests or per-row growth.
- [ ] T033 Review FR-001 through FR-011 and SC-001 through SC-006 in `specs/002-redesign-admin-shell/spec.md` against actual evidence. Correct shell regressions only within the two authorized paths and repeat every affected check. Hand off changed paths, outcomes, private evidence references, known findings, blockers and next eligible step per `specs/002-redesign-admin-shell/quickstart.md` §5. Stop any temporary QA server.

**Checkpoint** — Leave failed or unavailable requirements open. Only verified completion permits the separate dashboard pilot in `redesing-admin-plan.md`.

## Dependencies & Execution Order

### Phase dependencies

```text
T001 → (T002 + T003) → T004 → T005 → T006–T010
  → US1 (T011 + T012) → T013–T015
  → US2 (T016 + T017) → T018–T020
  → US3 (T021 + T022) → T023–T025
  → T026–T033 → acceptance decision
```

### User story dependencies

Each story uses the same foundation and has its own observable outcome. Follow priority order because all three write to one style partial. No story requires a new data model, route, service or endpoint.

### Within each user story

Finish both read-only checks before styling. Use the existing state transitions, apply the narrow rules, then run that story's independent test. Record the result before proceeding.

### Parallel opportunities

After T001, T002 can verify the evidence inventory while T003 checks environment isolation. Within each story, the following pairs can run concurrently once the preceding checkpoint passes. Keep browser sessions independent and serialize SQL measurements.

## Parallel Example: User Story 1

T011 compares the rendered menu with permitted destinations while T012 maps script and stylesheet state transitions.

## Parallel Example: User Story 2

T016 checks header controls and direct anchor relationships while T017 reviews notification rendering and updates.

## Parallel Example: User Story 3

T021 measures footer wrapping while T022 inspects the invoice dialog and overlay in a separate session.

## Implementation Strategy

### MVP First (User Story 1 Only)

Complete T001–T015 and demonstrate navigation for both roles. This is an internal review point. The entire shell still requires the remaining work before release.

### Incremental Delivery

Add the header, then responsive and footer refinements. Recheck prior stories whenever shared rules change. Run the full acceptance phase before advancing the redesign queue.

### Parallel Team Strategy

Assign independent observations to separate reviewers if available. Use one editor for the shared partial and one stable revision for final comparison.

## Notes

Keep raw screenshots, credentials and business records out of Git. Defer issues requiring protected changes and report the owning path. No commits, pushes or deployment are part of this checklist.
