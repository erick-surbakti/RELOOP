<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RELOOP — Curator of Pre-loved Goods</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;0,700;1,300;1,400&family=DM+Mono:wght@300;400;500&family=Syne:wght@400;600;700;800&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        
        :root {
            --bg:       #0a0a09;
            --bg2:      #111110;
            --bg3:      #1a1a18;
            --surface:  #1e1e1b;
            --border:   #2a2a27;
            --border2:  #3a3a36;
            --gold:     #c9a84c;
            --gold-lt:  #e8c96a;
            --gold-dim: rgba(201,168,76,0.15);
            --text:     #f0ede8;
            --text2:    #a09a90;
            --text3:    #6a6460;
            --red:      #e05555;
            --serif:    'Cormorant Garamond', Georgia, serif;
            --mono:     'DM Mono', monospace;
            --sans:     'Syne', sans-serif;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        html { scroll-behavior: smooth; }

        body {
            font-family: var(--sans);
            background: var(--bg);
            color: var(--text);
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        ::selection { background: var(--gold); color: #000; }

        /* ── SCROLLBAR ── */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: var(--bg); }
        ::-webkit-scrollbar-thumb { background: var(--border2); border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--gold); }

        /* ── NO SCROLLBAR ── */
        .no-scroll { overflow: hidden !important; }
        .no-sb::-webkit-scrollbar { display: none; }
        .no-sb { -ms-overflow-style: none; scrollbar-width: none; }

        /* ── GRAIN OVERLAY ── */
        body::before {
            content: '';
            position: fixed; inset: 0; z-index: 9999;
            pointer-events: none;
            opacity: 0.025;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
        }

        /* ── TYPOGRAPHY ── */
        .serif { font-family: var(--serif); }
        .mono  { font-family: var(--mono); }
        .sans  { font-family: var(--sans); }

        .label {
            font-family: var(--mono);
            font-size: 10px;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--text3);
        }

        /* ── LINES / DIVIDERS ── */
        .hairline { height: 1px; background: var(--border); width: 100%; }

        /* ── NAV ── */
        nav {
            position: sticky; top: 0; z-index: 100;
            height: 72px;
            display: flex; align-items: center;
            background: rgba(10,10,9,0.92);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
            padding: 0 40px;
        }

        .nav-inner {
            max-width: 1440px; width: 100%; margin: 0 auto;
            display: flex; align-items: center; justify-content: space-between;
            gap: 32px;
        }

        .nav-logo {
            font-family: var(--serif);
            font-size: 26px;
            font-weight: 700;
            letter-spacing: 0.08em;
            color: var(--text);
            cursor: pointer;
            white-space: nowrap;
            transition: color 0.3s;
        }
        .nav-logo span { color: var(--gold); }
        .nav-logo:hover { color: var(--gold-lt); }

        .nav-links {
            display: flex; gap: 36px;
            list-style: none;
        }
        .nav-links a {
            font-family: var(--mono);
            font-size: 11px;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--text3);
            text-decoration: none;
            transition: color 0.3s;
            position: relative;
        }
        .nav-links a::after {
            content: '';
            position: absolute; bottom: -4px; left: 0;
            width: 0; height: 1px;
            background: var(--gold);
            transition: width 0.3s;
        }
        .nav-links a:hover { color: var(--gold-lt); }
        .nav-links a:hover::after { width: 100%; }

        .nav-actions {
            display: flex; align-items: center; gap: 8px;
        }

        .nav-btn {
            width: 40px; height: 40px;
            display: flex; align-items: center; justify-content: center;
            background: transparent;
            border: 1px solid transparent;
            border-radius: 6px;
            color: var(--text2);
            cursor: pointer;
            transition: all 0.2s;
            font-size: 15px;
            position: relative;
        }
        .nav-btn:hover {
            color: var(--gold);
            border-color: var(--border2);
            background: var(--bg3);
        }

        .badge {
            position: absolute; top: 4px; right: 4px;
            width: 16px; height: 16px;
            background: var(--gold);
            color: #000;
            font-family: var(--mono);
            font-size: 9px;
            font-weight: 500;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            opacity: 0; transform: scale(0);
            transition: all 0.2s;
        }
        .badge.visible { opacity: 1; transform: scale(1); }

        .nav-divider {
            width: 1px; height: 32px;
            background: var(--border);
            margin: 0 8px;
        }

        .nav-user {
            display: flex; align-items: center; gap: 10px;
        }
        .nav-avatar {
            width: 34px; height: 34px;
            border-radius: 50%;
            overflow: hidden;
            border: 1px solid var(--border2);
            cursor: pointer;
            transition: border-color 0.3s;
        }
        .nav-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .nav-avatar:hover { border-color: var(--gold); }

        .nav-user-info { display: none; }
        @media (min-width: 1024px) {
            .nav-user-info {
                display: flex; flex-direction: column; gap: 1px;
            }
            .nav-user-name {
                font-size: 12px; font-weight: 600;
                color: var(--text); line-height: 1;
            }
            .nav-user-logout {
                font-family: var(--mono);
                font-size: 10px; color: var(--text3);
                background: none; border: none;
                cursor: pointer; text-align: left;
                transition: color 0.2s;
                padding: 0;
            }
            .nav-user-logout:hover { color: var(--red); }
        }

        .mobile-menu-btn {
            display: none;
            background: none; border: none;
            color: var(--text2); font-size: 18px; cursor: pointer;
        }
        @media (max-width: 768px) {
            nav { padding: 0 20px; }
            .nav-links { display: none; }
            .mobile-menu-btn { display: flex; align-items: center; justify-content: center; width: 36px; height: 36px; }
            .nav-user-info { display: none !important; }
        }

        /* MOBILE MENU */
        #mobileDrawer {
            position: fixed; inset: 0; z-index: 200;
            background: var(--bg);
            transform: translateX(-100%);
            transition: transform 0.35s cubic-bezier(0.4,0,0.2,1);
            display: flex; flex-direction: column;
            padding: 24px 28px 40px;
        }
        #mobileDrawer.open { transform: translateX(0); }
        .mobile-drawer-head {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 40px;
        }
        .mobile-drawer-links { display: flex; flex-direction: column; gap: 0; }
        .mobile-drawer-links a {
            font-family: var(--serif);
            font-size: 28px; font-weight: 600;
            color: var(--text2); text-decoration: none;
            padding: 14px 0;
            border-bottom: 1px solid var(--border);
            transition: color 0.2s, padding-left 0.2s;
        }
        .mobile-drawer-links a:hover { color: var(--gold); padding-left: 12px; }

        /* ── HERO ── */
        .hero {
            height: 90vh; min-height: 600px;
            position: relative;
            display: flex; align-items: flex-end;
            overflow: hidden;
        }
        .hero-bg {
            position: absolute; inset: 0;
            background: url('https://images.unsplash.com/photo-1489987707025-afc232f7ea0f?auto=format&fit=crop&q=80&w=2070') center/cover no-repeat;
            filter: grayscale(60%) brightness(0.35);
            transform: scale(1.05);
            transition: transform 8s ease;
        }
        .hero:hover .hero-bg { transform: scale(1.0); }
        .hero-gradient {
            position: absolute; inset: 0;
            background: linear-gradient(
                to top,
                rgba(10,10,9,1) 0%,
                rgba(10,10,9,0.7) 30%,
                rgba(10,10,9,0.1) 70%,
                transparent 100%
            );
        }
        .hero-content {
            position: relative; z-index: 2;
            padding: 0 40px 80px;
            max-width: 900px;
            animation: heroIn 1s cubic-bezier(0.2,0,0,1) both;
        }
        @keyframes heroIn {
            from { opacity: 0; transform: translateY(40px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .hero-label {
            display: inline-flex; align-items: center; gap: 10px;
            font-family: var(--mono);
            font-size: 10px; letter-spacing: 0.2em;
            color: var(--gold);
            text-transform: uppercase;
            margin-bottom: 24px;
        }
        .hero-label-dot {
            width: 5px; height: 5px; border-radius: 50%;
            background: var(--gold);
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0%,100% { opacity: 1; }
            50% { opacity: 0.3; }
        }
        .hero-title {
            font-family: var(--serif);
            font-size: clamp(52px, 8vw, 110px);
            font-weight: 300;
            line-height: 0.9;
            letter-spacing: -0.02em;
            color: var(--text);
            margin-bottom: 28px;
        }
        .hero-title em { font-style: italic; color: var(--gold-lt); }
        .hero-subtitle {
            font-family: var(--mono);
            font-size: 13px;
            color: var(--text3);
            line-height: 1.8;
            max-width: 440px;
            margin-bottom: 40px;
        }
        .hero-actions { display: flex; gap: 14px; flex-wrap: wrap; }

        .btn-gold {
            display: inline-flex; align-items: center; gap: 10px;
            background: var(--gold);
            color: #000;
            font-family: var(--mono);
            font-size: 11px; letter-spacing: 0.15em;
            text-transform: uppercase;
            font-weight: 500;
            padding: 14px 28px;
            border: none; border-radius: 2px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.25s;
        }
        .btn-gold:hover { background: var(--gold-lt); transform: translateY(-2px); box-shadow: 0 8px 24px rgba(201,168,76,0.35); }

        .btn-ghost {
            display: inline-flex; align-items: center; gap: 10px;
            background: transparent;
            color: var(--text2);
            font-family: var(--mono);
            font-size: 11px; letter-spacing: 0.15em;
            text-transform: uppercase;
            padding: 14px 28px;
            border: 1px solid var(--border2);
            border-radius: 2px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.25s;
        }
        .btn-ghost:hover { color: var(--gold); border-color: var(--gold); background: var(--gold-dim); }

        /* HERO STATS */
        .hero-stats {
            position: absolute; bottom: 80px; right: 40px;
            z-index: 2;
            display: flex; flex-direction: column; gap: 2px;
            text-align: right;
        }
        .hero-stat-num {
            font-family: var(--serif);
            font-size: 40px; font-weight: 600;
            color: var(--gold);
            line-height: 1;
        }
        .hero-stat-label {
            font-family: var(--mono);
            font-size: 9px; letter-spacing: 0.2em;
            color: var(--text3);
            text-transform: uppercase;
        }

        @media (max-width: 768px) {
            .hero-content { padding: 0 20px 60px; }
            .hero-stats { display: none; }
        }

        /* ── TICKER ── */
        .ticker {
            background: var(--gold);
            padding: 10px 0;
            overflow: hidden;
            white-space: nowrap;
        }
        .ticker-track {
            display: inline-flex; gap: 0;
            animation: ticker 25s linear infinite;
        }
        @keyframes ticker {
            from { transform: translateX(0); }
            to   { transform: translateX(-50%); }
        }
        .ticker-item {
            font-family: var(--mono);
            font-size: 10px; letter-spacing: 0.2em;
            text-transform: uppercase;
            color: #000; font-weight: 500;
            padding: 0 32px;
        }
        .ticker-sep { color: rgba(0,0,0,0.3); }

        /* ── FILTER BAR ── */
        .filter-bar {
            position: sticky; top: 72px; z-index: 90;
            background: rgba(10,10,9,0.96);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
            padding: 0 40px;
        }
        .filter-inner {
            max-width: 1440px; margin: 0 auto;
            display: flex; align-items: center; gap: 12px;
            height: 60px;
            overflow-x: auto;
        }
        .filter-inner::-webkit-scrollbar { display: none; }

        .filter-select {
            background: var(--bg3);
            border: 1px solid var(--border2);
            color: var(--text2);
            font-family: var(--mono);
            font-size: 10px; letter-spacing: 0.12em;
            text-transform: uppercase;
            padding: 8px 14px;
            border-radius: 2px;
            outline: none;
            cursor: pointer;
            white-space: nowrap;
            transition: all 0.2s;
            -webkit-appearance: none;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6' fill='none'%3E%3Cpath d='M1 1l4 4 4-4' stroke='%236a6460' stroke-width='1.5' stroke-linecap='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 10px center;
            padding-right: 28px;
        }
        .filter-select:focus { border-color: var(--gold); color: var(--text); }

        .price-range {
            display: flex; align-items: center; gap: 6px;
            background: var(--bg3);
            border: 1px solid var(--border2);
            padding: 8px 14px;
            border-radius: 2px;
            white-space: nowrap;
        }
        .price-range input {
            background: transparent; border: none; outline: none;
            color: var(--text);
            font-family: var(--mono); font-size: 10px;
            width: 60px;
        }
        .price-range input::placeholder { color: var(--text3); }
        .price-range-sep { color: var(--text3); font-family: var(--mono); font-size: 10px; }
        .price-range-prefix { color: var(--text3); font-family: var(--mono); font-size: 10px; }

        .filter-spacer { flex: 1; min-width: 20px; }

        @media (max-width: 768px) {
            .filter-bar { padding: 0 16px; }
        }

        /* ── CATEGORIES ── */
        .categories {
            max-width: 1440px; margin: 0 auto;
            padding: 80px 40px;
        }
        .section-head {
            display: flex; align-items: flex-end; justify-content: space-between;
            margin-bottom: 40px;
        }
        .section-title {
            font-family: var(--serif);
            font-size: clamp(32px, 4vw, 52px);
            font-weight: 300;
            line-height: 1;
            color: var(--text);
        }
        .section-title em { font-style: italic; color: var(--gold); }
        .section-link {
            font-family: var(--mono);
            font-size: 10px; letter-spacing: 0.15em;
            color: var(--text3); text-decoration: none;
            display: flex; align-items: center; gap: 8px;
            transition: color 0.2s;
            white-space: nowrap;
        }
        .section-link:hover { color: var(--gold); }

        .cat-grid {
            display: grid;
            grid-template-columns: 1.4fr 1fr 1fr;
            grid-template-rows: 280px 280px;
            gap: 12px;
        }
        .cat-card {
            position: relative; overflow: hidden;
            border: 1px solid var(--border);
            cursor: pointer;
            border-radius: 2px;
        }
        .cat-card:first-child { grid-row: 1 / 3; }
        .cat-card img {
            width: 100%; height: 100%; object-fit: cover;
            filter: grayscale(80%) brightness(0.5);
            transition: filter 0.6s, transform 0.7s cubic-bezier(0.2,0,0,1);
        }
        .cat-card:hover img { filter: grayscale(0%) brightness(0.6); transform: scale(1.06); }
        .cat-card-content {
            position: absolute; inset: 0;
            display: flex; flex-direction: column; justify-content: flex-end;
            padding: 28px;
            background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, transparent 60%);
        }
        .cat-card-num {
            font-family: var(--mono);
            font-size: 9px; letter-spacing: 0.2em;
            color: var(--gold); margin-bottom: 6px;
        }
        .cat-card-title {
            font-family: var(--serif);
            font-size: 30px; font-weight: 600;
            color: #fff;
            line-height: 1;
        }
        .cat-card:first-child .cat-card-title { font-size: 42px; }
        .cat-card-sub {
            font-family: var(--mono); font-size: 10px;
            color: rgba(255,255,255,0.4);
            margin-top: 4px; letter-spacing: 0.1em;
        }

        @media (max-width: 1024px) {
            .cat-grid { grid-template-columns: 1fr 1fr; grid-template-rows: auto; }
            .cat-card:first-child { grid-column: 1 / 3; grid-row: 1; height: 300px; }
        }
        @media (max-width: 640px) {
            .cat-grid { grid-template-columns: 1fr; }
            .cat-card:first-child { grid-column: 1; }
            .categories { padding: 60px 20px; }
        }

        /* ── PRODUCT GRID ── */
        #collection {
            max-width: 1440px; margin: 0 auto;
            padding: 0 40px 80px;
        }
        @media (max-width: 768px) {
            #collection { padding: 0 20px 60px; }
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px 20px;
        }
        @media (max-width: 1200px) { .products-grid { grid-template-columns: repeat(3,1fr); } }
        @media (max-width: 900px) { .products-grid { grid-template-columns: repeat(2,1fr); } }

        .product-card {
            cursor: pointer;
            animation: fadeUp 0.5s both;
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .product-img-wrap {
            position: relative;
            aspect-ratio: 3/4;
            overflow: hidden;
            background: var(--bg3);
            border: 1px solid var(--border);
            border-radius: 2px;
            margin-bottom: 16px;
        }
        .product-img {
            width: 100%; height: 100%;
            object-fit: cover;
            transition: transform 0.7s cubic-bezier(0.2,0,0,1), filter 0.5s;
            filter: grayscale(20%);
        }
        .product-card:hover .product-img {
            transform: scale(1.06);
            filter: grayscale(0%);
        }

        .product-condition {
            position: absolute; top: 14px; left: 14px;
            font-family: var(--mono);
            font-size: 9px; letter-spacing: 0.15em;
            text-transform: uppercase;
            padding: 5px 10px;
            border-radius: 1px;
            z-index: 2;
        }
        .cond-new    { background: var(--gold); color: #000; }
        .cond-ex     { background: var(--bg3); color: var(--gold); border: 1px solid var(--gold); }
        .cond-good   { background: var(--bg3); color: var(--text2); border: 1px solid var(--border2); }
        .cond-worn   { background: var(--bg3); color: var(--text3); border: 1px solid var(--border); }
        .cond-sold   { background: rgba(0,0,0,0.7); color: var(--text3); border: 1px solid var(--border); }

        .product-wl-btn {
            position: absolute; top: 14px; right: 14px;
            width: 36px; height: 36px;
            background: rgba(10,10,9,0.8);
            backdrop-filter: blur(8px);
            border: 1px solid var(--border2);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: var(--text3);
            cursor: pointer; z-index: 2;
            transition: all 0.2s;
            font-size: 13px;
        }
        .product-wl-btn:hover { border-color: var(--red); color: var(--red); }
        .product-wl-btn.active { color: var(--red); border-color: var(--red); background: rgba(224,85,85,0.15); }

        .product-cart-overlay {
            position: absolute; bottom: 0; left: 0; right: 0;
            background: rgba(10,10,9,0.92);
            backdrop-filter: blur(12px);
            border-top: 1px solid var(--border2);
            padding: 14px;
            transform: translateY(100%);
            transition: transform 0.3s cubic-bezier(0.4,0,0.2,1);
            z-index: 2;
        }
        .product-card:hover .product-cart-overlay { transform: translateY(0); }
        .product-cart-btn {
            width: 100%;
            background: var(--gold);
            color: #000;
            border: none;
            font-family: var(--mono);
            font-size: 10px; letter-spacing: 0.15em;
            text-transform: uppercase;
            font-weight: 500;
            padding: 11px;
            cursor: pointer;
            border-radius: 1px;
            transition: background 0.2s;
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .product-cart-btn:hover { background: var(--gold-lt); }
        .product-sold-overlay {
            position: absolute; inset: 0;
            background: rgba(10,10,9,0.5);
            display: flex; align-items: center; justify-content: center;
        }
        .sold-label {
            font-family: var(--serif);
            font-size: 18px; font-style: italic;
            color: rgba(255,255,255,0.5);
            letter-spacing: 0.05em;
        }

        .product-info { padding: 0 2px; }
        .product-name {
            font-family: var(--serif);
            font-size: 17px; font-weight: 400;
            color: var(--text);
            line-height: 1.3;
            margin-bottom: 6px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            transition: color 0.2s;
        }
        .product-card:hover .product-name { color: var(--gold-lt); }
        .product-meta {
            display: flex; align-items: center; justify-content: space-between;
        }
        .product-price {
            font-family: var(--mono);
            font-size: 14px; font-weight: 500;
            color: var(--gold);
        }
        .product-brand {
            font-family: var(--mono);
            font-size: 9px; letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--text3);
            background: var(--bg3);
            border: 1px solid var(--border);
            padding: 3px 8px;
            border-radius: 1px;
        }

        /* ── EMPTY STATE ── */
        #emptyState {
            display: none;
            flex-direction: column; align-items: center; justify-content: center;
            padding: 100px 20px; text-align: center; gap: 16px;
        }
        .empty-icon {
            font-size: 48px; color: var(--text3);
            margin-bottom: 8px;
        }
        .empty-title {
            font-family: var(--serif); font-size: 28px; font-weight: 300;
            color: var(--text2);
        }
        .empty-reset {
            font-family: var(--mono); font-size: 10px; letter-spacing: 0.15em;
            text-transform: uppercase; color: var(--gold);
            background: none; border: none; cursor: pointer;
            padding: 10px 20px; border: 1px solid var(--gold);
            border-radius: 1px; transition: all 0.2s;
        }
        .empty-reset:hover { background: var(--gold-dim); }

        /* ── TRUST STRIP ── */
        .trust-strip {
            background: var(--bg2);
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
            padding: 60px 40px;
        }
        .trust-grid {
            max-width: 1440px; margin: 0 auto;
            display: grid; grid-template-columns: repeat(4,1fr);
            gap: 40px;
        }
        .trust-item { display: flex; flex-direction: column; align-items: center; text-align: center; gap: 14px; }
        .trust-icon {
            width: 52px; height: 52px;
            border: 1px solid var(--border2);
            border-radius: 2px;
            display: flex; align-items: center; justify-content: center;
            color: var(--gold); font-size: 20px;
            background: var(--bg3);
        }
        .trust-title { font-size: 14px; font-weight: 600; color: var(--text); }
        .trust-desc { font-family: var(--mono); font-size: 10px; color: var(--text3); line-height: 1.7; }
        @media (max-width: 768px) {
            .trust-grid { grid-template-columns: repeat(2,1fr); }
            .trust-strip { padding: 40px 20px; }
        }

        /* ── FOOTER ── */
        footer {
            background: var(--bg);
            border-top: 1px solid var(--border);
            padding: 80px 40px 40px;
        }
        .footer-inner {
            max-width: 1440px; margin: 0 auto;
        }
        .footer-top {
            display: grid; grid-template-columns: 2fr 1fr 1fr 1.5fr;
            gap: 60px; margin-bottom: 60px;
        }
        .footer-brand { }
        .footer-logo {
            font-family: var(--serif);
            font-size: 32px; font-weight: 700; letter-spacing: 0.06em;
            color: var(--text); margin-bottom: 16px;
        }
        .footer-logo span { color: var(--gold); }
        .footer-desc {
            font-family: var(--mono); font-size: 10px; color: var(--text3);
            line-height: 1.9; max-width: 260px;
        }
        .footer-col-title {
            font-family: var(--mono); font-size: 9px; letter-spacing: 0.25em;
            text-transform: uppercase; color: var(--text3);
            margin-bottom: 20px;
        }
        .footer-col-links { display: flex; flex-direction: column; gap: 12px; list-style: none; }
        .footer-col-links a {
            font-family: var(--serif); font-size: 15px;
            color: var(--text2); text-decoration: none;
            transition: color 0.2s;
        }
        .footer-col-links a:hover { color: var(--gold); }
        .footer-email-wrap {
            display: flex;
            border: 1px solid var(--border2);
            overflow: hidden;
            border-radius: 2px;
            margin-top: 6px;
        }
        .footer-email-input {
            flex: 1; background: var(--bg3); border: none; outline: none;
            color: var(--text);
            font-family: var(--mono); font-size: 10px; letter-spacing: 0.08em;
            padding: 12px 14px;
        }
        .footer-email-input::placeholder { color: var(--text3); }
        .footer-email-btn {
            background: var(--gold); color: #000; border: none;
            font-family: var(--mono); font-size: 10px; letter-spacing: 0.12em;
            text-transform: uppercase; font-weight: 500;
            padding: 12px 16px; cursor: pointer;
            transition: background 0.2s;
        }
        .footer-email-btn:hover { background: var(--gold-lt); }
        .footer-bottom {
            display: flex; align-items: center; justify-content: space-between;
            padding-top: 32px; border-top: 1px solid var(--border);
        }
        .footer-copy {
            font-family: var(--mono); font-size: 10px; letter-spacing: 0.1em;
            color: var(--text3);
        }
        @media (max-width: 1024px) {
            .footer-top { grid-template-columns: 1fr 1fr; gap: 40px; }
        }
        @media (max-width: 640px) {
            .footer-top { grid-template-columns: 1fr; gap: 32px; }
            footer { padding: 60px 20px 120px; }
            .footer-bottom { flex-direction: column; gap: 12px; text-align: center; }
        }

        /* ── SIDEBARS ── */
        .backdrop {
            position: fixed; inset: 0;
            background: rgba(0,0,0,0.7);
            backdrop-filter: blur(4px);
            z-index: 150;
            opacity: 0; visibility: hidden;
            transition: opacity 0.3s, visibility 0.3s;
        }
        .backdrop.open { opacity: 1; visibility: visible; }

        .sidebar {
            position: fixed; top: 0; right: 0; bottom: 0;
            width: 100%; max-width: 420px;
            background: var(--bg2);
            border-left: 1px solid var(--border);
            z-index: 160;
            transform: translateX(100%);
            transition: transform 0.35s cubic-bezier(0.4,0,0.2,1);
            display: flex; flex-direction: column;
        }
        .sidebar.open { transform: translateX(0); }

        .sidebar-head {
            display: flex; align-items: center; justify-content: space-between;
            padding: 24px 28px;
            border-bottom: 1px solid var(--border);
            flex-shrink: 0;
        }
        .sidebar-title {
            font-family: var(--serif); font-size: 22px; font-weight: 600;
            color: var(--text);
        }
        .sidebar-close {
            width: 36px; height: 36px;
            background: var(--bg3); border: 1px solid var(--border2);
            border-radius: 50%; color: var(--text2);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; font-size: 14px;
            transition: all 0.2s;
        }
        .sidebar-close:hover { color: var(--gold); border-color: var(--gold); }

        .sidebar-body { flex: 1; overflow-y: auto; padding: 24px 28px; }
        .sidebar-foot {
            padding: 24px 28px;
            border-top: 1px solid var(--border);
            flex-shrink: 0;
        }

        /* CART ITEMS */
        .cart-item {
            display: flex; gap: 16px;
            padding: 20px 0;
            border-bottom: 1px solid var(--border);
            animation: fadeUp 0.3s both;
        }
        .cart-item:last-child { border-bottom: none; }
        .cart-item-img {
            width: 80px; height: 100px; flex-shrink: 0;
            object-fit: cover; background: var(--bg3);
            border: 1px solid var(--border);
        }
        .cart-item-info { flex: 1; display: flex; flex-direction: column; justify-content: space-between; }
        .cart-item-name {
            font-family: var(--serif); font-size: 15px;
            color: var(--text); line-height: 1.3;
            display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
        }
        .cart-item-meta { font-family: var(--mono); font-size: 10px; color: var(--text3); margin-top: 4px; }
        .cart-item-bottom { display: flex; align-items: center; justify-content: space-between; }
        .cart-qty {
            display: flex; align-items: center;
            border: 1px solid var(--border2); border-radius: 1px;
        }
        .cart-qty-btn {
            width: 30px; height: 28px;
            background: none; border: none;
            color: var(--text2); cursor: pointer; font-size: 13px;
            display: flex; align-items: center; justify-content: center;
            transition: color 0.2s, background 0.2s;
        }
        .cart-qty-btn:hover { color: var(--gold); background: var(--gold-dim); }
        .cart-qty-num {
            width: 28px; text-align: center;
            font-family: var(--mono); font-size: 12px; color: var(--text);
        }
        .cart-item-price {
            font-family: var(--mono); font-size: 13px; font-weight: 500;
            color: var(--gold);
        }

        .cart-empty, .wl-empty {
            height: 100%;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            gap: 12px; text-align: center;
        }
        .cart-empty i, .wl-empty i { font-size: 40px; color: var(--border2); }
        .cart-empty p, .wl-empty p { font-family: var(--mono); font-size: 11px; color: var(--text3); }

        .cart-total-row {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 6px;
        }
        .cart-total-label { font-family: var(--mono); font-size: 10px; color: var(--text3); letter-spacing: 0.1em; text-transform: uppercase; }
        .cart-total-val { font-family: var(--serif); font-size: 24px; font-weight: 600; color: var(--gold); }

        /* WISHLIST */
        .wl-item {
            display: flex; gap: 14px;
            padding: 16px 0;
            border-bottom: 1px solid var(--border);
            position: relative;
        }
        .wl-item-img { width: 70px; height: 88px; object-fit: cover; background: var(--bg3); border: 1px solid var(--border); flex-shrink: 0; }
        .wl-item-info { flex: 1; display: flex; flex-direction: column; justify-content: space-between; }
        .wl-item-name { font-family: var(--serif); font-size: 14px; color: var(--text); line-height: 1.3; }
        .wl-item-price { font-family: var(--mono); font-size: 12px; color: var(--gold); }
        .wl-item-actions { display: flex; gap: 8px; }
        .wl-to-cart {
            font-family: var(--mono); font-size: 9px; letter-spacing: 0.12em; text-transform: uppercase;
            background: none; border: 1px solid var(--border2); color: var(--text3);
            padding: 5px 10px; cursor: pointer; border-radius: 1px; transition: all 0.2s;
        }
        .wl-to-cart:hover { border-color: var(--gold); color: var(--gold); }
        .wl-remove {
            position: absolute; top: 16px; right: 0;
            width: 24px; height: 24px;
            background: none; border: none;
            color: var(--text3); cursor: pointer; font-size: 12px;
            display: flex; align-items: center; justify-content: center;
            transition: color 0.2s;
        }
        .wl-remove:hover { color: var(--red); }

        /* ── PROFILE PANEL ── */
        #profilePanel {
            position: fixed; top: 0; right: 0; bottom: 0;
            width: 100%; max-width: 500px;
            background: var(--bg2);
            border-left: 1px solid var(--border);
            z-index: 160;
            transform: translateX(100%);
            transition: transform 0.35s cubic-bezier(0.4,0,0.2,1);
            overflow-y: auto;
        }
        #profilePanel.open { transform: translateX(0); }

        .profile-cover {
            height: 200px; position: relative;
            background: linear-gradient(135deg, #1a1510 0%, #2a200d 50%, #1a1510 100%);
            overflow: hidden;
        }
        .profile-cover-pattern {
            position: absolute; inset: 0; opacity: 0.3;
            background-image: repeating-linear-gradient(45deg, transparent, transparent 20px, rgba(201,168,76,0.08) 20px, rgba(201,168,76,0.08) 21px);
        }
        .profile-cover-btns {
            position: absolute; top: 16px; left: 16px; right: 16px;
            display: flex; justify-content: space-between;
        }
        .profile-avatar-wrap {
            position: absolute; bottom: -44px; left: 28px;
        }
        .profile-avatar {
            width: 88px; height: 88px;
            border-radius: 3px;
            border: 2px solid var(--gold);
            overflow: hidden;
            background: var(--bg3);
        }
        .profile-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .profile-body { padding: 56px 28px 32px; }
        .profile-name {
            font-family: var(--serif); font-size: 28px; font-weight: 600;
            color: var(--text); margin-bottom: 2px;
        }
        .profile-handle {
            font-family: var(--mono); font-size: 11px; color: var(--text3);
            margin-bottom: 8px;
        }
        .profile-bio { font-family: var(--mono); font-size: 11px; color: var(--text2); line-height: 1.7; margin-bottom: 28px; }
        .profile-stats {
            display: grid; grid-template-columns: repeat(3,1fr);
            gap: 1px; background: var(--border);
            border: 1px solid var(--border);
            margin-bottom: 28px;
        }
        .profile-stat {
            background: var(--bg3); padding: 16px; text-align: center;
        }
        .profile-stat-num {
            font-family: var(--serif); font-size: 26px; font-weight: 600;
            color: var(--gold); line-height: 1;
        }
        .profile-stat-label { font-family: var(--mono); font-size: 9px; color: var(--text3); letter-spacing: 0.15em; text-transform: uppercase; margin-top: 4px; }

        .profile-menu { border: 1px solid var(--border); border-radius: 2px; overflow: hidden; margin-bottom: 20px; }
        .profile-menu-item {
            display: flex; align-items: center; gap: 14px;
            padding: 16px 20px;
            background: var(--bg3);
            border-bottom: 1px solid var(--border);
            cursor: pointer;
            transition: background 0.2s;
            width: 100%; text-align: left; border-left: none; border-right: none;
        }
        .profile-menu-item:last-child { border-bottom: none; }
        .profile-menu-item:hover { background: var(--surface); }
        .profile-menu-icon {
            width: 36px; height: 36px; border-radius: 2px;
            display: flex; align-items: center; justify-content: center;
            font-size: 14px; flex-shrink: 0;
        }
        .profile-menu-item-title { font-size: 13px; font-weight: 600; color: var(--text); }
        .profile-menu-item-sub { font-family: var(--mono); font-size: 10px; color: var(--text3); }
        .profile-menu-arrow { margin-left: auto; color: var(--text3); font-size: 11px; }

        .profile-form-section {
            background: var(--bg3); border: 1px solid var(--border);
            border-radius: 2px; padding: 24px; margin-bottom: 20px;
        }
        .profile-form-title {
            font-family: var(--mono); font-size: 9px; letter-spacing: 0.2em;
            text-transform: uppercase; color: var(--text3); margin-bottom: 20px;
        }
        .form-group { margin-bottom: 16px; }
        .form-label {
            display: block; font-family: var(--mono); font-size: 9px;
            letter-spacing: 0.15em; text-transform: uppercase; color: var(--text3);
            margin-bottom: 8px;
        }
        .form-input {
            width: 100%;
            background: var(--bg);
            border: 1px solid var(--border2);
            color: var(--text);
            font-family: var(--sans); font-size: 13px;
            padding: 10px 14px;
            border-radius: 2px;
            outline: none;
            transition: border-color 0.2s;
        }
        .form-input:focus { border-color: var(--gold); }
        .form-textarea { resize: none; }

        .btn-save {
            width: 100%; background: var(--gold); color: #000;
            border: none; font-family: var(--mono); font-size: 11px;
            letter-spacing: 0.15em; text-transform: uppercase; font-weight: 500;
            padding: 13px; cursor: pointer; border-radius: 2px;
            transition: background 0.2s;
        }
        .btn-save:hover { background: var(--gold-lt); }

        .btn-logout {
            width: 100%; background: transparent; color: var(--red);
            border: 1px solid rgba(224,85,85,0.3); font-family: var(--mono);
            font-size: 11px; letter-spacing: 0.15em; text-transform: uppercase;
            padding: 13px; cursor: pointer; border-radius: 2px;
            transition: all 0.2s; display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .btn-logout:hover { background: rgba(224,85,85,0.1); border-color: var(--red); }

        /* ── SELL PANEL ── */
        #sellPanel {
            position: fixed; top: 0; right: 0; bottom: 0;
            width: 100%; max-width: 540px;
            background: var(--bg2);
            border-left: 1px solid var(--border);
            z-index: 160;
            transform: translateX(100%);
            transition: transform 0.35s cubic-bezier(0.4,0,0.2,1);
            display: flex; flex-direction: column;
        }
        #sellPanel.open { transform: translateX(0); }
        .sell-head {
            display: flex; align-items: center; gap: 16px;
            padding: 20px 28px;
            border-bottom: 1px solid var(--border);
            flex-shrink: 0;
        }
        .sell-body { flex: 1; overflow-y: auto; }
        .sell-step { padding: 28px; display: none; }
        .sell-step.active { display: block; }
        .sell-step-num { font-family: var(--mono); font-size: 9px; letter-spacing: 0.2em; color: var(--gold); margin-bottom: 6px; }
        .sell-step-title { font-family: var(--serif); font-size: 28px; font-weight: 300; color: var(--text); margin-bottom: 4px; }
        .sell-step-desc { font-family: var(--mono); font-size: 10px; color: var(--text3); margin-bottom: 28px; }

        .progress-steps { display: flex; align-items: center; gap: 6px; }
        .ps-dot {
            width: 28px; height: 28px; border-radius: 50%;
            border: 1px solid var(--border2);
            display: flex; align-items: center; justify-content: center;
            font-family: var(--mono); font-size: 10px; color: var(--text3);
            transition: all 0.3s;
        }
        .ps-dot.active { border-color: var(--gold); color: var(--gold); background: var(--gold-dim); }
        .ps-dot.done { border-color: var(--gold); background: var(--gold); color: #000; }
        .ps-line { flex: 1; height: 1px; background: var(--border); transition: background 0.3s; }
        .ps-line.done { background: var(--gold); }

        .photo-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            grid-template-rows: 180px 120px;
            gap: 8px; margin-bottom: 24px;
        }
        .photo-slot {
            position: relative;
            background: var(--bg3);
            border: 1px dashed var(--border2);
            border-radius: 2px;
            overflow: hidden;
            cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            flex-direction: column; gap: 8px;
            transition: border-color 0.2s;
        }
        .photo-slot:hover { border-color: var(--gold); }
        .photo-slot:first-child { grid-row: 1 / 3; }
        .photo-slot-icon { color: var(--text3); font-size: 20px; }
        .photo-slot-label { font-family: var(--mono); font-size: 9px; color: var(--text3); letter-spacing: 0.1em; }
        .photo-slot img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
        .photo-slot.filled { border-style: solid; border-color: var(--border2); }

        .cond-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 20px; }
        .cond-opt { cursor: pointer; }
        .cond-opt input { display: none; }
        .cond-opt-box {
            border: 1px solid var(--border2);
            padding: 14px;
            border-radius: 2px;
            transition: all 0.2s;
        }
        .cond-opt input:checked + .cond-opt-box {
            border-color: var(--gold);
            background: var(--gold-dim);
        }
        .cond-opt-name { font-size: 13px; font-weight: 600; color: var(--text); margin-bottom: 2px; }
        .cond-opt-sub { font-family: var(--mono); font-size: 10px; color: var(--text3); }

        .ship-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .ship-opt { cursor: pointer; display: flex; align-items: center; gap: 10px; padding: 12px 14px; border: 1px solid var(--border2); border-radius: 2px; transition: all 0.2s; }
        .ship-opt:hover { border-color: var(--border2); }
        .ship-opt input[type="checkbox"] { accent-color: var(--gold); width: 14px; height: 14px; }
        .ship-opt-label { font-family: var(--mono); font-size: 11px; color: var(--text2); }

        .btn-row { display: flex; gap: 10px; margin-top: 28px; }
        .btn-back { flex: 1; background: transparent; border: 1px solid var(--border2); color: var(--text2); font-family: var(--mono); font-size: 10px; letter-spacing: 0.15em; text-transform: uppercase; padding: 13px; cursor: pointer; border-radius: 2px; transition: all 0.2s; }
        .btn-back:hover { border-color: var(--border2); color: var(--text); }
        .btn-next { flex: 1.5; background: var(--gold); color: #000; border: none; font-family: var(--mono); font-size: 10px; letter-spacing: 0.15em; text-transform: uppercase; font-weight: 500; padding: 13px; cursor: pointer; border-radius: 2px; transition: background 0.2s; }
        .btn-next:hover { background: var(--gold-lt); }

        /* ── PRODUCT MODAL ── */
        #productModal {
            position: fixed; inset: 0;
            background: rgba(0,0,0,0.8);
            backdrop-filter: blur(8px);
            z-index: 200;
            display: flex; align-items: center; justify-content: center;
            padding: 20px;
            opacity: 0; visibility: hidden;
            transition: opacity 0.3s, visibility 0.3s;
            overflow-y: auto;
        }
        #productModal.open { opacity: 1; visibility: visible; }
        .product-modal-inner {
            background: var(--bg2);
            border: 1px solid var(--border);
            max-width: 900px; width: 100%;
            display: flex;
            position: relative;
            border-radius: 2px;
            animation: modalIn 0.4s cubic-bezier(0.2,0,0,1) both;
            overflow: hidden;
        }
        @keyframes modalIn {
            from { transform: scale(0.95) translateY(20px); opacity: 0; }
            to   { transform: scale(1) translateY(0); opacity: 1; }
        }
        .modal-close {
            position: absolute; top: 16px; right: 16px; z-index: 10;
            width: 36px; height: 36px;
            background: rgba(10,10,9,0.8); backdrop-filter: blur(4px);
            border: 1px solid var(--border2); border-radius: 50%;
            color: var(--text2); cursor: pointer; font-size: 14px;
            display: flex; align-items: center; justify-content: center;
            transition: all 0.2s;
        }
        .modal-close:hover { color: var(--gold); border-color: var(--gold); }
        .modal-img-side {
            width: 45%; flex-shrink: 0;
            aspect-ratio: auto;
            min-height: 500px;
            background: var(--bg3);
        }
        .modal-img-side img { width: 100%; height: 100%; object-fit: cover; }
        .modal-info-side {
            flex: 1; padding: 40px 36px;
            display: flex; flex-direction: column;
            overflow-y: auto;
        }
        .modal-badge { margin-bottom: 14px; }
        .modal-title { font-family: var(--serif); font-size: 28px; font-weight: 400; color: var(--text); line-height: 1.2; margin-bottom: 10px; }
        .modal-price { font-family: var(--mono); font-size: 20px; color: var(--gold); margin-bottom: 24px; }
        .modal-specs {
            display: grid; grid-template-columns: 1fr 1fr;
            gap: 1px; background: var(--border);
            border: 1px solid var(--border);
            margin-bottom: 20px;
        }
        .modal-spec { background: var(--bg3); padding: 14px; }
        .modal-spec-label { font-family: var(--mono); font-size: 9px; letter-spacing: 0.15em; text-transform: uppercase; color: var(--text3); margin-bottom: 4px; }
        .modal-spec-val { font-size: 14px; font-weight: 600; color: var(--text); }
        .modal-desc-label { font-family: var(--mono); font-size: 9px; letter-spacing: 0.15em; text-transform: uppercase; color: var(--text3); margin-bottom: 6px; }
        .modal-desc { font-family: var(--mono); font-size: 11px; color: var(--text2); line-height: 1.8; margin-bottom: 20px; }
        .modal-brand { font-family: var(--mono); font-size: 10px; letter-spacing: 0.1em; color: var(--text3); margin-bottom: 28px; }
        .modal-brand span { color: var(--gold); }
        .modal-actions { margin-top: auto; display: flex; gap: 10px; padding-top: 20px; border-top: 1px solid var(--border); }
        .modal-add-btn {
            flex: 1; background: var(--gold); color: #000; border: none;
            font-family: var(--mono); font-size: 11px; letter-spacing: 0.12em; text-transform: uppercase; font-weight: 500;
            padding: 14px; cursor: pointer; border-radius: 1px; transition: background 0.2s;
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .modal-add-btn:hover { background: var(--gold-lt); }
        .modal-add-btn:disabled { background: var(--bg3); color: var(--text3); cursor: not-allowed; border: 1px solid var(--border2); }
        .modal-wl-btn {
            width: 48px; flex-shrink: 0;
            background: var(--bg3); border: 1px solid var(--border2);
            color: var(--text3); cursor: pointer; border-radius: 1px;
            display: flex; align-items: center; justify-content: center;
            font-size: 15px; transition: all 0.2s;
        }
        .modal-wl-btn:hover { border-color: var(--red); color: var(--red); }
        .modal-wl-btn.active { background: rgba(224,85,85,0.1); border-color: var(--red); color: var(--red); }
        @media (max-width: 768px) {
            .product-modal-inner { flex-direction: column; }
            .modal-img-side { width: 100%; min-height: 280px; }
        }

        /* ── CHAT ── */
       #chatPanel {
    position: fixed; top: 0; right: 0; bottom: 0;
    width: 100%; max-width: 460px;
    background: var(--bg2);
    border-left: 1px solid var(--border);
    z-index: 160;
    transform: translateX(100%);
    transition: transform 0.35s cubic-bezier(0.4,0,0.2,1);
    display: flex; flex-direction: column;
}
#chatPanel.open {
    transform: translateX(0);
}

        #chatContacts { display: flex; flex-direction: column; height: 100%; }
        #chatWindow { display: none; flex-direction: column; height: 100%; }
        #chatWindow.active { display: flex; }

        .chat-contact {
            display: flex; align-items: center; gap: 14px;
            padding: 16px 24px;
            border-bottom: 1px solid var(--border);
            cursor: pointer; transition: background 0.2s;
        }
        .chat-contact:hover { background: var(--bg3); }
        .chat-contact-avatar {
            width: 44px; height: 44px; border-radius: 50%; flex-shrink: 0;
            display: flex; align-items: center; justify-content: center;
            background: var(--gold-dim); border: 1px solid var(--border2);
            font-family: var(--serif); font-size: 18px; font-weight: 600; color: var(--gold);
        }
        .chat-contact-name { font-size: 14px; font-weight: 600; color: var(--text); }
        .chat-contact-preview { font-family: var(--mono); font-size: 10px; color: var(--text3); }

        .chat-bubble {
            max-width: 75%; padding: 10px 14px;
            border-radius: 2px;
            font-family: var(--mono); font-size: 12px; line-height: 1.6;
            animation: fadeUp 0.2s both;
        }
        .chat-bubble.me { background: var(--gold); color: #000; align-self: flex-end; }
        .chat-bubble.them { background: var(--bg3); color: var(--text2); border: 1px solid var(--border); align-self: flex-start; }
        .chat-time { font-size: 9px; opacity: 0.6; margin-top: 3px; display: block; }

        .chat-input-area {
            padding: 16px 20px;
            border-top: 1px solid var(--border);
            display: flex; align-items: flex-end; gap: 10px;
            background: var(--bg2);
        }
        .chat-input {
            flex: 1; background: var(--bg3); border: 1px solid var(--border2);
            color: var(--text); font-family: var(--sans); font-size: 13px;
            padding: 10px 14px; border-radius: 2px; outline: none; resize: none;
            max-height: 100px; transition: border-color 0.2s;
        }
        .chat-input:focus { border-color: var(--gold); }
        .chat-send-btn {
            width: 42px; height: 42px; flex-shrink: 0;
            background: var(--gold); color: #000; border: none;
            border-radius: 2px; cursor: pointer; font-size: 15px;
            display: flex; align-items: center; justify-content: center;
            transition: background 0.2s;
        }
        .chat-send-btn:hover { background: var(--gold-lt); }

        /* ── SEARCH ── */
        #searchOverlay {
            position: fixed; inset: 0; z-index: 200;
            background: rgba(0,0,0,0.9); backdrop-filter: blur(8px);
            opacity: 0; visibility: hidden;
            transition: opacity 0.3s, visibility 0.3s;
        }
        #searchOverlay.open { opacity: 1; visibility: visible; }
        .search-inner {
            max-width: 680px; margin: 100px auto 0;
            padding: 0 20px;
        }
        .search-field {
            display: flex; align-items: center; gap: 16px;
            border-bottom: 1px solid var(--border2);
            padding-bottom: 16px; margin-bottom: 24px;
        }
        .search-field i { color: var(--gold); font-size: 18px; }
        .search-input {
            flex: 1; background: none; border: none; outline: none;
            font-family: var(--serif); font-size: 28px; font-weight: 300;
            color: var(--text); line-height: 1;
        }
        .search-input::placeholder { color: var(--text3); }
        .search-close { background: none; border: none; color: var(--text3); font-size: 20px; cursor: pointer; transition: color 0.2s; }
        .search-close:hover { color: var(--gold); }
        .search-result {
            display: flex; gap: 14px; padding: 14px;
            background: var(--bg3); border: 1px solid var(--border);
            margin-bottom: 8px; cursor: pointer;
            transition: border-color 0.2s;
            border-radius: 1px;
        }
        .search-result:hover { border-color: var(--gold); }
        .search-result img { width: 56px; height: 56px; object-fit: cover; flex-shrink: 0; }
        .search-result-name { font-family: var(--serif); font-size: 15px; color: var(--text); }
        .search-result-price { font-family: var(--mono); font-size: 11px; color: var(--gold); margin-top: 2px; }

        /* ── VERIFY MODAL ── */
        #verifyModal {
            position: fixed; inset: 0; z-index: 200;
            background: rgba(0,0,0,0.8); backdrop-filter: blur(8px);
            display: flex; align-items: center; justify-content: center;
            padding: 20px;
            opacity: 0; visibility: hidden;
            transition: opacity 0.3s, visibility 0.3s;
        }
        #verifyModal.open { opacity: 1; visibility: visible; }
        .verify-box {
            background: var(--bg2); border: 1px solid var(--border);
            max-width: 520px; width: 100%; padding: 48px;
            border-radius: 2px;
            animation: modalIn 0.3s both;
        }
        .verify-icon-wrap {
            width: 64px; height: 64px; margin: 0 auto 24px;
            background: var(--gold-dim); border: 1px solid var(--gold);
            border-radius: 2px;
            display: flex; align-items: center; justify-content: center;
            font-size: 24px; color: var(--gold);
        }
        .verify-title { font-family: var(--serif); font-size: 32px; font-weight: 300; text-align: center; margin-bottom: 8px; }
        .verify-sub { font-family: var(--mono); font-size: 11px; color: var(--text3); text-align: center; margin-bottom: 36px; line-height: 1.8; }
        .verify-steps { display: flex; flex-direction: column; gap: 0; border: 1px solid var(--border); }
        .verify-step {
            display: flex; align-items: flex-start; gap: 16px;
            padding: 20px;
            border-bottom: 1px solid var(--border);
        }
        .verify-step:last-child { border-bottom: none; }
        .verify-step-icon {
            width: 40px; height: 40px; flex-shrink: 0;
            background: var(--bg3); border: 1px solid var(--border2);
            display: flex; align-items: center; justify-content: center;
            font-size: 15px; color: var(--gold);
        }
        .verify-step-title { font-size: 14px; font-weight: 600; color: var(--text); margin-bottom: 3px; }
        .verify-step-desc { font-family: var(--mono); font-size: 10px; color: var(--text3); line-height: 1.7; }

        /* ── TOAST ── */
        #toastContainer {
            position: fixed; bottom: 24px; right: 24px; z-index: 999;
            display: flex; flex-direction: column; gap: 8px;
        }
        .toast {
            display: flex; align-items: center; gap: 12px;
            padding: 14px 18px;
            background: var(--bg2); border: 1px solid var(--border2);
            border-radius: 2px; min-width: 280px;
            font-family: var(--mono); font-size: 11px;
            transform: translateX(40px); opacity: 0;
            transition: all 0.3s cubic-bezier(0.2,0,0,1);
            box-shadow: 0 8px 32px rgba(0,0,0,0.5);
        }
        .toast.show { transform: translateX(0); opacity: 1; }
        .toast-success { border-left: 2px solid var(--gold); }
        .toast-error { border-left: 2px solid var(--red); }
        .toast-icon-s { color: var(--gold); }
        .toast-icon-e { color: var(--red); }
        .toast-msg { color: var(--text2); }

        /* ── FAB ── */
        .fab {
            position: fixed; bottom: 28px; right: 28px; z-index: 50;
        }
        .fab-btn {
            width: 56px; height: 56px;
            background: var(--gold);
            border: none; border-radius: 2px;
            color: #000; font-size: 20px;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            box-shadow: 0 4px 20px rgba(201,168,76,0.4);
            transition: all 0.3s;
        }
        .fab-btn:hover { background: var(--gold-lt); transform: translateY(-2px); }

        /* ── BOTTOM NAV ── */
        #bottomNav {
            position: fixed; bottom: 0; left: 0; right: 0; z-index: 40;
            background: rgba(10,10,9,0.97);
            backdrop-filter: blur(24px);
            border-top: 1px solid var(--border);
            transform: translateY(100%);
            transition: transform 0.35s cubic-bezier(0.4,0,0.2,1);
            padding: 8px 0 20px;
        }
        #bottomNav.open { transform: translateY(0); }
        .bottom-nav-inner {
            max-width: 500px; margin: 0 auto;
            display: flex; justify-content: space-around;
            padding: 8px 20px 0;
        }
        .bottom-nav-item {
            display: flex; flex-direction: column; align-items: center; gap: 6px;
            cursor: pointer; background: none; border: none; color: var(--text3);
            font-family: var(--mono); font-size: 9px; letter-spacing: 0.1em; text-transform: uppercase;
            padding: 8px 12px; border-radius: 2px;
            transition: color 0.2s;
        }
        .bottom-nav-item:hover { color: var(--gold); }
        .bottom-nav-item-icon {
            width: 44px; height: 44px;
            background: var(--bg3); border: 1px solid var(--border2);
            border-radius: 2px;
            display: flex; align-items: center; justify-content: center;
            font-size: 17px;
            transition: all 0.2s;
        }
        .bottom-nav-item:hover .bottom-nav-item-icon {
            border-color: var(--gold); color: var(--gold);
            background: var(--gold-dim);
        }

        /* ── DISCOUNT PREVIEW ── */
        .discount-preview {
            display: none;
            margin-top: 10px;
            background: var(--gold-dim); border: 1px solid rgba(201,168,76,0.3);
            padding: 10px 14px; border-radius: 1px;
            font-family: var(--mono); font-size: 11px; color: var(--gold);
            align-items: center; gap: 8px;
        }
        .discount-preview.show { display: flex; }

        /* ── RESULT COUNT ── */
        #resultCount {
            font-family: var(--mono); font-size: 10px; letter-spacing: 0.1em;
            color: var(--text3);
            background: var(--bg3); border: 1px solid var(--border);
            padding: 6px 14px; border-radius: 1px;
        }

        /* ── SUCCESS FLASH ── */
        .profile-success {
            background: var(--gold-dim); border: 1px solid rgba(201,168,76,0.3);
            padding: 10px 14px; border-radius: 1px;
            font-family: var(--mono); font-size: 10px; color: var(--gold);
            margin-bottom: 16px;
        }
    </style>
</head>
<body>

<!-- TOAST -->
<div id="toastContainer"></div>

<!-- ── NAV ── -->
<nav>
    <div class="nav-inner">
        <button class="mobile-menu-btn" onclick="openMobileDrawer()">
            <i class="fa-solid fa-bars"></i>
        </button>

        <div class="nav-logo" onclick="window.scrollTo({top:0,behavior:'smooth'})">
            RE<span>LOOP</span>.
        </div>

        <ul class="nav-links">
            <li><a href="#collection">Shop All</a></li>
            <li><a href="#">Vintage</a></li>
            <li><a href="#footer">About</a></li>
        </ul>

        <div class="nav-actions">
            <button class="nav-btn" onclick="openSearch()" title="Search">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>

            <button class="nav-btn" onclick="openWishlist()" title="Wishlist">
                <i class="fa-regular fa-heart"></i>
                <span id="wishlistCount" class="badge">0</span>
            </button>

            <button class="nav-btn" onclick="openCart()" title="Cart">
                <i class="fa-solid fa-bag-shopping"></i>
                <span id="cartCount" class="badge">0</span>
            </button>

            <div class="nav-divider"></div>

            <div class="nav-user">
                <div class="nav-avatar" onclick="openProfile()">
                    <img id="navAvatar" src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&q=80&w=200" alt="avatar">
                </div>
                <div class="nav-user-info">
                    <span class="nav-user-name">{{ Auth::user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}" style="display:inline">
                        @csrf
                        <button type="submit" class="nav-user-logout">Sign out</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</nav>

<!-- MOBILE DRAWER -->
<div id="mobileDrawer" onclick="if(event.target===this)closeMobileDrawer()">
    <div class="mobile-drawer-head">
        <div class="nav-logo">RE<span>LOOP</span>.</div>
        <button onclick="closeMobileDrawer()" style="background:none;border:none;color:var(--text2);font-size:20px;cursor:pointer">
            <i class="fa-solid fa-times"></i>
        </button>
    </div>
    <div class="mobile-drawer-links">
        <a href="#collection" onclick="closeMobileDrawer()">Shop All</a>
        <a href="#" onclick="closeMobileDrawer()">Vintage</a>
        <a href="#" onclick="closeMobileDrawer()">Accessories</a>
        <a href="#footer" onclick="closeMobileDrawer()">About</a>
    </div>
</div>

<!-- ── HERO ── -->
<header class="hero">
    <div class="hero-bg" id="heroBg"></div>
    <div class="hero-gradient"></div>
    <div class="hero-content">
        <div class="hero-label">
            <span class="hero-label-dot"></span>
            Sustainable Fashion · Est. 2024
        </div>
        <h1 class="hero-title">
            Give Clothes<br>a <em>Second</em> Life
        </h1>
        <p class="hero-subtitle">
            Kurated pre-loved pieces yang tidak hanya membuatmu tampil berbeda, tapi juga menjaga bumi untuk generasi berikutnya.
        </p>
        <div class="hero-actions">
            <a href="#collection" class="btn-gold">
                Explore Collection <i class="fa-solid fa-arrow-right"></i>
            </a>
            <button class="btn-ghost" onclick="openVerify()">
                <i class="fa-solid fa-shield-halved"></i> Quality Check
            </button>
        </div>
    </div>
    <div class="hero-stats">
        <div>
            <div class="hero-stat-num">2.4k+</div>
            <div class="hero-stat-label">Items Curated</div>
        </div>
    </div>
</header>

<!-- TICKER -->
<div class="ticker">
    <div class="ticker-track" id="tickerTrack">
        <span class="ticker-item">New Arrivals Every Week <span class="ticker-sep">✦</span></span>
        <span class="ticker-item">Quality Verified <span class="ticker-sep">✦</span></span>
        <span class="ticker-item">7-Day Returns <span class="ticker-sep">✦</span></span>
        <span class="ticker-item">Eco-Friendly Packaging <span class="ticker-sep">✦</span></span>
        <span class="ticker-item">Free Shipping >300k <span class="ticker-sep">✦</span></span>
        <span class="ticker-item">Authentic Items Only <span class="ticker-sep">✦</span></span>
        <span class="ticker-item">New Arrivals Every Week <span class="ticker-sep">✦</span></span>
        <span class="ticker-item">Quality Verified <span class="ticker-sep">✦</span></span>
        <span class="ticker-item">7-Day Returns <span class="ticker-sep">✦</span></span>
        <span class="ticker-item">Eco-Friendly Packaging <span class="ticker-sep">✦</span></span>
        <span class="ticker-item">Free Shipping >300k <span class="ticker-sep">✦</span></span>
        <span class="ticker-item">Authentic Items Only <span class="ticker-sep">✦</span></span>
    </div>
</div>

<!-- FILTER BAR -->
<div class="filter-bar">
    <div class="filter-inner">
        <select class="filter-select" onchange="updateFilters('category',this.value)">
            <option value="all">All Categories</option>
            <option value="tops">Tops</option>
            <option value="bottoms">Bottoms</option>
            <option value="outerwear">Outerwear</option>
        </select>
        <select class="filter-select" onchange="updateFilters('size',this.value)">
            <option value="all">All Sizes</option>
            <option>S</option><option>M</option><option>L</option><option>XL</option>
        </select>
        <select class="filter-select" onchange="updateFilters('condition',this.value)">
            <option value="all">All Condition</option>
            <option value="like-new">Like New</option>
            <option value="excellent">Excellent</option>
            <option value="good">Good</option>
        </select>
        <div class="price-range">
            <span class="price-range-prefix">Rp</span>
            <input id="minPrice" type="number" placeholder="Min" onkeyup="debounceFilter()">
            <span class="price-range-sep">—</span>
            <input id="maxPrice" type="number" placeholder="Max" onkeyup="debounceFilter()">
        </div>
        <div class="filter-spacer"></div>
        <select class="filter-select" onchange="sortProducts(this.value)">
            <option value="newest">Newest</option>
            <option value="price-low">Price ↑</option>
            <option value="price-high">Price ↓</option>
        </select>
    </div>
</div>

<!-- CATEGORIES -->
<section class="categories">
    <div class="section-head">
        <h2 class="section-title">Shop by <em>Category</em></h2>
        <a href="#collection" onclick="resetFilters()" class="section-link">View All <i class="fa-solid fa-arrow-right"></i></a>
    </div>
    <div class="cat-grid">
    <!-- Denim -->
    <div class="cat-card" onclick="filterByCategory('denim')">
        <img src="https://images.unsplash.com/photo-1523381210434-271e8be1f52b?auto=format&fit=crop&q=80&w=1000" alt="Denim">
        <div class="cat-card-content">
            <div class="cat-card-num">01 — Denim</div>
            <div class="cat-card-title">Denim<br>Series</div>
            <div class="cat-card-sub">24 items available</div>
        </div>
    </div>

    <!-- Outerwear -->
    <div class="cat-card" onclick="filterByCategory('outerwear')">
        <img src="https://images.unsplash.com/photo-1591047139829-d91aecb6caea?auto=format&fit=crop&q=80&w=1000" alt="Outerwear">
        <div class="cat-card-content">
            <div class="cat-card-num">02 — Jackets</div>
            <div class="cat-card-title">Outerwear</div>
            <div class="cat-card-sub">18 items available</div>
        </div>
    </div>

    <!-- Rare Finds -->
    <div class="cat-card" onclick="filterByCategory('special')">
        <img src="https://images.unsplash.com/photo-1552346154-21d32810aba3?auto=format&fit=crop&q=80&w=1000" alt="Rare">
        <div class="cat-card-content">
            <div class="cat-card-num">03 — Special</div>
            <div class="cat-card-title">Rare Finds</div>
            <div class="cat-card-sub">12 items available</div>
        </div>
    </div>

    <!-- Vintage Tees -->
    <div class="cat-card" onclick="filterByCategory('tops')">
        <img src="https://images.unsplash.com/photo-1516762689617-e1cffcef479d?auto=format&fit=crop&q=80&w=1000" alt="Tops">
        <div class="cat-card-content">
            <div class="cat-card-num">04 — Tops</div>
            <div class="cat-card-title">Vintage Tees</div>
            <div class="cat-card-sub">31 items available</div>
        </div>
    </div>

    <!-- Bottoms -->
    <div class="cat-card" onclick="filterByCategory('bottoms')">
        <img src="https://images.unsplash.com/photo-1473966968600-fa801b869a1a?auto=format&fit=crop&q=80&w=1000" alt="Bottoms">
        <div class="cat-card-content">
            <div class="cat-card-num">05 — Bottoms</div>
            <div class="cat-card-title">Trousers</div>
            <div class="cat-card-sub">15 items available</div>
        </div>
    </div>
</div>
</section>

<!-- PRODUCTS -->
<section id="collection">
    <div style="display:flex;align-items:flex-end;justify-content:space-between;margin-bottom:40px;gap:16px;flex-wrap:wrap;">
        <div>
            <h2 class="section-title">New <em>Arrivals</em></h2>
            <p style="font-family:var(--mono);font-size:10px;color:var(--text3);margin-top:6px;letter-spacing:0.1em;">Updated every week at 19:00 WIB</p>
        </div>
        <div id="resultCount">Showing products</div>
    </div>
    <div id="productsGrid" class="products-grid"></div>
    <div id="emptyState">
        <div class="empty-icon"><i class="fa-regular fa-face-meh"></i></div>
        <div class="empty-title">No items found</div>
        <p style="font-family:var(--mono);font-size:11px;color:var(--text3)">Try adjusting your filters</p>
        <button class="empty-reset" onclick="resetFilters()">Reset Filters</button>
    </div>
</section>

<!-- TRUST -->
<div class="trust-strip">
    <div class="trust-grid">
        <div class="trust-item">
            <div class="trust-icon"><i class="fa-solid fa-shield-halved"></i></div>
            <div class="trust-title">Quality Checked</div>
            <div class="trust-desc">Every item is inspected by our in-house quality team before listing</div>
        </div>
        <div class="trust-item">
            <div class="trust-icon"><i class="fa-solid fa-rotate-left"></i></div>
            <div class="trust-title">7-Day Returns</div>
            <div class="trust-desc">Not satisfied? Full refund within 7 days, no questions asked</div>
        </div>
        <div class="trust-item">
            <div class="trust-icon"><i class="fa-solid fa-truck-fast"></i></div>
            <div class="trust-title">Fast Shipping</div>
            <div class="trust-desc">Same-day dispatch on orders placed before 2PM across Indonesia</div>
        </div>
        <div class="trust-item">
            <div class="trust-icon"><i class="fa-solid fa-leaf"></i></div>
            <div class="trust-title">Eco-Friendly</div>
            <div class="trust-desc">Zero plastic packaging, 100% recycled materials in every shipment</div>
        </div>
    </div>
</div>

<!-- FOOTER -->
<footer id="footer">
    <div class="footer-inner">
        <div class="footer-top">
            <div class="footer-brand">
                <div class="footer-logo">RE<span>LOOP</span>.</div>
                <p class="footer-desc">Kurated pre-loved fashion for a more sustainable lifestyle. Every purchase extends the life of a garment and reduces textile waste.</p>
            </div>
            <div>
                <div class="footer-col-title">Shop</div>
                <ul class="footer-col-links">
                    <li><a href="#">Men's</a></li>
                    <li><a href="#">Women's</a></li>
                    <li><a href="#">New Arrivals</a></li>
                    <li><a href="#">Vintage</a></li>
                </ul>
            </div>
            <div>
                <div class="footer-col-title">Support</div>
                <ul class="footer-col-links">
                    <li><a href="#">Shipping Policy</a></li>
                    <li><a href="#">Returns</a></li>
                    <li><a href="#">Authenticity</a></li>
                    <li><a href="#">Contact</a></li>
                </ul>
            </div>
            <div>
                <div class="footer-col-title">Stay in the Loop</div>
                <p style="font-family:var(--mono);font-size:10px;color:var(--text3);line-height:1.8;margin-bottom:14px;">Get notified about new drops before everyone else.</p>
                <div class="footer-email-wrap">
                    <input type="email" placeholder="your@email.com" class="footer-email-input">
                    <button class="footer-email-btn">Join</button>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <span class="footer-copy">© 2024 Reloop Thrift Store. All rights reserved.</span>
            <span class="footer-copy">Made with care for the planet 🌿</span>
        </div>
    </div>
</footer>

<!-- ── BACKDROPS ── -->
<div id="backdropCart" class="backdrop" onclick="closeCart()"></div>
<div id="backdropWl" class="backdrop" onclick="closeWishlist()"></div>
<div id="backdropProfile" class="backdrop" onclick="closeProfile()"></div>
<div id="backdropSell" class="backdrop" onclick="closeSell()"></div>
<div id="backdropChat" class="backdrop" onclick="closeChat()"></div>

<!-- ── CART SIDEBAR ── -->
<div id="cartSidebar" class="sidebar">
    <div class="sidebar-head">
        <span class="sidebar-title">Your Cart</span>
        <button class="sidebar-close" onclick="closeCart()"><i class="fa-solid fa-times"></i></button>
    </div>
    <div class="sidebar-body" id="cartItems"></div>
    <div class="sidebar-foot">
        <div class="cart-total-row" style="margin-bottom:20px;">
            <span class="cart-total-label">Total</span>
            <span class="cart-total-val" id="cartTotal">Rp 0</span>
        </div>
        <button class="btn-gold" style="width:100%;justify-content:center;" onclick="checkout()">
            Checkout <i class="fa-solid fa-arrow-right"></i>
        </button>
    </div>
</div>

<!-- ── WISHLIST SIDEBAR ── -->
<div id="wishlistSidebar" class="sidebar">
    <div class="sidebar-head">
        <span class="sidebar-title">Wishlist</span>
        <button class="sidebar-close" onclick="closeWishlist()"><i class="fa-solid fa-times"></i></button>
    </div>
    <div class="sidebar-body" id="wishlistItems"></div>
</div>

<!-- ── PROFILE PANEL ── -->
<div id="profilePanel">
    <div class="profile-cover">
        <div class="profile-cover-pattern"></div>
        <div class="profile-cover-btns">
            <button onclick="closeProfile()" style="background:rgba(0,0,0,0.4);border:1px solid rgba(255,255,255,0.1);color:#fff;width:36px;height:36px;border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:14px;"><i class="fa-solid fa-times"></i></button>
        </div>
        <div class="profile-avatar-wrap">
            <div class="profile-avatar">
                <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&q=80&w=200" alt="avatar">
            </div>
        </div>
    </div>
    <div class="profile-body">
        <div class="profile-name">{{ Auth::user()->name }}</div>
        <div class="profile-handle">@<?php echo strtolower(str_replace(' ', '_', Auth::user()->name)); ?></div>
        <div class="profile-bio">{{ Auth::user()->bio ?? 'Fashion enthusiast & thrift lover ✨' }}</div>

        <div class="profile-stats">
            <div class="profile-stat">
                <div class="profile-stat-num">{{ $products->count() }}</div>
                <div class="profile-stat-label">Listed</div>
            </div>
            <div class="profile-stat">
                <div class="profile-stat-num">0</div>
                <div class="profile-stat-label">Sold</div>
            </div>
            <div class="profile-stat">
                <div class="profile-stat-num">5.0</div>
                <div class="profile-stat-label">Rating</div>
            </div>
        </div>

        <div class="profile-menu">
            <button class="profile-menu-item" onclick="openSell();closeProfile()">
                <div class="profile-menu-icon" style="background:var(--gold-dim);color:var(--gold)"><i class="fa-solid fa-tag"></i></div>
                <div>
                    <div class="profile-menu-item-title">Jual Barang</div>
                    <div class="profile-menu-item-sub">Tambah item baru untuk dijual</div>
                </div>
                <i class="fa-solid fa-chevron-right profile-menu-arrow"></i>
            </button>
            <button class="profile-menu-item" onclick="openMyListings()">
    <div class="profile-menu-icon" style="background:rgba(234,179,8,0.15);color:#eab308">
        <i class="fa-solid fa-boxes-stacked"></i>
    </div>
    <div>
        <div class="profile-menu-item-title">Barang Saya</div>
        <div class="profile-menu-item-sub">Edit atau hapus barang yang dijual</div>
    </div>
    <i class="fa-solid fa-chevron-right profile-menu-arrow"></i>
</button>
           <a href="{{ route('seller.orders') }}" class="profile-menu-item">
    <div class="profile-menu-icon" style="background:rgba(99,179,237,0.15);color:#63b3ed">
        <i class="fa-solid fa-box"></i>
    </div>
    <div>
        <div class="profile-menu-item-title">Pesanan Saya</div>
        <div class="profile-menu-item-sub">Lihat pesanan dari pembeli</div>
    </div>
    <i class="fa-solid fa-chevron-right profile-menu-arrow"></i>
</a>
            <button class="profile-menu-item">
                <div class="profile-menu-icon" style="background:rgba(167,139,250,0.15);color:#a78bfa"><i class="fa-solid fa-credit-card"></i></div>
                <div>
                    <div class="profile-menu-item-title">Pembayaran</div>
                    <div class="profile-menu-item-sub">Rekening dan metode bayar</div>
                </div>
                <i class="fa-solid fa-chevron-right profile-menu-arrow"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('profile.update') }}" class="profile-form-section">
            @csrf
            @if(session('profile_success'))
                <div class="profile-success"><i class="fa-solid fa-check"></i> {{ session('profile_success') }}</div>
            @endif
            <div class="profile-form-title">Edit Profile</div>
            <div class="form-group">
                <label class="form-label">Name</label>
                <input name="name" type="text" value="{{ Auth::user()->name }}" class="form-input">
            </div>
            <div class="form-group">
                <label class="form-label">Bio</label>
                <textarea name="bio" rows="3" maxlength="160" class="form-input form-textarea">{{ Auth::user()->bio }}</textarea>
            </div>
            <button type="submit" class="btn-save">Save Changes</button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-logout">
                <i class="fa-solid fa-right-from-bracket"></i> Sign Out
            </button>
        </form>
    </div>
</div>

<!-- ── CHAT PANEL ── -->
{{-- ══════════════════════════════════════════════════════════════════
     RELOOP CHAT SYSTEM
     1. Paste this entire block just before </body> in home.blade.php
     2. Also add the "Ask Seller" button snippet inside your product
        detail modal (see STEP 2 comment below)
     ══════════════════════════════════════════════════════════════════ --}}

{{-- ── STEP 2: Inside your product detail modal, find the buttons area
     (where Add to Cart / Wishlist buttons are) and add this button:

    <button onclick="askSeller(currentProduct)" class="btn-ask-seller">
        <i class="fa-solid fa-comment-dots"></i> Chat Seller
    </button>

     Style it however fits your modal layout.
── --}}

<style>
/* ── Chat Panel ── */
.rl-msg-panel {
    position: fixed; top: 0; right: 0; bottom: 0;
    width: 420px; z-index: 90;
    background: var(--bg2);
    border-left: 1px solid var(--border);
    display: flex; flex-direction: column;
    transform: translateX(100%);
    transition: transform 0.35s cubic-bezier(0.2,0,0,1);
    box-shadow: -8px 0 40px rgba(0,0,0,0.5);
}
.rl-msg-panel.open { transform: translateX(0); }
@media (max-width: 480px) {
    .rl-msg-panel { width: 100%; }
}

/* ── Chat Panel Header ── */
.rl-msg-head {
    display: flex; align-items: center; gap: 12px;
    padding: 18px 20px;
    border-bottom: 1px solid var(--border);
    background: var(--bg3); flex-shrink: 0;
}
.rl-msg-head-icon {
    width: 36px; height: 36px;
    background: var(--gold-dim);
    border: 1px solid rgba(201,168,76,0.3);
    display: flex; align-items: center; justify-content: center;
    color: var(--gold); font-size: 14px; flex-shrink: 0;
}
.rl-msg-head-title {
    font-family: var(--serif); font-size: 16px;
    font-weight: 600; color: var(--text);
}
.rl-msg-head-sub {
    font-family: var(--mono); font-size: 9px;
    letter-spacing: 0.15em; text-transform: uppercase;
    color: var(--text3); margin-top: 2px;
}
.rl-msg-head-actions { margin-left: auto; display: flex; gap: 4px; }
.rl-msg-head-btn {
    width: 30px; height: 30px;
    background: none; border: 1px solid transparent;
    color: var(--text3); cursor: pointer; font-size: 12px;
    display: flex; align-items: center; justify-content: center;
    border-radius: 1px; transition: all 0.2s;
}
.rl-msg-head-btn:hover { color: var(--gold); border-color: var(--border2); }

/* ── View: Contacts List ── */
.rl-contacts-view, .rl-convo-view {
    flex: 1; display: flex; flex-direction: column;
    overflow: hidden;
}
.rl-contacts-search {
    padding: 12px 16px;
    border-bottom: 1px solid var(--border);
    flex-shrink: 0;
}
.rl-contacts-search input {
    width: 100%;
    background: var(--bg3); border: 1px solid var(--border2);
    color: var(--text); font-family: var(--mono); font-size: 11px;
    padding: 8px 12px; border-radius: 1px; outline: none;
    transition: border-color 0.2s;
}
.rl-contacts-search input:focus { border-color: var(--gold); }
.rl-contacts-list { flex: 1; overflow-y: auto; }
.rl-contacts-list::-webkit-scrollbar { width: 3px; }
.rl-contacts-list::-webkit-scrollbar-thumb { background: var(--border2); }

.rl-contact-item {
    display: flex; align-items: center; gap: 12px;
    padding: 14px 18px; cursor: pointer;
    border-bottom: 1px solid var(--border);
    transition: background 0.15s;
}
.rl-contact-item:hover { background: var(--bg3); }
.rl-contact-item.active { background: var(--gold-dim); border-left: 2px solid var(--gold); }
.rl-contact-avatar {
    width: 40px; height: 40px; flex-shrink: 0;
    background: var(--bg3); border: 1px solid var(--border2);
    display: flex; align-items: center; justify-content: center;
    font-family: var(--serif); font-size: 16px; color: var(--gold);
    position: relative; border-radius: 1px;
}
.rl-contact-unread {
    position: absolute; top: -4px; right: -4px;
    width: 16px; height: 16px; border-radius: 50%;
    background: var(--gold); color: #000;
    font-family: var(--mono); font-size: 8px; font-weight: 700;
    display: flex; align-items: center; justify-content: center;
    border: 2px solid var(--bg2);
}
.rl-contact-info { flex: 1; min-width: 0; }
.rl-contact-name {
    font-family: var(--mono); font-size: 12px; font-weight: 600;
    color: var(--text); white-space: nowrap;
    overflow: hidden; text-overflow: ellipsis;
}
.rl-contact-last {
    font-family: var(--mono); font-size: 10px; color: var(--text3);
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    margin-top: 2px;
}
.rl-contact-time {
    font-family: var(--mono); font-size: 9px; color: var(--text3);
    flex-shrink: 0;
}
.rl-contacts-empty {
    padding: 48px 24px; text-align: center;
    font-family: var(--mono); font-size: 11px; color: var(--text3);
    line-height: 1.8;
}

/* ── Conversation View ── */
.rl-convo-topbar {
    display: flex; align-items: center; gap: 10px;
    padding: 12px 16px;
    border-bottom: 1px solid var(--border);
    background: var(--bg3); flex-shrink: 0;
}
.rl-convo-back {
    width: 28px; height: 28px;
    background: none; border: 1px solid var(--border2);
    color: var(--text3); cursor: pointer; font-size: 11px;
    display: flex; align-items: center; justify-content: center;
    border-radius: 1px; transition: all 0.2s; flex-shrink: 0;
}
.rl-convo-back:hover { color: var(--gold); border-color: var(--gold); }
.rl-convo-avatar {
    width: 32px; height: 32px; flex-shrink: 0;
    background: var(--gold-dim); border: 1px solid rgba(201,168,76,0.3);
    display: flex; align-items: center; justify-content: center;
    font-family: var(--serif); font-size: 14px; color: var(--gold);
    border-radius: 1px;
}
.rl-convo-name {
    font-family: var(--mono); font-size: 12px;
    font-weight: 600; color: var(--text);
}
.rl-convo-status {
    font-family: var(--mono); font-size: 9px; color: var(--text3);
    margin-top: 1px;
}

/* Product context card (shown when opened from product page) */
.rl-product-context {
    display: flex; align-items: center; gap: 10px;
    padding: 10px 16px;
    background: var(--gold-dim);
    border-bottom: 2px solid var(--gold);
    flex-shrink: 0;
}
.rl-product-context-img {
    width: 36px; height: 36px; flex-shrink: 0;
    object-fit: cover; border-radius: 1px;
    border: 1px solid rgba(201,168,76,0.3);
}
.rl-product-context-img-placeholder {
    width: 36px; height: 36px; flex-shrink: 0;
    background: var(--bg2); border: 1px solid var(--border2);
    display: flex; align-items: center; justify-content: center;
    color: var(--text3); font-size: 14px; border-radius: 1px;
}
.rl-product-context-info { flex: 1; min-width: 0; }
.rl-product-context-label {
    font-family: var(--mono); font-size: 8px;
    letter-spacing: 0.2em; text-transform: uppercase;
    color: var(--gold); margin-bottom: 2px;
}
.rl-product-context-title {
    font-family: var(--mono); font-size: 11px; color: var(--text);
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.rl-product-context-price {
    font-family: var(--mono); font-size: 11px;
    color: var(--gold); font-weight: 600; flex-shrink: 0;
}
.rl-product-context-close {
    background: none; border: none; color: var(--text3);
    cursor: pointer; font-size: 11px; padding: 2px;
    transition: color 0.2s; flex-shrink: 0;
}
.rl-product-context-close:hover { color: var(--gold); }

/* Messages area */
.rl-convo-messages {
    flex: 1; overflow-y: auto;
    padding: 16px; display: flex;
    flex-direction: column; gap: 8px;
}
.rl-convo-messages::-webkit-scrollbar { width: 3px; }
.rl-convo-messages::-webkit-scrollbar-thumb { background: var(--border2); }

/* Date separator */
.rl-date-sep {
    text-align: center;
    font-family: var(--mono); font-size: 9px;
    letter-spacing: 0.15em; text-transform: uppercase;
    color: var(--text3); padding: 8px 0;
    display: flex; align-items: center; gap: 10px;
}
.rl-date-sep::before, .rl-date-sep::after {
    content: ''; flex: 1; height: 1px; background: var(--border);
}

/* Message bubble */
.rl-msg-row { display: flex; gap: 8px; }
.rl-msg-row.mine { flex-direction: row-reverse; }
.rl-msg-bubble-avatar {
    width: 24px; height: 24px; flex-shrink: 0;
    background: var(--bg3); border: 1px solid var(--border2);
    display: flex; align-items: center; justify-content: center;
    font-family: var(--serif); font-size: 10px; color: var(--gold);
    border-radius: 1px; align-self: flex-end;
}
.rl-msg-bubble-wrap { max-width: 78%; display: flex; flex-direction: column; }
.rl-msg-row.mine .rl-msg-bubble-wrap { align-items: flex-end; }

/* Product snippet inside bubble */
.rl-msg-product-snippet {
    display: flex; align-items: center; gap: 8px;
    padding: 8px 10px; margin-bottom: 4px;
    background: var(--bg); border: 1px solid var(--border2);
    border-radius: 1px; cursor: pointer;
    transition: border-color 0.2s; max-width: 100%;
}
.rl-msg-product-snippet:hover { border-color: var(--gold); }
.rl-msg-product-snippet img {
    width: 28px; height: 28px; flex-shrink: 0;
    object-fit: cover; border-radius: 1px;
}
.rl-msg-product-snippet-info { flex: 1; min-width: 0; }
.rl-msg-product-snippet-title {
    font-family: var(--mono); font-size: 9px; color: var(--text2);
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.rl-msg-product-snippet-price {
    font-family: var(--mono); font-size: 9px; color: var(--gold);
}

.rl-msg-bubble {
    padding: 9px 13px;
    font-family: var(--mono); font-size: 12px; line-height: 1.6;
    border-radius: 1px;
    animation: rlMsgIn 0.25s ease both;
}
@keyframes rlMsgIn {
    from { opacity: 0; transform: translateY(6px); }
    to   { opacity: 1; transform: translateY(0); }
}
.rl-msg-bubble.theirs {
    background: var(--bg3); color: var(--text2);
    border: 1px solid var(--border); border-bottom-left-radius: 0;
}
.rl-msg-bubble.mine {
    background: var(--gold); color: #000;
    border-bottom-right-radius: 0; font-weight: 500;
}
.rl-msg-meta {
    font-family: var(--mono); font-size: 9px; color: var(--text3);
    margin-top: 3px; display: flex; align-items: center; gap: 4px;
}
.rl-msg-row.mine .rl-msg-meta { justify-content: flex-end; }
.rl-read-tick { color: var(--gold); }

/* Loading skeleton */
.rl-msg-skeleton {
    display: flex; flex-direction: column; gap: 10px; padding: 16px;
}
.rl-skeleton-row {
    display: flex; gap: 8px; align-items: flex-end;
}
.rl-skeleton-row.right { flex-direction: row-reverse; }
.rl-skel-avatar {
    width: 24px; height: 24px; flex-shrink: 0;
    background: var(--border); border-radius: 1px;
    animation: rlSkel 1.4s ease infinite;
}
.rl-skel-bubble {
    height: 36px; border-radius: 1px;
    background: var(--border);
    animation: rlSkel 1.4s ease infinite;
}
@keyframes rlSkel {
    0%,100% { opacity: 0.4; } 50% { opacity: 0.8; }
}

/* Input area */
.rl-convo-input-area {
    padding: 12px 16px;
    border-top: 1px solid var(--border);
    background: var(--bg2); flex-shrink: 0;
}
.rl-convo-input-row { display: flex; gap: 8px; align-items: flex-end; }
.rl-convo-input {
    flex: 1;
    background: var(--bg3); border: 1px solid var(--border2);
    color: var(--text); font-family: var(--mono); font-size: 12px;
    padding: 10px 12px; border-radius: 1px; outline: none;
    resize: none; max-height: 80px; line-height: 1.5;
    transition: border-color 0.2s;
}
.rl-convo-input::placeholder { color: var(--text3); }
.rl-convo-input:focus { border-color: var(--gold); }
.rl-convo-send {
    width: 38px; height: 38px; flex-shrink: 0;
    background: var(--gold); color: #000; border: none;
    border-radius: 1px; cursor: pointer; font-size: 13px;
    display: flex; align-items: center; justify-content: center;
    transition: all 0.2s;
}
.rl-convo-send:hover { background: var(--gold-lt); }
.rl-convo-send:disabled { background: var(--bg3); color: var(--text3); cursor: not-allowed; }

/* Ask Seller button (for product modal) */
.btn-ask-seller {
    display: flex; align-items: center; gap: 8px;
    padding: 11px 20px;
    background: transparent;
    border: 1px solid var(--border2);
    color: var(--text2);
    font-family: var(--mono); font-size: 11px;
    letter-spacing: 0.1em; text-transform: uppercase;
    cursor: pointer; border-radius: 1px; transition: all 0.2s;
    width: 100%; justify-content: center; margin-top: 8px;
}
.btn-ask-seller:hover {
    border-color: var(--gold); color: var(--gold);
    background: var(--gold-dim);
}
.btn-ask-seller i { font-size: 13px; }
</style>

{{-- ── Chat Panel HTML ── --}}
<div id="chatPanel" class="rl-msg-panel">

    {{-- Header --}}
    <div class="rl-msg-head">
        <div class="rl-msg-head-icon" id="rlMsgHeadIcon">
            <i class="fa-solid fa-comments"></i>
        </div>
        <div>
            <div class="rl-msg-head-title" id="rlMsgHeadTitle">Messages</div>
            <div class="rl-msg-head-sub" id="rlMsgHeadSub">Your conversations</div>
        </div>
        <div class="rl-msg-head-actions">
            <button class="rl-msg-head-btn" onclick="closeMsgPanel()" title="Close">
                <i class="fa-solid fa-times"></i>
            </button>
        </div>
    </div>

    {{-- Contacts View --}}
    <div class="rl-contacts-view" id="rlContactsView">
        <div class="rl-contacts-search">
            <input type="text" id="rlContactSearch" placeholder="Search conversations..."
                oninput="filterContacts(this.value)">
        </div>
        <div class="rl-contacts-list" id="rlContactsList">
            <div class="rl-contacts-empty">Loading conversations...</div>
        </div>
    </div>

    {{-- Conversation View (hidden initially) --}}
    <div class="rl-convo-view" id="rlConvoView" style="display:none;">

        {{-- Top bar --}}
        <div class="rl-convo-topbar">
            <button class="rl-convo-back" onclick="showContacts()">
                <i class="fa-solid fa-arrow-left"></i>
            </button>
            <div class="rl-convo-avatar" id="rlConvoAvatar">?</div>
            <div>
                <div class="rl-convo-name" id="rlConvoName">—</div>
                <div class="rl-convo-status" id="rlConvoStatus">Online</div>
            </div>
        </div>

        {{-- Product context banner (shown when opened from product) --}}
        <div id="rlProductContext" style="display:none;" class="rl-product-context">
            <div id="rlProductContextImg"></div>
            <div class="rl-product-context-info">
                <div class="rl-product-context-label">Asking about</div>
                <div class="rl-product-context-title" id="rlProductContextTitle">—</div>
            </div>
            <div class="rl-product-context-price" id="rlProductContextPrice">—</div>
            <button class="rl-product-context-close" onclick="clearProductContext()">
                <i class="fa-solid fa-times"></i>
            </button>
        </div>

        {{-- Messages --}}
        <div class="rl-convo-messages" id="rlConvoMessages">
            <div class="rl-msg-skeleton">
                <div class="rl-skeleton-row"><div class="rl-skel-avatar"></div><div class="rl-skel-bubble" style="width:55%"></div></div>
                <div class="rl-skeleton-row right"><div class="rl-skel-avatar"></div><div class="rl-skel-bubble" style="width:40%"></div></div>
                <div class="rl-skeleton-row"><div class="rl-skel-avatar"></div><div class="rl-skel-bubble" style="width:65%"></div></div>
            </div>
        </div>

        {{-- Input --}}
        <div class="rl-convo-input-area">
            <div class="rl-convo-input-row">
                <textarea id="rlConvoInput" class="rl-convo-input" rows="1"
                    placeholder="Type a message..."
                    onkeydown="if(event.key==='Enter'&&!event.shiftKey){event.preventDefault();sendMsg()}"
                    oninput="this.style.height='auto';this.style.height=Math.min(this.scrollHeight,80)+'px'"></textarea>
                <button class="rl-convo-send" id="rlConvoSendBtn" onclick="sendMsg()">
                    <i class="fa-solid fa-paper-plane"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
/* ══════════════════════════════════════════════════
   RELOOP CHAT SYSTEM
   ══════════════════════════════════════════════════ */
const RL_AUTH_ID  = {{ Auth::id() }};
const RL_AUTH_NAME = @json(auth()->user()->name ?? 'User');

let rlMsgOpen        = false;
let rlCurrentContact = null; // { id, name }
let rlCurrentProduct = null; // { id, title, price, image } or null
let rlAllContacts    = [];
let rlEchoChannel    = null;

/* ── Panel open/close ── */
function openMsgPanel() {
    rlMsgOpen = true;
    openSidebar('chatPanel', 'backdropChat');
    loadContacts();
    subscribeReverb(); // tambah ini
}

function closeMsgPanel() {
    rlMsgOpen = false;
    closeSidebar('chatPanel', 'backdropChat');
}

function filterByCategory(category) {
    // Reset other filters
    state.filters.category = category;
    state.filters.size = 'all';
    state.filters.condition = 'all';
    
    // Scroll smoothly to product section
    document.getElementById('collection').scrollIntoView({ behavior: 'smooth' });
    
    // Re-render products
    renderProducts();
    
    // Optional: Highlight active filter
    showToast(`Menampilkan kategori: ${category.charAt(0).toUpperCase() + category.slice(1)}`, 'success');
}

/* ── Ask Seller (called from product modal) ── */
function askSeller(product) {
    closeProductModal();
    if (!product || !product.user_id) {
        showToast('Seller info tidak tersedia', 'error');
        return;
    }
    if (product.user_id === RL_AUTH_ID) {
        showToast('Ini adalah produk kamu sendiri', 'error');
        return;
    }

    rlCurrentProduct = {
        id:    product.id,
        title: product.title || product.name,
        price: product.price,
        image: product.image,
    };

    // Open panel, then open conversation with seller
    openMsgPanel();
    setTimeout(() => {
        openConversation(
            { id: product.user_id, name: product.seller_name || 'Seller' },
            true
        );
    }, 200);
}

/* ── Load contacts list ── */
async function loadContacts() {
    try {
        const res  = await fetch('/messages/contacts');
        const data = await res.json();
        rlAllContacts = data;
        renderContacts(data);
    } catch (e) {
        document.getElementById('rlContactsList').innerHTML =
            '<div class="rl-contacts-empty">Gagal memuat percakapan.</div>';
    }
}

function renderContacts(contacts) {
    const list = document.getElementById('rlContactsList');
    if (!contacts.length) {
        list.innerHTML = `<div class="rl-contacts-empty">
            Belum ada percakapan.<br>
            <span style="color:var(--gold)">Klik Chat Seller</span> di halaman produk untuk memulai.
        </div>`;
        return;
    }

    list.innerHTML = contacts.map(c => `
        <div class="rl-contact-item" id="rl-contact-${c.id}" onclick="openConversation({id:${c.id}, name:'${escHtml(c.name)}'})">
            <div class="rl-contact-avatar">
                ${c.name.charAt(0).toUpperCase()}
                ${c.unread > 0 ? `<span class="rl-contact-unread">${c.unread > 9 ? '9+' : c.unread}</span>` : ''}
            </div>
            <div class="rl-contact-info">
                <div class="rl-contact-name">${escHtml(c.name)}</div>
                <div class="rl-contact-last">${escHtml(c.last_message || 'No messages yet')}</div>
            </div>
            <div class="rl-contact-time">${c.last_time || ''}</div>
        </div>`).join('');
}

function filterContacts(query) {
    const filtered = rlAllContacts.filter(c =>
        c.name.toLowerCase().includes(query.toLowerCase())
    );
    renderContacts(filtered);
}

/* ── Open Conversation ── */
async function openConversation(contact, fromProduct = false) {
    rlCurrentContact = contact;

    // Switch views
    document.getElementById('rlContactsView').style.display = 'none';
    document.getElementById('rlConvoView').style.display    = 'flex';

    // Update header
    document.getElementById('rlConvoName').textContent    = contact.name;
    document.getElementById('rlConvoAvatar').textContent  = contact.name.charAt(0).toUpperCase();
    document.getElementById('rlMsgHeadTitle').textContent = contact.name;
    document.getElementById('rlMsgHeadSub').textContent   = 'Conversation';

    // Show product context if opened from product page
    if (fromProduct && rlCurrentProduct) {
        showProductContext(rlCurrentProduct);
    }

    // Load messages
    await loadMessages(contact.id);

    // Subscribe to Reverb
    subscribeReverb();

    // Focus input
    setTimeout(() => document.getElementById('rlConvoInput').focus(), 200);
}

/* ── Product Context Banner ── */
function showProductContext(product) {
    const ctx = document.getElementById('rlProductContext');
    document.getElementById('rlProductContextTitle').textContent =
        product.title.length > 35 ? product.title.substring(0, 35) + '...' : product.title;
    document.getElementById('rlProductContextPrice').textContent =
        'Rp ' + parseInt(product.price).toLocaleString('id-ID');

    const imgEl = document.getElementById('rlProductContextImg');
    imgEl.innerHTML = product.image
        ? `<img src="${product.image}" class="rl-product-context-img" alt="${escHtml(product.title)}">`
        : `<div class="rl-product-context-img-placeholder"><i class="fa-solid fa-shirt"></i></div>`;

    ctx.style.display = 'flex';

    // Pre-fill input with product question
    const input = document.getElementById('rlConvoInput');
    if (!input.value) {
        input.value = `Halo, apakah "${product.title}" masih tersedia?`;
        input.style.height = 'auto';
        input.style.height = Math.min(input.scrollHeight, 80) + 'px';
    }
}

function clearProductContext() {
    rlCurrentProduct = null;
    document.getElementById('rlProductContext').style.display = 'none';
    document.getElementById('rlConvoInput').value = '';
    document.getElementById('rlConvoInput').style.height = 'auto';
}

/* ── Load Messages ── */
async function loadMessages(userId) {
    const container = document.getElementById('rlConvoMessages');
    
    // Show loading skeleton
    container.innerHTML = `
        <div class="rl-msg-skeleton">
            <div class="rl-skeleton-row"><div class="rl-skel-avatar"></div><div class="rl-skel-bubble" style="width:55%"></div></div>
            <div class="rl-skeleton-row right"><div class="rl-skel-avatar"></div><div class="rl-skel-bubble" style="width:40%"></div></div>
            <div class="rl-skeleton-row"><div class="rl-skel-avatar"></div><div class="rl-skel-bubble" style="width:65%"></div></div>
        </div>`;

    try {
        console.log(`[Chat Debug] Fetching messages for user ${userId}`);

        const res = await fetch(`/messages/${userId}`, {
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            }
        });

        if (!res.ok) {
            throw new Error(`Server error: ${res.status}`);
        }

        const data = await res.json();
        console.log('[Chat Debug] Received data:', data);

        const messages = Array.isArray(data) ? data : (data.messages || []);

        if (messages.length === 0) {
            container.innerHTML = `
                <div style="padding:60px 24px; text-align:center; color:var(--text3); font-family:var(--mono); font-size:11px;">
                    Belum ada pesan.<br>
                    Ketik pesan pertama di bawah ini.
                </div>`;
            return;
        }

        renderMessages(messages);

    } catch (error) {
        console.error('[Chat Debug] Error loading messages:', error);
        container.innerHTML = `
            <div style="padding:40px; text-align:center; color:var(--red); font-family:var(--mono); font-size:11px;">
                Gagal memuat pesan.<br>
                <small>${error.message}</small>
            </div>`;
    }
}

function renderMessages(messages) {
    const container = document.getElementById('rlConvoMessages');
    container.innerHTML = '';

    messages.forEach(msg => {
        appendMessage(msg, false);
    });

    scrollMsgs();
}

function appendMessage(msg, animate = true) {
    const container = document.getElementById('rlConvoMessages');
    const isMine    = msg.sender_id === RL_AUTH_ID;
    const time      = new Date(msg.created_at).toLocaleTimeString('id-ID', {
        hour: '2-digit', minute: '2-digit'
    });
    const senderInitial = (msg.sender?.name || '?').charAt(0).toUpperCase();

    // Product snippet
    let productSnippet = '';
    if (msg.product) {
        productSnippet = `
            <div class="rl-msg-product-snippet" onclick="openProductModal(${msg.product.id})">
                ${msg.product.image
                    ? `<img src="${msg.product.image}" alt="${escHtml(msg.product.title)}">`
                    : '<i class="fa-solid fa-shirt" style="color:var(--text3);font-size:14px;width:28px;text-align:center;"></i>'}
                <div class="rl-msg-product-snippet-info">
                    <div class="rl-msg-product-snippet-title">${escHtml(msg.product.title)}</div>
                    <div class="rl-msg-product-snippet-price">Rp ${parseInt(msg.product.price).toLocaleString('id-ID')}</div>
                </div>
                <i class="fa-solid fa-arrow-up-right-from-square" style="color:var(--text3);font-size:10px;"></i>
            </div>`;
    }

    const row = document.createElement('div');
    row.className = `rl-msg-row ${isMine ? 'mine' : ''}`;
    if (!animate) row.style.animation = 'none';
    row.dataset.msgId = msg.id;

    row.innerHTML = `
        <div class="rl-msg-bubble-avatar">${senderInitial}</div>
        <div class="rl-msg-bubble-wrap">
            ${productSnippet}
            <div class="rl-msg-bubble ${isMine ? 'mine' : 'theirs'}">${escHtml(msg.body)}</div>
            <div class="rl-msg-meta">
                ${time}
                ${isMine ? `<span class="rl-read-tick">${msg.is_read ? '✓✓' : '✓'}</span>` : ''}
            </div>
        </div>`;

    container.appendChild(row);
    if (animate) scrollMsgs();
}

function scrollMsgs() {
    const c = document.getElementById('rlConvoMessages');
    c.scrollTop = c.scrollHeight;
}

/* ── Send Message ── */
async function sendMsg() {
    const input = document.getElementById('rlConvoInput');
    const body  = input.value.trim();
    if (!body || !rlCurrentContact) return;

    const btn = document.getElementById('rlConvoSendBtn');
    btn.disabled = true;
    input.value  = '';
    input.style.height = 'auto';

    const payload = {
        receiver_id: rlCurrentContact.id,
        body:        body,
        product_id:  rlCurrentProduct?.id || null,
    };

    // Optimistic UI
    const optimistic = {
        id:         Date.now(),
        sender_id:  RL_AUTH_ID,
        receiver_id: rlCurrentContact.id,
        body:       body,
        product:    rlCurrentProduct,
        sender:     { id: RL_AUTH_ID, name: RL_AUTH_NAME },
        created_at: new Date().toISOString(),
        is_read:    false,
    };
    appendMessage(optimistic);

    // Clear product context after sending
    if (rlCurrentProduct) clearProductContext();

    try {
        const res  = await fetch('/messages/send', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify(payload),
        });

        if (!res.ok) throw new Error('Send failed');

        // Update contacts list silently
        loadContacts();

    } catch (e) {
        showToast('Gagal mengirim pesan', 'error');
    } finally {
        btn.disabled = false;
        document.getElementById('rlConvoInput').focus();
    }
}

/* ── Back to contacts ── */
function showContacts() {
    rlCurrentContact = null;
    rlCurrentProduct = null;

    document.getElementById('rlConvoView').style.display    = 'none';
    document.getElementById('rlContactsView').style.display = 'flex';
    document.getElementById('rlProductContext').style.display = 'none';
    document.getElementById('rlMsgHeadTitle').textContent   = 'Messages';
    document.getElementById('rlMsgHeadSub').textContent     = 'Your conversations';

    // Unsubscribe from Reverb
    if (rlEchoChannel) {
        Echo.leave(`chat.${RL_AUTH_ID}`);
        rlEchoChannel = null;
    }

    loadContacts();
}

/* ── Reverb Real-time ── */
function subscribeReverb() {
    if (rlEchoChannel) return;

    if (!window.Echo) {
        console.warn('Echo not ready, retrying...');
        setTimeout(subscribeReverb, 500);
        return;
    }

    console.log('Subscribing to channel: chat.' + RL_AUTH_ID);

    rlEchoChannel = window.Echo.private(`chat.${RL_AUTH_ID}`)
        .listen('.message.sent', (e) => {
            console.log('Message received:', e);

            if (
                rlCurrentContact &&
                (e.sender_id === rlCurrentContact.id || e.receiver_id === rlCurrentContact.id)
            ) {
                // Sedang di conversation yang relevan — tampilkan pesan
                appendMessage({
                    id:          e.id,
                    sender_id:   e.sender_id,
                    receiver_id: e.receiver_id,
                    body:        e.body,
                    product:     e.product || null,
                    sender:      e.sender,
                    created_at:  e.created_at,
                    is_read:     e.is_read,
                });
            } else {
                // Tidak sedang di conversation itu — refresh contacts & toast
                loadContacts();
                showToast(`Pesan baru dari ${e.sender?.name || 'Someone'}`, 'success');
            }
        });

    rlEchoChannel.subscribed(() => {
        console.log('Successfully subscribed to chat.' + RL_AUTH_ID);
    });

    rlEchoChannel.error((err) => {
        console.error('Channel subscription error:', err);
    });
}

/* ── Utility ── */
function escHtml(str) {
    if (!str) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

// Poll unread count every 30s and update badge in nav
setInterval(async () => {
    try {
        const res  = await fetch('/messages/unread');
        const data = await res.json();
        const badge = document.getElementById('msgBadge'); // your existing nav badge
        if (badge) {
            badge.textContent = data.count || '';
            badge.style.display = data.count > 0 ? 'flex' : 'none';
        }
    } catch (e) {}
}, 30000);
</script>

<!-- ── SELL PANEL ── -->
<div id="sellPanel">
    <div class="sell-head">
        <button onclick="closeSell()" style="background:var(--bg3);border:1px solid var(--border2);color:var(--text2);width:36px;height:36px;border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:13px;flex-shrink:0;"><i class="fa-solid fa-times"></i></button>
        <span style="font-family:var(--serif);font-size:20px;font-weight:600;color:var(--text);flex:1;">List an Item</span>
        <div class="progress-steps">
            <div class="ps-dot active" id="psDot1">1</div>
            <div class="ps-line" id="psLine1"></div>
            <div class="ps-dot" id="psDot2">2</div>
            <div class="ps-line" id="psLine2"></div>
            <div class="ps-dot" id="psDot3">3</div>
        </div>
    </div>
    <div class="sell-body">
        <!-- Step 1 -->
        <div class="sell-step active" id="sellStep1">
            <div class="sell-step-num">Step 01 / 03</div>
            <div class="sell-step-title">Photos</div>
            <div class="sell-step-desc">Upload up to 5 photos. First photo is the main listing image.</div>
            <div class="photo-grid">
                <div class="photo-slot" onclick="triggerPhoto(0)" id="photoSlot0">
                    <i class="fa-solid fa-camera photo-slot-icon"></i>
                    <span class="photo-slot-label">Main Photo</span>
                    <img id="photo0" src="" style="display:none;">
                </div>
                <div class="photo-slot" onclick="triggerPhoto(1)" id="photoSlot1">
                    <i class="fa-solid fa-plus photo-slot-icon"></i>
                    <img id="photo1" src="" style="display:none;">
                </div>
                <div class="photo-slot" onclick="triggerPhoto(2)" id="photoSlot2">
                    <i class="fa-solid fa-plus photo-slot-icon"></i>
                    <img id="photo2" src="" style="display:none;">
                </div>
                <div class="photo-slot" onclick="triggerPhoto(3)" id="photoSlot3">
                    <i class="fa-solid fa-plus photo-slot-icon"></i>
                    <img id="photo3" src="" style="display:none;">
                </div>
                <div class="photo-slot" onclick="triggerPhoto(4)" id="photoSlot4">
                    <i class="fa-solid fa-plus photo-slot-icon"></i>
                    <img id="photo4" src="" style="display:none;">
                </div>
            </div>
            <input type="file" id="photoFileInput" accept="image/*" class="hidden" style="display:none;" onchange="handlePhoto(event)">
            <button class="btn-next" onclick="goStep(2)">Continue <i class="fa-solid fa-arrow-right"></i></button>
        </div>
        <!-- Step 2 -->
        <div class="sell-step" id="sellStep2">
            <div class="sell-step-num">Step 02 / 03</div>
            <div class="sell-step-title">Item Details</div>
            <div class="sell-step-desc">Tell buyers about what you're selling.</div>
            <div class="form-group">
                <label class="form-label">Item Name *</label>
                <input id="sellName" type="text" placeholder="e.g. Oversized Flannel Shirt Uniqlo" class="form-input">
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                <div class="form-group">
                    <label class="form-label">Category *</label>
                    <select id="sellCategory" class="form-input" style="-webkit-appearance:none;appearance:none;">
                        <option value="">Select</option>
                        <option>Tops</option><option>Bottoms</option><option>Outerwear</option>
                        <option>Dress</option><option>Accessories</option><option>Shoes</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Size *</label>
                    <select id="sellSize" class="form-input" style="-webkit-appearance:none;appearance:none;">
                        <option value="">Select</option>
                        <option>XS</option><option>S</option><option>M</option><option>L</option><option>XL</option><option>XXL</option>
                        <option>28</option><option>30</option><option>32</option><option>34</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Brand</label>
                <input id="sellBrand" type="text" placeholder="e.g. Uniqlo, Levi's, Zara..." class="form-input">
            </div>
            <div class="form-group">
                <label class="form-label" style="margin-bottom:12px;">Condition *</label>
                <div class="cond-grid">
                    <label class="cond-opt"><input type="radio" name="scond" value="Like New"><div class="cond-opt-box"><div class="cond-opt-name">Like New</div><div class="cond-opt-sub">Almost new, no flaws</div></div></label>
                    <label class="cond-opt"><input type="radio" name="scond" value="Excellent"><div class="cond-opt-box"><div class="cond-opt-name">Excellent</div><div class="cond-opt-sub">Very good condition</div></div></label>
                    <label class="cond-opt"><input type="radio" name="scond" value="Good"><div class="cond-opt-box"><div class="cond-opt-name">Good</div><div class="cond-opt-sub">Normal wear signs</div></div></label>
                    <label class="cond-opt"><input type="radio" name="scond" value="Well Worn"><div class="cond-opt-box"><div class="cond-opt-name">Well Worn</div><div class="cond-opt-sub">Heavy usage signs</div></div></label>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea id="sellDesc" rows="4" maxlength="500" class="form-input form-textarea" placeholder="Describe your item in detail..." oninput="document.getElementById('descCounter').textContent=this.value.length"></textarea>
                <div style="text-align:right;font-family:var(--mono);font-size:9px;color:var(--text3);margin-top:4px;"><span id="descCounter">0</span>/500</div>
            </div>
            <div class="btn-row">
                <button class="btn-back" onclick="goStep(1)"><i class="fa-solid fa-arrow-left"></i> Back</button>
                <button class="btn-next" onclick="goStep(3)">Continue <i class="fa-solid fa-arrow-right"></i></button>
            </div>
        </div>
        <!-- Step 3 -->
        <div class="sell-step" id="sellStep3">
            <div class="sell-step-num">Step 03 / 03</div>
            <div class="sell-step-title">Pricing</div>
            <div class="sell-step-desc">Set your price and shipping preferences.</div>
            <div class="form-group">
                <label class="form-label">Selling Price *</label>
                <div style="position:relative;">
                    <span style="position:absolute;left:14px;top:50%;transform:translateY(-50%);font-family:var(--mono);font-size:11px;color:var(--text3);">Rp</span>
                    <input id="sellPrice" type="number" placeholder="150000" class="form-input" style="padding-left:40px;" oninput="updateDiscPreview()">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Original Price <span style="font-weight:300;text-transform:none;letter-spacing:0;">(optional)</span></label>
                <div style="position:relative;">
                    <span style="position:absolute;left:14px;top:50%;transform:translateY(-50%);font-family:var(--mono);font-size:11px;color:var(--text3);">Rp</span>
                    <input id="sellOrigPrice" type="number" placeholder="350000" class="form-input" style="padding-left:40px;" oninput="updateDiscPreview()">
                </div>
                <div id="discountPreview" class="discount-preview"><i class="fa-solid fa-tag"></i> <span id="discountText"></span></div>
            </div>
            <div class="form-group">
                <label class="form-label">City</label>
                <select id="sellCity" class="form-input" style="-webkit-appearance:none;appearance:none;">
                    <option value="">Select city</option>
                    <option>Jakarta</option><option>Bandung</option><option>Surabaya</option>
                    <option>Yogyakarta</option><option>Bali</option><option>Medan</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label" style="margin-bottom:12px;">Shipping Options</label>
                <div class="ship-grid">
                    <label class="ship-opt"><input type="checkbox" class="accent-gold"> <span class="ship-opt-label">JNE / J&T</span></label>
                    <label class="ship-opt"><input type="checkbox"> <span class="ship-opt-label">GoSend</span></label>
                    <label class="ship-opt"><input type="checkbox"> <span class="ship-opt-label">COD</span></label>
                    <label class="ship-opt"><input type="checkbox"> <span class="ship-opt-label">Meet Up</span></label>
                </div>
            </div>
            <div class="btn-row">
                <button class="btn-back" onclick="goStep(2)"><i class="fa-solid fa-arrow-left"></i> Back</button>
                <button class="btn-next" id="publishBtn" onclick="publishItem()">
                    <i class="fa-solid fa-rocket"></i> Publish
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ── PRODUCT MODAL ── -->
<div id="productModal" onclick="if(event.target===this)closeProductModal()">
    <div class="product-modal-inner">
        <button class="modal-close" onclick="closeProductModal()"><i class="fa-solid fa-times"></i></button>
        <div class="modal-img-side">
            <img id="modalImg" src="" alt="" style="width:100%;height:100%;object-fit:cover;">
        </div>
        <div class="modal-info-side">
            <div class="modal-badge" id="modalBadge"></div>
            <h2 class="modal-title" id="modalTitle"></h2>
            <div class="modal-price" id="modalPrice"></div>
            <div class="modal-specs">
                <div class="modal-spec">
                    <div class="modal-spec-label">Condition</div>
                    <div class="modal-spec-val" id="modalCondition"></div>
                </div>
                <div class="modal-spec">
                    <div class="modal-spec-label">Size</div>
                    <div class="modal-spec-val" id="modalSize"></div>
                </div>
            </div>
            <div class="modal-desc-label">Description</div>
            <div class="modal-desc" id="modalDesc"></div>
            <div class="modal-brand">Brand: <span id="modalBrand"></span></div>
            <div class="modal-actions">
    <button class="modal-add-btn" id="modalAddBtn" onclick="addToCartFromModal()" style="flex:1;">
        <i class="fa-solid fa-bag-shopping"></i> Add to Cart
    </button>
    <button onclick="buyNow(currentProduct.id)" 
            style="background:#000;color:#fff;border:1px solid var(--gold);font-family:var(--mono);font-size:11px;letter-spacing:0.15em;padding:14px 24px;border-radius:1px;">
        BUY NOW
    </button>
    <button class="modal-wl-btn" id="modalWlBtn" onclick="toggleWlFromModal()">
        <i class="fa-solid fa-heart"></i>
    </button>
</div>
            <button onclick="askSeller(currentProduct)" class="btn-ask-seller" id="modalAskSellerBtn" style="display:none;">
    <i class="fa-solid fa-comment-dots"></i> Chat Seller
</button>
        </div>
    </div>
</div>

<!-- ── SEARCH ── -->
<div id="searchOverlay" onclick="if(event.target===this)closeSearch()">
    <div class="search-inner">
        <div class="search-field">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input id="searchInput" class="search-input" placeholder="Search items..." onkeyup="doSearch()" autofocus>
            <button class="search-close" onclick="closeSearch()"><i class="fa-solid fa-times"></i></button>
        </div>
        <div id="searchResults"></div>
    </div>
</div>

<!-- ── VERIFY MODAL ── -->
<div id="verifyModal" onclick="if(event.target===this)closeVerify()">
    <div class="verify-box">
        <div class="verify-icon-wrap"><i class="fa-solid fa-shield-halved"></i></div>
        <div class="verify-title">Quality Verification</div>
        <div class="verify-sub">Every item passes our rigorous quality check process before reaching you.</div>
        <div class="verify-steps">
            <div class="verify-step">
                <div class="verify-step-icon"><i class="fa-solid fa-eye"></i></div>
                <div>
                    <div class="verify-step-title">Visual Inspection</div>
                    <div class="verify-step-desc">We check for stains, tears, and fabric defects under professional lighting.</div>
                </div>
            </div>
            <div class="verify-step">
                <div class="verify-step-icon"><i class="fa-solid fa-pump-soap"></i></div>
                <div>
                    <div class="verify-step-title">Sanitization & Wash</div>
                    <div class="verify-step-desc">All garments are washed with eco-friendly detergent and properly dried.</div>
                </div>
            </div>
            <div class="verify-step">
                <div class="verify-step-icon"><i class="fa-solid fa-tag"></i></div>
                <div>
                    <div class="verify-step-title">Authenticity Check</div>
                    <div class="verify-step-desc">High-end brands are verified for authenticity by our specialists.</div>
                </div>
            </div>
        </div>
        <button class="btn-ghost" style="width:100%;justify-content:center;margin-top:24px;" onclick="closeVerify()">Close</button>
    </div>
</div>

<!-- ── FAB ── -->
<div class="fab">
    <button class="fab-btn" id="fabBtn" onclick="toggleBottomNav()">
        <i class="fa-solid fa-bars" id="fabIcon"></i>
    </button>
</div>

<!-- ── BOTTOM NAV ── -->
<div id="bottomNav">
    <div style="width:32px;height:2px;background:var(--border2);border-radius:1px;margin:12px auto 0;"></div>
    <div class="bottom-nav-inner">
        <button class="bottom-nav-item" onclick="openVerify();toggleBottomNav()">
            <div class="bottom-nav-item-icon"><i class="fa-solid fa-shield-halved"></i></div>
            <span>Verify</span>
        </button>
        <button class="bottom-nav-item" onclick="openChat();toggleBottomNav()">
            <div class="bottom-nav-item-icon" style="position:relative;">
                <i class="fa-solid fa-comments"></i>
                <span style="position:absolute;top:-2px;right:-2px;width:8px;height:8px;background:var(--gold);border-radius:50%;border:2px solid var(--bg);"></span>
            </div>
            <span>Chat</span>
        </button>
        <button class="bottom-nav-item" onclick="openSell();toggleBottomNav()">
            <div class="bottom-nav-item-icon"><i class="fa-solid fa-tag"></i></div>
            <span>Sell</span>
        </button>
        <button class="bottom-nav-item" onclick="openProfile();toggleBottomNav()">
            <div class="bottom-nav-item-icon" style="overflow:hidden;padding:0;">
                <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&q=80&w=100" style="width:100%;height:100%;object-fit:cover;">
            </div>
            <span>Profile</span>
        </button>
    </div>
</div>

<script>

/* =========================
   PRODUCT + CART FIXED
========================= */
function fallbackImage(name = 'Product') {
    return `https://placehold.co/600x800/1a1a18/e8e8e8?text=${encodeURIComponent(name)}`;
}

function normalizeImagePath(img, name = 'Product') {
    if (!img || String(img).trim() === '') {
        return fallbackImage(name);
    }

    img = String(img).trim();

    if (img.startsWith('http://') || img.startsWith('https://') || img.startsWith('data:image/')) {
        return img;
    }

    if (img.startsWith('/storage/') || img.startsWith('/images/') || img.startsWith('/uploads/')) {
        return img;
    }

    return `/storage/${img.replace(/^\/+/, '')}`;
}

function escapeHtml(str) {
    if (str === null || str === undefined) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function buyNow(productId) {
    if (!productId) {
        showToast('Produk tidak ditemukan', 'error');
        return;
    }

    window.location.href = `{{ route('checkout') }}?product_id=${productId}`;
}

let rawProducts = @json($products) || [];
if (!Array.isArray(rawProducts)) {
    rawProducts = rawProducts ? [rawProducts] : [];
}

let products = rawProducts.map(p => {
    const name = p.title || p.name || 'Untitled Product';
    const soldFlag = p.is_sold === true || p.is_sold === 1 || p.is_sold === '1';
    const stockValue = typeof p.stock === 'number' ? p.stock : null;

    return {
        id: p.id || 0,
        name,
        title: name,
        price: parseFloat(p.price || 0),
        image: normalizeImagePath(p.image || p.image_url || p.photo || p.thumbnail, name),
        condition: p.condition || 'Good',
        size: p.size || 'M',
        brand: p.brand || 'Unknown',
        category: String(p.category || 'tops').toLowerCase(),
        description: p.description || '',
        stock: soldFlag ? false : (stockValue === null ? true : stockValue > 0),
        user_id: p.user_id || p.user?.id || null,
        seller_name: p.seller_name || (p.user ? p.user.name : 'Unknown Seller')
    };
});

console.log('✅ Final normalized products:', products);

let state = {
    cart: JSON.parse(localStorage.getItem('rl_cart')) || [],
    wishlist: JSON.parse(localStorage.getItem('rl_wl')) || [],
    filters: {category:'all',size:'all',condition:'all',minPrice:0,maxPrice:Infinity},
    sort: 'newest'
};
let currentProduct = null;
let currentContactId = null;
let bottomNavOpen = false;
let sellPhotoIdx = 0;

/* ═══ INIT ═══ */
document.addEventListener('DOMContentLoaded', () => {
    renderProducts();
    updateCounts();
    renderCart();
    renderWishlist();
});

/* ═══ SAVE ═══ */
function save() {
    localStorage.setItem('rl_cart', JSON.stringify(state.cart));
    localStorage.setItem('rl_wl', JSON.stringify(state.wishlist));
    updateCounts();
}

function updateCounts() {
    const cn = state.cart.reduce((s,i)=>s+i.qty,0);
    const wn = state.wishlist.length;
    const cc = document.getElementById('cartCount');
    const wc = document.getElementById('wishlistCount');
    if (cc) {
        cc.textContent = cn;
        cc.classList.toggle('visible', cn > 0);
    }
    if (wc) {
        wc.textContent = wn;
        wc.classList.toggle('visible', wn > 0);
    }
}

/* ═══ MOBILE DRAWER ═══ */
function openMobileDrawer() { document.getElementById('mobileDrawer').classList.add('open'); }
function closeMobileDrawer() { document.getElementById('mobileDrawer').classList.remove('open'); }

/* ═══ PANELS ═══ */
function openSidebar(id, bdId) {
    document.getElementById(id).classList.add('open');
    document.getElementById(bdId).classList.add('open');
    document.body.classList.add('no-scroll');
}
function closeSidebar(id, bdId) {
    document.getElementById(id).classList.remove('open');
    document.getElementById(bdId).classList.remove('open');
    document.body.classList.remove('no-scroll');
}

function openCart()     { renderCart(); openSidebar('cartSidebar','backdropCart'); }
function closeCart()    { closeSidebar('cartSidebar','backdropCart'); }
function openWishlist() { renderWishlist(); openSidebar('wishlistSidebar','backdropWl'); }
function closeWishlist(){ closeSidebar('wishlistSidebar','backdropWl'); }
function openProfile()  { openSidebar('profilePanel','backdropProfile'); }
function closeProfile() { closeSidebar('profilePanel','backdropProfile'); }
function openSell()     { goStep(1); openSidebar('sellPanel','backdropSell'); }
function closeSell()    { closeSidebar('sellPanel','backdropSell'); }
function openChat()    { openSidebar('chatPanel','backdropChat'); loadContacts(); }
function closeMsgPanel() { closeSidebar('chatPanel','backdropChat'); }
function closeChat() {
    const convoView = document.getElementById('rlConvoView');
    const contactsView = document.getElementById('rlContactsView');
    if (convoView && convoView.style.display === 'flex') {
        convoView.style.display = 'none';
        if (contactsView) contactsView.style.display = 'flex';
    }
    closeSidebar('chatPanel', 'backdropChat');
}
function backToContacts() { showContacts(); }
function showContacts() {
    rlCurrentContact = null;
    rlCurrentProduct = null;

    const convoView = document.getElementById('rlConvoView');
    const contactsView = document.getElementById('rlContactsView');
    const productCtx = document.getElementById('rlProductContext');

    if (convoView) convoView.style.display = 'none';
    if (contactsView) contactsView.style.display = 'flex';
    if (productCtx) productCtx.style.display = 'none';

    document.getElementById('rlMsgHeadTitle').textContent = 'Messages';
    document.getElementById('rlMsgHeadSub').textContent = 'Your conversations';

    if (rlEchoChannel) {
        Echo.leave(`chat.${RL_AUTH_ID}`);
        rlEchoChannel = null;
    }

    loadContacts();
}

/* ═══ SEARCH ═══ */
function openSearch() {
    document.getElementById('searchOverlay').classList.add('open');
    document.body.classList.add('no-scroll');
    setTimeout(() => document.getElementById('searchInput').focus(), 100);
}
function closeSearch() {
    document.getElementById('searchOverlay').classList.remove('open');
    document.body.classList.remove('no-scroll');
    document.getElementById('searchInput').value = '';
    document.getElementById('searchResults').innerHTML = '';
}
function doSearch() {
    const q = document.getElementById('searchInput').value.toLowerCase();
    const rd = document.getElementById('searchResults');
    if (q.length < 2) { rd.innerHTML = ''; return; }
    const res = products.filter(p => p.name.toLowerCase().includes(q) || p.brand.toLowerCase().includes(q));
    if (!res.length) { rd.innerHTML = `<p style="font-family:var(--mono);font-size:11px;color:var(--text3);text-align:center;padding:20px;">No results found.</p>`; return; }
    rd.innerHTML = res.map(p => `
        <div class="search-result" onclick="openProductModal(${p.id});closeSearch()">
            <img src="${p.image}" alt="${escapeHtml(p.name)}" style="border-radius:1px;" onerror="this.onerror=null;this.src='${fallbackImage('Search')}';">
            <div>
                <div class="search-result-name">${escapeHtml(p.name)}</div>
                <div class="search-result-price">Rp ${p.price.toLocaleString('id-ID')}</div>
                <div style="font-family:var(--mono);font-size:9px;color:var(--text3);margin-top:2px;">${escapeHtml(p.size)} · ${escapeHtml(p.condition)}</div>
            </div>
        </div>`).join('');
}

/* ═══ VERIFY ═══ */
function openVerify() { document.getElementById('verifyModal').classList.add('open'); document.body.classList.add('no-scroll'); }
function closeVerify() { document.getElementById('verifyModal').classList.remove('open'); document.body.classList.remove('no-scroll'); }

/* ═══ BOTTOM NAV ═══ */
function toggleBottomNav() {
    bottomNavOpen = !bottomNavOpen;
    document.getElementById('bottomNav').classList.toggle('open', bottomNavOpen);
    document.getElementById('fabIcon').className = bottomNavOpen ? 'fa-solid fa-times' : 'fa-solid fa-bars';
}

/* ═══ PRODUCTS ═══ */
function getFiltered() {
    let r = products.filter(p =>
        (state.filters.category === 'all' || p.category === state.filters.category) &&
        (state.filters.size === 'all' || p.size === state.filters.size) &&
        (state.filters.condition === 'all' || p.condition.toLowerCase().replace(/\s+/g,'-') === state.filters.condition) &&
        (p.price >= state.filters.minPrice && p.price <= state.filters.maxPrice)
    );
    if (state.sort === 'price-low') r.sort((a,b) => a.price - b.price);
    else if (state.sort === 'price-high') r.sort((a,b) => b.price - a.price);
    else r.sort((a,b) => b.id - a.id);
    return r;
}

function condClass(c) {
    if (!c) return 'cond-good';
    const m = c.toLowerCase();
    if (m.includes('new')) return 'cond-new';
    if (m.includes('excel')) return 'cond-ex';
    if (m.includes('good')) return 'cond-good';
    return 'cond-worn';
}

function renderProducts() {
    const grid = document.getElementById('productsGrid');
    const empty = document.getElementById('emptyState');
    const rc = document.getElementById('resultCount');
    const filtered = getFiltered();
    grid.innerHTML = '';
    rc.textContent = `${filtered.length} item${filtered.length !== 1 ? 's' : ''}`;
    if (!filtered.length) {
        empty.style.display = 'flex';
        grid.style.display = 'none';
        return;
    }
    empty.style.display = 'none';
    grid.style.display = 'grid';
    filtered.forEach((p, i) => {
        const inWl = state.wishlist.some(w => w.id === p.id);
        const el = document.createElement('div');
        el.className = 'product-card';
        el.style.animationDelay = `${i * 40}ms`;
        el.innerHTML = `
            <div class="product-img-wrap" onclick="openProductModal(${p.id})">
                <img class="product-img" src="${p.image}" alt="${escapeHtml(p.name)}" loading="lazy" onerror="this.onerror=null;this.src='${fallbackImage('Image Error')}';">
                <div class="product-condition ${p.stock ? condClass(p.condition) : 'cond-sold'}">
                    ${p.stock ? escapeHtml(p.condition) : 'Sold Out'}
                </div>
                <button class="product-wl-btn ${inWl ? 'active' : ''}" onclick="event.stopPropagation();toggleWl(${p.id})">
                    <i class="${inWl ? 'fa-solid' : 'fa-regular'} fa-heart"></i>
                </button>
                ${p.stock ? `
                <div class="product-cart-overlay" style="display:flex;gap:8px;">
                    <button class="product-cart-btn" onclick="event.stopPropagation();addToCart(${p.id});" style="flex:1;">
                        <i class="fa-solid fa-bag-shopping"></i> Add to Cart
                    </button>
                    <button onclick="event.stopPropagation();buyNow(${p.id})" style="background:#000;color:#fff;border:1px solid var(--gold);font-family:var(--mono);font-size:11px;letter-spacing:0.15em;padding:14px 24px;border-radius:1px;cursor:pointer;">
                        BUY NOW
                    </button>
                </div>` : `
                <div class="product-sold-overlay">
                    <span class="sold-label">Sold Out</span>
                </div>`}
            </div>
            <div class="product-info">
                <div class="product-name" onclick="openProductModal(${p.id})">${escapeHtml(p.name)}</div>
                <div class="product-meta">
                    <span class="product-price">Rp ${p.price.toLocaleString('id-ID')}</span>
                    <span class="product-brand">${escapeHtml(p.brand)}</span>
                </div>
            </div>`;
        grid.appendChild(el);
    });
}

/* ═══ CART ═══ */
function addToCart(id) {
    const ex = state.cart.find(i => i.id === id);
    if (ex) ex.qty++;
    else state.cart.push({id, qty:1});
    save();
    renderCart();
    showToast('Added to cart', 'success');
}

function updateQty(id, delta) {
    const item = state.cart.find(i => i.id === id);
    if (!item) return;
    item.qty += delta;
    if (item.qty <= 0) state.cart = state.cart.filter(i => i.id !== id);
    save();
    renderCart();
}

function renderCart() {
    const c = document.getElementById('cartItems');
    if (!state.cart.length) {
        c.innerHTML = `<div class="cart-empty"><i class="fa-solid fa-bag-shopping"></i><p>Your cart is empty</p></div>`;
        document.getElementById('cartTotal').textContent = 'Rp 0';
        return;
    }
    let total = 0;
    c.innerHTML = state.cart.map(item => {
        const p = products.find(x => x.id === item.id);
        if (!p) return '';
        total += p.price * item.qty;
        return `<div class="cart-item">
            <img class="cart-item-img" src="${p.image}" alt="${escapeHtml(p.name)}" onerror="this.onerror=null;this.src='${fallbackImage('Cart')}';">
            <div class="cart-item-info">
                <div>
                    <div class="cart-item-name">${escapeHtml(p.name)}</div>
                    <div class="cart-item-meta">${escapeHtml(p.size)} · ${escapeHtml(p.condition)}</div>
                </div>
                <div class="cart-item-bottom">
                    <div class="cart-qty">
                        <button class="cart-qty-btn" onclick="updateQty(${item.id},-1)">−</button>
                        <span class="cart-qty-num">${item.qty}</span>
                        <button class="cart-qty-btn" onclick="updateQty(${item.id},1)">+</button>
                    </div>
                    <span class="cart-item-price">Rp ${(p.price*item.qty).toLocaleString('id-ID')}</span>
                </div>
            </div>
        </div>`;
    }).join('');
    document.getElementById('cartTotal').textContent = `Rp ${total.toLocaleString('id-ID')}`;
}

function checkout() {
    if (!state.cart.length) {
        showToast('Keranjang Anda kosong', 'error');
        return;
    }
    const firstItem = state.cart[0];
    if (!firstItem || !firstItem.id) {
        showToast('Produk checkout tidak valid', 'error');
        return;
    }
    closeCart();
    window.location.href = `{{ route('checkout') }}?product_id=${firstItem.id}`;
}

/* ═══ WISHLIST ═══ */
function toggleWl(id) {
    const idx = state.wishlist.findIndex(i => i.id === id);
    if (idx === -1) { state.wishlist.push({id}); showToast('Added to wishlist', 'success'); }
    else { state.wishlist.splice(idx, 1); showToast('Removed from wishlist', 'default'); }
    save(); renderProducts(); renderWishlist();
}

function renderWishlist() {
    const c = document.getElementById('wishlistItems');
    if (!state.wishlist.length) {
        c.innerHTML = `<div class="wl-empty"><i class="fa-regular fa-heart"></i><p>Your wishlist is empty</p></div>`;
        return;
    }
    c.innerHTML = state.wishlist.map(item => {
        const p = products.find(x => x.id === item.id);
        if (!p) return '';
        return `<div class="wl-item">
            <img class="wl-item-img" src="${p.image}" alt="${escapeHtml(p.name)}" onerror="this.onerror=null;this.src='${fallbackImage('Wishlist')}';">
            <div class="wl-item-info">
                <div class="wl-item-name">${escapeHtml(p.name)}</div>
                <div class="wl-item-price">Rp ${p.price.toLocaleString('id-ID')}</div>
                <div class="wl-item-actions">
                    ${p.stock ? `<button class="wl-to-cart" onclick="addToCart(${p.id})"><i class="fa-solid fa-bag-shopping"></i> Add to Cart</button>` : '<span style="font-family:var(--mono);font-size:10px;color:var(--red);">Sold Out</span>'}
                </div>
            </div>
            <button class="wl-remove" onclick="toggleWl(${p.id})"><i class="fa-solid fa-times"></i></button>
        </div>`;
    }).join('');
}

/* ═══ PRODUCT MODAL ═══ */
function openProductModal(id) {
    currentProduct = products.find(p => p.id === id);
    if (!currentProduct) return;

    const modalImg = document.getElementById('modalImg');
    modalImg.src = currentProduct.image;
    modalImg.onerror = function () {
        this.onerror = null;
        this.src = fallbackImage(currentProduct.name);
    };

    document.getElementById('modalTitle').textContent = currentProduct.name;
    document.getElementById('modalPrice').textContent = 'Rp ' + currentProduct.price.toLocaleString('id-ID');
    document.getElementById('modalCondition').textContent = currentProduct.condition;
    document.getElementById('modalSize').textContent = currentProduct.size;
    document.getElementById('modalBrand').textContent = currentProduct.brand;
    document.getElementById('modalDesc').textContent = currentProduct.description || 'No description available.';

    const badge = document.getElementById('modalBadge');
    if (!currentProduct.stock) badge.innerHTML = `<span class="product-condition cond-sold">Sold Out</span>`;
    else badge.innerHTML = `<span class="product-condition ${condClass(currentProduct.condition)}">${escapeHtml(currentProduct.condition)}</span>`;

    const addBtn = document.getElementById('modalAddBtn');
    addBtn.disabled = !currentProduct.stock;
    addBtn.innerHTML = currentProduct.stock ? '<i class="fa-solid fa-bag-shopping"></i> Add to Cart' : 'Sold Out';

    const wlBtn = document.getElementById('modalWlBtn');
    const inWl = state.wishlist.some(i => i.id === currentProduct.id);
    wlBtn.classList.toggle('active', inWl);

    const askBtn = document.getElementById('modalAskSellerBtn');
    if (askBtn) {
        askBtn.style.display = (currentProduct.user_id && currentProduct.user_id !== RL_AUTH_ID) ? 'flex' : 'none';
    }

    document.getElementById('productModal').classList.add('open');
    document.body.classList.add('no-scroll');
}
function closeProductModal() {
    document.getElementById('productModal').classList.remove('open');
    document.body.classList.remove('no-scroll');
    currentProduct = null;
}
function addToCartFromModal() {
    if (currentProduct && currentProduct.stock) {
        addToCart(currentProduct.id);
        const btn = document.getElementById('modalAddBtn');
        const orig = btn.innerHTML;
        btn.innerHTML = '<i class="fa-solid fa-check"></i> Added!';
        setTimeout(() => btn.innerHTML = orig, 2000);
    }
}
function toggleWlFromModal() {
    if (!currentProduct) return;
    toggleWl(currentProduct.id);
    const inWl = state.wishlist.some(i => i.id === currentProduct.id);
    document.getElementById('modalWlBtn').classList.toggle('active', inWl);
}

/* ═══ FILTERS ═══ */
function updateFilters(k, v) { state.filters[k] = v; renderProducts(); }
function sortProducts(v) { state.sort = v; renderProducts(); }
function resetFilters() {
    state.filters = {category:'all',size:'all',condition:'all',minPrice:0,maxPrice:Infinity};
    document.querySelectorAll('.filter-select').forEach(s => s.selectedIndex = 0);
    document.getElementById('minPrice').value = '';
    document.getElementById('maxPrice').value = '';
    renderProducts();
}
let debTimer;
function debounceFilter() {
    clearTimeout(debTimer);
    debTimer = setTimeout(() => {
        const min = parseInt(document.getElementById('minPrice').value, 10);
        const max = parseInt(document.getElementById('maxPrice').value, 10);
        state.filters.minPrice = Number.isNaN(min) ? 0 : min;
        state.filters.maxPrice = Number.isNaN(max) ? Infinity : max;
        renderProducts();
    }, 400);
}


function filterContacts(v) {
    document.querySelectorAll('#contactList .chat-contact').forEach(el => {
        const n = el.querySelector('.chat-contact-name').textContent.toLowerCase();
        el.style.display = n.includes(v.toLowerCase()) ? '' : 'none';
    });
}

async function openChatWith(id, name) {
    currentContactId = id;
    document.getElementById('chatContacts').style.display = 'none';
    const cw = document.getElementById('chatWindow');
    cw.style.display = 'flex'; cw.classList.add('active');
    document.getElementById('chatWinName').textContent = name;
    document.getElementById('chatWinAvatar').textContent = name.charAt(0).toUpperCase();
    await loadMessages(id);
    document.getElementById('chatMsgInput').focus();
}


async function sendChatMsg() {
    const inp = document.getElementById('chatMsgInput');
    const text = inp.value.trim();
    if (!text || !currentContactId) return;
    const box = document.getElementById('chatMessages');
    box.innerHTML += `<div class="chat-bubble me">${text}<span class="chat-time">Now</span></div>`;
    inp.value = ''; inp.style.height = 'auto'; box.scrollTop = box.scrollHeight;
    try {
        await fetch('/messages/send', {
            method: 'POST',
            headers: {'Content-Type':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content},
            body: JSON.stringify({receiver_id: currentContactId, body: text})
        });
    } catch(e) {}
}

function backToContacts() {
    currentContactId = null;
    document.getElementById('chatWindow').style.display = 'none';
    document.getElementById('chatWindow').classList.remove('active');
    document.getElementById('chatContacts').style.display = 'flex';
}

/* ═══ SELL ═══ */
function goStep(n) {
    [1,2,3].forEach(s => {
        document.getElementById('sellStep'+s).classList.toggle('active', s===n);
        const dot = document.getElementById('psDot'+s);
        if (s < n) { dot.className = 'ps-dot done'; dot.innerHTML = '<i class="fa-solid fa-check" style="font-size:10px;"></i>'; }
        else if (s === n) { dot.className = 'ps-dot active'; dot.textContent = s; }
        else { dot.className = 'ps-dot'; dot.textContent = s; }
        if (s < 3) document.getElementById('psLine'+s).classList.toggle('done', s < n);
    });
}

function triggerPhoto(idx) { sellPhotoIdx = idx; document.getElementById('photoFileInput').click(); }
function handlePhoto(e) {
    const file = e.target.files[0]; if (!file) return;
    const reader = new FileReader();
    reader.onload = ev => {
        const img = document.getElementById('photo'+sellPhotoIdx);
        img.src = ev.target.result; img.style.display = 'block';
        document.getElementById('photoSlot'+sellPhotoIdx).classList.add('filled');
    };
    reader.readAsDataURL(file); e.target.value = '';
}

function updateDiscPreview() {
    const sell = parseInt(document.getElementById('sellPrice').value)||0;
    const orig = parseInt(document.getElementById('sellOrigPrice').value)||0;
    const preview = document.getElementById('discountPreview');
    if (sell > 0 && orig > sell) {
        const pct = Math.round((1 - sell/orig) * 100);
        document.getElementById('discountText').textContent = `Save ${pct}% from original Rp ${orig.toLocaleString('id-ID')}`;
        preview.classList.add('show');
    } else preview.classList.remove('show');
}

// ═══════════════════════════════════════════════════════
// REPLACE the publishItem() function in your home blade
// with this entire block. Also add the city hidden field.
// ═══════════════════════════════════════════════════════

async function publishItem() {
    const name      = document.getElementById('sellName').value.trim();
    const cat       = document.getElementById('sellCategory').value;
    const size      = document.getElementById('sellSize').value;
    const price     = document.getElementById('sellPrice').value;
    const brand     = document.getElementById('sellBrand').value.trim();
    const desc      = document.getElementById('sellDesc').value.trim();
    const city      = document.getElementById('sellCity').value;
    const condition = document.querySelector('input[name="scond"]:checked');

    // ── Validation ──
    if (!name)      { showToast('Nama barang wajib diisi', 'error'); return; }
    if (!cat)       { showToast('Pilih kategori barang', 'error'); return; }
    if (!size)      { showToast('Pilih ukuran', 'error'); return; }
    if (!condition) { showToast('Pilih kondisi barang', 'error'); return; }
    if (!price)     { showToast('Isi harga jual terlebih dahulu', 'error'); return; }

    // ── Build FormData (supports file upload) ──
    const formData = new FormData();
    formData.append('title',       name);
    formData.append('category',    cat);
    formData.append('size',        size);
    formData.append('condition',   condition.value);
    formData.append('price',       price);
    formData.append('description', desc);
    formData.append('brand',       brand);
    formData.append('city',        city);

    // Attach main photo (slot 0) if uploaded
    const mainPhoto = document.getElementById('photo0');
    if (mainPhoto && mainPhoto.src && mainPhoto.style.display !== 'none') {
        // Convert base64 preview → Blob → File for upload
        try {
            const blob = await fetch(mainPhoto.src).then(r => r.blob());
            formData.append('image', blob, 'product-photo.jpg');
        } catch (e) {
            // If fetch of data URL fails, skip image — it's optional
        }
    }

    // ── UI: loading state ──
    const btn = document.getElementById('publishBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Publishing...';

    try {
        const response = await fetch('/products', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                // Do NOT set Content-Type — browser sets it automatically with boundary for FormData
            },
            body: formData,
        });

        const data = await response.json();

        if (response.ok && data.success) {
            showToast('Barang berhasil dipublikasikan! 🎉', 'success');
            closeSell();
            resetSellForm();

            // ── Inject the new product into the live products array & re-render ──
            const newProduct = {
                id:          data.product.id,
                name:        data.product.title,
                price:       parseFloat(data.product.price),
                image:       data.product.image || 'https://images.unsplash.com/photo-1542272604-787c3835535d?auto=format&fit=crop&q=80&w=600',
                condition:   data.product.condition,
                size:        data.product.size || 'M',
                brand:       data.product.brand || 'Unknown',
                category:    data.product.category || 'tops',
                description: data.product.description || '',
                stock:       true,
            };
            products.unshift(newProduct); // Add to top of array
            renderProducts();             // Re-render the grid live

        } else {
            // Laravel validation errors come back as 422
            if (response.status === 422 && data.errors) {
                const firstError = Object.values(data.errors)[0][0];
                showToast(firstError, 'error');
            } else {
                showToast(data.message || 'Gagal mempublikasikan barang', 'error');
            }
        }

    } catch (err) {
        console.error('Publish error:', err);
        showToast('Terjadi kesalahan. Coba lagi.', 'error');
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<i class="fa-solid fa-rocket"></i> Publish';
    }
}

// ── Reset sell form after successful publish ──
function resetSellForm() {
    document.getElementById('sellName').value      = '';
    document.getElementById('sellCategory').value  = '';
    document.getElementById('sellSize').value      = '';
    document.getElementById('sellBrand').value     = '';
    document.getElementById('sellDesc').value      = '';
    document.getElementById('sellPrice').value     = '';
    document.getElementById('sellOrigPrice').value = '';
    document.getElementById('sellCity').value      = '';
    document.getElementById('descCounter').textContent = '0';

    // Clear condition selection
    document.querySelectorAll('input[name="scond"]').forEach(r => r.checked = false);
    document.querySelectorAll('.cond-opt-box').forEach(b => {
        b.classList.remove('border-gold');
        b.style.borderColor = '';
        b.style.background  = '';
    });

    // Clear photo slots
    for (let i = 0; i < 5; i++) {
        const img  = document.getElementById('photo' + i);
        const slot = document.getElementById('photoSlot' + i);
        if (img)  { img.src = ''; img.style.display = 'none'; }
        if (slot) slot.classList.remove('filled');
    }

    document.getElementById('discountPreview').classList.remove('show');
    goStep(1);
}

/* ═══ TOAST ═══ */
function showToast(msg, type='success') {
    const c = document.getElementById('toastContainer');
    const t = document.createElement('div');
    const icon = type === 'success' ? 'fa-check-circle toast-icon-s' : type === 'error' ? 'fa-circle-exclamation toast-icon-e' : 'fa-info-circle';
    t.className = `toast toast-${type}`;
    t.innerHTML = `<i class="fa-solid ${icon}"></i><span class="toast-msg">${msg}</span>`;
    c.appendChild(t);
    requestAnimationFrame(() => t.classList.add('show'));
    setTimeout(() => { t.classList.remove('show'); setTimeout(() => t.remove(), 300); }, 3000);
}

/* ═══ ESC KEY ═══ */
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        closeSearch(); closeVerify(); closeProductModal();
    }
});
</script>
{{-- ══════════════════════════════════════════════════════════
     RELOOP AI CHATBOT WIDGET — paste just before </body>
     ══════════════════════════════════════════════════════════ --}}

<style>
.rl-chat-backdrop {
    position: fixed; inset: 0; z-index: 59;
    display: none;
}
.rl-chat-backdrop.open { display: block; }

.rl-chat-fab {
    position: fixed; bottom: 100px; left: 28px; z-index: 60;
    width: 52px; height: 52px;
    background: var(--bg2);
    border: 1px solid var(--border2);
    border-radius: 2px;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer;
    transition: all 0.25s;
    box-shadow: 0 4px 24px rgba(0,0,0,0.4);
    color: var(--gold); font-size: 18px;
}
.rl-chat-fab:hover {
    border-color: var(--gold);
    background: var(--gold-dim);
    transform: translateY(-2px);
    box-shadow: 0 8px 28px rgba(201,168,76,0.2);
}
.rl-chat-fab .ai-dot {
    position: absolute; top: 6px; right: 6px;
    width: 8px; height: 8px;
    background: var(--gold); border-radius: 50%;
    border: 2px solid var(--bg2);
    animation: aiPulse 2s infinite;
}
@keyframes aiPulse {
    0%,100% { opacity: 1; transform: scale(1); }
    50%      { opacity: 0.5; transform: scale(1.3); }
}

.rl-chat-panel {
    position: fixed; 
    bottom: 100px; 
    left: 28px; 
    z-index: 85;
    width: 380px; 
    height: 560px;
    max-height: calc(100vh - 160px);   /* ← Important: prevent going under nav */
    background: var(--bg2);
    border: 1px solid var(--border);
    border-radius: 2px;
    display: flex; 
    flex-direction: column;
    box-shadow: 0 20px 60px rgba(0,0,0,0.6);
    transform: translateY(20px) scale(0.97);
    opacity: 0; 
    visibility: hidden;
    transition: all 0.3s cubic-bezier(0.2,0,0,1);
    overflow: hidden;
    padding-top: 20px;                 /* ← Extra safety */
}
.rl-chat-panel.open {
    transform: translateY(0) scale(1);
    opacity: 1; visibility: visible;
}

@media (max-width: 480px) {
    .rl-chat-panel { left: 12px; right: 12px; width: auto; bottom: 80px; }
    .rl-chat-fab   { left: 16px; bottom: 180px; }
}

.rl-chat-head {
    display: flex; align-items: center; gap: 12px;
    padding: 16px 20px;
    border-bottom: 1px solid var(--border);
    background: var(--bg3); flex-shrink: 0;
}
.rl-chat-head-icon {
    width: 36px; height: 36px; flex-shrink: 0;
    background: var(--gold-dim);
    border: 1px solid rgba(201,168,76,0.3);
    display: flex; align-items: center; justify-content: center;
    color: var(--gold); font-size: 14px;
}
.rl-chat-head-title {
    font-family: var(--serif);
    font-size: 16px; font-weight: 600; color: var(--text); line-height: 1;
}
.rl-chat-head-status {
    font-family: var(--mono); font-size: 9px;
    letter-spacing: 0.15em; text-transform: uppercase;
    color: var(--gold); margin-top: 2px;
    display: flex; align-items: center; gap: 5px;
}
.rl-status-dot {
    width: 5px; height: 5px; border-radius: 50%;
    background: var(--gold); animation: aiPulse 2s infinite;
}
.rl-chat-head-actions { margin-left: auto; display: flex; gap: 4px; }
.rl-head-btn {
    width: 30px; height: 30px;
    background: none; border: 1px solid transparent;
    color: var(--text3); cursor: pointer; font-size: 12px;
    display: flex; align-items: center; justify-content: center;
    border-radius: 1px; transition: all 0.2s;
}
.rl-head-btn:hover { color: var(--gold); border-color: var(--border2); background: var(--bg); }

.rl-settings-panel {
    display: none; padding: 16px 20px;
    border-bottom: 1px solid var(--border);
    background: var(--bg3); flex-shrink: 0;
}
.rl-settings-panel.open { display: block; }
.rl-setting-label {
    font-family: var(--mono); font-size: 9px;
    letter-spacing: 0.2em; text-transform: uppercase;
    color: var(--text3); margin-bottom: 7px; display: block;
}
.rl-temp-row {
    display: flex; align-items: center;
    justify-content: space-between; margin-bottom: 6px;
}
.rl-temp-val { font-family: var(--mono); font-size: 11px; color: var(--gold); }
.rl-temp-slider { width: 100%; accent-color: var(--gold); cursor: pointer; }

.rl-chat-messages {
    flex: 1; overflow-y: auto;
    padding: 16px; display: flex;
    flex-direction: column; gap: 10px;
}
.rl-chat-messages::-webkit-scrollbar { width: 4px; }
.rl-chat-messages::-webkit-scrollbar-track { background: transparent; }
.rl-chat-messages::-webkit-scrollbar-thumb { background: var(--border2); border-radius: 2px; }

.rl-chat-empty {
    flex: 1; display: flex; flex-direction: column;
    align-items: center; justify-content: center;
    text-align: center; padding: 24px; gap: 10px;
}
.rl-chat-empty-icon {
    width: 52px; height: 52px;
    background: var(--gold-dim);
    border: 1px solid rgba(201,168,76,0.2);
    display: flex; align-items: center; justify-content: center;
    color: var(--gold); font-size: 20px; margin-bottom: 4px;
}
.rl-chat-empty-title {
    font-family: var(--serif); font-size: 18px;
    font-weight: 400; color: var(--text2);
}
.rl-chat-empty-sub {
    font-family: var(--mono); font-size: 10px;
    color: var(--text3); line-height: 1.7;
}
.rl-quick-prompts {
    display: flex; flex-wrap: wrap; gap: 6px;
    margin-top: 4px; justify-content: center;
}
.rl-quick-btn {
    font-family: var(--mono); font-size: 9px;
    letter-spacing: 0.1em; color: var(--gold);
    background: var(--gold-dim);
    border: 1px solid rgba(201,168,76,0.2);
    padding: 5px 10px; cursor: pointer; border-radius: 1px;
    transition: all 0.2s;
}
.rl-quick-btn:hover { background: rgba(201,168,76,0.2); border-color: var(--gold); }

.rl-bubble-row {
    display: flex; gap: 8px;
    animation: rlFadeUp 0.3s cubic-bezier(0.2,0,0,1) both;
}
@keyframes rlFadeUp {
    from { opacity: 0; transform: translateY(8px); }
    to   { opacity: 1; transform: translateY(0); }
}
.rl-bubble-row.user { flex-direction: row-reverse; }
.rl-bubble-avatar {
    width: 26px; height: 26px; flex-shrink: 0;
    border-radius: 1px; overflow: hidden;
    border: 1px solid var(--border2);
    display: flex; align-items: center; justify-content: center;
    font-family: var(--mono); font-size: 10px; color: var(--gold);
    background: var(--gold-dim); align-self: flex-end;
}
.rl-bubble {
    max-width: 80%;
    font-family: var(--mono); font-size: 12px; line-height: 1.7;
    padding: 10px 14px; border-radius: 1px;
}
.rl-bubble.ai {
    background: var(--bg3); color: var(--text2);
    border: 1px solid var(--border); border-bottom-left-radius: 0;
}
.rl-bubble.user {
    background: var(--gold); color: #000;
    border-bottom-right-radius: 0; font-weight: 500;
}
.rl-bubble-time {
    font-size: 9px; color: var(--text3);
    margin-top: 4px; display: block; letter-spacing: 0.05em;
}

.rl-typing {
    display: flex; gap: 4px; padding: 12px 14px;
    background: var(--bg3); border: 1px solid var(--border);
    width: fit-content; border-radius: 1px; border-bottom-left-radius: 0;
}
.rl-typing span {
    width: 5px; height: 5px; border-radius: 50%;
    background: var(--gold); opacity: 0.3;
    animation: rlBlink 1.4s infinite;
}
.rl-typing span:nth-child(2) { animation-delay: 0.2s; }
.rl-typing span:nth-child(3) { animation-delay: 0.4s; }
@keyframes rlBlink {
    0%,60%,100% { opacity: 0.3; }
    30%          { opacity: 1; }
}

.rl-chat-input-area {
    padding: 12px 16px;
    border-top: 1px solid var(--border);
    background: var(--bg2); flex-shrink: 0;
}
.rl-input-row { display: flex; gap: 8px; align-items: flex-end; }
.rl-input {
    flex: 1;
    background: var(--bg3); border: 1px solid var(--border2);
    color: var(--text);
    font-family: var(--mono); font-size: 12px;
    padding: 10px 12px; border-radius: 1px;
    outline: none; resize: none; max-height: 80px;
    line-height: 1.5; transition: border-color 0.2s;
}
.rl-input::placeholder { color: var(--text3); }
.rl-input:focus { border-color: var(--gold); }
.rl-send-btn {
    width: 38px; height: 38px; flex-shrink: 0;
    background: var(--gold); color: #000; border: none;
    border-radius: 1px; cursor: pointer; font-size: 13px;
    display: flex; align-items: center; justify-content: center;
    transition: all 0.2s;
}
.rl-send-btn:hover { background: var(--gold-lt); }
.rl-send-btn:disabled { background: var(--bg3); color: var(--text3); cursor: not-allowed; }
.rl-input-hint {
    font-family: var(--mono); font-size: 9px;
    color: var(--text3); margin-top: 6px; letter-spacing: 0.08em;
}
</style>

{{-- Backdrop — clicking this closes the panel --}}
<div class="rl-chat-backdrop" id="rlChatBackdrop" onclick="closeAIChat()"></div>

{{-- FAB --}}
<button class="rl-chat-fab" id="rlChatFab" onclick="openAIChat()" title="RELOOP AI">
    <i class="fa-solid fa-robot"></i>
    <span class="ai-dot"></span>
</button>

{{-- Chat Panel --}}
<div class="rl-chat-panel" id="rlChatPanel">

    {{-- Header --}}
    <div class="rl-chat-head">
        <div class="rl-chat-head-icon">
            <i class="fa-solid fa-robot"></i>
        </div>
        <div>
            <div class="rl-chat-head-title">RELOOP AI</div>
            <div class="rl-chat-head-status" id="rlAiStatus">
                <span class="rl-status-dot"></span>
                Ready
            </div>
        </div>
        <div class="rl-chat-head-actions">
            <button class="rl-head-btn" onclick="toggleAISettings()" title="Settings">
                <i class="fa-solid fa-sliders"></i>
            </button>
            <button class="rl-head-btn" onclick="clearAIChat()" title="Clear">
                <i class="fa-solid fa-rotate-left"></i>
            </button>
            <button class="rl-head-btn" onclick="closeAIChat()" title="Close">
                <i class="fa-solid fa-times"></i>
            </button>
        </div>
    </div>

    {{-- Settings --}}
    <div class="rl-settings-panel" id="rlSettingsPanel">
        <div class="rl-temp-row">
            <label class="rl-setting-label" style="margin:0;">Creativity</label>
            <span class="rl-temp-val" id="rlTempVal">0.7</span>
        </div>
        <input type="range" class="rl-temp-slider" id="rlTempSlider"
            min="0" max="1" step="0.1" value="0.7"
            oninput="document.getElementById('rlTempVal').textContent=this.value">
    </div>

    {{-- Messages --}}
    <div class="rl-chat-messages" id="rlMessages">
        <div class="rl-chat-empty" id="rlEmptyState">
            <div class="rl-chat-empty-icon"><i class="fa-solid fa-robot"></i></div>
            <div class="rl-chat-empty-title">RELOOP AI</div>
            <div class="rl-chat-empty-sub">
                Tanya apapun seputar fashion,<br>thrifting, atau cara pakai RELOOP.
            </div>
            <div class="rl-quick-prompts">
                <button class="rl-quick-btn" onclick="sendQuick('Cara merawat pakaian thrift?')">Tips perawatan</button>
                <button class="rl-quick-btn" onclick="sendQuick('Apa itu kondisi Like New?')">Kondisi barang</button>
                <button class="rl-quick-btn" onclick="sendQuick('Cara jual barang di RELOOP?')">Cara jual</button>
                <button class="rl-quick-btn" onclick="sendQuick('Rekomendasi outfit vintage')">Outfit ideas</button>
            </div>
        </div>
    </div>

    {{-- Input --}}
    <div class="rl-chat-input-area">
        <div class="rl-input-row">
            <textarea
                id="rlChatInput"
                class="rl-input"
                rows="1"
                placeholder="Tanya RELOOP AI..."
                onkeydown="if(event.key==='Enter'&&!event.shiftKey){event.preventDefault();sendAIMessage()}"
                oninput="this.style.height='auto';this.style.height=Math.min(this.scrollHeight,80)+'px'"></textarea>
            <button class="rl-send-btn" id="rlSendBtn" onclick="sendAIMessage()">
                <i class="fa-solid fa-paper-plane"></i>
            </button>
        </div>
        <div class="rl-input-hint">Enter to send · Shift+Enter new line</div>
    </div>
</div>

<script>
/* ══ RELOOP AI CHATBOT ══ */
let rlChatOpen  = false;
let rlSettOpen  = false;
let rlAiHistory = JSON.parse(sessionStorage.getItem('rl_ai_history') || '[]');
let rlAiTemp    = parseFloat(localStorage.getItem('rl_ai_temp') || '0.7');

// Restore settings
document.getElementById('rlTempSlider').value    = rlAiTemp;
document.getElementById('rlTempVal').textContent = rlAiTemp;

// Save temp on change
document.getElementById('rlTempSlider').addEventListener('input', function () {
    rlAiTemp = parseFloat(this.value);
    localStorage.setItem('rl_ai_temp', rlAiTemp);
});

// Restore history
if (rlAiHistory.length > 0) {
    const empty = document.getElementById('rlEmptyState');
    if (empty) empty.remove();
    rlAiHistory.forEach(m => rlRenderBubble(m.role, m.content, false));
}

/* ── Open / Close ── */
function openAIChat() {
    rlChatOpen = true;
    document.getElementById('rlChatPanel').classList.add('open');
    document.getElementById('rlChatBackdrop').classList.add('open');
    document.getElementById('rlChatFab').style.display = 'none';
    setTimeout(() => document.getElementById('rlChatInput').focus(), 300);
}

function closeAIChat() {
    rlChatOpen = false;
    document.getElementById('rlChatPanel').classList.remove('open');
    document.getElementById('rlChatBackdrop').classList.remove('open');
    document.getElementById('rlChatFab').style.display = 'flex';
}

// Close on Escape key
document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && rlChatOpen) closeAIChat();
});

function toggleAISettings() {
    rlSettOpen = !rlSettOpen;
    document.getElementById('rlSettingsPanel').classList.toggle('open', rlSettOpen);
}

function clearAIChat() {
    rlAiHistory = [];
    sessionStorage.removeItem('rl_ai_history');
    document.getElementById('rlMessages').innerHTML = `
        <div class="rl-chat-empty" id="rlEmptyState">
            <div class="rl-chat-empty-icon"><i class="fa-solid fa-robot"></i></div>
            <div class="rl-chat-empty-title">RELOOP AI</div>
            <div class="rl-chat-empty-sub">Tanya apapun seputar fashion,<br>thrifting, atau cara pakai RELOOP.</div>
            <div class="rl-quick-prompts">
                <button class="rl-quick-btn" onclick="sendQuick('Cara merawat pakaian thrift?')">Tips perawatan</button>
                <button class="rl-quick-btn" onclick="sendQuick('Apa itu kondisi Like New?')">Kondisi barang</button>
                <button class="rl-quick-btn" onclick="sendQuick('Cara jual barang di RELOOP?')">Cara jual</button>
                <button class="rl-quick-btn" onclick="sendQuick('Rekomendasi outfit vintage')">Outfit ideas</button>
            </div>
        </div>`;
}

function sendQuick(text) {
    openAIChat();
    document.getElementById('rlChatInput').value = text;
    sendAIMessage();
}

/* ── Render bubble ── */
function rlRenderBubble(role, content, animate = true) {
    const empty = document.getElementById('rlEmptyState');
    if (empty) empty.remove();

    const msgs   = document.getElementById('rlMessages');
    const now    = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
    const isUser = role === 'user';

    const formatted = content
        .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
        .replace(/\*(.*?)\*/g,     '<em>$1</em>')
        .replace(/`(.*?)`/g,       '<code style="background:rgba(201,168,76,0.15);color:var(--gold);padding:1px 5px;border-radius:1px;font-size:11px;">$1</code>')
        .replace(/\n/g,            '<br>');

    const row = document.createElement('div');
    row.className = `rl-bubble-row ${isUser ? 'user' : ''}`;
    if (!animate) row.style.animation = 'none';

    row.innerHTML = `
        <div class="rl-bubble-avatar">
            ${isUser
                ? '<i class="fa-solid fa-user" style="font-size:10px;"></i>'
                : '<i class="fa-solid fa-robot" style="color:var(--gold);font-size:10px;"></i>'}
        </div>
        <div>
            <div class="rl-bubble ${isUser ? 'user' : 'ai'}">${formatted}</div>
            <span class="rl-bubble-time">${now}</span>
        </div>`;

    msgs.appendChild(row);
    msgs.scrollTop = msgs.scrollHeight;
}

function rlShowTyping() {
    const msgs = document.getElementById('rlMessages');
    const d = document.createElement('div');
    d.id = 'rlTyping';
    d.className = 'rl-bubble-row';
    d.innerHTML = `
        <div class="rl-bubble-avatar">
            <i class="fa-solid fa-robot" style="color:var(--gold);font-size:10px;"></i>
        </div>
        <div class="rl-typing">
            <span></span><span></span><span></span>
        </div>`;
    msgs.appendChild(d);
    msgs.scrollTop = msgs.scrollHeight;
}

function rlRemoveTyping() {
    const t = document.getElementById('rlTyping');
    if (t) t.remove();
}

function rlSetStatus(text, busy = false) {
    document.getElementById('rlAiStatus').innerHTML =
        `<span class="rl-status-dot" style="${busy ? 'background:var(--text3);animation:none;' : ''}"></span> ${text}`;
}

/* ── Send message ── */
async function sendAIMessage() {
    const input = document.getElementById('rlChatInput');
    const text  = input.value.trim();
    if (!text) return;

    input.value = '';
    input.style.height = 'auto';

    rlRenderBubble('user', text);
    rlAiHistory.push({ role: 'user', content: text });

    rlShowTyping();
    rlSetStatus('Thinking...', true);
    document.getElementById('rlSendBtn').disabled = true;

    try {
        const res = await fetch('/ai/chat', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({
                messages:    rlAiHistory,
                temperature: rlAiTemp,
            }),
        });

        const data = await res.json();
        rlRemoveTyping();

        if (!res.ok || data.error) {
            rlRenderBubble('assistant', '⚠️ ' + (data.error || 'Gagal mendapat respons. Coba lagi.'));
            rlSetStatus('Error');
            return;
        }

        rlRenderBubble('assistant', data.message);
        rlAiHistory.push({ role: 'assistant', content: data.message });
        sessionStorage.setItem('rl_ai_history', JSON.stringify(rlAiHistory));
        rlSetStatus('Ready');

    } catch (err) {
        rlRemoveTyping();
        rlRenderBubble('assistant', '⚠️ Terjadi kesalahan koneksi. Coba lagi.');
        rlSetStatus('Error');
        console.error('AI error:', err);
    } finally {
        document.getElementById('rlSendBtn').disabled = false;
        document.getElementById('rlChatInput').focus();
    }
}
</script>
{{-- ══════════════════════════════════════════════════════════
     RELOOP AI OUTFIT RECOMMENDATION — MOOD BOARD
     Paste this just before the closing </body> tag,
     AFTER the chatbot widget block.
     ══════════════════════════════════════════════════════════ --}}

<style>
/* ── Trigger Button (floats near product grid) ── */
.rl-rec-trigger {
    position: fixed; bottom: 164px; left: 28px; z-index: 60;
    display: flex; align-items: center; gap: 10px;
    padding: 10px 16px 10px 12px;
    background: var(--bg2);
    border: 1px solid var(--border2);
    border-radius: 2px;
    cursor: pointer;
    transition: all 0.25s;
    box-shadow: 0 4px 24px rgba(0,0,0,0.4);
    color: var(--text2);
    font-family: var(--mono); font-size: 10px;
    letter-spacing: 0.12em; text-transform: uppercase;
}
.rl-rec-trigger:hover {
    border-color: var(--gold);
    color: var(--gold);
    transform: translateY(-2px);
    box-shadow: 0 8px 28px rgba(201,168,76,0.2);
}
.rl-rec-trigger i { color: var(--gold); font-size: 14px; }
@media (max-width: 480px) {
    .rl-rec-trigger { left: 16px; bottom: 152px; }
}

/* ── Full-screen Mood Board Overlay ── */
.rl-rec-overlay {
    position: fixed; 
    inset: 0; 
    z-index: 75;                    /* ← Changed from 80 to 75 */
    background: rgba(5,5,4,0.95);
    backdrop-filter: blur(12px);
    display: flex; 
    align-items: flex-start;
    justify-content: center;
    padding-top: 130px;
    padding-left: 20px;
    padding-right: 20px;
    padding-bottom: 40px;
    opacity: 0; 
    visibility: hidden;
    transition: all 0.35s cubic-bezier(0.2,0,0,1);
    overflow-y: auto;
}
.rl-rec-overlay.open { opacity: 1; visibility: visible; }

/* ── Panel ── */
.rl-rec-panel {
    background: var(--bg2);
    border: 1px solid var(--border);
    border-radius: 2px;
    width: 100%; 
    max-width: 960px;
    max-height: calc(100vh - 180px);   /* Safe height */
    display: flex; 
    flex-direction: column;
    overflow: hidden;
    box-shadow: 0 32px 80px rgba(0,0,0,0.7);
    transform: translateY(10px);
    transition: transform 0.35s cubic-bezier(0.2,0,0,1);
}
.rl-rec-overlay.open .rl-rec-panel { transform: translateY(0) scale(1); }

/* ── Panel Header ── */
.rl-rec-header {
    display: flex; align-items: center; gap: 14px;
    padding: 20px 24px;
    border-bottom: 1px solid var(--border);
    background: var(--bg3); flex-shrink: 0;
}
.rl-rec-header-icon {
    width: 40px; height: 40px;
    background: var(--gold-dim);
    border: 1px solid rgba(201,168,76,0.3);
    display: flex; align-items: center; justify-content: center;
    color: var(--gold); font-size: 16px; flex-shrink: 0;
}
.rl-rec-header-title {
    font-family: var(--serif); font-size: 20px;
    font-weight: 600; color: var(--text); line-height: 1;
}
.rl-rec-header-sub {
    font-family: var(--mono); font-size: 9px;
    letter-spacing: 0.2em; text-transform: uppercase;
    color: var(--text3); margin-top: 3px;
}
.rl-rec-close {
    margin-left: auto;
    width: 34px; height: 34px;
    background: none; border: 1px solid transparent;
    color: var(--text3); cursor: pointer; font-size: 14px;
    display: flex; align-items: center; justify-content: center;
    border-radius: 1px; transition: all 0.2s;
}
.rl-rec-close:hover { color: var(--gold); border-color: var(--border2); }

/* ── Style Input Bar ── */
.rl-rec-input-bar {
    display: flex; gap: 10px; align-items: center;
    padding: 16px 24px;
    border-bottom: 1px solid var(--border);
    background: var(--bg2); flex-shrink: 0;
}
.rl-rec-input {
    flex: 1;
    background: var(--bg3); border: 1px solid var(--border2);
    color: var(--text); font-family: var(--mono); font-size: 12px;
    padding: 10px 14px; border-radius: 1px; outline: none;
    transition: border-color 0.2s;
}
.rl-rec-input::placeholder { color: var(--text3); }
.rl-rec-input:focus { border-color: var(--gold); }
.rl-rec-btn {
    display: flex; align-items: center; gap: 8px;
    padding: 10px 20px;
    background: var(--gold); color: #000; border: none;
    font-family: var(--mono); font-size: 11px;
    letter-spacing: 0.1em; text-transform: uppercase;
    font-weight: 600; cursor: pointer; border-radius: 1px;
    transition: all 0.2s; white-space: nowrap; flex-shrink: 0;
}
.rl-rec-btn:hover { background: var(--gold-lt); }
.rl-rec-btn:disabled { background: var(--bg3); color: var(--text3); cursor: not-allowed; }

/* ── Style Chips ── */
.rl-style-chips {
    display: flex; gap: 6px; flex-wrap: wrap;
    padding: 10px 24px 14px;
    border-bottom: 1px solid var(--border);
    background: var(--bg2); flex-shrink: 0;
}
.rl-chip {
    font-family: var(--mono); font-size: 9px;
    letter-spacing: 0.1em; color: var(--text3);
    background: var(--bg3); border: 1px solid var(--border);
    padding: 4px 10px; cursor: pointer; border-radius: 1px;
    transition: all 0.2s;
}
.rl-chip:hover, .rl-chip.active {
    color: var(--gold); border-color: var(--gold);
    background: var(--gold-dim);
}

/* ── Scrollable Results ── */
.rl-rec-body {
    flex: 1; overflow-y: auto; padding: 24px;
}
.rl-rec-body::-webkit-scrollbar { width: 4px; }
.rl-rec-body::-webkit-scrollbar-track { background: transparent; }
.rl-rec-body::-webkit-scrollbar-thumb { background: var(--border2); border-radius: 2px; }

/* ── Empty / Loading States ── */
.rl-rec-empty {
    display: flex; flex-direction: column;
    align-items: center; justify-content: center;
    padding: 60px 24px; text-align: center; gap: 12px;
}
.rl-rec-empty-icon {
    width: 64px; height: 64px;
    background: var(--gold-dim);
    border: 1px solid rgba(201,168,76,0.2);
    display: flex; align-items: center; justify-content: center;
    color: var(--gold); font-size: 24px; margin-bottom: 4px;
}
.rl-rec-empty-title {
    font-family: var(--serif); font-size: 20px; color: var(--text2);
}
.rl-rec-empty-sub {
    font-family: var(--mono); font-size: 10px;
    color: var(--text3); line-height: 1.8; max-width: 320px;
}
.rl-rec-loading {
    display: flex; flex-direction: column;
    align-items: center; justify-content: center;
    padding: 60px 24px; gap: 16px;
}
.rl-rec-loading-bar {
    width: 200px; height: 2px; background: var(--border2);
    border-radius: 1px; overflow: hidden;
}
.rl-rec-loading-bar-inner {
    height: 100%; width: 40%;
    background: var(--gold);
    animation: rlSlide 1.2s ease-in-out infinite;
}
@keyframes rlSlide {
    0%   { transform: translateX(-100%); }
    100% { transform: translateX(350%); }
}
.rl-rec-loading-text {
    font-family: var(--mono); font-size: 10px;
    letter-spacing: 0.2em; text-transform: uppercase;
    color: var(--text3);
}

/* ── Outfit Grid ── */
.rl-outfits-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
}
@media (max-width: 700px) {
    .rl-outfits-grid { grid-template-columns: 1fr; }
}
@media (min-width: 701px) and (max-width: 900px) {
    .rl-outfits-grid { grid-template-columns: repeat(2, 1fr); }
}

/* ── Outfit Card ── */
.rl-outfit-card {
    background: var(--bg3);
    border: 1px solid var(--border);
    border-radius: 1px;
    overflow: hidden;
    transition: all 0.25s;
    animation: rlFadeUp 0.4s cubic-bezier(0.2,0,0,1) both;
}
.rl-outfit-card:nth-child(2) { animation-delay: 0.08s; }
.rl-outfit-card:nth-child(3) { animation-delay: 0.16s; }
.rl-outfit-card:hover {
    border-color: var(--gold);
    transform: translateY(-3px);
    box-shadow: 0 12px 32px rgba(0,0,0,0.4);
}
@keyframes rlFadeUp {
    from { opacity: 0; transform: translateY(16px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* Card mood images row */
.rl-outfit-images {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    height: 160px; gap: 2px;
    background: var(--bg);
}
.rl-outfit-images.items-1 { grid-template-columns: 1fr; }
.rl-outfit-images.items-2 { grid-template-columns: 1fr 1fr; }
.rl-outfit-img-wrap {
    position: relative; overflow: hidden;
}
.rl-outfit-img-wrap img {
    width: 100%; height: 100%;
    object-fit: cover;
    filter: grayscale(30%);
    transition: filter 0.3s;
}
.rl-outfit-card:hover .rl-outfit-img-wrap img { filter: grayscale(0%); }
.rl-outfit-img-placeholder {
    width: 100%; height: 100%;
    background: var(--bg2);
    display: flex; align-items: center; justify-content: center;
    color: var(--text3); font-size: 20px;
}
.rl-item-role-badge {
    position: absolute; bottom: 4px; left: 4px;
    font-family: var(--mono); font-size: 8px;
    letter-spacing: 0.1em; text-transform: uppercase;
    background: rgba(10,10,9,0.8); color: var(--gold);
    padding: 2px 6px; border-radius: 1px;
}

/* Card info */
.rl-outfit-info { padding: 14px 16px; }
.rl-outfit-vibe-row {
    display: flex; align-items: center;
    justify-content: space-between; margin-bottom: 8px;
}
.rl-outfit-name {
    font-family: var(--serif); font-size: 15px;
    font-weight: 600; color: var(--text); line-height: 1.2;
}
.rl-outfit-occasion {
    font-family: var(--mono); font-size: 9px;
    letter-spacing: 0.1em; text-transform: uppercase;
    color: var(--gold); background: var(--gold-dim);
    border: 1px solid rgba(201,168,76,0.2);
    padding: 3px 8px; white-space: nowrap;
}
.rl-outfit-vibe {
    font-family: var(--mono); font-size: 10px;
    color: var(--text3); line-height: 1.6; margin-bottom: 10px;
}

/* Items list */
.rl-outfit-items { display: flex; flex-direction: column; gap: 6px; margin-bottom: 12px; }
.rl-outfit-item-row {
    display: flex; align-items: center; gap: 8px;
    padding: 6px 8px;
    background: var(--bg); border: 1px solid var(--border);
    cursor: pointer; transition: all 0.2s; border-radius: 1px;
}
.rl-outfit-item-row:hover { border-color: var(--gold); background: var(--gold-dim); }
.rl-outfit-item-thumb {
    width: 32px; height: 32px; flex-shrink: 0;
    object-fit: cover; border-radius: 1px;
    filter: grayscale(20%);
}
.rl-outfit-item-thumb-placeholder {
    width: 32px; height: 32px; flex-shrink: 0;
    background: var(--bg2); border: 1px solid var(--border2);
    display: flex; align-items: center; justify-content: center;
    color: var(--text3); font-size: 12px; border-radius: 1px;
}
.rl-outfit-item-title {
    flex: 1; font-family: var(--mono); font-size: 10px;
    color: var(--text2); line-height: 1.3;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.rl-outfit-item-price {
    font-family: var(--mono); font-size: 10px;
    color: var(--gold); white-space: nowrap; flex-shrink: 0;
}

/* Styling tip */
.rl-styling-tip {
    display: flex; gap: 8px; align-items: flex-start;
    padding: 8px 10px;
    background: var(--gold-dim);
    border-left: 2px solid var(--gold);
    font-family: var(--mono); font-size: 10px;
    color: var(--text2); line-height: 1.6;
}
.rl-styling-tip i { color: var(--gold); margin-top: 1px; flex-shrink: 0; }

/* Total price */
.rl-outfit-total {
    display: flex; justify-content: space-between;
    align-items: center;
    padding-top: 10px; margin-top: 10px;
    border-top: 1px solid var(--border);
    font-family: var(--mono); font-size: 10px; color: var(--text3);
}
.rl-outfit-total-price { color: var(--gold); font-size: 13px; font-weight: 600; }
.rl-rec-close {
    background: var(--bg3);
    border: 1px solid var(--border2);
    padding: 6px 10px;
    border-radius: 2px;
}
</style>

{{-- Trigger Button --}}
<button class="rl-rec-trigger" id="rlRecTrigger" onclick="openRec()">
    <i class="fa-solid fa-wand-magic-sparkles"></i>
    AI Outfit
</button>

{{-- Full Overlay --}}
<div class="rl-rec-overlay" id="rlRecOverlay">
    <div class="rl-rec-panel" id="rlRecPanel">

        {{-- Header --}}
        <div class="rl-rec-header">
            <div class="rl-rec-header-icon">
                <i class="fa-solid fa-wand-magic-sparkles"></i>
            </div>
            <div>
                <div class="rl-rec-header-title">AI Outfit Stylist</div>
                <div class="rl-rec-header-sub">Powered by RELOOP AI · Groq LLaMA 3</div>
            </div>
            <button class="rl-rec-close" onclick="closeRec()">
                <i class="fa-solid fa-times"></i>
            </button>
        </div>

        {{-- Style Input --}}
        <div class="rl-rec-input-bar">
            <input
                type="text"
                id="rlStyleInput"
                class="rl-rec-input"
                placeholder="Describe your style... e.g. 'casual streetwear for campus' or 'vintage feminine look'"
                onkeydown="if(event.key==='Enter') getRecommendations()"
                maxlength="300">
            <button class="rl-rec-btn" id="rlRecBtn" onclick="getRecommendations()">
                <i class="fa-solid fa-sparkles"></i>
                Style Me
            </button>
        </div>

        {{-- Quick Style Chips --}}
        <div class="rl-style-chips" id="rlStyleChips">
            <span class="rl-chip" onclick="selectChip(this, 'casual streetwear')">Casual Streetwear</span>
            <span class="rl-chip" onclick="selectChip(this, 'vintage feminine')">Vintage Feminine</span>
            <span class="rl-chip" onclick="selectChip(this, 'minimalist monochrome')">Minimalist</span>
            <span class="rl-chip" onclick="selectChip(this, 'Y2K retro aesthetic')">Y2K Retro</span>
            <span class="rl-chip" onclick="selectChip(this, 'smart casual office look')">Smart Casual</span>
            <span class="rl-chip" onclick="selectChip(this, 'dark academia editorial')">Dark Academia</span>
            <span class="rl-chip" onclick="selectChip(this, 'boho earth tone')">Boho Earth Tone</span>
            <span class="rl-chip" onclick="selectChip(this, 'oversized comfy fit')">Oversized Comfy</span>
        </div>

        {{-- Results Body --}}
        <div class="rl-rec-body" id="rlRecBody">
            <div class="rl-rec-empty" id="rlRecEmpty">
                <div class="rl-rec-empty-icon">
                    <i class="fa-solid fa-shirt"></i>
                </div>
                <div class="rl-rec-empty-title">Your Personal Stylist</div>
                <div class="rl-rec-empty-sub">
                    Describe your style or pick a vibe above,<br>
                    then hit <strong style="color:var(--gold)">Style Me</strong> — the AI will mix & match
                    real items from RELOOP into outfit mood boards just for you.
                </div>
            </div>
        </div>

    </div>
</div>

<script>
/* ══ RELOOP AI OUTFIT RECOMMENDATION ══ */

function openRec() {
    document.getElementById('rlRecOverlay').classList.add('open');
    setTimeout(() => document.getElementById('rlStyleInput').focus(), 300);
}

function closeRec() {
    document.getElementById('rlRecOverlay').classList.remove('open');
}

// Close on backdrop click
document.getElementById('rlRecOverlay').addEventListener('click', function(e) {
    if (e.target === this) closeRec();
});

// Close on Escape
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeRec();
});

function selectChip(el, value) {
    // Toggle chip active state
    document.querySelectorAll('.rl-chip').forEach(c => c.classList.remove('active'));
    el.classList.add('active');
    document.getElementById('rlStyleInput').value = value;
}

async function getRecommendations() {
    const styleInput = document.getElementById('rlStyleInput').value.trim();
    const btn        = document.getElementById('rlRecBtn');
    const body       = document.getElementById('rlRecBody');

    // Show loading
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Styling...';
    body.innerHTML = `
        <div class="rl-rec-loading">
            <div class="rl-rec-loading-bar">
                <div class="rl-rec-loading-bar-inner"></div>
            </div>
            <div class="rl-rec-loading-text">AI is curating your outfits...</div>
        </div>`;

    // Get wishlist IDs from localStorage
    const wishlistIds = JSON.parse(localStorage.getItem('rl_wl') || '[]');

    try {
        const res = await fetch('/ai/recommend', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({
                style_input:  styleInput,
                wishlist_ids: wishlistIds,
            }),
        });

        const data = await res.json();

        if (!res.ok || data.error) {
            body.innerHTML = `
                <div class="rl-rec-empty">
                    <div class="rl-rec-empty-icon"><i class="fa-solid fa-triangle-exclamation"></i></div>
                    <div class="rl-rec-empty-title">Oops!</div>
                    <div class="rl-rec-empty-sub">${data.error || 'Gagal mendapat rekomendasi. Coba lagi.'}</div>
                </div>`;
            return;
        }

        renderOutfits(data.outfits);

    } catch (err) {
        body.innerHTML = `
            <div class="rl-rec-empty">
                <div class="rl-rec-empty-icon"><i class="fa-solid fa-wifi"></i></div>
                <div class="rl-rec-empty-title">Connection Error</div>
                <div class="rl-rec-empty-sub">Terjadi kesalahan koneksi. Coba lagi.</div>
            </div>`;
        console.error('Rec error:', err);
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<i class="fa-solid fa-sparkles"></i> Style Me';
    }
}

// =============================================
// SELLER: My Listings + Edit + Delete
// =============================================

async function openMyListings() {
    closeProfile();

    const modalHTML = `
    <div id="myListingsModal" style="position:fixed;inset:0;background:rgba(0,0,0,0.9);z-index:300;display:flex;align-items:center;justify-content:center;">
        <div style="background:var(--bg2);width:90%;max-width:620px;max-height:90vh;overflow:auto;border:1px solid var(--border);border-radius:2px;">
            <div style="padding:20px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;">
                <strong style="font-family:var(--serif);font-size:22px;">Barang Saya</strong>
                <button onclick="closeMyListingsModal()" style="background:none;border:none;color:var(--text3);font-size:28px;cursor:pointer;">×</button>
            </div>
            <div id="myListingsContent" style="padding:20px;"></div>
        </div>
    </div>`;

    document.body.insertAdjacentHTML('beforeend', modalHTML);

    try {
        const res = await fetch('/my-products');
        const products = await res.json();

        const content = document.getElementById('myListingsContent');

        if (products.length === 0) {
            content.innerHTML = `
                <div style="text-align:center;padding:80px 20px;color:var(--text3);">
                    <i class="fa-solid fa-boxes-stacked" style="font-size:48px;opacity:0.3;margin-bottom:16px;"></i>
                    <p>Belum ada barang yang dijual</p>
                    <button onclick="closeMyListingsModal();openSell()" class="btn-gold" style="margin-top:20px;">
                        Jual Barang Sekarang
                    </button>
                </div>`;
            return;
        }

        let html = '';
        products.forEach(p => {
            html += `
            <div style="display:flex;gap:16px;background:var(--bg3);border:1px solid var(--border);border-radius:2px;padding:16px;margin-bottom:12px;">
                <img src="${p.image || 'https://via.placeholder.com/80x80'}" style="width:80px;height:80px;object-fit:cover;border-radius:2px;">
                <div style="flex:1;">
                    <div style="font-weight:600;font-size:15px;">${p.title}</div>
                    <div style="color:var(--gold);margin:6px 0;font-size:14px;">Rp ${parseInt(p.price).toLocaleString('id-ID')}</div>
                    <div style="font-size:11px;color:var(--text3);">${p.condition} • ${p.size} • ${p.brand || 'No brand'}</div>
                </div>
                <div style="display:flex;flex-direction:column;gap:8px;">
                    <button onclick="editProduct(${p.id})" style="padding:8px 16px;background:var(--gold);color:#000;border:none;border-radius:2px;font-size:11px;cursor:pointer;">
                        ✏️ Edit
                    </button>
                    <button onclick="deleteProduct(${p.id})" style="padding:8px 16px;background:var(--red);color:#fff;border:none;border-radius:2px;font-size:11px;cursor:pointer;">
                        🗑️ Hapus
                    </button>
                </div>
            </div>`;
        });
        content.innerHTML = html;

    } catch (e) {
        document.getElementById('myListingsContent').innerHTML = `<div style="padding:40px;text-align:center;color:var(--red);">Gagal memuat barang Anda.</div>`;
    }
}

function closeMyListingsModal() {
    const modal = document.getElementById('myListingsModal');
    if (modal) modal.remove();
}

// ==================== EDIT PRODUCT ====================
async function editProduct(id) {
    closeMyListingsModal();

    try {
        const res = await fetch(`/products/${id}`);
        const product = await res.json();

        const modalHTML = `
        <div id="editProductModal" style="position:fixed;inset:0;background:rgba(0,0,0,0.9);z-index:400;display:flex;align-items:center;justify-content:center;">
            <div style="background:var(--bg2);width:90%;max-width:540px;border:1px solid var(--border);border-radius:2px;overflow:hidden;">
                
                <!-- Header -->
                <div style="padding:20px;border-bottom:1px solid var(--border);font-family:var(--serif);font-size:20px;">Edit Barang</div>
                
                <!-- Form -->
                <div style="padding:24px;">
                    <label style="font-family:var(--mono);font-size:10px;letter-spacing:0.1em;color:var(--text3);">Nama Barang</label>
                    <input id="editTitle" value="${product.title}" class="form-input" style="margin-bottom:16px;">

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                        <div>
                            <label style="font-family:var(--mono);font-size:10px;letter-spacing:0.1em;color:var(--text3);">Harga (Rp)</label>
                            <input id="editPrice" type="number" value="${product.price}" class="form-input">
                        </div>
                        <div>
                            <label style="font-family:var(--mono);font-size:10px;letter-spacing:0.1em;color:var(--text3);">Ukuran (Size)</label>
                            <input id="editSize" value="${product.size || ''}" class="form-input">
                        </div>
                    </div>

                    <div style="margin-top:16px;">
                        <label style="font-family:var(--mono);font-size:10px;letter-spacing:0.1em;color:var(--text3);">Kondisi</label>
                        <select id="editCondition" class="form-input">
                            <option value="Like New" ${product.condition === 'Like New' ? 'selected' : ''}>Like New</option>
                            <option value="Excellent" ${product.condition === 'Excellent' ? 'selected' : ''}>Excellent</option>
                            <option value="Good" ${product.condition === 'Good' ? 'selected' : ''}>Good</option>
                            <option value="Well Worn" ${product.condition === 'Well Worn' ? 'selected' : ''}>Well Worn</option>
                        </select>
                    </div>

                    <div style="margin-top:16px;">
                        <label style="font-family:var(--mono);font-size:10px;letter-spacing:0.1em;color:var(--text3);">Deskripsi</label>
                        <textarea id="editDescription" rows="4" class="form-input form-textarea">${product.description || ''}</textarea>
                    </div>
                </div>

                <!-- Buttons -->
                <div style="padding:20px;border-top:1px solid var(--border);display:flex;gap:12px;">
                    <button onclick="closeEditModal()" class="btn-back" style="flex:1;">Batal</button>
                    <button onclick="saveProductEdit(${product.id})" class="btn-gold" style="flex:1;">Simpan Perubahan</button>
                </div>
            </div>
        </div>`;

        document.body.insertAdjacentHTML('beforeend', modalHTML);

    } catch (e) {
        showToast('Gagal membuka form edit', 'error');
    }
}

function closeEditModal() {
    const modal = document.getElementById('editProductModal');
    if (modal) modal.remove();
}

async function saveProductEdit(id) {
    const title = document.getElementById('editTitle').value.trim();
    const price = document.getElementById('editPrice').value.trim();
    const size = document.getElementById('editSize').value.trim();
    const condition = document.getElementById('editCondition').value;
    const description = document.getElementById('editDescription').value.trim();

    if (!title || !price || !size) {
        showToast('Nama barang, harga, dan ukuran wajib diisi', 'error');
        return;
    }

    const data = {
        title: title,
        price: parseFloat(price),
        size: size,
        condition: condition,
        description: description || null,
    };

    try {
        const res = await fetch(`/products/${id}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify(data)
        });

        const result = await res.json();

        if (result.success) {
            closeEditModal();
            showToast('Barang berhasil diupdate!', 'success');
            setTimeout(() => openMyListings(), 600);
        } else {
            showToast(result.message || 'Gagal menyimpan perubahan', 'error');
        }
    } catch (e) {
        console.error(e);
        showToast('Terjadi kesalahan saat menyimpan', 'error');
    }
}

// ==================== DELETE PRODUCT ====================
async function deleteProduct(id) {
    if (!confirm('Yakin ingin menghapus barang ini? Tindakan ini tidak bisa dibatalkan.')) return;

    try {
        const res = await fetch(`/products/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });

        const result = await res.json();

        if (result.success) {
            showToast('Barang berhasil dihapus', 'success');
            openMyListings(); // refresh list
        } else {
            showToast(result.message || 'Gagal menghapus', 'error');
        }
    } catch (e) {
        showToast('Terjadi kesalahan saat menghapus', 'error');
    }
}

function renderOutfits(outfits) {
    const body = document.getElementById('rlRecBody');

    if (!outfits || outfits.length === 0) {
        body.innerHTML = `
            <div class="rl-rec-empty">
                <div class="rl-rec-empty-icon"><i class="fa-solid fa-shirt"></i></div>
                <div class="rl-rec-empty-title">No outfits found</div>
                <div class="rl-rec-empty-sub">Coba describe style kamu lebih spesifik.</div>
            </div>`;
        return;
    }

    const grid = document.createElement('div');
    grid.className = 'rl-outfits-grid';

    outfits.forEach(outfit => {
        const totalPrice = (outfit.items || []).reduce((sum, item) => sum + (item.price || 0), 0);
        const itemCount  = outfit.items?.length || 0;
        const imgClass   = `items-${Math.min(itemCount, 3)}`;

        // Build images row
        const imagesHtml = (outfit.items || []).slice(0, 3).map(item => `
            <div class="rl-outfit-img-wrap">
                ${item.image
                    ? `<img src="${item.image}" alt="${item.title}" loading="lazy">`
                    : `<div class="rl-outfit-img-placeholder"><i class="fa-solid fa-shirt"></i></div>`
                }
                <span class="rl-item-role-badge">${item.role || ''}</span>
            </div>`).join('');

        // Build items list
        const itemsHtml = (outfit.items || []).map(item => `
            <div class="rl-outfit-item-row" onclick="viewProductFromRec(${item.id})">
                ${item.image
                    ? `<img src="${item.image}" class="rl-outfit-item-thumb" alt="${item.title}">`
                    : `<div class="rl-outfit-item-thumb-placeholder"><i class="fa-solid fa-shirt"></i></div>`
                }
                <span class="rl-outfit-item-title">${item.title}</span>
                <span class="rl-outfit-item-price">Rp ${item.price?.toLocaleString('id-ID') || '—'}</span>
            </div>`).join('');

        const card = document.createElement('div');
        card.className = 'rl-outfit-card';
        card.innerHTML = `
            <div class="rl-outfit-images ${imgClass}">${imagesHtml}</div>
            <div class="rl-outfit-info">
                <div class="rl-outfit-vibe-row">
                    <div class="rl-outfit-name">${outfit.name}</div>
                    <div class="rl-outfit-occasion">${outfit.occasion}</div>
                </div>
                <div class="rl-outfit-vibe">${outfit.vibe}</div>
                <div class="rl-outfit-items">${itemsHtml}</div>
                <div class="rl-styling-tip">
                    <i class="fa-solid fa-lightbulb"></i>
                    ${outfit.styling_tip}
                </div>
                <div class="rl-outfit-total">
                    <span>${itemCount} items · Full look</span>
                    <span class="rl-outfit-total-price">Rp ${totalPrice.toLocaleString('id-ID')}</span>
                </div>
            </div>`;

        grid.appendChild(card);
    });

    body.innerHTML = '';
    body.appendChild(grid);
}

// Open product detail from recommendation card
function viewProductFromRec(productId) {
    closeRec();
    // Try to find and open the product in the main grid
    const product = products.find(p => p.id === productId);
    if (product) {
        setTimeout(() => openProductModal(product.id), 300);
    }
}
</script>
<script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.16.1/dist/echo.iife.js"></script>
<script>
    window.Echo = new Echo({
        broadcaster: 'reverb',
        key: '3jvn2ue8zijhjmvbqujz',
        wsHost: 'localhost',
        wsPort: 8080,
        wssPort: 8080,
        forceTLS: false,
        enabledTransports: ['ws', 'wss'],
    });
    console.log('Echo initialized:', window.Echo);
</script>

</body>
</html>