# Feature Specification: Admin Redesign Phase 0 — Baseline and Exact Scope

**Feature Branch**: `docs/admin-redesign-plan`

**Created**: 2026-12-11

**Status**: Draft — quality validated; ready for planning, baseline work not yet performed

**Input**: User description: "start with the first phase on the phase 0 on redesing-admin-plan.md"

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Establish a Protected Starting Point (Priority: P1)

As the school system owner, I need a precise record of what the next redesign step may change
and what it must preserve, so appearance improvements cannot silently change school operations.

**Why this priority**: A trustworthy boundary is necessary before any visual implementation.

**Independent Test**: Review the scope record alone and determine the selected work item,
permitted presentation surfaces, protected operations and existing unrelated work without
reconstructing prior conversations.

**Acceptance Scenarios**:

1. **Given** the existing redesign plan, **When** Phase 0 identifies the next work item,
   **Then** it selects only the shared admin shell foundation and explicitly identifies its
   affected pages and presentation surfaces; later page redesigns remain pending.
2. **Given** existing local changes, **When** the starting point is recorded, **Then** their
   locations and ownership are identified and those changes remain untouched.
3. **Given** older instructions limit changes to templates while the latest constitution also
   permits admin stylesheets, **When** scope is recorded, **Then** the latest user-authorized
   boundary is stated and the conflicting older clauses are identified without rewriting them.
4. **Given** a requested improvement would affect business behavior, **When** scope is reviewed,
   **Then** the improvement is listed as deferred rather than included in the styling work.

---

### User Story 2 - Capture the Current Admin Experience (Priority: P2)

As a reviewer, I need consistent evidence of how the admin interface currently looks and works,
so I can compare future styling against real school workflows and identify existing problems.

**Why this priority**: Reliable comparisons distinguish redesign regressions from existing defects.

**Independent Test**: Open the baseline evidence index and locate the selected screen, language,
appearance mode, viewport and observed state for each available capture, or its explicit blocker.

**Acceptance Scenarios**:

1. **Given** safe authenticated access, **When** the baseline is captured, **Then** the dashboard
   and representative table, modal, student, finance and report surfaces have evidence in both
   supported languages and appearance modes across the required widths.
2. **Given** the selected work item's pages, **When** their existing experience is inventoried,
   **Then** visible information, actions, navigation, permission variants, filters, forms and
   interaction states are recorded without changing them.
3. **Given** missing access, unavailable records or failed capture attempts, **When** evidence
   is indexed, **Then** each missing case has a blocker and is never presented as verified.
4. **Given** existing layout or interaction defects, **When** they are observed, **Then** they
   are documented separately from the future redesign acceptance results and are not fixed here.

---

### User Story 3 - Make a Safe Readiness Decision (Priority: P3)

As the next redesign contributor, I need a clear readiness decision with traceable evidence and
limitations, so I can begin only the permitted visual work without guessing about safety.

**Why this priority**: A clear handoff prevents missing checks from being mistaken for completed work.

**Independent Test**: Review the readiness record and trace each applicable requirement to evidence
or an explicit blocker, including the effect on whether visual implementation can begin.

**Acceptance Scenarios**:

1. **Given** a complete baseline and scope record, **When** readiness is assessed, **Then** the
   shared shell can be marked ready and subsequent page redesigns remain unstarted.
2. **Given** a data-heavy screen and existing observation facilities, **When** its baseline is
   assessed, **Then** record-loading behavior is documented at comparable result sizes where
   available, and repeated per-record loading is flagged for separate investigation.
3. **Given** an unavailable required observation or a discovered unresolved scope conflict,
   **When** readiness is assessed, **Then** the affected gate is blocked with a reason and next
   action, rather than receiving a passing result.
4. **Given** any baseline findings, **When** the handoff is produced, **Then** it distinguishes
   observed facts, assumptions, existing defects and unverified cases and identifies the next
   eligible work item.

### Edge Cases

- Authenticated access works in only one language, theme or permission role: index available
  evidence and mark each missing case blocked; do not infer equivalent behavior.
- An existing error or empty state prevents a normal record view: preserve the observed state,
  identify the missing normal-state evidence and avoid fabricating records in the real system.
- Names, mixed-language identifiers or financial amounts overflow: record the defect and its
  affected viewport without hiding information or changing formatting.
- Shared shell changes could affect authentication, print or exported documents: identify
  those dependencies and the checks needed to exclude accidental styling changes.
- A widget opens outside the main page area: include its visible state and dependency in the
  scope assessment rather than assuming the page capture covers it.
- Existing loading repeats for each record, or observation facilities are absent: record the
  finding or limitation; no business-layer changes or system-wide performance claims follow.
- Baseline data or the starting revision changes during capture: record the difference and
  recapture affected cases before treating them as comparable evidence.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: Phase 0 MUST produce one scope and baseline package for the next shared admin shell
  work item, without performing redesign implementation or advancing the page queue.
- **FR-002**: The package MUST identify the current revision, branch, existing local changes,
  governing documents and any conflict between older restrictions and current authorization.
- **FR-003**: The package MUST enumerate exact candidate presentation files, affected admin pages
  and dependent dialogs/widgets, with the reason each belongs to the selected work item.
- **FR-004**: The package MUST inventory existing visible information, action order, destinations,
  form fields, table columns, permissions and interaction identifiers that future styling must
  preserve. It MUST identify applicable and unavailable role variants.
- **FR-005**: The package MUST identify shared style dependencies, precedence of existing styles,
  embedded presentation, theme and direction handling, and dependencies on existing interactive
  behavior, without changing those dependencies.
- **FR-006**: The baseline MUST cover the dashboard plus existing representative table, modal,
  student-record, finance and report surfaces. The same screen may satisfy multiple categories
  if explicitly identified; at least one existing screen MUST represent each category.
- **FR-007**: Each selected screen MUST have a capture or explicit blocker for every combination
  of English/Arabic, light/dark appearance and widths 1440, 1024, 768, 390 and 320px. Evidence
  MUST identify the screen, capture time, revision, viewport dimensions, locale, theme, safe
  data context and observed state.
- **FR-008**: The baseline MUST record existing keyboard/menu/modal behavior, table searching,
  sorting, paging and available export/filter controls, together with relevant empty, loading,
  error, long-content, 200% zoom and short-height cases or explicit limitations. Observations
  MUST NOT require live financial, destructive or school-record mutations.
- **FR-009**: Data-heavy screens MUST include available baseline evidence of record-loading
  behavior and repeated per-record work, with comparable fixture context and result sizes where
  supported. Existing observations MAY be reused with provenance. Unavailable observations
  MUST be marked unverified; no claim that the entire system is free of repeated loading is allowed.
- **FR-010**: Existing data-table capabilities and server-managed result handling MUST be recorded
  as protected behavior; replacement table workflows and full-record downloads are out of scope.
- **FR-011**: Phase 0 MUST preserve application files, business logic, stored records, language
  content, dependencies and generated assets. Evidence MUST use safe existing access and
  isolated data for any checks requiring writes; no real school data may be reset or seeded.
- **FR-012**: Findings MUST distinguish pre-existing defects, verified facts, assumptions and
  blockers. A defect requiring behavior or business-layer changes MUST be deferred separately.
- **FR-013**: The handoff MUST state ready or blocked for the selected work item, link each gate
  to evidence or a blocker, and identify the next permitted step. A required unavailable check
  MUST prevent a ready decision until resolved; safe independent discovery may continue.

### Key Entities *(include if feature involves data)*

These are assessment records, not new school-system data models or stored business records.

- **Scope record**: Selected work item, starting revision, exact presentation surfaces,
  dependencies, protected contracts and exclusions.
- **Baseline case**: Screen/state, language, theme, viewport, role/data context, capture time,
  evidence reference and result or blocker.
- **Finding**: Observation classified as existing defect, verified fact, assumption or access gap,
  with affected scope, evidence and deferred action when needed.
- **Readiness decision**: Evidence coverage, gate results, unresolved blockers and next eligible step.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: A reviewer can identify one next work item, all its candidate presentation surfaces
  and all protected behavior from the scope package, with zero unresolved scope ambiguities
  before implementation is marked ready.
- **SC-002**: Every selected screen has all 20 language/theme/width combinations accounted for
  by inspectable evidence or explicit blockers; a ready decision has zero blocked required cases.
- **SC-003**: All six representative surface categories have an identified existing screen,
  and every applicable behavior and data-loading assessment has evidence or a stated limitation.
- **SC-004**: Phase 0 causes zero changes to application behavior, school records or existing
  application files and performs zero live destructive or financial transactions.
- **SC-005**: Every finding and readiness gate is traceable to evidence or an explicit reason
  it remains unverified; reviewers can distinguish existing defects from future regressions.

## Assumptions

- This invocation specifies Phase 0; execution and evidence collection follow planning and task
  definition. Creating this specification does not mean the baseline was performed.
- The next work item is the shared shell foundation in Phase 1 of the existing plan. The first
  Academic listing is a later queue item, not a reason to skip the shell or dashboard pilot.
- The current branch remains in use; feature numbering and the specification directory are
  independent of the branch name. No new branch hook is configured at specification creation.
- The constitution's latest user-authorized presentation scope governs future implementation.
  Older contradictory scope wording is an explicit dependency to assess, not permission to
  change those documents during this specification command.
- Existing secure access, representative roles, safe data, a browser and observation facilities
  are dependencies for baseline execution; their availability has not been verified here.
- The design specification and redesign plan supply the intended visual direction and ordering;
  no visual choices or business capabilities are added in Phase 0.
- Evidence must avoid exposing student identities, credentials or financial details beyond the
  authorized review context; isolated or sanitized fixtures are preferred for shareable captures.
