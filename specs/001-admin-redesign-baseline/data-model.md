# Assessment Record Model

These are documentation records only. No migrations, Eloquent models, tables or APIs are added.
Future records live under this feature's `evidence/`; private binary artifacts may live outside
Git with explicit access/location references. Paths below describe outputs, not completed evidence.

## ScopeRecord — evidence/scope.md

Fields: work_item_id (`shared-admin-shell`), revision, actual_branch, recorded_at (ISO timestamp),
working_tree_inventory, environment_alias (no credentials), governing_documents, scope_resolution,
candidate_paths with reasons/ownership, protected_paths/contracts, representative_states,
role_variants, excluded_surfaces and dependency_map.

Validation: exactly one next work item; every candidate is an exact repository-relative path;
read-only dependencies are distinguished from future presentation candidates; existing dirty work
is preserved. Record relevant file hashes or diffs so an uncommitted application baseline is
identifiable; revision alone is insufficient. No secrets or raw business records.

## BaselineCase — evidence/cases.md

Fields: case_id, state_id, category_tags, locale, theme, width_px, height_px, zoom_percent,
role_alias, fixture_alias, revision, working_tree_reference, captured_at, browser_version,
status (`pending`, `captured`, `blocked`), artifact_reference, observed_state and blocker_id.

Relationships: belongs to ScopeRecord; may reference Findings and behavior/query observations.
Base identity: state_id + locale + theme + width_px. Five states × 20 combinations = 100 unique
base identities. Extra role/zoom/short-height cases receive distinct IDs and never replace base rows.

Validation: captured requires an inspectable artifact and all provenance; blocked requires a
finding/reason and next action; missing artifact is not captured. Theme/locale must be observed,
not merely requested. Stored artifacts must follow access/privacy limits and remain retrievable.
State changes: pending → captured or blocked; blocked → captured once resolved. Changed revision,
fixture or relevant presentation invalidates comparability and requires recapture/revalidation.

## BehaviorObservation — evidence/behavior.md

Fields: observation_id, state_id, role_alias, control_or_contract, baseline_labels/column_order,
interaction_steps, expected_existing_behavior, actual_behavior, observed_at, provenance,
status (`observed`, `blocked`, `not_applicable`), evidence_reference and finding_id.

Validation: all protected identifiers/contracts are inventoried without secret values. Every
not_applicable decision has a reason grounded in the selected screen/role. Export control
inspection is not export job completion. Source inspection is labelled separately from runtime
observation; unavailable restricted roles are never inferred from the full-access role.

## QueryObservation — evidence/queries.md

Fields: observation_id, state_id/request_alias, source_or_runtime, observer_name, role_alias,
fixture_alias, filters/sort/page_length, returned_rows, cache_context, observed_at,
request_count, sql_count (only when measured), sanitized_query_signatures, repetition_pattern,
comparison_observation_id, status and limitation/finding_reference.

Validation: compare equivalent contexts at two supported result sizes when available; record
actual row counts. Redact bindings/tokens/identities. A source observation cannot fill runtime
SQL count; HTTP request counts cannot satisfy the SQL gate. Missing SQL observation or a missing
required comparison is unverified/blocked, not zero. Distinguish fixed count/paging queries from
per-record patterns. Existing findings do not authorize backend repairs.

## Finding — evidence/findings.md

Fields: finding_id, classification (`verified_fact`, `existing_defect`, `assumption`, `blocker`),
affected_cases/contracts, description, evidence_reference or explicit absence reason, impact,
next_action, requires_separate_authorization and status (`open`, `resolved`, `deferred`).

Validation: findings must separate facts from inferences; unresolved required evidence links to
an open blocker. Existing defects retain pre-redesign provenance. Deferral does not turn an
unavailable required check into a pass. Resolved blockers link to replacement evidence.

## ReadinessDecision — evidence/readiness.md

Fields: work_item_id, assessed_at, scope_reference, gate_results, requirements_coverage,
base_cases_expected/captured/blocked/pending, unresolved_findings, application_preservation_evidence,
status (`unassessed`, `blocked`, `ready`), next_eligible_step and limitations.

Relationships: references ScopeRecord and all relevant cases, observations and findings.
Validation: counts total 100; every FR-001–013 maps to a gate/evidence reference. Ready requires
100 captured base cases, zero missing required checks, resolved scope, applicable role/behavior/
query evidence and unchanged protected application/data surfaces. Pre-existing visual defects
can remain documented if they do not prevent required assessments. Ready never authorizes a
backend change. Any new missing evidence invalidates ready → blocked until reassessed.
