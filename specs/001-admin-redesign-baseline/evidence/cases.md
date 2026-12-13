# Phase 0 browser evidence

Revision 582aa49c99f9fe4bd2aecbbde654671dd6eb79a0, working tree T002 in [scope](scope.md).
All timestamps are UTC on 2026-12-13. Chrome 158.0.8127.88 on Linux used the FULL account
and LOCAL-COPY fixture, except for the guest login and VIEWER comparisons. Private artifacts are under
`~/.local/share/school-baseline/582aa49/` on the assessment workstation. Each captured ID
maps to the same name plus .png. See sha256.txt, layout.tsv and times.tsv there. When a
capture was repeated, the latest timestamp identifies the retained file. Keep images private.
Recheck access and checksums before comparison. Missing artifacts invalidate capture status.

Base screenshots used 100% zoom. Each page was resized through the listed widths after
loading. The observed direction, theme class, hidden loader and document width were checked.
Dashboard showed four cards, students and attendance each showed ten rows. The initial invoice failure was resolved in the retest. See [findings](findings.md) for blocker actions.

## Retest after the service fixes

The 22:15–22:18 UTC entries use the [follow-up revision](scope.md) and private sibling folder
`~/.local/share/school-baseline/582aa49-fixes/` with the same ID naming convention.
The 20 original student captures remain in the first folder. Invoice base cases,
student recaptures and the print reference used the same Chrome setup and FULL account.
Additional invoice cases used English light mode. Short height used 390×480, zoom used
720×456 CSS pixels at 200%, and all other retest extras used 1440×900. The original
invoice error image remains historical evidence. Dialog loading, empty and error states
had no independent example because the show dialog populates directly from row attributes.

## Closing checks

Entries from 22:24 through 22:26 UTC use the same follow-up revision and Chrome version
with CHECKS at 1440×900, English LTR, light theme and 100% zoom. See the private folder
`~/.local/share/school-baseline/582aa49-checks/` for ID-based PNGs, observations.jsonl,
student-check.json and sha256.txt. Restricted cases used VIEWER. All other closing
checks used FULL. Matching FULL captures use the same IDs ending in role-full.
See [behavior](behavior.md) for the fault conditions and recovery observations.

The three invoice dialog conditions capture the table and availability of the trigger.
The dialog cannot open independently in those conditions. No modal-only loading,
error or empty UI exists in the current implementation.

## Base cases

| ID | State | Categories | Locale | Theme | Width | Height | Result | UTC or blocker |
| --- | --- | --- | --- | --- | --- | --- | --- | --- |
| dashboard-en-light-1440 | dashboard | dashboard | en | light | 1440 | 900 | captured | 17:23:46.135 |
| dashboard-en-light-1024 | dashboard | dashboard | en | light | 1024 | 900 | captured | 17:23:49.703 |
| dashboard-en-light-768 | dashboard | dashboard | en | light | 768 | 900 | captured | 17:23:52.708 |
| dashboard-en-light-390 | dashboard | dashboard | en | light | 390 | 844 | captured | 17:23:55.132 |
| dashboard-en-light-320 | dashboard | dashboard | en | light | 320 | 844 | captured | 17:23:57.268 |
| dashboard-en-dark-1440 | dashboard | dashboard | en | dark | 1440 | 900 | captured | 17:24:51.162 |
| dashboard-en-dark-1024 | dashboard | dashboard | en | dark | 1024 | 900 | captured | 17:24:55.590 |
| dashboard-en-dark-768 | dashboard | dashboard | en | dark | 768 | 900 | captured | 17:24:59.787 |
| dashboard-en-dark-390 | dashboard | dashboard | en | dark | 390 | 844 | captured | 17:25:02.914 |
| dashboard-en-dark-320 | dashboard | dashboard | en | dark | 320 | 844 | captured | 17:25:06.234 |
| dashboard-ar-light-1440 | dashboard | dashboard | ar | light | 1440 | 900 | captured | 17:26:06.695 |
| dashboard-ar-light-1024 | dashboard | dashboard | ar | light | 1024 | 900 | captured | 17:26:11.577 |
| dashboard-ar-light-768 | dashboard | dashboard | ar | light | 768 | 900 | captured | 17:26:16.707 |
| dashboard-ar-light-390 | dashboard | dashboard | ar | light | 390 | 844 | captured | 17:26:19.930 |
| dashboard-ar-light-320 | dashboard | dashboard | ar | light | 320 | 844 | captured | 17:26:23.059 |
| dashboard-ar-dark-1440 | dashboard | dashboard | ar | dark | 1440 | 900 | captured | 17:27:16.405 |
| dashboard-ar-dark-1024 | dashboard | dashboard | ar | dark | 1024 | 900 | captured | 17:27:19.727 |
| dashboard-ar-dark-768 | dashboard | dashboard | ar | dark | 768 | 900 | captured | 17:27:23.349 |
| dashboard-ar-dark-390 | dashboard | dashboard | ar | dark | 390 | 844 | captured | 17:27:27.509 |
| dashboard-ar-dark-320 | dashboard | dashboard | ar | dark | 320 | 844 | captured | 17:27:31.904 |
| students-listing-en-light-1440 | students-listing | student, table | en | light | 1440 | 900 | captured | 22:18:05.808 |
| students-listing-en-light-1024 | students-listing | student, table | en | light | 1024 | 900 | captured | 22:18:06.893 |
| students-listing-en-light-768 | students-listing | student, table | en | light | 768 | 900 | captured | 22:18:07.949 |
| students-listing-en-light-390 | students-listing | student, table | en | light | 390 | 844 | captured | 22:18:08.889 |
| students-listing-en-light-320 | students-listing | student, table | en | light | 320 | 844 | captured | 22:18:09.799 |
| students-listing-en-dark-1440 | students-listing | student, table | en | dark | 1440 | 900 | captured | 22:18:12.086 |
| students-listing-en-dark-1024 | students-listing | student, table | en | dark | 1024 | 900 | captured | 22:18:13.212 |
| students-listing-en-dark-768 | students-listing | student, table | en | dark | 768 | 900 | captured | 22:18:14.256 |
| students-listing-en-dark-390 | students-listing | student, table | en | dark | 390 | 844 | captured | 22:18:15.184 |
| students-listing-en-dark-320 | students-listing | student, table | en | dark | 320 | 844 | captured | 22:18:16.137 |
| students-listing-ar-light-1440 | students-listing | student, table | ar | light | 1440 | 900 | captured | 22:18:21.868 |
| students-listing-ar-light-1024 | students-listing | student, table | ar | light | 1024 | 900 | captured | 22:18:22.933 |
| students-listing-ar-light-768 | students-listing | student, table | ar | light | 768 | 900 | captured | 22:18:23.935 |
| students-listing-ar-light-390 | students-listing | student, table | ar | light | 390 | 844 | captured | 22:18:24.872 |
| students-listing-ar-light-320 | students-listing | student, table | ar | light | 320 | 844 | captured | 22:18:25.757 |
| students-listing-ar-dark-1440 | students-listing | student, table | ar | dark | 1440 | 900 | captured | 22:18:28.058 |
| students-listing-ar-dark-1024 | students-listing | student, table | ar | dark | 1024 | 900 | captured | 22:18:29.141 |
| students-listing-ar-dark-768 | students-listing | student, table | ar | dark | 768 | 900 | captured | 22:18:30.166 |
| students-listing-ar-dark-390 | students-listing | student, table | ar | dark | 390 | 844 | captured | 22:18:31.104 |
| students-listing-ar-dark-320 | students-listing | student, table | ar | dark | 320 | 844 | captured | 22:18:32.023 |
| invoices-listing-en-light-1440 | invoices-listing | finance, table | en | light | 1440 | 900 | captured | 22:15:36.441 |
| invoices-listing-en-light-1024 | invoices-listing | finance, table | en | light | 1024 | 900 | captured | 22:15:37.538 |
| invoices-listing-en-light-768 | invoices-listing | finance, table | en | light | 768 | 900 | captured | 22:15:38.825 |
| invoices-listing-en-light-390 | invoices-listing | finance, table | en | light | 390 | 844 | captured | 22:15:39.928 |
| invoices-listing-en-light-320 | invoices-listing | finance, table | en | light | 320 | 844 | captured | 22:15:40.839 |
| invoices-listing-en-dark-1440 | invoices-listing | finance, table | en | dark | 1440 | 900 | captured | 22:15:53.134 |
| invoices-listing-en-dark-1024 | invoices-listing | finance, table | en | dark | 1024 | 900 | captured | 22:15:54.436 |
| invoices-listing-en-dark-768 | invoices-listing | finance, table | en | dark | 768 | 900 | captured | 22:15:55.666 |
| invoices-listing-en-dark-390 | invoices-listing | finance, table | en | dark | 390 | 844 | captured | 22:15:56.874 |
| invoices-listing-en-dark-320 | invoices-listing | finance, table | en | dark | 320 | 844 | captured | 22:15:57.983 |
| invoices-listing-ar-light-1440 | invoices-listing | finance, table | ar | light | 1440 | 900 | captured | 22:16:13.561 |
| invoices-listing-ar-light-1024 | invoices-listing | finance, table | ar | light | 1024 | 900 | captured | 22:16:15.015 |
| invoices-listing-ar-light-768 | invoices-listing | finance, table | ar | light | 768 | 900 | captured | 22:16:16.460 |
| invoices-listing-ar-light-390 | invoices-listing | finance, table | ar | light | 390 | 844 | captured | 22:16:17.394 |
| invoices-listing-ar-light-320 | invoices-listing | finance, table | ar | light | 320 | 844 | captured | 22:16:18.474 |
| invoices-listing-ar-dark-1440 | invoices-listing | finance, table | ar | dark | 1440 | 900 | captured | 22:16:30.427 |
| invoices-listing-ar-dark-1024 | invoices-listing | finance, table | ar | dark | 1024 | 900 | captured | 22:16:31.731 |
| invoices-listing-ar-dark-768 | invoices-listing | finance, table | ar | dark | 768 | 900 | captured | 22:16:32.953 |
| invoices-listing-ar-dark-390 | invoices-listing | finance, table | ar | dark | 390 | 844 | captured | 22:16:34.057 |
| invoices-listing-ar-dark-320 | invoices-listing | finance, table | ar | dark | 320 | 844 | captured | 22:16:35.013 |
| invoice-show-modal-en-light-1440 | invoice-show-modal | modal, finance | en | light | 1440 | 900 | captured | 22:15:44.391 |
| invoice-show-modal-en-light-1024 | invoice-show-modal | modal, finance | en | light | 1024 | 900 | captured | 22:15:45.654 |
| invoice-show-modal-en-light-768 | invoice-show-modal | modal, finance | en | light | 768 | 900 | captured | 22:15:46.776 |
| invoice-show-modal-en-light-390 | invoice-show-modal | modal, finance | en | light | 390 | 844 | captured | 22:15:47.753 |
| invoice-show-modal-en-light-320 | invoice-show-modal | modal, finance | en | light | 320 | 844 | captured | 22:15:48.716 |
| invoice-show-modal-en-dark-1440 | invoice-show-modal | modal, finance | en | dark | 1440 | 900 | captured | 22:16:00.540 |
| invoice-show-modal-en-dark-1024 | invoice-show-modal | modal, finance | en | dark | 1024 | 900 | captured | 22:16:01.855 |
| invoice-show-modal-en-dark-768 | invoice-show-modal | modal, finance | en | dark | 768 | 900 | captured | 22:16:03.065 |
| invoice-show-modal-en-dark-390 | invoice-show-modal | modal, finance | en | dark | 390 | 844 | captured | 22:16:04.219 |
| invoice-show-modal-en-dark-320 | invoice-show-modal | modal, finance | en | dark | 320 | 844 | captured | 22:16:05.253 |
| invoice-show-modal-ar-light-1440 | invoice-show-modal | modal, finance | ar | light | 1440 | 900 | captured | 22:16:21.630 |
| invoice-show-modal-ar-light-1024 | invoice-show-modal | modal, finance | ar | light | 1024 | 900 | captured | 22:16:23.106 |
| invoice-show-modal-ar-light-768 | invoice-show-modal | modal, finance | ar | light | 768 | 900 | captured | 22:16:24.536 |
| invoice-show-modal-ar-light-390 | invoice-show-modal | modal, finance | ar | light | 390 | 844 | captured | 22:16:25.811 |
| invoice-show-modal-ar-light-320 | invoice-show-modal | modal, finance | ar | light | 320 | 844 | captured | 22:16:26.907 |
| invoice-show-modal-ar-dark-1440 | invoice-show-modal | modal, finance | ar | dark | 1440 | 900 | captured | 22:16:37.703 |
| invoice-show-modal-ar-dark-1024 | invoice-show-modal | modal, finance | ar | dark | 1024 | 900 | captured | 22:16:38.907 |
| invoice-show-modal-ar-dark-768 | invoice-show-modal | modal, finance | ar | dark | 768 | 900 | captured | 22:16:40.037 |
| invoice-show-modal-ar-dark-390 | invoice-show-modal | modal, finance | ar | dark | 390 | 844 | captured | 22:16:41.012 |
| invoice-show-modal-ar-dark-320 | invoice-show-modal | modal, finance | ar | dark | 320 | 844 | captured | 22:16:42.034 |
| attendance-report-en-light-1440 | attendance-report | report | en | light | 1440 | 900 | captured | 17:23:31.320 |
| attendance-report-en-light-1024 | attendance-report | report | en | light | 1024 | 900 | captured | 17:23:33.430 |
| attendance-report-en-light-768 | attendance-report | report | en | light | 768 | 900 | captured | 17:23:35.226 |
| attendance-report-en-light-390 | attendance-report | report | en | light | 390 | 844 | captured | 17:23:36.570 |
| attendance-report-en-light-320 | attendance-report | report | en | light | 320 | 844 | captured | 17:23:37.807 |
| attendance-report-en-dark-1440 | attendance-report | report | en | dark | 1440 | 900 | captured | 17:24:31.774 |
| attendance-report-en-dark-1024 | attendance-report | report | en | dark | 1024 | 900 | captured | 17:24:34.216 |
| attendance-report-en-dark-768 | attendance-report | report | en | dark | 768 | 900 | captured | 17:24:36.601 |
| attendance-report-en-dark-390 | attendance-report | report | en | dark | 390 | 844 | captured | 17:24:38.739 |
| attendance-report-en-dark-320 | attendance-report | report | en | dark | 320 | 844 | captured | 17:24:40.007 |
| attendance-report-ar-light-1440 | attendance-report | report | ar | light | 1440 | 900 | captured | 17:25:45.821 |
| attendance-report-ar-light-1024 | attendance-report | report | ar | light | 1024 | 900 | captured | 17:25:48.542 |
| attendance-report-ar-light-768 | attendance-report | report | ar | light | 768 | 900 | captured | 17:25:50.884 |
| attendance-report-ar-light-390 | attendance-report | report | ar | light | 390 | 844 | captured | 17:25:53.106 |
| attendance-report-ar-light-320 | attendance-report | report | ar | light | 320 | 844 | captured | 17:25:54.908 |
| attendance-report-ar-dark-1440 | attendance-report | report | ar | dark | 1440 | 900 | captured | 17:26:59.653 |
| attendance-report-ar-dark-1024 | attendance-report | report | ar | dark | 1024 | 900 | captured | 17:27:03.133 |
| attendance-report-ar-dark-768 | attendance-report | report | ar | dark | 768 | 900 | captured | 17:27:04.928 |
| attendance-report-ar-dark-390 | attendance-report | report | ar | dark | 390 | 844 | captured | 17:27:06.498 |
| attendance-report-ar-dark-320 | attendance-report | report | ar | dark | 320 | 844 | captured | 17:27:07.737 |

## Additional observations

Short-height and dashboard content captures used English dark mode at 390×480 and
1440×900 respectively. The initial dashboard load was captured during page entry.
Table processing was observed with browser network latency at 1440×900 in light mode.
Chrome's 200% default zoom gave a 720×456 CSS viewport in a 1440-wide window.
Zoom, table content samples, empty searches and invoice error used this English light
profile. The login reference is English light at 1440×900. Long-content samples use
existing records, with two further 100-row images named students-listing-sample100.png
and attendance-report-sample100.png. No claim is made about maximum possible name lengths.
No pre-existing safe PDF was available.

| ID | State | Kind | Context | Result | UTC or blocker |
| --- | --- | --- | --- | --- | --- |
| dashboard-extra-short-390x480 | dashboard | short-height | 390×480 viewport | captured | 17:27:49.347 |
| dashboard-extra-zoom200 | dashboard | zoom | true 200% browser zoom at 1440px width (device scale is not a zoom check) | captured | 17:24:39.909 |
| dashboard-extra-long-content | dashboard | long-content | existing content sample | captured | 17:27:53.425 |
| dashboard-extra-empty-state | dashboard | empty-state | No upcoming classes panel | captured | 22:26:00.424 |
| dashboard-extra-error-state | dashboard | error-state | Browser blocked the dashboard chart script | captured | 22:26:24.762 |
| dashboard-extra-loading-state | dashboard | loading-state | loading state during table/chart fetch | captured | 17:27:45.392 |
| students-listing-extra-short-390x480 | students-listing | short-height | 390×480 viewport | captured | 17:27:58.875 |
| students-listing-extra-zoom200 | students-listing | zoom | true 200% browser zoom at 1440px width (device scale is not a zoom check) | captured | 17:24:48.627 |
| students-listing-extra-long-content | students-listing | long-content | existing content sample | captured | 17:26:39.036 |
| students-listing-extra-empty-state | students-listing | empty-state | empty data state if reachable with safe fixture | captured | 17:26:39.755 |
| students-listing-extra-error-state | students-listing | error-state | Browser interrupted the initial table GET | captured | 22:26:32.549 |
| students-listing-extra-loading-state | students-listing | loading-state | loading state during table/chart fetch | captured | 17:29:34.147 |
| invoices-listing-extra-short-390x480 | invoices-listing | short-height | 390×480 viewport | captured | 22:15:41.785 |
| invoices-listing-extra-zoom200 | invoices-listing | zoom | true 200% browser zoom at 1440px width (device scale is not a zoom check) | captured | 22:16:36.157 |
| invoices-listing-extra-long-content | invoices-listing | long-content | existing content sample | captured | 22:17:06.976 |
| invoices-listing-extra-empty-state | invoices-listing | empty-state | empty data state if reachable with safe fixture | captured | 22:17:32.736 |
| invoices-listing-extra-error-state | invoices-listing | error-state | error state if reachable without mutating data | captured | 17:27:57.337 |
| invoices-listing-extra-loading-state | invoices-listing | loading-state | loading state during table/chart fetch | captured | 22:18:38.870 |
| invoice-show-modal-extra-short-390x480 | invoice-show-modal | short-height | 390×480 viewport | captured | 22:15:49.677 |
| invoice-show-modal-extra-zoom200 | invoice-show-modal | zoom | true 200% browser zoom at 1440px width (device scale is not a zoom check) | captured | 22:16:37.828 |
| invoice-show-modal-extra-long-content | invoice-show-modal | long-content | existing content sample | captured | 22:17:08.374 |
| invoice-show-modal-extra-empty-state | invoice-show-modal | empty-state | Zero matches, no dialog trigger | captured | 22:26:53.522 |
| invoice-show-modal-extra-error-state | invoice-show-modal | error-state | Failed listing GET, no dialog trigger | captured | 22:26:45.506 |
| invoice-show-modal-extra-loading-state | invoice-show-modal | loading-state | Pending listing GET, no dialog trigger | captured | 22:26:48.363 |
| attendance-report-extra-short-390x480 | attendance-report | short-height | 390×480 viewport | captured | 17:28:14.670 |
| attendance-report-extra-zoom200 | attendance-report | zoom | true 200% browser zoom at 1440px width (device scale is not a zoom check) | captured | 17:24:59.125 |
| attendance-report-extra-long-content | attendance-report | long-content | existing content sample | captured | 17:26:53.605 |
| attendance-report-extra-empty-state | attendance-report | empty-state | empty data state if reachable with safe fixture | captured | 17:27:00.629 |
| attendance-report-extra-error-state | attendance-report | error-state | Browser interrupted the initial table GET | captured | 22:26:39.785 |
| attendance-report-extra-loading-state | attendance-report | loading-state | loading state during table/chart fetch | captured | 17:29:43.635 |
| students-listing-extra-role-restricted | students-listing | reference/role | VIEWER with view_students only for this listing | captured | 22:24:53.530 |
| invoices-listing-extra-role-restricted | invoices-listing | reference/role | VIEWER without create, print or delete | captured | 22:24:56.893 |
| attendance-report-extra-role-restricted | attendance-report | reference/role | VIEWER without either export permission | captured | 22:25:04.558 |
| login-reference | login (excluded surface) | reference/role | guest login | captured | 17:22:32.329 |
| print-reference | invoice print (excluded surface) | reference/role | HTTP 200 | captured | 22:17:39.297 |
