<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#2B060B">
    <title>@yield('title', 'CampusBites')</title>

    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="icon" href="/favicon-32.png" sizes="32x32" type="image/png">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">

    <script>
        (function () {
            var theme = 'light';
            try {
                var saved = localStorage.getItem('campusbites-theme');
                theme = saved || (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
            } catch (error) {}

            if (theme === 'dark') {
                document.documentElement.setAttribute('data-theme', 'dark');
            }
            document.documentElement.style.colorScheme = theme;
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" referrerpolicy="no-referrer">

    <style>
        :root {
            color-scheme: light;

            --bg-main: #FCF9F8;
            --surface: #FFFFFF;
            --surface-soft: #FBF3F4;
            --surface-raised: #FFFCFC;
            --tint-rose: #FFF7F8;
            --tint-rose-strong: #FFF1F2;
            --line-soft: #F3E8EA;

            --heading: #2B060B;
            --ink: #1C0D10;
            --muted: #6B5357;
            --border: #EADADD;
            --border-strong: #D9B9C0;

            --accent: #881337;
            --accent-strong: #BE123C;
            --gold: #B45309;
            --gold-bright: #FBBF24;
            --gold-soft: #FEF3C7;
            --gold-border: #F1D28C;
            --gold-ink: #78350F;

            --brand-dark: #2B060B;
            --brand-deep: #580C18;
            --brand-mid: #881337;

            --ambient-rose: rgba(190, 18, 60, 0.10);
            --ambient-gold: rgba(217, 119, 6, 0.10);
            --ambient-rose-soft: rgba(136, 19, 55, 0.06);
            --ambient-ring: rgba(136, 19, 55, 0.10);
            --ambient-ring-soft: rgba(180, 83, 9, 0.10);

            --header-bg: #2B060B;
            --header-text: #FFFDFC;
            --header-soft: #F5DFE3;

            --icon-muted: #A9848B;
            --icon-soft: #C9AEB4;
            --focus-ring: rgba(136, 19, 55, 0.10);
            --stamp-border: #BE123C;

            --success-bg: #ECFDF5;
            --success-fg: #065F46;
            --success-border: #A7F3D0;
            --danger-bg: #FEF2F2;
            --danger-fg: #991B1B;
            --danger-border: #FECACA;
            --info-bg: #EFF6FF;
            --info-fg: #075985;
            --info-border: #BAE6FD;

            --badge-pending-bg: #FEF3C7;
            --badge-pending-fg: #92400E;
            --badge-preparing-bg: #E0F2FE;
            --badge-preparing-fg: #075985;
            --badge-ready-bg: #D1FAE5;
            --badge-ready-fg: #065F46;
        }

        [data-theme="dark"] {
            color-scheme: dark;

            --bg-main: #120D0E;
            --surface: #1C1517;
            --surface-soft: #241A1D;
            --surface-raised: #21181A;
            --tint-rose: #25191C;
            --tint-rose-strong: #2A1A1E;
            --line-soft: #2C2023;

            --heading: #F8EDEF;
            --ink: #EFE2E4;
            --muted: #B79FA4;
            --border: #3A2A2E;
            --border-strong: #5A3F46;

            --accent: #F3A6B6;
            --accent-strong: #FB7185;
            --gold: #FBBF24;
            --gold-bright: #FBBF24;
            --gold-soft: #3A2A12;
            --gold-border: #6B4A12;
            --gold-ink: #FDE68A;

            --brand-dark: #180A0E;
            --brand-deep: #3A0A13;
            --brand-mid: #9F1239;

            --ambient-rose: rgba(251, 113, 133, 0.11);
            --ambient-gold: rgba(251, 191, 36, 0.08);
            --ambient-rose-soft: rgba(190, 18, 60, 0.14);
            --ambient-ring: rgba(251, 113, 133, 0.16);
            --ambient-ring-soft: rgba(251, 191, 36, 0.14);

            --header-bg: #180A0E;
            --header-text: #FFF5F6;
            --header-soft: #D9BCC1;

            --icon-muted: #9D7F86;
            --icon-soft: #7A6066;
            --focus-ring: rgba(251, 113, 133, 0.18);
            --stamp-border: #FB7185;

            --success-bg: #0D2A22;
            --success-fg: #6EE7B7;
            --success-border: #14532D;
            --danger-bg: #2A1114;
            --danger-fg: #FCA5A5;
            --danger-border: #7F1D1D;
            --info-bg: #0C2233;
            --info-fg: #7DD3FC;
            --info-border: #075985;

            --badge-pending-bg: #3A2A12;
            --badge-pending-fg: #FCD34D;
            --badge-preparing-bg: #0C2D42;
            --badge-preparing-fg: #7DD3FC;
            --badge-ready-bg: #0D2A22;
            --badge-ready-fg: #6EE7B7;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        html { -webkit-text-size-adjust: 100%; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-main);
            background-image:
                radial-gradient(circle at 12% 10%, var(--ambient-rose-soft), transparent 35%),
                radial-gradient(circle at 88% 85%, var(--ambient-gold), transparent 35%);
            background-attachment: fixed;
            color: var(--ink);
            font-size: 15px;
            line-height: 1.55;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        a { color: inherit; }
        button, input, select, textarea { font-family: inherit; }
        button { cursor: pointer; }
        img, svg { display: block; max-width: 100%; }

        :focus-visible {
            outline: 2px solid var(--accent-strong);
            outline-offset: 2px;
        }

        .mono { font-family: 'JetBrains Mono', monospace; }
        .muted { color: var(--muted); }

        /* ---------- Header ---------- */
        .site-header {
            background: var(--header-bg);
            border-top: 3px solid var(--gold);
            border-bottom: 1px solid rgba(251, 191, 36, 0.24);
            color: var(--header-text);
            position: sticky;
            top: 0;
            z-index: 60;
        }

        .nav-inner {
            max-width: 1220px;
            margin: 0 auto;
            padding: 11px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: #FFFDFC;
            text-decoration: none;
            flex-shrink: 0;
        }

        /* Logo identity is fixed — it must not shift between light and dark themes. */
        .brand-mark {
            width: 34px;
            height: 34px;
            border-radius: 6px;
            background: #BE123C;
            color: #FBBF24;
            display: grid;
            place-items: center;
            font-size: 15px;
            flex-shrink: 0;
        }

        .brand-text {
            display: flex;
            flex-direction: column;
            gap: 5px;
            padding: 2px 0;
            line-height: 1.2;
            font-size: 18px;
            font-weight: 700;
            letter-spacing: -0.01em;
        }

        .brand-sub {
            color: #FBBF24;
            font-size: 9.5px;
            line-height: 1.3;
            font-weight: 600;
            letter-spacing: 0.09em;
            text-transform: uppercase;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-left: auto;
            font-size: 13px;
            font-weight: 500;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 16px;
            flex-shrink: 0;
        }

        .nav-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--header-soft);
            text-decoration: none;
            padding: 3px 0;
            border-bottom: 1px solid transparent;
        }

        .nav-link i { color: var(--gold-bright); font-size: 12px; }
        .nav-link:hover, .nav-link.is-active { color: var(--gold-bright); border-bottom-color: var(--gold-bright); }

        .nav-user {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--gold-bright);
            font-weight: 600;
            max-width: 170px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .nav-signout {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 0;
            border: 0;
            background: none;
            color: #FDA4AF;
            font-size: 11px;
            font-weight: 600;
        }

        .nav-signout:hover { color: #FFFFFF; }

        .nav-button {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: 1px solid rgba(255, 255, 255, 0.32);
            border-radius: 5px;
            padding: 5px 10px;
            color: var(--header-text);
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
        }

        .nav-button i { color: var(--gold-bright); font-size: 11px; }
        .nav-button:hover { border-color: var(--gold-bright); color: var(--gold-bright); }

        .nav-mode {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--header-soft);
            white-space: nowrap;
        }

        .nav-mode i { color: var(--gold-bright); font-size: 12px; }

        .nav-cart {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--header-text);
            text-decoration: none;
            white-space: nowrap;
        }

        .nav-cart:hover { color: var(--gold-bright); }
        .nav-cart > i { color: var(--gold-bright); font-size: 12px; }

        .cart-count {
            background: var(--gold-bright);
            color: #2B060B;
            border-radius: 4px;
            padding: 1px 6px;
            font-size: 11px;
            font-weight: 700;
            line-height: 1.4;
        }

        .theme-toggle {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 9px;
            border: 1px solid rgba(255, 255, 255, 0.24);
            border-radius: 5px;
            background: transparent;
            color: var(--header-soft);
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .theme-toggle i { color: var(--gold-bright); font-size: 11px; }
        .theme-toggle:hover { border-color: var(--gold-bright); color: var(--gold-bright); }
        .theme-icon-dark { display: none; }
        [data-theme="dark"] .theme-icon-light { display: none; }
        [data-theme="dark"] .theme-icon-dark { display: inline-block; }

        /* ---------- Ambient background ---------- */
        .cb-ambient {
            position: fixed;
            inset: 0;
            z-index: 0;
            overflow: hidden;
            pointer-events: none;
            contain: strict;
        }

        .cb-orb {
            position: absolute;
            display: block;
            border-radius: 50%;
            opacity: 0.85;
            will-change: transform;
            animation: cbOrbFloat 24s ease-in-out infinite alternate;
        }

        .cb-orb--rose {
            background:
                radial-gradient(circle at 32% 26%, var(--ambient-rose), transparent 58%),
                radial-gradient(circle at 70% 74%, var(--ambient-rose-soft), transparent 64%);
        }

        .cb-orb--gold {
            background:
                radial-gradient(circle at 34% 28%, var(--ambient-gold), transparent 58%),
                radial-gradient(circle at 68% 72%, var(--ambient-rose-soft), transparent 66%);
        }

        .cb-orb--soft { background: radial-gradient(circle at 38% 32%, var(--ambient-rose-soft), transparent 72%); }

        .cb-orb--ring {
            background: transparent;
            border: 1px solid var(--ambient-ring);
            opacity: 0.65;
        }

        .cb-orb--ring-gold { border-color: var(--ambient-ring-soft); }

        .cb-orb--ring::after {
            content: "";
            position: absolute;
            inset: 16%;
            border: 1px solid var(--ambient-ring);
            border-radius: inherit;
            opacity: 0.65;
        }

        .cb-orb--ring-gold::after { border-color: var(--ambient-ring-soft); }

        .cb-orb--1 {
            width: clamp(210px, 25vw, 360px);
            aspect-ratio: 1;
            top: 7%;
            left: -12%;
            --dx: 28px;
            --dy: -32px;
            --scale: 1.08;
            animation-duration: 26s;
        }

        .cb-orb--2 {
            width: clamp(170px, 21vw, 300px);
            aspect-ratio: 1;
            top: 24%;
            right: -12%;
            --dx: -24px;
            --dy: 30px;
            --scale: 1.05;
            animation-duration: 30s;
            animation-delay: -7s;
        }

        .cb-orb--3 {
            width: clamp(160px, 20vw, 280px);
            aspect-ratio: 1;
            top: 52%;
            left: -11%;
            --dx: 18px;
            --dy: -22px;
            --scale: 1.12;
            animation-duration: 34s;
            animation-delay: -12s;
        }

        .cb-orb--4 {
            width: clamp(130px, 16vw, 220px);
            aspect-ratio: 1;
            right: -9%;
            bottom: -6%;
            --dx: -20px;
            --dy: -24px;
            --scale: 1.06;
            animation-duration: 27s;
            animation-delay: -4s;
        }

        .cb-orb--5 {
            width: clamp(120px, 15vw, 210px);
            aspect-ratio: 1;
            top: 42%;
            right: 5%;
            --dx: 12px;
            --dy: 18px;
            --scale: 1.04;
            animation-duration: 38s;
            animation-delay: -15s;
        }

        .cb-orb--6 {
            width: clamp(90px, 11vw, 150px);
            aspect-ratio: 1;
            left: 6%;
            bottom: 14%;
            --dx: -14px;
            --dy: -16px;
            --scale: 1.03;
            animation-duration: 32s;
            animation-delay: -9s;
        }

        @keyframes cbOrbFloat {
            from { transform: translate3d(0, 0, 0) scale(1); }
            to { transform: translate3d(var(--dx, 20px), var(--dy, -24px), 0) scale(var(--scale, 1.06)); }
        }

        #main,
        .site-footer {
            position: relative;
            z-index: 1;
        }

        .flash-wrap { position: relative; z-index: 2; }

        @media (max-width: 900px) {
            .cb-orb--5 { display: none; }
        }

        @media (max-width: 720px) {
            body { background-attachment: scroll; }
            .cb-ambient { opacity: 0.65; }
            .cb-orb--4,
            .cb-orb--6 { display: none; }
            .cb-orb--1 { left: -22%; }
            .cb-orb--2 { right: -20%; }
        }

        @media (max-width: 480px) {
            .cb-ambient { opacity: 0.5; }
            .cb-orb--3 { display: none; }
        }

        @media (prefers-reduced-motion: reduce) {
            .cb-orb { animation: none; }
        }

        @media print {
            .cb-ambient { display: none; }
        }

        /* ---------- Layout ---------- */
        .container {
            width: 100%;
            max-width: 1220px;
            margin: 0 auto;
            padding: clamp(20px, 3vw, 28px) clamp(14px, 3vw, 24px) clamp(34px, 5vw, 44px);
        }

        .container-narrow { max-width: 980px; }

        .flash-wrap {
            width: 100%;
            max-width: 1220px;
            margin: 0 auto;
            padding: 16px clamp(14px, 3vw, 24px) 0;
        }

        .flash-wrap .alert { margin-bottom: 10px; }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 20px;
        }

        .section-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 14px;
            flex-wrap: wrap;
            margin-bottom: 14px;
        }

        .section-head h2 {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 17px;
            font-weight: 700;
            color: var(--heading);
            line-height: 1.3;
        }

        .section-head h2 i { color: var(--accent-strong); font-size: 14px; }
        .section-head p { color: var(--muted); font-size: 12.5px; margin-top: 2px; }
        .section-note { color: var(--muted); font-size: 12px; }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--accent);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .topbar {
            background: var(--brand-deep);
            border: 1px solid var(--brand-mid);
            border-radius: 8px;
            padding: clamp(18px, 3vw, 24px);
            color: var(--header-text);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .topbar h1 {
            font-size: clamp(19px, 2.4vw, 22px);
            font-weight: 700;
            line-height: 1.25;
            letter-spacing: -0.01em;
            overflow-wrap: anywhere;
        }

        .topbar p { color: var(--header-soft); font-size: 13px; margin-top: 3px; }
        .topbar .eyebrow { color: var(--gold-bright); }
        .topbar-meta { color: var(--header-soft); font-size: 12.5px; display: flex; gap: 10px; flex-wrap: wrap; }
        .topbar-meta i { color: var(--gold-bright); font-size: 11px; }
        .topbar-actions { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }

        /* ---------- Buttons ---------- */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 9px 14px;
            border: 1px solid transparent;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            line-height: 1.2;
            text-decoration: none;
            white-space: nowrap;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        }

        .btn i { font-size: 11px; }
        .btn-primary { background: var(--accent-strong); color: #FFFFFF; }
        .btn-primary:hover { background: var(--brand-mid); }
        .btn-dark { background: var(--brand-deep); color: #FFFFFF; }
        .btn-dark:hover { background: var(--brand-dark); }
        .btn-gold { background: var(--gold-bright); color: #2B060B; border-color: #E8A600; }
        .btn-gold:hover { background: #F5B301; }
        .btn-outline { background: var(--surface); border-color: var(--border); color: var(--heading); }
        .btn-outline:hover { border-color: var(--accent); color: var(--accent); }
        .btn-on-dark { background: transparent; border-color: rgba(255, 255, 255, 0.34); color: var(--header-text); }
        .btn-on-dark:hover { border-color: var(--gold-bright); color: var(--gold-bright); }
        .btn-block { width: 100%; }
        .btn-sm { padding: 6px 10px; font-size: 12px; border-radius: 5px; }
        .btn:disabled { opacity: 0.55; cursor: not-allowed; pointer-events: none; }

        .link-danger {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 0;
            border: 0;
            background: none;
            color: var(--danger-fg);
            font-size: 12px;
            font-weight: 600;
        }

        .link-danger:hover { text-decoration: underline; }

        /* ---------- Forms ---------- */
        .form-field { margin-bottom: 14px; }

        .form-field label {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 5px;
            color: var(--heading);
            font-size: 12.5px;
            font-weight: 600;
        }

        .form-field label i { color: var(--gold); font-size: 11px; }

        .form-field input,
        .form-field select,
        .form-field textarea {
            width: 100%;
            max-width: 100%;
            padding: 9px 11px;
            border: 1px solid var(--border);
            border-radius: 6px;
            background: var(--surface);
            color: var(--ink);
            font-size: 13.5px;
        }

        .form-field input:focus,
        .form-field select:focus,
        .form-field textarea:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 2px var(--focus-ring);
        }

        .form-field textarea { resize: vertical; }
        .form-hint { display: block; color: var(--muted); font-size: 11px; margin-top: 4px; }

        /* ---------- Alerts & badges ---------- */
        .alert {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            padding: 10px 12px;
            border: 1px solid;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 16px;
        }

        .alert i { margin-top: 2px; font-size: 12px; }
        .alert-success { background: var(--success-bg); color: var(--success-fg); border-color: var(--success-border); }
        .alert-danger { background: var(--danger-bg); color: var(--danger-fg); border-color: var(--danger-border); }
        .alert-info { background: var(--info-bg); color: var(--info-fg); border-color: var(--info-border); }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 700;
            line-height: 1.4;
        }

        .badge i { font-size: 10px; }
        .badge-pending { background: var(--badge-pending-bg); color: var(--badge-pending-fg); }
        .badge-preparing { background: var(--badge-preparing-bg); color: var(--badge-preparing-fg); }
        .badge-ready { background: var(--badge-ready-bg); color: var(--badge-ready-fg); }

        .empty-state { text-align: center; padding: 28px 12px; color: var(--muted); font-size: 13px; }
        .empty-state i { display: block; margin-bottom: 9px; color: var(--icon-soft); font-size: 22px; }
        .empty-state strong { display: block; color: var(--heading); font-size: 14px; margin-bottom: 2px; }

        /* ---------- Footer ---------- */
        .site-footer { border-top: 1px solid var(--border); margin-top: 10px; }

        .footer-inner {
            max-width: 1220px;
            margin: 0 auto;
            padding: 18px clamp(14px, 3vw, 24px);
            display: flex;
            justify-content: space-between;
            gap: 8px;
            flex-wrap: wrap;
            color: var(--muted);
            font-size: 12px;
        }

        .footer-inner .fa-bowl-food { color: var(--accent); margin-right: 4px; }

        /* ---------- Auth pages ---------- */
        .auth-body { background: var(--bg-main); }

        .auth-shell {
            display: grid;
            place-items: center;
            min-height: calc(100vh - 170px);
            padding: clamp(24px, 5vw, 40px) clamp(14px, 4vw, 20px);
        }

        .auth-card {
            width: 100%;
            max-width: 430px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-top: 4px solid var(--accent);
            border-radius: 8px;
            padding: clamp(22px, 5vw, 28px);
        }

        .auth-card-owner { border-top-color: var(--gold); }
        .auth-brand { display: flex; align-items: center; gap: 9px; margin-bottom: 20px; }
        .auth-brand .brand-mark { background: #881337; }
        .auth-brand-name {
            display: flex;
            flex-direction: column;
            gap: 5px;
            padding: 2px 0;
            font-size: 15px;
            font-weight: 700;
            color: var(--heading);
            line-height: 1.25;
        }
        .auth-brand-name span { display: block; color: var(--muted); font-size: 10px; line-height: 1.35; font-weight: 500; letter-spacing: 0.05em; text-transform: uppercase; }
        .auth-card h1 { font-size: 21px; font-weight: 700; color: var(--heading); margin-bottom: 4px; letter-spacing: -0.01em; }
        .auth-card .auth-lead { color: var(--muted); font-size: 13px; margin-bottom: 18px; }
        .auth-back { display: flex; align-items: center; justify-content: center; gap: 6px; margin-top: 16px; color: var(--accent); font-size: 12.5px; font-weight: 600; text-decoration: none; }
        .auth-back:hover { text-decoration: underline; }

        /* ---------- Responsive ---------- */
        @media (max-width: 900px) {
            .nav-inner { gap: 12px; }
            .nav-links { gap: 12px; }
        }

        @media (max-width: 720px) {
            .nav-inner {
                padding: 9px 14px 0;
                flex-wrap: wrap;
                gap: 0;
            }

            .brand { order: 1; padding-bottom: 9px; }
            .nav-actions { order: 2; margin-left: auto; gap: 12px; padding-bottom: 9px; }

            .nav-links {
                order: 3;
                flex: 1 1 100%;
                margin-left: 0;
                gap: 15px;
                flex-wrap: nowrap;
                overflow-x: auto;
                scrollbar-width: none;
                padding: 8px 0 9px;
                border-top: 1px solid rgba(251, 191, 36, 0.18);
            }

            .nav-links::-webkit-scrollbar { display: none; }
            .nav-links > * { flex-shrink: 0; }

            .brand-text { font-size: 16px; }
            .brand-sub { display: none; }
            .theme-label { display: none; }
            .theme-toggle { padding: 6px 8px; }

            #menu-section, #cart { scroll-margin-top: 118px; }

            .topbar { align-items: flex-start; }
            .topbar-actions { width: 100%; }
            .topbar-actions .btn { flex: 1 1 auto; }

            .footer-inner { flex-direction: column; gap: 4px; }
        }

        @media (max-width: 480px) {
            body { font-size: 14px; }
            .nav-mode { display: none; }
            .nav-user { max-width: 104px; }
            .card { padding: 16px; }
            .btn { min-height: 38px; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
                scroll-behavior: auto !important;
            }
        }
    </style>

    @stack('styles')
</head>
<body class="@yield('body-class')">
    <div class="cb-ambient" aria-hidden="true">
        <span class="cb-orb cb-orb--rose cb-orb--1"></span>
        <span class="cb-orb cb-orb--gold cb-orb--2"></span>
        <span class="cb-orb cb-orb--soft cb-orb--3"></span>
        <span class="cb-orb cb-orb--gold cb-orb--4"></span>
        <span class="cb-orb cb-orb--ring cb-orb--5"></span>
        <span class="cb-orb cb-orb--ring cb-orb--ring-gold cb-orb--6"></span>
    </div>

    @php
        $navCart = session('cart', []);
        $navItemCount = collect($navCart)->sum('qty');
        $navOrderType = session('order_type', 'dine_in');
        $navStudent = session('student_user');
    @endphp

    <header class="site-header">
        <div class="nav-inner">
            <a href="{{ route('home') }}" class="brand">
                <span class="brand-mark"><i class="fa-solid fa-bowl-food" aria-hidden="true"></i></span>
                <span class="brand-text">
                    CampusBites
                    <span class="brand-sub">Engineering faculty</span>
                </span>
            </a>

            <nav class="nav-links" aria-label="Main navigation">
                <a href="{{ route('orders.history') }}" class="nav-link {{ request()->routeIs('orders.history') ? 'is-active' : '' }}">
                    <i class="fa-solid fa-receipt" aria-hidden="true"></i> Orders
                </a>

                <a href="{{ route('home', ['favorites' => 1]) }}" class="nav-link">
                    <i class="fa-solid fa-heart" aria-hidden="true"></i> Favorites
                </a>

                @if ($navStudent)
                    <span class="nav-user" title="{{ $navStudent['name'] ?? '' }}">
                        <i class="fa-solid fa-graduation-cap" aria-hidden="true"></i>
                        {{ $navStudent['name'] ?? 'Student' }}
                    </span>
                    <form action="{{ route('student.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="nav-signout">
                            <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i> Sign out
                        </button>
                    </form>
                @else
                    <a href="{{ route('student.login') }}" class="nav-link {{ request()->routeIs('student.login') ? 'is-active' : '' }}">
                        <i class="fa-solid fa-graduation-cap" aria-hidden="true"></i> Student sign-in
                    </a>
                @endif

                @if (session('owner_canteen_id'))
                    <a href="{{ route('owner.dashboard') }}" class="nav-button {{ request()->routeIs('owner.dashboard') ? 'is-active' : '' }}">
                        <i class="fa-solid fa-gauge-high" aria-hidden="true"></i> My stall
                    </a>
                @else
                    <a href="{{ route('owner.login') }}" class="nav-button {{ request()->routeIs('owner.login') ? 'is-active' : '' }}">
                        <i class="fa-solid fa-store" aria-hidden="true"></i> Owner
                    </a>
                @endif

                <span class="nav-mode">
                    <i class="fa-solid {{ $navOrderType === 'take_away' ? 'fa-bag-shopping' : 'fa-utensils' }}" aria-hidden="true"></i>
                    {{ $navOrderType === 'take_away' ? 'Take away' : 'Dine in' }}
                </span>
            </nav>

            <div class="nav-actions">
                <a href="{{ route('home') }}#cart" class="nav-cart">
                    <i class="fa-solid fa-basket-shopping" aria-hidden="true"></i> Cart
                    <span class="cart-count">{{ $navItemCount }}</span>
                </a>

                <button type="button" class="theme-toggle" id="themeToggle" aria-pressed="false" aria-label="Switch to dark mode">
                    <i class="fa-solid fa-moon theme-icon-light" aria-hidden="true"></i>
                    <i class="fa-solid fa-sun theme-icon-dark" aria-hidden="true"></i>
                    <span class="theme-label">Theme</span>
                </button>
            </div>
        </div>
    </header>

    @if (session('status') || session('error') || $errors->any())
        <div class="flash-wrap">
            @if (session('status'))
                <div class="alert alert-success">
                    <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger">
                    <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif
        </div>
    @endif

    <div id="main">
        @yield('content')
    </div>

    <footer class="site-footer">
        <div class="footer-inner">
            <span><i class="fa-solid fa-bowl-food" aria-hidden="true"></i> CampusBites</span>
            <span>Engineering Faculty canteen pre-order &middot; Four stalls, one less queue.</span>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var root = document.documentElement;
            var button = document.getElementById('themeToggle');
            var meta = document.querySelector('meta[name="theme-color"]');

            function applyTheme(theme) {
                if (theme === 'dark') {
                    root.setAttribute('data-theme', 'dark');
                } else {
                    root.removeAttribute('data-theme');
                }

                root.style.colorScheme = theme;

                if (meta) {
                    meta.setAttribute('content', theme === 'dark' ? '#120D0E' : '#2B060B');
                }

                if (button) {
                    button.setAttribute('aria-pressed', theme === 'dark' ? 'true' : 'false');
                    button.setAttribute('aria-label', theme === 'dark' ? 'Switch to light mode' : 'Switch to dark mode');
                }
            }

            applyTheme(root.getAttribute('data-theme') === 'dark' ? 'dark' : 'light');

            if (button) {
                button.addEventListener('click', function () {
                    var nextTheme = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';

                    applyTheme(nextTheme);

                    try {
                        localStorage.setItem('campusbites-theme', nextTheme);
                    } catch (error) {}
                });
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
