{{-- Phase 1 shared shell foundation: presentation only, screen only, authenticated master only. --}}
<style>
@media screen {
    body.admin-ui-shell {
        --admin-ui-canvas: #F6F7F9;
        --admin-ui-surface: #FFFFFF;
        --admin-ui-surface-subtle: #F1F5F9;
        --admin-ui-divider: #E2E8F0;
        --admin-ui-control-border: #64748B;
        --admin-ui-text: #172033;
        --admin-ui-text-secondary: #475569;
        --admin-ui-action: #1D4ED8;
        --admin-ui-action-hover: #1E40AF;
        --admin-ui-primary-fill: #1D4ED8;
        --admin-ui-primary-fill-hover: #1E40AF;
        --admin-ui-selection: #EFF6FF;
        --admin-ui-success-text: #166534;
        --admin-ui-success-tint: #F0FDF4;
        --admin-ui-warning-text: #854D0E;
        --admin-ui-warning-tint: #FFFBEB;
        --admin-ui-danger-text: #B91C1C;
        --admin-ui-danger-tint: #FEF2F2;
        --admin-ui-info-text: #1E40AF;
        --admin-ui-info-tint: #EFF6FF;
        background-color: var(--admin-ui-canvas);
    }

    body.admin-ui-shell.dark-theme,
    html.dark-theme body.admin-ui-shell {
        --admin-ui-canvas: #111827;
        --admin-ui-surface: #1F2937;
        --admin-ui-surface-subtle: #273449;
        --admin-ui-divider: #475569;
        --admin-ui-control-border: #94A3B8;
        --admin-ui-text: #F8FAFC;
        --admin-ui-text-secondary: #CBD5E1;
        --admin-ui-action: #93C5FD;
        --admin-ui-action-hover: #BFDBFE;
        --admin-ui-primary-fill: #1D4ED8;
        --admin-ui-primary-fill-hover: #1E40AF;
        --admin-ui-selection: #253B59;
        --admin-ui-success-text: #86EFAC;
        --admin-ui-success-tint: #18382B;
        --admin-ui-warning-text: #FDE68A;
        --admin-ui-warning-tint: #3B321B;
        --admin-ui-danger-text: #FCA5A5;
        --admin-ui-danger-tint: #41252A;
        --admin-ui-info-text: #BFDBFE;
        --admin-ui-info-tint: #253B59;
    }

    body.admin-ui-shell .admin-ui-workspace {
        padding-inline-start: 24px;
        padding-inline-end: 24px;
    }

    @media (max-width: 991px) {
        body.admin-ui-shell .admin-ui-workspace {
            padding-inline-start: 20px;
            padding-inline-end: 20px;
        }
    }

    @media (max-width: 767px) {
        body.admin-ui-shell .admin-ui-workspace {
            padding-inline-start: 16px;
            padding-inline-end: 16px;
        }
    }

    /* US1: sidebar navigation (plugin state classes preserved, never set here) */
    body.admin-ui-shell .app-sidebar {
        background-color: var(--admin-ui-surface);
    }

    body.admin-ui-shell .app-sidebar .side-item-category {
        color: var(--admin-ui-text-secondary);
    }

    body.admin-ui-shell .app-sidebar .side-menu__item {
        color: var(--admin-ui-text);
    }

    body.admin-ui-shell .app-sidebar .side-menu__icon {
        color: var(--admin-ui-text-secondary);
        fill: var(--admin-ui-text-secondary);
    }

    body.admin-ui-shell .app-sidebar .slide-item {
        color: var(--admin-ui-text-secondary);
        font-size: 14px; /* T026: actionable text floor (sidemenu.css sets 13px) */
    }

    body.admin-ui-shell .app-sidebar .side-menu__item:hover,
    body.admin-ui-shell .app-sidebar .slide-item:hover {
        background-color: var(--admin-ui-surface-subtle);
        color: var(--admin-ui-action);
    }

    body.admin-ui-shell .app-sidebar .side-menu__item:hover .side-menu__icon,
    body.admin-ui-shell .app-sidebar .slide:hover .side-menu__icon {
        color: var(--admin-ui-action);
        fill: var(--admin-ui-action);
    }

    body.admin-ui-shell .app-sidebar .slide.is-expanded > .side-menu__item {
        background-color: var(--admin-ui-surface-subtle);
        color: var(--admin-ui-action);
    }

    body.admin-ui-shell .app-sidebar .slide.active > .side-menu__item {
        color: var(--admin-ui-action);
    }

    body.admin-ui-shell .app-sidebar .side-menu__item.active,
    body.admin-ui-shell .app-sidebar .slide-item.active {
        background-color: var(--admin-ui-selection);
        color: var(--admin-ui-action);
        font-weight: 600;
    }

    body.admin-ui-shell .app-sidebar .side-menu__item.active .side-menu__icon,
    body.admin-ui-shell .app-sidebar .slide-item.active {
        color: var(--admin-ui-action);
        fill: var(--admin-ui-action);
    }

    /* Existing locale-mirrored active bar (sidemenu.css ::before), tokenized */
    body.admin-ui-shell .app-sidebar .slide .side-menu__item.active::before,
    body.admin-ui-shell.sidenav-toggled-open .app-sidebar .slide .side-menu__item.active::before {
        background-color: var(--admin-ui-action);
    }

    body.admin-ui-shell .app-sidebar .side-menu__item:focus-visible,
    body.admin-ui-shell .app-sidebar .slide-item:focus-visible {
        outline: 2px solid var(--admin-ui-action);
        outline-offset: 2px;
    }

    /* US2: top bar (sticky placement, responsive visibility and JS hooks preserved) */
    body.admin-ui-shell .main-header {
        background-color: var(--admin-ui-surface);
        border-bottom: 1px solid var(--admin-ui-divider);
        color: var(--admin-ui-text);
    }

    body.admin-ui-shell .main-header .header-icon-svgs {
        color: var(--admin-ui-text-secondary);
    }

    body.admin-ui-shell .main-header .nav-item > a.nav-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 40px;
        min-height: 40px;
        color: var(--admin-ui-text-secondary);
    }

    body.admin-ui-shell .main-header .nav-item > a.nav-link:hover {
        color: var(--admin-ui-action);
    }

    body.admin-ui-shell .main-header .nav-item > a.nav-link:hover .header-icon-svgs {
        color: var(--admin-ui-action);
    }

    body.admin-ui-shell .main-header a:focus-visible,
    body.admin-ui-shell .main-header button:focus-visible {
        outline: 2px solid var(--admin-ui-action);
        outline-offset: 2px;
    }

    /* US2: header menus only (positioning, scrolling, counts and dismissal untouched) */
    body.admin-ui-shell .main-header .dropdown-menu {
        background-color: var(--admin-ui-surface);
        border: 1px solid var(--admin-ui-divider);
        color: var(--admin-ui-text);
    }

    body.admin-ui-shell .main-header .dropdown-item {
        color: var(--admin-ui-text);
    }

    body.admin-ui-shell .main-header .dropdown-item:hover,
    body.admin-ui-shell .main-header .dropdown-item:focus {
        background-color: var(--admin-ui-surface-subtle);
        color: var(--admin-ui-action);
    }

    /* Profile header text has no text-white utility, so surface + text pair safely */
    body.admin-ui-shell .main-header-profile {
        background-color: var(--admin-ui-surface);
        color: var(--admin-ui-text);
    }

    body.admin-ui-shell .main-header .notification-item {
        color: var(--admin-ui-text);
    }

    /* US3: footer (ht-40 becomes a minimum so wrapped text is never clipped) */
    body.admin-ui-shell .main-footer {
        background-color: var(--admin-ui-surface);
        border-top: 1px solid var(--admin-ui-divider);
        color: var(--admin-ui-text-secondary);
        /* Legacy .main-footer sets height:inherit !important; narrow override */
        height: auto !important;
        min-height: 40px;
    }

    body.admin-ui-shell .main-footer .container-fluid {
        height: auto;
    }

    body.admin-ui-shell .main-footer a {
        color: var(--admin-ui-action);
    }

    body.admin-ui-shell .main-footer a:focus-visible {
        outline: 2px solid var(--admin-ui-action);
        outline-offset: 2px;
    }
}
</style>
