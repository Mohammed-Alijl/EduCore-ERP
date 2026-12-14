# Validate the shared shell

Use this guide during implementation. The [UI contract](contracts/shell-ui.md)
defines expected presentation and the [state model](data-model.md) defines the
comparison keys. These steps have no recorded implementation results yet.

## 1. Establish the comparison

Run from the repository root. Preserve unrelated work. Record the starting commit,
working tree and hashes of any uncommitted inputs before editing.

```bash
git status --short --branch
git rev-parse HEAD
git diff --stat
git diff --cached --stat
php --version
node -p "require.resolve('puppeteer')"
rg -n 'admin.layouts.master|admin.layouts.head' resources/views/admin/layouts
rg -n 'sidenav-toggled|sidebar-gone|theme-toggle|notification-dropdown|fullscreen-button' resources/views/admin/layouts public/assets/admin/js public/assets/admin/plugins/side-menu/sidemenu.js
```

Confirm an existing approved isolated app environment, installed assets, an isolated
test database, existing FULL and VIEWER access, supported browser, SQL observer
and private capture storage. If using a configured local copy, verify database,
session, cache, mail and queue isolation before serving it or running tests.
Do not point QA at live data, create users, change roles, seed, dispatch exports
or rebuild assets. If needed, start the verified isolated app with
`php artisan serve --host=127.0.0.1 --port=8893` on a free port.

Read the [case index](../001-admin-redesign-baseline/evidence/cases.md) for private
artifact locations. From each retained folder run `sha256sum --check --quiet sha256.txt`.
For expired evidence, different data or changed dependencies, repeat the affected
baseline on the unstyled revision first. Record unavailable prerequisites as blockers.

## 2. Verify the change boundary

Review both staged and unstaged changes against the recorded start, including new
files. For an initially clean tree use the following before committing.

```bash
git status --short -uall
git diff HEAD -- resources/views/admin/layouts
git diff --check
git diff --cached --check
cat resources/views/admin/layouts/partials/shell-styles.blade.php
php artisan test --compact --filter=AdminListingTest
php artisan test --compact
```

Expect only the authorized master additions and one scoped style partial in the
application diff. Check untracked content separately. After a commit compare with
the recorded starting SHA. Inspect script consumers and verify all protected text,
attributes, directives and structures match. Both existing test runs must pass.
No test-file edits, asset builds or harness build are part of the shell change.

## 3. Compare visible and interactive states

1. Sign in normally as FULL. Visit the following English paths, then switch using
   the locale control and confirm equivalent Arabic pages. Use the current app URL.
   - `/en/admin` for the dashboard
   - `/en/admin/students` for Students
   - `/en/admin/invoices` for the listing and its view button for invoice details
   - `/en/admin/reports/attendance` for Attendance
2. For each of the five states, record both themes in both locales at 1440×900,
   1024×900, 768×900, 390×844 and 320×844. Use 100% zoom and the same baseline
   IDs for 100 paired views. Wait for the intended state and record actual
   direction, theme, viewport, shell offsets, text wrapping and document width.
   Compare stable content and layout separately from timestamps and live charts.
3. Measure the [visual contract](contracts/shell-ui.md) in computed styles and
   browser accessibility tools. Check focus contrast against adjacent colors,
   natural Arabic shaping, mixed identifiers, reduced motion and icon visibility.
   Verify no page-wide horizontal scroll. Check both sides of 767/768, 991/992 and
   1024/1025 px while resizing with navigation open and closed.
4. Traverse nested groups, collapse, reopen and follow the same destinations.
   Compare order and interaction counts. Tab and Shift+Tab through available
   controls. Exercise supported activation, dismissal, outside click, locale,
   theme persistence, fullscreen and menu scrolling. Avoid actions with side
   effects. Compare the first and last accessible control in each state.
5. Repeat the three listing comparisons as VIEWER using a separate browser session.
   Expect the [recorded visibility](../001-admin-redesign-baseline/evidence/behavior.md).
   Check restricted navigation too. Compare export affordances without starting jobs.
6. Replay the 35 extra cases by ID. Include true browser zoom at 200% and a
   separate 390×480 run. Reach the last menu link, search Students, open and
   dismiss invoice details, reset Attendance and reach the footer. Check long
   labels, empty panels, slow requests and interrupted chart or table loads in
   the isolated browser. Verify recovery and no invoice trigger until rows exist.
   Preserve the original invoice 500 as historical evidence. Check the repaired
   screen and browser failure response without reintroducing that server defect.
7. Compare sign-in, standalone errors, independent invoice print and an approved
   existing PDF, public pages and student and guardian portals for collateral
   changes. Inspect screen and print previews. A missing safe reference stays
   unverified. Do not generate a real export to obtain it.

## 4. Compare request and query behavior

Use the same warmed English FULL session, dataset, filters, ordering and offset
as the [query baseline](../001-admin-redesign-baseline/evidence/queries.md).
Record initial page requests separately. For each table use its length control,
one draw at a time. Verify actual rows and compare sanitized request and response
keys, counts and visible results. Exercise sort, search, page and reset separately.

In an isolated MySQL observer, read the existing counters immediately before and
after each draw. Use a separate unprepared connection without selecting the app
database. Correlate with the HTTP log. Discard intervals with concurrent traffic.

```sql
SELECT EVENT_NAME, COUNT_STAR
FROM performance_schema.events_statements_summary_global_by_event_name
WHERE EVENT_NAME IN ('statement/com/Prepare', 'statement/com/Execute');
```

| Listing | Rows to compare | Prior warmed Execute deltas |
| --- | --- | --- |
| Students | 10, 25, 100 | 26, 26, 26 |
| Invoices | 10, 25, 100 | 24, 24, 24 |
| Attendance | 10, 25 | 18, 18 |

These are reference measurements for comparable conditions. Repeat unexpected
deltas and explain any variance. Require no new shell requests or per-row growth.
Report suspected N+1 behavior separately with evidence. An unavailable observer
leaves the query gate open.

## 5. Handoff

Record changed paths, command outcomes, comparison IDs, private evidence references,
known findings, regressions, limitations and the next eligible page. Stop any local
server started for QA. Keep raw records and screenshots private. Recheck affected
cases after each correction. Advance to the dashboard pilot only when every required
check is evidenced and all regressions have been resolved.
