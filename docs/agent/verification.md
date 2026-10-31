# Testing and verification

## Test posture

The project is configured for Pest 4 (`tests/Pest.php`) and Laravel’s test runner. The present suite is still sparse, so changed behavior should leave the project better protected with focused feature or unit coverage. Do not delete or weaken a test without approval.

For test work, activate the project Pest skill and consult installed-version Pest/Laravel documentation before implementing unfamiliar APIs.

## What to test

| Change type | Primary test boundary |
| --- | --- |
| Route/controller/form request | Feature test: actor/guard, middleware/authorization, validation, response and persisted outcome |
| Service workflow | Feature/integration test with factories: transactionally correct records and relevant side effects |
| Finance/payment | Service-level behavior plus provider callback/duplicate-retry safety where relevant; assert document and ledger pairing |
| Promotion/graduation | Historical enrolment record and current student state together; include rollback/restore when changed |
| Query/DataTable/report | Factory-backed data with filters, aggregation/result shape, eager-loading-sensitive paths where feasible |
| Job/export | Dispatch/notification/storage interactions at the appropriate fake boundary; do not perform external network calls |
| Blade/UI | Feature response assertions plus focused browser/UI testing only when interaction behavior warrants it |

Use existing factories before manually constructing database records. Add or improve factory states when a domain scenario repeatedly needs them. Test normal operation and the edge case introduced or fixed; do not chase unrelated coverage.

## Commands

Run the smallest relevant check first:

```bash
php artisan test --compact --filter=RelevantTest
php artisan test --compact
vendor/bin/pint --dirty
npm run build
```

- Use the filter while iterating, then run the broader suite when the touched boundary warrants it.
- `vendor/bin/pint --dirty` is required before handoff for PHP changes. Run Pint in fix mode, not `--test`.
- Run `npm run build` for JavaScript, CSS, Blade asset-entry, or Vite changes.
- Queue/export work should be verified with fakes/mocks or narrow job tests; do not require a live third-party payment gateway or browser service for routine verification.

## Completion checklist

- The smallest responsible layer changed; unrelated code and user dirty files were left untouched.
- Form Request, authorization, route group, service transaction, and database constraints still agree.
- Queries feeding list/detail/export views cannot create an N+1 regression.
- Finance/enrolment/soft-delete/audit invariants were considered when relevant.
- New presentation copy is present in both English and Arabic; RTL was considered for UI work.
- Tests/build/formatting actually run are reported truthfully, including any limitation.
