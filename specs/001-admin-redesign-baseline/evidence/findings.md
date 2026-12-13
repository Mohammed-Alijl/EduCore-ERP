# Findings — Admin Redesign Phase 0 (US3)

## Current findings from the isolated run on 2026-12-13

| ID | Classification and status | Evidence, impact and next action |
| --- | --- | --- |
| B-ACCESS-001 | Resolved for FULL | Normal sign-in worked on a local isolated copy. See scope.md. Restricted access is tracked separately. |
| B-QUERY-001 | Resolved for accessible requests | Existing MySQL counters and serialized HTTP observations provided paired measurements in queries.md. All three listings have comparable measurements. |
| B-INVOICE | Fixed and retested | The missing AcademicYearService import caused the original 500. Listing, AJAX, modal and print were reassessed. See behavior.md and cases.md. |
| B-ROLE | Resolved | FULL and temporary VIEWER were compared on all three listings. See behavior.md. |
| B-STATE | Resolved | Seven conditional checks captured, including invoice trigger availability. No independent dialog fetch exists. See cases.md. |
| F-STUDENT | Existing permission mismatch | VIEWER receives nine headers but requests eight columns. The show control is missing despite show markup in the response. Review the gates separately before changing behavior. |
| F-FOCUS | Existing keyboard issue | Escape closed the invoice dialog without returning focus to its trigger. Track separately from styling. |
| F-EXPORT | Source discrepancy | Attendance buttons and modal includes check different permission names. Preserve the existing gates and review separately. |
| F-NPLUS1 | Fixed and retested | Four lookups per student previously caused linear growth. All three page sizes now measure 26 executions. See queries.md. |
| F-ASSET | Existing resource failure | Browser received 404 for /assets/admin/plugins/ionicons/ionicons.js. Preserve for comparison and assess separately. |
| F-LAYOUT | Verified fact | All 100 base captures had document width equal to viewport width. This check cannot rule out clipping inside a component. |

## Original discovery log before browser access

The entries below preserve the initial assessment. The current table supersedes its statuses.
The former no-defect entry describes only the initial source review.

Classifications per data-model.md: `verified_fact`, `existing_defect`, `assumption`, `blocker`.
Facts are separated from inferences; every unresolved required check links to an open blocker.
"Deferral does not turn an unavailable required check into a pass."

| finding_id | classification | Description | Affected cases/contracts | Evidence reference | Impact | Next action | requires_separate_authorization | status |
| --- | --- | --- | --- | --- | --- | --- | --- | --- |
| B-ACCESS-001 | blocker | No safe authenticated admin environment/fixture/roles were provided or running; data isolation unconfirmed; no server started by the assessment | All 100 base cases, 35 extras, OBS-SHELL/TABLE/PLUGIN/ROLE runtime rows; FR-006–FR-009 | `evidence/scope.md` T004; `evidence/cases.md` header | Visual coverage and behavior gates cannot pass; readiness must be blocked | Owner provides existing safe isolated environment + representative role/fixture aliases; recapture with provenance | yes — for any environment/credential provisioning (none invented here) | open |
| B-QUERY-001 | blocker | No existing request-associated SQL observer found (no listener/query-log/Telescope/Debugbar/Clockwork); Boost MCP present but not request-associated for browser requests | Query baseline gate; FR-009; OBS-Q-RUNTIME-01…03 | `evidence/queries.md` T021 | Record-loading behavior unverified; repeated per-record work can neither be confirmed nor excluded; no N+1-free claim permitted | Provide access to an existing observer in the safe environment, or separately authorize instrumentation as a backend task | yes — adding instrumentation is a backend change, out of redesign scope | open |
| F-FACT-01 | verified_fact | Students and invoices listings are server-side Yajra DataTables at source level | FR-010 protected contract | `behavior.md` OBS-TABLE-01…04 (file:line) | Later styling must preserve endpoints/payload contracts; runtime shape still unverified (B-ACCESS-001) | Runtime-verify payload/response keys during recapture | no | open |
| F-FACT-02 | verified_fact | Invoice print document is standalone: own `<head>`, fully inline `<style>`, no external stylesheet links found in source | Excluded surface: print (scope.md T012) | `evidence/cases.md` print-reference source note; `print.blade.php:1-9` | Shared shell stylesheets cannot bleed into print via `<link>`; residual risk only if later work edits print itself (out of scope) | Runtime reference capture during recapture to confirm | no | open |
| F-FACT-03 | verified_fact | Authenticated head is shared with the login shell: `master2.blade.php:10` includes `admin.layouts.head`, `:20` includes `footer-scripts` | Excluded surface: admin login/auth | `evidence/scope.md` T012 dependency map | Any later `head.blade.php`/shared-class change can bleed into login — the concrete bleed risk of the shell project | Login before/after reference comparison in the later shell task (desing.md:111) | no (check lives in the future shell task) | open |
| F-FACT-04 | verified_fact | Theme behavior is script-driven via preserved hooks: `#theme-toggle`, `#theme-icon-moon/sun`, `valex-theme`, `.dark-theme` | Shell theme contract (FR-005) | `behavior.md` OBS-SHELL-01; `head.blade.php:40-51`; `footer-scripts.blade.php:39-68` | Presentation restyle must not rename/remove these hooks (Principle I) | Preserve hooks; verify visually at recapture | no | open |
| F-FACT-05 | verified_fact | `style-dark.css` and `skin-modes.css` always load from `css-rtl/` in both locales; sidemenu/core style switch by locale | FR-005 direction handling | `head.blade.php:17-38` (scope.md T006 table) | Recorded as existing behavior; later CSS work must test ar/en × light/dark rather than assume symmetry | Confirm at recapture in all 4 locale/theme combos | no | open |
| F-ASSUMP-01 | assumption | First-party vs vendor-derived ownership of individual admin CSS files (e.g. `header-icons-fix.css`, feature CSS subdirs) is unresolved; plan/research treat core theme files as vendor-derived | T009 class-B candidates | `evidence/scope.md` T009/T011 | Candidate eligibility (class B) cannot become selection until ownership is determined per file | Determine ownership during the later shell task's exact scope review | yes — editing a not-yet-classified file needs that review first | open |
| F-ASSUMP-02 | assumption | Runtime layout defects (overflow/clipping/long-content) are **unknown**, not absent: no screen was rendered in Phase 0 | FR-007 extras; SC-002 | `evidence/cases.md` extras (all blocked) | Existing defects cannot yet be separated from future regressions — the comparison baseline does not exist until recapture | Recapture incl. long-content/empty/error/loading extras | no | open |
| F-DEFECT-01 | existing_defect | *(none registered)* No pre-existing defect was runtime-verified in Phase 0. Source quirks F-FACT-05 is recorded as behavior, not promoted to defect without runtime proof of breakage. | — | — (explicit absence) | Prevents fabricating a defect list; also prevents claiming a defect-free baseline | Register defects only from recapture evidence, with pre-redesign provenance | yes — fixing any defect is outside presentation scope | open |

No finding was fixed, and no backend/behavior change was made or authorized by this register.
Resolved blockers, when recapture happens, must link to replacement evidence
(data-model.md Finding validation).
