{{--
    LUMA — Liquid Glass v7 (Clear Liquid Glass)
    All interface styles use tokens in :root for consistency across all pages.
--}}
<style>
    :root {
        color-scheme: dark;
        --luma-dusty-pink: #C9959D;
        --luma-olive: #858B68;
        --luma-brown: #80634F;
        --luma-cream: #EDE5DA;
        --luma-taupe: #B7A99A;
        --luma-espresso: #40382F;
        --luma-bg: #2a1f17;
        --luma-bg-deep: #1c140e;
        --luma-text: #f4ece2;
        --luma-muted: rgba(244, 236, 226, 0.74);
        --luma-surface: rgba(255, 240, 226, 0.07);
        --luma-surface-strong: rgba(255, 240, 226, 0.14);
        --luma-surface-solid: rgba(28, 20, 14, 0.92);
        --luma-border: rgba(255, 228, 208, 0.22);
        --luma-border-strong: rgba(255, 228, 208, 0.36);
        --luma-accent: #d8a2aa;
        --luma-accent-strong: #ecbcc2;
        --luma-accent-soft: rgba(216, 162, 170, 0.22);
        --luma-cyan: #858B68;
        --luma-danger: #b45a5a;
        --luma-danger-soft: rgba(180, 90, 90, 0.16);
        --luma-success: #858B68;
        --luma-success-soft: rgba(133, 139, 104, 0.16);
        --luma-warning: #a07a4a;
        --luma-warning-soft: rgba(160, 122, 74, 0.16);
        --luma-radius: 22px;
        --luma-radius-sm: 13px;
        --luma-shadow: 0 22px 60px rgba(0, 0, 0, 0.32);
        --luma-shadow-soft: 0 10px 28px rgba(0, 0, 0, 0.22);
        --luma-blur: 20px;
        --luma-font-display: "Poppins", "Segoe UI", system-ui, sans-serif;
        --luma-font-subhead: "Poppins", "Segoe UI", system-ui, sans-serif;
        --luma-font-body: "Poppins", "Segoe UI", system-ui, sans-serif;
        --luma-font-serif: "Instrument Serif", Georgia, serif;
        --luma-stone: #D1C7BA;
        --luma-z-base: 1;
        --luma-z-sticky: 100;
        --luma-z-header: 1000;
        --luma-z-dropdown: 5000;
        --luma-z-modal: 9000;
        --luma-z-toast: 9999;
    }

    * { box-sizing: border-box; }
    html { scroll-behavior: smooth; background-color: var(--luma-bg); }
    .topbar, .menu { overflow: visible; }

    body {
        margin: 0;
        min-height: 100vh;
        background: linear-gradient(rgba(32, 21, 14, 0.87), rgba(32, 21, 14, 0.87)), url('/images/leopard-bg.jpg') center / 2400px auto fixed no-repeat, var(--luma-bg);
        color: var(--luma-text);
        font-family: var(--luma-font-body);
        font-size: 15px;
        line-height: 1.65;
        -webkit-font-smoothing: antialiased;
        overflow-x: hidden;
    }

    a { color: var(--luma-accent-strong); text-decoration: none; }
    a:hover { text-decoration: underline; }

    h1 {
        font-family: var(--luma-font-display);
        font-weight: 600;
    }
    h2, h3 {
        font-family: var(--luma-font-subhead);
        font-weight: 400;
        line-height: 1.2;
        margin: 0 0 0.4rem;
        letter-spacing: -0.01em;
        color: var(--luma-text);
    }
    h1 { font-size: clamp(1.6rem, 2.6vw, 2.15rem); }
    h2 { font-size: 1.3rem; }
    h3 { font-size: 1.05rem; }
    p { margin: 0 0 1rem; }
    small, .muted { color: var(--luma-muted); }
    .eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.66rem;
        font-weight: 600;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        color: #f1dcd4;
        margin-bottom: 0.9rem;
        padding: 0.4rem 0.85rem;
        border-radius: 999px;
        border: 1px solid rgba(255, 226, 206, 0.28);
        background: linear-gradient(135deg, rgba(255, 240, 226, 0.1), rgba(255, 240, 226, 0.03)), rgba(56, 40, 28, 0.4);
        backdrop-filter: var(--lg-blur);
        -webkit-backdrop-filter: var(--lg-blur);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.3);
    }
    .eyebrow::before {
        content: "";
        width: 8px;
        height: 8px;
        flex: none;
        border-radius: 50%;
        background: var(--luma-accent);
        box-shadow: 0 0 10px rgba(216, 162, 170, 0.8);
    }

    /* ---------- Liquid glass base ---------- */
    .glass, .card, .card-soft, .stat, .auth-card, .feature-card, .landing-closing, .preview-panel, .topbar, .sidebar, .menu-panel, .modal-panel, .modal-backdrop-panel, .alert, .toast, .tooltip, .detail-panel, .step-card, .filters, .table-wrap, .empty, .topic-item, .calendar-cell, .step-num, .preview-tile, .preview-chart, .preview-side span, .tabs {
        background: radial-gradient(circle at var(--mx, 50%) var(--my, 50%), rgba(255, 255, 255, 0.10), transparent 60%), linear-gradient(135deg, rgba(255, 240, 226, 0.11) 0%, rgba(255, 240, 226, 0.04) 45%, rgba(255, 240, 226, 0.015) 100%), rgba(62, 44, 32, 0.34);
        border: 1px solid rgba(255, 226, 206, 0.26);
        border-radius: var(--luma-radius);
        box-shadow: 0 18px 44px rgba(10, 6, 4, 0.38), inset 0 1px 0 rgba(255, 255, 255, 0.34), inset 0 -1px 0 rgba(0, 0, 0, 0.18), inset 0 0 0 1px rgba(255, 255, 255, 0.04);
        backdrop-filter: var(--lg-blur);
        -webkit-backdrop-filter: var(--lg-blur);
        transform-style: preserve-3d;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        position: relative;
        overflow: hidden;
    }
    .glass:hover, .card:hover, .stat:hover, .feature-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--luma-shadow);
    }
    /* pressed state: subtle compression */
    .glass.is-pressed, .card.is-pressed, .stat.is-pressed, .feature-card.is-pressed,
    .side-link.is-pressed, .btn.is-pressed, .icon-btn.is-pressed, .tab.is-pressed {
        transform: scale(0.985);
        box-shadow: var(--luma-shadow-soft), inset 0 1px 0 rgba(255, 255, 255, 0.4);
    }

    /* ripple */
    .ripple-host { position: relative; overflow: hidden; }
    .ripple {
        position: absolute;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.55) 0%, rgba(255, 255, 255, 0) 70%);
        transform: scale(0);
        animation: lumaRipple 0.6s ease-out forwards;
        pointer-events: none;
        z-index: 0;
    }
    @keyframes lumaRipple {
        to { transform: scale(2.6); opacity: 0; }
    }

    /* ---------- App shell ---------- */
    .app-shell { min-height: 100vh; padding: 1rem; display: flex; justify-content: center; }
    .app-frame { width: min(1320px, 100%); display: grid; grid-template-columns: 248px minmax(0, 1fr); gap: 1rem; align-items: start; perspective: 1600px; }
    .app-main { min-width: 0; display: grid; gap: 1rem; }
    .sidebar { position: sticky; top: 1rem; padding: 1.25rem 0.9rem; display: grid; gap: 1.25rem; max-height: calc(100vh - 2rem); overflow: visible; will-change: transform; transform: translateZ(0); backface-visibility: hidden; isolation: isolate; }
    .brand { display: inline-flex; align-items: baseline; gap: 0.15rem; font-family: var(--luma-font-display); font-weight: 500; letter-spacing: 0.22em; font-size: 1.15rem; color: var(--luma-text); padding: 0 0.5rem; }
    .brand:hover { text-decoration: none; }
    .brand span { color: var(--luma-accent); }
    .brand small { font-family: var(--luma-font-body); letter-spacing: 0.02em; font-size: 0.68rem; font-weight: 500; display: block; margin-top: 0.15rem; padding-left: 0.6rem; color: var(--luma-muted); }

    .side-label { font-size: 0.68rem; letter-spacing: 0.16em; text-transform: uppercase; color: var(--luma-muted); padding: 0 0.65rem; margin-bottom: 0.35rem; }
    .side-nav { display: grid; gap: 0.25rem; }
    .side-link { display: flex; align-items: center; gap: 0.7rem; padding: 0.62rem 0.75rem; border-radius: 14px; color: var(--luma-muted); font-size: 0.9rem; font-weight: 600; border: 1px solid transparent; transition: background 0.15s ease, color 0.15s ease, border-color 0.15s ease, transform 0.15s ease; }
    .side-link svg { width: 18px; height: 18px; flex: none; opacity: 0.85; }
    .side-link:hover { color: var(--luma-text); background: var(--luma-surface); border-color: var(--luma-border); text-decoration: none; transform: translateX(3px); }
    .side-link.is-active { color: var(--luma-text); background: linear-gradient(135deg, rgba(201, 149, 157, 0.28), rgba(133, 139, 104, 0.22)); border-color: rgba(201, 149, 157, 0.45); box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.18); }
    .side-link.is-active svg { opacity: 1; color: var(--luma-accent-strong); }
    .side-count { margin-left: auto; font-size: 0.72rem; padding: 0.05rem 0.45rem; border-radius: 999px; background: var(--luma-danger-soft); color: var(--luma-danger); border: 1px solid rgba(232, 90, 106, 0.35); animation: lumaPulse 1.8s ease-in-out infinite; }
    .menu-panel { animation: lumaMenuIn 0.22s ease-out; }
    @keyframes lumaMenuIn { from { opacity: 0; transform: translateY(-6px) scale(0.98); } to { opacity: 1; transform: none; } }
    .side-foot { margin-top: auto; display: grid; gap: 0.5rem; padding-top: 0.5rem; border-top: 1px solid var(--luma-border); }
    .side-user { display: flex; align-items: center; gap: 0.65rem; padding: 0.4rem 0.55rem; }
    .avatar { width: 36px; height: 36px; flex: none; border-radius: 50%; display: grid; place-items: center; font-weight: 700; font-size: 0.85rem; color: #fff; background: linear-gradient(135deg, var(--luma-accent), var(--luma-cyan)); border: 1px solid rgba(255, 255, 255, 0.35); box-shadow: 0 0 0 4px rgba(255,255,255,0.08); }
    .side-user-info { min-width: 0; line-height: 1.25; }
    .side-user-info strong { display: block; font-size: 0.84rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .side-user-info small { font-size: 0.72rem; }

    .topbar { display: flex; align-items: center; gap: 0.75rem; padding: 0.65rem 0.85rem; position: sticky; top: 1rem; z-index: var(--luma-z-header); overflow: visible; }
    .topbar-search { flex: 1 1 220px; min-width: 0; display: flex; align-items: center; gap: 0.55rem; padding: 0 0.85rem; border-radius: 999px; background: rgba(237, 229, 218, 0.06); border: 1px solid var(--luma-border); backdrop-filter: var(--lg-blur); }
    .topbar-search svg { width: 16px; height: 16px; color: var(--luma-muted); flex: none; }
    .topbar-search input { width: 100%; border: 0; background: transparent; padding: 0.55rem 0; color: var(--luma-text); font: inherit; outline: none; box-shadow: none !important; }
    .topbar-actions { display: flex; align-items: center; gap: 0.4rem; margin-left: auto; }
    .icon-btn { display: inline-grid; place-items: center; width: 38px; height: 38px; border-radius: 50%; border: 1px solid rgba(255, 226, 206, 0.28); background: radial-gradient(circle at var(--mx, 50%) var(--my, 50%), rgba(255, 255, 255, 0.14), transparent 60%), linear-gradient(135deg, rgba(255, 240, 226, 0.12), rgba(255, 240, 226, 0.03)), rgba(62, 44, 32, 0.36); color: var(--luma-text); cursor: pointer; font: inherit; backdrop-filter: var(--lg-blur); -webkit-backdrop-filter: var(--lg-blur); box-shadow: 0 8px 20px rgba(10, 6, 4, 0.32), inset 0 1px 0 rgba(255, 255, 255, 0.4); transition: transform 0.15s ease, background 0.15s ease; }
    .icon-btn:hover { background: var(--luma-surface-strong); text-decoration: none; transform: scale(1.08); }
    .icon-btn svg { width: 17px; height: 17px; }
    .menu { position: relative; }
    .menu > summary { list-style: none; cursor: pointer; position: relative; z-index: 2; }
    .menu > summary::-webkit-details-marker { display: none; }
    .menu-panel { position: absolute; right: 0; top: calc(100% + 0.5rem); min-width: 240px; padding: 0.7rem; border-radius: 18px; border: 1px solid var(--luma-border-strong); box-shadow: 0 20px 60px rgba(0, 0, 0, 0.45), inset 0 1px 0 rgba(255, 255, 255, 0.38); z-index: var(--luma-z-dropdown); display: grid; gap: 0.25rem; background: radial-gradient(circle at var(--mx, 50%) var(--my, 50%), rgba(255, 255, 255, 0.14), transparent 60%), linear-gradient(135deg, rgba(255, 240, 226, 0.12), rgba(255, 240, 226, 0.04)), rgba(46, 32, 22, 0.56); backdrop-filter: var(--lg-blur); -webkit-backdrop-filter: var(--lg-blur); }
    html[data-theme="ivory"] .menu-panel { background: radial-gradient(circle at var(--mx, 50%) var(--my, 50%), rgba(255, 255, 255, 0.5), transparent 60%), linear-gradient(135deg, rgba(255, 255, 255, 0.65), rgba(255, 255, 255, 0.35)), rgba(244, 239, 231, 0.55); border-color: rgba(64, 56, 47, 0.28); }
    .menu[open] > summary { background: var(--luma-surface-strong); border-color: var(--luma-border-strong); box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.5), 0 0 0 3px var(--luma-accent-soft); }
    .menu-panel .side-link { padding: 0.5rem 0.6rem; font-size: 0.85rem; }
    .menu-title { font-size: 0.72rem; letter-spacing: 0.14em; text-transform: uppercase; color: var(--luma-muted); padding: 0.25rem 0.55rem; }
    .menu-note { font-size: 0.82rem; color: var(--luma-muted); padding: 0.3rem 0.55rem; }

    .page { width: 100%; margin: 0 auto; padding: 0.35rem 0.15rem 3rem; }

    /* ---------- Cards ---------- */
    .card {
        padding: 1.25rem;
    }
    .card-soft { border-radius: 16px; padding: 1rem; }

    .stack { display: grid; gap: 1.25rem; }
    .grid { display: grid; gap: 1.25rem; }
    .card { margin: 0; }
    .grid-2 { grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); }
    .grid-3 { grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); }
    .grid-4 { grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); }
    .grid-5 { grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); }
    .subject-layout { grid-template-columns: minmax(0, 1.4fr) minmax(0, 1fr); align-items: start; }
    .dash-layout { grid-template-columns: minmax(0, 1.65fr) minmax(0, 1fr); align-items: start; gap: 2rem; }
    .dash-main { display: grid; gap: 1.5rem; min-width: 0; }
    .dash-side { display: grid; gap: 1.5rem; min-width: 0; }
    @media (max-width: 1020px) { .dash-layout { grid-template-columns: minmax(0, 1fr); } }
    @media (max-width: 860px) {
        .subject-layout { grid-template-columns: minmax(0, 1fr); }
        .app-frame { grid-template-columns: minmax(0, 1fr); }
        .sidebar { position: static; max-height: none; display: none; }
        .topbar { top: 0.5rem; flex-wrap: wrap; }
        .topbar-search { order: 3; flex-basis: 100%; }
    }

    /* ---------- Forms ---------- */
    .field { display: grid; gap: 0.4rem; }
    .field label { font-size: 0.82rem; font-weight: 600; color: var(--luma-text); opacity: 0.86; }

    input[type="text"], input[type="email"], input[type="password"], input[type="number"],
    input[type="file"], input[type="datetime-local"], input[type="date"], input[type="search"],
    textarea, select {
        width: 100%;
        padding: 0.7rem 0.85rem;
        border-radius: var(--luma-radius-sm);
        border: 1px solid var(--luma-border);
        background: rgba(237, 229, 218, 0.06);
        color: var(--luma-text);
        font: inherit;
        outline: none;
        backdrop-filter: var(--lg-blur);
        -webkit-backdrop-filter: var(--lg-blur);
        transition: border-color 0.15s ease, box-shadow 0.15s ease, transform 0.15s ease;
    }
    html[data-theme="ivory"] input, html[data-theme="ivory"] textarea, html[data-theme="ivory"] select {
        background: rgba(255, 255, 255, 0.55);
    }
    input:focus, select:focus, textarea:focus {
        border-color: var(--luma-accent);
        box-shadow: 0 0 0 3px var(--luma-accent-soft);
        transform: scale(1.01);
    }
    select {
        background: linear-gradient(180deg, rgba(237, 229, 218, 0.08), rgba(237, 229, 218, 0.03));
        backdrop-filter: var(--lg-blur);
    }
    html[data-theme="ivory"] select {
        background: linear-gradient(180deg, rgba(255, 255, 255, 0.75), rgba(255, 255, 255, 0.45));
    }
    textarea { resize: vertical; min-height: 92px; }
    ::placeholder { color: var(--luma-muted); opacity: 0.75; }

    /* sliders & toggles */
    input[type="range"] {
        -webkit-appearance: none; appearance: none;
        width: 100%; height: 8px; border-radius: 999px;
        background: rgba(237, 229, 218, 0.08);
        outline: none; border: 1px solid var(--luma-border);
        backdrop-filter: var(--lg-blur);
    }
    input[type="range"]::-webkit-slider-thumb {
        -webkit-appearance: none; appearance: none;
        width: 20px; height: 20px; border-radius: 50%;
        background: linear-gradient(135deg, var(--luma-accent), var(--luma-cyan));
        border: 2px solid rgba(255, 255, 255, 0.6);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        cursor: pointer; transition: transform 0.15s ease;
    }
    input[type="range"]::-webkit-slider-thumb:hover { transform: scale(1.2); }
    input[type="range"]::-moz-range-thumb {
        width: 20px; height: 20px; border-radius: 50%;
        background: linear-gradient(135deg, var(--luma-accent), var(--luma-cyan));
        border: 2px solid rgba(255, 255, 255, 0.6);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        cursor: pointer;
    }
    .toggle {
        position: relative; display: inline-block; width: 44px; height: 24px;
    }
    .toggle input { opacity: 0; width: 0; height: 0; }
    .toggle .slider {
        position: absolute; inset: 0; border-radius: 999px;
        background: linear-gradient(180deg, rgba(237, 229, 218, 0.08), rgba(237, 229, 218, 0.03));
        border: 1px solid var(--luma-border);
        backdrop-filter: var(--lg-blur);
        -webkit-backdrop-filter: var(--lg-blur);
        transition: background 0.2s ease;
        cursor: pointer;
    }
    .toggle .slider::before {
        content: ""; position: absolute; left: 3px; top: 3px;
        width: 16px; height: 16px; border-radius: 50%;
        background: linear-gradient(135deg, #fff, rgba(255,255,255,0.7));
        box-shadow: 0 2px 6px rgba(0,0,0,0.3);
        transition: transform 0.2s ease;
    }
    .toggle input:checked + .slider { background: var(--luma-accent-soft); border-color: var(--luma-accent); }
    .toggle input:checked + .slider::before { transform: translateX(20px); }

    .checkbox { display: flex; align-items: center; gap: 0.5rem; font-size: 0.88rem; color: var(--luma-muted); }
    .checkbox input { accent-color: var(--luma-accent); }

    .file-picker { display: flex; align-items: center; gap: 0.65rem; flex-wrap: wrap; }
    .file-picker-input { position: absolute; width: 1px; height: 1px; opacity: 0; pointer-events: none; }
    .file-picker-button { cursor: pointer; }
    .file-picker-name { font-size: 0.82rem; color: var(--luma-muted); }

    /* ---------- Tabs ---------- */
    .tabs { display: flex; gap: 0.4rem; padding: 0.35rem; border-radius: 16px; }
    .tab { padding: 0.5rem 1rem; border-radius: 12px; color: var(--luma-muted); font-weight: 600; font-size: 0.88rem; cursor: pointer; border: 1px solid transparent; transition: background 0.15s ease, color 0.15s ease, transform 0.15s ease; }
    .tab:hover { color: var(--luma-text); background: rgba(255,255,255,0.12); transform: scale(1.04); }
    .tab.is-active { color: var(--luma-text); background: var(--luma-accent-soft); border-color: var(--luma-accent); }

    /* ---------- Buttons ---------- */
    .btn { display: inline-flex; align-items: center; justify-content: center; gap: 0.4rem; padding: 0.72rem 1.35rem; border-radius: 999px; border: 1px solid rgba(255, 228, 208, 0.3); background: radial-gradient(circle at var(--mx, 50%) var(--my, 50%), rgba(255, 255, 255, 0.16), transparent 60%), linear-gradient(135deg, rgba(255, 240, 226, 0.13), rgba(255, 240, 226, 0.04)), rgba(62, 44, 32, 0.36); color: #fff; font: inherit; font-weight: 600; font-size: 0.9rem; cursor: pointer; backdrop-filter: var(--lg-blur); -webkit-backdrop-filter: var(--lg-blur); box-shadow: 0 8px 22px rgba(10, 6, 4, 0.3), inset 0 1px 0 rgba(255, 255, 255, 0.4), inset 0 -2px 6px rgba(0, 0, 0, 0.12); transition: transform 0.12s ease, filter 0.12s ease, background 0.12s ease, border-color 0.12s ease, box-shadow 0.12s ease; white-space: nowrap; position: relative; overflow: hidden; }
    .btn:hover { filter: brightness(1.1); text-decoration: none; transform: translateY(-1px); box-shadow: 0 12px 28px rgba(10, 6, 4, 0.38), inset 0 1px 0 rgba(255, 255, 255, 0.5); }
    .btn:active { transform: translateY(1px) scale(0.98); }
    .btn:focus-visible, .icon-btn:focus-visible, .side-link:focus-visible, a:focus-visible, button:focus-visible { outline: 2px solid var(--luma-accent-strong); outline-offset: 2px; }
        .btn-primary {
        background: radial-gradient(circle at var(--mx, 50%) var(--my, 50%), rgba(255, 255, 255, 0.35), transparent 60%), linear-gradient(135deg, rgba(226, 160, 170, 0.9), rgba(168, 104, 116, 0.82));
        color: #fff8f6;
        border-color: rgba(255, 220, 226, 0.6);
        box-shadow: 0 10px 26px rgba(120, 58, 70, 0.38), inset 0 1px 0 rgba(255, 255, 255, 0.55), inset 0 -1px 0 rgba(80, 20, 30, 0.25);
        backdrop-filter: var(--lg-blur);
        -webkit-backdrop-filter: var(--lg-blur);
    }
    .btn-primary:hover { filter: brightness(1.08); box-shadow: 0 14px 32px rgba(120, 58, 70, 0.46), inset 0 1px 0 rgba(255, 255, 255, 0.65); }
    html[data-theme="ivory"] .btn-primary { color: #fff8f6; background: linear-gradient(135deg, rgba(214, 150, 160, 0.92), rgba(168, 104, 116, 0.88)); border-color: rgba(255, 220, 226, 0.6); }
    .btn-ghost { background: linear-gradient(135deg, rgba(255, 240, 226, 0.11), rgba(255, 240, 226, 0.03)), rgba(50, 36, 26, 0.34); border-color: rgba(255, 226, 206, 0.36); color: #f6eee4; backdrop-filter: var(--lg-blur); -webkit-backdrop-filter: var(--lg-blur); }
    html[data-theme="ivory"] .btn-ghost { background: linear-gradient(180deg, rgba(255, 255, 255, 0.62), rgba(255, 255, 255, 0.3)); color: #3a2e24; }
    .btn-danger { background: var(--luma-danger-soft); border-color: rgba(232, 90, 106, 0.35); color: var(--luma-danger); backdrop-filter: var(--lg-blur); -webkit-backdrop-filter: var(--lg-blur); }
    .btn-danger:hover { filter: brightness(1.12); }
    .btn-block { width: 100%; }
    .btn-sm { padding: 0.4rem 0.72rem; font-size: 0.8rem; border-radius: 10px; }
    .link-button { display: inline-flex; align-items: center; padding: 0.45rem 0.8rem; border-radius: 999px; color: var(--luma-muted); font-size: 0.88rem; font-weight: 500; border: 1px solid var(--luma-border); background: radial-gradient(circle at var(--mx, 50%) var(--my, 50%), rgba(255, 255, 255, 0.16), transparent 60%), linear-gradient(135deg, rgba(255, 255, 255, 0.08), rgba(255, 255, 255, 0.02)), rgba(237, 229, 218, 0.05); cursor: pointer; font-family: inherit; backdrop-filter: var(--lg-blur); -webkit-backdrop-filter: var(--lg-blur); box-shadow: var(--luma-shadow-soft), inset 0 1px 0 rgba(255, 255, 255, 0.42); transition: transform 0.15s ease, background 0.15s ease, border-color 0.15s ease, color 0.15s ease; }
    .link-button:hover { color: var(--luma-text); background: var(--luma-surface-strong); border-color: var(--luma-border-strong); transform: translateY(-1px); }
    .link-button:active { transform: translateY(1px) scale(0.98); }
    .link-button:focus-visible { outline: 2px solid var(--luma-accent-strong); outline-offset: 2px; }
    .actions { display: flex; flex-wrap: wrap; align-items: center; gap: 0.5rem; }

    /* ---------- Alerts ---------- */
    .alert { border-radius: 16px; padding: 0.8rem 1rem; font-size: 0.88rem; border: 1px solid transparent; margin-bottom: 1rem; backdrop-filter: var(--lg-blur); }
    .alert ul { margin: 0; padding-left: 1.1rem; }
    .alert-success { background: var(--luma-success-soft); border-color: rgba(140, 192, 90, 0.35); color: var(--luma-success); }
    .alert-error { background: var(--luma-danger-soft); border-color: rgba(232, 90, 106, 0.35); color: var(--luma-danger); }
    .alert-warning { background: var(--luma-warning-soft); border-color: rgba(217, 160, 74, 0.35); color: var(--luma-warning); }

    /* ---------- Badges ---------- */
    .badge { display: inline-flex; align-items: center; gap: 0.3rem; padding: 0.18rem 0.6rem; border-radius: 999px; font-size: 0.73rem; font-weight: 600; border: 1px solid var(--luma-border); background: var(--luma-surface); color: var(--luma-muted); white-space: nowrap; backdrop-filter: var(--lg-blur); }
    .badge-success { color: var(--luma-success); border-color: rgba(140, 192, 90, 0.35); background: var(--luma-success-soft); }
    .badge-danger { color: var(--luma-danger); border-color: rgba(232, 90, 106, 0.35); background: var(--luma-danger-soft); }
    .badge-warning { color: var(--luma-warning); border-color: rgba(217, 160, 74, 0.35); background: var(--luma-warning-soft); }
    .badge-accent { color: var(--luma-accent-strong); border-color: rgba(237, 229, 218, 0.34); background: var(--luma-accent-soft); }

    /* ---------- Stats & progress ---------- */
    .stat { padding: 1.25rem; }
    .stat strong { display: block; font-family: var(--luma-font-display); font-weight: 500; font-size: 2rem; line-height: 1.1; margin-top: 0.15rem; }
    .stat span { font-size: 0.76rem; color: var(--luma-muted); letter-spacing: 0.02em; }
    .stat small { display: block; font-size: 0.74rem; margin-top: 0.25rem; }

    .progress { height: 8px; border-radius: 999px; background: rgba(237, 229, 218, 0.05); overflow: hidden; border: 1px solid var(--luma-border); }
    html[data-theme="ivory"] .progress { background: rgba(58, 58, 42, 0.12); }
    .progress > span { display: block; height: 100%; border-radius: inherit; background: linear-gradient(90deg, var(--luma-accent), var(--luma-cyan)); transition: width 0.3s ease; }
    .progress-lg { height: 12px; }
    .ring { --value: 0; width: 132px; height: 132px; border-radius: 50%; display: grid; place-items: center; background: conic-gradient(var(--luma-accent) calc(var(--value) * 1%), rgba(237, 229, 218, 0.05) 0); position: relative; flex: none; box-shadow: 0 0 0 6px rgba(255,255,255,0.08); }
    .ring::before { content: ""; position: absolute; inset: 10px; border-radius: 50%; background: rgba(237, 229, 218, 0.08); border: 1px solid var(--luma-border); backdrop-filter: var(--lg-blur); }
    .ring > div { position: relative; text-align: center; line-height: 1.1; }
    .ring strong { font-family: var(--luma-font-display); font-weight: 500; font-size: 1.9rem; display: block; }
    .ring small { font-size: 0.68rem; color: var(--luma-muted); }

    /* ---------- Tables & filters ---------- */
    .table-wrap { overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; font-size: 0.88rem; }
    th, td { padding: 0.78rem 1rem; text-align: left; vertical-align: middle; }
    thead th { font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.1em; color: var(--luma-muted); border-bottom: 1px solid var(--luma-border); white-space: nowrap; font-weight: 600; }
    tbody tr + tr td { border-top: 1px solid rgba(237, 229, 218, 0.04); }
    tbody tr:hover td { background: rgba(237, 229, 218, 0.06); }
    .filters { display: flex; flex-wrap: wrap; gap: 0.6rem; align-items: end; margin-bottom: 1rem; padding: 0.85rem; }
    .filters .field { min-width: 150px; flex: 1 1 150px; }

    /* ---------- Misc ---------- */
    .empty { text-align: center; padding: 2.5rem 1.25rem; border: 1px dashed var(--luma-border-strong); color: var(--luma-muted); }
    .page-head { display: flex; align-items: flex-end; justify-content: space-between; gap: 1rem; flex-wrap: wrap; margin-bottom: 1.1rem; }
    .page-head p { margin-bottom: 0; }
    .pagination { display: flex; flex-wrap: wrap; gap: 0.35rem; margin-top: 1rem; }
    .pagination > * { padding: 0.35rem 0.65rem; border-radius: 9px; border: 1px solid var(--luma-border); background: var(--luma-surface); font-size: 0.8rem; color: var(--luma-muted); backdrop-filter: var(--lg-blur); }
    .pagination .active > * { background: var(--luma-accent-soft); color: var(--luma-accent-strong); border-color: rgba(208, 80, 104, 0.45); }
    .pagination svg { width: 14px; height: 14px; }

    .subject-card { display: grid; gap: 0.65rem; }
    .subject-card a { color: var(--luma-text); }
    .subject-card a:hover { text-decoration: none; color: var(--luma-accent-strong); }
    .subject-meta { display: flex; flex-wrap: wrap; gap: 0.4rem; align-items: center; }

    .topic-list { display: grid; gap: 0.75rem; }
    .topic-item { border-radius: 16px; padding: 0.9rem 1rem; }
    .topic-item-head { display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; flex-wrap: wrap; }
    .topic-status-form { display: inline-flex; align-items: center; gap: 0.4rem; }
    .topic-status-form select { width: auto; padding: 0.35rem 0.5rem; font-size: 0.8rem; }

    details.topic-edit { margin-top: 0.65rem; }
    details.topic-edit summary { cursor: pointer; font-size: 0.82rem; color: var(--luma-muted); user-select: none; }
    details.topic-edit summary:hover { color: var(--luma-text); }
    details.topic-edit[open] summary { margin-bottom: 0.65rem; }

    .inline-form { display: inline; }

    .auth-shell { min-height: 100vh; display: grid; place-items: center; padding: 2rem 1rem; position: relative; }
    .auth-card { width: min(440px, 100%); padding: clamp(1.5rem, 4vw, 2.35rem); }
    .auth-brand { text-align: center; margin-bottom: 1.5rem; }
    .auth-brand strong { display: block; font-family: var(--luma-font-display); font-weight: 500; letter-spacing: 0.3em; font-size: 1.3rem; }
    .auth-brand small { font-size: 0.8rem; }
    .auth-footer { margin-top: 1.25rem; font-size: 0.85rem; color: var(--luma-muted); text-align: center; }

    /* ---------- Landing ---------- */
    .landing { position: relative; min-height: 100vh; background: linear-gradient(rgba(32, 21, 14, 0.87), rgba(32, 21, 14, 0.87)), url('/images/leopard-bg.jpg') center / 2400px auto fixed no-repeat, var(--luma-bg); color: var(--luma-text); overflow-x: clip; overflow-y: visible; }
    .landing h1, .landing h2, .landing h3 { font-family: var(--luma-font-serif); font-weight: 400; }
    .landing-inner { width: min(1160px, 100% - 2.5rem); margin: 0 auto; }
    .landing-nav-wrap { position: sticky; top: 0; z-index: 100; padding: 0.75rem 0 0; }
    .landing-nav { position: static; top: auto; z-index: 100; display: flex; align-items: center; justify-content: space-between; gap: 1rem; padding: 0.8rem 1.25rem; margin: 0.75rem 0 0; flex-wrap: wrap; border-radius: 20px; background: radial-gradient(circle at var(--mx, 50%) var(--my, 50%), rgba(255, 255, 255, 0.12), transparent 60%), linear-gradient(135deg, rgba(255, 240, 226, 0.12), rgba(255, 240, 226, 0.04)), rgba(52, 36, 25, 0.36); border: 1px solid rgba(255, 226, 206, 0.26); backdrop-filter: var(--lg-blur); -webkit-backdrop-filter: var(--lg-blur); box-shadow: 0 14px 36px rgba(10, 6, 4, 0.32), inset 0 1px 0 rgba(255, 255, 255, 0.4); transition: background 0.25s ease, box-shadow 0.25s ease, padding 0.25s ease, border-color 0.25s ease, backdrop-filter 0.25s ease; }
    .landing-nav.is-scrolled { background: radial-gradient(circle at var(--mx, 50%) var(--my, 50%), rgba(255, 255, 255, 0.14), transparent 60%), linear-gradient(135deg, rgba(255, 240, 226, 0.14), rgba(255, 240, 226, 0.05)), rgba(46, 32, 22, 0.5); border-color: var(--luma-border-strong); backdrop-filter: var(--lg-blur); -webkit-backdrop-filter: var(--lg-blur); box-shadow: 0 18px 44px rgba(10, 6, 4, 0.4), inset 0 1px 0 rgba(255,255,255,0.42); padding: 0.65rem 1.25rem; }
    .landing-nav nav { display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap; }
    .landing-nav nav a.nav-link { color: rgba(237, 229, 218, 0.9); font-size: 0.9rem; font-weight: 500; padding: 0.45rem 0.8rem; border-radius: 999px; border: 1px solid transparent; transition: transform 0.15s ease; }
    .landing-nav nav a.nav-link:hover { color: var(--luma-text); background: rgba(237, 229, 218, 0.08); border-color: var(--luma-border); text-decoration: none; transform: scale(1.05); }
    .landing-hero { display: grid; grid-template-columns: minmax(0, 1.05fr) minmax(0, 0.95fr); gap: 2.5rem; align-items: center; padding: clamp(1.75rem, 4.5vw, 3.25rem) 0 clamp(1.75rem, 4vw, 3rem); max-width: none; }
        .landing-hero h1 {
        font-family: var(--luma-font-serif);
        font-size: clamp(2.6rem, 4.8vw, 4.2rem); font-weight: 400; line-height: 1.03; letter-spacing: -0.02em; margin-bottom: 1.05rem; max-width: 560px; color: #f7f1e8; text-shadow: 0 2px 18px rgba(0,0,0,0.4); }
    .landing-hero h1 em { font-style: italic; color: #e3a7b0; }
    .landing-hero .lede { font-size: 1rem; color: rgba(244, 236, 226, 0.9); max-width: 50ch; line-height: 1.7; }
    .landing-hero .eyebrow { color: #f1dcd4; }
    .landing-cta { display: flex; flex-wrap: wrap; gap: 0.7rem; margin-top: 1.5rem; }
    .btn-arrow { width: 22px; height: 22px; flex: none; border-radius: 50%; display: inline-grid; place-items: center; background: rgba(255, 255, 255, 0.22); border: 1px solid rgba(255, 255, 255, 0.38); box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.35); }
    .btn-arrow svg { width: 11px; height: 11px; }
    .landing .btn-ghost { background: linear-gradient(135deg, rgba(255, 240, 226, 0.11), rgba(255, 240, 226, 0.03)), rgba(50, 36, 26, 0.34); border-color: rgba(255, 226, 206, 0.36); color: #f6eee4; }
    .landing .btn-primary { background: radial-gradient(circle at var(--mx, 50%) var(--my, 50%), rgba(255, 255, 255, 0.35), transparent 60%), linear-gradient(135deg, rgba(226, 160, 170, 0.9), rgba(168, 104, 116, 0.82)); color: #fff8f6; border-color: rgba(255, 220, 226, 0.6); backdrop-filter: var(--lg-blur); }
    .landing .card, .landing .glass { color: var(--luma-text); }

    /* Hero highlight cards (2x2) */
    .hero-cards { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1rem; }
    .hero-card { display: flex; align-items: flex-start; gap: 0.85rem; padding: 1.05rem 1.1rem; border-radius: 20px; }
    .hero-icon { width: 46px; height: 46px; flex: none; border-radius: 50%; display: grid; place-items: center; color: #fbe8e3; background: linear-gradient(135deg, rgba(216, 162, 170, 0.5), rgba(120, 80, 70, 0.38)); border: 1px solid rgba(255, 226, 220, 0.42); box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.45), 0 6px 16px rgba(10, 6, 4, 0.28); backdrop-filter: var(--lg-blur); }
    .hero-icon svg { width: 20px; height: 20px; }
    .landing .hero-card h3 { font-family: var(--luma-font-body); font-size: 0.94rem; font-weight: 600; line-height: 1.25; margin: 0 0 0.3rem; letter-spacing: 0; }
    .hero-card p { font-size: 0.76rem; line-height: 1.5; color: var(--luma-muted); margin: 0; }

    /* How-it-works glass panel */
    .how-panel { padding: 1.5rem 1.6rem; border-radius: 24px; }
    .how-panel .landing-section-head { max-width: none; margin-bottom: 1.15rem; }
    .how-panel .landing-section-head h2 { font-size: clamp(1.5rem, 2.6vw, 2rem); margin-bottom: 0; }
    .how-steps { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); }
    .how-step { padding: 0 1rem; border-left: 1px solid rgba(255, 226, 206, 0.16); }
    .how-step:first-child { border-left: 0; padding-left: 0; }
    .how-step:last-child { padding-right: 0; }
    .how-step .step-num { width: 24px; height: 24px; font-size: 0.72rem; margin-bottom: 0.55rem; border-radius: 50%; display: grid; place-items: center; }
    .landing .how-step h3 { font-family: var(--luma-font-body); font-size: 0.86rem; font-weight: 600; line-height: 1.3; margin: 0 0 0.3rem; letter-spacing: 0; }
    .how-step p { font-size: 0.74rem; line-height: 1.5; color: var(--luma-muted); margin: 0; }

    .preview-panel { padding: 1rem; border-radius: 26px; transform: rotate(1.2deg); color: var(--luma-text); }
    .preview-top { display: flex; gap: 0.75rem; align-items: center; justify-content: space-between; padding: 0.35rem 0.5rem 0.85rem; font-size: 0.8rem; color: rgba(237, 229, 218, 0.85); }
    .preview-dots { display: flex; gap: 0.3rem; }
    .preview-dots span { width: 8px; height: 8px; border-radius: 50%; background: rgba(237, 229, 218, 0.35); }
    .preview-body { display: grid; grid-template-columns: 84px minmax(0, 1fr); gap: 0.75rem; }
    .preview-side { display: grid; gap: 0.4rem; align-content: start; }
    .preview-side span { height: 26px; border-radius: 9px; }
    .preview-side span:first-child { background: linear-gradient(135deg, rgba(201, 149, 157, 0.5), rgba(67, 84, 38, 0.25)); }
    .preview-main { display: grid; gap: 0.6rem; min-width: 0; }
    .preview-row { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 0.55rem; }
    .preview-tile { border-radius: 13px; padding: 0.65rem; transition: transform 0.2s ease; }
    .preview-tile:hover { transform: scale(1.04); }
    .preview-tile small { display: block; font-size: 0.66rem; color: rgba(237, 229, 218, 0.8); letter-spacing: 0.06em; text-transform: uppercase; }
    .preview-tile strong { font-family: var(--luma-font-display); font-weight: 500; font-size: 1.35rem; line-height: 1.1; }
    .preview-chart { border-radius: 13px; padding: 0.75rem; display: grid; gap: 0.55rem; }
    .preview-bar { display: grid; grid-template-columns: 70px minmax(0, 1fr) 34px; gap: 0.5rem; align-items: center; font-size: 0.7rem; color: rgba(237, 229, 218, 0.85); }
    .preview-bar i { display: block; height: 7px; border-radius: 999px; background: linear-gradient(90deg, var(--luma-accent), var(--luma-cyan)); }

    .landing-section { padding: clamp(2.5rem, 6vw, 4.5rem) 0; }
    .landing-inner > .landing-section:first-child { padding-top: clamp(1rem, 2.2vw, 1.75rem); }
    .landing-inner > .landing-section:last-of-type { padding-bottom: clamp(2rem, 5vw, 3.5rem); }
    .landing-section-head { max-width: 640px; margin-bottom: 2rem; }
    .landing-section-head h2 { font-size: clamp(1.8rem, 3.4vw, 2.6rem); font-weight: 400; margin-bottom: 0.6rem; }
    .landing-section-head p { color: rgba(237, 229, 218, 0.85); }
    .feature-card { padding: 1.25rem; display: grid; gap: 0.4rem; }
    .feature-card .num { font-family: var(--luma-font-display); font-style: italic; font-size: 1.05rem; color: var(--luma-accent-strong); }
    .landing .feature-card h3 { font-family: var(--luma-font-body); font-size: 1rem; font-weight: 600; letter-spacing: 0; }
    .feature-card p { font-size: 0.85rem; color: rgba(244, 236, 226, 0.82); margin: 0; }
    .step-card { display: grid; grid-template-columns: auto minmax(0, 1fr); gap: 1rem; align-items: start; padding: 1.1rem 0; border-top: 1px solid var(--luma-border); }
    .step-card     .step-num { width: 34px; height: 34px; border-radius: 50%; display: grid; place-items: center; font-family: var(--luma-font-display); font-size: 1rem; }
    .step-card h3 { font-size: 1.15rem; font-weight: 500; margin-bottom: 0.2rem; }
    .step-card p { font-size: 0.9rem; color: rgba(237, 229, 218, 0.85); margin: 0; }
    .landing-closing { text-align: center; padding: clamp(2rem, 5vw, 3.5rem) 1.5rem; border-radius: 28px; }
    .landing-closing h2 { font-size: clamp(1.8rem, 3.4vw, 2.5rem); font-weight: 400; }
    .landing-closing p { color: rgba(237, 229, 218, 0.88); max-width: 54ch; margin: 0 auto 1.4rem; }
    .landing-footer { display: flex; justify-content: space-between; gap: 1rem; flex-wrap: wrap; padding: 2rem 0 2.5rem; border-top: 1px solid var(--luma-border); margin-top: 2.5rem; font-size: 0.85rem; color: rgba(237, 229, 218, 0.8); }

    /* motion */
    .landing-hero > div:first-child > * { opacity: 0; transform: translateY(18px); animation: lumaFadeUp 0.8s ease forwards; }
    .landing-hero > div:first-child > *:nth-child(2) { animation-delay: 0.12s; }
    .landing-hero > div:first-child > *:nth-child(3) { animation-delay: 0.24s; }
    .landing-hero > div:first-child > *:nth-child(4) { animation-delay: 0.36s; }
    .preview-panel { animation: lumaFloat 6s ease-in-out infinite; }
    .landing-section { opacity: 1; transform: none; transition: transform 0.25s ease, box-shadow 0.25s ease; }
    .feature-card, .step-card { transition: transform 0.25s ease, box-shadow 0.25s ease; }
    .feature-card:hover, .step-card:hover { transform: translateY(-4px); }
    .landing-cta .btn { transition: transform 0.18s ease, box-shadow 0.18s ease; }
    .landing-cta .btn:hover { transform: translateY(-2px); }
    @keyframes lumaFadeUp { to { opacity: 1; transform: none; } }
    @keyframes lumaFloat { 0%, 100% { transform: rotate(1.2deg) translateY(0); } 50% { transform: rotate(1.2deg) translateY(-10px); } }
    @keyframes lumaPulse { 0%, 100% { box-shadow: 0 0 0 0 rgba(201, 149, 157, 0.35); } 50% { box-shadow: 0 0 0 12px rgba(208, 80, 104, 0); } }

    /* ---------- Animated pointer (crystal) ---------- */
    .luma-pointer {
        position: fixed; left: 0; top: 0; width: 22px; height: 22px; border-radius: 50%;
        border: 1.5px solid rgba(255, 255, 255, 0.65);
        background: radial-gradient(circle at 30% 30%, rgba(255,255,255,0.45), rgba(255,255,255,0.06));
        backdrop-filter: var(--lg-blur);
        -webkit-backdrop-filter: var(--lg-blur);
        pointer-events: none; z-index: 9999;
        transform: translate(-50%, -50%);
        transition: width 0.18s ease, height 0.18s ease, background 0.18s ease, box-shadow 0.18s ease;
        box-shadow: inset 0 1px 0 rgba(255,255,255,0.6), 0 6px 18px rgba(0,0,0,0.25);
    }
    .luma-pointer::after {
        content: ""; position: absolute; inset: -6px; border-radius: 50%;
        border: 1px solid rgba(255,255,255,0.28);
        animation: lumaPointerRing 1.8s ease-out infinite;
    }
    .luma-pointer.is-hover { width: 42px; height: 42px; background: radial-gradient(circle at 30% 30%, rgba(255,255,255,0.55), rgba(255,255,255,0.12)); box-shadow: inset 0 1px 0 rgba(255,255,255,0.7), 0 0 0 8px rgba(255,255,255,0.1); }
    @keyframes lumaPointerRing { 0% { transform: scale(0.8); opacity: 0.7; } 100% { transform: scale(1.6); opacity: 0; } }
    @media (max-width: 900px), (pointer: coarse) { .luma-pointer { display: none; } }

    /* ---------- Calendar ---------- */
    .calendar-grid { display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); gap: 0.4rem; }
    .calendar-head { font-size: 0.68rem; text-transform: uppercase; letter-spacing: 0.1em; color: var(--luma-muted); text-align: center; padding: 0.25rem 0; font-weight: 600; }
    .calendar-cell { min-height: 92px; border-radius: 14px; padding: 0.45rem; font-size: 0.72rem; display: flex; flex-direction: column; gap: 0.25rem; min-width: 0; transition: transform 0.15s ease; }
    .calendar-cell:hover { transform: scale(1.02); }
    .calendar-cell.is-today { border-color: var(--luma-accent); background: var(--luma-accent-soft); }
    .calendar-cell.is-empty { background: transparent; border-style: dashed; opacity: 0.4; }
    .calendar-day { font-weight: 700; color: var(--luma-muted); }
    .calendar-event { display: block; padding: 0.12rem 0.35rem; border-radius: 7px; background: rgba(201, 149, 157, 0.22); border: 1px solid rgba(208, 80, 104, 0.32); color: var(--luma-text); font-size: 0.68rem; line-height: 1.3; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .calendar-event.is-deadline { background: rgba(180, 90, 90, 0.2); border-color: rgba(180, 90, 90, 0.35); }
    .calendar-event.is-overdue { background: var(--luma-danger-soft); border-color: rgba(232, 90, 106, 0.35); color: var(--luma-danger); }
    .calendar-event.is-done { opacity: 0.55; text-decoration: line-through; }
    @media (max-width: 720px) { .calendar-cell { min-height: 64px; padding: 0.3rem; } .calendar-event { font-size: 0.6rem; padding: 0.08rem 0.25rem; } }

    .landing-hero-grid { display: grid; grid-template-columns: inherit; }
    @media (max-width: 900px) { .landing-hero { grid-template-columns: minmax(0, 1fr); gap: 2rem; } .preview-panel { transform: none; } .how-panel { padding: 1.2rem; } .how-steps { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1rem; } .how-step { border-left: 0; padding: 0; } }
    @media (max-width: 640px) { .hero-cards { grid-template-columns: minmax(0, 1fr); } .how-steps { grid-template-columns: minmax(0, 1fr); } body, .landing { background-size: auto, 1500px auto, auto; } }

    .mobile-nav { display: none; }
    @media (max-width: 860px) { .mobile-nav { display: block; } .topbar { padding: 0.55rem 0.65rem; } .page { padding-bottom: 2rem; } }

    /* ---------- Responsive (mobile / tablet) ---------- */
    @media (max-width: 640px) {
        .app-shell { padding: 0.5rem; }
        .app-frame { gap: 0.5rem; }
        .page { padding: 0.25rem 0.1rem 2rem; }
        .topbar { padding: 0.5rem 0.6rem; gap: 0.5rem; }
        .topbar-search { order: 3; flex-basis: 100%; }
        .landing-inner { width: calc(100% - 1.5rem); }
        .landing-nav { padding: 0.6rem 0.8rem; margin: 0.5rem 0 0; }
        .landing-nav nav { gap: 0.25rem; }
        .landing-nav nav a.nav-link { padding: 0.4rem 0.6rem; font-size: 0.82rem; }
        .landing-hero { padding: 1.5rem 0 2rem; gap: 1.5rem; }
        .landing-hero h1 { font-size: clamp(1.7rem, 7vw, 2.3rem); overflow-wrap: break-word; }
        .landing-cta { flex-direction: column; }
        .landing-cta .btn { width: 100%; }
        .preview-panel { transform: none; }
        .preview-body { grid-template-columns: 1fr; }
        .preview-row { grid-template-columns: 1fr; }
        .grid-2, .grid-3, .grid-4, .grid-5 { grid-template-columns: 1fr; }
        .subject-layout, .dash-layout { grid-template-columns: 1fr; }
        .btn { white-space: normal; }
        .filters .field { min-width: 100%; flex-basis: 100%; }
        .calendar-cell { min-height: 56px; padding: 0.25rem; font-size: 0.62rem; }
        .auth-card { padding: 1.25rem; }
        .auth-shell { padding: 1rem 0.75rem; }
        .menu-panel { position: fixed; top: 4.2rem; left: 0.75rem; right: 0.75rem; min-width: auto; max-height: 78vh; overflow-y: auto; z-index: 9999; }
    }
    @media (max-width: 900px) {
        .landing-hero { grid-template-columns: minmax(0, 1fr); gap: 2rem; }
        .preview-panel { transform: none; }
    }

    /* ---------- Global glass coverage: remaining components, states, popups ---------- */
    :root {
        --glass-sheen: radial-gradient(circle at var(--mx, 50%) var(--my, 50%), rgba(255, 255, 255, 0.16), transparent 60%);
        --glass-fill: linear-gradient(135deg, rgba(255, 255, 255, 0.07), rgba(255, 255, 255, 0.02)), rgba(237, 229, 218, 0.05);
        --glass-border: rgba(255, 255, 255, 0.28);
        --glass-inner: inset 0 1px 0 rgba(255, 255, 255, 0.5), inset 0 -1px 0 rgba(0, 0, 0, 0.12);
        --glass-focus: 0 0 0 3px var(--luma-accent-soft), inset 0 1px 0 rgba(255, 255, 255, 0.55);
        --glass-transition: transform 0.18s cubic-bezier(.2,.8,.2,1), box-shadow 0.18s ease, background 0.18s ease, border-color 0.18s ease, color 0.18s ease, filter 0.18s ease;
    }

    /* Nested cards inside cards / lists */
    .subject-card:not(.card) {
        padding: 0.75rem 0.9rem;
        border-radius: var(--luma-radius-sm);
        background: var(--glass-sheen), var(--glass-fill);
        border: 1px solid var(--luma-border);
        box-shadow: var(--luma-shadow-soft), inset 0 1px 0 rgba(255, 255, 255, 0.35);
        backdrop-filter: var(--lg-blur);
        -webkit-backdrop-filter: var(--lg-blur);
        transition: var(--glass-transition);
    }
    .subject-card:not(.card):hover { border-color: var(--luma-border-strong); transform: translateY(-1px); }

    /* Navigation links as glass controls */
    .side-link {
        backdrop-filter: var(--lg-blur);
        -webkit-backdrop-filter: var(--lg-blur);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.12);
    }
    .side-link:active { transform: translateX(3px) scale(0.985); }
    .side-link:focus-visible { outline-offset: 2px; border-color: var(--luma-border-strong); }
    .side-link:disabled, .side-link[aria-disabled="true"] { opacity: 0.45; pointer-events: none; }

    /* Expanded / opened detail panels */
    details.topic-edit[open] {
        margin-top: 0.75rem;
        padding: 0.85rem;
        border-radius: var(--luma-radius-sm);
        background: var(--glass-sheen), var(--glass-fill);
        border: 1px solid var(--luma-border);
        box-shadow: var(--luma-shadow-soft), inset 0 1px 0 rgba(255, 255, 255, 0.35);
        backdrop-filter: var(--lg-blur);
        -webkit-backdrop-filter: var(--lg-blur);
        animation: lumaMenuIn 0.22s ease-out;
    }

    /* Step cards on landing */
    .step-card {
        padding: 1.1rem;
        border-radius: 18px;
        border: 1px solid var(--glass-border);
        background: var(--glass-sheen), var(--glass-fill);
        box-shadow: var(--luma-shadow-soft), var(--glass-inner);
        backdrop-filter: var(--lg-blur);
        -webkit-backdrop-filter: var(--lg-blur);
    }

    /* Form controls: checkboxes, radios, disabled, options */
    input[type="checkbox"], input[type="radio"] {
        appearance: none; -webkit-appearance: none;
        width: 18px; height: 18px; flex: none; margin: 0;
        border-radius: 6px;
        border: 1px solid var(--luma-border-strong);
        background: var(--glass-fill);
        box-shadow: var(--luma-shadow-soft), inset 0 1px 0 rgba(255, 255, 255, 0.4);
        backdrop-filter: var(--lg-blur);
        -webkit-backdrop-filter: var(--lg-blur);
        cursor: pointer; display: inline-grid; place-items: center;
        transition: var(--glass-transition);
    }
    input[type="checkbox"]:hover, input[type="radio"]:hover { border-color: var(--luma-accent); transform: scale(1.06); }
    input[type="checkbox"]:checked, input[type="radio"]:checked {
        background: linear-gradient(135deg, var(--luma-accent), var(--luma-cyan));
        border-color: rgba(255, 255, 255, 0.55);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.6), 0 0 0 3px var(--luma-accent-soft);
    }
    input[type="checkbox"]:checked::after {
        content: ""; width: 10px; height: 6px;
        border-left: 2px solid #fff; border-bottom: 2px solid #fff;
        transform: rotate(-45deg) translate(0.5px, -1px);
    }
    input[type="radio"] { border-radius: 50%; }
    input[type="radio"]:checked::after {
        content: ""; width: 7px; height: 7px; border-radius: 50%; background: #fff;
    }
    .checkbox { padding: 0.45rem 0.65rem; border-radius: 12px; border: 1px solid transparent; transition: var(--glass-transition); }
    .checkbox:hover { background: var(--luma-surface); border-color: var(--luma-border); }

    input:disabled, select:disabled, textarea:disabled, .btn:disabled, .btn[disabled], .icon-btn:disabled, .link-button:disabled {
        opacity: 0.5; cursor: not-allowed; filter: saturate(0.6);
        transform: none !important; box-shadow: none;
    }
    .btn.is-loading, .icon-btn.is-loading, .link-button.is-loading {
        position: relative; color: transparent !important; pointer-events: none;
    }
    .btn.is-loading::after {
        content: ""; position: absolute; inset: 0; margin: auto; width: 16px; height: 16px;
        border-radius: 50%; border: 2px solid rgba(255, 255, 255, 0.35); border-top-color: var(--luma-accent);
        animation: lumaSpin 0.8s linear infinite;
    }
    @keyframes lumaSpin { to { transform: rotate(360deg); } }

    input[type="file"]::file-selector-button {
        margin-right: 0.65rem; padding: 0.4rem 0.72rem; border-radius: 10px;
        border: 1px solid var(--luma-border-strong); color: var(--luma-text);
        background: var(--glass-fill); font: inherit; font-weight: 600; cursor: pointer;
        backdrop-filter: var(--lg-blur);
    }
    input[type="file"]::file-selector-button:hover { background: var(--luma-surface-strong); }
    select option { background: #241a12; color: var(--luma-cream); }
    html[data-theme="ivory"] select option { background: #f4efe7; color: #2a1f17; }

    /* Alerts and notifications as glass surfaces */
    .alert {
        border-radius: 16px; padding: 0.85rem 1.05rem;
        border-width: 1px; border-style: solid;
        box-shadow: var(--luma-shadow-soft), inset 0 1px 0 rgba(255, 255, 255, 0.4);
        backdrop-filter: var(--lg-blur);
        -webkit-backdrop-filter: var(--lg-blur);
        animation: lumaMenuIn 0.22s ease-out;
    }
    .alert-success { background: linear-gradient(135deg, rgba(255, 255, 255, 0.08), rgba(255, 255, 255, 0.02)), var(--luma-success-soft); border-color: rgba(170, 190, 130, 0.45); color: #c8d3a2; }
    .alert-error { background: linear-gradient(135deg, rgba(255, 255, 255, 0.08), rgba(255, 255, 255, 0.02)), var(--luma-danger-soft); border-color: rgba(232, 130, 140, 0.45); color: #f2b3b8; }
    .alert-warning { background: linear-gradient(135deg, rgba(255, 255, 255, 0.08), rgba(255, 255, 255, 0.02)), var(--luma-warning-soft); border-color: rgba(217, 170, 100, 0.45); color: #e6c08a; }
    .toast {
        position: fixed; right: 1.25rem; bottom: 1.25rem; z-index: var(--luma-z-toast);
        max-width: min(360px, calc(100vw - 2rem)); padding: 0.85rem 1rem; border-radius: 16px;
        border: 1px solid var(--luma-border-strong); color: var(--luma-text);
        box-shadow: var(--luma-shadow);
    }
    .tooltip {
        padding: 0.35rem 0.6rem; border-radius: 10px; font-size: 0.78rem;
        border: 1px solid var(--luma-border-strong); color: var(--luma-text);
        box-shadow: var(--luma-shadow-soft), inset 0 1px 0 rgba(255, 255, 255, 0.45);
        z-index: var(--luma-z-toast);
    }

    /* Buttons: consistent states */
    .btn:hover, .icon-btn:hover, .tab:hover, .link-button:hover { transition: var(--glass-transition); }
    .btn:active, .icon-btn:active, .tab:active { transform: translateY(1px) scale(0.98); }
    .icon-btn:active { transform: scale(0.96); }
    .btn:focus-visible, .icon-btn:focus-visible, .tab:focus-visible, .link-button:focus-visible, .avatar:focus-visible, summary:focus-visible, input:focus-visible, select:focus-visible, textarea:focus-visible {
        outline: 2px solid var(--luma-accent-strong); outline-offset: 2px;
    }
    .badge { box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.28); }
    .pagination > * { box-shadow: var(--luma-shadow-soft), inset 0 1px 0 rgba(255, 255, 255, 0.32); transition: var(--glass-transition); }
    .pagination a:hover { border-color: var(--luma-border-strong); background: var(--luma-surface-strong); transform: translateY(-1px); color: var(--luma-text); text-decoration: none; }
    .pagination .active > * { box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.28), 0 0 0 3px var(--luma-accent-soft); }
    .calendar-event { backdrop-filter: var(--lg-blur); -webkit-backdrop-filter: var(--lg-blur); box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.25); }
    .auth-card .empty, .card .empty { box-shadow: var(--luma-shadow-soft), inset 0 1px 0 rgba(255, 255, 255, 0.35); }

    /* Modal / dialog overlays: clear glass panel over a soft translucent backdrop */
    .modal-backdrop {
        position: fixed; inset: 0; z-index: var(--luma-z-modal);
        display: none; place-items: center; padding: 1.25rem;
        overflow: auto;
        background: radial-gradient(circle at 50% 35%, rgba(64, 56, 47, 0.22), rgba(28, 20, 14, 0.5));
        backdrop-filter: var(--lg-blur);
        -webkit-backdrop-filter: var(--lg-blur);
        animation: lumaBackdropIn 0.2s ease-out;
    }
    .modal-backdrop.is-open { display: grid; }
    .modal-backdrop[hidden] { display: none !important; }
    .modal-panel {
        width: min(420px, 100%); padding: 1.4rem;
        border-radius: var(--luma-radius);
        border: 1px solid var(--luma-border-strong);
        background: var(--glass-sheen), linear-gradient(135deg, rgba(255, 255, 255, 0.14), rgba(255, 255, 255, 0.05)), rgba(42, 31, 23, 0.44);
        box-shadow: 0 30px 80px rgba(0, 0, 0, 0.5), inset 0 1px 0 rgba(255, 255, 255, 0.55), inset 0 -1px 0 rgba(0, 0, 0, 0.12);
        backdrop-filter: var(--lg-blur);
        -webkit-backdrop-filter: var(--lg-blur);
        animation: lumaModalIn 0.24s cubic-bezier(.2,.8,.2,1);
    }
    html[data-theme="ivory"] .modal-panel {
        background: var(--glass-sheen), linear-gradient(135deg, rgba(255, 255, 255, 0.7), rgba(255, 255, 255, 0.4)), rgba(244, 239, 231, 0.6);
        border-color: rgba(64, 56, 47, 0.3);
    }
    .modal-icon {
        width: 42px; height: 42px; border-radius: 50%; display: grid; place-items: center;
        margin-bottom: 0.75rem; font-weight: 700; font-size: 1.05rem; color: var(--luma-danger);
        background: var(--luma-danger-soft); border: 1px solid rgba(232, 90, 106, 0.4);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.45);
        backdrop-filter: var(--lg-blur);
    }
    .modal-title { font-size: 1.12rem; margin: 0 0 0.35rem; }
    .modal-text { color: var(--luma-muted); font-size: 0.9rem; margin: 0 0 1.1rem; }
    .modal-actions { display: flex; justify-content: flex-end; gap: 0.55rem; flex-wrap: wrap; }
    body.modal-open { overflow: hidden; }
    @keyframes lumaBackdropIn { from { opacity: 0; } to { opacity: 1; } }
    @keyframes lumaModalIn { from { opacity: 0; transform: translateY(12px) scale(0.96); } to { opacity: 1; transform: none; } }

    /* Glass scrollbars */
    * { scrollbar-width: thin; scrollbar-color: rgba(237, 229, 218, 0.28) transparent; }
    ::-webkit-scrollbar { width: 9px; height: 9px; }
    ::-webkit-scrollbar-track { background: transparent; }
    ::-webkit-scrollbar-thumb { background: rgba(237, 229, 218, 0.22); border-radius: 999px; border: 2px solid transparent; background-clip: padding-box; }
    ::-webkit-scrollbar-thumb:hover { background: rgba(237, 229, 218, 0.38); background-clip: padding-box; }

    /* ============================================================
       LIQUID GLASS — clear, see-through surfaces (all components)
       ============================================================ */
    :root {
        --lg-sheen: radial-gradient(circle at var(--mx, 50%) var(--my, 50%), rgba(255, 240, 226, 0.13), transparent 58%);
        --lg-fill: linear-gradient(135deg, rgba(255, 240, 226, 0.10) 0%, rgba(255, 240, 226, 0.03) 40%, rgba(255, 240, 226, 0.01) 64%, rgba(255, 240, 226, 0.06) 100%), rgba(255, 240, 226, 0.02);
        --lg-border: rgba(255, 255, 255, 0.32);
        --lg-border-soft: rgba(255, 255, 255, 0.22);
        --lg-rim: inset 0 1px 0.5px rgba(255, 255, 255, 0.60), inset 0 -1px 1.5px rgba(255, 255, 255, 0.14), inset 1px 0 1px rgba(255, 255, 255, 0.24), inset -1px 0 1px rgba(255, 255, 255, 0.12), inset 0 0 26px rgba(255, 255, 255, 0.05);
        --lg-shadow: 0 12px 30px rgba(0, 0, 0, 0.20), 0 2px 5px rgba(0, 0, 0, 0.10);
        --lg-blur: blur(12px) saturate(110%) brightness(1);
        --lg-rose-fill: linear-gradient(135deg, rgba(233, 200, 205, 0.34), rgba(203, 164, 170, 0.22) 55%, rgba(233, 200, 205, 0.28)), rgba(255, 255, 255, 0.04);
    }

    /* Surfaces: cards, panels, sidebar, topbar, popups, nested lists */
    .glass, .card, .card-soft, .stat, .auth-card, .feature-card, .landing-closing, .preview-panel,
    .topbar, .sidebar, .menu-panel, .modal-panel, .toast, .tooltip, .detail-panel, .step-card, .filters,
    .table-wrap, .empty, .topic-item, .calendar-cell, .step-num, .preview-tile, .preview-chart,
    .preview-side span, .tabs, .hero-card, .how-panel, .subject-card:not(.card), details.topic-edit[open] {
        background: var(--lg-sheen), var(--lg-fill);
        border: 1px solid var(--lg-border);
        box-shadow: var(--lg-rim), var(--lg-shadow);
        backdrop-filter: var(--lg-blur);
        -webkit-backdrop-filter: var(--lg-blur);
    }
    .glass:hover, .card:hover, .stat:hover, .feature-card:hover, .hero-card:hover {
        box-shadow: var(--lg-rim), var(--lg-shadow);
        transform: scale(1.025);
    }
    .topbar:hover { transform: none; }
    .menu-panel { background: var(--lg-sheen), linear-gradient(135deg, rgba(255, 255, 255, 0.17), rgba(255, 255, 255, 0.05) 45%, rgba(255, 255, 255, 0.10)), rgba(255, 255, 255, 0.035); border-color: rgba(255, 255, 255, 0.36); backdrop-filter: var(--lg-blur); -webkit-backdrop-filter: var(--lg-blur); box-shadow: var(--lg-rim), 0 18px 44px rgba(0, 0, 0, 0.28); }
    .modal-panel { background: var(--lg-sheen), linear-gradient(135deg, rgba(255, 255, 255, 0.18), rgba(255, 255, 255, 0.05) 45%, rgba(255, 255, 255, 0.10)), rgba(255, 255, 255, 0.035); border-color: rgba(255, 255, 255, 0.38); backdrop-filter: var(--lg-blur); -webkit-backdrop-filter: var(--lg-blur); box-shadow: var(--lg-rim), 0 22px 56px rgba(0, 0, 0, 0.32); }
    .modal-backdrop { backdrop-filter: var(--lg-blur); -webkit-backdrop-filter: var(--lg-blur); }
    .sidebar, .topbar { backdrop-filter: var(--lg-blur); -webkit-backdrop-filter: var(--lg-blur); }
    .landing-nav, .landing-nav.is-scrolled {
        background: var(--lg-sheen), var(--lg-fill);
        border: 1px solid var(--lg-border);
        box-shadow: var(--lg-rim), 0 12px 30px rgba(0, 0, 0, 0.20);
        backdrop-filter: var(--lg-blur);
        -webkit-backdrop-filter: var(--lg-blur);
    }

    /* Eyebrow pill */
    .eyebrow {
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.16), rgba(255, 255, 255, 0.05)), rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.32);
        box-shadow: inset 0 1px 0.5px rgba(255, 255, 255, 0.60), inset 0 -1px 1px rgba(255, 255, 255, 0.14), 0 6px 16px rgba(0, 0, 0, 0.14);
        backdrop-filter: var(--lg-blur);
        -webkit-backdrop-filter: var(--lg-blur);
    }

    /* Pill buttons */
    .btn, .link-button {
        background: var(--lg-sheen), var(--lg-fill);
        border: 1px solid rgba(255, 255, 255, 0.36);
        box-shadow: inset 0 1px 0.5px rgba(255, 255, 255, 0.62), inset 0 -1.5px 2px rgba(255, 255, 255, 0.16), inset 0 0 14px rgba(255, 255, 255, 0.06), 0 8px 20px rgba(0, 0, 0, 0.18);
        backdrop-filter: var(--lg-blur);
        -webkit-backdrop-filter: var(--lg-blur);
        color: #fbf7f2;
    }
    .btn-ghost, .landing .btn-ghost {
        background: var(--lg-sheen), var(--lg-fill);
        border-color: rgba(255, 255, 255, 0.36);
        color: #f1ebe4;
    }
    .btn-primary, .landing .btn-primary {
        background: radial-gradient(circle at var(--mx, 50%) var(--my, 50%), rgba(255, 255, 255, 0.22), transparent 60%), var(--lg-rose-fill);
        border-color: rgba(255, 240, 242, 0.46);
        color: #fffaf8;
        text-shadow: 0 1px 2px rgba(60, 30, 36, 0.28);
        box-shadow: inset 0 1px 0.5px rgba(255, 255, 255, 0.62), inset 0 -2px 4px rgba(255, 255, 255, 0.12), inset 0 0 18px rgba(255, 220, 226, 0.12), 0 10px 24px rgba(80, 44, 52, 0.20);
        backdrop-filter: var(--lg-blur);
        -webkit-backdrop-filter: var(--lg-blur);
    }
    .btn-primary:hover, .landing .btn-primary:hover { filter: brightness(1.04); box-shadow: inset 0 1px 0.5px rgba(255, 255, 255, 0.72), inset 0 -2px 4px rgba(255, 255, 255, 0.16), inset 0 0 22px rgba(255, 220, 226, 0.16), 0 12px 28px rgba(80, 44, 52, 0.24); }
    .btn-danger {
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.12), rgba(255, 255, 255, 0.03)), rgba(170, 96, 92, 0.20);
        border-color: rgba(240, 190, 188, 0.36);
        color: #ecc0bc;
        box-shadow: inset 0 1px 0.5px rgba(255, 255, 255, 0.42), inset 0 -1px 1px rgba(255, 255, 255, 0.12), 0 6px 16px rgba(0, 0, 0, 0.16);
    }
    .btn:hover, .link-button:hover { color: #fbf7f2; }
    .link-button { color: rgba(251, 247, 242, 0.86); }

    /* Circle icon buttons */
    .icon-btn {
        background: var(--lg-sheen), var(--lg-fill);
        border: 1px solid rgba(255, 255, 255, 0.36);
        box-shadow: inset 0 1px 0.5px rgba(255, 255, 255, 0.62), inset 0 -1.5px 2px rgba(255, 255, 255, 0.16), 0 6px 16px rgba(0, 0, 0, 0.18);
        backdrop-filter: var(--lg-blur);
        -webkit-backdrop-filter: var(--lg-blur);
        color: #fbf7f2;
    }
    .icon-btn:hover { background: var(--lg-sheen), linear-gradient(135deg, rgba(255, 255, 255, 0.20), rgba(255, 255, 255, 0.06)), rgba(255, 255, 255, 0.04); border-color: rgba(255, 255, 255, 0.46); }
    .menu[open] > summary, .menu[open] > summary.icon-btn {
        background: var(--lg-sheen), linear-gradient(135deg, rgba(255, 255, 255, 0.18), rgba(255, 255, 255, 0.06)), rgba(255, 255, 255, 0.04);
        border-color: rgba(255, 255, 255, 0.44);
        box-shadow: inset 0 1px 0.5px rgba(255, 255, 255, 0.66), 0 0 0 3px rgba(255, 255, 255, 0.08);
    }

    /* Sidebar / menu links */
    .side-link { color: rgba(244, 236, 226, 0.82); }
    .side-link:hover {
        color: #fbf7f2;
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.12), rgba(255, 255, 255, 0.04)), rgba(255, 255, 255, 0.03);
        border-color: rgba(255, 255, 255, 0.32);
        box-shadow: inset 0 1px 0.5px rgba(255, 255, 255, 0.52), inset 0 -1px 1px rgba(255, 255, 255, 0.12), 0 4px 12px rgba(0, 0, 0, 0.14);
    }
    .side-link.is-active {
        color: #fbf7f2;
        background: radial-gradient(circle at var(--mx, 50%) var(--my, 50%), rgba(255, 255, 255, 0.14), transparent 60%), var(--lg-rose-fill);
        border-color: rgba(240, 214, 216, 0.40);
        box-shadow: inset 0 1px 0.5px rgba(255, 255, 255, 0.60), inset 0 -1px 1px rgba(255, 255, 255, 0.14), inset 0 0 16px rgba(255, 220, 226, 0.08), 0 6px 14px rgba(0, 0, 0, 0.16);
    }
    .side-foot, .how-step, .landing-footer { border-color: rgba(255, 255, 255, 0.16); }

    /* Form fields */
    input[type="text"], input[type="email"], input[type="password"], input[type="number"],
    input[type="file"], input[type="datetime-local"], input[type="date"], input[type="search"],
    textarea, select {
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.10), rgba(255, 255, 255, 0.03)), rgba(255, 255, 255, 0.025);
        border: 1px solid rgba(255, 255, 255, 0.26);
        box-shadow: inset 0 1px 0.5px rgba(255, 255, 255, 0.34), inset 0 0 14px rgba(255, 255, 255, 0.03), 0 3px 10px rgba(0, 0, 0, 0.10);
        backdrop-filter: var(--lg-blur);
        -webkit-backdrop-filter: var(--lg-blur);
    }
    select { background: linear-gradient(135deg, rgba(255, 255, 255, 0.10), rgba(255, 255, 255, 0.03)), rgba(255, 255, 255, 0.025); }
    input:focus, select:focus, textarea:focus {
        border-color: rgba(255, 255, 255, 0.44);
        box-shadow: 0 0 0 3px rgba(216, 162, 170, 0.20), inset 0 1px 0.5px rgba(255, 255, 255, 0.48), inset 0 0 16px rgba(255, 255, 255, 0.05);
    }
    .topbar-search {
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.10), rgba(255, 255, 255, 0.03)), rgba(255, 255, 255, 0.025);
        border: 1px solid rgba(255, 255, 255, 0.26);
        box-shadow: inset 0 1px 0.5px rgba(255, 255, 255, 0.34), inset 0 0 12px rgba(255, 255, 255, 0.03);
        backdrop-filter: var(--lg-blur);
        -webkit-backdrop-filter: var(--lg-blur);
    }
    .toggle .slider { background: linear-gradient(135deg, rgba(255, 255, 255, 0.10), rgba(255, 255, 255, 0.03)), rgba(255, 255, 255, 0.025); border-color: rgba(255, 255, 255, 0.28); box-shadow: inset 0 1px 0.5px rgba(255, 255, 255, 0.34); }
    input[type="checkbox"], input[type="radio"] { background: linear-gradient(135deg, rgba(255, 255, 255, 0.12), rgba(255, 255, 255, 0.03)), rgba(255, 255, 255, 0.025); border-color: rgba(255, 255, 255, 0.30); box-shadow: inset 0 1px 0.5px rgba(255, 255, 255, 0.40), 0 3px 8px rgba(0, 0, 0, 0.12); }
    input[type="range"] {
        background: var(--lg-sheen), linear-gradient(135deg, rgba(255, 255, 255, 0.12), rgba(255, 255, 255, 0.03)), rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.26);
        box-shadow: inset 0 1px 0.5px rgba(255, 255, 255, 0.34), inset 0 0 10px rgba(255, 255, 255, 0.04);
        backdrop-filter: var(--lg-blur);
        -webkit-backdrop-filter: var(--lg-blur);
        transition: background 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .progress { background: rgba(255, 255, 255, 0.10); border-color: rgba(255, 255, 255, 0.24); box-shadow: inset 0 1px 0.5px rgba(255, 255, 255, 0.28); }
    .ring::before { background: linear-gradient(135deg, rgba(255, 255, 255, 0.10), rgba(255, 255, 255, 0.03)), rgba(255, 255, 255, 0.025); border-color: rgba(255, 255, 255, 0.28); box-shadow: inset 0 1px 0.5px rgba(255, 255, 255, 0.34); }

    /* Tabs, badges, pagination */
    .tab:hover { color: #fbf7f2; background: linear-gradient(135deg, rgba(255, 255, 255, 0.12), rgba(255, 255, 255, 0.03)), rgba(255, 255, 255, 0.03); border-color: rgba(255, 255, 255, 0.30); }
    .tab.is-active {
        color: #fbf7f2;
        background: var(--lg-rose-fill);
        border-color: rgba(240, 214, 216, 0.40);
        box-shadow: inset 0 1px 0.5px rgba(255, 255, 255, 0.58), inset 0 -1px 1px rgba(255, 255, 255, 0.14), 0 4px 10px rgba(0, 0, 0, 0.12);
    }
    .badge { background: linear-gradient(135deg, rgba(255, 255, 255, 0.10), rgba(255, 255, 255, 0.03)), rgba(255, 255, 255, 0.025); border-color: rgba(255, 255, 255, 0.26); box-shadow: inset 0 1px 0.5px rgba(255, 255, 255, 0.40); backdrop-filter: var(--lg-blur); -webkit-backdrop-filter: var(--lg-blur); }
    .badge-success { background: linear-gradient(135deg, rgba(255, 255, 255, 0.10), rgba(255, 255, 255, 0.02)), rgba(133, 139, 104, 0.20); border-color: rgba(190, 205, 160, 0.34); color: #cfd6bb; }
    .badge-danger { background: linear-gradient(135deg, rgba(255, 255, 255, 0.10), rgba(255, 255, 255, 0.02)), rgba(170, 96, 92, 0.20); border-color: rgba(240, 190, 188, 0.34); color: #e6b3b0; }
    .badge-warning { background: linear-gradient(135deg, rgba(255, 255, 255, 0.10), rgba(255, 255, 255, 0.02)), rgba(160, 122, 74, 0.20); border-color: rgba(235, 205, 160, 0.34); color: #e0c39c; }
    .badge-accent { background: linear-gradient(135deg, rgba(255, 255, 255, 0.12), rgba(255, 255, 255, 0.03)), rgba(216, 162, 170, 0.20); border-color: rgba(240, 214, 216, 0.36); color: #efd5d6; }
    .pagination > * { background: linear-gradient(135deg, rgba(255, 255, 255, 0.10), rgba(255, 255, 255, 0.03)), rgba(255, 255, 255, 0.025); border-color: rgba(255, 255, 255, 0.26); box-shadow: inset 0 1px 0.5px rgba(255, 255, 255, 0.38), 0 3px 10px rgba(0, 0, 0, 0.10); backdrop-filter: var(--lg-blur); -webkit-backdrop-filter: var(--lg-blur); }
    .pagination .active > * { background: var(--lg-rose-fill); border-color: rgba(240, 214, 216, 0.40); color: #fffaf8; }

    /* Alerts, toasts, tooltips */
    .alert { border-width: 1px; border-style: solid; box-shadow: var(--lg-rim), 0 8px 20px rgba(0, 0, 0, 0.16); backdrop-filter: var(--lg-blur); -webkit-backdrop-filter: var(--lg-blur); }
    .alert-success { background: linear-gradient(135deg, rgba(255, 255, 255, 0.10), rgba(255, 255, 255, 0.02)), rgba(133, 139, 104, 0.20); border-color: rgba(190, 205, 160, 0.34); color: #cfd6bb; }
    .alert-error { background: linear-gradient(135deg, rgba(255, 255, 255, 0.10), rgba(255, 255, 255, 0.02)), rgba(170, 96, 92, 0.20); border-color: rgba(240, 190, 188, 0.34); color: #e6b3b0; }
    .alert-warning { background: linear-gradient(135deg, rgba(255, 255, 255, 0.10), rgba(255, 255, 255, 0.02)), rgba(160, 122, 74, 0.20); border-color: rgba(235, 205, 160, 0.34); color: #e0c39c; }
    .toast, .tooltip { background: var(--lg-sheen), linear-gradient(135deg, rgba(255, 255, 255, 0.16), rgba(255, 255, 255, 0.04) 45%, rgba(255, 255, 255, 0.09)), rgba(255, 255, 255, 0.03); border-color: rgba(255, 255, 255, 0.34); backdrop-filter: var(--lg-blur); -webkit-backdrop-filter: var(--lg-blur); }

    /* Landing hero bits */
    .hero-icon {
        color: #fbf7f2;
        background: radial-gradient(circle at 30% 25%, rgba(255, 255, 255, 0.26), transparent 55%), linear-gradient(135deg, rgba(255, 255, 255, 0.18), rgba(255, 255, 255, 0.05)), rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.40);
        box-shadow: inset 0 1px 0.5px rgba(255, 255, 255, 0.62), inset 0 -2px 3px rgba(255, 255, 255, 0.14), 0 6px 14px rgba(0, 0, 0, 0.16);
        backdrop-filter: var(--lg-blur);
        -webkit-backdrop-filter: var(--lg-blur);
    }
    .modal-icon { color: #e6b3b0; background: linear-gradient(135deg, rgba(255, 255, 255, 0.12), rgba(255, 255, 255, 0.03)), rgba(170, 96, 92, 0.20); border-color: rgba(240, 190, 188, 0.34); box-shadow: inset 0 1px 0.5px rgba(255, 255, 255, 0.42); }

    /* Tables & calendar */
    thead th { border-bottom-color: rgba(255, 255, 255, 0.16); }
    tbody tr + tr td { border-top-color: rgba(255, 255, 255, 0.06); }
    tbody tr:hover td { background: rgba(255, 255, 255, 0.05); }
    .calendar-cell.is-today { background: var(--lg-rose-fill); border-color: rgba(240, 214, 216, 0.40); }
    .calendar-event { background: linear-gradient(135deg, rgba(255, 255, 255, 0.10), rgba(255, 255, 255, 0.03)), rgba(216, 162, 170, 0.14); border-color: rgba(240, 214, 216, 0.30); box-shadow: inset 0 1px 0.5px rgba(255, 255, 255, 0.32); }

    /* Materials carousel */
    .material-carousel {
        display: flex;
        gap: 1rem;
        overflow-x: auto;
        scroll-snap-type: x mandatory;
        padding: 0.5rem 0.25rem 1rem;
        scroll-behavior: smooth;
    }
    .material-card {
        flex: 0 0 290px;
        scroll-snap-align: start;
        display: grid;
        gap: 0.6rem;
        padding: 1rem;
        transform-style: preserve-3d;
    }
    .material-card-head { display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap; }
    .material-card-head strong { font-size: 0.95rem; }
    .material-card-meta { display: flex; flex-wrap: wrap; gap: 0.5rem; font-size: 0.78rem; }

    /* Lively card entrance */
    .glass, .card, .stat, .feature-card, .hero-card, .material-card {
        animation: lumaCardIn 0.45s ease both;
    }
    @keyframes lumaCardIn {
        from { opacity: 0; transform: scale(0.96); }
        to { opacity: 1; transform: none; }
    }

    /* Smooth 3D page transitions */
    @view-transition { navigation: auto; }
    ::view-transition-old(root) {
        animation: lumaPageOut 0.32s ease-in both;
    }
    ::view-transition-new(root) {
        animation: lumaPageIn 0.45s ease-out both;
    }
    @keyframes lumaPageOut {
        from { opacity: 1; filter: blur(0); }
        to { opacity: 0; filter: blur(4px); }
    }
    @keyframes lumaPageIn {
        from { opacity: 0; filter: blur(4px); }
        to { opacity: 1; filter: blur(0); }
    }
    .page { animation: lumaPageIn 0.35s ease-out both; }

    /* Animated login lamp */
    .login-lamp {
        position: fixed;
        top: 0; left: 50%;
        transform: translateX(-50%);
        z-index: 0;
        pointer-events: none;
    }
    .lamp-arm {
        transform-origin: top center;
        animation: lampSwing 4.2s ease-in-out infinite;
    }
    .lamp-cord {
        width: 2px; height: 90px;
        background: rgba(255, 255, 255, 0.45);
        margin: 0 auto;
    }
    .lamp-shade {
        width: 90px; height: 56px;
        margin: 0 auto;
        background: radial-gradient(ellipse at top, rgba(255, 240, 226, 0.55), rgba(255, 240, 226, 0.12));
        border-radius: 0 0 44px 44px;
        backdrop-filter: var(--lg-blur);
        -webkit-backdrop-filter: var(--lg-blur);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.5), 0 8px 24px rgba(255, 180, 120, 0.25);
    }
    .lamp-glow {
        position: absolute;
        top: 120px; left: 50%;
        width: 380px; height: 380px;
        transform: translateX(-50%);
        background: radial-gradient(circle, rgba(255, 200, 140, 0.35), transparent 65%);
        animation: lampGlow 4.2s ease-in-out infinite;
        pointer-events: none;
    }
    @keyframes lampSwing {
        0%, 100% { transform: rotate(-4deg); }
        50% { transform: rotate(4deg); }
    }
    @keyframes lampGlow {
        0%, 100% { opacity: 0.7; transform: translateX(-50%) scale(1); }
        50% { opacity: 1; transform: translateX(-50%) scale(1.1); }
    }

    /* Guest layout: lamp left, card right */
    .auth-layout {
        min-height: 100vh;
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 440px) minmax(0, 1fr);
        gap: 1rem;
        align-items: center;
        justify-content: center;
        padding: 2rem;
        position: relative;
        z-index: 1;
    }
    .auth-orb {
        position: relative;
        min-height: 320px;
        display: grid;
        place-items: center;
    }
    .auth-card-wrap {
        display: grid;
        gap: 1.1rem;
    }
    .auth-orb .orb-core {
        width: 150px; height: 150px;
        border-radius: 50%;
        background: radial-gradient(circle at 30% 30%, rgba(255, 255, 255, 0.6), rgba(255, 240, 226, 0.15));
        backdrop-filter: var(--lg-blur);
        -webkit-backdrop-filter: var(--lg-blur);
        border: 1px solid rgba(255, 255, 255, 0.35);
        box-shadow: var(--lg-rim), 0 12px 32px rgba(0, 0, 0, 0.25);
        animation: orbFloat 4.2s ease-in-out infinite;
    }
    .auth-orb .orb-glow {
        position: absolute;
        top: 60px; left: 50%;
        width: 300px; height: 300px;
        transform: translateX(-50%);
        background: radial-gradient(circle, rgba(255, 200, 140, 0.35), transparent 65%);
        animation: lampGlow 4.2s ease-in-out infinite;
        pointer-events: none;
    }
    @keyframes orbFloat {
        0%, 100% { transform: translateY(0) scale(1); }
        50% { transform: translateY(-12px) scale(1.05); }
    }
    .auth-orb .lamp-glow {
        position: absolute;
        top: 120px; left: 50%;
        width: 380px; height: 380px;
        transform: translateX(-50%);
        background: radial-gradient(circle, rgba(255, 200, 140, 0.35), transparent 65%);
        animation: lampGlow 4.2s ease-in-out infinite;
        pointer-events: none;
    }
    @media (max-width: 860px) {
        .auth-layout { grid-template-columns: minmax(0, 1fr); padding: 1.25rem; }
        .auth-orb { display: none; }
        .auth-orb { min-height: 180px; }
        .auth-orb .lamp-glow { width: 260px; height: 260px; top: 80px; }
    }


    /* Landing scroll 3D motion */
    .landing-section, .hero-card, .feature-card {
        opacity: 1;
        transform: none;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    /* Bento grid */
    .bento {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 1rem;
    }
    .bento > .span-2 { grid-column: span 2; }
    .bento > .span-3 { grid-column: span 3; }
    .bento > .span-4 { grid-column: span 4; }
    @media (max-width: 860px) {
        .bento { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    /* Login 3D entrance */
    .auth-card {
        opacity: 1;
        transform: none;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    /* Bento grid */
    .bento {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 1rem;
    }
    .bento > .span-2 { grid-column: span 2; }
    .bento > .span-3 { grid-column: span 3; }
    .bento > .span-4 { grid-column: span 4; }
    @media (max-width: 860px) {
        .bento { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    /* Animated login background */
    .auth-bg {
        position: fixed; inset: -8%;
        background: url("/images/leopard-bg.jpg") center / 2600px auto no-repeat;
        opacity: 0.5;
        filter: blur(2px) brightness(0.65);
        animation: lumaBgPan 26s ease-in-out infinite alternate;
        z-index: -1;
        pointer-events: none;
    }
    @keyframes lumaBgPan {
        0% { transform: scale(1.05) translate(0, 0); }
        50% { transform: scale(1.12) translate(-2%, -1%); }
        100% { transform: scale(1.05) translate(2%, 1%); }
    }

    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after { transition: none !important; animation: none !important; scroll-behavior: auto !important; }
        .landing-hero > div:first-child > * { opacity: 1 !important; transform: none !important; }
        .landing-section { opacity: 1 !important; transform: none !important; }
    }

    /* ---------- Square cards on materials page ---------- */
    .subject-card.auth-card,
    .material-card.auth-card {
        aspect-ratio: 1 / 1;
        align-content: center;
    }
    .material-card.auth-card { overflow: hidden; }

    /* ---------- Card readability ---------- */
    .card, .glass, .topic-item, .subject-card, .material-card, .auth-card, .stat, .empty, .filters {
        background: radial-gradient(circle at var(--mx, 50%) var(--my, 50%), rgba(255, 255, 255, 0.16), transparent 60%), linear-gradient(135deg, rgba(255, 240, 226, 0.18) 0%, rgba(255, 240, 226, 0.08) 45%, rgba(255, 240, 226, 0.035) 100%), rgba(62, 44, 32, 0.52);
        border-color: rgba(255, 226, 206, 0.34);
        color: var(--luma-text);
    }

    /* ---------- Functional layout helpers ---------- */
    .menu-panel { overflow: visible; }
    .menu-panel.auth-card { width: auto; max-width: min(360px, calc(100vw - 2rem)); }
    .sidebar-toggle { display: none; }
    @media (min-width: 861px) { .sidebar-toggle { display: inline-grid; } }
    .app-frame.sidebar-collapsed { grid-template-columns: minmax(0, 1fr); }
    .app-frame.sidebar-collapsed .sidebar { display: none; }
    .bottom-nav { display: none; }
    @media (max-width: 860px) {
        .bottom-nav {
            display: flex; position: fixed; left: 0; right: 0; bottom: 0; z-index: var(--luma-z-header);
            gap: 0.25rem; padding: 0.45rem; justify-content: space-around; align-items: center;
            background: radial-gradient(circle at var(--mx, 50%) var(--my, 50%), rgba(255, 255, 255, 0.14), transparent 60%), linear-gradient(135deg, rgba(255, 240, 226, 0.12), rgba(255, 240, 226, 0.04)), rgba(46, 32, 22, 0.72);
            border-top: 1px solid var(--luma-border-strong); backdrop-filter: var(--lg-blur); -webkit-backdrop-filter: var(--lg-blur);
        }
        .bottom-nav a { display: grid; place-items: center; gap: 0.15rem; color: var(--luma-muted); font-size: 0.68rem; font-weight: 600; padding: 0.35rem 0.45rem; border-radius: 12px; text-decoration: none; min-width: 56px; }
        .bottom-nav a.is-active { color: var(--luma-text); background: var(--luma-accent-soft); border: 1px solid rgba(201, 149, 157, 0.35); }
        .bottom-nav svg { width: 18px; height: 18px; }
        .page { padding-bottom: 5rem; }
    }
</style>
<script>
(function () {
    if (window.matchMedia && window.matchMedia('(pointer: coarse)').matches) { return; }
    document.addEventListener('mousemove', function (e) {
        var target = e.target && e.target.closest ? e.target.closest('.topbar, .sidebar, .menu-panel, .modal-panel, .alert, .toast, .tooltip, .filters, .table-wrap, .btn, .icon-btn, .link-button, .detail-panel, input[type="range"]') : null;
        if (!target) { return; }
        var rect = target.getBoundingClientRect();
        if (!rect.width || !rect.height) { return; }
        var x = ((e.clientX - rect.left) / rect.width * 100).toFixed(1);
        var y = ((e.clientY - rect.top) / rect.height * 100).toFixed(1);
        target.style.setProperty('--mx', x + '%');
        target.style.setProperty('--my', y + '%');
        var cx = rect.left + rect.width / 2;
        var cy = rect.top + rect.height / 2;
        var dx = (e.clientX - cx) / (rect.width / 2 || 1);
        var dy = (e.clientY - cy) / (rect.height / 2 || 1);
        target.style.setProperty('--rx', (dy * -6).toFixed(2) + 'deg');
        target.style.setProperty('--ry', (dx * 6).toFixed(2) + 'deg');
    });
})();
</script>
