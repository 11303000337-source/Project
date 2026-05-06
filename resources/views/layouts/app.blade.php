<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Thrifting in Bhutan' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --brand-primary: #3d2c22; /* Dark Espresso */
            --brand-secondary: #bba690; /* Taupe Latte */
            --brand-accent: #2a1a12;  /* Darker Espresso */
            --surface: #f6efe4;       /* Creamy Off-White */
            --body-bg: #efe3d7;       /* Soft Beige */
            --accent-soft: #f1e5d8;    /* Light Warm Accent */
            --card-shadow: 0 12px 30px rgba(57, 42, 35, 0.12); /* Espresso shadow */
            --border-light: #d7c8b9;
            --text-main: #3a281f;     /* Rich Brown */
            --text-muted: #7a6857;    /* Muted Brown */
        }
        body {
            background: var(--body-bg);
            color: var(--text-main);
            font-family: 'Outfit', 'Inter', system-ui, -apple-system, sans-serif; /* Clean modern font */
            -webkit-font-smoothing: antialiased;
        }
        .navbar-brand {
            font-weight: 800;
            letter-spacing: -0.5px;
            font-size: 1.75rem;
            color: var(--surface);
        }
        .brand-mark {
            color: var(--brand-secondary);
            margin-right: 8px;
            font-size: 1.5rem;
        }
        .brand-logo {
            width: 52px;
            height: 52px;
            object-fit: contain;
            margin-right: 12px;
            filter: grayscale(0.5) contrast(1.2); /* Helps blend with theme */
        }
        .navbar-clean {
            background: var(--brand-primary);
            border-bottom: 1px solid var(--brand-accent);
            box-shadow: 0 2px 10px rgba(57, 42, 35, 0.05);
        }
        .nav-link {
            color: var(--surface);
            font-weight: 600;
        }
        .nav-link:hover {
            color: var(--brand-accent);
        }
        .icon-btn {
            width: 42px;
            height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            border: 1px solid var(--border-light);
            background: var(--surface);
            color: var(--text-main);
            text-decoration: none;
        }
        .icon-btn:hover {
            background: rgba(46, 125, 50, 0.1); /* transparent accent */
            color: var(--brand-primary);
            border-color: var(--brand-primary);
        }
        .nav-search-wrap {
            position: fixed;
            top: 86px;
            right: 22px;
            width: min(540px, calc(100vw - 32px));
            z-index: 1055;
            opacity: 0;
            transform: translateY(-8px);
            pointer-events: none;
            transition: opacity 0.2s ease, transform 0.2s ease;
        }
        .nav-search-wrap.open {
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
        }
        .nav-search-form {
            margin: 0;
            background: transparent;
        }
        .nav-search-input {
            height: 52px;
            border-radius: 8px 0 0 8px;
            border-right: 0;
            font-size: 1.05rem;
        }
        .nav-search-btn,
        .nav-search-clear {
            height: 52px;
            min-width: 52px;
            border: 1px solid #d8deea;
            border-left: 0;
            background: var(--surface);
            color: #1f2a44;
        }
        .nav-search-btn {
            border-radius: 0 8px 8px 0;
        }
        .nav-search-clear {
            border-radius: 0;
        }
        .nav-search-btn:hover,
        .nav-search-clear:hover {
            color: var(--brand-primary);
        }
        .nav-search-input,
        .nav-search-btn,
        .nav-search-clear {
            box-shadow: 0 8px 22px rgba(15, 31, 58, 0.15);
        }
        .card {
            border: 0;
            box-shadow: var(--card-shadow);
            border-radius: 14px;
        }
        .full-bleed {
            width: 100vw;
            margin-left: calc(50% - 50vw);
            margin-right: calc(50% - 50vw);
        }
        /* Prevent horizontal scrollbar caused by full-bleed sections and 100vw calculations */
        html, body {
            overflow-x: hidden;
        }

        /* Centered inner container used by full-bleed sections */
        .inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 48px;
        }

        /* Top promo strip (left text, right links) */
        .top-promo {
            background: var(--brand-primary);
            color: var(--surface);
            font-weight: 600;
            font-size: 0.9rem;
        }
        .top-promo .top-promo-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 6px 12px;
        }
        .top-promo .promo-left { text-align: left; color: var(--surface); }
        .top-promo .promo-right { display:flex; align-items:center; gap:14px; }
        .top-promo .promo-link { color: var(--surface); text-decoration: none; font-weight:600; opacity:0.95; }
        .top-promo .promo-link + .promo-link::before {
            content: "|";
            color: rgba(255,255,255,0.45);
            margin: 0 8px;
            font-weight: 600;
        }
        .site-shell {
            width: min(1460px, calc(100% - 48px));
            margin: 0 auto;
        }
        .store-header {
            background: var(--accent-soft);
            border-bottom: 1px solid var(--border-light);
            padding: 10px 0;
            position: sticky;
            top: 0;
            z-index: 990;
        }
        .store-header-row {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .store-brand {
            min-width: 210px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: #8f683f;
        }
        .store-brand-logo {
            width: 96px;
            height: 56px;
            object-fit: contain;
            border-radius: 12px;
        }
        .store-brand-name {
            font-size: 2.25rem;
            line-height: 1;
            font-weight: 800;
        }
        .store-search {
            flex: 1;
            max-width: 760px;
            min-width: 280px;
            display: flex;
            border: 1px solid var(--border-light);
            border-radius: 10px;
            overflow: hidden;
            background: var(--surface);
        }
        .store-search input {
            border: 0;
            outline: none;
            background: transparent;
            flex: 1;
            padding: 11px 14px;
            font-size: 1rem;
            color: #3f2a20;
        }
        .store-search button {
            border: 0;
            width: 50px;
            background: #4b2d23;
            color: #fff;
            font-size: 1.1rem;
        }
        .store-actions {
            min-width: 150px;
            display: inline-flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
            color: #3f2a20;
        }
        .store-account {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: inherit;
            text-decoration: none;
            background: transparent;
            border: 0;
            padding: 0;
            line-height: 1;
        }
        .store-account i {
            color: #c58d53;
            font-size: 1.32rem;
        }
        .store-account-toggle {
            width: 38px;
            height: 38px;
            border: 1px solid var(--border-light);
            border-radius: 10px;
            justify-content: center;
            background: var(--surface);
            color: var(--text-main);
        }
        .store-account-toggle:hover,
        .store-account-toggle:focus,
        .store-account-toggle.show {
            border-color: var(--brand-secondary);
            background: var(--surface);
            color: var(--text-main);
            box-shadow: none;
        }
        .store-account-toggle i {
            color: #c58d53;
            font-size: 1.15rem;
        }
        .store-account-initial {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: var(--surface);
            color: var(--brand-secondary);
            font-size: 0.9rem;
            font-weight: 800;
            text-transform: uppercase;
            line-height: 1;
        }
        .store-account-menu {
            margin-top: 10px;
            min-width: 180px;
            border: 1px solid #eadfd6;
            border-radius: 10px;
            box-shadow: 0 14px 28px rgba(34, 19, 11, 0.12);
            padding: 8px;
            z-index: 1500;
        }
        .store-account-menu .dropdown-item {
            border-radius: 8px;
            font-weight: 600;
            color: #3f2a20;
            padding: 9px 10px;
        }
        .store-account-menu .dropdown-item:hover,
        .store-account-menu .dropdown-item:focus {
            background: var(--accent-soft);
            color: var(--text-main);
        }
        .store-account-menu .dropdown-item i {
            width: 18px;
            margin-right: 8px;
            color: #9d6b3f;
        }
        .header-confirm-modal {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.55);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            z-index: 100000;
        }
        .header-confirm-modal.show {
            display: flex;
        }
        .header-confirm-card {
            background: var(--surface);
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 12px 32px rgba(0,0,0,0.22);
            max-width: 380px;
            width: 100%;
            text-align: center;
        }
        .header-confirm-card h5 {
            margin-bottom: 14px;
            color: #3f2a20;
            font-weight: 700;
        }
        .header-confirm-actions {
            display: flex;
            justify-content: center;
            gap: 10px;
        }
        .header-confirm-actions .btn {
            min-width: 94px;
        }
        .store-icon-link {
            width: 38px;
            height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: inherit;
            text-decoration: none;
            position: relative;
        }
        .store-icon-link i {
            color: #3f2a20;
            font-size: 1.5rem;
        }
        .store-count {
            position: absolute;
            top: -7px;
            right: -8px;
            width: 17px;
            height: 17px;
            border-radius: 50%;
            background: #3f2a20;
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.62rem;
            font-weight: 700;
        }
        .store-cart {
            display: inline-flex;
            align-items: center;
            gap: 0;
            color: inherit;
            text-decoration: none;
        }
        .store-nav {
            background: var(--accent-soft);
            border-top: 1px solid var(--border-light);
            border-bottom: 1px solid var(--border-light);
        }
        .store-nav-row {
            min-height: 56px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }
        .store-nav-toggle {
            display: none;
            border: 1px solid var(--border-light);
            background: var(--surface);
            color: var(--text-main);
            border-radius: 8px;
            width: 42px;
            height: 42px;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }
        .mobile-nav-overlay {
            display: none;
        }
        body.mobile-nav-open {
            overflow: hidden;
        }
        .store-nav-left {
            display: flex;
            align-items: center;
            gap: 0;
            flex-wrap: wrap;
        }
        .store-home,
        .store-nav-link {
            text-decoration: none;
            color: #34241d;
            font-size: 0.97rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 14px 18px;
        }
        .store-home {
            border-right: 1px solid #e8ddd4;
            padding-right: 24px;
            margin-right: 10px;
        }
        .store-nav-link:hover,
        .store-home:hover {
            color: #8f683f;
        }
        .store-nav-dropdown .store-nav-link {
            border: 0;
            background: transparent;
        }
        .store-nav-dropdown .store-nav-link::after {
            margin-left: 8px;
            vertical-align: 0.12em;
        }
        .store-categories-menu {
            min-width: 230px;
            border: 1px solid var(--border-light);
            border-radius: 10px;
            box-shadow: 0 14px 28px rgba(34, 19, 11, 0.14);
            padding: 8px;
            z-index: 1200;
        }
        .store-categories-menu .dropdown-item {
            color: #34241d;
            font-weight: 600;
            border-radius: 8px;
            padding: 9px 10px;
            white-space: normal;
        }
        .store-categories-menu .dropdown-item:hover,
        .store-categories-menu .dropdown-item:focus {
            background: var(--accent-soft);
            color: var(--brand-secondary);
        }
        .sell-item-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #fff;
            text-decoration: none;
            border: 0;
            border-radius: 8px;
            padding: 10px 22px;
            font-size: 1.02rem;
            font-weight: 700;
            background: linear-gradient(180deg, #e9954f 0%, #d97a27 100%);
            box-shadow: inset 0 1px 0 rgba(255,255,255,0.3);
        }
        .sell-item-btn:hover {
            color: #fff;
            opacity: 0.94;
        }
        @media (max-width: 575.98px) {
            .top-promo .top-promo-inner { flex-direction: column; align-items: center; gap:6px; }
        }
        @media (max-width: 991.98px) {
            .site-shell {
                width: calc(100% - 24px);
            }
            .store-header-row {
                flex-wrap: wrap;
                justify-content: center;
            }
            .store-brand-name {
                font-size: 1.9rem;
            }
            .store-search {
                order: 3;
                width: 100%;
                max-width: none;
            }
            .store-actions {
                min-width: auto;
            }
            .store-nav-row {
                flex-direction: column;
                align-items: stretch;
                padding: 8px 0;
            }
            .store-nav-left {
                justify-content: center;
            }
            .store-home {
                border-right: 0;
                margin-right: 0;
                padding-right: 18px;
            }
            .sell-item-btn {
                align-self: center;
                margin-bottom: 8px;
            }
        }
        @media (max-width: 767.98px) {
            .top-promo .promo-left {
                font-size: 0.8rem;
                text-align: center;
            }
            .top-promo .promo-right {
                gap: 10px;
            }
            .site-shell {
                width: calc(100% - 16px);
            }
            .store-header {
                padding: 8px 0;
            }
            .store-header-row {
                display: grid;
                grid-template-columns: auto minmax(0, 1fr) auto;
                align-items: center;
                gap: 10px;
            }
            .store-brand {
                min-width: 0;
                gap: 8px;
                grid-column: 1 / 3;
            }
            .store-brand-logo {
                width: 68px;
                height: 42px;
            }
            .store-brand-name {
                font-size: 1.7rem;
            }
            .store-actions {
                min-width: 0;
                gap: 6px;
                flex-wrap: nowrap;
                justify-content: flex-end;
                grid-column: 3;
                grid-row: 1;
            }
            .store-account {
                gap: 0;
            }
            .store-account-toggle {
                width: 34px;
                height: 34px;
            }
            .store-cart {
                gap: 0;
            }
            .store-search {
                width: 100%;
                min-width: 0;
                grid-column: 2 / 4;
                grid-row: 2;
            }
            .store-nav-row {
                display: flex;
                align-items: center;
                justify-content: flex-start;
                gap: 10px;
                padding: 10px 0;
            }
            .store-nav-toggle {
                display: inline-flex;
                grid-column: 1;
                grid-row: 2;
            }
            .store-nav-left {
                display: none;
            }
            .sell-item-btn {
                display: none;
            }
            .store-nav {
                display: none;
            }
            .mobile-nav-overlay {
                position: fixed;
                top: 0;
                left: 0;
                bottom: 0;
                width: min(88vw, 360px);
                z-index: 1400;
                background: var(--brand-primary);
                display: flex;
                flex-direction: column;
                transform: translateX(-100%);
                transition: transform 0.25s ease;
                box-shadow: 14px 0 36px rgba(0,0,0,0.28);
            }
            .mobile-nav-overlay.open {
                transform: translateX(0);
            }
            .mobile-nav-head {
                min-height: 62px;
                background: var(--accent-soft);
                border-bottom: 1px solid var(--border-light);
                display: flex;
                align-items: center;
                justify-content: center;
                position: relative;
                padding: 8px 56px 8px 16px;
            }
            .mobile-nav-brand {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                color: #8f683f;
                text-decoration: none;
            }
            .mobile-nav-brand img {
                width: 68px;
                height: 42px;
                object-fit: contain;
            }
            .mobile-nav-brand span {
                font-size: 1.95rem;
                line-height: 1;
                font-weight: 800;
            }
            .mobile-nav-close {
                position: absolute;
                right: 10px;
                top: 50%;
                transform: translateY(-50%);
                border: 0;
                background: transparent;
                color: #241712;
                width: 40px;
                height: 40px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 1.3rem;
            }
            .mobile-nav-menu {
                padding: 14px 18px 22px;
                overflow-y: auto;
            }
            .mobile-nav-item {
                display: flex;
                align-items: center;
                justify-content: space-between;
                text-decoration: none;
                color: var(--surface);
                text-transform: uppercase;
                letter-spacing: 0.35px;
                font-size: 1.05rem;
                font-weight: 800;
                padding: 13px 0;
                border-bottom: 1px solid rgba(255,255,255,0.08);
            }
            .mobile-nav-item i {
                font-size: 0.95rem;
                color: rgba(243,239,230,0.95);
            }
            .mobile-nav-item:hover {
                color: #ffffff;
            }
        }
        @media (max-width: 575.98px) {
            .store-brand-name {
                font-size: 1.45rem;
            }
            .store-icon-link {
                width: 34px;
                height: 34px;
            }
            .store-icon-link i {
                font-size: 1.3rem;
            }
            .store-account-toggle i {
                font-size: 1.05rem;
            }
            .store-account-initial {
                width: 22px;
                height: 22px;
                font-size: 0.82rem;
            }
            .store-cart {
                font-size: 0.9rem;
            }
            .mobile-nav-brand span {
                font-size: 1.65rem;
            }
            .mobile-nav-item {
                font-size: 0.98rem;
            }
        }

        /* Footer styles to match the provided reference image */
        footer {
            background: #5a2f21;
            color: var(--surface);
            padding-top: 64px;
            padding-bottom: 28px;
        }

        footer .inner { padding-top: 0; padding-bottom: 0; }

        footer a { color: rgba(255,255,255,0.95); }
        footer h6 { font-weight: 700; color: var(--surface); margin-bottom: 12px; }
        footer p { color: rgba(255,255,255,0.9); }

        footer .subscribe-row { display: flex; gap: 12px; align-items: center; margin-top: 12px; }
        footer input[type="email"] {
            width: 100%;
            padding: 12px 18px;
            border-radius: 28px;
            border: 1px solid #ffffff;
            background: rgba(255,255,255,0.03);
            color: #ffffff;
            outline: none;
        }
        /* stacked subscribe layout: input above button */
        .footer-subscribe {
            display: flex;
            flex-direction: column;
            gap: 10px;
            max-width: 480px;
        }
        .footer-subscribe input[type="email"] {
            background: transparent;
            border: 1px solid #ffffff;
            padding: 12px 16px;
            color: #ffffff;
        }
        .footer-subscribe input[type="email"]::placeholder {
            color: rgba(255,255,255,0.75);
        }
        .footer-subscribe .subscribe-btn {
            align-self: flex-start;
            padding: 10px 22px;
            border-radius: 28px;
            background: #ffffff;
            color: #5a2f21;
            font-weight: 800;
            box-shadow: 0 6px 18px rgba(59,31,24,0.08);
        }
        footer .subscribe-btn {
            border-radius: 28px;
            padding: 10px 20px;
            background: #ffffff;
            color: #5a2f21;
            border: 0;
            font-weight: 700;
            box-shadow: none;
        }

        footer ul { list-style: none; padding: 0; margin: 0; }
        footer ul li { margin-bottom: 10px; }

        footer .bottom-row {
            border-top: 1px solid rgba(255,255,255,0.06);
            padding-top: 18px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            text-align: center;
        }
        footer .social-links a { display:inline-flex; width:40px; height:40px; align-items:center; justify-content:center; background: rgba(255,255,255,0.06); color:var(--surface); border-radius:50%; margin-right:8px; text-decoration:none; }

        @media (max-width: 767.98px) {
            .inner { padding: 0 20px; }
            footer .subscribe-row { flex-direction: column; align-items: stretch; }
            footer .social-links { order: 2; width: 100%; display:flex; justify-content:flex-start; margin-top:12px; }
        }
        /* additional footer layout helpers */
        .footer-pill {
            border: 1px dashed rgba(255,255,255,0.12);
            padding: 14px 18px;
            border-radius: 12px;
            display: inline-flex;
            gap: 10px;
            align-items: center;
            color: rgba(255,255,255,0.95);
            background: rgba(0,0,0,0.03);
        }
        footer .footer-grid {
            display: grid;
            /* make left branding column fixed and allow spacing before main pages */
            grid-template-columns: 320px 1fr 1fr 320px;
            gap: 28px;
            align-items: start;
            margin-bottom: 22px;
        }
        /* move Main Pages slightly to the right (adds space between branding and links) */
        footer .footer-grid > div:nth-child(2) { padding-left: 28px; }
        @media (max-width: 991.98px) {
            footer .footer-grid { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 575.98px) {
            footer .footer-grid { grid-template-columns: 1fr; }
        }
        /* See-all outlined pill used in testimonials */
        .see-all-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 22px;
            border-radius: 28px;
            background: var(--surface);
            color: var(--brand-primary);
            border: 1px solid rgba(57,42,35,0.25);
            text-decoration: none;
            font-weight: 700;
            white-space: nowrap;
        }
        .see-all-btn i { color: var(--brand-primary); }
        .see-all-btn:hover {
            box-shadow: 0 6px 18px rgba(57,42,35,0.08);
            transform: translateY(-2px);
        }
       
        .section-title {
            font-size: 2.25rem;
            font-weight: 800;
            color: var(--brand-primary);
        }
        /* Seasonal collection cards */
        .seasonal-section { padding: 48px 0; }
        .seasonal-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 28px; align-items: stretch; }
        .seasonal-card {
            position: relative;
            border-radius: 18px;
            overflow: hidden;
            min-height: 320px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #efe6dc;
        }
        .seasonal-card img { width:100%; height:100%; object-fit: cover; display:block; }
        .seasonal-card .seasonal-btn {
            position: absolute;
            bottom: 28px;
            left: 50%;
            transform: translateX(-50%);
            background: #ffffff;
            color: #5a2f21;
            border-radius: 28px;
            padding: 10px 22px;
            font-weight: 800;
            box-shadow: 0 8px 20px rgba(59,31,24,0.12);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        @media (max-width: 991.98px) {
            .seasonal-grid { grid-template-columns: 1fr; }
            .seasonal-card { min-height: 260px; }
        }
        /* Featured products */
        .featured-section { padding: 48px 0; }
        .featured-header { display:flex; align-items:flex-start; justify-content:space-between; gap:20px; margin-bottom:18px; }
        .featured-grid { display:grid; grid-template-columns: repeat(4, 1fr); gap:22px; }
        .featured-card { background: var(--surface); border-radius: 14px; overflow: hidden; box-shadow: 0 6px 18px rgba(15,31,58,0.04); display:flex; align-items:center; justify-content:center; min-height:200px; }
        .featured-card img { width:100%; height:100%; object-fit:cover; display:block; }
        @media (max-width: 767.98px) {
            .featured-header {
                flex-wrap: wrap;
                align-items: flex-start;
                gap: 10px;
            }
            .featured-header > div:first-child {
                flex: 1 1 220px;
                min-width: 0;
            }
            .featured-header .see-all-btn {
                margin-left: auto;
                align-self: flex-start;
                flex-shrink: 0;
                padding: 8px 16px;
                border-radius: 22px;
                font-size: 0.95rem;
            }
        }
        @media (max-width: 991.98px) {
            .featured-grid { grid-template-columns: repeat(2,1fr); }
        }
        @media (max-width: 575.98px) {
            .featured-grid { grid-template-columns: 1fr; }
        }
        .accent-chip {
            position: relative;
            display: inline-block;
            background: var(--brand-accent);
            color: var(--surface);
            font-weight: 700;
            padding: 0.45rem 1.15rem;
            margin: 0 16px;
            border-radius: 0;
            line-height: 1;
        }
        .accent-chip::before,
        .accent-chip::after {
            content: "";
            position: absolute;
            top: 0;
            width: 0;
            height: 0;
            border-top: 18px solid transparent;
            border-bottom: 18px solid transparent;
        }
        .accent-chip::before {
            left: -16px;
            border-right: 16px solid var(--brand-accent);
        }
        .accent-chip::after {
            right: -16px;
            border-left: 16px solid var(--brand-accent);
        }
        
        .item-image { height: 220px; object-fit: cover; width: 100%; }
        .small-muted { font-size: 0.9rem; color: #7A5B5B; }
        .btn-primary {
            background-color: var(--brand-primary) !important;
            border-color: var(--brand-secondary) !important;
            color: var(--surface) !important;
            font-weight: 700;
        }
        .btn-primary:hover, .btn-primary:focus, .btn-primary:active {
            background-color: var(--brand-secondary) !important;
            border-color: var(--brand-secondary) !important;
            color: var(--surface) !important;
        }
        .btn-outline-primary {
            color: var(--brand-primary) !important;
            border-color: var(--brand-primary) !important;
            background-color: transparent !important;
        }
        .btn-outline-primary:hover, .btn-outline-primary:focus, .btn-outline-primary:active {
            background-color: var(--brand-primary) !important;
            border-color: var(--brand-primary) !important;
            color: var(--surface) !important;
        }
        .btn-light {
            background-color: var(--surface) !important;
            color: var(--text-main) !important;
            border: 1px solid var(--border-light) !important;
            box-shadow: 0 2px 10px rgba(57, 42, 35, 0.08) !important;
        }
        .btn-light:hover, .btn-light:focus, .btn-light:active {
            background-color: var(--brand-secondary) !important;
            color: var(--surface) !important;
            border-color: var(--brand-secondary) !important;
        }
        .item-button-group {
            display: flex;
            gap: 10px;
            margin-top: auto;
            align-items: center;
            justify-content: flex-start;
            width: 100%;
        }
        .item-button-group .btn {
            padding: 0.6rem 1.2rem;
            font-size: 0.9rem;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            text-decoration: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            white-space: nowrap;
        }
        .item-button-group .btn-primary {
            background-color: var(--brand-primary) !important;
            color: var(--surface) !important;
            font-weight: 800;
            min-width: 110px;
            box-shadow: 0 2px 8px rgba(66, 41, 41, 0.25) !important;
            border-color: var(--brand-secondary) !important;
        }
        .item-button-group .btn-primary:hover {
            background-color: var(--brand-secondary) !important;
            color: var(--surface) !important;
            box-shadow: 0 4px 12px rgba(66, 41, 41, 0.35) !important;
            transform: translateY(-2px);
            border-color: var(--brand-secondary) !important;
        }
        .item-button-group form {
            flex: 1;
            margin: 0;
        }
        .item-button-group .btn-outline-primary {
            color: var(--brand-primary) !important;
            border: 1px solid var(--border-light) !important;
            background-color: var(--surface) !important;
            width: 100%;
        }
        .item-button-group .btn-outline-primary:hover {
            background-color: var(--brand-primary) !important;
            border-color: var(--brand-primary) !important;
            color: var(--surface) !important;
        }
        .items-ribbon-wrap {
            text-align: center;
            margin-bottom: 1.25rem;
        }
        .thrift-item-card {
            position: relative;
            border: 1px solid #d9dce6;
            border-radius: 10px;
            background: #f5f7fb;
            box-shadow: 0 8px 20px rgba(10, 28, 67, 0.08);
            transition: border-color 0.2s ease, transform 0.1s ease;
            display: flex;
            flex-direction: column;
            height: 100%;
        }
        .thrift-item-card:hover {
            border-color: #a9b7cd;
            transform: translateY(-4px);
        }
        .thrift-item-image-wrap {
            position: relative;
            height: 220px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 18px;
            border-bottom: 1px solid #dfe4ed;
            background: #dbe2ee;
            overflow: hidden;
        }
        .wishlist-icon {
            position: absolute;
            top: 10px;
            right: 10px;
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(255,255,255,0.95);
            border: 1px solid rgba(160, 171, 192, 0.35);
            color: #d6336c;
            box-shadow: 0 3px 8px rgba(15, 31, 58, 0.12);
            transition: background-color 0.2s ease, color 0.2s ease, border-color 0.2s ease;
        }
        .wishlist-icon.active {
            background: #ffe9ef;
            border-color: #d6336c;
            color: #d6336c;
        }
        .wishlist-icon.active i {
            color: #d6336c;
        }
        .thrift-item-image {
            max-height: 160px;
            max-width: 100%;
            object-fit: contain;
        }
        .rating-stars {
            color: var(--brand-accent);
            letter-spacing: 2px;
            font-size: 0.95rem;
        }
        .categories-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 18px;
        }
        .categories-carousel {
            position: relative;
            max-width: 1120px;
            margin: 0 auto;
            padding: 0 56px;
        }
        .categories-viewport {
            overflow: hidden;
            width: 100%;
        }
        .categories-carousel {
            position: relative;
            max-width: 100%;
            margin: 0 auto;
            padding: 0 56px;
        }
        .categories-viewport {
            overflow: hidden;
            width: calc(148px * 6 + 18px * 5); /* 978px */
            max-width: 100%;
            margin: 0 auto;
        }
        .categories-track {
            display: flex;
            gap: 18px;
            width: max-content;
            transition: transform 0.35s ease;
            will-change: transform;
        }
        .category-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 42px;
            height: 42px;
            border-radius: 50%;
            border: 1px solid #d8deea;
            background: var(--surface);
            color: #1f2a44;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(15, 31, 58, 0.12);
            z-index: 2;
        }
        .category-arrow:hover {
            border-color: var(--brand-accent);
            color: var(--brand-accent);
        }
        .category-arrow.prev { left: 0; }
        .category-arrow.next { right: 0; }
        .category-arrow:disabled {
            opacity: 0.35;
            cursor: not-allowed;
        }
        .category-circle-link {
            width: 148px;
            text-decoration: none;
            text-align: center;
            color: #1f2a44;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
        }
        /* New card-style categories (rounded rectangle with overlay label) */
        .category-card-link { width: 240px; display:block; text-decoration:none; color: inherit; }
        .category-card {
            position: relative;
            width: 100%;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 8px 24px rgba(57, 42, 35, 0.06);
            transition: transform 0.18s ease, box-shadow 0.18s ease;
            background: var(--surface);
        }
        .category-card:hover { transform: translateY(-6px); box-shadow: 0 14px 36px rgba(57,42,35,0.10); }
        .category-card img { width: 100%; height: 130px; object-fit: cover; display:block; }
        /* Pill label shown over category images */
        .category-card .category-pill {
            position: absolute;
            left: 50%;
            bottom: 14px;
            transform: translateX(-50%);
            background: rgba(255,255,255,0.95);
            color: var(--brand-primary);
            padding: 8px 16px;
            min-width: 110px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 999px;
            font-weight: 800;
            box-shadow: 0 6px 18px rgba(57,42,35,0.06);
            white-space: nowrap;
            font-size: 0.95rem;
            text-align: center;
            cursor: pointer;
            transition: transform 0.12s ease, background 0.12s ease, color 0.12s ease;
        }
        .category-card .category-pill:hover {
            transform: translateX(-50%) translateY(-3px);
            background: var(--brand-secondary);
            color: var(--surface);
        }
        .category-card-name { margin-top: 10px; font-weight:700; color: #1f2a44; text-align:center; }
        /* Hide the caption below category images (we keep the pill over the image) */
        .category-card-name { display: none; }
        .category-circle-link.category-active .category-circle {
            border-color: var(--brand-accent);
            box-shadow: 0 4px 16px rgba(15, 31, 58, 0.08);
            transform: translateY(-3px);
        }
        .reviews-carousel {
            position: relative;
            max-width: 1240px;
            margin: 0 auto;
            padding: 0 56px;
        }
        .reviews-viewport {
            overflow: hidden;
            width: 100%;
        }
        .reviews-track {
            display: flex;
            gap: 18px;
            width: max-content;
            transition: transform 0.35s ease;
            will-change: transform;
        }
        .review-arrow {
            display: none !important;
        }
        .review-card {
            width: 360px;
            background: var(--surface);
            border: 2px solid #e8ebf1;
            border-radius: 6px;
            box-shadow: 0 3px 10px rgba(15, 31, 58, 0.06);
            padding: 2rem 1.5rem;
            text-align: center;
            flex-shrink: 0;
            transition: border-color 0.2s ease, transform 0.2s ease;
        }
        .review-card:hover {
            border-color: #1a2748;
            transform: translateY(-2px);
        }
        .review-avatar {
            width: 86px;
            height: 86px;
            border-radius: 50%;
            object-fit: cover;
            margin: 0 auto 1.1rem;
        }
        .review-text {
            color: #5f6880;
            font-size: 0.98rem;
            line-height: 1.55;
            min-height: 120px;
            margin-bottom: 0.9rem;
        }
        .review-name {
            font-size: 2rem;
            font-weight: 700;
            color: #121e3d;
            margin-bottom: 0.25rem;
        }
        
        
        @media (max-width: 767.98px) {
            .nav-search-wrap {
                top: 76px;
                right: 8px;
                width: calc(100vw - 16px);
            }
            .categories-carousel {
                padding: 0 42px;
            }
            .category-arrow {
                width: 34px;
                height: 34px;
            }
            .category-circle-link,
            .category-circle {
                width: 126px;
                height: 126px;
            }
            .reviews-carousel {
                padding: 0 42px;
            }
            .review-arrow {
                width: 34px;
                height: 34px;
            }
            .review-card {
                width: 280px;
            }
            .review-name {
                font-size: 1.7rem;
            }
        }

        /* Promo banner dots removed */

        /* (layout center/search/sidebar toggle styles removed) */
    </style>
    
</head>
<body>
<!-- Top promo bar -->
<div class="top-promo">
    <div class="site-shell top-promo-inner">
        <div class="promo-left">Free Delivery On Orders Over Nu. 2500</div>
        <div class="promo-right">
            <a href="{{ route('help') }}" class="promo-link">Help</a>
            <a href="#" class="promo-link" data-bs-toggle="modal" data-bs-target="#trackOrderModal">Track Order</a>
        </div>
    </div>
</div>

<!-- Main Header -->
<header class="store-header">
    <div class="site-shell">
        <div class="store-header-row">
            <a href="{{ route('home') }}" class="store-brand">
                @if(file_exists(public_path('images/logo.png')))
                    <img src="{{ asset('images/logo.png') }}" alt="Thrifting logo" class="store-brand-logo">
                @else
                    <i class="bi bi-handbag-fill" style="font-size: 1.5rem; color: #c58d53;"></i>
                @endif
                <span class="store-brand-name">Thrifting</span>
            </a>

            <button class="store-nav-toggle" id="storeNavToggle" type="button" aria-label="Toggle navigation" aria-expanded="false" aria-controls="mobileNavOverlay">
                <i class="bi bi-list"></i>
            </button>

            <form class="store-search" action="{{ route('home') }}" method="GET">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Search for items, brands, and more...">
                <button type="submit" aria-label="Search"><i class="bi bi-search"></i></button>
            </form>

            <div class="store-actions">
                @if(session('auth_id'))
                    @php
                        $authRole = session('auth_role');
                        $profileRoute = match ($authRole) {
                            'seller' => 'seller.settings',
                            'admin' => 'admin.dashboard',
                            'delivery_staff' => 'delivery.dashboard',
                            'customer' => 'customer.profile',
                            default => 'home',
                        };
                        $ordersRoute = match ($authRole) {
                            'seller' => 'seller.orders',
                            'admin' => 'admin.orders',
                            'delivery_staff' => 'delivery.routes',
                            default => 'orders.my',
                        };
                        $userInitial = strtoupper(substr(trim((string) session('auth_name', 'U')), 0, 1));
                    @endphp
                    <div class="dropdown">
                        <button class="store-account store-account-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Account menu">
                            <span class="store-account-initial">{{ $userInitial }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end store-account-menu">
                            <li>
                                <a class="dropdown-item" href="{{ route($profileRoute) }}">
                                    <i class="bi bi-person"></i>Profile
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route($ordersRoute) }}">
                                    <i class="bi bi-bag"></i>Orders
                                </a>
                            </li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li>
                                <form id="logout-form-header" action="{{ route('auth.logout') }}" method="POST" class="m-0">
                                    @csrf
                                    <button type="button" class="dropdown-item" onclick="confirmLogoutHeader()">
                                        <i class="bi bi-box-arrow-right"></i>Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a href="{{ route('auth.login') }}" class="store-account" aria-label="Login">
                        <i class="bi bi-person-circle"></i>
                    </a>
                @endif

                <a href="{{ route('wishlist') }}" class="store-icon-link" aria-label="Wishlist">
                    <i class="bi bi-heart"></i>
                    <span id="wishlist-count" class="store-count">0</span>
                </a>

                <a href="{{ session('auth_role') === 'customer' ? route('cart.index') : route('cart.guest') }}" class="store-cart" aria-label="Cart">
                    <span class="store-icon-link">
                        <i class="bi bi-bag"></i>
                        <span id="cart-count" class="store-count">0</span>
                    </span>
                </a>
            </div>
        </div>
    </div>
</header>

<!-- Navigation Menu -->
@php
    $menuCategories = collect($navCategories ?? []);
    if ($menuCategories->isEmpty() && isset($categories)) {
        $menuCategories = collect($categories)->filter(function ($category) {
            return !empty($category->slug);
        })->values();
    }
@endphp
<nav class="store-nav">
    <div class="site-shell">
        <div class="store-nav-row">
            <div class="store-nav-left" id="storeNavLinks">
                <a href="{{ route('home') }}" class="store-home">
                    <i class="bi bi-house-door"></i>
                    <span>Home</span>
                </a>
                <div class="dropdown store-nav-dropdown">
                    <button class="store-nav-link dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Categories
                    </button>
                    <ul class="dropdown-menu store-categories-menu">
                        @forelse($menuCategories as $navCategory)
                            <li>
                                <a href="{{ route('categories.show', ['slug' => $navCategory->slug]) }}" class="dropdown-item">
                                    {{ $navCategory->name }}
                                </a>
                            </li>
                        @empty
                            <li><span class="dropdown-item text-muted">No categories available</span></li>
                        @endforelse
                    </ul>
                </div>
                <a href="#latest-products" class="store-nav-link">New Arrivals</a>
                <a href="{{ route('about') }}" class="store-nav-link">About Us</a>
                <a href="{{ route('contact') }}" class="store-nav-link">Contact Us</a>
            </div>

            <a href="{{ session('auth_role') === 'seller' ? route('seller.dashboard') : route('auth.login', ['role' => 'seller']) }}" class="sell-item-btn">
                <span>Sell Item</span>
                <i class="bi bi-chevron-right"></i>
            </a>
        </div>
    </div>
</nav>

<aside class="mobile-nav-overlay" id="mobileNavOverlay" aria-hidden="true">
    <div class="mobile-nav-head">
        <a href="{{ route('home') }}" class="mobile-nav-brand">
            @if(file_exists(public_path('images/logo.png')))
                <img src="{{ asset('images/logo.png') }}" alt="Thrifting logo">
            @else
                <i class="bi bi-handbag-fill" style="font-size: 1.25rem; color: #c58d53;"></i>
            @endif
            <span>Thrifting</span>
        </a>
        <button class="mobile-nav-close" id="mobileNavClose" type="button" aria-label="Close navigation">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>
    <div class="mobile-nav-menu">
        <a href="{{ route('home') }}" class="mobile-nav-item"><span>Home</span><i class="bi bi-chevron-right"></i></a>
        @forelse($menuCategories as $navCategory)
            <a href="{{ route('categories.show', ['slug' => $navCategory->slug]) }}" class="mobile-nav-item"><span>{{ $navCategory->name }}</span><i class="bi bi-chevron-right"></i></a>
        @empty
            <a href="#" class="mobile-nav-item"><span>Categories</span><i class="bi bi-chevron-right"></i></a>
        @endforelse
        <a href="#latest-products" class="mobile-nav-item"><span>New Arrivals</span><i class="bi bi-chevron-right"></i></a>
        <a href="{{ route('about') }}" class="mobile-nav-item"><span>About Us</span><i class="bi bi-chevron-right"></i></a>
        <a href="{{ route('contact') }}" class="mobile-nav-item"><span>Contact Us</span><i class="bi bi-chevron-right"></i></a>
        <a href="{{ session('auth_role') === 'seller' ? route('seller.dashboard') : route('auth.login', ['role' => 'seller']) }}" class="mobile-nav-item"><span>Sell Item</span><i class="bi bi-chevron-right"></i></a>
    </div>
</aside>





<div class="site-shell py-4">
    @if(session('success') || session('error'))
        <div class="modal fade" id="centerFlashModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-body text-center p-4">
                                @if(session('success'))
                                    <div style="background:#e6f0fb; border-radius:10px; padding:18px 22px;">
                                        <div style="width:56px;height:56px;border-radius:50%;background:var(--surface);display:flex;align-items:center;justify-content:center;margin:0 auto 8px;box-shadow:0 6px 16px rgba(0,0,0,0.08);">
                                            @if(strpos(str_replace([' ', '-'], '', strtolower(session('success') ?? '')), 'logout') !== false)
                                                <i class="bi bi-box-arrow-right" style="color:#28a745;font-size:32px"></i>
                                            @else
                                                <i class="bi bi-check-circle-fill" style="color:#0d6efd;font-size:32px"></i>
                                            @endif
                                        </div>
                                        <div style="font-weight:600;">{{ session('success') }}</div>
                                    </div>
                        @elseif(session('error'))
                            <div class="p-3">
                                <h5 class="mb-2 text-danger">Error</h5>
                                <p class="mb-0 text-danger">{{ session('error') }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
                <script>
            <!-- flash modal will be invoked after Bootstrap JS loads to avoid race conditions -->
        </script>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</div>

<!-- Track Order Modal -->
<div class="modal fade" id="trackOrderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content tracking-modal">
            <div class="modal-header border-0">
                <h5 class="modal-title" id="trackOrderModalLabel">Guest Order Tracking</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="container">
                    <p class="text-center text-muted">To track your order, please enter the following information:</p>
                    <form action="/guest/track" method="get" class="row g-3 justify-content-center">
                        <div class="col-12 col-md-8">
                            <label class="form-label">Order Reference:</label>
                            <input type="text" name="order_ref" class="form-control" placeholder="e.g. QIIXJXNUI or QIIXJXNUI#1">
                        </div>
                        <div class="col-12 col-md-8">
                            <label class="form-label">Email:</label>
                            <input type="email" name="email" class="form-control" placeholder="you@example.com">
                        </div>
                        <div class="col-12 text-center">
                            <button type="submit" class="btn btn-primary" style="min-width:120px;">SEND</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@if(session('auth_id'))
<div id="logoutConfirmHeader" class="header-confirm-modal" role="dialog" aria-modal="true" aria-hidden="true">
    <div class="header-confirm-card">
        <h5>Are you sure you want to logout?</h5>
        <div class="header-confirm-actions">
            <button type="button" class="btn btn-danger" onclick="logoutYesHeader()">Yes</button>
            <button type="button" class="btn btn-success" onclick="closeLogoutModalHeader()">No</button>
        </div>
    </div>
</div>
@endif

<!-- Bootstrap JS (bundle) - needed for modal behavior -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Chart.js for dashboards and analytics -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    // Safe invocation of the centered flash modal after Bootstrap is ready
    (function(){
        var modalEl = document.getElementById('centerFlashModal');
        if(!modalEl) return;
        try{
            var m = new bootstrap.Modal(modalEl);
            m.show();
            setTimeout(function(){ try{ m.hide(); }catch(e){} }, 2000);
        }catch(e){
            modalEl.classList.add('show');
            setTimeout(function(){ modalEl.classList.remove('show'); }, 2000);
        }
    })();
</script>
<script>
    // Cart and Wishlist Management
    function setCartBadge(count) {
        const cartCount = document.getElementById('cart-count');
        if (cartCount) {
            cartCount.textContent = String(Math.max(0, Number(count) || 0));
        }
    }

    function setWishlistBadge(count) {
        const wishlistCount = document.getElementById('wishlist-count');
        if (wishlistCount) {
            wishlistCount.textContent = String(Math.max(0, Number(count) || 0));
        }
    }

    function initializeCart() {
        const authRole = "{{ session('auth_role') }}";
        const isLoggedIn = authRole === 'customer';
        const guestCartCount = {{ json_encode(array_sum(session('guest_cart', []))) }};
        
        if (isLoggedIn) {
            // For logged-in customers, get current cart data from server
            fetch('/api/cart-status', {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.cartCount !== undefined) {
                    setCartBadge(data.cartCount);
                }
            })
            .catch(error => {
                console.error('Error fetching cart status:', error);
                // Fallback to localStorage if API fails
                const count = localStorage.getItem('cart-count') || '0';
                setCartBadge(count);
            });
        } else {
            // For guests, use the session-backed guest cart count when available
            const count = String(Math.max(0, Number(guestCartCount) || 0));
            localStorage.setItem('cart-count', count);
            setCartBadge(count);
        }
        
        // Wishlist always uses localStorage and restore item state on load
        const wishlistItems = getWishlistItems();
        setWishlistItems(wishlistItems);

        bindQuickActionCounters();
    }

    function getWishlistItems() {
        try {
            return JSON.parse(localStorage.getItem('wishlist-items') || '[]') || [];
        } catch (e) {
            return [];
        }
    }

    function setWishlistItems(items) {
        const normalized = Array.isArray(items) ? items.filter(Boolean).map(String) : [];
        localStorage.setItem('wishlist-items', JSON.stringify(normalized));
        setWishlistBadge(normalized.length);
        syncWishlistButtons();
    }

    function addToWishlist(itemId) {
        if (!itemId) return;
        const items = getWishlistItems();
        const itemKey = String(itemId);
        if (items.includes(itemKey)) {
            return;
        }
        items.push(itemKey);
        setWishlistItems(items);
        showNotification('Added to Wishlist!');
    }

    function removeFromWishlist(itemId) {
        if (!itemId) return;
        const items = getWishlistItems();
        const itemKey = String(itemId);
        const filtered = items.filter(id => id !== itemKey);
        if (filtered.length === items.length) {
            return;
        }
        setWishlistItems(filtered);
        showNotification('Removed from Wishlist!');
    }

    function syncWishlistButtons() {
        const items = getWishlistItems();
        document.querySelectorAll('.wishlist-icon').forEach(btn => {
            const itemId = String(btn.dataset.itemId || '');
            const icon = btn.querySelector('i');
            if (items.includes(itemId)) {
                btn.classList.add('active');
                if (icon) {
                    icon.classList.remove('bi-heart');
                    icon.classList.add('bi-heart-fill');
                }
            } else {
                btn.classList.remove('active');
                if (icon) {
                    icon.classList.remove('bi-heart-fill');
                    icon.classList.add('bi-heart');
                }
            }
        });
    }

    function addToCart(itemId, price) {
        let cartCount = parseInt(localStorage.getItem('cart-count') || '0');
        let cartTotal = parseFloat(localStorage.getItem('cart-total') || '0');
        
        cartCount++;
        cartTotal += parseFloat(price || 0);
        
        localStorage.setItem('cart-count', cartCount);
        localStorage.setItem('cart-total', cartTotal.toFixed(2));
        
        setCartBadge(cartCount);
        showNotification('Added to Cart!');
    }

    function bindQuickActionCounters() {
        document.querySelectorAll('.wishlist-icon').forEach(btn => {
            if (btn.dataset.counterBound === '1') return;
            btn.dataset.counterBound = '1';
            btn.addEventListener('click', function () {
                const itemId = this.dataset.itemId || null;
                if (!itemId) return;
                if (this.classList.contains('active')) {
                    removeFromWishlist(itemId);
                } else {
                    addToWishlist(itemId);
                }
            });
        });

        // Guest quick add links in product cards.
        document.querySelectorAll('.add-to-cart-link').forEach(link => {
            if (link.dataset.counterBound === '1') return;
            link.dataset.counterBound = '1';
            link.addEventListener('click', function () {
                addToCart(null, 0);
            });
        });

        document.querySelectorAll('a.btn.btn-outline-primary[href*="shopping-cart"]').forEach(link => {
            if (link.dataset.counterBound === '1') return;
            if ((link.textContent || '').toLowerCase().includes('add to cart')) {
                link.dataset.counterBound = '1';
                link.addEventListener('click', function () {
                    addToCart(null, 0);
                });
            }
        });

        // Bind guest add-to-cart forms so local badge updates before navigation
        document.querySelectorAll('.guest-add-form').forEach(form => {
            if (form.dataset.counterBound === '1') return;
            form.dataset.counterBound = '1';
            form.addEventListener('submit', function () {
                try {
                    const price = parseFloat(this.dataset.itemPrice || this.querySelector('[name="price"]')?.value || '0');
                    addToCart(this.dataset.itemId || null, price);
                } catch (e) {
                    console.error('Error updating guest cart badge', e);
                }
            });
        });
    }

    function viewWishlist() {
        alert('Wishlist (' + document.getElementById('wishlist-count').textContent + ' items)');
    }

    function showNotification(message) {
        const notification = document.createElement('div');
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: #17a2b8;
            color: white;
            padding: 15px 20px;
            border-radius: 6px;
            z-index: 9999;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        `;
        notification.textContent = message;
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.remove();
        }, 2000);
    }

    // Initialize on page load
    window.addEventListener('load', initializeCart);

    function confirmLogoutHeader() {
        const modal = document.getElementById('logoutConfirmHeader');
        if (!modal) return;
        modal.classList.add('show');
        modal.setAttribute('aria-hidden', 'false');
    }

    function closeLogoutModalHeader() {
        const modal = document.getElementById('logoutConfirmHeader');
        if (!modal) return;
        modal.classList.remove('show');
        modal.setAttribute('aria-hidden', 'true');
    }

    function logoutYesHeader() {
        const logoutForm = document.getElementById('logout-form-header');
        if (!logoutForm) return;
        logoutForm.submit();
    }

    (function () {
        const accountToggle = document.querySelector('.store-account-toggle');
        const accountMenu = document.querySelector('.store-account-menu');

        if (!accountToggle || !accountMenu) {
            return;
        }

        if (window.bootstrap && bootstrap.Dropdown) {
            bootstrap.Dropdown.getOrCreateInstance(accountToggle);
            return;
        }

        // Fallback in case Bootstrap dropdown JS is unavailable.
        accountToggle.addEventListener('click', function (event) {
            event.preventDefault();
            event.stopPropagation();
            const isOpen = accountMenu.classList.contains('show');
            accountMenu.classList.toggle('show', !isOpen);
            accountToggle.setAttribute('aria-expanded', String(!isOpen));
        });

        document.addEventListener('click', function (event) {
            if (!accountMenu.contains(event.target) && !accountToggle.contains(event.target)) {
                accountMenu.classList.remove('show');
                accountToggle.setAttribute('aria-expanded', 'false');
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                accountMenu.classList.remove('show');
                accountToggle.setAttribute('aria-expanded', 'false');
                closeLogoutModalHeader();
            }
        });
    })();

    (function () {
        const categoriesToggle = document.querySelector('.store-nav-dropdown-toggle');
        const categoriesMenu = document.querySelector('.store-nav-dropdown-menu');

        if (!categoriesToggle || !categoriesMenu) {
            return;
        }

        if (window.bootstrap && bootstrap.Dropdown) {
            bootstrap.Dropdown.getOrCreateInstance(categoriesToggle);
            return;
        }

        categoriesToggle.addEventListener('click', function (event) {
            event.preventDefault();
            event.stopPropagation();
            const isOpen = categoriesMenu.classList.contains('show');
            categoriesMenu.classList.toggle('show', !isOpen);
            categoriesToggle.classList.toggle('show', !isOpen);
            categoriesToggle.setAttribute('aria-expanded', String(!isOpen));
        });

        document.addEventListener('click', function (event) {
            if (!categoriesMenu.contains(event.target) && !categoriesToggle.contains(event.target)) {
                categoriesMenu.classList.remove('show');
                categoriesToggle.classList.remove('show');
                categoriesToggle.setAttribute('aria-expanded', 'false');
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                categoriesMenu.classList.remove('show');
                categoriesToggle.classList.remove('show');
                categoriesToggle.setAttribute('aria-expanded', 'false');
            }
        });
    })();

    (function () {
        const toggleBtn = document.getElementById('navSearchToggle');
        const searchWrap = document.getElementById('navSearchWrap');
        const searchInput = document.getElementById('navSearchInput');
        const clearBtn = document.getElementById('navSearchClear');

        if (!toggleBtn || !searchWrap || !searchInput || !clearBtn) {
            return;
        }

        toggleBtn.addEventListener('click', function () {
            searchWrap.classList.toggle('open');
            if (searchWrap.classList.contains('open')) {
                setTimeout(function () {
                    searchInput.focus();
                }, 120);
            }
        });

        clearBtn.addEventListener('click', function () {
            searchInput.value = '';
            searchInput.focus();
        });
    })();

    (function () {
        const navToggle = document.getElementById('storeNavToggle');
        const navOverlay = document.getElementById('mobileNavOverlay');
        const navClose = document.getElementById('mobileNavClose');
        const navItems = document.querySelectorAll('.mobile-nav-item');

        if (!navToggle || !navOverlay || !navClose) {
            return;
        }

        function openMobileNav() {
            navOverlay.classList.add('open');
            navOverlay.setAttribute('aria-hidden', 'false');
            navToggle.setAttribute('aria-expanded', 'true');
            document.body.classList.add('mobile-nav-open');
        }

        function closeMobileNav() {
            navOverlay.classList.remove('open');
            navOverlay.setAttribute('aria-hidden', 'true');
            navToggle.setAttribute('aria-expanded', 'false');
            document.body.classList.remove('mobile-nav-open');
        }

        navToggle.addEventListener('click', function () {
            if (navOverlay.classList.contains('open')) {
                closeMobileNav();
            } else {
                openMobileNav();
            }
        });

        navClose.addEventListener('click', closeMobileNav);

        navItems.forEach(function (item) {
            item.addEventListener('click', closeMobileNav);
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && navOverlay.classList.contains('open')) {
                closeMobileNav();
            }
        });
    })();

    

    
</script>

</body>
</html>
