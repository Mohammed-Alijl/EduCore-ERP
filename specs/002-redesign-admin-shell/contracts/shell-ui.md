# Shared admin shell interface contract

The interface is the existing authenticated page frame. No endpoints, event handlers,
payloads or permissions are introduced. Use this contract with the
[state model](../data-model.md) and [design guide](../../../desing.md).

## Visual boundaries

| Surface | Required treatment | Boundary |
| --- | --- | --- |
| Frame | Scoped `--admin-ui-` tokens. Light canvas #F6F7F9 and white surfaces. Dark canvas #111827 and surfaces #1F2937. | Screen only. No global variables, inherited page-wide typography or resets. |
| Navigation | Neutral groups, muted icons, active background #EFF6FF or #253B59 and action text #1D4ED8 or #93C5FD. Add a non-color cue such as a leading inset line and stronger weight. | Apply to existing menu state only. Keep collapse, current item, hover and focus distinguishable. |
| Top bar | Neutral surface, bottom divider, 36–40 px icon targets. Preserve all branding and responsive visibility. | Keep existing search, mail, locale, theme, notifications, fullscreen and account controls. No forced SVG visibility. |
| Workspace | Effective outer gutters of 24 px desktop, 20 px tablet, 16 px phone. Measure after existing offsets and grid gutters. | Use 992 px and above, 768–991 px and below 768 px as the respective spacing bands. Sidebar behavior follows its own thresholds. No page component redesign. |
| Footer | Neutral separation, legible secondary text, natural wrapping with the existing height as a minimum where needed. | No clipped links, obscured last row or sticky overlap. |

Use the design guide's existing system font choices on shell text only. Actionable
text is at least 14 px. Use 1.5 line height for regular text and up to 1.7 for Arabic
marks where needed. No added Arabic tracking, forced case, gradients, glass effects,
glows or motion. Respect reduced motion and retain functional progress indicators.
Provide a visible 2 px focus outline with 2 px offset. Measure normal text at 4.5:1
or higher and large text and essential indicators at 3:1 or higher, including hover,
active, focused and dark states. Preserve semantic status colors and labels.

## Protected interaction hooks

| Area | Preserve exactly | Verification |
| --- | --- | --- |
| Navigation | `.app-sidebar`, `.app-sidebar__overlay`, `.app-sidebar__toggle`, `data-toggle` values sidebar, slide and sub-slide, parent and sibling structure, scroll containers | Check `active`, `is-expanded`, `sidenav-toggled`, `sidenav-toggled-open` and `sidebar-gone` in the states the application produces. Never assign these states from styling. |
| Header | `.main-header.sticky.side-header`, `.main-header .dropdown > a`, `.country-flag1`, `.fullscreen-button`, `.show` and existing menu positions | Exercise each supported toggle, outside dismissal, keyboard traversal and return to page. No new stacking context. |
| Theme | `valex-theme`, document and body `dark-theme`, `#theme-toggle`, `#theme-icon-moon`, `#theme-icon-sun` | Verify initial load, toggle in each direction and reload without changing stored preference semantics. |
| Notifications | `#notification-dropdown`, `#notification-list`, `#notification-pulse`, `#unread-count-text`, `#notification-empty`, `#mark-all-read-btn` and data attributes | Inspect populated, empty and pending states where available. Leave mark-read, deletion and polling behavior untouched. |
| Page host | `.main-content.app-content`, workspace container, page yields, secondary sidebar, shared modals, `.main-footer`, loader and plugin mounts | Preserve order, local scrolling, overlays, dropdown placement and input focus. No broad table, button, link or modal selectors. |

These hooks are examples of protected dependencies. Preserve every existing class,
ID, name, translation, asset, binding, permission, URL, dynamic expression, form,
script and data attribute. Only the two static presentation markers and single
style include described in the plan are added to existing markup.

## Data and access

- Preserve server-side Yajra GETs, search, filters, ordering, paging, response keys,
  column mappings and action markup. Preserve chart inputs and export controls.
  No additional requests, business logic, relationship access or writes.
- Compare FULL and VIEWER against the [role observations](../../001-admin-redesign-baseline/evidence/behavior.md).
  The viewer's missing student show button and the two attendance export permission
  spellings remain separate issues. Do not infer routes or hide controls with CSS.
- Keep guest, independent print/PDF, error and other portal documents outside the
  opt-in. Overlays appended to the body retain their current presentation.
  If a visual requirement depends on a protected change, document the exact
  constraint and leave that requirement open for separate authorization.
