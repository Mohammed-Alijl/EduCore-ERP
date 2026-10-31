# Domain invariants

Read this document before changing the domains below. These rules describe behavior already embodied by services, migrations, models, and UI flows.

## Academic placement and student lifecycle

### Academic hierarchy

The active academic placement hierarchy is:

```text
Grade → ClassRoom → Section → Student
```

`Grade`, `ClassRoom`, `Section`, and several user/catalogue models use soft deletes and active/status scopes. Preserve the parent/child relation and any archive/restore routes. A student’s current `grade_id`, `classroom_id`, `section_id`, and academic-year display field represent the current placement; they are not a replacement for historical enrolment records.

### Enrolment, promotion, and graduation

`StudentEnrollment` is the historical transition record. It carries from/to academic placement, the acting admin, and an `EnrollmentStatus` of `Promoted`, `Repeating`, or `Graduated`. The schema enforces one target-year record per student and indexes the target placement scope.

- Promotion/repeat must create the matching enrolment history and update the student’s current placement together in one transaction.
- Rollback must use the dedicated promotion-history workflow; do not hand-edit current student foreign keys while leaving history inconsistent.
- Graduation records an enrolment with `Graduated`, updates the student graduation fields/status, and is reversible through `GraduationService::restore()`. Preserve this paired history/current-state behavior.

## Finance and student account ledger

`student_accounts` is the student ledger. Its `transactionable` polymorphic relation links a ledger entry to the source finance document. Financial services keep the document and ledger entry consistent.

| Business event | Required paired effect |
| --- | --- |
| Invoice creation | create the invoice and one polymorphic student-account **debit** for its fee amount in the same transaction |
| Invoice deletion | remove its associated ledger entry, then delete the invoice in the same transaction |
| Verified receipt | create the receipt and one student-account **credit** in the same transaction |
| Receipt deletion | remove its associated ledger entry, then delete the receipt in the same transaction |

Receipt data captures the payment-time `currency_code`, `exchange_rate`, `base_amount`, and `surcharge_amount`. The ledger credit is the base amount applied to student debt; the surcharge is **not** credited to that debt. Do not recompute historical rates or convert historical payments using today’s currency settings.

The following are high-risk changes and require inspection of their service, model relations, migration constraints, and reports before editing: fee category/fee behavior, invoices, receipts, vouchers, discounts, currencies, gateways, `StudentAccount`, financial reports, and gateway webhooks.

## Payment lifecycle

1. The selected `PaymentGateway` resolves to a processor through `PaymentGatewayManager` and the configured gateway code.
2. The processor validates payment data and initiates payment.
3. Offline processors return an immediate successful `PaymentResult`, after which the receipt service persists the receipt/ledger transaction.
4. Online processors may return a pending result and redirect URL. No receipt/ledger side effect may be recorded until a trusted callback/webhook has verified the result.
5. Callback verification and any receipt creation must be idempotent; inspect the webhook controller and processor before changing the path.

Never store secrets in source, request data, or a gateway processor. Use configuration and the existing external-settings mechanism as the feature requires.

## Settings and external integrations

General school settings and external API settings are cached for 24 hours by their services. Updating a setting must use that service so its cache is invalidated. The `setting()` helper is intentionally cached through `GeneralSettingService`; avoid direct `GeneralSetting` reads in views/services where the helper/service is the established path.

## Localization, data retention, and identity

- UI copy belongs in the matching `lang/en` and `lang/ar` files. Match existing keys/nesting; do not hard-code one-language presentation text.
- Locale-aware names must be retrieved through Spatie Translatable (`getTranslation`, localized property access, or the established service/view pattern).
- Student identity and contact fields have unique/foreign-key constraints. Do not weaken them in validation or migrations without an explicit data-migration plan.
- Historical financial, academic, audit, and user data may have restrictive foreign keys. Inspect migration intent before changing cascade/null behavior or adding force-delete capability.

## Exports, audit logs, and user notifications

Large financial, attendance, and grades exports are asynchronous jobs. They generate files through `ExportService`, notify the requesting admin on success/failure, and are configured with retries/timeouts. Keep them queued; do not turn a potentially long report into a synchronous controller response. Activity logs are intentionally queryable/auditable records and must not be silently purged to support a feature.
