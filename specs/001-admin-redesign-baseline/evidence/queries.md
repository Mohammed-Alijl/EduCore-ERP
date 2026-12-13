# Query Observations — Admin Redesign Phase 0 (US3)

## Service fixes retested on 2026-12-13 UTC

Using the same request method and counters as below, FULL on a fresh LOCAL-COPY
returned the following results. The two services are identified in [scope](scope.md).
Each retained interval contained one HTTP request with equal Prepare and Execute deltas.
The private 582aa49-fixes/queries.jsonl records response keys, row counts and intervals.

| GET | UTC for 10, 25 and 100 rows | Executions at 10 | At 25 | At 100 |
| --- | --- | --- | --- | --- |
| Students | 22:17:44.277, 22:17:44.859, 22:17:45.690 | 26 | 26 | 26 |
| Invoices | 22:17:03.495, 22:17:04.025, 22:17:04.717 | 24 | 24 | 24 |

Students previously measured 62 and 122 at 10 and 25. The four detail relationships now
load once each. AdminListingTest also checks the button output and excludes nested lookup
objects from the response. Invoices initially measured 24 and 25, then 24 and 24 twice
in succession. The transient extra execution is unexplained. No sustained row-dependent
growth appeared. Attendance remains covered by the original pair below.

The remaining notes describe conditions **before** the fixes.

## Runtime measurements on 2026-12-13

The original observer limitation was resolved for two listings using the isolated MySQL
instance's existing Performance Schema counters. Invoice requests fail during controller
construction, leaving the overall query gate blocked. No application instrumentation was added.

| Request (EN, FULL, LOCAL-COPY) | UTC | Rows returned | Prepared executions | Begin / commit |
| --- | --- | --- | --- | --- |
| Students index | 17:25:52.139 | 10 | 62 | 1 / 1 |
| Students index | 17:25:53.515 | 25 | 122 | 1 / 1 |
| Attendance report | 17:25:45.030 | 10 | 18 | 1 / 1 |
| Attendance report | 17:25:46.960 | 25 | 18 | 1 / 1 |

Each pair reissued the page's authenticated Yajra GET with the existing filters, search,
sort and first offset in the same warmed session. Only length varied. The PHP server log
showed one request in each retained interval. Exclude overlapping requests and initial
digest-only trials from the private queries.jsonl file. The retained rows have one HTTP path,
one database selection and matching Prepare and Execute deltas. The observer itself reads
Performance Schema without selecting the application database or preparing statements.
Counts measure statement/com/Execute across the whole request, including session and cache
work. They do not count transaction commands or represent distinct SQL text.

**Existing student N+1** — 15 additional students produced 60 additional executions.
Table fetch deltas for genders, nationalities, type_bloods and religions each grew from 10
to 25. These are row fetches, not individual statement counts. StudentService.php:312–315
eager-loads grade, classroom, section and guardian. The authorized show action in
resources/views/admin/Users/students/partials/index_actions.blade.php:9–10 also reads gender,
nationality, bloodType and religion on every student. This explains the four-per-row increase.
The measured pattern fits 22 fixed executions plus 4 per row. The fixed portion includes
pagination and request overhead. Exact prepared SQL text was unavailable from digest summaries.
Defer the service fix and regression test to a separate backend task.

Attendance showed no increase across these two sizes. This result is limited to the measured
request and fixtures. Invoice listing, DataTable GET and print returned 500 before a useful
comparison. Repeat the pair after the invoice dependency is repaired.

## Initial discovery record (superseded by the measurements above)

## Observer discovery (T021) — nothing added or enabled

Discovery method: read-only searches run 2026-12-11, recorded verbatim in scope of search:

| Candidate observer | Search | Result |
| --- | --- | --- |
| Query listener / query log | `grep -rn "DB::listen\|enableQueryLog\|getQueryLog\|preventLazyLoading\|Model::prevent" app/ config/ bootstrap/` | **None found** (empty output) |
| Telescope | `grep -i telescope composer.json`; `ls config/` for telescope config | **Not installed / not configured** (empty) |
| Debugbar / Clockwork | same | **Not installed / not configured** (empty) |
| Laravel Boost MCP | `composer.json:29` `"laravel/boost": "^2.0"`; process `php artisan boost:mcp` running | Present as agent tooling, but **not** established as a request-associated observer for assessed browser requests. Per research.md §6, a standalone SQL tool observes its own query, not automatically all queries made during an HTTP request; a network panel likewise cannot detect hidden row-level queries. Insufficient for this gate. |
