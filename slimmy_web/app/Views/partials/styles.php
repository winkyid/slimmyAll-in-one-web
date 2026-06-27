<style>
    :root {
        --bg-color: #0b0c0e;
        --bg-secondary: #161719;
        --text-main: #f2f2f2;
        --text-muted: #8a8f98;
        --border-color: #222326;
        --border-hover: #33353a;
        --accent: #5e6ad2;
        --accent-glow: rgba(94, 106, 210, 0.15);
        --modal-bg: rgba(11, 12, 14, 0.95);
        --font-mono: 'JetBrains Mono', monospace;
        --header-height: 65px;
    }

    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
    body { background-color: var(--bg-color); color: var(--text-main); line-height: 1.6; -webkit-font-smoothing: antialiased; overflow-x: hidden; }
    body:has(> header) { padding-top: var(--header-height); }
    .container { max-width: 1100px; margin: 0 auto; padding: 0 24px; }

    header { position: fixed; top: 0; width: 100%; border-bottom: 1px solid var(--border-color); background: rgba(11, 12, 14, 0.85); backdrop-filter: blur(16px); z-index: 100; padding: 16px 0; }
    .header-content { display: flex; justify-content: space-between; align-items: center; }
    .logo { font-weight: 600; font-size: 1.1rem; letter-spacing: -0.02em; display: flex; align-items: center; gap: 8px; color: #fff; text-decoration: none; }
    .logo-img { width: 24px; height: 24px; border-radius: 4px; object-fit: cover; flex-shrink: 0; }

    .nav-links { display: flex; align-items: center; gap: 24px; }
    .nav-links a { color: var(--text-muted); text-decoration: none; font-size: 0.9rem; transition: color 0.2s; display: flex; align-items: center; gap: 4px; cursor: pointer; }
    .nav-links a:hover { color: var(--text-main); }

    .dropdown { position: relative; }
    .dropdown-menu { position: absolute; top: 100%; left: 0; margin-top: 10px; background: var(--bg-secondary); border: 1px solid var(--border-color); border-radius: 8px; padding: 8px 0; min-width: 220px; opacity: 0; visibility: hidden; transform: translateY(10px); transition: all 0.2s; box-shadow: 0 10px 40px rgba(0,0,0,0.6); }
    .dropdown:hover .dropdown-menu { opacity: 1; visibility: visible; transform: translateY(0); }
    .dropdown-menu a { padding: 8px 16px; display: block; color: var(--text-muted); }
    .dropdown-menu a:hover { background: rgba(255,255,255,0.04); color: var(--text-main); }

    .hero { padding: 95px 0 80px; text-align: center; position: relative; }
    .hero::before { content: ''; position: absolute; top: 10%; left: 50%; transform: translateX(-50%); width: 60vw; height: 400px; background: radial-gradient(circle, var(--accent-glow) 0%, transparent 60%); z-index: -1; pointer-events: none; }
    .badge { display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; border-radius: 20px; background: var(--bg-secondary); border: 1px solid var(--border-color); font-size: 0.85rem; color: var(--text-muted); margin-bottom: 24px; }
    .hero h1 { font-size: clamp(2.5rem, 5vw, 4rem); font-weight: 700; letter-spacing: -0.04em; line-height: 1.1; margin-bottom: 24px; background: linear-gradient(to right, #fff, #a1a1aa); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
    .hero p { font-size: 1.15rem; color: var(--text-muted); max-width: 650px; margin: 0 auto 40px; }

    .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; background: var(--accent); color: #fff; padding: 12px 24px; border-radius: 6px; font-weight: 500; text-decoration: none; transition: opacity 0.2s, transform 0.2s; cursor: pointer; border: none; font-size: 0.9rem; }
    .btn:hover { opacity: 0.9; transform: translateY(-1px); }
    .btn-outline { background: transparent; color: var(--text-main); border: 1px solid var(--border-color); }
    .btn-outline:hover { background: rgba(255,255,255,0.04); border-color: var(--border-hover); }

    .bento-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1px; background: var(--border-color); border: 1px solid var(--border-color); border-radius: 12px; overflow: hidden; margin: 60px auto 0; max-width: 900px; }
    .bento-cell { background: var(--bg-secondary); padding: 32px; min-height: 140px; display: flex; flex-direction: column; justify-content: center; gap: 8px; }
    .bento-cell.wide { grid-column: span 2; }
    .bento-cell h4 { font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em; font-weight: 500; }
    .bento-cell p { font-size: 1.1rem; font-weight: 500; }
    .bento-cell .mono { font-family: var(--font-mono); color: var(--accent); }

    .services-section { padding: 120px 0; }
    .section-title { font-size: 2.5rem; font-weight: 600; margin-bottom: 48px; letter-spacing: -0.02em; text-align: center; }
    .category-block { margin-bottom: 80px; scroll-margin-top: calc(var(--header-height) + 24px); }
    .category-header { margin-bottom: 32px; display: flex; align-items: center; gap: 12px; }
    .category-icon { width: 40px; height: 40px; background: var(--bg-secondary); border: 1px solid var(--border-color); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: var(--accent); }
    .category-title { font-size: 1.5rem; font-weight: 500; }
    .category-desc { color: var(--text-muted); font-size: 0.95rem; margin-top: 4px; }
    .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1px; background: var(--border-color); border: 1px solid var(--border-color); border-radius: 12px; overflow: hidden; }

    .card { background: var(--bg-secondary); padding: 28px 24px; transition: background 0.2s; display: flex; flex-direction: column; gap: 14px; text-decoration: none; color: inherit; }
    .card:hover { background: #1a1b1e; }
    .card-icon { color: var(--accent); }
    .card h3 { font-size: 1.05rem; font-weight: 500; }
    .card p { color: var(--text-muted); font-size: 0.88rem; flex-grow: 1; line-height: 1.5; }
    .card-footer { display: flex; justify-content: space-between; align-items: center; padding-top: 14px; border-top: 1px solid var(--border-color); }
    .price-tag { font-family: var(--font-mono); font-size: 0.85rem; color: var(--accent); font-weight: 500; }
    .card-link { font-size: 0.85rem; color: var(--text-muted); display: flex; align-items: center; gap: 4px; }

    footer { border-top: 1px solid var(--border-color); padding: 64px 0; background: var(--bg-color); }
    .footer-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 40px; }
    .footer-col h4 { font-size: 0.9rem; font-weight: 600; margin-bottom: 24px; }
    .footer-col p, .footer-col a { color: var(--text-muted); font-size: 0.9rem; text-decoration: none; margin-bottom: 12px; display: flex; align-items: center; gap: 8px; }
    .footer-bottom { margin-top: 64px; padding-top: 24px; border-top: 1px solid var(--border-color); display: flex; justify-content: space-between; color: var(--text-muted); font-size: 0.85rem; }

    .modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.7); backdrop-filter: blur(8px); display: flex; align-items: center; justify-content: center; opacity: 0; visibility: hidden; transition: 0.2s; z-index: 1000; padding: 16px; overflow-y: auto; }
    .modal-overlay.active { opacity: 1; visibility: visible; }
    .modal { background: var(--bg-secondary); width: min(100%, 420px); max-width: 420px; max-height: calc(100vh - 48px); border-radius: 12px; border: 1px solid var(--border-hover); box-shadow: 0 24px 80px rgba(0,0,0,0.8); transform: scale(0.95); opacity: 0; transition: 0.2s; position: relative; overflow: hidden; display: flex; flex-direction: column; }
    .modal-overlay.active .modal { transform: scale(1); opacity: 1; }
    .modal-header { padding: 24px 24px 16px; text-align: center; }
    .modal-header h2 { font-size: 1.25rem; font-weight: 600; margin-bottom: 8px; }
    .modal-header p { color: var(--text-muted); font-size: 0.85rem; }
    .modal-body { padding: 0 24px 24px; overflow-y: auto; overscroll-behavior: contain; flex: 1 1 auto; min-height: 0; }
    .modal-body::-webkit-scrollbar { width: 8px; }
    .modal-body::-webkit-scrollbar-track { background: transparent; }
    .modal-body::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.12); border-radius: 999px; }
    .close-btn { position: absolute; top: 16px; right: 16px; background: none; border: none; color: var(--text-muted); cursor: pointer; }

    .form-group { margin-bottom: 20px; text-align: left; }
    .form-group label { display: block; margin-bottom: 8px; font-size: 0.85rem; color: var(--text-muted); font-weight: 500; }
    .input-group { display: flex; align-items: center; border: 1px solid var(--border-color); border-radius: 6px; overflow: hidden; background: var(--bg-color); }
    .input-group input { border: none; background: transparent; color: var(--text-main); padding: 12px; width: 100%; outline: none; font-size: 0.95rem; }
    .input-group .addon { padding: 12px 16px; background: var(--bg-secondary); color: var(--text-muted); border-left: 1px solid var(--border-color); font-size: 0.9rem; white-space: nowrap; }
    .input-group:focus-within { border-color: var(--accent); }
    input.standard-input { width: 100%; padding: 12px; border: 1px solid var(--border-color); background: var(--bg-color); color: var(--text-main); border-radius: 6px; outline: none; font-size: 0.95rem; }
    input.standard-input:focus { border-color: var(--accent); }

    .error-message, .success-message { font-size: 0.85rem; margin-bottom: 16px; text-align: center; display: none; padding: 8px; border-radius: 6px; }
    .error-message { color: #ff6b6b; background: rgba(255,107,107,0.1); border: 1px solid rgba(255,107,107,0.2); }
    .success-message { color: #51cf66; background: rgba(81,207,102,0.1); border: 1px solid rgba(81,207,102,0.2); }
    .modal-footer { margin-top: 16px; text-align: center; font-size: 0.85rem; color: var(--text-muted); }
    .modal-footer a { color: var(--text-main); cursor: pointer; text-decoration: none; }

    .detail-page { padding: 32px 0 80px; }
    .breadcrumb { display: flex; align-items: center; gap: 8px; font-size: 0.85rem; color: var(--text-muted); margin-bottom: 32px; flex-wrap: wrap; }
    .breadcrumb a { color: var(--text-muted); text-decoration: none; }
    .breadcrumb a:hover { color: var(--accent); }
    .breadcrumb i { width: 14px; height: 14px; }
    .detail-grid { display: grid; grid-template-columns: minmax(320px, 1.35fr) minmax(320px, 1fr); gap: 1px; background: var(--border-color); border: 1px solid var(--border-color); border-radius: 12px; overflow: hidden; min-height: 420px; }
    .detail-grid .detail-visual, .detail-grid .detail-info { min-height: 420px; }
    .detail-visual { background: var(--bg-secondary); display: flex; align-items: center; justify-content: center; padding: 40px; }
    .detail-visual img, .detail-visual .visual-placeholder { width: 100%; height: 100%; max-height: 420px; object-fit: cover; border-radius: 8px; }
    .detail-info { background: var(--bg-secondary); padding: 40px; display: flex; flex-direction: column; justify-content: space-between; gap: 24px; }
    .visual-placeholder { height: 100%; display: flex; align-items: center; justify-content: center; border: 1px dashed var(--border-color); border-radius: 8px; background: var(--bg-color); }
    .detail-meta { display: flex; gap: 8px; margin-bottom: 16px; }
    .badge-type, .badge-status { font-size: 0.75rem; padding: 4px 10px; border-radius: 20px; border: 1px solid var(--border-color); color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.04em; }
    .detail-info h1 { font-size: 2rem; font-weight: 600; letter-spacing: -0.02em; margin-bottom: 16px; }
    .detail-desc { color: var(--text-muted); margin-bottom: 24px; line-height: 1.7; }
    .price-block { padding: 20px; background: var(--bg-color); border: 1px solid var(--border-color); border-radius: 8px; margin-bottom: 24px; }
    .price-label { display: block; font-size: 0.8rem; color: var(--text-muted); margin-bottom: 4px; }
    .price-value { font-family: var(--font-mono); font-size: 1.5rem; font-weight: 600; color: var(--accent); }
    .detail-actions { display: flex; gap: 12px; flex-wrap: wrap; }

    @keyframes shake { 0%,100%{transform:translateX(0)} 20%,60%{transform:translateX(-5px)} 40%,80%{transform:translateX(5px)} }
    .shake { animation: shake 0.4s ease-in-out; }

    /* Guest home — multi-page tabs (beranda / layanan / kontak) */
    .guest-tabs { position: sticky; top: var(--header-height); z-index: 90; background: rgba(11,12,14,0.92); backdrop-filter: blur(12px); border-bottom: 1px solid var(--border-color); }
    .guest-tabs-inner { display: flex; gap: 4px; padding: 10px 24px; }
    .guest-tab { display: inline-flex; align-items: center; gap: 8px; padding: 8px 16px; border-radius: 6px; color: var(--text-muted); text-decoration: none; font-size: 0.88rem; transition: 0.15s; border: 1px solid transparent; }
    .guest-tab:hover { color: var(--text-main); background: rgba(255,255,255,0.04); }
    .guest-tab.active { color: var(--text-main); background: rgba(94,106,210,0.12); border-color: rgba(94,106,210,0.25); }

    .guest-page:not(.hero) { padding: 32px 0 64px; }
    .page-intro { margin-bottom: 32px; }
    .page-intro h1 { font-size: 2rem; font-weight: 600; letter-spacing: -0.02em; margin-bottom: 8px; }
    .page-intro p { color: var(--text-muted); font-size: 0.95rem; }

    .hub-quick-nav { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 32px; }
    .hub-quick-link { padding: 6px 14px; border-radius: 20px; border: 1px solid var(--border-color); color: var(--text-muted); text-decoration: none; font-size: 0.85rem; transition: 0.15s; background: none; cursor: pointer; font-family: inherit; }
    .hub-quick-link:hover, .hub-quick-link.active { border-color: var(--accent); color: var(--text-main); background: rgba(94,106,210,0.08); }
    .hub-quick-link.active { background: rgba(94,106,210,0.12); }

    .contact-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1px; background: var(--border-color); border: 1px solid var(--border-color); border-radius: 12px; overflow: hidden; }
    .contact-card { background: var(--bg-secondary); padding: 28px 24px; }
    .contact-icon { width: 40px; height: 40px; border-radius: 8px; background: rgba(94,106,210,0.12); display: flex; align-items: center; justify-content: center; color: var(--accent); margin-bottom: 16px; }
    .contact-card h3 { font-size: 0.95rem; font-weight: 600; margin-bottom: 8px; }
    .contact-card p { color: var(--text-muted); font-size: 0.9rem; line-height: 1.5; }

    .footer-compact { border-top: 1px solid var(--border-color); padding: 20px 0; background: var(--bg-color); }
    .footer-compact-inner { display: flex; justify-content: space-between; align-items: center; color: var(--text-muted); font-size: 0.85rem; }
    .footer-compact-links { display: flex; gap: 20px; }
    .footer-compact-links a { color: var(--text-muted); text-decoration: none; }
    .footer-compact-links a:hover { color: var(--text-main); }

    /* 3-level catalog */
    .hub-block { margin-bottom: 64px; }
    .hub-header { margin-bottom: 28px; }
    .hub-title { font-size: 1.75rem; font-weight: 600; letter-spacing: -0.02em; }
    .group-block { margin-bottom: 36px; padding-left: 16px; border-left: 2px solid var(--border-color); }
    .group-title { font-size: 1.1rem; font-weight: 500; color: var(--text-main); margin-bottom: 6px; }
    .group-desc { color: var(--text-muted); font-size: 0.88rem; margin-bottom: 16px; }
    .leaf-block { margin-bottom: 24px; }
    .leaf-title { font-size: 0.95rem; font-weight: 500; color: var(--accent); margin-bottom: 12px; display: flex; align-items: center; gap: 8px; }

    .card-image { width: 100%; height: 140px; border-radius: 8px; object-fit: cover; background: var(--bg-color); border: 1px solid var(--border-color); margin-bottom: 4px; }
    .card-image-placeholder { width: 100%; height: 140px; border-radius: 8px; background: var(--bg-color); border: 1px dashed var(--border-color); display: flex; align-items: center; justify-content: center; color: var(--accent); opacity: 0.5; }

    /* Dashboard layout (client + admin shared tokens) */
    .dash-layout { display: flex; min-height: 100vh; }
    .dash-sidebar { width: 260px; background: var(--bg-secondary); border-right: 1px solid var(--border-color); padding: 24px 16px; display: flex; flex-direction: column; flex-shrink: 0; position: fixed; top: 0; left: 0; bottom: 0; overflow-y: auto; z-index: 50; }
    .dash-main { flex: 1; margin-left: 260px; padding: 32px 40px; min-height: 100vh; }
    .dash-logo { font-weight: 600; font-size: 1rem; margin-bottom: 28px; display: flex; align-items: center; gap: 8px; padding: 0 8px; color: #fff; text-decoration: none; }
    .dash-logo-img { width: 20px; height: 20px; border-radius: 3px; object-fit: cover; flex-shrink: 0; }
    .dash-nav-label { font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.08em; color: var(--text-muted); padding: 0 8px; margin: 16px 0 8px; }
    .dash-nav a, .dash-nav button { display: flex; align-items: center; gap: 10px; color: var(--text-muted); text-decoration: none; padding: 10px 12px; border-radius: 6px; font-size: 0.88rem; transition: 0.15s; border: none; background: none; width: 100%; text-align: left; cursor: pointer; }
    .dash-nav a:hover, .dash-nav a.active, .dash-nav button:hover, .dash-nav button.active { background: rgba(94,106,210,0.1); color: var(--text-main); }
    .dash-nav-children { margin-left: 12px; border-left: 1px solid var(--border-color); padding-left: 4px; }
    .dash-nav-children a { font-size: 0.82rem; padding: 8px 10px; }
    .dash-footer { margin-top: auto; padding-top: 16px; border-top: 1px solid var(--border-color); }

    .dash-header { margin-bottom: 32px; }
    .dash-header h1 { font-size: 1.75rem; font-weight: 600; letter-spacing: -0.02em; }
    .dash-header p { color: var(--text-muted); font-size: 0.9rem; margin-top: 4px; }

    .stat-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1px; background: var(--border-color); border: 1px solid var(--border-color); border-radius: 12px; overflow: hidden; margin-bottom: 24px; }
    .stat-card { background: var(--bg-secondary); padding: 20px 24px; }
    .stat-card h4 { font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 8px; }
    .stat-card p { font-size: 1.75rem; font-weight: 600; font-family: var(--font-mono); color: var(--accent); }

    .panel { background: var(--bg-secondary); border: 1px solid var(--border-color); border-radius: 12px; padding: 24px; margin-bottom: 24px; }
    #panel-cart .panel { max-width: 960px; margin: 0 auto 24px; }
    .panel-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding-bottom: 16px; border-bottom: 1px solid var(--border-color); }
    .panel-head h3 { font-size: 1rem; font-weight: 600; }

    .tabs { display: flex; gap: 4px; margin-bottom: 24px; background: var(--bg-secondary); border: 1px solid var(--border-color); border-radius: 8px; padding: 4px; width: fit-content; flex-wrap: wrap; }
    .tab-btn { padding: 8px 16px; border-radius: 6px; border: none; background: none; color: var(--text-muted); font-size: 0.88rem; cursor: pointer; transition: 0.15s; }
    .tab-btn.active { background: rgba(94,106,210,0.15); color: var(--text-main); }
    .tab-panel { display: none; }
    .tab-panel.active { display: block; }
    .dash-tab-panel { display: none; }
    .dash-tab-panel.active { display: block; }

    .data-table { width: 100%; border-collapse: collapse; font-size: 0.88rem; }
    .data-table th, .data-table td { text-align: left; padding: 10px 8px; border-bottom: 1px solid var(--border-color); vertical-align: middle; }
    .data-table th { color: var(--text-muted); font-weight: 500; font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.04em; }
    .tag { background: rgba(94,106,210,0.12); color: var(--accent); padding: 3px 8px; border-radius: 12px; font-size: 0.75rem; display: inline-block; }
    .tag-warn { background: rgba(255,107,107,0.1); color: #ff6b6b; }
    .tag-ok { background: rgba(81,207,102,0.1); color: #51cf66; }
    .thumb { width: 40px; height: 40px; border-radius: 6px; object-fit: cover; border: 1px solid var(--border-color); background: var(--bg-color); }

    .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .form-grid .full { grid-column: 1 / -1; }
    .form-field { margin-bottom: 14px; min-width: 0; }
    .form-field label { display: block; margin-bottom: 6px; font-size: 0.82rem; color: var(--text-muted); }
    .form-field input, .form-field select, .form-field textarea {
        width: 100%; padding: 10px; background: var(--bg-color); border: 1px solid var(--border-color);
        color: var(--text-main); border-radius: 6px; outline: none; font-size: 0.88rem; min-width: 0;
    }
    .form-field input:focus, .form-field select:focus, .form-field textarea:focus { border-color: var(--accent); }
    .form-hint { font-size: 0.78rem; color: var(--text-muted); margin-top: 4px; }

    .alert-box { padding: 12px 16px; border-radius: 8px; margin-bottom: 24px; font-size: 0.9rem; border: 1px solid; }
    .alert-success { background: rgba(81,207,102,0.1); color: #51cf66; border-color: rgba(81,207,102,0.2); }
    .alert-error { background: rgba(255,107,107,0.1); color: #ff6b6b; border-color: rgba(255,107,107,0.2); }

    .cart-badge { background: var(--accent); color: #fff; font-size: 0.7rem; padding: 2px 6px; border-radius: 10px; margin-left: 4px; font-family: var(--font-mono); }
    .cart-row { display: flex; align-items: center; gap: 16px; padding: 16px 0; border-bottom: 1px solid var(--border-color); min-width: 0; }
    .cart-row:last-child { border-bottom: none; }
    .cart-row img, .cart-row .cart-thumb { width: 56px; height: 56px; border-radius: 8px; object-fit: cover; border: 1px solid var(--border-color); background: var(--bg-color); flex-shrink: 0; }
    .cart-row-info { flex: 1; min-width: 0; }
    .cart-row-info h4 { font-size: 0.95rem; font-weight: 500; margin-bottom: 4px; }
    .cart-row-info p { font-size: 0.82rem; color: var(--text-muted); }
    .cart-row-price { font-family: var(--font-mono); color: var(--accent); font-size: 0.9rem; }
    #cartContainer { max-height: calc(100vh - 360px); overflow-y: auto; overflow-x: hidden; padding-right: 8px; }
    #cartContainer::-webkit-scrollbar { width: 8px; }
    #cartContainer::-webkit-scrollbar-track { background: transparent; }
    #cartContainer::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.12); border-radius: 999px; }

    .section-anchor { scroll-margin-top: calc(var(--header-height) + 24px); }

    .toast-container { position: fixed; top: calc(var(--header-height) + 12px); right: 16px; z-index: 1100; display: flex; flex-direction: column; gap: 10px; max-width: min(360px, calc(100vw - 32px)); pointer-events: none; }
    .toast { pointer-events: auto; display: flex; align-items: flex-start; gap: 10px; padding: 12px 14px; border-radius: 8px; border: 1px solid var(--border-hover); background: var(--bg-secondary); box-shadow: 0 12px 40px rgba(0,0,0,0.45); font-size: 0.88rem; line-height: 1.45; animation: toast-in 0.25s ease; }
    .toast-success { border-color: rgba(81,207,102,0.35); }
    .toast-error { border-color: rgba(255,107,107,0.35); }
    .toast-info { border-color: rgba(94,106,210,0.35); }
    .toast-icon { flex-shrink: 0; margin-top: 1px; }
    .toast-body { flex: 1; color: var(--text-main); }
    .toast-close { background: none; border: none; color: var(--text-muted); cursor: pointer; padding: 0; line-height: 1; }
    @keyframes toast-in { from { opacity: 0; transform: translateX(12px); } to { opacity: 1; transform: translateX(0); } }

    .confirm-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.7); backdrop-filter: blur(8px); display: flex; align-items: center; justify-content: center; opacity: 0; visibility: hidden; transition: 0.2s; z-index: 1200; padding: 24px; }
    .confirm-overlay.active { opacity: 1; visibility: visible; }
    .confirm-dialog { background: var(--bg-secondary); border: 1px solid var(--border-hover); border-radius: 12px; padding: 24px; width: 100%; max-width: 400px; box-shadow: 0 24px 80px rgba(0,0,0,0.8); }
    .confirm-message { color: var(--text-main); font-size: 0.95rem; margin-bottom: 20px; line-height: 1.5; }
    .confirm-actions { display: flex; gap: 10px; justify-content: flex-end; }

    .btn.is-loading { position: relative; color: transparent !important; pointer-events: none; }
    .btn.is-loading::after { content: ''; position: absolute; inset: 0; margin: auto; width: 16px; height: 16px; border: 2px solid rgba(255,255,255,0.25); border-top-color: #fff; border-radius: 50%; animation: spin 0.6s linear infinite; }
    .is-loading-block { position: relative; pointer-events: none; opacity: 0.65; }
    .is-loading-block::after { content: ''; position: absolute; inset: 0; margin: auto; width: 24px; height: 24px; border: 2px solid var(--border-color); border-top-color: var(--accent); border-radius: 50%; animation: spin 0.6s linear infinite; }
    @keyframes spin { to { transform: rotate(360deg); } }

    .modal-detail { max-width: 460px; width: min(100%, 460px); }
    .modal-detail-actions { display: flex; flex-direction: column; gap: 8px; padding: 0 24px 24px; flex-shrink: 0; }
    .modal-detail-meta { display: grid; gap: 0; margin-bottom: 16px; }
    .modal-detail-row { display: flex; justify-content: space-between; gap: 16px; padding: 10px 0; border-bottom: 1px solid var(--border-color); font-size: 0.88rem; }
    .modal-detail-row span:first-child { color: var(--text-muted); flex-shrink: 0; }
    .modal-detail-row span:last-child { text-align: right; color: var(--text-main); }
    .modal-detail-thumb { width: 100%; max-height: 180px; object-fit: cover; border-radius: 8px; border: 1px solid var(--border-color); margin-bottom: 16px; background: var(--bg-color); }
    .modal-detail-thumb-placeholder { width: 100%; height: 140px; border-radius: 8px; border: 1px dashed var(--border-color); display: flex; align-items: center; justify-content: center; color: var(--accent); margin-bottom: 16px; background: var(--bg-color); }
    .clickable-row { cursor: pointer; transition: background 0.15s; }
    .clickable-row:hover { background: rgba(255,255,255,0.03); }
    .cart-row-clickable { cursor: pointer; transition: background 0.15s; border-radius: 8px; }
    .cart-row-clickable:hover { background: rgba(255,255,255,0.03); }
    .status-actions { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 8px; }

    @media (max-width: 1024px) {
        .dash-layout { flex-direction: column; }
        .dash-sidebar { position: relative; width: 100%; height: auto; }
        .dash-main { margin-left: 0; padding: 24px 16px; }
        .stat-grid { grid-template-columns: 1fr 1fr; }
        .form-grid { grid-template-columns: 1fr; }
        .detail-grid { grid-template-columns: 1fr; }
        .detail-grid .detail-visual, .detail-grid .detail-info { min-height: auto; }
        .detail-visual { padding: 28px; }
        .detail-info { padding: 28px; }
    }

    @media (max-width: 768px) {
        .bento-grid { grid-template-columns: 1fr; }
        .bento-cell.wide { grid-column: span 1; }
        .detail-grid { grid-template-columns: 1fr; }
        .footer-grid { grid-template-columns: 1fr; }
        .nav-links { gap: 12px; font-size: 0.85rem; }
        .contact-grid { grid-template-columns: 1fr; }
        .footer-compact-inner { flex-direction: column; gap: 12px; text-align: center; }
        .guest-tabs-inner { overflow-x: auto; }
        .container { padding: 0 16px; }
        .detail-page { padding: 24px 0 80px; }
        .modal { width: min(100%, 100vw); max-width: 100%; max-height: calc(100vh - 56px); margin: 0 8px; }
        .modal-body { max-height: calc(100vh - 216px); }
    }
</style>
