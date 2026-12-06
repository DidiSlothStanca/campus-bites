@extends('layouts.app')

@section('title', $canteen->name . ' Owner Dashboard — CampusBites')

@push('styles')
<style>
    .notif-banner {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        margin-bottom: 16px;
        padding: 11px 14px;
        border: 1px solid var(--gold-border);
        border-left: 4px solid var(--gold);
        border-radius: 0 6px 6px 0;
        background: var(--gold-soft);
        color: var(--gold-ink);
        font-size: 12.5px;
        line-height: 1.5;
    }

    .notif-banner i { margin-top: 3px; color: var(--gold); font-size: 12px; }
    .notif-banner strong { font-weight: 700; }

    .stats-strip {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
        margin-bottom: 18px;
    }

    .stat-card {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
        padding: 12px 14px;
        border: 1px solid var(--border);
        border-radius: 8px;
        background: var(--surface);
    }

    .stat-icon {
        display: grid;
        place-items: center;
        width: 34px;
        height: 34px;
        flex-shrink: 0;
        border-radius: 6px;
        background: var(--tint-rose-strong);
        color: var(--accent);
        font-size: 13px;
    }

    .stat-card strong { display: block; color: var(--heading); font-size: 18px; font-weight: 700; line-height: 1.1; }
    .stat-card span { display: block; margin-top: 1px; color: var(--muted); font-size: 11px; }
    .stat-card.is-warning .stat-icon { background: var(--gold-soft); color: var(--gold); }
    .stat-card.is-danger .stat-icon { background: var(--danger-bg); color: var(--danger-fg); }

    .dash-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.12fr) minmax(0, 1fr);
        gap: 18px;
        align-items: start;
    }

    .dash-card { padding: 18px; min-width: 0; }

    .dash-card > .section-head { margin-bottom: 12px; }
    .dash-card > .section-head h2 { font-size: 16px; }

    .order-box {
        padding: 13px;
        margin-bottom: 10px;
        border: 1px solid var(--border);
        border-radius: 6px;
        background: var(--surface);
    }

    .order-box:last-child { margin-bottom: 0; }
    .order-box:hover { border-color: var(--border-strong); }

    .order-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
    }

    .order-code { color: var(--heading); font-size: 12px; font-weight: 600; }
    .order-name { color: var(--heading); font-size: 14px; font-weight: 700; }

    .order-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 3px 11px;
        margin-top: 5px;
        color: var(--muted);
        font-size: 11.5px;
    }

    .order-meta span { display: inline-flex; align-items: flex-start; gap: 4px; }
    .order-meta i { margin-top: 2px; color: var(--icon-muted); font-size: 10px; }
    .order-meta strong { color: var(--heading); font-weight: 600; }

    .status-form { display: flex; align-items: center; gap: 5px; flex-shrink: 0; flex-wrap: wrap; }

    .status-form select {
        width: auto;
        padding: 6px 7px;
        border: 1px solid var(--border);
        border-radius: 4px;
        background: var(--surface);
        color: var(--heading);
        font-size: 11.5px;
        font-weight: 600;
    }

    .order-items {
        list-style: none;
        margin: 9px 0 0;
        padding: 0;
        border-top: 1px solid var(--line-soft);
    }

    .order-items li {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        padding: 6px 0;
        border-bottom: 1px solid var(--line-soft);
        font-size: 12px;
    }

    .order-note {
        display: flex;
        align-items: flex-start;
        gap: 6px;
        margin-top: 8px;
        color: var(--accent-strong);
        font-size: 11.5px;
        font-weight: 600;
    }

    .order-note i { margin-top: 2px; font-size: 10px; }

    .order-total {
        margin-top: 8px;
        color: var(--accent);
        font-size: 12.5px;
        font-weight: 700;
    }

    .badge-completed { background: var(--success-bg); color: var(--success-fg); }
    .badge-cancelled { background: var(--danger-bg); color: var(--danger-fg); }

    .payment-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 2px 7px;
        border-radius: 999px;
        font-size: 9.5px;
        font-weight: 700;
        letter-spacing: 0.03em;
        text-transform: uppercase;
    }

    .payment-pill.is-unpaid { background: var(--badge-pending-bg); color: var(--badge-pending-fg); }
    .payment-pill.is-pending_verification { background: var(--badge-preparing-bg); color: var(--badge-preparing-fg); }
    .payment-pill.is-paid { background: var(--badge-ready-bg); color: var(--badge-ready-fg); }
    .payment-pill.is-refunded { background: var(--danger-bg); color: var(--danger-fg); }

    .order-filters {
        display: flex;
        align-items: flex-end;
        gap: 6px;
        flex-wrap: wrap;
        margin-bottom: 12px;
        padding: 9px;
        border: 1px solid var(--border);
        border-radius: 6px;
        background: var(--surface-soft);
    }

    .order-filters label { display: flex; flex-direction: column; gap: 3px; color: var(--muted); font-size: 9.5px; font-weight: 700; letter-spacing: 0.04em; text-transform: uppercase; }
    .order-filters input,
    .order-filters select {
        min-height: 32px;
        padding: 4px 7px;
        border: 1px solid var(--border);
        border-radius: 4px;
        background: var(--surface);
        color: var(--heading);
        font-size: 11px;
    }
    .order-filters input[type="search"] { min-width: 150px; }
    .order-filters input[type="date"] { min-width: 128px; }

    .order-actions { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; justify-content: flex-end; }
    .order-admin-row { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; margin-top: 8px; padding-top: 8px; border-top: 1px dashed var(--border); }
    .order-admin-row .cancel-reason-input { width: 180px; padding: 5px 7px; border: 1px solid var(--border); border-radius: 4px; background: var(--surface); color: var(--heading); font-size: 10.5px; }
    .order-admin-row .cancel-reason-input[hidden] { display: none; }
    .proof-link { display: inline-flex; align-items: center; gap: 4px; color: var(--accent); font-size: 10.5px; font-weight: 700; text-decoration: none; }
    .proof-link:hover { text-decoration: underline; }
    .order-cancel-note { margin-top: 6px; color: var(--danger-fg); font-size: 10.5px; font-weight: 600; }
    .order-timeline { display: flex; flex-wrap: wrap; gap: 4px 10px; margin-top: 7px; color: var(--muted); font-size: 9.5px; }
    .order-timeline span { display: inline-flex; align-items: center; gap: 3px; }
    .order-timeline i { font-size: 8px; }

    .stall-settings { margin-bottom: 16px; border: 1px solid var(--border); border-radius: 7px; background: var(--surface); }
    .stall-settings summary { display: flex; align-items: center; gap: 8px; padding: 10px 13px; color: var(--heading); font-size: 12px; font-weight: 700; cursor: pointer; list-style: none; }
    .stall-settings summary::-webkit-details-marker { display: none; }
    .stall-settings summary i { color: var(--accent); font-size: 11px; }
    .stall-settings summary .status-chip { margin-left: auto; padding: 2px 8px; border-radius: 999px; font-size: 9px; letter-spacing: 0.05em; text-transform: uppercase; }
    .status-chip.is-open { background: var(--badge-ready-bg); color: var(--badge-ready-fg); }
    .status-chip.is-closed { background: var(--danger-bg); color: var(--danger-fg); }
    .stall-settings form { display: grid; grid-template-columns: minmax(0, 1.2fr) minmax(0, 1fr); gap: 9px; padding: 0 13px 13px; }
    .stall-settings .form-field { margin: 0; }
    .stall-settings .form-field:last-of-type { grid-column: 1 / -1; }
    .stall-settings .toggle-line { display: flex; align-items: center; gap: 7px; align-self: end; color: var(--heading); font-size: 11.5px; font-weight: 600; }
    .stall-settings .toggle-line input { width: auto; accent-color: var(--accent-strong); }
    .stall-settings .settings-actions { display: flex; justify-content: flex-end; grid-column: 1 / -1; }

    .trash-section, .reviews-section { margin-top: 16px; }
    .trash-list { display: flex; flex-direction: column; gap: 7px; }
    .trash-row { display: flex; align-items: center; gap: 9px; padding: 8px 10px; border: 1px solid var(--border); border-radius: 5px; background: var(--surface-soft); }
    .trash-row img, .trash-row .trash-thumb { width: 44px; height: 34px; flex-shrink: 0; border-radius: 3px; object-fit: cover; background: var(--surface-raised); }
    .trash-row .trash-info { flex: 1; min-width: 0; }
    .trash-row strong { display: block; overflow: hidden; color: var(--heading); font-size: 11.5px; text-overflow: ellipsis; white-space: nowrap; }
    .trash-row span { display: block; margin-top: 1px; color: var(--muted); font-size: 9.5px; }
    .trash-row form { margin: 0; }
    .trash-actions { display: flex; gap: 4px; flex-shrink: 0; }

    .review-list { display: flex; flex-direction: column; gap: 8px; }
    .review-card { padding: 10px; border: 1px solid var(--border); border-radius: 5px; background: var(--surface-soft); }
    .review-card-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 8px; }
    .review-card-head strong { color: var(--heading); font-size: 11.5px; }
    .review-card-head span { color: var(--muted); font-size: 9.5px; }
    .review-stars { color: var(--gold); font-size: 9px; letter-spacing: 0.05em; }
    .review-comment { margin-top: 4px; color: var(--ink); font-size: 11px; line-height: 1.5; }
    .review-photo { display: block; width: 72px; height: 52px; margin-top: 6px; border: 1px solid var(--border); border-radius: 4px; object-fit: cover; }
    .review-form-row { display: flex; align-items: center; gap: 5px; flex-wrap: wrap; margin-top: 7px; }
    .review-form-row input[type="text"] { flex: 1; min-width: 120px; padding: 4px 7px; border: 1px solid var(--border); border-radius: 4px; background: var(--surface); color: var(--heading); font-size: 10.5px; }

    .low-stock-row { display: flex; justify-content: space-between; gap: 8px; padding: 7px 0; border-bottom: 1px solid var(--line-soft); font-size: 11px; }
    .low-stock-row:last-child { border-bottom: 0; }
    .low-stock-row strong { color: var(--heading); }
    .low-stock-row span { font-weight: 700; }

    .topbar-actions { flex-wrap: wrap; }

    .stock-card-links { display: flex; align-items: center; justify-content: space-between; gap: 5px; margin-top: 6px; padding-top: 6px; border-top: 1px dashed var(--border); }
    .stock-card-links a { display: inline-flex; align-items: center; gap: 4px; color: var(--accent); font-size: 10px; font-weight: 700; text-decoration: none; }
    .stock-card-links a:hover { text-decoration: underline; }

    @media (max-width: 700px) {
        .stall-settings form { grid-template-columns: 1fr; }
        .order-filters { align-items: stretch; }
        .order-filters label { flex: 1 1 45%; }
        .order-filters input, .order-filters select { width: 100%; }
        .order-actions { justify-content: flex-start; }
        .trash-row { flex-wrap: wrap; }
        .trash-actions { margin-left: 53px; }
    }

    .add-menu-form .field-row {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
        gap: 10px;
    }

    .add-menu-form .form-field { margin-bottom: 10px; }
    .add-menu-form .form-field label { font-size: 11px; }
    .add-menu-form .form-field input,
    .add-menu-form .form-field select,
    .add-menu-form .form-field textarea { padding: 7px 9px; font-size: 12.5px; }

    .label-hint { color: var(--muted); font-weight: 500; }

    .price-input {
        display: flex;
        align-items: center;
        border: 1px solid var(--border);
        border-radius: 6px;
        background: var(--surface);
    }

    .price-input > span { padding-left: 10px; color: var(--muted); font-size: 11.5px; }
    .price-input input {
        width: 100%;
        min-width: 0;
        padding-left: 4px;
        border: 0;
        border-radius: 0;
        background: transparent;
        box-shadow: none;
    }

    .price-input:focus-within { border-color: var(--accent); box-shadow: 0 0 0 2px var(--focus-ring); }
    .price-input input:focus { box-shadow: none; }

    .add-menu-form input[type="file"] {
        padding: 7px;
        font-size: 11.5px;
        cursor: pointer;
    }

    .add-menu-form input[type="file"]::file-selector-button {
        margin-right: 8px;
        padding: 5px 9px;
        border: 0;
        border-radius: 4px;
        background: var(--accent);
        color: #FFFFFF;
        font: inherit;
        font-size: 11px;
        font-weight: 600;
        cursor: pointer;
    }

    .image-preview { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 8px; }
    .image-preview figure {
        width: 62px;
        margin: 0;
        border: 1px solid var(--border);
        border-radius: 4px;
        overflow: hidden;
        background: var(--surface-soft);
    }

    .image-preview img { display: block; width: 100%; height: 46px; object-fit: cover; }
    .image-preview figcaption { padding: 2px 4px; color: var(--muted); font-size: 8.5px; text-align: center; }

    .menu-manager { margin-top: 18px; scroll-margin-top: 88px; }

    .stock-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-bottom: 12px;
        padding-bottom: 10px;
        border-bottom: 1px solid var(--border);
    }

    .stock-tab {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 11px;
        border: 1px solid var(--border);
        border-radius: 6px;
        background: var(--surface);
        color: var(--muted);
        font-size: 11.5px;
        font-weight: 600;
        text-decoration: none;
    }

    .stock-tab i { color: var(--gold); font-size: 10px; }
    .stock-tab:hover { border-color: var(--accent); color: var(--heading); }
    .stock-tab.is-active { background: var(--brand-mid); border-color: var(--brand-mid); color: #FFFFFF; }
    .stock-tab.is-active i { color: var(--gold-bright); }

    .stock-tab .tab-count {
        display: inline-grid;
        place-items: center;
        min-width: 18px;
        height: 17px;
        padding: 0 4px;
        border-radius: 8px;
        background: var(--tint-rose-strong);
        color: var(--accent);
        font-size: 9.5px;
        font-weight: 700;
    }

    .stock-tab.is-active .tab-count { background: rgba(255, 255, 255, 0.16); color: #FFFFFF; }

    .stock-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 12px;
    }

    .stock-search { display: flex; align-items: center; gap: 6px; flex: 1 1 340px; min-width: 0; flex-wrap: wrap; }

    .stock-search-field { position: relative; flex: 1 1 180px; min-width: 0; }
    .stock-search-field > i {
        position: absolute;
        top: 50%;
        left: 9px;
        transform: translateY(-50%);
        color: var(--icon-muted);
        font-size: 10px;
        pointer-events: none;
    }

    .stock-search-field input {
        width: 100%;
        height: 32px;
        padding: 0 10px 0 27px;
        border: 1px solid var(--border);
        border-radius: 5px;
        background: var(--surface);
        color: var(--heading);
        font-size: 12px;
    }

    .stock-search-field input:focus {
        outline: none;
        border-color: var(--accent);
        box-shadow: 0 0 0 2px var(--focus-ring);
    }

    .stock-sort { position: relative; display: flex; align-items: center; }
    .stock-sort > i { position: absolute; left: 9px; color: var(--icon-muted); font-size: 10px; pointer-events: none; }
    .stock-sort select {
        height: 32px;
        padding: 0 26px 0 25px;
        border: 1px solid var(--border);
        border-radius: 5px;
        background: var(--surface);
        color: var(--heading);
        font-size: 11.5px;
        font-weight: 600;
        cursor: pointer;
    }

    .stock-sort select:focus { outline: none; border-color: var(--accent); box-shadow: 0 0 0 2px var(--focus-ring); }

    .bulk-form { display: flex; align-items: center; gap: 7px; }
    .bulk-select-all { display: inline-flex; align-items: center; gap: 5px; color: var(--muted); font-size: 11px; font-weight: 600; cursor: pointer; }
    .bulk-select-all input { width: 14px; height: 14px; accent-color: var(--accent-strong); cursor: pointer; }

    .btn-danger { background: var(--danger-bg); border-color: var(--danger-border); color: var(--danger-fg); }
    .btn-danger:hover { background: var(--danger-fg); border-color: var(--danger-fg); color: #FFFFFF; }

    .stock-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
    }

    .stock-card {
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

    .stock-card:hover { border-color: var(--border-strong); background: var(--surface-raised); }
    .stock-card.is-sold-out { background: var(--surface-soft); border-style: dashed; }
    .stock-card.is-sold-out:hover { border-color: var(--border); background: var(--surface-soft); }

    .stock-card-media { position: relative; }

    .stock-thumb {
        position: relative;
        display: block;
        width: 100%;
        padding: 0;
        border: 1px solid var(--line-soft);
        border-radius: 5px;
        background: var(--surface-soft);
        overflow: hidden;
        text-align: left;
        cursor: zoom-in;
    }

    .stock-thumb img {
        display: block;
        width: 100%;
        height: 100%;
        aspect-ratio: 16 / 10;
        object-fit: cover;
        transition: transform 0.2s ease;
    }

    .stock-thumb:hover { border-color: var(--accent); }
    .stock-thumb:hover img { transform: scale(1.025); }
    .stock-card.is-sold-out .stock-thumb img { filter: grayscale(1); opacity: 0.72; }

    .stock-thumb.is-placeholder {
        display: grid;
        place-items: center;
        aspect-ratio: 16 / 10;
        cursor: default;
    }

    .stock-thumb-count {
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

    .stock-thumb-count i { color: var(--gold-bright); font-size: 8.5px; }

    .stock-card-placeholder { display: grid; place-items: center; width: 100%; height: 100%; color: var(--icon-soft); font-size: 24px; }

    .stock-check { position: absolute; top: 8px; left: 8px; z-index: 3; display: grid; place-items: center; width: 20px; height: 20px; cursor: pointer; }
    .stock-check input { position: absolute; inset: 0; width: 100%; height: 100%; margin: 0; opacity: 0; cursor: pointer; z-index: 1; }
    .stock-check span {
        width: 16px;
        height: 16px;
        border: 1.5px solid rgba(255, 255, 255, 0.8);
        border-radius: 4px;
        background: rgba(43, 6, 11, 0.45);
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
    }

    .stock-check input:checked + span { background: var(--accent-strong); border-color: #FFFFFF; }
    .stock-check input:checked + span::after {
        content: '';
        display: block;
        width: 4px;
        height: 8px;
        margin: 1px auto 0;
        border: solid #FFFFFF;
        border-width: 0 2px 2px 0;
        transform: rotate(45deg);
    }

    .stock-check input:focus-visible + span { outline: 2px solid var(--focus-ring); outline-offset: 2px; }

    .stock-delete-form { position: absolute; top: 7px; right: 7px; z-index: 3; }
    .stock-trash {
        display: grid;
        place-items: center;
        width: 24px;
        height: 24px;
        border: 1px solid rgba(255, 255, 255, 0.4);
        border-radius: 5px;
        background: rgba(43, 6, 11, 0.55);
        color: #FFFFFF;
        font-size: 10px;
        cursor: pointer;
    }

    .stock-trash:hover { background: var(--danger-fg); border-color: var(--danger-fg); }

    .stock-card-badge {
        position: absolute;
        left: 8px;
        bottom: 7px;
        z-index: 3;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 2px 6px;
        border-radius: 3px;
        background: rgba(43, 6, 11, 0.72);
        color: #FFFFFF;
        font-size: 9px;
        font-weight: 700;
        letter-spacing: 0.03em;
    }

    .stock-card-badge i { color: var(--gold-bright); font-size: 8px; }
    .stock-card-badge.is-low { background: var(--gold-soft); color: var(--gold-ink); }
    .stock-card-badge.is-low i { color: var(--gold); }
    .stock-card-badge.is-empty { background: var(--danger-bg); color: var(--danger-fg); }
    .stock-card-badge.is-empty i { color: var(--danger-fg); }

    .stock-card-body { display: flex; flex-direction: column; gap: 7px; flex: 1; }
    .stock-card-name { min-height: 36px; color: var(--heading); font-size: 13.5px; font-weight: 700; line-height: 1.35; overflow-wrap: anywhere; }
    .stock-card-meta { display: flex; flex-wrap: wrap; gap: 4px 10px; color: var(--muted); font-size: 10px; }
    .stock-card-meta i { color: var(--gold); font-size: 9px; }

    .stock-edit-form { display: flex; align-items: flex-end; gap: 5px; margin-top: auto; flex-wrap: wrap; }
    .stock-field { display: flex; flex-direction: column; gap: 2px; flex: 1 1 70px; min-width: 0; }
    .stock-field > span:first-child { color: var(--muted); font-size: 8.5px; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase; }

    .stock-input {
        display: flex;
        align-items: center;
        gap: 3px;
        height: 28px;
        padding: 0 6px;
        border: 1px solid var(--border);
        border-radius: 4px;
        background: var(--surface);
    }

    .stock-input > span { color: var(--muted); font-size: 9px; }
    .stock-input input {
        width: 100%;
        min-width: 0;
        padding: 0;
        border: 0;
        background: transparent;
        color: var(--heading);
        font-family: 'JetBrains Mono', monospace;
        font-size: 11px;
        font-weight: 600;
    }

    .stock-input input:focus { outline: none; }
    .stock-input:focus-within { border-color: var(--accent); box-shadow: 0 0 0 2px var(--focus-ring); }
    .stock-save { flex: 0 0 auto; }

    .stock-footer { display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; margin-top: 14px; }

    .menu-manager .pager { display: flex; align-items: center; gap: 5px; overflow-x: auto; padding: 2px; }
    .menu-manager .pager-btn {
        display: inline-grid;
        place-items: center;
        min-width: 30px;
        height: 30px;
        padding: 0 7px;
        border: 1px solid var(--border);
        border-radius: 5px;
        background: var(--surface);
        color: var(--heading);
        font-size: 11.5px;
        font-weight: 600;
        text-decoration: none;
    }

    .menu-manager .pager-btn:hover { border-color: var(--accent); color: var(--accent); }
    .menu-manager .pager-btn.is-current { background: var(--brand-mid); border-color: var(--brand-mid); color: #FFFFFF; }
    .menu-manager .pager-btn.is-disabled { color: var(--icon-soft); background: var(--surface-soft); }
    .menu-manager .pager-arrow { font-size: 9px; }
    .menu-manager .pager-info { color: var(--muted); font-size: 11px; }

    /* Photo gallery */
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

    @media (max-width: 640px) {
        .gallery-modal { padding: 10px; }
        .gallery-slide img { max-height: 60vh; }
        .gallery-credit { display: none; }
        .gallery-foot { justify-content: center; }
    }

    @media (max-width: 1020px) {
        .dash-grid { grid-template-columns: 1fr; }
        .stock-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 720px) {
        .stats-strip { grid-template-columns: 1fr; }
        .stat-card { padding: 10px 12px; }
        .menu-manager { scroll-margin-top: 120px; }
    }

    @media (max-width: 600px) {
        .order-head { flex-direction: column; }
        .status-form { width: 100%; }
        .status-form select { flex: 1; }
        .order-meta { gap: 4px 9px; }
        .add-menu-form .field-row { grid-template-columns: 1fr; gap: 0; }
        .stock-grid { grid-template-columns: 1fr; }
        .stock-search { flex-basis: 100%; }
        .stock-sort { flex: 1 1 140px; }
        .stock-sort select { width: 100%; }
        .bulk-form { margin-left: auto; }
    }
</style>
@endpush

@section('content')
    @php
        $categoryIcons = [
            'Main Meals' => 'fa-bowl-food',
            'Snacks' => 'fa-cookie-bite',
            'Drinks' => 'fa-mug-saucer',
        ];
        $typeIcons = [
            'dine_in' => 'fa-utensils',
            'take_away' => 'fa-bag-shopping',
            'delivery' => 'fa-motorcycle',
        ];
        $paymentIcons = [
            'qris' => 'fa-qrcode',
            'e_wallet' => 'fa-wallet',
            'cash_counter' => 'fa-money-bill-wave',
        ];
    @endphp

    <div class="container">
        <div class="topbar">
            <div>
                <span class="eyebrow"><i class="fa-solid fa-store" aria-hidden="true"></i> Owner dashboard</span>
                <h1>{{ $canteen->name }}</h1>
                <div class="topbar-meta">
                    <span><i class="fa-solid fa-location-dot" aria-hidden="true"></i> {{ $canteen->location }}</span>
                    <span><i class="fa-regular fa-clock" aria-hidden="true"></i> {{ $canteen->open_hours }}</span>
                    <span>
                        <i class="fa-solid {{ $canteen->is_open ? 'fa-door-open' : 'fa-door-closed' }}" aria-hidden="true"></i>
                        <strong>{{ $canteen->is_open ? 'Open for orders' : 'Closed for orders' }}</strong>
                    </span>
                </div>
            </div>
            <div class="topbar-actions">
                <a href="{{ route('owner.reports') }}" class="btn btn-on-dark">
                    <i class="fa-solid fa-chart-column" aria-hidden="true"></i> Reports
                </a>
                <a href="{{ route('home') }}" class="btn btn-on-dark">
                    <i class="fa-solid fa-eye" aria-hidden="true"></i> Student view
                </a>
                <form action="{{ route('owner.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-on-dark">
                        <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i> Sign out
                    </button>
                </form>
            </div>
        </div>

        <div class="notif-banner">
            <i class="fa-solid fa-bell" aria-hidden="true"></i>
            <div>
                @if ($pendingOrdersCount > 0)
                    <strong><span data-owner-pending>{{ $pendingOrdersCount }}</span> {{ Str::plural('order', $pendingOrdersCount) }} waiting to be prepared.</strong>
                    {{ $orders->total() }} {{ Str::plural('order', $orders->total()) }} in total for this stall.
                @else
                    <strong><span data-owner-pending>0</span> pending orders right now.</strong>
                    New orders will appear here as they come in.
                @endif

                @if ($outOfStockCount > 0)
                    {{ $outOfStockCount }} {{ Str::plural('menu', $outOfStockCount) }} sold out &mdash; restock below so students can order again.
                @endif
            </div>
        </div>

        <div class="stats-strip">
            <div class="stat-card">
                <span class="stat-icon"><i class="fa-solid fa-boxes-stacked" aria-hidden="true"></i></span>
                <div>
                    <strong>{{ $totalStock }}</strong>
                    <span>portions in stock</span>
                </div>
            </div>
            <div class="stat-card {{ $lowStockCount > 0 ? 'is-warning' : '' }}">
                <span class="stat-icon"><i class="fa-solid fa-battery-quarter" aria-hidden="true"></i></span>
                <div>
                    <strong>{{ $lowStockCount }}</strong>
                    <span>{{ Str::plural('menu', $lowStockCount) }} running low (5 or less)</span>
                </div>
            </div>
            <div class="stat-card {{ $outOfStockCount > 0 ? 'is-danger' : '' }}">
                <span class="stat-icon"><i class="fa-solid fa-ban" aria-hidden="true"></i></span>
                <div>
                    <strong>{{ $outOfStockCount }}</strong>
                    <span>{{ Str::plural('menu', $outOfStockCount) }} sold out</span>
                </div>
            </div>
        </div>

        <details class="stall-settings">
            <summary>
                <i class="fa-solid fa-sliders" aria-hidden="true"></i>
                Stall settings &amp; opening status
                <span class="status-chip {{ $canteen->is_open ? 'is-open' : 'is-closed' }}">
                    {{ $canteen->is_open ? 'Open' : 'Closed' }}
                </span>
            </summary>

            <form action="{{ route('owner.canteen.update') }}" method="POST">
                @csrf
                @method('PATCH')

                <div class="form-field">
                    <label for="canteen-location"><i class="fa-solid fa-location-dot" aria-hidden="true"></i> Location</label>
                    <input id="canteen-location" type="text" name="location" value="{{ old('location', $canteen->location) }}" maxlength="150" required>
                </div>

                <div class="form-field">
                    <label for="canteen-hours"><i class="fa-regular fa-clock" aria-hidden="true"></i> Open hours</label>
                    <input id="canteen-hours" type="text" name="open_hours" value="{{ old('open_hours', $canteen->open_hours) }}" maxlength="80" placeholder="e.g. 07:00 – 16:00">
                </div>

                <div class="form-field">
                    <label for="canteen-description"><i class="fa-regular fa-note-sticky" aria-hidden="true"></i> Short description</label>
                    <textarea id="canteen-description" name="description" rows="2" maxlength="500">{{ old('description', $canteen->description) }}</textarea>
                </div>

                <label class="toggle-line">
                    <input type="checkbox" name="is_open" value="1" @checked($canteen->is_open)>
                    Accept new orders
                </label>

                <div class="settings-actions">
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="fa-solid fa-floppy-disk" aria-hidden="true"></i> Save stall settings
                    </button>
                </div>
            </form>
        </details>

        <div class="dash-grid">
            <section class="card dash-card" id="incoming-orders">
                <div class="section-head">
                    <div>
                        <h2><i class="fa-solid fa-inbox" aria-hidden="true"></i> Incoming orders</h2>
                        <p>Track each order from Pending to Completed, verify payments, and cancel with automatic stock restore.</p>
                    </div>
                    <span class="section-note">{{ $orders->total() ? $orders->total() . ' total' : 'No orders' }}</span>
                </div>

                <form action="{{ route('owner.dashboard') }}#incoming-orders" method="GET" class="order-filters">
                    <input type="hidden" name="menu_category" value="{{ $menuCategory }}">

                    <label>
                        Search
                        <input type="search" name="order_q" value="{{ $orderSearch }}" placeholder="Code, name, NIM" autocomplete="off">
                    </label>

                    <label>
                        Status
                        <select name="order_status" onchange="this.form.requestSubmit()">
                            @foreach ($orderStatuses as $statusOption)
                                <option value="{{ $statusOption }}" @selected($orderStatusFilter === $statusOption)>{{ $statusOption }}</option>
                            @endforeach
                        </select>
                    </label>

                    <label>
                        Payment
                        <select name="payment_status" onchange="this.form.requestSubmit()">
                            @foreach ($paymentStatuses as $paymentOption)
                                <option value="{{ $paymentOption }}" @selected($paymentFilter === $paymentOption)>
                                    {{ $paymentOption === 'All' ? 'All' : ucfirst(str_replace('_', ' ', $paymentOption)) }}
                                </option>
                            @endforeach
                        </select>
                    </label>

                    <label>
                        Date
                        <input type="date" name="order_date" value="{{ $orderDate }}">
                    </label>

                    <button type="submit" class="btn btn-outline btn-sm"><i class="fa-solid fa-filter" aria-hidden="true"></i> Filter</button>
                    @if ($orderSearch !== '' || $orderDate !== '' || $orderStatusFilter !== 'All' || $paymentFilter !== 'All')
                        <a href="{{ route('owner.dashboard') }}#incoming-orders" class="btn btn-outline btn-sm"><i class="fa-solid fa-xmark" aria-hidden="true"></i> Clear</a>
                    @endif
                </form>

                @forelse ($orders as $order)
                    @php
                        $statusIcon = match ($order->status) {
                            'Preparing' => 'fa-fire-burner',
                            'Ready' => 'fa-circle-check',
                            'Completed' => 'fa-circle-check',
                            'Cancelled' => 'fa-ban',
                            default => 'fa-hourglass-half',
                        };
                        $badgeClass = match ($order->status) {
                            'Preparing' => 'badge-preparing',
                            'Ready' => 'badge-ready',
                            'Completed' => 'badge-completed',
                            'Cancelled' => 'badge-cancelled',
                            default => 'badge-pending',
                        };
                        $paymentLabel = ucfirst(str_replace('_', ' ', $order->payment_status));
                        $isFinal = in_array($order->status, ['Completed', 'Cancelled'], true);
                        $proofUrl = $order->payment_proof
                            ? (\Illuminate\Support\Str::startsWith($order->payment_proof, ['http://', 'https://'])
                                ? $order->payment_proof
                                : '/' . ltrim($order->payment_proof, '/'))
                            : null;
                    @endphp
                    <div class="order-box">
                        <div class="order-head">
                            <div>
                                <div class="order-code mono">{{ $order->order_code }}</div>
                                <div class="order-name">{{ $order->student_name }}</div>
                                <div class="order-meta">
                                    <span><i class="fa-solid {{ $typeIcons[$order->order_type] ?? 'fa-utensils' }}" aria-hidden="true"></i> <strong>{{ ucfirst(str_replace('_', ' ', $order->order_type)) }}</strong></span>
                                    <span><i class="fa-regular fa-clock" aria-hidden="true"></i> <strong>{{ $order->pickup_time }}</strong></span>
                                    <span><i class="fa-solid {{ $paymentIcons[$order->payment_method] ?? 'fa-wallet' }}" aria-hidden="true"></i> <strong>{{ strtoupper(str_replace('_', ' ', $order->payment_method)) }}</strong></span>
                                    @if ($order->student_id_number)
                                        <span><i class="fa-regular fa-id-card" aria-hidden="true"></i> {{ $order->student_id_number }}</span>
                                    @endif
                                    @if ($order->delivery_location)
                                        <span><i class="fa-solid fa-location-dot" aria-hidden="true"></i> {{ $order->delivery_location }}</span>
                                    @endif
                                </div>
                            </div>

                            <div class="order-actions">
                                <span class="badge {{ $badgeClass }}">
                                    <i class="fa-solid {{ $statusIcon }}" aria-hidden="true"></i>
                                    {{ $order->status }}
                                </span>
                                <span class="payment-pill is-{{ $order->payment_status }}">{{ $paymentLabel }}</span>
                            </div>
                        </div>

                        <ul class="order-items">
                            @foreach ($order->items as $item)
                                <li>
                                    <span>{{ $item->menu_name }} <span class="muted">&times; {{ $item->qty }}</span></span>
                                    <span class="mono">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                                </li>
                            @endforeach
                        </ul>

                        @if ($order->notes)
                            <div class="order-note">
                                <i class="fa-regular fa-note-sticky" aria-hidden="true"></i>
                                <span>{{ $order->notes }}</span>
                            </div>
                        @endif

                        @if ($order->status === 'Cancelled' && $order->cancelled_reason)
                            <div class="order-cancel-note">
                                <i class="fa-solid fa-ban" aria-hidden="true"></i>
                                Cancelled: {{ $order->cancelled_reason }}
                            </div>
                        @endif

                        <div class="order-timeline">
                            <span><i class="fa-regular fa-paper-plane" aria-hidden="true"></i> Placed {{ $order->created_at->format('d M, H:i') }}</span>
                            @if ($order->completed_at)
                                <span><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Completed {{ $order->completed_at->format('d M, H:i') }}</span>
                            @endif
                            @if ($order->cancelled_at)
                                <span><i class="fa-solid fa-ban" aria-hidden="true"></i> Cancelled {{ $order->cancelled_at->format('d M, H:i') }}</span>
                            @endif
                            @if ($proofUrl)
                                <a href="{{ $proofUrl }}" target="_blank" rel="noopener" class="proof-link">
                                    <i class="fa-regular fa-image" aria-hidden="true"></i> View payment proof
                                </a>
                            @endif
                        </div>

                        <div class="order-admin-row">
                            @if ($isFinal)
                                <span class="muted" style="font-size:10.5px;">
                                    <i class="fa-solid fa-lock" aria-hidden="true"></i>
                                    This order is final and cannot be reopened.
                                </span>
                            @else
                                <form action="{{ route('owner.orders.status', $order->id) }}" method="POST" class="status-form" data-status-form>
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" aria-label="Order status for {{ $order->order_code }}" data-status-select>
                                        @foreach (['Pending', 'Preparing', 'Ready', 'Completed', 'Cancelled'] as $statusOption)
                                            <option value="{{ $statusOption }}" @selected($order->status === $statusOption)>{{ $statusOption }}</option>
                                        @endforeach
                                    </select>
                                    <input type="text" name="cancelled_reason" class="cancel-reason-input"
                                           placeholder="Cancellation reason" maxlength="255"
                                           value="{{ old('cancelled_reason') }}" hidden>
                                    <button type="submit" class="btn btn-primary btn-sm">
                                        <i class="fa-solid fa-check" aria-hidden="true"></i> Update
                                    </button>
                                </form>
                            @endif

                            <form action="{{ route('owner.orders.payment', $order->id) }}" method="POST" class="status-form">
                                @csrf
                                @method('PATCH')
                                <select name="payment_status" aria-label="Payment status for {{ $order->order_code }}">
                                    @foreach (['unpaid' => 'Unpaid', 'pending_verification' => 'Pending verification', 'paid' => 'Paid', 'refunded' => 'Refunded'] as $value => $label)
                                        <option value="{{ $value }}" @selected($order->payment_status === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn btn-outline btn-sm">
                                    <i class="fa-solid fa-wallet" aria-hidden="true"></i> Payment
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        <i class="fa-solid fa-inbox" aria-hidden="true"></i>
                        <strong>No orders match these filters</strong>
                        Try clearing the search or choosing another status.
                    </div>
                @endforelse

                @if ($orders->hasPages())
                    <div class="stock-footer">
                        <span class="pager-info">
                            Showing {{ $orders->firstItem() }}&ndash;{{ $orders->lastItem() }} of {{ $orders->total() }} orders
                        </span>
                        {{ $orders->fragment('incoming-orders')->links('vendor.pagination.flat') }}
                    </div>
                @endif
            </section>

            <section class="card dash-card add-menu-card">
                <div class="section-head">
                    <div>
                        <h2><i class="fa-solid fa-square-plus" aria-hidden="true"></i> Add new menu</h2>
                        <p>New menus and photos appear on the student page immediately.</p>
                    </div>
                </div>

                <form action="{{ route('owner.menus.store') }}"
                      method="POST"
                      enctype="multipart/form-data"
                      class="add-menu-form"
                      id="add-menu-form">
                    @csrf

                    <div class="field-row">
                        <div class="form-field">
                            <label for="menu-name"><i class="fa-solid fa-utensils" aria-hidden="true"></i> Menu name</label>
                            <input id="menu-name" type="text" name="name" value="{{ old('name') }}"
                                   maxlength="120" placeholder="e.g. Special Fried Rice" required>
                        </div>

                        <div class="form-field">
                            <label for="menu-category"><i class="fa-solid fa-layer-group" aria-hidden="true"></i> Category</label>
                            <select id="menu-category" name="category" required>
                                @foreach (['Main Meals', 'Snacks', 'Drinks'] as $categoryOption)
                                    <option value="{{ $categoryOption }}" {{ old('category', 'Main Meals') === $categoryOption ? 'selected' : '' }}>
                                        {{ $categoryOption }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="form-field">
                        <label for="menu-description">
                            <i class="fa-regular fa-note-sticky" aria-hidden="true"></i> Description
                            <span class="label-hint">(optional)</span>
                        </label>
                        <textarea id="menu-description" name="description" rows="2" maxlength="500"
                                  placeholder="Main ingredients, portion size, or notes">{{ old('description') }}</textarea>
                    </div>

                    <div class="field-row">
                        <div class="form-field">
                            <label for="menu-price"><i class="fa-solid fa-tag" aria-hidden="true"></i> Price</label>
                            <div class="price-input">
                                <span>Rp</span>
                                <input id="menu-price" type="number" name="price" value="{{ old('price') }}"
                                       min="500" max="1000000" step="500" placeholder="12000" required>
                            </div>
                        </div>

                        <div class="form-field">
                            <label for="menu-stock"><i class="fa-solid fa-box" aria-hidden="true"></i> Starting stock</label>
                            <input id="menu-stock" type="number" name="stock" value="{{ old('stock', 10) }}"
                                   min="0" max="9999" step="1" required>
                        </div>
                    </div>

                    <div class="form-field">
                        <label for="menu-images">
                            <i class="fa-regular fa-images" aria-hidden="true"></i> Menu photos
                            <span class="label-hint">(max. 3)</span>
                        </label>
                        <input id="menu-images" type="file" name="images[]"
                               accept="image/jpeg,image/png,image/webp" multiple>
                        <span class="form-hint" id="menu-images-hint">JPG, PNG, or WebP &middot; max. 2 MB per photo. The first photo becomes the cover.</span>
                        <div class="image-preview" id="image-preview"></div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fa-solid fa-plus" aria-hidden="true"></i> Add menu
                    </button>
                </form>
            </section>
        </div>

        <section class="card dash-card menu-manager" id="menu-manager">
            @php
                $tabQuery = array_filter([
                    'menu_q' => $menuSearch,
                    'menu_sort' => $menuSort,
                ], fn ($value) => $value !== '' && $value !== null);
            @endphp

            <div class="section-head">
                <div>
                    <h2><i class="fa-solid fa-boxes-stacked" aria-hidden="true"></i> Menu &amp; stock</h2>
                    <p>Adjust prices and portions, or remove menus you no longer sell.</p>
                </div>
                <span class="section-note">{{ $menuList->total() }} items</span>
            </div>

            <nav class="stock-tabs" aria-label="Menu categories">
                @foreach (['Main Meals', 'Snacks', 'Drinks'] as $categoryTab)
                    <a href="{{ route('owner.dashboard', array_merge($tabQuery, ['menu_category' => $categoryTab])) }}#menu-manager"
                       class="stock-tab {{ $menuCategory === $categoryTab ? 'is-active' : '' }}">
                        <i class="fa-solid {{ $categoryIcons[$categoryTab] ?? 'fa-utensils' }}" aria-hidden="true"></i>
                        {{ $categoryTab }}
                        <span class="tab-count">{{ $categoryCounts[$categoryTab] ?? 0 }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="stock-toolbar">
                <form action="{{ route('owner.dashboard') }}#menu-manager" method="GET" class="stock-search" role="search">
                    <input type="hidden" name="menu_category" value="{{ $menuCategory }}">

                    <label class="stock-search-field">
                        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                        <input type="search" name="menu_q" value="{{ $menuSearch }}"
                               placeholder="Search menus..." aria-label="Search menus" autocomplete="off">
                    </label>

                    <label class="stock-sort">
                        <i class="fa-solid fa-arrow-down-wide-short" aria-hidden="true"></i>
                        <select name="menu_sort" aria-label="Sort menus" onchange="this.form.requestSubmit()">
                            @foreach ($menuSortOptions as $sortKey => $sortLabel)
                                <option value="{{ $sortKey }}" @selected($menuSort === $sortKey)>{{ $sortLabel }}</option>
                            @endforeach
                        </select>
                    </label>

                    <button type="submit" class="btn btn-outline btn-sm">
                        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i> Search
                    </button>
                </form>

                <form id="bulk-menu-form"
                      action="{{ route('owner.menus.bulk-destroy') }}"
                      method="POST"
                      class="bulk-form"
                      data-confirm-bulk>
                    @csrf
                    @method('DELETE')

                    <label class="bulk-select-all">
                        <input type="checkbox" id="select-all-menus">
                        <span>Select all</span>
                    </label>

                    <button type="submit" class="btn btn-danger btn-sm" id="bulk-delete-btn" disabled>
                        <i class="fa-solid fa-trash-can" aria-hidden="true"></i> Delete selected
                    </button>
                </form>
            </div>

            @if ($menuList->isEmpty())
                <div class="empty-state">
                    <i class="fa-solid fa-utensils" aria-hidden="true"></i>
                    <strong>No menus found</strong>
                    @if ($menuSearch !== '')
                        Try another keyword or clear your search.
                    @else
                        Add a menu above to get started.
                    @endif
                </div>
            @else
                <div class="stock-grid">
                    @foreach ($menuList as $menu)
                        @php
                            $soldOut = $menu->stock <= 0;
                            $lowStock = !$soldOut && $menu->stock <= 5;
                            $badgeClass = $soldOut ? 'is-empty' : ($lowStock ? 'is-low' : '');
                            $badgeLabel = $soldOut
                                ? 'Sold out'
                                : ($lowStock ? 'Low &middot; ' . $menu->stock . ' left' : $menu->stock . ' in stock');
                            $gallery = $menu->images->pluck('path')->map(function ($path) {
                                return \Illuminate\Support\Str::startsWith($path, ['http://', 'https://'])
                                    ? $path
                                    : '/' . ltrim($path, '/');
                            })->take(3)->values();

                            if ($gallery->isEmpty() && $menu->image_url) {
                                $gallery = collect([
                                    \Illuminate\Support\Str::startsWith($menu->image_url, ['http://', 'https://'])
                                        ? $menu->image_url
                                        : '/' . ltrim($menu->image_url, '/'),
                                ]);
                            }

                            $primaryImage = $gallery->first();
                            $primaryPath = $menu->images->first()?->path ?? $menu->image_url;
                            $thumbImage = $primaryPath
                                ? (\Illuminate\Support\Str::startsWith($primaryPath, ['http://', 'https://'])
                                    ? $primaryPath
                                    : '/' . ltrim(\App\Support\ImageUploader::thumb($primaryPath), '/'))
                                : null;
                            $averageRating = $menu->ratings_count > 0 ? round((float) $menu->average_rating, 1) : null;
                        @endphp

                        <article class="stock-card {{ $soldOut ? 'is-sold-out' : '' }}">
                            <div class="stock-card-media">
                                @if ($primaryImage)
                                    <button type="button"
                                            class="stock-thumb {{ $soldOut ? 'is-sold-out' : '' }}"
                                            data-gallery="{{ $gallery->implode('|') }}"
                                            data-gallery-title="{{ $menu->name }} — {{ $canteen->name }}"
                                            aria-label="View {{ $gallery->count() }} photos of {{ $menu->name }}">
                                        <img src="{{ $thumbImage }}"
                                             alt="{{ $menu->name }} at {{ $canteen->name }}"
                                             loading="lazy"
                                             width="800"
                                             height="500">
                                        <span class="stock-thumb-count">
                                            <i class="fa-solid fa-images" aria-hidden="true"></i>
                                            {{ $gallery->count() }}
                                        </span>
                                    </button>
                                @else
                                    <div class="stock-thumb is-placeholder" aria-hidden="true">
                                        <span class="stock-card-placeholder">
                                            <i class="fa-solid {{ $categoryIcons[$menu->category] ?? 'fa-utensils' }}"></i>
                                        </span>
                                    </div>
                                @endif

                                <label class="stock-check" title="Select {{ $menu->name }}">
                                    <input type="checkbox" name="menu_ids[]" value="{{ $menu->id }}"
                                           form="bulk-menu-form" class="menu-select"
                                           aria-label="Select {{ $menu->name }}">
                                    <span aria-hidden="true"></span>
                                </label>

                                <form action="{{ route('owner.menus.destroy', $menu->id) }}"
                                      method="POST"
                                      class="stock-delete-form"
                                      data-confirm-delete="{{ $menu->name }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="stock-trash"
                                            aria-label="Delete {{ $menu->name }}" title="Delete menu">
                                        <i class="fa-solid fa-trash-can" aria-hidden="true"></i>
                                    </button>
                                </form>

                                <span class="stock-card-badge {{ $badgeClass }}">
                                    <i class="fa-solid {{ $soldOut ? 'fa-ban' : 'fa-box' }}" aria-hidden="true"></i>
                                    {!! $badgeLabel !!}
                                </span>
                            </div>

                            <div class="stock-card-body">
                                <h3 class="stock-card-name">{{ $menu->name }}</h3>

                                <div class="stock-card-meta">
                                    <span>
                                        <i class="fa-solid fa-star" aria-hidden="true"></i>
                                        {{ $averageRating !== null ? number_format($averageRating, 1) : 'New' }}
                                        ({{ $menu->ratings_count }})
                                    </span>
                                    <span>
                                        <i class="fa-solid fa-fire" aria-hidden="true"></i>
                                        {{ (int) ($menu->sold_count ?? 0) }} sold
                                    </span>
                                </div>

                                <form action="{{ route('owner.menus.update', $menu->id) }}"
                                      method="POST"
                                      class="stock-edit-form">
                                    @csrf
                                    @method('PATCH')

                                    <label class="stock-field">
                                        <span>Price</span>
                                        <span class="stock-input">
                                            <span>Rp</span>
                                            <input type="number" name="price" value="{{ (int) $menu->price }}"
                                                   min="500" step="500" aria-label="Price for {{ $menu->name }}" required>
                                        </span>
                                    </label>

                                    <label class="stock-field">
                                        <span>Stock</span>
                                        <span class="stock-input">
                                            <input type="number" name="stock" value="{{ (int) $menu->stock }}"
                                                   min="0" max="9999" step="1" aria-label="Stock for {{ $menu->name }}" required>
                                        </span>
                                    </label>

                                    <button type="submit" class="btn btn-outline btn-sm stock-save">
                                        <i class="fa-solid fa-floppy-disk" aria-hidden="true"></i> Save
                                    </button>
                                </form>

                                <div class="stock-card-links">
                                    <a href="{{ route('owner.menus.edit', $menu->id) }}">
                                        <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i> Full edit &amp; photos
                                    </a>
                                    <a href="{{ route('canteens.show', $canteen) }}" target="_blank" rel="noopener">
                                        <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i> Preview
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif

            <div class="stock-footer">
                <span class="menu-manager pager-info">
                    @if ($menuList->total())
                        Showing {{ $menuList->firstItem() }}&ndash;{{ $menuList->lastItem() }}
                        of {{ $menuList->total() }} menus
                    @else
                        Nothing to show yet
                    @endif
                </span>

                {{ $menuList->fragment('menu-manager')->links('vendor.pagination.flat') }}
            </div>
        </section>

        <section class="card dash-card trash-section" id="trash">
            <div class="section-head">
                <div>
                    <h2><i class="fa-solid fa-trash-can-arrow-up" aria-hidden="true"></i> Trash</h2>
                    <p>Deleted menus stay here until you restore them or delete them permanently.</p>
                </div>
                <span class="section-note">{{ $trashedMenus->count() }} item{{ $trashedMenus->count() === 1 ? '' : 's' }}</span>
            </div>

            @if ($trashedMenus->isEmpty())
                <div class="empty-state">
                    <i class="fa-solid fa-trash-can" aria-hidden="true"></i>
                    <strong>Trash is empty</strong>
                    Menus you remove will appear here, so nothing is lost by accident.
                </div>
            @else
                <div class="trash-list">
                    @foreach ($trashedMenus as $trashedMenu)
                        @php
                            $trashImage = $trashedMenu->images->first()?->path ?? $trashedMenu->image_url;
                            $trashImageUrl = $trashImage
                                ? (\Illuminate\Support\Str::startsWith($trashImage, ['http://', 'https://'])
                                    ? $trashImage
                                    : '/' . ltrim($trashImage, '/'))
                                : null;
                        @endphp
                        <div class="trash-row">
                            @if ($trashImageUrl)
                                <img src="{{ $trashImageUrl }}" alt="" loading="lazy">
                            @else
                                <span class="trash-thumb" aria-hidden="true"></span>
                            @endif
                            <div class="trash-info">
                                <strong>{{ $trashedMenu->name }}</strong>
                                <span>{{ $trashedMenu->category }} &middot; deleted {{ $trashedMenu->deleted_at->diffForHumans() }}</span>
                            </div>
                            <div class="trash-actions">
                                <form action="{{ route('owner.menus.restore', $trashedMenu->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-outline btn-sm">
                                        <i class="fa-solid fa-rotate-left" aria-hidden="true"></i> Restore
                                    </button>
                                </form>
                                <form action="{{ route('owner.menus.force-delete', $trashedMenu->id) }}" method="POST"
                                      data-confirm-force-delete="{{ $trashedMenu->name }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fa-solid fa-trash-can" aria-hidden="true"></i> Delete forever
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <div class="dash-grid reviews-section">
            <section class="card dash-card" id="reviews">
                <div class="section-head">
                    <div>
                        <h2><i class="fa-solid fa-comment-dots" aria-hidden="true"></i> Reviews to moderate</h2>
                        <p>Approve reviews before they appear on your menu cards.</p>
                    </div>
                    <span class="section-note">{{ $pendingReviews->count() }} pending</span>
                </div>

                @if ($pendingReviews->isEmpty())
                    <div class="empty-state">
                        <i class="fa-regular fa-circle-check" aria-hidden="true"></i>
                        <strong>No pending reviews</strong>
                        New student reviews will wait here for approval.
                    </div>
                @else
                    <div class="review-list">
                        @foreach ($pendingReviews as $review)
                            <div class="review-card">
                                <div class="review-card-head">
                                    <div>
                                        <strong>{{ $review->reviewer_name ?: 'Student' }}</strong>
                                        <span>{{ $review->menu?->name }} &middot; {{ $review->created_at->format('d M Y, H:i') }}</span>
                                    </div>
                                    <span class="review-stars" aria-label="{{ $review->rating }} out of 5">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i class="fa-solid fa-star" aria-hidden="true"></i>
                                        @endfor
                                    </span>
                                </div>
                                @if ($review->comment)
                                    <p class="review-comment">{{ $review->comment }}</p>
                                @endif
                                @if ($review->photo_path)
                                    <a href="{{ \Illuminate\Support\Str::startsWith($review->photo_path, ['http://', 'https://']) ? $review->photo_path : '/' . ltrim($review->photo_path, '/') }}"
                                       target="_blank" rel="noopener">
                                        <img class="review-photo" src="{{ \Illuminate\Support\Str::startsWith($review->photo_path, ['http://', 'https://']) ? $review->photo_path : '/' . ltrim($review->photo_path, '/') }}"
                                             alt="Review photo for {{ $review->menu?->name }}" loading="lazy">
                                    </a>
                                @endif
                                <div class="review-form-row">
                                    <form action="{{ route('owner.reviews.update', $review->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="action" value="approve">
                                        <button type="submit" class="btn btn-primary btn-sm">
                                            <i class="fa-solid fa-check" aria-hidden="true"></i> Approve
                                        </button>
                                    </form>
                                    <form action="{{ route('owner.reviews.update', $review->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="action" value="reject">
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="fa-solid fa-xmark" aria-hidden="true"></i> Reject
                                        </button>
                                    </form>
                                    <form action="{{ route('owner.reviews.update', $review->id) }}" method="POST" style="display:flex;gap:4px;flex:1;min-width:160px;">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="action" value="reply">
                                        <input type="text" name="owner_reply" maxlength="500" placeholder="Reply to this review">
                                        <button type="submit" class="btn btn-outline btn-sm">
                                            <i class="fa-solid fa-reply" aria-hidden="true"></i> Reply
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            <section class="card dash-card">
                <div class="section-head">
                    <div>
                        <h2><i class="fa-solid fa-star-half-stroke" aria-hidden="true"></i> Latest approved reviews</h2>
                        <p>Reply to feedback or remove reviews that break the rules.</p>
                    </div>
                    <span class="section-note">{{ $recentReviews->count() }} recent</span>
                </div>

                @if ($recentReviews->isEmpty())
                    <div class="empty-state">
                        <i class="fa-regular fa-star" aria-hidden="true"></i>
                        <strong>No approved reviews yet</strong>
                        Approved reviews appear on your student menu cards.
                    </div>
                @else
                    <div class="review-list">
                        @foreach ($recentReviews as $review)
                            <div class="review-card">
                                <div class="review-card-head">
                                    <div>
                                        <strong>{{ $review->reviewer_name ?: 'Student' }}</strong>
                                        <span>{{ $review->menu?->name }} &middot; {{ $review->created_at->format('d M Y') }}</span>
                                    </div>
                                    <span class="review-stars" aria-label="{{ $review->rating }} out of 5">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i class="fa-solid fa-star" aria-hidden="true"></i>
                                        @endfor
                                    </span>
                                </div>
                                @if ($review->comment)
                                    <p class="review-comment">{{ $review->comment }}</p>
                                @endif
                                @if ($review->owner_reply)
                                    <p class="review-comment"><strong>Your reply:</strong> {{ $review->owner_reply }}</p>
                                @endif
                                <div class="review-form-row">
                                    <form action="{{ route('owner.reviews.update', $review->id) }}" method="POST" style="display:flex;gap:4px;flex:1;min-width:160px;">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="action" value="reply">
                                        <input type="text" name="owner_reply" maxlength="500" value="{{ $review->owner_reply }}" placeholder="Write a reply">
                                        <button type="submit" class="btn btn-outline btn-sm">
                                            <i class="fa-solid fa-reply" aria-hidden="true"></i> Reply
                                        </button>
                                    </form>
                                    <form action="{{ route('owner.reviews.destroy', $review->id) }}" method="POST"
                                          data-confirm-review-delete>
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="fa-solid fa-trash-can" aria-hidden="true"></i> Remove
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>

        <section class="card dash-card" style="margin-top:16px;">
            <div class="section-head">
                <div>
                    <h2><i class="fa-regular fa-clock" aria-hidden="true"></i> Today&rsquo;s pickup slots</h2>
                    <p>Capacity is shared across all canteens, so the kitchen never gets overwhelmed.</p>
                </div>
                <span class="section-note">{{ $pickupSlots->count() }} active slots</span>
            </div>

            @forelse ($pickupSlots as $slot)
                <div class="low-stock-row">
                    <strong>{{ $slot->label }}</strong>
                    <span style="color:var(--heading);">{{ $slot->used_today }} / {{ $slot->capacity }} used</span>
                </div>
            @empty
                <div class="empty-state">
                    <i class="fa-regular fa-clock" aria-hidden="true"></i>
                    <strong>No active pickup slots</strong>
                    Pickup slots can be configured from the database seeder.
                </div>
            @endforelse
        </section>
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
                <span class="gallery-credit">Photos: menu gallery</span>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('add-menu-form');
            const input = document.getElementById('menu-images');
            const preview = document.getElementById('image-preview');
            const hint = document.getElementById('menu-images-hint');

            if (form && input && preview) {
                const defaultHint = hint ? hint.innerHTML : '';
                const maxFiles = 3;
                let previewUrls = [];

                function releasePreviews() {
                    previewUrls.forEach(function (url) {
                        URL.revokeObjectURL(url);
                    });
                    previewUrls = [];
                }

                input.addEventListener('change', function () {
                    if (input.files.length > maxFiles) {
                        const transfer = new DataTransfer();

                        Array.from(input.files).slice(0, maxFiles).forEach(function (file) {
                            transfer.items.add(file);
                        });

                        input.files = transfer.files;

                        if (hint) {
                            hint.innerHTML = '<strong>Maximum 3 photos.</strong> Extra photos were skipped.';
                        }
                    } else if (hint) {
                        hint.innerHTML = defaultHint;
                    }

                    releasePreviews();
                    preview.innerHTML = '';

                    Array.from(input.files).forEach(function (file, index) {
                        const url = URL.createObjectURL(file);
                        const figure = document.createElement('figure');
                        const image = document.createElement('img');
                        const caption = document.createElement('figcaption');

                        previewUrls.push(url);
                        image.src = url;
                        image.alt = file.name;
                        caption.textContent = index === 0 ? 'Cover' : 'Photo ' + (index + 1);

                        figure.appendChild(image);
                        figure.appendChild(caption);
                        preview.appendChild(figure);
                    });
                });

                form.addEventListener('submit', function () {
                    const button = form.querySelector('button[type="submit"]');

                    if (button) {
                        button.disabled = true;
                        button.innerHTML = '<i class="fa-solid fa-spinner fa-spin" aria-hidden="true"></i> Saving...';
                    }
                });
            }

            const selectAll = document.getElementById('select-all-menus');
            const bulkButton = document.getElementById('bulk-delete-btn');

            function menuCheckboxes() {
                return Array.from(document.querySelectorAll('.menu-select'));
            }

            function selectedCount() {
                return menuCheckboxes().filter(function (checkbox) {
                    return checkbox.checked;
                }).length;
            }

            function refreshBulkState() {
                const checkboxes = menuCheckboxes();
                const selected = selectedCount();

                if (bulkButton) {
                    bulkButton.disabled = selected === 0;
                }

                if (selectAll) {
                    selectAll.checked = checkboxes.length > 0 && selected === checkboxes.length;
                    selectAll.indeterminate = selected > 0 && selected < checkboxes.length;
                }
            }

            if (selectAll) {
                selectAll.addEventListener('change', function () {
                    menuCheckboxes().forEach(function (checkbox) {
                        checkbox.checked = selectAll.checked;
                    });

                    refreshBulkState();
                });
            }

            document.addEventListener('change', function (event) {
                if (event.target.classList.contains('menu-select')) {
                    refreshBulkState();
                }
            });

            refreshBulkState();

            document.addEventListener('submit', function (event) {
                const target = event.target;

                if (target.matches('[data-confirm-delete]')) {
                    const name = target.dataset.confirmDelete;

                    if (!window.confirm('Move "' + name + '" to Trash? You can restore it from the Trash section.')) {
                        event.preventDefault();
                    }

                    return;
                }

                if (target.matches('[data-confirm-bulk]')) {
                    const count = selectedCount();
                    const label = 'Move ' + count + ' selected menu' + (count === 1 ? '' : 's') + ' to Trash? You can restore them later.';

                    if (!count || !window.confirm(label)) {
                        event.preventDefault();
                    }

                    return;
                }

                if (target.matches('[data-confirm-force-delete]')) {
                    const name = target.dataset.confirmForceDelete;

                    if (!window.confirm('Permanently delete "' + name + '"? Photos will be removed and this cannot be undone.')) {
                        event.preventDefault();
                    }

                    return;
                }

                if (target.matches('[data-confirm-review-delete]')) {
                    if (!window.confirm('Delete this review permanently?')) {
                        event.preventDefault();
                    }
                }
            });

            document.addEventListener('change', function (event) {
                if (!event.target.matches('[data-status-select]')) {
                    return;
                }

                const form = event.target.closest('[data-status-form]');
                const reason = form ? form.querySelector('.cancel-reason-input') : null;

                if (reason) {
                    reason.hidden = event.target.value !== 'Cancelled';
                    reason.required = event.target.value === 'Cancelled';
                }
            });

            const feedUrl = @json(route('owner.orders.feed'));
            let lastSignature = null;

            function pollOwnerFeed() {
                fetch(feedUrl, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    credentials: 'same-origin'
                })
                    .then(function (response) {
                        return response.ok ? response.json() : null;
                    })
                    .then(function (data) {
                        if (!data || !data.authenticated) {
                            return;
                        }

                        document.querySelectorAll('[data-owner-pending]').forEach(function (element) {
                            element.textContent = data.pending_count;
                        });

                        document.title = (data.pending_count > 0 ? '(' + data.pending_count + ') ' : '') + '{{ $canteen->name }} Owner Dashboard — CampusBites';

                        if (lastSignature !== null && lastSignature !== data.signature && data.pending_count > 0) {
                            const banner = document.querySelector('.notif-banner div');

                            if (banner) {
                                banner.innerHTML = '<strong>' + data.pending_count + ' new order' + (data.pending_count === 1 ? '' : 's') + ' waiting.</strong> Refresh the page to see the latest orders.';
                            }
                        }

                        lastSignature = data.signature;
                    })
                    .catch(function () {
                        // Keep the dashboard usable when polling briefly fails.
                    });
            }

            if (feedUrl) {
                pollOwnerFeed();
                window.setInterval(pollOwnerFeed, 20000);
            }
        });
    </script>
    @endpush

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const galleryModal = document.getElementById('gallery-modal');
            const galleryTrack = document.getElementById('gallery-track');
            const galleryTitle = document.getElementById('gallery-title');
            const galleryCounter = document.getElementById('gallery-counter');
            const galleryDots = document.getElementById('gallery-dots');
            const galleryPrev = document.getElementById('gallery-prev');
            const galleryNext = document.getElementById('gallery-next');

            if (!galleryModal || !galleryTrack || !galleryTitle || !galleryCounter || !galleryDots || !galleryPrev || !galleryNext) {
                return;
            }

            let galleryImages = [];
            let galleryIndex = 0;
            let galleryTrigger = null;

            function openGallery(trigger) {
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
                if (!galleryImages.length) {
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
                if (galleryModal.hidden) {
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

            document.addEventListener('click', function (event) {
                const trigger = event.target.closest('.stock-thumb[data-gallery]');

                if (trigger) {
                    event.preventDefault();
                    openGallery(trigger);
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
                }
            });

            document.addEventListener('keydown', function (event) {
                if (galleryModal.hidden) {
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
        });
    </script>
    @endpush
@endsection
