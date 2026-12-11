# Baseline Evidence and UI Preservation Contract

This contract defines assessment outputs and the existing UI contracts to inventory. It adds
no HTTP endpoint, payload format, application feature or external integration.

## Required delivery

Under the feature's `evidence/`, deliver `scope.md`, `cases.md`, `behavior.md`, `queries.md`,
`findings.md` and `readiness.md` following [data-model.md](../data-model.md).
Every record links back to the starting scope/revision; binaries have retrievable artifact
references. A reference to a missing `/tmp` file is not durable evidence: record expiration
and mark affected cases blocked if those artifacts disappear before review.

## Capture contract

Base states: dashboard, students listing, invoices listing, invoice show modal, attendance report.
Each requires English/Arabic × light/dark × 1440/1024/768/390/320px. Default heights: 900px for
1440/1024/768 widths; 844px for 390/320 widths. Document justified deviations consistently.
Capture actual locale/theme and the complete intended state. Record existing overflow/clipping;
do not modify CSS, suppress content or fabricate a clean baseline. Page screenshots and extra
closeups may supplement each other; all content needed for comparison remains retrievable.

For each state, inventory headings, visible fields/columns, actions and order, record formatting,
permission variants, empty/error/loading states and any shared shell/widget dependencies. Capture
modal scrolling/reachable actions, keyboard focus and return behavior. Extra 200% browser zoom,
390×480, long-content and role cases are separately indexed. Missing applicable evidence blocks
its gate. Existing defects and failed attempts remain documented, not silently overwritten.

## Protected UI/data contracts

- Keep existing routes, locale behavior, authentication/permissions and shell control hooks.
- Inventory IDs/classes used by scripts, data attributes, form names/actions/methods, CSRF/method
  conventions, translated labels and validation rendering. Store no token or credential values.
- Preserve Yajra/server-side table initialization and current page/search/order/filter contracts.
  Record endpoint/method and sanitized key names, not raw sensitive payloads. Preserve data/column
  mappings, record counts, response shape, action hooks and export capabilities.
- Preserve chart/tooltip containers and data configuration. No calculation or data display change.
- Preserve profile/notification/theme/sidebar interactions; opening controls must not be confused
  with authorization to mark messages read, save settings or mutate real records.
- Identify auth/print/PDF boundaries and whether shared styles could bleed into those surfaces.

## Safety contract

Use an existing approved isolated environment for any state that may write, including opening
controls with side effects or starting queued exports. No production seeding/resetting, role
changes, bypass login, queued export dispatch, financial action, delete/archive/restore or student
mutation. If safe fixtures/access are unavailable, record blockers and continue read-only work.
Do not enable tooling by editing providers, config, dependencies, tests or frontend scripts.

## Evidence acceptance and readiness

| Gate | Acceptance |
| --- | --- |
| Scope | One shell work item, exact future candidates/dependencies, current CSS permission resolved |
| Preservation | Application paths unchanged against recorded starting tree; no live data mutations |
| Visual coverage | All 100 base cases captured with provenance; required extras accounted for |
| Behaviors/roles | Applicable shell/table/modal/plugin interactions and permission variants evidenced |
| Query baseline | Actual suitable request-associated SQL evidence and comparisons where applicable |
| Findings | Facts, assumptions, existing defects and blockers distinguished and traceable |
| Handoff | FR-001–013 coverage, ready/blocked verdict and next eligible step |

Ready requires all applicable gates to pass. An unavailable check is blocked, not passed or
not_applicable. Query evidence from a standalone SQL tool or a network panel is insufficient to
measure application request queries. A defect outside scope is deferred; if it prevents assessment,
readiness stays blocked. No gate grants permission to edit backend or begin later queue pages.
