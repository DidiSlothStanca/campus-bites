@extends('layouts.app')

@section('title', 'CampusBites — Engineering Canteen Pre-Order')

@push('styles')
<style>
    /* Hero */
    .hero {
        position: relative;
        overflow: hidden;
        isolation: isolate;
        background:
            radial-gradient(circle at 82% 18%, rgba(251, 191, 36, 0.14), transparent 38%),
            linear-gradient(135deg, var(--brand-dark) 0%, var(--brand-deep) 55%, var(--brand-mid) 100%);
        border: 1px solid var(--brand-mid);
        border-radius: 8px;
        padding: clamp(22px, 4vw, 32px);
        display: grid;
        grid-template-columns: minmax(0, 1fr) 310px;
        gap: 26px;
        align-items: center;
        color: var(--header-text);
        margin-bottom: 28px;
    }

    .hero > :not(.hero-wave) {
        position: relative;
        z-index: 2;
    }

    .hero::before {
        content: "";
        position: absolute;
        width: clamp(220px, 30vw, 380px);
        aspect-ratio: 1;
        top: -36%;
        right: -5%;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(251, 191, 36, 0.20), transparent 68%);
        pointer-events: none;
        animation: heroGlow 13s ease-in-out infinite alternate;
    }

    .hero::after {
        content: "";
        position: absolute;
        width: clamp(100px, 14vw, 170px);
        aspect-ratio: 1;
        left: 42%;
        bottom: -72px;
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 50%;
        pointer-events: none;
        animation: heroBubble 17s ease-in-out infinite alternate;
    }

    .hero-wave {
        position: absolute;
        left: 0;
        bottom: -1px;
        z-index: 1;
        width: 200%;
        height: 38px;
        color: rgba(255, 255, 255, 0.075);
        pointer-events: none;
        animation: heroWave 14s linear infinite;
    }

    @keyframes heroWave {
        from { transform: translateX(0); }
        to { transform: translateX(-50%); }
    }

    @keyframes heroGlow {
        from { transform: translate3d(0, 0, 0) scale(1); opacity: 0.75; }
        to { transform: translate3d(-18px, 20px, 0) scale(1.12); opacity: 1; }
    }

    @keyframes heroBubble {
        from { transform: translate3d(0, 0, 0) scale(1); }
        to { transform: translate3d(22px, -18px, 0) scale(1.08); }
    }

    @media (max-width: 720px) {
        .hero-wave { height: 26px; }
        .hero::after { left: auto; right: 12%; }
    }

    @media (prefers-reduced-motion: reduce) {
        .hero-wave,
        .hero::before,
        .hero::after { animation: none; }
    }

    .hero .eyebrow { color: var(--gold-bright); }

    .hero h1 {
        max-width: 590px;
        margin: 10px 0 9px;
        font-size: clamp(25px, 3.4vw, 34px);
        font-weight: 700;
        line-height: 1.16;
        letter-spacing: -0.025em;
    }

    .hero-lead { max-width: 540px; color: var(--header-soft); font-size: 14px; }

    .mode-box {
        background: var(--surface);
        border: 1px solid var(--gold-border);
        border-radius: 8px;
        padding: 16px;
        color: var(--ink);
    }

    .mode-box h2 {
        display: flex;
        align-items: center;
        gap: 7px;
        color: var(--heading);
        font-size: 11.5px;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
    }

    .mode-box h2 i { color: var(--gold); font-size: 11px; }

    .mode-buttons {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 7px;
        margin-top: 10px;
    }

    .mode-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 9px 8px;
        border: 1px solid var(--border);
        border-radius: 5px;
        background: var(--surface);
        color: var(--heading);
        font-size: 12.5px;
        font-weight: 600;
    }

    .mode-btn i { color: var(--muted); font-size: 11px; }
    .mode-btn:hover { border-color: var(--accent-strong); }
    .mode-btn.active { background: var(--gold-soft); border-color: var(--gold); }
    .mode-btn.active i { color: var(--gold); }

    .mode-help {
        display: flex;
        align-items: flex-start;
        gap: 6px;
        margin-top: 10px;
        color: var(--muted);
        font-size: 11px;
    }

    .mode-help i { margin-top: 2px; color: var(--gold); font-size: 10px; }

    /* Canteen cards */
    .section-block { margin-bottom: 26px; }

    .canteen-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 14px;
    }

    .canteen-card {
        display: flex;
        flex-direction: column;
        min-width: 0;
        padding: 16px;
        border: 1px solid var(--border);
        border-radius: 8px;
        background: var(--surface);
        color: inherit;
        text-decoration: none;
    }

    .canteen-card:hover { border-color: var(--border-strong); background: var(--tint-rose); }
    .canteen-card.active { border-color: var(--accent); background: var(--tint-rose-strong); }

    .canteen-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 10px;
    }

    .canteen-icon {
        display: grid;
        place-items: center;
        width: 34px;
        height: 34px;
        flex-shrink: 0;
        border-radius: 6px;
        background: var(--tint-rose-strong);
        color: var(--accent);
        font-size: 14px;
    }

    .canteen-card.active .canteen-icon { background: var(--brand-mid); color: #FFFFFF; }

    .canteen-tag {
        padding-top: 2px;
        color: var(--accent);
        font-size: 9.5px;
        font-weight: 700;
        letter-spacing: 0.05em;
        line-height: 1.4;
        text-align: right;
        text-transform: uppercase;
    }

    .canteen-card h3 { margin-bottom: 5px; color: var(--heading); font-size: 16px; font-weight: 700; }

    .canteen-meta {
        display: flex;
        align-items: flex-start;
        gap: 3px 10px;
        flex-wrap: wrap;
        margin-bottom: 8px;
        color: var(--muted);
        font-size: 11.5px;
    }

    .canteen-meta span { display: inline-flex; align-items: flex-start; gap: 4px; }
    .canteen-meta i { margin-top: 2px; color: var(--icon-muted); font-size: 10px; }

    .canteen-desc { flex-grow: 1; margin-bottom: 12px; color: var(--muted); font-size: 12px; }

    .canteen-cta {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        color: var(--accent-strong);
        font-size: 12px;
        font-weight: 600;
    }

    .canteen-cta i { font-size: 10px; }
    .canteen-card.active .canteen-cta { color: var(--accent); }

    .canteen-card.is-all {
        background: var(--brand-deep);
        border-color: var(--brand-mid);
        color: var(--header-soft);
    }

    .canteen-card.is-all .canteen-icon {
        background: rgba(251, 191, 36, 0.16);
        color: var(--gold-bright);
    }

    .canteen-card.is-all h3,
    .canteen-card.is-all .canteen-cta { color: var(--header-text); }
    .canteen-card.is-all .canteen-tag { color: var(--gold-bright); }
    .canteen-card.is-all .canteen-meta,
    .canteen-card.is-all .canteen-desc { color: var(--header-soft); }
    .canteen-card.is-all .canteen-meta i { color: var(--gold-bright); }

    .canteen-card.is-all:hover {
        background: var(--brand-dark);
        border-color: var(--gold-border);
    }

    .canteen-card.is-all.active {
        background: var(--brand-dark);
        border-color: var(--gold);
    }

    .canteen-card.is-all.active .canteen-icon {
        background: var(--gold);
        color: var(--brand-dark);
    }

    /* Menu + cart */
    .workspace {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 360px;
        gap: 18px;
        align-items: start;
    }

    .menu-panel { padding: 20px; min-width: 0; }
    .menu-panel .section-head { margin-bottom: 10px; }
    .menu-panel .section-head p { max-width: 600px; }

    .menu-toolbar {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
        margin: 10px 0 16px;
        padding-bottom: 14px;
        border-bottom: 1px solid var(--border);
    }

    .menu-search {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 14px;
    }

    .search-field {
        position: relative;
        flex: 1 1 auto;
        min-width: 0;
    }

    .search-field > i {
        position: absolute;
        top: 50%;
        left: 11px;
        color: var(--icon-muted);
        font-size: 11px;
        pointer-events: none;
        transform: translateY(-50%);
    }

    .search-field input {
        width: 100%;
        height: 38px;
        padding: 0 34px 0 32px;
        border: 1px solid var(--border);
        border-radius: 5px;
        background: var(--surface);
        color: var(--heading);
        font-size: 12.5px;
    }

    .search-field input::placeholder { color: var(--icon-muted); }
    .search-field input::-webkit-search-cancel-button { -webkit-appearance: none; appearance: none; }
    .search-field input:focus {
        border-color: var(--accent);
        outline: none;
        box-shadow: 0 0 0 3px var(--focus-ring);
    }

    .search-clear {
        position: absolute;
        top: 50%;
        right: 6px;
        display: grid;
        place-items: center;
        width: 24px;
        height: 24px;
        border-radius: 4px;
        color: var(--muted);
        text-decoration: none;
        transform: translateY(-50%);
    }

    .search-clear:hover { background: var(--tint-rose-strong); color: var(--accent); }
    .search-clear i { font-size: 10px; }

    .btn-search {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        height: 38px;
        padding: 0 14px;
        border: 1px solid var(--brand-mid);
        border-radius: 5px;
        background: var(--brand-mid);
        color: #FFFFFF;
        font-size: 12.5px;
        font-weight: 600;
        white-space: nowrap;
    }

    .btn-search i { font-size: 10px; }
    .btn-search:hover { background: var(--brand-deep); }

    .search-note {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        max-width: 100%;
        margin-top: 7px;
        color: var(--accent-strong);
        font-size: 11.5px;
        font-weight: 600;
    }

    .search-note i { font-size: 10px; }
    .search-note span { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }

    .filter-tabs,
    .sort-bar {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }

    .sort-label {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        margin-right: 1px;
        color: var(--muted);
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }

    .sort-label i { font-size: 10px; }

    .tab,
    .sort-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border: 1px solid transparent;
        border-radius: 5px;
        background: var(--surface-soft);
        color: var(--muted);
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
    }

    .tab i,
    .sort-pill i { font-size: 10px; }

    .tab:hover,
    .sort-pill:hover { background: var(--tint-rose-strong); color: var(--heading); }
    .tab.active,
    .sort-pill.is-active { background: var(--brand-mid); color: #FFFFFF; }
    .tab.active i,
    .sort-pill.is-active i { color: var(--gold-bright); }

    .menu-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
    }

    .menu-card {
        position: relative;
        display: flex;
        flex-direction: column;
        gap: 9px;
        min-width: 0;
        padding: 13px;
        border: 1px solid var(--border);
        border-radius: 7px;
        background: var(--surface);
    }

    .menu-card:hover { border-color: var(--border-strong); background: var(--surface-raised); }
    .menu-card.is-sold-out { background: var(--surface-soft); border-style: dashed; }
    .menu-card.is-sold-out:hover { border-color: var(--border); background: var(--surface-soft); }

    .menu-card-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 6px;
        padding-right: 2px;
    }

    .menu-cat {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        color: var(--accent-strong);
        font-size: 9.5px;
        font-weight: 700;
        letter-spacing: 0.07em;
        text-transform: uppercase;
    }

    .menu-cat i { font-size: 9px; }

    .menu-sold {
        display: inline-flex;
        align-items: center;
        gap: 3px;
        flex-shrink: 0;
        color: var(--muted);
        font-size: 9.5px;
        font-weight: 600;
        white-space: nowrap;
    }

    .menu-sold i { color: var(--gold); font-size: 9px; }

    .menu-title { margin: 3px 0; color: var(--heading); font-size: 13.5px; font-weight: 700; line-height: 1.35; overflow-wrap: anywhere; }
    .menu-note { color: var(--muted); font-size: 11.5px; line-height: 1.45; }

    .menu-thumb {
        position: relative;
        display: block;
        width: 100%;
        padding: 0;
        border: 1px solid var(--line-soft);
        border-radius: 5px;
        background: var(--surface-soft);
        overflow: hidden;
        text-align: left;
    }

    .menu-thumb img {
        width: 100%;
        height: 100%;
        aspect-ratio: 16 / 10;
        object-fit: cover;
        transition: transform 0.2s ease;
    }

    .menu-thumb:hover { border-color: var(--accent); }
    .menu-thumb:hover img { transform: scale(1.025); }
    .menu-thumb.is-sold-out img { filter: grayscale(1); opacity: 0.72; }

    .menu-thumb-count {
        position: absolute;
        right: 6px;
        bottom: 6px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 2px 6px;
        border-radius: 3px;
        background: rgba(43, 6, 11, 0.82);
        color: #FFFDFC;
        font-size: 9px;
        font-weight: 700;
        letter-spacing: 0.02em;
    }

    .menu-thumb-count i { color: var(--gold-bright); font-size: 8.5px; }

    .menu-thumb-placeholder {
        display: grid;
        place-items: center;
        width: 100%;
        aspect-ratio: 16 / 10;
        color: var(--icon-soft);
        font-size: 24px;
    }

    .menu-fav {
        position: absolute;
        top: 8px;
        left: 8px;
        z-index: 3;
        display: grid;
        place-items: center;
        width: 28px;
        height: 28px;
        padding: 0;
        border: 1px solid var(--border);
        border-radius: 50%;
        background: var(--surface);
        color: var(--muted);
        font-size: 11px;
        box-shadow: 0 2px 6px rgba(43, 6, 11, 0.14);
    }

    .menu-fav:hover { border-color: var(--accent); color: var(--accent); }
    .menu-fav.is-favorite { background: var(--accent-strong); border-color: var(--accent-strong); color: #FFFFFF; }
    .menu-fav.is-pending { opacity: 0.55; pointer-events: none; }

    .canteen-status {
        display: inline-flex;
        align-items: center;
        gap: 3px;
        padding: 1px 6px;
        border-radius: 999px;
        font-size: 8.5px;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }

    .canteen-status.is-open { background: var(--badge-ready-bg); color: var(--badge-ready-fg); }
    .canteen-status.is-closed { background: var(--danger-bg); color: var(--danger-fg); }
    .canteen-card .canteen-status { align-self: flex-start; margin-bottom: 5px; }

    .menu-reviews {
        margin-top: 6px;
        border-top: 1px dashed var(--line-soft);
        padding-top: 5px;
    }

    .menu-reviews summary {
        display: flex;
        align-items: center;
        gap: 5px;
        color: var(--accent-strong);
        font-size: 10px;
        font-weight: 700;
        cursor: pointer;
        list-style: none;
    }

    .menu-reviews summary::-webkit-details-marker { display: none; }
    .menu-reviews summary i { font-size: 9px; }
    .menu-reviews summary .review-count { color: var(--muted); font-weight: 600; }
    .review-list { display: flex; flex-direction: column; gap: 6px; margin-top: 6px; }
    .review-item { padding: 6px 7px; border: 1px solid var(--line-soft); border-radius: 4px; background: var(--surface-soft); }
    .review-item-head { display: flex; align-items: center; justify-content: space-between; gap: 6px; }
    .review-item-head strong { color: var(--heading); font-size: 10px; }
    .review-item-head span { color: var(--muted); font-size: 8.5px; }
    .review-item-stars { color: var(--gold); font-size: 8px; letter-spacing: 0.04em; }
    .review-item p { margin-top: 3px; color: var(--ink); font-size: 10.5px; line-height: 1.45; }
    .review-item img { display: block; width: 100%; max-height: 120px; margin-top: 5px; border-radius: 3px; object-fit: cover; }
    .review-item .owner-reply { margin-top: 4px; padding-left: 6px; border-left: 2px solid var(--accent); color: var(--muted); font-size: 9.5px; }
    .review-form { display: grid; gap: 5px; margin-top: 6px; padding-top: 6px; border-top: 1px dashed var(--line-soft); }
    .review-form label { color: var(--muted); font-size: 9px; font-weight: 700; letter-spacing: 0.04em; text-transform: uppercase; }
    .review-form select,
    .review-form textarea,
    .review-form input[type="file"] { width: 100%; padding: 5px 6px; border: 1px solid var(--border); border-radius: 4px; background: var(--surface); color: var(--heading); font-size: 10.5px; }
    .review-form textarea { min-height: 48px; resize: vertical; }
    .review-form button { justify-self: flex-start; }
    .review-form .form-hint { font-size: 8.5px; }
    .review-pending-note { margin-top: 4px; color: var(--accent-strong); font-size: 9px; font-weight: 600; }

    .menu-canteen {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        margin-top: 5px;
        color: var(--accent-strong);
        font-size: 9.5px;
        font-weight: 700;
        letter-spacing: 0.035em;
        text-transform: uppercase;
    }

    .menu-canteen i { font-size: 8.5px; }

    .menu-rating {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
        margin-top: 6px;
    }

    .rating-stars {
        display: inline-flex;
        align-items: center;
        gap: 1px;
    }

    .rating-star {
        display: inline-grid;
        place-items: center;
        min-width: 21px;
        min-height: 21px;
        padding: 2px;
        border: 0;
        border-radius: 3px;
        background: transparent;
        color: var(--icon-soft);
        font-size: 11px;
        line-height: 1;
    }

    .rating-star:hover { background: var(--tint-rose-strong); }
    .rating-star .star-full { display: none; }
    .rating-star.is-filled .star-empty,
    .rating-star.is-preview .star-empty { display: none; }
    .rating-star.is-filled .star-full,
    .rating-star.is-preview .star-full { display: inline-block; }
    .rating-star.is-filled,
    .rating-star.is-preview { color: var(--gold); }
    .rating-star.is-preview { color: var(--gold-bright); }

    .rating-summary {
        display: inline-flex;
        align-items: baseline;
        gap: 3px;
        color: var(--muted);
        font-size: 10px;
        white-space: nowrap;
    }

    .rating-average { color: var(--heading); font-size: 11px; font-weight: 700; }
    .rating-average.is-new { color: var(--accent-strong); font-size: 10px; text-transform: uppercase; letter-spacing: 0.03em; }

    .menu-rating.is-pending .rating-star {
        opacity: 0.55;
        pointer-events: none;
    }

    .stock-stamp {
        position: absolute;
        top: 10px;
        right: 10px;
        padding: 2px 7px;
        border: 2px solid var(--stamp-border);
        border-radius: 4px;
        background: var(--surface);
        color: var(--stamp-border);
        font-size: 9.5px;
        font-weight: 700;
        letter-spacing: 0.12em;
        line-height: 1.4;
        text-transform: uppercase;
        transform: rotate(-5deg);
    }

    .stock-line {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        color: var(--muted);
        font-size: 10.5px;
        font-weight: 600;
        white-space: nowrap;
    }

    .stock-line i { font-size: 9.5px; }
    .stock-line.is-low { color: var(--gold); }
    .stock-line.is-empty { color: var(--danger-fg); }
    .stock-line.is-closed { color: var(--danger-fg); }

    .menu-footer {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 8px;
        margin-top: auto;
        padding-top: 9px;
        border-top: 1px solid var(--line-soft);
    }

    .menu-price-block { display: flex; flex-direction: column; gap: 3px; min-width: 0; }

    .menu-price {
        align-self: flex-start;
        padding: 3px 7px;
        border-radius: 4px;
        background: var(--gold-soft);
        color: var(--gold);
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .btn-add {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 7px 10px;
        border: 1px solid transparent;
        border-radius: 5px;
        background: var(--brand-mid);
        color: #FFFFFF;
        font-size: 11.5px;
        font-weight: 600;
        white-space: nowrap;
    }

    .btn-add i { font-size: 9px; }
    .btn-add:hover { background: var(--brand-deep); }
    .btn-add:disabled { background: var(--surface-soft); border-color: var(--border); color: var(--muted); cursor: not-allowed; }
    .btn-add:disabled:hover { background: var(--surface-soft); }

    .menu-empty { grid-column: 1 / -1; }

    /* Cart */
    .cart-panel {
        position: sticky;
        top: 84px;
        padding: 18px;
        border-top: 3px solid var(--accent);
    }

    .cart-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 12px;
    }

    .cart-header h2 {
        display: flex;
        align-items: center;
        gap: 7px;
        color: var(--heading);
        font-size: 16px;
        font-weight: 700;
    }

    .cart-header h2 i { color: var(--accent-strong); font-size: 13px; }

    .cart-mode {
        display: flex;
        align-items: flex-start;
        gap: 7px;
        margin-bottom: 4px;
        padding: 8px 10px;
        border: 1px solid var(--border);
        border-radius: 5px;
        background: var(--surface-soft);
        color: var(--heading);
        font-size: 12px;
    }

    .cart-mode i { margin-top: 2px; color: var(--gold); font-size: 11px; }

    .cart-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 11px 0;
        border-bottom: 1px solid var(--line-soft);
    }

    .cart-item-info { min-width: 0; }
    .cart-item-name { color: var(--heading); font-size: 13px; font-weight: 600; line-height: 1.3; }
    .cart-item-canteen { margin-top: 1px; color: var(--accent-strong); font-size: 11px; }
    .cart-item-price { margin-top: 2px; color: var(--muted); font-size: 11px; }
    .cart-item-stock { display: block; margin-top: 1px; color: var(--muted); font-size: 10px; }
    .cart-item-stock.is-low { color: var(--gold); font-weight: 600; }
    .cart-item-stock.is-empty { color: var(--danger-fg); font-weight: 600; }

    .qty-controls { display: flex; align-items: center; gap: 6px; flex-shrink: 0; }

    .qty-btn {
        display: grid;
        place-items: center;
        width: 25px;
        height: 25px;
        padding: 0;
        border: 1px solid var(--border);
        border-radius: 4px;
        background: var(--surface);
        color: var(--heading);
        font-size: 9px;
    }

    .qty-btn:hover { border-color: var(--accent); background: var(--tint-rose); }
    .qty-btn:disabled { border-color: var(--border); background: var(--surface-soft); color: var(--muted); cursor: not-allowed; }
    .qty-btn:disabled:hover { background: var(--surface-soft); }

    .qty-value { min-width: 16px; text-align: center; font-size: 13px; font-weight: 700; }

    .cart-empty { padding: 24px 8px 18px; text-align: center; color: var(--muted); font-size: 12px; }
    .cart-empty i { display: block; margin-bottom: 8px; color: var(--icon-soft); font-size: 22px; }
    .cart-empty strong { display: block; margin-bottom: 2px; color: var(--heading); font-size: 13px; }

    .cart-warning {
        display: flex;
        align-items: flex-start;
        gap: 6px;
        margin-top: 10px;
        padding: 8px 9px;
        border: 1px solid var(--danger-border);
        border-radius: 5px;
        background: var(--danger-bg);
        color: var(--danger-fg);
        font-size: 11px;
        line-height: 1.4;
    }

    .cart-warning i { margin-top: 2px; font-size: 10px; }

    .cart-total { margin-top: 14px; padding-top: 12px; border-top: 1px solid var(--border); }

    .total-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 12px;
        color: var(--heading);
        font-size: 14px;
        font-weight: 700;
    }

    .total-row .mono { color: var(--accent); font-size: 14px; }

    /* Pagination */
    .menu-pager {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 16px;
        padding-top: 14px;
        border-top: 1px solid var(--border);
    }

    .pager-info { color: var(--muted); font-size: 11.5px; }

    .pager { display: flex; align-items: center; gap: 5px; overflow-x: auto; padding: 2px; scrollbar-width: thin; }

    .pager-btn {
        display: inline-grid;
        place-items: center;
        min-width: 32px;
        height: 32px;
        padding: 0 8px;
        border: 1px solid var(--border);
        border-radius: 5px;
        background: var(--surface);
        color: var(--heading);
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
    }

    .pager-btn:hover { border-color: var(--accent); color: var(--accent); }
    .pager-btn.is-current { background: var(--brand-mid); border-color: var(--brand-mid); color: #FFFFFF; }
    .pager-btn.is-disabled { color: var(--icon-soft); background: var(--surface-soft); }
    .pager-arrow { font-size: 9px; }

    /* Gallery modal */
    body.gallery-open { overflow: hidden; }

    .gallery-modal {
        position: fixed;
        inset: 0;
        z-index: 220;
        display: grid;
        place-items: center;
        padding: 18px;
    }

    .gallery-modal[hidden] { display: none; }

    .gallery-backdrop {
        position: absolute;
        inset: 0;
        background: rgba(18, 8, 10, 0.84);
    }

    .gallery-dialog {
        position: relative;
        z-index: 1;
        display: flex;
        flex-direction: column;
        width: min(860px, 100%);
        max-height: calc(100vh - 36px);
        border: 1px solid var(--gold-border);
        border-radius: 8px;
        background: #1C0D10;
        color: #FFFDFC;
        overflow: hidden;
    }

    .gallery-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 14px;
        border-bottom: 1px solid rgba(251, 191, 36, 0.24);
        background: #2B060B;
    }

    .gallery-head h3 {
        overflow: hidden;
        color: #FFFDFC;
        font-size: 14px;
        font-weight: 700;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .gallery-close {
        display: grid;
        place-items: center;
        width: 30px;
        height: 30px;
        flex-shrink: 0;
        border: 1px solid rgba(251, 191, 36, 0.28);
        border-radius: 4px;
        background: transparent;
        color: #FFFDFC;
        font-size: 12px;
    }

    .gallery-close:hover { border-color: var(--gold-bright); color: var(--gold-bright); }

    .gallery-stage {
        position: relative;
        min-height: 0;
        background: #120D0E;
    }

    .gallery-viewport { overflow: hidden; }

    .gallery-track {
        display: flex;
        transition: transform 0.25s ease;
    }

    .gallery-slide {
        display: grid;
        place-items: center;
        flex: 0 0 100%;
        min-width: 0;
        background: #120D0E;
    }

    .gallery-slide img {
        width: 100%;
        max-height: min(68vh, 620px);
        object-fit: contain;
    }

    .gallery-nav {
        position: absolute;
        top: 50%;
        z-index: 2;
        display: grid;
        place-items: center;
        width: 34px;
        height: 34px;
        padding: 0;
        border: 1px solid rgba(251, 191, 36, 0.32);
        border-radius: 50%;
        background: rgba(43, 6, 11, 0.82);
        color: #FFFDFC;
        font-size: 11px;
        transform: translateY(-50%);
    }

    .gallery-nav:hover { border-color: var(--gold-bright); color: var(--gold-bright); }
    .gallery-nav.is-prev { left: 10px; }
    .gallery-nav.is-next { right: 10px; }
    .gallery-nav[hidden] { display: none; }

    .gallery-foot {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
        padding: 10px 14px;
        border-top: 1px solid rgba(251, 191, 36, 0.18);
        background: #2B060B;
    }

    .gallery-counter {
        color: #F5DFE3;
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: 0.05em;
    }

    .gallery-dots { display: flex; align-items: center; gap: 5px; }

    .gallery-dot {
        width: 8px;
        height: 8px;
        padding: 0;
        border: 1px solid rgba(251, 191, 36, 0.52);
        border-radius: 50%;
        background: transparent;
    }

    .gallery-dot.is-active {
        border-color: var(--gold-bright);
        background: var(--gold-bright);
    }

    .gallery-credit { color: #B79FA4; font-size: 9.5px; }

    /* Toasts */
    .toast-stack {
        position: fixed;
        right: 18px;
        bottom: 18px;
        z-index: 260;
        display: flex;
        flex-direction: column;
        gap: 8px;
        width: min(360px, calc(100vw - 28px));
    }

    .cb-toast {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        padding: 10px 12px;
        border: 1px solid var(--border);
        border-left: 3px solid var(--accent);
        border-radius: 6px;
        background: var(--surface);
        color: var(--heading);
        font-size: 12.5px;
        line-height: 1.4;
        animation: toastIn 0.18s ease;
    }

    .cb-toast.is-error { border-left-color: var(--danger-fg); }
    .cb-toast > i { margin-top: 2px; color: var(--accent); font-size: 11px; }
    .cb-toast.is-error > i { color: var(--danger-fg); }
    .cb-toast span { flex: 1; }

    @keyframes toastIn {
        from { opacity: 0; transform: translateY(6px); }
        to { opacity: 1; transform: none; }
    }

    /* Menu swap */
    #menu-section, #cart { scroll-margin-top: 86px; }

    .menu-slide-enter { animation: menuSwap 0.18s ease; }
    @keyframes menuSwap { from { opacity: 0.35; } to { opacity: 1; } }

    @media (max-width: 1180px) {
        .canteen-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    }

    @media (max-width: 1080px) {
        .workspace { grid-template-columns: 1fr; }
        .cart-panel { position: static; }
    }

    @media (max-width: 1000px) {
        .canteen-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 960px) {
        .hero { grid-template-columns: 1fr; gap: 20px; }
        .hero h1 { max-width: 680px; }
    }

    @media (max-width: 900px) {
        .menu-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 720px) {
        #menu-section, #cart { scroll-margin-top: 120px; }
    }

    @media (max-width: 640px) {
        .menu-toolbar { align-items: stretch; }
        .filter-tabs, .sort-bar { gap: 5px; }
        .sort-bar { width: 100%; }
        .sort-label { width: 100%; margin-bottom: 1px; }
        .menu-grid { grid-template-columns: 1fr; }
        .hero { padding: 22px 18px; }
        .menu-panel { padding: 16px; }
        .menu-pager { align-items: flex-start; flex-direction: column; }
        .menu-search { gap: 6px; }
        .btn-search { min-width: 38px; padding: 0 10px; }
        .btn-search span { display: none; }
        .gallery-modal { padding: 10px; }
        .gallery-slide img { max-height: 60vh; }
        .gallery-credit { display: none; }
        .gallery-foot { justify-content: center; }
        .toast-stack { right: 12px; bottom: 12px; }
    }

    @media (max-width: 560px) {
        .canteen-grid { grid-template-columns: 1fr; }
        .canteen-tag { max-width: 150px; }
    }

    @media (max-width: 420px) {
        .mode-buttons { grid-template-columns: 1fr; }
        .cart-item { align-items: flex-start; }
    }
</style>
@endpush

@section('content')
    <div class="container">
        <section class="hero">
            <div>
                <span class="eyebrow">
                    <i class="fa-solid fa-graduation-cap" aria-hidden="true"></i>
                    Engineering Faculty canteen
                </span>
                <h1>Skip the line. Eat between classes.</h1>
                <p class="hero-lead">Pre-order from four campus canteens, then pick up your meal when it is ready. Sign in with your NIM to check out.</p>
            </div>

            <div class="mode-box">
                <h2><i class="fa-solid fa-utensils" aria-hidden="true"></i> Dining mode</h2>
                <form action="{{ route('order-type.set') }}" method="POST" class="mode-buttons">
                    @csrf
                    <button type="submit" name="order_type" value="dine_in"
                        class="mode-btn {{ $orderType === 'dine_in' ? 'active' : '' }}">
                        <i class="fa-solid fa-utensils" aria-hidden="true"></i> Dine in
                    </button>
                    <button type="submit" name="order_type" value="take_away"
                        class="mode-btn {{ $orderType === 'take_away' ? 'active' : '' }}">
                        <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i> Take away
                    </button>
                </form>
                <p class="mode-help">
                    <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
                    You can change this again before checkout.
                </p>
            </div>

            <svg class="hero-wave" viewBox="0 0 2880 60" preserveAspectRatio="none" aria-hidden="true" focusable="false">
                <path fill="currentColor" d="M0,30 C180,58 360,2 540,30 C720,58 900,2 1080,30 C1260,58 1380,8 1440,30 C1620,58 1800,2 1980,30 C2160,58 2340,2 2520,30 C2700,58 2820,8 2880,30 L2880,60 L0,60 Z"></path>
            </svg>
        </section>

        <section class="section-block">
            <div class="section-head">
                <div>
                    <h2><i class="fa-solid fa-store" aria-hidden="true"></i> Choose a canteen</h2>
                    <p>Four stalls, each with its own kitchen and specialty.</p>
                </div>
                <span class="section-note">{{ $canteens->count() }} partner stalls</span>
            </div>

            @php
                $canteenIcons = [
                    'kantin-pojok' => 'fa-bowl-food',
                    'kantin-bu-lilik' => 'fa-house',
                    'kantin-family' => 'fa-people-group',
                    'kantin-pakde' => 'fa-drumstick-bite',
                ];
                $canteenQuery = ['category' => $selectedCategory, 'sort' => $sort];

                if ($search !== '') {
                    $canteenQuery['q'] = $search;
                }
            @endphp

            <div class="canteen-grid">
                <a href="{{ route('home', array_merge($canteenQuery, ['canteen' => 'all'])) }}"
                   class="canteen-card is-all {{ $allCanteens ? 'active' : '' }}">
                    <div class="canteen-top">
                        <span class="canteen-icon">
                            <i class="fa-solid fa-layer-group" aria-hidden="true"></i>
                        </span>
                        <span class="canteen-tag">All stalls</span>
                    </div>
                    <h3>All Canteen</h3>
                    <div class="canteen-meta">
                        <span>
                            <i class="fa-solid fa-store" aria-hidden="true"></i>
                            {{ $canteens->count() }} partner stalls
                        </span>
                        <span>
                            <i class="fa-solid fa-clock" aria-hidden="true"></i>
                            One combined menu
                        </span>
                    </div>
                    <p class="canteen-desc">Browse every dish and drink from all four campus kitchens in one place.</p>
                    <span class="canteen-cta">
                        {{ $allCanteens ? 'Viewing all menus' : 'Browse all menus' }}
                        <i class="fa-solid {{ $allCanteens ? 'fa-check' : 'fa-arrow-right' }}" aria-hidden="true"></i>
                    </span>
                </a>

                @foreach ($canteens as $canteen)
                    @php
                        $isActive = $selectedCanteen && $selectedCanteen->id === $canteen->id;
                        $canteenIcon = $canteenIcons[$canteen->slug] ?? 'fa-store';
                    @endphp
                    <a href="{{ route('home', array_merge($canteenQuery, ['canteen' => $canteen->slug])) }}"
                       class="canteen-card {{ $isActive ? 'active' : '' }}">
                        <div class="canteen-top">
                            <span class="canteen-icon">
                                <i class="fa-solid {{ $canteenIcon }}" aria-hidden="true"></i>
                            </span>
                            <span class="canteen-tag">{{ $canteen->badge_label }}</span>
                        </div>
                        <h3>{{ $canteen->name }}</h3>
                        <span class="canteen-status {{ $canteen->is_open ? 'is-open' : 'is-closed' }}">
                            <i class="fa-solid {{ $canteen->is_open ? 'fa-door-open' : 'fa-door-closed' }}" aria-hidden="true"></i>
                            {{ $canteen->is_open ? 'Open' : 'Closed' }}
                        </span>
                        <div class="canteen-meta">
                            <span>
                                <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                                {{ $canteen->location }}
                            </span>
                            <span>
                                <i class="fa-solid fa-clock" aria-hidden="true"></i>
                                {{ $canteen->open_hours }}
                            </span>
                        </div>
                        <p class="canteen-desc">{{ $canteen->description }}</p>
                        <span class="canteen-cta">
                            {{ $isActive ? 'Viewing menu' : 'View menu' }}
                            <i class="fa-solid {{ $isActive ? 'fa-check' : 'fa-arrow-right' }}" aria-hidden="true"></i>
                        </span>
                    </a>
                @endforeach
            </div>
        </section>

        <div class="workspace">
            <section class="card menu-panel" id="menu-section">
                <div class="section-head">
                    <div>
                        <h2>
                            <i class="fa-solid {{ $allCanteens ? 'fa-layer-group' : 'fa-bowl-food' }}" aria-hidden="true"></i>
                            {{ $allCanteens ? 'All canteen menu' : ($selectedCanteen ? $selectedCanteen->name . ' menu' : 'Menu') }}
                        </h2>
                        <p>{{ $allCanteens ? 'Every dish and drink from all four stalls, in one combined menu.' : ($selectedCanteen?->description ?? 'Browse the menu below.') }}</p>
                    </div>
                    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                        @if ($selectedCanteen)
                            <a href="{{ route('canteens.show', $selectedCanteen) }}" class="btn btn-outline btn-sm">
                                <i class="fa-solid fa-store" aria-hidden="true"></i> Canteen page
                            </a>
                        @endif
                        <span class="section-note">
                            @if ($menus->total())
                                {{ $menus->firstItem() }}&ndash;{{ $menus->lastItem() }} of {{ $menus->total() }} items
                            @else
                                0 items
                            @endif
                        </span>
                    </div>
                </div>

                @php
                    $categoryIcons = [
                        'All' => 'fa-layer-group',
                        'Main Meals' => 'fa-bowl-food',
                        'Snacks' => 'fa-cookie-bite',
                        'Drinks' => 'fa-mug-saucer',
                    ];
                    $sortOptions = [
                        'best_selling' => ['label' => 'Best selling', 'icon' => 'fa-ranking-star'],
                        'price_low' => ['label' => 'Lowest price', 'icon' => 'fa-arrow-down-short-wide'],
                        'price_high' => ['label' => 'Highest price', 'icon' => 'fa-arrow-up-wide-short'],
                    ];
                    $menuQuery = [
                        'canteen' => $allCanteens ? 'all' : $selectedCanteen?->slug,
                        'category' => $selectedCategory,
                        'sort' => $sort,
                    ];

                    if ($search !== '') {
                        $menuQuery['q'] = $search;
                    }

                    if ($showFavorites) {
                        $menuQuery['favorites'] = 1;
                    }

                    $favoriteToggleQuery = $menuQuery;
                    if ($showFavorites) {
                        unset($favoriteToggleQuery['favorites']);
                    } else {
                        $favoriteToggleQuery['favorites'] = 1;
                    }

                    $clearSearchQuery = $menuQuery;
                    unset($clearSearchQuery['q']);
                @endphp

                <form class="menu-search" action="{{ route('home') }}" method="GET" role="search" data-menu-search>
                    <input type="hidden" name="canteen" value="{{ $allCanteens ? 'all' : $selectedCanteen?->slug }}">
                    <input type="hidden" name="category" value="{{ $selectedCategory }}">
                    <input type="hidden" name="sort" value="{{ $sort }}">
                    @if ($showFavorites)
                        <input type="hidden" name="favorites" value="1">
                    @endif
                    <div class="search-field">
                        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                        <input type="search" name="q" value="{{ $search }}" placeholder="Search menus or drinks..." aria-label="Search menus" autocomplete="off">
                        @if ($search !== '')
                            <a href="{{ route('home', $clearSearchQuery) }}" class="search-clear" aria-label="Clear search">
                                <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                            </a>
                        @endif
                    </div>
                    <button type="submit" class="btn-search" aria-label="Search menus">
                        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i> <span>Search</span>
                    </button>
                </form>

                @if ($search !== '')
                    <div class="search-note">
                        <i class="fa-solid fa-filter" aria-hidden="true"></i>
                        <span>Showing results for &ldquo;{{ $search }}&rdquo;</span>
                    </div>
                @endif

                <div class="menu-toolbar">
                    <div class="filter-tabs" aria-label="Menu categories">
                        @foreach (['All', 'Main Meals', 'Snacks', 'Drinks'] as $cat)
                            <a href="{{ route('home', array_merge($menuQuery, ['category' => $cat])) }}"
                               class="tab {{ $selectedCategory === $cat ? 'active' : '' }}">
                                <i class="fa-solid {{ $categoryIcons[$cat] }}" aria-hidden="true"></i>
                                {{ $cat }}
                            </a>
                        @endforeach
                    </div>

                    <div class="sort-bar" aria-label="Sort and filter menus">
                        <a href="{{ route('home', $favoriteToggleQuery) }}"
                           class="sort-pill {{ $showFavorites ? 'is-active' : '' }}">
                            <i class="fa-{{ $showFavorites ? 'solid' : 'regular' }} fa-heart" aria-hidden="true"></i>
                            Favorites{{ count($favoriteIds) ? ' (' . count($favoriteIds) . ')' : '' }}
                        </a>
                        <span class="sort-label"><i class="fa-solid fa-arrow-down-wide-short" aria-hidden="true"></i> Sort</span>
                        @foreach ($sortOptions as $key => $option)
                            <a href="{{ route('home', array_merge($menuQuery, ['sort' => $key])) }}"
                               class="sort-pill {{ $sort === $key ? 'is-active' : '' }}">
                                <i class="fa-solid {{ $option['icon'] }}" aria-hidden="true"></i>
                                {{ $option['label'] }}
                            </a>
                        @endforeach
                    </div>
                </div>

                @php
                    $imageUrl = fn ($path) => \Illuminate\Support\Str::startsWith($path, ['http://', 'https://'])
                        ? $path
                        : '/' . ltrim($path, '/');
                @endphp

                <div class="menu-grid">
                    @forelse ($menus as $menu)
                        @php
                            $soldOut = $menu->stock <= 0;
                            $inCart = $cart[$menu->id]['qty'] ?? 0;
                            $atLimit = !$soldOut && $inCart >= $menu->stock;
                            $stockClass = $soldOut ? 'is-empty' : ($menu->stock <= 5 ? 'is-low' : '');
                            $primaryPath = $menu->images->first()?->path ?? $menu->image_url;
                            $gallery = $menu->images->pluck('path')->map($imageUrl)->take(3)->values();

                            if ($gallery->isEmpty() && $menu->image_url) {
                                $gallery = collect([$imageUrl($menu->image_url)]);
                            }

                            $primaryImage = $gallery->first();
                            $thumbImage = $primaryPath
                                ? $imageUrl(\App\Support\ImageUploader::thumb($primaryPath))
                                : null;
                            $averageRating = $menu->ratings_count > 0 ? round((float) $menu->average_rating, 1) : null;
                            $userRating = $userRatings[$menu->id] ?? null;
                            $starFill = $userRating ?: ($averageRating !== null ? (int) round($averageRating) : 0);
                            $canteenClosed = !$menu->canteen->is_open;
                            $isFavorite = in_array($menu->id, $favoriteIds, true);
                            $menuReviews = $reviewsByMenu[$menu->id] ?? collect();
                        @endphp

                        <article class="menu-card {{ $soldOut ? 'is-sold-out' : '' }}"
                                 data-menu-id="{{ $menu->id }}"
                                 data-stock="{{ $menu->stock }}"
                                 data-in-cart="{{ $inCart }}"
                                 data-canteen-open="{{ $canteenClosed ? '0' : '1' }}">
                            <button type="button"
                                    class="menu-fav {{ $isFavorite ? 'is-favorite' : '' }}"
                                    data-favorite-url="{{ route('menus.favorite', $menu) }}"
                                    data-favorite-menu="{{ $menu->id }}"
                                    aria-pressed="{{ $isFavorite ? 'true' : 'false' }}"
                                    aria-label="{{ $isFavorite ? 'Remove ' . $menu->name . ' from favorites' : 'Save ' . $menu->name . ' to favorites' }}"
                                    title="{{ $isFavorite ? 'Remove from favorites' : 'Save to favorites' }}">
                                <i class="fa-{{ $isFavorite ? 'solid' : 'regular' }} fa-heart" aria-hidden="true"></i>
                            </button>

                            @if ($primaryImage)
                                <button type="button"
                                        class="menu-thumb {{ $soldOut ? 'is-sold-out' : '' }}"
                                        data-gallery="{{ $gallery->implode('|') }}"
                                        data-gallery-title="{{ $menu->name }} — {{ $menu->canteen->name }}"
                                        aria-label="View {{ $gallery->count() }} photos of {{ $menu->name }}">
                                    <img src="{{ $thumbImage }}"
                                         alt="{{ $menu->name }} at {{ $menu->canteen->name }}"
                                         loading="lazy"
                                         width="800"
                                         height="500">
                                    <span class="menu-thumb-count">
                                        <i class="fa-solid fa-images" aria-hidden="true"></i>
                                        {{ $gallery->count() }}
                                    </span>
                                </button>
                            @else
                                <div class="menu-thumb is-placeholder" aria-hidden="true">
                                    <span class="menu-thumb-placeholder">
                                        <i class="fa-solid {{ $categoryIcons[$menu->category] ?? 'fa-utensils' }}"></i>
                                    </span>
                                </div>
                            @endif

                            @if ($soldOut)
                                <span class="stock-stamp">Habis</span>
                            @endif

                            <div>
                                <div class="menu-card-top">
                                    <span class="menu-cat">
                                        <i class="fa-solid {{ $categoryIcons[$menu->category] ?? 'fa-utensils' }}" aria-hidden="true"></i>
                                        {{ $menu->category }}
                                    </span>
                                    @if (($menu->sold_count ?? 0) > 0)
                                        <span class="menu-sold">
                                            <i class="fa-solid fa-fire" aria-hidden="true"></i>
                                            {{ $menu->sold_count }} sold
                                        </span>
                                    @endif
                                </div>
                                <h4 class="menu-title">{{ $menu->name }}</h4>
                                @if ($allCanteens)
                                    <span class="menu-canteen">
                                        <i class="fa-solid fa-store" aria-hidden="true"></i>
                                        {{ $menu->canteen->name }}
                                    </span>
                                @endif
                                <p class="menu-note">{{ $menu->description }}</p>

                                <div class="menu-rating"
                                     data-rating-menu="{{ $menu->id }}"
                                     data-user-rating="{{ $userRating }}">
                                    <div class="rating-stars" role="group" aria-label="Rate {{ $menu->name }}">
                                        @for ($star = 1; $star <= 5; $star++)
                                            <button type="button"
                                                    class="rating-star {{ $star <= $starFill ? 'is-filled' : '' }}"
                                                    data-rating-value="{{ $star }}"
                                                    data-rate-url="{{ route('menus.rate', $menu) }}"
                                                    title="Rate {{ $star }} star{{ $star > 1 ? 's' : '' }}"
                                                    aria-label="Rate {{ $star }} out of 5">
                                                <i class="fa-regular fa-star star-empty" aria-hidden="true"></i>
                                                <i class="fa-solid fa-star star-full" aria-hidden="true"></i>
                                            </button>
                                        @endfor
                                    </div>
                                    <span class="rating-summary">
                                        @if ($averageRating !== null)
                                            <span class="rating-average">{{ number_format($averageRating, 1) }}</span>
                                            <span class="rating-count">({{ $menu->ratings_count }})</span>
                                        @else
                                            <span class="rating-average is-new">New</span>
                                            <span class="rating-count">no ratings</span>
                                        @endif
                                    </span>
                                </div>

                                @if ($menuReviews->isNotEmpty())
                                    <details class="menu-reviews">
                                        <summary>
                                            <i class="fa-solid fa-comment-dots" aria-hidden="true"></i>
                                            Reviews <span class="review-count">({{ $menuReviews->count() }})</span>
                                        </summary>
                                        <div class="review-list">
                                            @foreach ($menuReviews->take(3) as $review)
                                                <div class="review-item">
                                                    <div class="review-item-head">
                                                        <strong>{{ $review->reviewer_name ?: 'Student' }}</strong>
                                                        <span>{{ $review->created_at->format('d M') }}</span>
                                                    </div>
                                                    <span class="review-item-stars" aria-label="{{ $review->rating }} out of 5">
                                                        @for ($i = 1; $i <= 5; $i++)
                                                            <i class="fa-solid fa-star" aria-hidden="true"></i>
                                                        @endfor
                                                    </span>
                                                    @if ($review->comment)
                                                        <p>{{ $review->comment }}</p>
                                                    @endif
                                                    @if ($review->photo_path)
                                                        <img src="{{ $imageUrl($review->photo_path) }}" alt="Review photo for {{ $menu->name }}" loading="lazy">
                                                    @endif
                                                    @if ($review->owner_reply)
                                                        <p class="owner-reply"><strong>Owner:</strong> {{ $review->owner_reply }}</p>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    </details>
                                @endif

                                <details class="menu-reviews">
                                    <summary>
                                        <i class="fa-solid fa-pen" aria-hidden="true"></i>
                                        Write a review
                                    </summary>
                                    <form action="{{ route('menus.review', $menu) }}" method="POST" enctype="multipart/form-data" class="review-form">
                                        @csrf
                                        <div>
                                            <label for="review-rating-{{ $menu->id }}">Rating</label>
                                            <select id="review-rating-{{ $menu->id }}" name="rating" required>
                                                @for ($rating = 5; $rating >= 1; $rating--)
                                                    <option value="{{ $rating }}" @selected((int) ($userRating ?? 5) === $rating)>{{ $rating }} star{{ $rating > 1 ? 's' : '' }}</option>
                                                @endfor
                                            </select>
                                        </div>
                                        <div>
                                            <label for="review-comment-{{ $menu->id }}">Your review</label>
                                            <textarea id="review-comment-{{ $menu->id }}" name="comment" maxlength="600" required placeholder="Tell other students what you liked..."></textarea>
                                        </div>
                                        <div>
                                            <label for="review-photo-{{ $menu->id }}">Photo <span style="font-weight:400;text-transform:none;">(optional)</span></label>
                                            <input id="review-photo-{{ $menu->id }}" type="file" name="photo" accept="image/jpeg,image/png,image/webp">
                                            <span class="form-hint">JPG, PNG, or WebP &middot; max. 2 MB. Reviews appear after owner approval.</span>
                                        </div>
                                        <button type="submit" class="btn btn-primary btn-sm">
                                            <i class="fa-solid fa-paper-plane" aria-hidden="true"></i> Submit review
                                        </button>
                                    </form>
                                </details>
                            </div>

                            <span class="stock-line {{ $canteenClosed ? 'is-closed' : $stockClass }}">
                                <i class="fa-solid {{ $canteenClosed ? 'fa-door-closed' : ($soldOut ? 'fa-ban' : 'fa-box') }}" aria-hidden="true"></i>
                                @if ($canteenClosed)
                                    Stall closed &mdash; not accepting orders
                                @else
                                    {{ $soldOut ? 'Stok habis' : $menu->stock . ' porsi tersedia' }}
                                @endif
                            </span>

                            <div class="menu-footer">
                                <span class="menu-price mono">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>

                                <div class="add-slot">
                                    @if ($canteenClosed)
                                        <button type="button" class="btn-add" disabled>
                                            <i class="fa-solid fa-door-closed" aria-hidden="true"></i> Closed
                                        </button>
                                    @elseif ($soldOut)
                                        <button type="button" class="btn-add" disabled>
                                            <i class="fa-solid fa-ban" aria-hidden="true"></i> Habis
                                        </button>
                                    @elseif ($atLimit)
                                        <button type="button" class="btn-add" disabled>
                                            <i class="fa-solid fa-check" aria-hidden="true"></i> Max
                                        </button>
                                    @else
                                        <form action="{{ route('cart.add') }}" method="POST" data-cart-form>
                                            @csrf
                                            <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                                            <button type="submit" class="btn-add">
                                                <i class="fa-solid fa-plus" aria-hidden="true"></i> Add
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="empty-state menu-empty">
                            <i class="fa-solid fa-utensils" aria-hidden="true"></i>
                            @if ($search !== '')
                                <strong>No menus match &ldquo;{{ $search }}&rdquo;</strong>
                                Try another keyword, or clear the search field.
                            @else
                                <strong>No menus in this category</strong>
                                Try another category or pick a different canteen.
                            @endif
                        </div>
                    @endforelse
                </div>

                <div class="menu-pager">
                    <span class="pager-info">
                        @if ($menus->total())
                            Page {{ $menus->currentPage() }} of {{ $menus->lastPage() }} &middot; 9 menus per page
                        @else
                            Nothing to show yet
                        @endif
                    </span>
                    {{ $menus->links('vendor.pagination.flat') }}
                </div>
            </section>

            <aside class="card cart-panel" id="cart">
                @include('partials.cart-panel')
            </aside>
        </div>
    </div>

    <div class="gallery-modal"
         id="gallery-modal"
         role="dialog"
         aria-modal="true"
         aria-labelledby="gallery-title"
         hidden>
        <div class="gallery-backdrop" data-gallery-close></div>
        <div class="gallery-dialog">
            <div class="gallery-head">
                <h3 id="gallery-title">Menu photos</h3>
                <button type="button" class="gallery-close" data-gallery-close aria-label="Close photo viewer">
                    <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                </button>
            </div>
            <div class="gallery-stage">
                <button type="button" class="gallery-nav is-prev" id="gallery-prev" aria-label="Previous photo">
                    <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
                </button>
                <div class="gallery-viewport">
                    <div class="gallery-track" id="gallery-track"></div>
                </div>
                <button type="button" class="gallery-nav is-next" id="gallery-next" aria-label="Next photo">
                    <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                </button>
            </div>
            <div class="gallery-foot">
                <span class="gallery-counter" id="gallery-counter">1 / 1</span>
                <div class="gallery-dots" id="gallery-dots"></div>
                <span class="gallery-credit">Photos: Unsplash &amp; Wikimedia Commons</span>
            </div>
        </div>
    </div>

    <div class="toast-stack" id="toast-stack" role="status" aria-live="polite" aria-atomic="false"></div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        sessionStorage.removeItem('campusbites_scroll_y');

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const cartAddUrl = @json(route('cart.add'));
        const toastStack = document.getElementById('toast-stack');
        const cartPanel = document.getElementById('cart');
        const galleryModal = document.getElementById('gallery-modal');
        const galleryTrack = document.getElementById('gallery-track');
        const galleryTitle = document.getElementById('gallery-title');
        const galleryCounter = document.getElementById('gallery-counter');
        const galleryDots = document.getElementById('gallery-dots');
        const galleryPrev = document.getElementById('gallery-prev');
        const galleryNext = document.getElementById('gallery-next');

        let menuRequest = null;
        let galleryImages = [];
        let galleryIndex = 0;
        let galleryTrigger = null;

        function showToast(message, type) {
            if (!message || !toastStack) {
                return;
            }

            const toast = document.createElement('div');
            toast.className = 'cb-toast' + (type === 'error' ? ' is-error' : '');
            toast.innerHTML = '<i class="fa-solid ' + (type === 'error' ? 'fa-circle-exclamation' : 'fa-circle-check') + '" aria-hidden="true"></i><span></span>';
            toast.querySelector('span').textContent = message;
            toastStack.appendChild(toast);

            while (toastStack.children.length > 3) {
                toastStack.firstElementChild.remove();
            }

            window.setTimeout(function () {
                toast.remove();
            }, 4200);
        }

        function errorMessage(data) {
            if (data && data.errors) {
                const first = Object.values(data.errors)[0];
                if (Array.isArray(first) && first.length) {
                    return first[0];
                }
                if (typeof first === 'string') {
                    return first;
                }
            }

            if (data && data.message) {
                return data.message;
            }

            return 'Something went wrong. Please try again.';
        }

        function updateCart(data) {
            if (!data) {
                return;
            }

            if (typeof data.item_count === 'number') {
                document.querySelectorAll('.cart-count').forEach(function (element) {
                    element.textContent = data.item_count;
                });
            }

            if (data.cart_html && cartPanel) {
                cartPanel.innerHTML = data.cart_html;
            }

            if (Array.isArray(data.menu_states)) {
                data.menu_states.forEach(updateMenuState);
            }
        }

        function addFormMarkup(menuId) {
            return '<form action="' + cartAddUrl + '" method="POST" data-cart-form>' +
                '<input type="hidden" name="_token" value="' + csrfToken + '">' +
                '<input type="hidden" name="menu_id" value="' + Number(menuId) + '">' +
                '<button type="submit" class="btn-add"><i class="fa-solid fa-plus" aria-hidden="true"></i> Add</button>' +
                '</form>';
        }

        function updateMenuState(state) {
            if (!state || !state.menu_id) {
                return;
            }

            const card = document.querySelector('.menu-card[data-menu-id="' + Number(state.menu_id) + '"]');

            if (!card) {
                return;
            }

            card.dataset.stock = state.stock;
            card.dataset.inCart = state.in_cart;
            card.dataset.canteenOpen = state.canteen_open ? '1' : '0';

            const slot = card.querySelector('.add-slot');

            if (!slot) {
                return;
            }

            if (!state.canteen_open) {
                slot.innerHTML = '<button type="button" class="btn-add" disabled><i class="fa-solid fa-door-closed" aria-hidden="true"></i> Closed</button>';
            } else if (state.sold_out) {
                slot.innerHTML = '<button type="button" class="btn-add" disabled><i class="fa-solid fa-ban" aria-hidden="true"></i> Habis</button>';
            } else if (state.at_limit) {
                slot.innerHTML = '<button type="button" class="btn-add" disabled><i class="fa-solid fa-check" aria-hidden="true"></i> Max</button>';
            } else {
                slot.innerHTML = addFormMarkup(state.menu_id);
            }
        }

        async function sendCartForm(form, submitter) {
            const button = (submitter && submitter.matches('button'))
                ? submitter
                : form.querySelector('button[type="submit"]');

            if (button) {
                button.disabled = true;
            }

            form.classList.add('is-pending');

            try {
                const response = await fetch(form.getAttribute('action') || window.location.href, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: new FormData(form),
                    credentials: 'same-origin'
                });

                const data = await response.json().catch(function () {
                    return null;
                });

                if (!data) {
                    showToast('The page session may have expired. Please refresh and try again.', 'error');
                    return;
                }

                updateCart(data);

                if (!response.ok || data.ok === false) {
                    showToast(errorMessage(data), 'error');
                    return;
                }

                if (data.message) {
                    showToast(data.message, data.type === 'error' ? 'error' : 'success');
                }
            } catch (error) {
                showToast('Could not update the cart. Check your connection and try again.', 'error');
            } finally {
                if (button) {
                    button.disabled = false;
                }

                form.classList.remove('is-pending');
            }
        }

        async function swapMenuSection(url, shouldScroll, focusSearch, pushHistory) {
            const section = document.getElementById('menu-section');

            if (!section) {
                window.location.href = url;
                return;
            }

            if (menuRequest) {
                menuRequest.abort();
            }

            const controller = new AbortController();
            menuRequest = controller;
            section.setAttribute('aria-busy', 'true');

            try {
                const response = await fetch(url, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'text/html'
                    },
                    credentials: 'same-origin',
                    signal: controller.signal
                });

                if (!response.ok) {
                    window.location.href = url;
                    return;
                }

                const htmlText = await response.text();
                const doc = new DOMParser().parseFromString(htmlText, 'text/html');
                const nextSection = doc.getElementById('menu-section');
                const nextCanteenGrid = doc.querySelector('.canteen-grid');
                const currentCanteenGrid = document.querySelector('.canteen-grid');

                if (!nextSection) {
                    window.location.href = url;
                    return;
                }

                if (nextCanteenGrid && currentCanteenGrid) {
                    currentCanteenGrid.innerHTML = nextCanteenGrid.innerHTML;
                }

                section.innerHTML = nextSection.innerHTML;
                section.classList.remove('menu-slide-enter');
                void section.offsetWidth;
                section.classList.add('menu-slide-enter');

                if (pushHistory !== false) {
                    window.history.pushState({}, '', url);
                }

                if (focusSearch) {
                    const input = section.querySelector('input[name="q"]');

                    if (input) {
                        input.focus();
                        const length = input.value.length;
                        input.setSelectionRange(length, length);
                    }
                }

                if (shouldScroll) {
                    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                    section.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
                }
            } catch (error) {
                if (error.name !== 'AbortError') {
                    window.location.href = url;
                }
            } finally {
                if (menuRequest === controller) {
                    menuRequest = null;
                }

                section.removeAttribute('aria-busy');
            }
        }

        function openGallery(trigger) {
            if (!galleryModal || !galleryTrack) {
                return;
            }

            const images = (trigger.dataset.gallery || '').split('|').filter(Boolean).slice(0, 3);

            if (!images.length) {
                return;
            }

            galleryImages = images;
            galleryIndex = 0;
            galleryTrigger = trigger;

            galleryTitle.textContent = trigger.dataset.galleryTitle || 'Menu photos';
            galleryTrack.innerHTML = '';
            galleryTrack.style.transition = 'none';
            galleryTrack.style.transform = 'translateX(0)';
            galleryDots.innerHTML = '';

            images.forEach(function (src, index) {
                const slide = document.createElement('div');
                slide.className = 'gallery-slide';

                const image = document.createElement('img');
                image.src = src;
                image.alt = (trigger.dataset.galleryTitle || 'Menu') + ' photo ' + (index + 1);
                image.loading = index === 0 ? 'eager' : 'lazy';

                slide.appendChild(image);
                galleryTrack.appendChild(slide);
            });

            if (images.length > 1) {
                images.forEach(function (src, index) {
                    const dot = document.createElement('button');
                    dot.type = 'button';
                    dot.className = 'gallery-dot';
                    dot.setAttribute('aria-label', 'Show photo ' + (index + 1));
                    dot.addEventListener('click', function () {
                        showGallerySlide(index);
                    });
                    galleryDots.appendChild(dot);
                });
            }

            galleryPrev.hidden = images.length < 2;
            galleryNext.hidden = images.length < 2;
            galleryModal.hidden = false;
            document.body.classList.add('gallery-open');

            void galleryTrack.offsetWidth;
            galleryTrack.style.transition = '';
            showGallerySlide(0);

            const closeButton = galleryModal.querySelector('.gallery-close');

            if (closeButton) {
                closeButton.focus();
            }
        }

        function showGallerySlide(index) {
            if (!galleryImages.length || !galleryTrack) {
                return;
            }

            galleryIndex = (index + galleryImages.length) % galleryImages.length;
            galleryTrack.style.transform = 'translateX(-' + (galleryIndex * 100) + '%)';
            galleryCounter.textContent = (galleryIndex + 1) + ' / ' + galleryImages.length;

            galleryDots.querySelectorAll('.gallery-dot').forEach(function (dot, dotIndex) {
                const active = dotIndex === galleryIndex;
                dot.classList.toggle('is-active', active);
                dot.setAttribute('aria-pressed', active ? 'true' : 'false');
            });
        }

        function closeGallery() {
            if (!galleryModal || galleryModal.hidden) {
                return;
            }

            galleryModal.hidden = true;
            document.body.classList.remove('gallery-open');
            galleryTrack.innerHTML = '';
            galleryDots.innerHTML = '';
            galleryImages = [];

            if (galleryTrigger) {
                galleryTrigger.focus();
                galleryTrigger = null;
            }
        }

        document.addEventListener('submit', function (event) {
            const cartForm = event.target.closest('form[data-cart-form]');

            if (cartForm) {
                event.preventDefault();
                sendCartForm(cartForm, event.submitter);
                return;
            }

            const searchForm = event.target.closest('form[data-menu-search]');

            if (searchForm) {
                event.preventDefault();

                const url = new URL(searchForm.getAttribute('action') || window.location.href, window.location.href);
                const params = new URLSearchParams();

                new FormData(searchForm).forEach(function (value, key) {
                    const text = String(value).trim();

                    if (text !== '') {
                        params.set(key, text);
                    }
                });

                url.search = params.toString();
                swapMenuSection(url.toString(), false, true);
            }
        });

        document.addEventListener('click', function (event) {
            const galleryTriggerButton = event.target.closest('.menu-thumb[data-gallery]');

            if (galleryTriggerButton) {
                event.preventDefault();
                openGallery(galleryTriggerButton);
                return;
            }

            if (event.target.closest('[data-gallery-close]')) {
                closeGallery();
                return;
            }

            if (event.target.closest('#gallery-prev')) {
                showGallerySlide(galleryIndex - 1);
                return;
            }

            if (event.target.closest('#gallery-next')) {
                showGallerySlide(galleryIndex + 1);
                return;
            }

            const favoriteButton = event.target.closest('.menu-fav');

            if (favoriteButton) {
                event.preventDefault();
                toggleFavorite(favoriteButton);
                return;
            }

            const star = event.target.closest('.rating-star');

            if (star) {
                event.preventDefault();
                submitRating(star);
                return;
            }

            const canteenLink = event.target.closest('.canteen-grid a.canteen-card');
            const tabLink = event.target.closest('#menu-section .filter-tabs a.tab');
            const sortLink = event.target.closest('#menu-section .sort-bar a.sort-pill');
            const pagerLink = event.target.closest('#menu-section .pager a');
            const searchClear = event.target.closest('#menu-section .search-clear');
            const targetLink = canteenLink || tabLink || sortLink || pagerLink || searchClear;

            if (!targetLink || !targetLink.href || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
                return;
            }

            event.preventDefault();
            swapMenuSection(targetLink.href, Boolean(pagerLink), Boolean(searchClear));
        });

        async function toggleFavorite(button) {
            const url = button.dataset.favoriteUrl;

            if (!url || button.classList.contains('is-pending')) {
                return;
            }

            button.classList.add('is-pending');

            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    credentials: 'same-origin'
                });

                const data = await response.json().catch(function () {
                    return null;
                });

                if (!response.ok || !data) {
                    showToast(errorMessage(data), 'error');
                    return;
                }

                const isFavorite = Boolean(data.favorite);
                button.classList.toggle('is-favorite', isFavorite);
                button.setAttribute('aria-pressed', isFavorite ? 'true' : 'false');
                button.setAttribute('aria-label', (isFavorite ? 'Remove ' : 'Save ') + 'to favorites');
                button.setAttribute('title', isFavorite ? 'Remove from favorites' : 'Save to favorites');

                const icon = button.querySelector('i');
                if (icon) {
                    icon.className = (isFavorite ? 'fa-solid' : 'fa-regular') + ' fa-heart';
                }

                if (data.message) {
                    showToast(data.message, 'success');
                }
            } catch (error) {
                showToast('Could not update favorites. Check your connection and try again.', 'error');
            } finally {
                button.classList.remove('is-pending');
            }
        }

        async function submitRating(star) {
            const group = star.closest('.menu-rating');
            const value = Number(star.dataset.ratingValue);
            const url = star.dataset.rateUrl;

            if (!group || !url || !value || group.classList.contains('is-pending')) {
                return;
            }

            group.classList.add('is-pending');

            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ rating: value }),
                    credentials: 'same-origin'
                });

                const data = await response.json().catch(function () {
                    return null;
                });

                if (!response.ok || !data || data.ok === false) {
                    showToast(errorMessage(data), 'error');
                    return;
                }

                group.dataset.userRating = data.user_rating;

                group.querySelectorAll('.rating-star').forEach(function (button) {
                    const filled = Number(button.dataset.ratingValue) <= Number(data.user_rating);
                    button.classList.toggle('is-filled', filled);
                    button.classList.remove('is-preview');
                });

                const average = group.querySelector('.rating-average');
                const count = group.querySelector('.rating-count');

                if (average) {
                    average.classList.remove('is-new');
                    average.textContent = Number(data.average || 0).toFixed(1);
                }

                if (count) {
                    count.textContent = '(' + data.count + ')';
                }

                if (data.message) {
                    showToast(data.message, 'success');
                }
            } catch (error) {
                showToast('Could not save your rating. Please try again.', 'error');
            } finally {
                group.classList.remove('is-pending');
            }
        }

        document.addEventListener('mouseover', function (event) {
            const star = event.target.closest('.rating-stars .rating-star');

            if (!star) {
                return;
            }

            const value = Number(star.dataset.ratingValue);
            star.parentElement.querySelectorAll('.rating-star').forEach(function (button) {
                button.classList.toggle('is-preview', Number(button.dataset.ratingValue) <= value);
            });
        });

        document.addEventListener('mouseout', function (event) {
            const star = event.target.closest('.rating-stars .rating-star');

            if (!star) {
                return;
            }

            star.parentElement.querySelectorAll('.rating-star').forEach(function (button) {
                button.classList.remove('is-preview');
            });
        });

        document.addEventListener('keydown', function (event) {
            if (!galleryModal || galleryModal.hidden) {
                return;
            }

            if (event.key === 'Escape') {
                event.preventDefault();
                closeGallery();
                return;
            }

            if (event.key === 'ArrowLeft') {
                event.preventDefault();
                showGallerySlide(galleryIndex - 1);
                return;
            }

            if (event.key === 'ArrowRight') {
                event.preventDefault();
                showGallerySlide(galleryIndex + 1);
                return;
            }

            if (event.key !== 'Tab') {
                return;
            }

            const focusable = Array.from(galleryModal.querySelectorAll('button')).filter(function (element) {
                return !element.hidden && !element.disabled;
            });

            if (!focusable.length) {
                return;
            }

            const first = focusable[0];
            const last = focusable[focusable.length - 1];

            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        });

        window.addEventListener('popstate', function () {
            swapMenuSection(window.location.href, false, false, false);
        });
    });
</script>
@endpush
