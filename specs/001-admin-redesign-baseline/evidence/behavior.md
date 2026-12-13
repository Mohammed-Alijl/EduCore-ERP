# Behavior Observations — Admin Redesign Phase 0 (US2)

## Final browser observations on 2026-12-13 UTC

These results supersede earlier role and conditional coverage limitations.
The [case index](cases.md) provides capture IDs and times. Each page returned HTTP 200
and displayed ten rows for both accounts in the paired role comparison (OBS-ROLE-01).

| Listing | FULL | VIEWER |
| --- | --- | --- |
| Students | Create and archive links, ten show, edit and delete controls each | No create, archive, show, edit or delete controls. Actions heading remained. |
| Invoices | Create link, ten view, print and delete controls each | Ten view buttons only |
| Attendance | PDF and Excel controls | Neither export control present |

The student recheck recorded nine headers, eight requested columns and zero show buttons.
The first returned row still contained show button markup. See student-check.json.
The header gate includes view permission but the JavaScript column gate only includes edit
and delete. The comparison covers visibility only. No export, update or delete was attempted.

- Dashboard showed the empty upcoming classes panel alongside eight rendered chart SVGs.
  A separate browser connection failure for dashboard.js left zero chart SVGs.
- For students, attendance and invoices, the browser interrupted only the first DataTables
  GET. Each document still returned 200. Tables had zero rows and processing stopped.
  No native alert was observed. These are client connection failures, distinct from the
  historical server-side invoice error. No error text or response was injected.
- For the invoice dialog, delaying the first table request by 4.8 seconds showed processing.
  A separate nonmatching search produced the empty placeholder. Neither condition nor the
  failed GET supplied a view button. Clearing search restored ten buttons. Opening the
  dialog produced no XHR or fetch during the observation (invoice-dialog-recovered.png).
  The click handler in Finance/invoices/show_modal.blade.php reads row attributes synchronously.
  Independent modal fetch states are therefore inapplicable. The three trigger checks were observed.

## Browser retest after the two service fixes

These observations supersede the failed invoice attempts below. [Cases](cases.md)
indexes the private captures. Both the listing and print reference returned 200.
The invoice table returned draw, recordsTotal, recordsFiltered, data and disableOrdering.
The five filter keys below accompanied standard server-side GET parameters. Ordering by
amount ascending, paging to index 1 and a zero-result search worked. Selecting the first
available academic year sent the filter and showed zero rows. Reset cleared the parameter
and restored 4,927 results. Processing was visible under browser latency.

Enter on the focused view button opened the dialog. At 390×480, Tab kept focus inside.
Scrolling reached the footer button (invoice-footer.png). Escape closed the dialog but
focus was not on a view button afterward. Preserve this observation for accessibility
review. The long-content sample selected the longest description on the visible page.
All 20 refreshed student captures had ten show buttons with all four detail attributes.
All 60 retest base captures matched the requested direction, theme and viewport width.

The test-only viewer account lacked invoice creation access and the create trigger was
absent. Browser comparisons for restricted accounts still require an existing fixture.

## Browser reassessment, 2026-12-13

See [cases](cases.md) for the run and [queries](queries.md) for the paired requests.
The original source inventory below records the earlier attempt. This section supersedes
its runtime column for the observations listed here. All other limitations still apply.

| Contract | Observed with FULL on LOCAL-COPY | Private evidence |
| --- | --- | --- |
| OBS-SHELL-01, 03 | Desktop sidebar toggle added then removed sidenav-toggled. Theme toggle added then removed dark-theme. All 60 base states matched the intended theme and direction. | desktop.json, layout.tsv |
| OBS-SHELL-02, 04, 05, 06 | Profile menu and notification dropdown opened. Tab moved focus to a locale link. Selecting Arabic on the attendance page produced RTL. No mark-read action was selected. | shell.json and browser session |
| OBS-SHELL-07 | Invoice page failed before its modal could open. The separate student show dialog opened, Escape closed it and returned focus to the show button. | student-dialog.json, B-INVOICE |
| OBS-TABLE-01, 02, 05 | Students and attendance both showed 651 results, sorted by column 1 ascending, moved to page index 1, then returned zero results for a nonmatching search. Student status filter value matched the request, reset cleared the field and restored 651. The chosen filter also returned 651, so subset exclusion is unproven. | behavior.jsonl, filters.json |
| OBS-TABLE-03, 04 | Listing and DataTable returned HTTP 500. Source filter keys are grade_id, classroom_id, academic_year_id, student_id and fee_id. | B-INVOICE |
| OBS-TABLE-06 | Attendance PDF dialog opened and Escape returned focus to btn-export-pdf. Reset navigated to the report. No export submitted. | behavior.jsonl |
| OBS-PLUGIN-01, 02 | Four dashboard cards and eight chart SVGs were present at desktop width. Hover over enrollment activated one tooltip. Students and attendance both loaded server-managed pages of 10, 25 and 100 rows. | desktop.json, layout.tsv, queries.jsonl and sample100 images |
| OBS-ROLE-01 | Full-access role observed. No second admin was available for comparison. | B-ROLE |

Both working table GETs used draw, columns, order, start, length and search. Students sent
the four filter keys listed below. Attendance sent academic_year_id. Both returned draw,
recordsTotal, recordsFiltered and data. Attendance presents row number, student, section,
total, present, absent, late and percentage. The app requested a missing ionicons.js file
on multiple pages. Login produced browser errors but still completed. External requests were
blocked in the review browser, so do not attribute all console errors to application defects.

## Historical source inventory

## Shell observations (T019)

| observation_id | control_or_contract | Source-level baseline (provenance: source) | Runtime status |
| --- | --- | --- | --- |
| OBS-SHELL-01 | Theme toggle | `main-header.blade.php:131` `#theme-toggle`; icons `#theme-icon-moon` (`:133`), `#theme-icon-sun` (`:138`); handler `footer-scripts.blade.php:39-68` toggles `.dark-theme` on body/`documentElement`, persists `localStorage valex-theme`; pre-paint init `head.blade.php:40-51` | blocked — toggle/light/dark appearance unverified |
| OBS-SHELL-02 | Notifications widget | `@include('admin.layouts.partials.notifications')` at `main-header.blade.php:129`; stylesheet loaded at `head.blade.php:26` | blocked — opening/read-state behavior unverified; opening must not be treated as authorization to mark read |
| OBS-SHELL-03 | Sidebar navigation & permission shape | `main-sidebar.blade.php` has 41 `@can`/`@canany` gates (e.g. `view_students` `:198`, `view_roles` `:271`); include chain `master.blade.php:19-29` | blocked — expanded/collapsed states and per-role item visibility unverified |
| OBS-SHELL-04 | Locale switching | Routes are locale-prefixed via `LaravelLocalization::setLocale()` (`routes/admin.php:53-58`); no switcher control was source-verified in Phase 4 | blocked — EN/AR switching behavior unverified |
| OBS-SHELL-05 | Profile controls | Profile routes `admin.profile.*` (`routes/admin.php:272-277`); header markup inventory is runtime-pending | blocked |
| OBS-SHELL-06 | Keyboard navigation / focus | No runtime keyboard pass performed; modal focus-return contract exists in source (OBS-SHELL-07) only | blocked |
| OBS-SHELL-07 | Invoice show modal | Bootstrap modal `#showInvoiceModal` (`show_modal.blade.php:4`), `modal-lg modal-dialog-centered` (`:6`), header `:10`, body `:27`, footer dismiss `data-dismiss="modal"` (`:109`), shown via `$('#showInvoiceModal').modal('show')` (`:140`); file is 143 lines | blocked — open/scroll/reachable-actions/focus-return unverified; no dialog opened |

not_applicable decisions: none. No applicable surface was declared
not_applicable in Phase 4 (data-model.md requires a grounded reason per decision);
unavailable runtime checks are `blocked`, not `not_applicable`.

## Data-table and plugin observations (T020, source-level)

| observation_id | Surface / contract | Source-level baseline (provenance: source, file:line) | Runtime status |
| --- | --- | --- | --- |
| OBS-TABLE-01 | Students table init | `$('#students_table').DataTable({...globalTableConfig, processing:true, serverSide:true})` (`students/index.blade.php:199-212`); AJAX url `route('admin.Users.students.index')` (`:205`); filter payload keys `filter_grade`, `filter_classroom`, `filter_section`, `filter_status` (`:207-210`) | blocked — paging/search/sort/filter behavior and response shape unverified |
| OBS-TABLE-02 | Students columns (source order) | `#` (`DT_RowIndex`, non-orderable/searchable `:214-218`), then translated headings `student_code`, `name`, `guardian`, `grade`, `classroom`, `section`, actions (`index.blade.php:137-148`); row-action gates `view/edit/delete_students` (`:147`, `:251`) | blocked — rendered labels in en/ar and column visibility unverified |
| OBS-TABLE-03 | Invoices table init | `$('#invoices_table').DataTable({...globalTableConfig, processing:true, serverSide:true})` (`invoices/index.blade.php:206-216`); AJAX url variable `invoiceTableUrl = route('admin.Finance.invoices.datatable')` (`:178`); extra params merged via `getTableFilters()` (`:214`) — filter key names runtime-unverified | blocked |
| OBS-TABLE-04 | Invoices columns (source order) | `#`, `student`, `fee_details`, `amount`, `date`, `actions` — translated heading keys at `invoices/index.blade.php:136-145`; first data column `student` non-orderable (`:224-226`); create action gated `create_invoices` (`:25`) | blocked |
| OBS-TABLE-05 | Attendance report structure | Extends `admin.layouts.master` (`attendance/index.blade.php:1`); partials `filters`, `kpis`, `charts`, `table` (`:43-46`); filter select `#filter-academic-year` (`partials/filters.blade.php:26`); table header row `#` + 7 further `<th>` (`partials/table.blade.php:28-55`, heading labels not extracted in Phase 4); includes `datatable_config` (`index.blade.php:55`) | blocked — rendered columns/labels and filter behavior unverified |
| OBS-TABLE-06 | Attendance export controls (inspection only) | Buttons `#btn-export-pdf` (`filters.blade.php:43`), `#btn-export-excel` (`:48`), `#btn-reset-filters` (`:54`); export + PDF modals included only under `@can('export_attendance-reports')` (`index.blade.php:48-51`); export endpoints `admin.exports.attendance(-pdf)` (`routes/admin.php:338-339`) | blocked — dialogs not opened/submitted; **export control inspection is not export job completion**; no job dispatched |
| OBS-PLUGIN-01 | Dashboard charts | Containers `#chart-enrollment-trend` (`index.blade.php:201`), `#chart-attendance-donut` (`:220`), `#chart-revenue-trend` (`:246`), `#chart-students-grade` (`:265`), each in Alpine `x-data` refresh cards (`:189-265`); chart library/config not extracted in Phase 4 | blocked — rendering/refresh/tooltip behavior unverified |
| OBS-PLUGIN-02 | Shared table scripts | `layouts/scripts/datatable_config.blade.php` included by attendance (`index.blade.php:55`); students view includes `delete_script` (`students/index.blade.php:195`); all under protected `layouts/scripts/` (scope.md T010) | blocked — runtime config values unverified |
| OBS-ROLE-01 | Permission-dependent actions | Source gates recorded in `evidence/scope.md` T012 (`create_students`, `create_invoices`, `export_attendance-reports`, sidebar `view_*`, …) | blocked — per-role visibility unverified; never inferred from full-access role |

No payload values, tokens, cookies, HAR files, row identities, or financial
amounts were captured or stored (FR-008/FR-010/FR-011; data-model.md redaction rules).
Server-side (Yajra) handling is confirmed at source level for students/invoices
(`serverSide: true`); attendance table mechanics are runtime-unverified.
