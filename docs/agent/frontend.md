# Frontend, Blade, and localization rules

## Two established UI systems

For the admin styling redesign, the binding scope and sequential verification workflow are in [the redesign plan](../../redesing-admin-plan.md) and [the design specification](../../desing.md). Implementation is restricted to presentation changes inside admin Blade files; scripts and executable Blade remain protected even inside those files. See the admin redesign section of `AGENTS.md`. This task-specific boundary overrides suggestions below to modify external assets, translations or other application layers as part of the redesign.

### Administration

`resources/views/admin` is the mature management interface. It is organized by business domain and feature, with a page-level `index.blade.php`, focused add/edit/show modal views, partial action columns, and shared layout scripts such as DataTable, delete, and restore behavior.

- Start from the closest domain feature and retain its structure, naming/case, route names, modal behavior, AJAX/DataTable flow, and `@push('scripts')`/`@stack('scripts')` usage.
- Put a reusable slice of a large admin page in a feature partial; do not make a global component for markup used only once.
- Reuse shared partials under `admin.layouts.scripts` for common DataTable/delete/restore behavior instead of copying script blocks.
- Keep data querying in services/controllers. A Blade view receives prepared data and renders it; it does not query models or recreate business logic.
- Existing server-side table HTML must escape dynamic values with `e()` before declaring the relevant column in `rawColumns()`.

### Public, authentication, student, and guardian surfaces

`resources/views/components` contains Blade components for common auth controls, modals, navigation, and the modular landing page. Landing sections use `components/landing/*`. Student and guardian surfaces have their own layouts under `resources/views/student/layouts` and `resources/views/guardian/layouts`.

- Search for and reuse an existing component before adding one. A reusable component needs a clear repeated interface; otherwise retain a local partial.
- Preserve Alpine interaction, keyboard/focus handling, `x-cloak`, and accessible labels when changing modals or interactive UI.
- Do not migrate an existing admin Bootstrap-style view to Tailwind or a SPA framework as incidental cleanup. Work within the layer’s current visual system.

## Assets and JavaScript

Vite has explicit inputs in `vite.config.js`:

```text
resources/css/app.css
resources/css/landing.css
resources/css/guardian.css
resources/js/app.js
```

`app.js` bootstraps Alpine and its `intersect`/`collapse` plugins, loads landing behavior, and exposes ApexCharts. Load the matching asset entry from the established layout. Do not introduce a global CDN or a second bundling strategy for a page feature.

Run `npm run build` after modifying assets or Vite configuration. If the user cannot see an asset change, the likely operational next step is `npm run dev`, `npm run build`, or `composer run dev`.

## Tailwind and CSS

The application uses Tailwind v4 through `@tailwindcss/vite`, primarily in component/landing-facing styles. Before adding utilities or CSS:

1. Read the matching layout/component and sibling UI.
2. Reuse the existing color/spacing/typography patterns and asset stylesheet.
3. Test narrow and wide layouts, keyboard interaction, and Arabic RTL direction.
4. Keep arbitrary values and large inline style blocks exceptional, not the default.

Activate the Tailwind skill and consult version-specific documentation before Tailwind changes. Preserve the established admin CSS system rather than globally resetting it from `app.css`.

## Localization and RTL

- User-facing strings belong in `lang/en` and `lang/ar`; mirror the existing key hierarchy and update both translations in the same change.
- Locale-aware public/admin routes use Laravel Localization middleware. Generate internal links with named routes so current locale behavior remains correct.
- Root layouts set `dir="rtl"` for Arabic and `ltr` otherwise. Avoid physical-only layout assumptions (`left/right`, fixed text alignment) when a logical/directional approach or existing RTL style exists.
- Spatie-translatable attributes are stored as locale JSON. Read/render them with local conventions (`getTranslation(..., app()->getLocale())` or the established accessor); do not manually decode JSON or put translated data in language files.

## Security and rendering

- Use `{{ }}` / escaped data as the default. Use `{!! !!}` only for trusted, intentionally generated HTML.
- Do not interpolate untrusted values into JavaScript strings, HTML attributes, or DataTable HTML. Use JSON encoding/directives and existing escaping patterns.
- Preserve CSRF tokens, authentication boundaries, confirmation flows, and modal focus controls when modifying forms.
