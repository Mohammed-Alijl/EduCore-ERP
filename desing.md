# Admin design specification

Status: proposed design direction; documentation only. Implementation has not started.
Scope: authenticated admin interface. Companion: [redesing-admin-plan.md](redesing-admin-plan.md).
The filename intentionally follows the requested spelling.

## Design intent

A calm, precise workspace for school staff handling dense records, attendance and money every day. Hierarchy comes from typography, alignment, spacing and borders. Color communicates action or status. Preserve every existing fact, field, action, permission and workflow.

Use white cards on a cool neutral canvas, a white sidebar, a simple top bar and one restrained blue action color. Avoid marketing-style hero treatments, gradient text, rainbow KPI cards, glass blur, glow, floating decoration, oversized rounding and decorative motion. Do not invent data, trends, copy, navigation destinations or illustrations.

## Source observations and limits

Source inspection found gradients, glass effects, animated headings and 3D card styling in `public/assets/admin/css/Dashboard/dashboard.css`; dashboard Blade includes tilt bindings and chart containers. Other pages include separate feature styles, inline gradients and Bootstrap-style classes. `admin/layouts/head.blade.php` loads locale-specific styles, dark/skin styles and existing theme initialization; page CSS is yielded before core styles. Grades uses DataTables, modal includes, permission checks and class-based action hooks. Print invoices use an independent document layout.

These are source observations, not a rendered browser audit. Obtain baseline screenshots before implementation; verify actual font rendering, cascade, contrast and plugin behavior in the browser. Existing dark mode must continue working.

## Color system

Use custom properties prefixed `--admin-ui-` inside the opted-in admin redesign scope. These are target values, not changes to existing global variables. No opacity on text to manufacture secondary colors.

| Role | Light | Dark | Use |
| --- | --- | --- | --- |
| Canvas | #F6F7F9 | #111827 | Main workspace |
| Surface | #FFFFFF | #1F2937 | Cards, header, sidebar, menus |
| Subtle surface | #F1F5F9 | #273449 | Table headers, grouped fields |
| Divider | #E2E8F0 | #475569 | Decorative separators |
| Control border | #64748B | #94A3B8 | Input boundaries when required for recognition |
| Main text | #172033 | #F8FAFC | Titles, values, labels |
| Secondary text | #475569 | #CBD5E1 | Metadata and help text |
| Action | #1D4ED8 | #93C5FD | Links, focus, active navigation |
| Action hover | #1E40AF | #BFDBFE | Hovered links |
| Primary fill | #1D4ED8 | #1D4ED8 | Primary button, white label |
| Primary hover fill | #1E40AF | #1E40AF | Primary button hover, white label |
| Selection | #EFF6FF | #253B59 | Active row/navigation background |
| Success text / tint | #166534 / #F0FDF4 | #86EFAC / #18382B | Existing positive states |
| Warning text / tint | #854D0E / #FFFBEB | #FDE68A / #3B321B | Existing pending/caution states |
| Danger text / tint | #B91C1C / #FEF2F2 | #FCA5A5 / #41252A | Errors and destructive actions |
| Info text / tint | #1E40AF / #EFF6FF | #BFDBFE / #253B59 | Informational states |

Target at least 4.5:1 for normal text and 3:1 for large text and essential control indicators. Verify rendered combinations including hover, focus and dark mode; these tokens are not a compliance certification. Divider color is not a substitute for an essential control boundary. Never use color alone to indicate state. Keep existing labels/icons.

## Typography

Use the same neutral sans-serif voice for titles, tables and forms. No new font downloads, CDN links, packages or asset files.

- English stack: `system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif`.
- Arabic stack: `"Segoe UI", Tahoma, Arial, sans-serif`; verify Arabic shaping on the available operating systems. Use an already loaded suitable Arabic face only after verifying its coverage; do not assume a font is installed.
- Apply text fonts to text elements; never overwrite icon-font families or SVG rendering.
- Body and form text: 14px, weight 400, line-height 1.5; Arabic 1.7 where needed for clear marks.
- Page title: 24px/32px, weight 600; section title: 18px/26px, weight 600.
- Card title: 16px/24px, weight 600; labels and table headers: 13–14px, weight 600.
- Metadata: 12–13px with adequate contrast; do not shrink actionable text below 14px.
- KPI value: 28px/36px, weight 600; avoid giant display numerals.
- Numbers: tabular numerals where supported. Preserve currency, precision, locale formatting and signs exactly.
- No Arabic letter spacing or forced uppercase. Allow bilingual labels to wrap without cropping.

## Geometry and density

Spacing scale: 4, 8, 12, 16, 24, 32px. Standard desktop content padding 24px, tablet 20px, phone 16px. Cards use 20–24px padding; compact groups use 16px. Keep related label/control/help text close and separate sections by 24px.

Retain existing Bootstrap breakpoints, sidebar widths and collapse thresholds initially; measure them before proposing any dimensional adjustment. Do not replace the grid. Main content remains fluid. Use existing columns for KPI cards; wrap through existing grid behavior rather than force fixed widths.

Radii: inputs/buttons 6px, cards/modals 8px, compact badges 4px; circles only for existing avatars/status dots. Cards use a 1px divider and no shadow. Menus/modals may use `0 8px 24px rgb(15 23 42 / 12%)`. No colored shadows or hover lift.

## Component rules

| Component | Target treatment | Preserve |
| --- | --- | --- |
| Sidebar | Neutral surface; clear category labels; muted icons; pale blue active item with blue text | Order, labels, permissions, collapse state, links and hooks |
| Header | Neutral surface with bottom divider; consistent 36–40px icon controls | Notifications, locale, profile, fullscreen and theme interactions |
| Page header | Existing title/breadcrumbs aligned with actions; actions wrap on phones | Every label and existing action |
| KPI card | White/neutral surface; small muted label, strong value; subtle icon area | Values, growth signs, date range, sparklines and containers |
| Card | Solid background, thin border, modest radius, predictable padding | Existing section structure and content |
| Primary button | Solid blue, white text, minimum 36px desktop height | Type, route, submission, disabled/loading state and hooks |
| Secondary button | Neutral surface, visible border and dark text | Action identity; avoid recoloring all actions as primary |
| Destructive button | Restrained red; retain existing confirmation | Delete/archive/restore distinctions and permission gates |
| Badge | Small tinted background with semantic dark text | Actual state and wording; no newly inferred statuses |
| Table | Neutral header, horizontal separators, restrained hover; about 44–48px normal rows | Column order, sort, search, paging, exports, responsive child rows, selection |
| Form | Top labels; 40px controls where compatible; help text below; visible error border | Names, values, required state, errors, autocomplete and validation |
| Modal | Plain title bar and divider, neutral body; clear footer actions | IDs, targets, plugin structure, scrolling, focus and dismissal |
| Tabs | Quiet separators; active text and underline | Selected state, tab IDs, panel relationship and keyboard behavior |
| Alerts | Semantic tint, readable text, modest border | Message, dismissal and live feedback |
| Empty/loading/error state | Restyle existing state, keep readable and visible | All existing messages and retry/next actions |

Do not introduce new UI components, action menus, tabs, fields or content to make a page resemble a mockup. Keep critical information visible. Avoid truncating names, amounts, validation or permission labels. Retain accessible names on icon controls; do not replace labelled buttons with icons alone.

## Charts and third-party widgets

Style containers, surrounding labels and supported DOM surfaces only. Preserve chart series, legends, tooltips, colors that encode existing meaning, initialization and configuration. Do not change chart JavaScript to achieve palette uniformity. Canvas/SVG internals that require script/configuration changes are deferred and recorded as constrained exceptions.

For Select2, DataTables, datepickers and SweetAlert, inspect popup placement (including elements appended to body), z-index, focus, disabled state and dark mode. Scope rules to the opted-in page and existing plugin classes. Never remove plugin classes to make CSS easier. Do not use blanket resets of `svg`, `button`, `table` or `*` across the application.

## Motion

No new entrance animations, shimmer, parallax, pulse or decorative transforms. Allow 120–160ms color/border transitions on controls and preserve functional spinners/progress feedback. Disable decorative CSS effects in the scoped presentation layer. Existing JS tilt bindings and inline transform writes remain untouched; where a narrowly scoped CSS override cannot neutralize decoration safely, record an exception. Respect `prefers-reduced-motion` without hiding functional feedback.

## RTL, responsiveness and accessibility

Use logical spacing/alignment properties and the existing locale mechanisms. Never reorder the DOM to simulate RTL. Keep number/currency formatting and bidirectional content intact. Test Arabic names mixed with identifiers and English text. A locale/direction defect requiring expression changes belongs in a separate task.

Check 1440, 1024, 768, 390 and 320px widths, EN and AR, light and dark. At 200% zoom, controls and feedback must remain usable. Tables may scroll within their wrapper; the whole page should not overflow. Modal contents may scroll; close/submit controls remain reachable. Preserve semantic table markup and existing focus management. Show a visible focus outline (2px action color, 2px offset), verify it against adjacent colors, and never remove outlines without replacement.

## Blade-only styling architecture

Implementation may edit only `resources/views/admin/**/*.blade.php`. This file allowance does not allow editing executable logic inside those files.

Use one shared presentation-only Blade partial for tokens and common CSS, included after existing styles in `admin.layouts.head`. Attach a literal opt-in class on an existing page root (for example `admin-ui-redesign`) and scope styles to that root. Select the root for each template after inspecting its shell, modals and plugin popups. Define theme tokens on that scoped root and match the existing `.dark-theme` ancestor/root behavior. Do not redefine `:root` globally.

For staged adoption, shared shell selectors need a separate literal opt-in shell class on the authenticated layout. This affects every page using that shell, so shell work requires cross-page regression checks before proceeding. Do not opt `master2` authentication pages into the redesign accidentally. For body-appended plugin popups, opt in only the active page's existing body class through the existing Blade layout section mechanism if available; if this cannot be done without new conditional behavior, defer the popup change.

Keep common rules in the shared partial, page-specific rules in that page's established style section. Inspect cascade order and inline styles before overriding; change static decorative inline CSS when necessary, never dynamic values. Use narrow, documented `!important` only for confirmed legacy specificity or JS decoration conflicts. No growing collection of duplicated page overrides, new asset pipeline, external stylesheets or inline JavaScript. A shared CSS correction triggers rechecks of all previously migrated pages.

## Out of scope

Backend, data, translations, route changes, JS behavior/configuration, dependencies, public assets, external CSS/JS files, other portals and public pages. Authentication pages, error documents, PDFs and print layouts are separately reviewed surfaces, excluded from initial rollout. Never hide legitimate content to achieve a cleaner screenshot.
