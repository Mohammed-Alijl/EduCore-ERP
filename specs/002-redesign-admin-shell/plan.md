# Implementation Plan: Phase 1 — Shared admin shell and style foundation

**Branch**: `docs/admin-redesign-plan` | **Date**: 2026-12-14 | **Spec**: [Phase 1](spec.md)

**Input**: `specs/002-redesign-admin-shell/spec.md`

**Spec Kit feature**: `002-redesign-admin-shell`. The feature pointer supplies this
identifier to setup. The actual Git branch is recorded above.

## Summary

Give staff a consistent sidebar, top bar, workspace background and footer across
the authenticated admin area. Limit implementation to two Blade files. Use the
existing master to load one static style partial and apply two literal classes.
Leave all page-specific designs for their planned turns. The
[Phase 0 decision](../001-admin-redesign-baseline/evidence/readiness.md) permits
this shared step. This document completes design only.

## Technical Context

**Language/Version** — Laravel 12 Blade, project PHP 8.3 target, CSS and the
existing English and Arabic templates. Check actual runtime versions before QA.

**Primary Dependencies** — Existing Bootstrap-style layout, locale styles, jQuery
menu and scrolling plugins, theme controls, icon fonts and notification menus.
Keep Yajra DataTables, charts and dialogs as protected integration points.

**Storage** — No schema, record or preference changes. Reuse the current theme
preference and existing permission state. Keep browser evidence private.

**Testing** — Existing Pest 4 listing coverage, full application suite, browser
comparisons, accessibility measurements, scoped diff and paired SQL observations.
See the [validation guide](quickstart.md).

**Target Platform** — Desktop, tablet and mobile browsers in English LTR and
Arabic RTL, light and dark, with keyboard, touch and zoom support.

**Project Type** — Existing server-rendered school management web application.

**Performance Goals** — Zero added requests, font downloads or per-row queries.
Keep each tested destination accessible in no more interactions than before.

**Constraints** — Preserve rendering logic, scripts, navigation, data, branding,
permissions and page internals. No new dependencies, builds, generated assets,
external stylesheets, broad resets or backend fixes.

**Scale/Scope** — One shared frame with 58 direct admin template references to
the authenticated master observed at `7c7072c`. Validate five representative
states across 100 base views, 35 additional comparisons and two permission
profiles. This sample does not constitute a visual audit of every admin page.

## Constitution Check

The [constitution](../../.specify/memory/constitution.md) permits admin Blade
and eligible first-party CSS. The chosen two-file scope also satisfies the
earlier Blade-only instructions. Pass here means the design respects the gate.
Implementation acceptance requires the actual checks in the validation guide.

| Principle | Before research | After design | Enforced boundary |
| --- | --- | --- | --- |
| I. Presentation only | Pass | Pass | One style-only include and two literal markers. All styles scoped to the authenticated screen. |
| II. Domain integrity | Pass | Pass | No business logic, data writes, backend, translations, bindings or authorization changes. |
| III. Query safety and Yajra | Pass | Pass | Preserve server-side listings. Repeat matched request and SQL measurements using the corrected baseline. |
| IV. UI, localization and accessibility | Pass | Pass | Existing structure, themes, directions and input methods retained. Contrast, focus and responsive checks defined. |
| V. Sequential verification | Pass | Pass | One shell work item. Stop on regressions or unavailable mandatory evidence before starting Phase 2. |

## Project Structure

### Documentation (this feature)

```text
specs/002-redesign-admin-shell/
├── spec.md
├── checklists/requirements.md
├── plan.md
├── research.md
├── data-model.md
├── contracts/shell-ui.md
└── quickstart.md
```

Task generation is a separate Spec Kit step. No task file is generated here.

### Source Code (repository root)

```text
resources/views/admin/layouts/
├── master.blade.php                  existing, minimal additions only
└── partials/shell-styles.blade.php   new, static presentation only
```

**Structure Decision** — Add `admin-ui-shell` to the existing body and
`admin-ui-workspace` to the existing content container inside `.main-content.app-content`.
Include `admin.layouts.partials.shell-styles` once after `admin.layouts.head`
and before the closing head in the authenticated master. This leaves the shared
head, guest layout, existing theme initialization and asset order intact.

The following remain read-only within `resources/views/admin/layouts/`:
`head.blade.php`, `master2.blade.php`, `main-sidebar.blade.php`,
`main-header.blade.php`, `partials/notifications.blade.php`, `sidebar.blade.php`,
`models.blade.php`, `footer.blade.php`, `footer-scripts.blade.php` and `scripts/`.
Preserve all other application files. If a rule needs a new hook outside the two
selected paths, record the constraint and reassess scope before proceeding.

## Phase 0 — Research decisions

[Research](research.md) resolves stylesheet ownership, opt-in placement, state
sources, responsive thresholds, overlay interactions and baseline selection.
These are Spec Kit planning stages within redesign Phase 1. They do not repeat
the completed redesign baseline.

## Phase 1 — Design and delivery sequence

Use the [presentation state model](data-model.md) and [UI contract](contracts/shell-ui.md)
throughout the following sequence. Each step remains part of one shell change.

1. **Confirm inputs.** Read the [queue](../../redesing-admin-plan.md),
   [visual guide](../../desing.md) and [source inventory](../001-admin-redesign-baseline/evidence/scope.md).
   Record Git state, confirm matching evidence and inspect runtime DOM, computed
   styles and class consumers before adding either marker. Trace the representative
   requests through their existing read-only dependencies. Establish the isolated
   comparison and capture any missing before state.
2. **Set the frame.** Add only the specified markers and include. Define screen-only
   tokens and dark overrides. Apply backgrounds to verified frame surfaces and
   gutters to the workspace marker. Measure net spacing with grid margins intact.
   Check guest isolation and a representative listing before adding control styles.
3. **Style navigation (US1).** Scope category text, icon color, selection, expansion,
   hover and focus to the primary sidebar. Retain logo variants, hierarchy, widths,
   collapse and overlay behavior. Compare both permission profiles.
4. **Style header controls (US2).** Apply surface, divider, target sizes, text
   and focus treatment. Check language, theme, profile, notifications and fullscreen.
   Preserve icon fonts and dynamic visibility. Inspect sticky positioning and menus
   with the existing scroll plugins active.
5. **Finish responsive and footer behavior (US3).** Check effective gutters and
   wrapping in both directions. Resolve clipping within the scoped rules only.
   Verify short pages, long tables, dialogs, zoom and reachable footer links.
6. **Validate the entire frame.** Run the [validation guide](quickstart.md).
   Review the diff and record evidence. Separate known issues from regressions.
   Correct shared causes within the selected files and repeat affected checks.
   Defer anything requiring behavior changes. Keep the dashboard pilot pending
   until the shell passes.

| Spec coverage | Acceptance evidence |
| --- | --- |
| FR-001, FR-002, FR-005 | SC-001, SC-004, SC-006. Matched frame, spacing, footer and exclusion comparisons |
| FR-003, FR-004 | SC-002, SC-003. Matched navigation, role and header operations |
| FR-006–FR-008 | SC-001, SC-003, SC-004. Direction, contrast, focus, zoom and overlay measurements |
| FR-009 | SC-002, SC-005. Response, permission and paired query comparisons |
| FR-010, FR-011 | SC-006. Protected files, excluded surfaces, extra cases and evidence review |
