# Feature Specification: Phase 1 — Shared admin shell and style foundation

**Feature Branch**: `docs/admin-redesign-plan`

**Created**: 2026-12-14

**Status**: Draft

**Input**: Phase 1 of the [admin redesign plan](../../redesing-admin-plan.md)

School staff need to recognize their current location, move between tasks and reach
account controls without losing sight of their work. Phase 1 gives the authenticated
workspace a consistent frame. The frame comprises the sidebar, top bar, background
and spacing around the working area, and footer. Individual page designs stay in
their existing place in the redesign queue.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Find the current section and move between tasks (Priority: P1)

As an administrator, I want to distinguish the current section from other destinations
and open the next permitted area without having to relearn the navigation.

**Why this priority**
The same navigation serves every admin page. A confusing selection or missing link
can interrupt work across the school.

**Independent Test**
Starting on the dashboard, visit Students, Invoices and Attendance with the full
administrator and the restricted viewer. Compare each menu with its Phase 0 counterpart.

**Acceptance Scenarios**

1. **Given** an expanded sidebar, **When** I select a destination, **Then** the existing
   destination opens, the current section stands out even without color, and the original
   school branding, category order, labels and icons remain recognizable.
2. **Given** a restricted account, **When** I expand a group or reopen the sidebar,
   **Then** I see the same permitted destinations and actions in the same order as before.
3. **Given** a collapsed sidebar, **When** I expand it and return to the current section,
   **Then** I can identify my location and reach its links without an additional step.

### User Story 2 - Use the header in either language and theme (Priority: P2)

As a staff member working in Arabic or English, I want to check notifications,
open my profile and change display preferences without controls crowding one another.

**Why this priority**
The header provides daily account controls even when space is limited or reading
direction changes.

**Independent Test**
Use the header on the dashboard in both languages and themes. Open and dismiss each
menu, switch locale and theme, and enter and exit fullscreen where already supported.

**Acceptance Scenarios**

1. **Given** light or dark mode, **When** I switch theme and revisit a page, **Then**
   the current theme follows the existing preference rules and all shell surfaces,
   icons, labels and states remain legible together.
2. **Given** English navigation, **When** I switch to Arabic and back, **Then** the
   layout follows the reading direction, Arabic marks remain clear and mixed text,
   names and identifiers retain their meaning and order.
3. **Given** a keyboard user, **When** I traverse the header and operate the profile,
   notification and fullscreen controls, **Then** focus is visible, menus remain
   reachable and the existing opening, dismissal, focus and notification behavior
   is preserved.

### User Story 3 - Keep working on small screens and at high zoom (Priority: P3)

As a school administrator, I want the workspace frame to leave enough room to
read a record, filter a report or close a dialog on a phone or enlarged display.

**Why this priority**
Staff must be able to finish existing tasks when the usable screen area is small.

**Independent Test**
At phone widths, at short height and at 200% browser zoom, open and close the menu,
search Students, inspect an invoice and filter Attendance. Reach the final controls
and footer without changing school data.

**Acceptance Scenarios**

1. **Given** a narrow screen, **When** I open and close the navigation, **Then**
   I can reach the last menu item and resume work without a lingering overlay or
   horizontal scrolling of the whole page.
2. **Given** an open invoice dialog, **When** I scroll its details and dismiss it,
   **Then** all existing actions remain reachable, the header cannot obscure the
   dialog, and the underlying listing behaves as in Phase 0.
3. **Given** a wide report or a short page, **When** I reach the end of the content,
   **Then** wide data can scroll within its existing area and the footer remains
   separate from records, controls and messages.

### Edge Cases

- Long names, bilingual labels and large notification counts must remain readable
  without displacing the menu toggle or making another action unreachable.
- An empty panel, slow listing, failed chart or unsuccessful search must leave
  navigation usable and preserve existing progress, empty and error feedback.
- A menu opened near a screen edge must stay reachable after resizing or zooming.
  A dismissed overlay must stop covering the working area.
- A role with fewer destinations must retain its existing visibility rules.
  Record pre-existing inconsistencies separately from any new regression.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The redesign MUST cover only the four shared areas described above.
  Retain every existing label, brand asset, destination, control, footer detail,
  displayed value and operation. Page headings, cards, charts, tables, forms,
  dialogs and report designs remain outside this phase.
- **FR-002**: The shell MUST follow the [design guide](../../desing.md) in both themes.
  Use a cool neutral workspace, white surfaces in light mode and corresponding dark
  surfaces in dark mode, subtle dividers, and blue for actions and selection. Reserve
  status colors for their existing meanings. Exclude decorative gradients, glow,
  glass effects, oversized rounding and decorative motion from the shell.
- **FR-003**: The sidebar MUST distinguish categories, current destination,
  expanded groups, hover and keyboard focus. Preserve its existing width, order,
  permission rules, collapse thresholds and opening and closing behavior.
- **FR-004**: The header MUST keep the existing sidebar toggle, language, theme,
  notification, profile and fullscreen controls wherever currently available.
  Preserve their labels, counts, menus, actions, destinations and preference behavior.
  Use consistently sized 36–40 px icon controls with a clear lower divider.
- **FR-005**: The workspace MUST follow the guide's 24 px desktop, 20 px tablet
  and 16 px phone spacing around the work area. Keep the footer readable and
  clear of content at both short and long page heights.
- **FR-006**: English and Arabic MUST retain their respective reading directions.
  Use the guide's neutral typography, at least 14 px for actionable text, with
  sufficient space for Arabic marks and wrapped labels. Preserve icon shapes,
  numbers, dates, currencies and mixed-direction identifiers.
- **FR-007**: The shell MUST preserve accessible names, keyboard order, focus,
  existing dismissal behavior and interaction feedback. Selection and focus MUST
  have a visible cue beyond color. Normal text MUST reach 4.5:1 contrast and
  large text and essential control indicators 3:1 in both themes.
- **FR-008**: Shell elements MUST keep menus, overlays and working content reachable
  across the tested widths, short height and zoom. Preserve existing local scrolling
  and prevent new clipping, overlap or page-wide horizontal scrolling.
- **FR-009**: Existing role-specific content, filters, ordering, pagination, row
  actions, charts, dialogs and export options MUST retain their previous behavior.
  The visual change MUST introduce no new data requests or repeated record lookups.
  Compare equivalent roles, filters and result sizes against the
  [Phase 0 measurements](../001-admin-redesign-baseline/evidence/queries.md).
- **FR-010**: The shared treatment MUST leave sign-in, standalone errors, printing,
  PDF output, public pages and student and guardian workspaces visually unchanged.
  Existing school workflows, permissions and stored information MUST remain unchanged.
- **FR-011**: Acceptance MUST compare the same states and roles against the
  [baseline cases](../001-admin-redesign-baseline/evidence/cases.md). Record any
  pre-existing issue separately. A new regression or missing required observation
  keeps Phase 1 open before the dashboard pilot.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: In all 100 comparisons, the shared frame matches the approved palette,
  typography and spacing with zero newly obscured actions or page-wide overflow.
  Compare the dashboard, Students, Invoices, invoice details and Attendance in English
  and Arabic, light and dark, at widths of 1440, 1024, 768, 390 and 320 px.
- **SC-002**: For both assessed roles, every previously available destination and
  action remains available in its original order. No restricted action becomes
  available. Staff can identify the current section and reach each of the three
  assessed listings in no more interactions than in Phase 0.
- **SC-003**: All previously supported header and sidebar operations succeed by
  their existing input methods in each language and theme. Every tested keyboard
  focus position remains visible and all measured shell contrast pairs meet FR-007.
- **SC-004**: At 200% browser zoom and separately at 390×480, reviewers can reach the
  last navigation item, search Students, close invoice details, reset Attendance
  filters and reach the footer without losing access to any required control.
- **SC-005**: Matched listing checks at 10 and 25 rows show identical results and
  no additional work per row attributable to the shell. The 100-row student and
  invoice samples confirm the same outcome. No new requests are needed to display
  existing information.
- **SC-006**: Reviewers find no unintended changes to page content or excluded
  surfaces and no new regressions in the applicable 35 additional Phase 0 checks,
  including long content, loading, empty and failure conditions.

## Assumptions

- The [Phase 0 decision](../001-admin-redesign-baseline/evidence/readiness.md)
  is the starting point. Comparable private evidence, isolated accounts and
  representative data must be available or re-established for verification.
  Use safe references for independent print and PDF comparisons.
- The [project constitution](../../.specify/memory/constitution.md) governs
  presentation scope and verification. The shared shell is the single work item.
  The dashboard pilot and all other page redesigns follow separately.
- The [known findings](../001-admin-redesign-baseline/evidence/findings.md)
  remain baseline conditions. This phase does not repair permission differences,
  invoice focus return or missing resources. Verification must avoid live record
  changes, financial operations and export dispatch.
