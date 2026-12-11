# Phase 0 Baseline Validation Guide

This is a run guide for future baseline execution, not evidence that the steps passed.
Use [baseline-contract.md](contracts/baseline-contract.md) for gates and
[data-model.md](data-model.md) for assessment record fields.

## Prerequisites

- Read the constitution, spec, plan, research, project agent documents and redesign documents.
- Obtain an existing safe admin environment and approved representative user/fixture access.
  Confirm its data isolation before navigation that may have side effects. Do not print secrets.
- Confirm browser access, existing application assets and any existing request-associated SQL
  observer. Installed Puppeteer/Chrome alone do not establish authenticated access.
- Run from the repository root. No dependency installation, rebuild, migration, seeding,
  configuration/provider edit or new test script is needed for this assessment.

## 1. Confirm scope and preserve existing work

```bash
pwd
git branch --show-current
git rev-parse HEAD
git status --short
git diff --name-only
cat .specify/feature.json
```

Expected: the feature pointer resolves to `specs/001-admin-redesign-baseline`; record the actual
branch (currently `docs/admin-redesign-plan`), revision and existing dirty paths rather than
assuming a clean tree. Do not revert the pending constitution/specification work. Preserve a
starting-tree diff/hash inventory for relevant application files in the assessment package.

Read the selected routes, boundaries, relationships, views and scripts without editing them.
Confirm the named routes and selected states against `plan.md`; inventory exact candidate paths
and protected dependencies in future `evidence/scope.md`. Do not run the feature-creation script
or setup-plan again as a baseline prerequisite: the latter can replace the completed plan.

Expected: one shared-shell work item and an explicit resolution of older Blade-only wording.

## 2. Check available facilities without changing them

```bash
node --version
php --version
/usr/bin/google-chrome --version
npm ls puppeteer --depth=0
```

Expected: actual versions recorded, or tool-specific blockers. Missing tools are not an invitation
to install packages. Discover agent browser/query tools if exposed; use the existing browser or
manual devtools where suitable. The landing QA script is a reference, not an admin smoke test.
Do not start `composer run dev`, because it also starts a queue worker and asset server.
If no safe server is available, record access as blocked; do not launch against an unknown DB.

## 3. Validate visual coverage

Open the five states listed in `plan.md` through the existing localized admin navigation/named
routes. Capture 20 base cases per state with the defined locale/theme/viewport combinations.
Use existing theme and locale controls and verify their resulting state. Record full provenance
and safe artifact references in `evidence/cases.md`; use aliases rather than student identities.

Also inspect 200% true browser zoom, 390×480 short-height behavior, long content and available
empty/error/loading states. Reference existing login/print appearance to detect later bleed.
Never submit finance/delete/export actions merely to obtain a screenshot. Opening a show dialog
must use safe existing isolated records. Record inability to reach any required state as blocked.

Expected: 100 distinct base cases, each captured or explicitly blocked; additional cases kept
separate. A complete index can contain blockers, but readiness requires zero required blockers.

## 4. Validate behavioral and query evidence

Record keyboard navigation, sidebar/menu states, theme/locale/profile/notification behavior and
modal opening/dismissal/focus return. Inspect tables' existing paging, searching, sorting, filters
and export controls; record sanitized request/response key names and action/permission variants.
Do not save HAR files containing tokens, cookies or personal records to shared Git artifacts.

For data-heavy states, use an already configured observer associated with the actual browser
request. Compare two page lengths offered by the existing UI, with the same fixtures, filters,
role, sort and cache conditions. Record returned rows, fixed queries and repeated signatures;
redact SQL bindings. If page lengths cannot vary, document the available comparison and limitation.

Expected: `behavior.md` and `queries.md` separate source observations from runtime findings.
No observer means query safety remains unverified and the applicable gate is blocked. Browser
network counts and eager-loading source inspection do not replace SQL observation. No backend
listeners or profiler packages may be added to make this check pass.

## 5. Validate preservation and readiness

```bash
git diff --check
git status --short
git diff --name-only -- app routes resources public database config lang tests composer.json composer.lock package.json package-lock.json vite.config.js
```

Compare the result with the recorded starting-tree inventory, including untracked application
files from `git status`. Expected: no new application-file changes from baseline work. This is
file-preservation evidence, not proof of data integrity; also record safe environment/activity
provenance and any observed side effects honestly.

Review all FR-001–013 against the seven contract gates. Record future `evidence/findings.md` and
`evidence/readiness.md` with actual counts and explicit evidence links. Ready requires all 100
base cases plus applicable behavior/role/query checks and preserved application boundaries.
Otherwise report blocked, exact missing evidence, and the smallest next action. Existing visual
defects remain baseline findings; do not fix them during this feature.

No application suite/build is required for creating these planning documents. If existing tests
are used during baseline execution, first verify resolved testing configuration is isolated and
report actual results. They supplement evidence and do not substitute for admin/browser/query
checks. Do not run the harness lifecycle blindly: its build regenerates assets. Unconfigured
smoke/typecheck are unavailable, never passing.

## Handoff

Provide scope, retrievable evidence locations, actual commands/results, role/locale/theme/viewport
coverage, query limitations, deferred findings and ready/blocked verdict. Even a ready baseline
does not mean shell styling has been implemented. The next workflow command after this planning
step is `speckit-tasks`; it must generate baseline-assessment tasks only.
