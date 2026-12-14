# Research for the shared admin shell

Source inspection at `7c7072c` on 2026-12-14. These decisions resolve the planning
questions. Browser measurements in the [validation guide](quickstart.md) remain
implementation work. The [baseline inventory](../001-admin-redesign-baseline/evidence/scope.md)
and [constitution](../../.specify/memory/constitution.md) govern the boundaries.

## 1. Which layout owns the visual changes?

**Decision** — Put a literal `admin-ui-shell` class on the existing authenticated
body and `admin-ui-workspace` on its existing content container. Include a single
static style partial immediately after `admin.layouts.head` inside the head of
`resources/views/admin/layouts/master.blade.php`. Restrict its styles to screen media.

**Rationale** — The shared head loads the locale menu styles, header icon fixes,
notification styles, page styles, locale core sheet, then the RTL directory's dark
and skin styles in both languages. Its existing theme initialization stays in place.
The chosen insertion point follows those styles and leaves `master2` unchanged.
The authenticated profile shares the frame. Login, password, verification and
standalone error screens use the other layout. Header and footer also contain
`container-fluid`, so that class alone cannot identify workspace padding.

**Alternatives considered** — The constitution allows dedicated first-party admin
CSS. The loaded icon and notification fixes have narrower responsibilities. Editing
the shared head would also deliver the rules to guest pages. An additional linked
sheet would add a request. The layout-specific partial avoids all three problems.

## 2. Which shell states must styling follow?

**Decision** — Read theme from `html.dark-theme` or the marked body in dark mode.
Use logical spacing, localized typography and the existing direction. Match navigation
state on actual menu items. Keep the current dimensions and layout transitions.

**Rationale** — `layouts/head.blade.php` initializes the document and body from
`valex-theme`. `layouts/footer-scripts.blade.php` toggles both. Some logo images
also carry `dark-theme`. The master declares English even on Arabic pages, so
language selectors alone are unreliable. Use the existing rendered direction
for typography and inspect mixed Arabic and Latin content.

Both `public/assets/admin/css/sidemenu.css` and its `css-rtl` counterpart define
240 px expanded and 80 px compact navigation with a mobile boundary at 768 px.
`public/assets/admin/plugins/side-menu/sidemenu.js` separately changes
`sidebar-gone` through 1024 px. Its active-link matching uses the current URL
and walks parents and siblings. Menu wrappers and new active-route logic would
risk breaking expansion and selection. Measure both sides of each boundary.

**Alternatives considered** — Replacing the sidebar grid, imposing a new collapse
threshold or inferring selected routes would change behavior. Global direction,
font or icon resets would reach page content and interfere with existing icon fonts.

## 3. How can header controls and page overlays coexist?

**Decision** — Limit presentation to verified shell descendants. Preserve the
current focus order, positioning, visibility rules and stacking contexts.
Measure the footer at wrapped heights before adjusting its scoped minimum height.

**Rationale** — `public/assets/admin/js/custom.js` targets direct header anchors,
siblings, locale and fullscreen controls. `public/assets/admin/js/notifications.js`
updates the existing notification partial. Theme SVGs have dynamic visibility.
The footer uses `ht-40` with a percentage-height child. Test long translations,
sticky positioning, mobile overlays and the final reachable action together.

**Alternatives considered** — A global dropdown rule would reach table actions.
New overflow clipping or forced stacking levels could cover the invoice dialog.
Rebuilding controls would change their event and keyboard contracts.

## 4. How will comparisons distinguish regressions from baseline conditions?

**Decision** — Use the [closing observations](../001-admin-redesign-baseline/evidence/behavior.md)
and [post-fix query measurements](../001-admin-redesign-baseline/evidence/queries.md).
Compare matching roles, data, locale and request parameters. Revalidate missing or
stale cases on the unstyled revision before comparing.

**Rationale** — The earlier invoice failure and per-student lookups were corrected.
The viewer's student actions mismatch, attendance permission keys, invoice focus
return and missing icon resource remain recorded findings. The invoice dialog
reads row attributes, so its conditional cases concern availability of the trigger.

**Alternatives considered** — Full access alone cannot verify restricted menus.
Counting browser requests alone cannot detect per-row SQL. Adding instrumentation
or modifying permission gates would exceed the presentation scope.
