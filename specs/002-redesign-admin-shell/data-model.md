# Shared shell presentation states

These are observations of the existing interface. No database entity, saved setting,
server response or event is added. Each rendered workspace has one frame, a permitted
navigation tree, a header and a footer. It hosts one page with its existing overlays.

| Entity | Existing fields and relationships | Validation |
| --- | --- | --- |
| Frame | Authenticated layout, effective theme, reading direction, viewport width and height, zoom, sidebar state | Only the authenticated layout opts in. Preserve the page's existing language and theme selection. |
| Navigation item | Parent group, sibling order, label, icon, destination, visibility, active and expanded flags | A visible child retains its parent and original order. Use existing selection, permission and expansion signals. |
| Header control | Kind, visible label or accessible name, icon, keyboard position, availability, current state and associated menu | A control retains its original target, input methods and dismissal behavior. Search, mail and account links keep their content. |
| Notification display | Existing unread indicator, count, items, empty and loading feedback, permitted actions | Preserve displayed values and updates. Opening the menu never authorizes performing an action during QA. |
| Workspace | Existing page header, content, local scroll regions, overlays and available width | Only the surrounding canvas and gutters change. Preserve forms, tables, column order, dialogs and chart dimensions within their available space. |
| Footer | Localized copyright, current year, owner links, wrapped height | All text and links remain readable and reachable after content, including at 200% zoom. |

## State transitions

| Starting condition | Existing event | Required observation |
| --- | --- | --- |
| First visit or return | Existing preference is applied | Matching theme surfaces and icon visibility during initial rendering and after load |
| Light or dark | Toggle, then reload | Opposite palette survives according to existing preference behavior |
| English or Arabic | Switch locale and return | Direction, alignment and wrapping follow the locale. Numbers and identifiers retain their order. |
| Expanded or compact navigation | Toggle, hover where supported, or resize | Existing width, temporary expansion, overlay and content offset stay synchronized |
| Open or closed group | Activate group or nested item | Existing expansion and current item remain visually distinct from focus |
| Menu closed | Open then dismiss using supported controls | Original focus sequence and dismissal remain available. No invisible layer intercepts the page. |
| Listing pending | Success, zero matches or connection loss | Existing feedback remains visible. Invoice details require a returned row. |
| Invoice row available | Open details, scroll and dismiss | Existing content and actions remain reachable. Compare focus return with the recorded baseline. |

## Evidence identity

Pair observations by baseline ID, revision, role alias, fixture alias, locale, theme,
viewport, zoom and interaction. For listings also match filters, order, offset, page
size and cache state. Record time, outcome, difference, private artifact reference
and any blocker. Keep identifiers, financial values, credentials, cookies and
screenshots outside tracked documents. A different fixture requires a fresh
comparison. Never infer a restricted view from a full administrator.
