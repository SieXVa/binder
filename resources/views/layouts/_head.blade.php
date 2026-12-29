<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'Binder') - Binder</title>
<link rel="icon" type="image/png" href="{{ asset('spark-admin-v1.0.0/assets/images/favicon.ico') }}">
<link rel="stylesheet" href="{{ asset('spark-admin-v1.0.0/assets/libs/bootstrap/css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('spark-admin-v1.0.0/assets/libs/bootstrap-icons/bootstrap-icons.css') }}">
<link rel="stylesheet" href="{{ asset('spark-admin-v1.0.0/assets/libs/apexcharts/apexcharts.css') }}">
<link rel="stylesheet" href="{{ asset('spark-admin-v1.0.0/assets/libs/flatpickr/flatpickr.min.css') }}">
<link rel="stylesheet" href="{{ asset('spark-admin-v1.0.0/assets/css/main.css') }}">
<style>
    img { max-width: 100%; }
    .main-content-area { flex: 1 1 auto; }
    .sidebar-submenu-link.active { color: var(--brand-lime); font-weight: 700; }
    .binder-chip {
        display: inline-flex;
        align-items: center;
        gap: .35rem;
        padding: .25rem .65rem;
        font-size: .75rem;
        font-weight: 700;
        border-radius: 50rem;
        background-color: rgba(7, 47, 31, .07);
        color: var(--brand-forest-dark);
    }
    .binder-card-flush { padding: 0 !important; overflow: hidden; }
    .binder-card-body { padding: 1.25rem 1.5rem 1.5rem; }
    .binder-icon-sm { width: 38px; height: 38px; font-size: 1rem; margin: 0; }
    .binder-feature-icon { width: 56px; height: 56px; font-size: 1.5rem; margin: 0 0 1rem; }
    .binder-info-box {
        background-color: var(--bs-body-bg);
        border-radius: var(--radius-lg);
        padding: 1rem 1.25rem;
        height: 100%;
    }
    .binder-hero {
        background-color: var(--brand-forest-medium);
        color: #FFFFFF;
        border-radius: var(--radius-xxl);
        padding: 2.5rem;
        position: relative;
        overflow: hidden;
        margin-bottom: 1.5rem;
    }
    .binder-hero .hero-shape {
        position: absolute;
        right: -30px;
        bottom: -40px;
        width: 240px;
        height: 240px;
        opacity: .9;
        transform: rotate(15deg);
        pointer-events: none;
        z-index: 1;
    }
    .binder-hero .hero-row { position: relative; z-index: 2; }
    .binder-hero-title { font-size: clamp(2.2rem, 5vw, 3.4rem); font-weight: 800; margin-bottom: .25rem; }
    .binder-hero-tagline { color: var(--brand-lime); font-weight: 700; font-size: 1.15rem; }
    .binder-hero-desc { color: var(--text-sidebar-muted); max-width: 640px; }
    .btn-binder-ghost {
        background-color: transparent;
        border-color: rgba(255, 255, 255, .35);
        color: #FFFFFF;
    }
    .btn-binder-ghost:hover {
        background-color: rgba(255, 255, 255, .12);
        border-color: rgba(255, 255, 255, .6);
        color: #FFFFFF;
    }
    .public-navbar {
        background-color: var(--brand-forest-dark);
        padding: 1rem 0;
    }
    .public-brand {
        display: inline-flex;
        align-items: center;
        gap: .6rem;
        color: #FFFFFF;
        font-size: 1.25rem;
        font-weight: 800;
        text-decoration: none;
    }
    .public-brand i { color: var(--brand-lime); }
    .public-nav-link {
        color: rgba(255, 255, 255, .78);
        font-size: .9rem;
        font-weight: 600;
        text-decoration: none;
        padding: .4rem .65rem;
        border-radius: var(--radius-lg);
        transition: all .2s ease;
    }
    .public-nav-link:hover {
        color: var(--brand-lime);
        background-color: rgba(255, 255, 255, .06);
    }
    body.public-body {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }
    .public-main {
        padding: 2rem 0 2.5rem;
        flex: 1 0 auto;
    }
    .public-footer { padding-bottom: 1.5rem; }
    .navbar-custom { grid-template-columns: 1fr auto !important; }
    .umkm-cover { height: 180px; width: 100%; object-fit: cover; display: block; }
    .umkm-cover-placeholder {
        height: 180px;
        background-color: var(--brand-forest-medium);
        color: var(--brand-lime);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .navbar-profile-initial,
    .sidebar-profile-initial,
    .table-user-initial {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        color: var(--brand-lime);
        background-color: var(--brand-forest-medium);
    }
    .form-select-custom.is-invalid-custom { border-color: var(--sys-red) !important; }
    .form-control-custom.is-invalid,
    .login-input.is-invalid { border-color: var(--sys-red) !important; }
    .input-group-custom.is-invalid-custom { border-color: var(--sys-red) !important; }
    .binder-select-sm { padding-top: .35rem; padding-bottom: .35rem; width: auto; }
    .binder-role-option {
        display: flex;
        align-items: center;
        gap: .5rem;
        padding: .75rem 1rem;
        border: 1px solid var(--border-light);
        border-radius: var(--radius-lg);
        cursor: pointer;
        font-weight: 600;
        font-size: .85rem;
        color: var(--text-main);
        background-color: var(--bs-body-bg);
        transition: all .2s ease;
    }
    .binder-role-option:has(input:checked) {
        border-color: var(--brand-forest-medium);
        background-color: #FFFFFF;
        box-shadow: 0 0 0 3px rgba(7, 47, 31, .08);
    }
    .binder-empty {
        text-align: center;
        padding: 2.5rem 1rem;
        color: var(--text-muted-green);
    }
    .binder-empty i { font-size: 2.75rem; opacity: .35; display: block; margin-bottom: .5rem; }
    .navbar-search-wrapper { border: 0; padding: 0; }
    .dropdown-item-button {
        background: none;
        border: 0;
        width: 100%;
        text-align: left;
    }
    @media (max-width: 991.98px) {
        .page-title { font-size: 1.4rem; }
        .binder-hero { padding: 1.75rem; }
    }
    @media (max-width: 575.98px) {
        .public-navbar { padding: .75rem 0; }
        .public-navbar .container { gap: .5rem .75rem !important; }
        .public-brand { font-size: 1.1rem; }
        .public-nav-link { padding: .3rem .45rem; }
        .public-main { padding: 1.25rem 0 2rem; }
        .binder-hero { padding: 1.35rem; }
    }
    @media print {
        .sidebar-wrapper, .navbar-custom, .footer-custom, .no-print, .sidebar-overlay { display: none !important; }
        .main-wrapper { margin-left: 0 !important; padding: 0 !important; }
        body { background: #FFFFFF !important; }
        .table-card-custom, .card { box-shadow: none !important; border: 1px solid #CCCCCC !important; }
        .table-custom th { background-color: #EEEEEE !important; color: #000000 !important; }
        a { text-decoration: none !important; color: #000000 !important; }
    }
</style>
@stack('styles')
