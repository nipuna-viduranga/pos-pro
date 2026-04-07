<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <title>POS Pro — Point of Sale</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --dark: #0f172a;
            --border: #e2e8f0;
            --bg: #f8fafc;
            --overlay: rgba(15, 23, 42, 0.82);
        }

        .session-modal-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: var(--overlay);
            display: none; align-items: center; justify-content: center;
            z-index: 10000;
            backdrop-filter: blur(8px);
        }

        .session-modal {
            background: #fff; width: 420px; border-radius: 20px;
            padding: 32px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25);
            text-align: center;
        }

        .session-modal-icon {
            width: 72px; height: 72px; background: #eef2ff;
            color: var(--primary); border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 32px; margin: 0 auto 20px;
        }

        .session-modal h2 { font-size: 20px; color: #1e293b; margin-bottom: 8px; }
        .session-modal p { color: #64748b; font-size: 14px; margin-bottom: 24px; line-height: 1.5; }
        .session-modal .form-group { text-align: left; margin-bottom: 20px; }
        .session-modal label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #475569; }
        .session-modal input {
            width: 100%; padding: 12px 16px; border: 2px solid #e2e8f0;
            border-radius: 12px; font-size: 18px; font-weight: 700;
            transition: all 0.2s;
        }
        .session-modal input:focus { border-color: var(--primary); outline: none; box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1); }
        .session-modal button {
            width: 100%; padding: 14px; background: var(--primary);
            color: #fff; border: none; border-radius: 12px;
            font-size: 15px; font-weight: 600; cursor: pointer;
            transition: 0.2s;
        }
        .session-modal button:hover { background: var(--primary-dark); transform: translateY(-1px); }

        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Inter', sans-serif; }
        body { background: var(--bg); height: 100vh; display: flex; flex-direction: column; overflow: hidden; }

        /* Top Bar */
        .pos-topbar {
            background: var(--dark);
            color: #fff;
            padding: 0 16px;
            height: 52px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-shrink: 0;
        }

        .pos-topbar-left { display: flex; align-items: center; gap: 16px; }
        .pos-logo { display: flex; align-items: center; gap: 8px; font-weight: 700; font-size: 16px; }
        .pos-logo-icon {
            width: 32px; height: 32px;
            background: linear-gradient(135deg, var(--primary), #0ea5e9);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 14px;
        }

        .pos-shortcuts { display: flex; gap: 8px; }
        .shortcut-badge {
            background: rgba(255,255,255,0.1);
            padding: 3px 8px;
            border-radius: 6px;
            font-size: 11px;
        }

        .pos-topbar-right { display: flex; align-items: center; gap: 10px; font-size: 13px; }

        /* POS Layout */
        .pos-container {
            display: grid;
            grid-template-columns: 1fr 400px;
            height: calc(100vh - 52px);
            overflow: hidden;
        }

        /* Left Panel — Products */
        .pos-left {
            display: flex;
            flex-direction: column;
            background: #fff;
            border-right: 1px solid var(--border);
        }

        .pos-search-bar {
            padding: 12px 16px;
            border-bottom: 1px solid var(--border);
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .search-input-wrap {
            flex: 1;
            position: relative;
        }

        #productSearch {
            width: 100%;
            border: 2px solid var(--border);
            border-radius: 10px;
            padding: 10px 14px 10px 38px;
            font-size: 14px;
            transition: border-color 0.2s;
            font-family: 'Inter', sans-serif;
        }

        #productSearch:focus { border-color: var(--primary); outline: none; }
        .search-icon { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #94a3b8; }

        .pos-categories {
            padding: 10px 16px;
            display: flex;
            gap: 6px;
            overflow-x: auto;
            border-bottom: 1px solid var(--border);
            flex-shrink: 0;
        }

        .pos-categories::-webkit-scrollbar { height: 3px; }
        .pos-categories::-webkit-scrollbar-thumb { background: var(--primary); border-radius: 3px; }

        .cat-btn {
            padding: 5px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            border: 1px solid var(--border);
            background: #fff;
            cursor: pointer;
            white-space: nowrap;
            transition: all 0.15s;
        }

        .cat-btn:hover, .cat-btn.active { background: var(--primary); color: #fff; border-color: var(--primary); }

        .products-grid {
            flex: 1;
            overflow-y: auto;
            padding: 16px;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 12px;
            align-content: start;
        }

        .product-card {
            background: #fff;
            border: 1.5px solid var(--border);
            border-radius: 12px;
            padding: 14px 12px;
            cursor: pointer;
            transition: all 0.2s;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .product-card:hover {
            border-color: var(--primary);
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(99,102,241,0.15);
        }

        .product-card.out-of-stock { opacity: 0.5; cursor: not-allowed; }

        .product-img {
            width: 56px; height: 56px;
            border-radius: 10px;
            object-fit: cover;
            margin: 0 auto 8px;
            display: flex; align-items: center; justify-content: center;
            background: linear-gradient(135deg, rgba(99,102,241,0.1), rgba(14,165,233,0.1));
            font-size: 24px;
        }

        .product-name {
            font-size: 12px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 4px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .product-price { font-size: 14px; font-weight: 800; color: var(--primary); }
        .product-stock { font-size: 10px; color: #94a3b8; margin-top: 2px; }

        .low-stock-badge {
            position: absolute;
            top: 6px; right: 6px;
            background: var(--warning);
            color: #fff;
            font-size: 9px;
            padding: 1px 5px;
            border-radius: 4px;
            font-weight: 700;
        }

        /* Right Panel — Cart */
        .pos-right {
            display: flex;
            flex-direction: column;
            background: #f8fafc;
        }

        .cart-header {
            padding: 14px 16px;
            background: #fff;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .cart-title { font-size: 15px; font-weight: 700; display: flex; align-items: center; gap: 8px; }
        .cart-count {
            background: var(--primary);
            color: #fff;
            font-size: 11px;
            padding: 2px 8px;
            border-radius: 10px;
        }

        .cart-items {
            flex: 1;
            overflow-y: auto;
            padding: 10px;
        }

        .cart-empty {
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #94a3b8;
            padding: 40px;
            text-align: center;
        }

        .cart-empty i { font-size: 48px; margin-bottom: 12px; display: block; }

        .cart-item {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 10px 12px;
            margin-bottom: 8px;
            display: grid;
            gap: 6px;
        }

        .cart-item-top { display: flex; align-items: flex-start; justify-content: space-between; }
        .cart-item-name { font-size: 13px; font-weight: 600; }
        .cart-item-price { font-size: 12px; color: #94a3b8; }
        .remove-btn {
            background: none;
            border: none;
            color: var(--danger);
            cursor: pointer;
            font-size: 14px;
            padding: 2px;
            line-height: 1;
        }

        .cart-item-bottom { display: flex; align-items: center; justify-content: space-between; }
        .qty-control { display: flex; align-items: center; gap: 8px; }
        .qty-btn {
            width: 26px; height: 26px;
            border: 1px solid var(--border);
            border-radius: 6px;
            background: #fff;
            cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            font-size: 14px;
            font-weight: 700;
            transition: all 0.15s;
        }

        .qty-btn:hover { background: var(--primary); color: #fff; border-color: var(--primary); }
        .qty-display { font-size: 14px; font-weight: 700; min-width: 30px; text-align: center; }

        .item-discount-input {
            width: 80px;
            border: 1px solid var(--border);
            border-radius: 6px;
            padding: 4px 8px;
            font-size: 12px;
            text-align: right;
        }

        .cart-item-subtotal { font-size: 14px; font-weight: 700; color: var(--primary); }

        /* Cart Footer — Totals */
        .cart-footer {
            padding: 12px 16px;
            background: #fff;
            border-top: 1px solid var(--border);
        }

        .totals-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 4px 0;
            font-size: 13px;
        }

        .totals-row .label { color: #64748b; }
        .totals-row .value { font-weight: 600; }
        .totals-divider { border-top: 1px solid var(--border); margin: 6px 0; }

        .grand-total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0 2px;
        }

        .grand-label { font-size: 14px; font-weight: 700; }
        .grand-value { font-size: 22px; font-weight: 800; color: var(--primary); }

        /* Discount & Tax Row */
        .extra-row {
            display: flex;
            gap: 8px;
            margin-top: 8px;
        }

        .extra-input-wrap { flex: 1; }
        .extra-input-wrap label { font-size: 10px; font-weight: 600; color: #64748b; display: block; margin-bottom: 3px; }
        .extra-input {
            width: 100%;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 6px 10px;
            font-size: 13px;
            font-family: 'Inter', sans-serif;
        }

        /* Customer Row */
        .customer-row { display: flex; gap: 8px; margin-top: 8px; }
        .customer-row input {
            flex: 1;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 7px 10px;
            font-size: 12px;
            font-family: 'Inter', sans-serif;
        }

        /* Checkout Button */
        .checkout-btn {
            margin-top: 10px;
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, var(--primary), #4f46e5);
            color: #fff;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 4px 14px rgba(99,102,241,0.3);
        }

        .checkout-btn:hover { transform: translateY(-1px); box-shadow: 0 8px 24px rgba(99,102,241,0.4); }
        .checkout-btn:disabled { opacity: 0.5; cursor: not-allowed; transform: none; }

        /* Payment Modal */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.6);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            backdrop-filter: blur(4px);
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.25s;
        }

        .modal-overlay.open { opacity: 1; pointer-events: all; }

        .modal {
            background: #fff;
            border-radius: 20px;
            padding: 28px;
            width: 420px;
            max-width: 95vw;
            transform: scale(0.9);
            transition: transform 0.25s;
            box-shadow: 0 25px 80px rgba(0,0,0,0.25);
        }

        .modal-overlay.open .modal { transform: scale(1); }

        .modal-title { font-size: 18px; font-weight: 800; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }

        .payment-methods { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; margin-bottom: 16px; }
        .pay-method-btn {
            padding: 12px;
            border: 2px solid var(--border);
            border-radius: 12px;
            background: #fff;
            cursor: pointer;
            text-align: center;
            font-size: 12px;
            font-weight: 600;
            transition: all 0.2s;
        }

        .pay-method-btn i { font-size: 20px; display: block; margin-bottom: 4px; }
        .pay-method-btn:hover, .pay-method-btn.selected {
            border-color: var(--primary);
            background: rgba(99,102,241,0.08);
            color: var(--primary);
        }

        .pay-amount-input {
            width: 100%;
            border: 2px solid var(--border);
            border-radius: 12px;
            padding: 14px 16px;
            font-size: 24px;
            font-weight: 800;
            text-align: center;
            font-family: 'Inter', sans-serif;
            transition: border-color 0.2s;
            margin-top: 10px;
        }

        .pay-amount-input:focus { border-color: var(--primary); outline: none; }

        .change-display {
            background: rgba(16,185,129,0.1);
            border-radius: 12px;
            padding: 14px;
            text-align: center;
            margin-top: 12px;
        }

        .change-label { font-size: 12px; color: #64748b; }
        .change-value { font-size: 28px; font-weight: 800; color: var(--success); }

        .modal-actions { display: grid; grid-template-columns: 1fr 2fr; gap: 10px; margin-top: 16px; }

        .modal-cancel {
            padding: 13px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: #fff;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.2s;
        }

        .modal-cancel:hover { background: #f1f5f9; }

        .modal-confirm {
            padding: 13px;
            background: linear-gradient(135deg, var(--success), #059669);
            color: #fff;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 700;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .modal-confirm:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(16,185,129,0.4); }
        .modal-confirm:disabled { opacity: 0.5; cursor: not-allowed; transform: none; }

        /* Search results dropdown */
        .search-results {
            position: absolute;
            top: 100%; left: 0; right: 0;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            max-height: 300px;
            overflow-y: auto;
            z-index: 100;
            display: none;
        }

        .search-results.show { display: block; }

        .search-result-item {
            padding: 10px 14px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 1px solid #f1f5f9;
            transition: background 0.15s;
        }

        .search-result-item:hover { background: #f8fafc; }
        .search-result-item:last-child { border-bottom: none; }
        .search-result-name { font-size: 13px; font-weight: 600; }
        .search-result-sku { font-size: 11px; color: #94a3b8; }
        .search-result-price { font-size: 14px; font-weight: 700; color: var(--primary); margin-left: auto; }

        /* Loading spinner */
        .spinner { display: inline-block; width: 16px; height: 16px; border: 2px solid rgba(255,255,255,0.3); border-top-color: #fff; border-radius: 50%; animation: spin 0.7s linear infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* Success screen */
        .success-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 99999;
            backdrop-filter: blur(8px);
        }

        .success-modal {
            background: #fff;
            border-radius: 20px;
            padding: 40px;
            text-align: center;
            width: 380px;
        }

        .success-icon { font-size: 64px; color: var(--success); display: block; margin-bottom: 12px; }
        .success-title { font-size: 22px; font-weight: 800; margin-bottom: 8px; }
        .success-change { font-size: 18px; color: #64748b; margin-bottom: 24px; }
        .change-big { font-size: 36px; font-weight: 900; color: var(--success); }

        /* Discount Toggle */
        .discount-toggle-wrap { display: flex; align-items: center; justify-content: space-between; margin-bottom: 3px; }
        .discount-toggle-group { display: flex; border: 1px solid var(--border); border-radius: 6px; overflow: hidden; height: 26px; }
        .toggle-btn {
            border: none;
            background: #fff;
            color: #94a3b8;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            padding: 0 8px;
            transition: all 0.15s;
        }
        .toggle-btn:hover { background: #f1f5f9; }
        .toggle-btn.active { background: var(--primary); color: #fff; }

        /* ===== POS RESPONSIVE REFINEMENTS ===== */
        @media (max-width: 1024px) {
            .pos-container { grid-template-columns: 1fr 340px; }
            .pos-shortcuts { display: none; }
        }

        @media (max-width: 768px) {
            body { padding-bottom: 60px; overflow: hidden; height: 100vh; }
            .pos-topbar-right span:not(#clock), .pos-topbar-right a { display: none; }
            .pos-container { display: block; height: calc(100vh - 112px); position: relative; }
            
            .pos-left, .pos-right { 
                position: absolute; inset: 0; 
                width: 100% !important; height: 100% !important; 
                display: none; border-right: none;
            }
            .pos-left.active, .pos-right.active { display: flex; }
            
            .products-grid { grid-template-columns: repeat(auto-fill, minmax(130px, 1fr)); padding: 10px; gap: 10px; }
            .product-card { padding: 10px 8px; border-radius: 10px; }
            .product-img { width: 44px; height: 44px; font-size: 20px; }
            
            .pos-mobile-tabs {
                display: flex; position: fixed; bottom: 0; left: 0; right: 0;
                height: 60px; background: #fff; border-top: 1px solid var(--border);
                z-index: 1000; justify-content: space-around; align-items: center;
                box-shadow: 0 -4px 12px rgba(0,0,0,0.05);
            }
            
            .m-tab-btn {
                flex: 1; height: 100%; display: flex; flex-direction: column;
                align-items: center; justify-content: center; gap: 4px;
                color: #64748b; font-size: 11px; font-weight: 600; cursor: pointer;
                transition: 0.2s; position: relative;
            }
            .m-tab-btn i { font-size: 20px; }
            .m-tab-btn.active { color: var(--primary); }
            .m-tab-btn .badge-count {
                position: absolute; top: 8px; right: 25%;
                background: var(--danger); color: #fff; padding: 2px 6px;
                border-radius: 10px; font-size: 9px; font-weight: 700;
                border: 2px solid #fff;
            }
            
            .cart-footer { padding: 12px; }
            .grand-value { font-size: 18px; }
            .checkout-btn { padding: 12px; font-size: 14px; }
            
            /* Full-screen modals on mobile */
            .modal { width: 100% !important; max-width: 100% !important; height: 100vh !important; border-radius: 0 !important; padding: 20px !important; display: flex; flex-direction: column; justify-content: center; transform: translateY(100%) !important; transition: transform 0.3s ease !important; }
            .modal-overlay.open .modal { transform: translateY(0) !important; }
            .modal-actions { grid-template-columns: 1fr; }
        }

        .m-tab-btn span { transition: transform 0.2s; }
        .m-tab-btn:active span { transform: scale(0.95); }
        
        @media (min-width: 769px) {
            .pos-mobile-tabs { display: none; }
            .pos-left, .pos-right { display: flex !important; position: static; }
        }
    </style>

</head>
<body>
    <!-- Top Bar -->
    <div class="pos-topbar">
        <div class="pos-topbar-left">
            <a href="{{ route('dashboard') }}" class="pos-logo" style="text-decoration: none; color: inherit;">
                <img src="{{ asset('images/logo.png') }}" style="width: 32px; height: 32px; border-radius: 8px;">
                POS Pro
            </a>
            <div class="pos-shortcuts">
                <span class="shortcut-badge"><kbd>F1</kbd> Search</span>
                <span class="shortcut-badge"><kbd>F2</kbd> Pay</span>
                <span class="shortcut-badge"><kbd>ESC</kbd> Clear</span>
            </div>
        </div>
        <div class="pos-topbar-right">
            <button onclick="toggleBluetooth()" id="btConnectBtn" style="background: rgba(99, 102, 241, 0.15); border: 1px solid rgba(99, 102, 241, 0.2); color: var(--primary); padding: 4px 12px; border-radius: 8px; font-size: 11px; font-weight: 600; cursor: pointer; transition: 0.2s; margin-right: 8px; display: flex; align-items: center; gap: 6px;">
                <i class="bi bi-bluetooth"></i> <span id="btStatusText">Connect Printer</span>
            </button>
            <button onclick="openCloseSessionModal()" style="background: rgba(239, 68, 68, 0.15); border: 1px solid rgba(239, 68, 68, 0.2); color: #fca5a5; padding: 4px 12px; border-radius: 8px; font-size: 11px; font-weight: 600; cursor: pointer; transition: 0.2s; margin-right: 8px;">
                <i class="bi bi-door-closed-fill"></i> Close Shift
            </button>
            <span><i class="bi bi-person-circle"></i> {{ auth()->user()->name }}</span>
            <span style="color: rgba(255,255,255,0.4)">|</span>
            <span><i class="bi bi-building"></i>
                {{ auth()->user()->branch?->name ?? 'Main Branch' }}
            </span>
            <span style="color: rgba(255,255,255,0.4)">|</span>
            <span id="clock" style="min-width: 70px;"></span>
            <a href="{{ route('dashboard') }}" style="color: rgba(255,255,255,0.7); text-decoration: none; margin-left: 8px; background: rgba(255,255,255,0.1); padding: 4px 10px; border-radius: 8px;">
                <i class="bi bi-grid-1x2"></i> Dashboard
            </a>
        </div>
    </div>

    <!-- POS Container -->
    <div class="pos-container">

        <!-- LEFT: Products Panel -->
        <div class="pos-left active" id="posLeftPanel">

            <div class="pos-search-bar">
                <div class="search-input-wrap">
                    <i class="bi bi-search search-icon"></i>
                    <input
                        type="text"
                        id="productSearch"
                        placeholder="Search by name, SKU, or scan barcode... (F1)"
                        autocomplete="off"
                        autofocus
                    >
                    <div class="search-results" id="searchResults"></div>
                </div>
            </div>

            <div class="pos-categories" id="categoryFilter">
                <button class="cat-btn active" data-cat="">All</button>
                @foreach(\App\Models\Category::orderBy('name')->get() as $cat)
                <button class="cat-btn" data-cat="{{ $cat->id }}">{{ $cat->name }}</button>
                @endforeach
            </div>

            <div class="products-grid" id="productsGrid">
                @foreach(\App\Models\Product::where('is_active', true)->with('category')->orderBy('name')->get() as $product)
                <div
                    class="product-card {{ $product->stock_quantity == 0 ? 'out-of-stock' : '' }}"
                    data-id="{{ $product->id }}"
                    data-name="{{ $product->name }}"
                    data-price="{{ $product->selling_price }}"
                    data-stock="{{ $product->stock_quantity }}"
                    data-cat="{{ $product->category_id }}"
                    onclick="addToCart({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->selling_price }}, {{ $product->stock_quantity }})"
                >
                    @if($product->is_low_stock && $product->stock_quantity > 0)
                    <div class="low-stock-badge">LOW</div>
                    @endif
                    <div class="product-img">
                        @if($product->image_path)
                            <img src="{{ asset('storage/'.$product->image_path) }}" style="width:100%; height:100%; object-fit:cover; border-radius:10px;">
                        @else
                            📦
                        @endif
                    </div>
                    <div class="product-name" title="{{ $product->name }}">{{ $product->name }}</div>
                    <div class="product-price">{{ currency() }}{{ number_format($product->selling_price, 2) }}</div>
                    <div class="product-stock">{{ $product->stock_quantity }} in stock</div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- RIGHT: Cart Panel -->
        <div class="pos-right" id="posRightPanel">

            <div class="cart-header">
                <div class="cart-title">
                    <i class="bi bi-cart3" style="color: var(--primary);"></i>
                    Current Order
                    <span class="cart-count" id="cartCount">0</span>
                </div>
                <button onclick="clearCart()" style="background:none; border:none; color: var(--danger); cursor:pointer; font-size:13px; font-weight:600;">
                    <i class="bi bi-trash3"></i> Clear
                </button>
            </div>

            <div class="cart-items" id="cartItems">
                <div class="cart-empty" id="cartEmpty">
                    <i class="bi bi-cart-x"></i>
                    <div style="font-weight: 600; font-size: 15px; margin-bottom: 4px;">Cart is empty</div>
                    <div style="font-size: 13px;">Click a product or scan a barcode to add items</div>
                </div>
            </div>

            <div class="cart-footer">
                <!-- Customer Info -->
                <div class="customer-row">
                    <input type="text" id="customerName" placeholder="Customer name (optional)">
                    <input type="text" id="customerPhone" placeholder="Phone (optional)">
                </div>

                <!-- Discount & Tax -->
                <div class="extra-row">
                    <div class="extra-input-wrap">
                        <div class="discount-toggle-wrap">
                            <label style="font-size: 10px; font-weight: 600; color: #64748b; margin-bottom: 0;">Discount</label>
                            <div class="discount-toggle-group">
                                <button type="button" class="toggle-btn active" id="orderDiscTypeFixed" onclick="setOrderDiscType('fixed')">{{ currency() }}</button>
                                <button type="button" class="toggle-btn" id="orderDiscTypePercent" onclick="setOrderDiscType('percent')">%</button>
                            </div>
                        </div>
                        <input type="number" class="extra-input" id="discountInput" placeholder="0.00" min="0" step="0.01" oninput="recalculate()" value="0">
                    </div>
                    <div class="extra-input-wrap">
                        <label>Tax (%)</label>
                        <input type="number" class="extra-input" id="taxRateInput" placeholder="0" min="0" max="100" step="0.1" oninput="recalculate()" value="0">
                    </div>
                </div>

                <div class="totals-divider"></div>

                <div class="totals-row">
                    <span class="label">Subtotal</span>
                    <span class="value" id="subtotalDisplay">{{ currency() }}0.00</span>
                </div>
                <div class="totals-row">
                    <span class="label">Discount</span>
                    <span class="value text-danger" id="discountDisplay">-{{ currency() }}0.00</span>
                </div>
                <div class="totals-row">
                    <span class="label">Tax</span>
                    <span class="value" id="taxDisplay">+{{ currency() }}0.00</span>
                </div>

                <div class="totals-divider"></div>

                <div class="grand-total-row">
                    <span class="grand-label">TOTAL</span>
                    <span class="grand-value" id="totalDisplay">{{ currency() }}0.00</span>
                </div>

                <button class="checkout-btn" id="checkoutBtn" onclick="openPayment()" disabled>
                    <i class="bi bi-credit-card-2-front"></i>
                    Process Payment <span id="checkoutTotal">{{ currency() }}0.00</span>
                </button>
                <div style="font-size: 10px; color: #94a3b8; text-align: center; padding: 10px 0; background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(8px); border-top: 1px solid var(--border); box-shadow: 0 -2px 10px rgba(0,0,0,0.02); margin-top: auto; position: sticky; bottom: 0; z-index: 100;">
                    The System Powered by <strong style="color: #64748b;">Creativedesigns - Nipuna Viduranga</strong>
                </div>
            </div>
        </div>
    </div>

    <!-- POS Mobile Tabs -->
    <div class="pos-mobile-tabs" id="posMobileTabs">
        <div class="m-tab-btn active" id="btnTabProducts" onclick="switchPosTab('products')">
            <i class="bi bi-box-seam"></i>
            <span>Catalog</span>
        </div>
        <div class="m-tab-btn" id="btnTabCart" onclick="switchPosTab('cart')">
            <i class="bi bi-cart3"></i>
            <span>Cart</span>
            <span class="badge-count" id="mCartCount">0</span>
        </div>
    </div>


    <!-- Payment Modal -->
    <div class="modal-overlay" id="paymentModal">
        <div class="modal">
            <div class="modal-title">
                <i class="bi bi-credit-card-fill" style="color: var(--primary);"></i>
                Process Payment
            </div>

            <div class="payment-methods">
                <button class="pay-method-btn selected" data-method="cash" onclick="selectPayMethod('cash')">
                    <i class="bi bi-cash-coin"></i> Cash
                </button>
                <button class="pay-method-btn" data-method="card" onclick="selectPayMethod('card')">
                    <i class="bi bi-credit-card"></i> Card
                </button>
                <button class="pay-method-btn" data-method="mixed" onclick="selectPayMethod('mixed')">
                    <i class="bi bi-wallet2"></i> Mixed
                </button>
            </div>

            <div style="text-align: center; color: #64748b; font-size: 13px; margin-bottom: 6px;">Amount Due</div>
            <div style="text-align: center; font-size: 28px; font-weight: 900; color: var(--primary);" id="modalTotal">{{ currency() }}0.00</div>

            <label style="font-size: 12px; color: #64748b; font-weight: 600; margin-top: 12px; display: block;">Amount Received</label>
            <input type="number" class="pay-amount-input" id="paidAmountInput" placeholder="0.00" step="0.01" min="0" oninput="calcChange()">

            <!-- Quick amounts -->
            <div style="display: flex; gap: 6px; margin-top: 8px; flex-wrap: wrap;" id="quickAmounts"></div>

            <div class="change-display" id="changeDisplay" style="display: none;">
                <div class="change-label">Change to Return</div>
                <div class="change-value" id="changeAmount">{{ currency() }}0.00</div>
            </div>

            <div class="modal-actions">
                <button class="modal-cancel" onclick="closePayment()">Cancel</button>
                <button class="modal-confirm" id="confirmPayBtn" onclick="processPayment()">
                    <i class="bi bi-check-circle-fill"></i> Confirm Payment
                </button>
            </div>
        </div>
    </div>

    <script>
    // ───────────────────────────────────────
    //  STATE
    // ───────────────────────────────────────
    let cart = {};
    let payMethod = 'cash';
    let orderDiscountType = 'fixed';
    const CSRF = document.querySelector('meta[name="csrf-token"]').content;

    function setOrderDiscType(type) {
        orderDiscountType = type;
        document.getElementById('orderDiscTypeFixed').classList.toggle('active', type === 'fixed');
        document.getElementById('orderDiscTypePercent').classList.toggle('active', type === 'percent');
        recalculate();
    }

    function setItemDiscType(id, type) {
        if (cart[id]) {
            cart[id].discount_type = type;
            renderCart();
        }
    }

    // ───────────────────────────────────────
    //  CLOCK
    // ───────────────────────────────────────
    function updateClock() {
        const now = new Date();
        document.getElementById('clock').textContent = now.toLocaleTimeString();
    }
    setInterval(updateClock, 1000);
    updateClock();

    // ───────────────────────────────────────
    //  KEYBOARD SHORTCUTS
    // ───────────────────────────────────────
    document.addEventListener('keydown', e => {
        if (e.key === 'F1') { e.preventDefault(); document.getElementById('productSearch').focus(); document.getElementById('productSearch').select(); }
        if (e.key === 'F2') { e.preventDefault(); if (Object.keys(cart).length > 0) openPayment(); }
        if (e.key === 'Escape') { closePayment(); document.getElementById('productSearch').blur(); }
    });

    // ───────────────────────────────────────
    //  PRODUCT SEARCH
    // ───────────────────────────────────────
    const searchInput = document.getElementById('productSearch');
    const searchResults = document.getElementById('searchResults');
    let searchTimeout;

    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimeout);
        const q = this.value.trim();
        if (!q) { searchResults.classList.remove('show'); return; }
        searchTimeout = setTimeout(() => doSearch(q), 250);
    });

    searchInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            const first = searchResults.querySelector('.search-result-item');
            if (first) first.click();
        }
    });

    document.addEventListener('click', e => {
        if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
            searchResults.classList.remove('show');
        }
    });

    async function doSearch(q) {
        try {
            const res = await fetch(`{{ route('pos.search') }}`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
                body: JSON.stringify({ q })
            });
            const products = await res.json();

            if (!products.length) {
                searchResults.innerHTML = `<div style="padding: 14px; text-align: center; color: #94a3b8; font-size: 13px;">No products found</div>`;
                searchResults.classList.add('show');
                return;
            }

            searchResults.innerHTML = products.map(p => `
                <div class="search-result-item" onclick="addToCart(${p.id}, '${escapeHtml(p.name)}', ${p.selling_price}, ${p.stock_quantity}); searchResults.classList.remove('show'); searchInput.value = '';">
                    <div>
                        <div class="search-result-name">${escapeHtml(p.name)}</div>
                        <div class="search-result-sku">SKU: ${p.sku || 'N/A'} ${p.barcode ? '· '+p.barcode : ''}</div>
                    </div>
                    <div class="search-result-price">{{ currency() }}${parseFloat(p.selling_price).toFixed(2)}</div>
                </div>
            `).join('');
            searchResults.classList.add('show');
        } catch(err) {}
    }

    // ───────────────────────────────────────
    //  CATEGORY FILTER
    // ───────────────────────────────────────
    document.getElementById('categoryFilter').addEventListener('click', e => {
        const btn = e.target.closest('.cat-btn');
        if (!btn) return;
        document.querySelectorAll('.cat-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        const catId = btn.dataset.cat;
        document.querySelectorAll('.product-card').forEach(card => {
            card.style.display = (!catId || card.dataset.cat == catId) ? '' : 'none';
        });
    });

    // ───────────────────────────────────────
    //  CART MANAGEMENT
    // ───────────────────────────────────────
    function addToCart(id, name, price, stock) {
        if (stock <= 0) { showAlert('Out of stock!', 'warning'); return; }

        if (cart[id]) {
            if (cart[id].qty >= stock) { showAlert(`Only ${stock} in stock!`, 'warning'); return; }
            cart[id].qty++;
        } else {
            cart[id] = { id, name, price: parseFloat(price), qty: 1, stock: parseInt(stock), discount: 0, discount_type: 'fixed' };
        }
        renderCart();

        // Flash the product card
        const card = document.querySelector(`.product-card[data-id="${id}"]`);
        if (card) { card.style.borderColor = '#6366f1'; setTimeout(() => card.style.borderColor = '', 400); }
    }

    function updateQty(id, delta) {
        if (!cart[id]) return;
        cart[id].qty += delta;
        if (cart[id].qty <= 0) { delete cart[id]; }
        else if (cart[id].qty > cart[id].stock) { cart[id].qty = cart[id].stock; }
        renderCart();
    }

    function removeItem(id) {
        delete cart[id];
        renderCart();
    }

    function updateItemDiscount(id, val) {
        if (cart[id]) cart[id].discount = parseFloat(val) || 0;
        recalculate();
    }

    function clearCart() {
        cart = {};
        renderCart();
        document.getElementById('discountInput').value = 0;
        document.getElementById('taxRateInput').value = 0;
        document.getElementById('customerName').value = '';
        document.getElementById('customerPhone').value = '';
    }

    function renderCart() {
        const ids = Object.keys(cart);
        const cartItems = document.getElementById('cartItems');
        const cartEmpty = document.getElementById('cartEmpty');
        const cartCount = document.getElementById('cartCount');

        cartCount.textContent = ids.reduce((s, id) => s + cart[id].qty, 0);

        if (!ids.length) {
            cartEmpty.style.display = 'flex';
            cartItems.querySelectorAll('.cart-item').forEach(el => el.remove());
            recalculate();
            return;
        }

        cartEmpty.style.display = 'none';

        // Remove items no longer in cart
        cartItems.querySelectorAll('.cart-item').forEach(el => {
            if (!cart[el.dataset.id]) el.remove();
        });

        ids.forEach(id => {
            const item = cart[id];
            let el = cartItems.querySelector(`.cart-item[data-id="${id}"]`);
            
            // Calculate item subtotal based on discount type
            let itemDiscountAmount = item.discount_type === 'percent' 
                ? (item.price * item.qty) * (item.discount / 100)
                : item.discount;
            const subtotal = ((item.price * item.qty) - itemDiscountAmount).toFixed(2);

            if (!el) {
                el = document.createElement('div');
                el.className = 'cart-item';
                el.dataset.id = id;
                cartItems.appendChild(el);
            }

            el.innerHTML = `
                <div class="cart-item-top">
                    <div>
                        <div class="cart-item-name">${escapeHtml(item.name)}</div>
                        <div class="cart-item-price">{{ currency() }}${item.price.toFixed(2)} each</div>
                    </div>
                    <button class="remove-btn" onclick="removeItem(${id})"><i class="bi bi-x-circle"></i></button>
                </div>
                <div class="cart-item-bottom">
                    <div class="qty-control">
                        <button class="qty-btn" onclick="updateQty(${id}, -1)">−</button>
                        <span class="qty-display">${item.qty}</span>
                        <button class="qty-btn" onclick="updateQty(${id}, 1)">+</button>
                    </div>
                    <div style="display: flex; align-items: center; gap: 6px;">
                        <div class="discount-toggle-group">
                            <button type="button" class="toggle-btn ${item.discount_type === 'fixed' ? 'active' : ''}" onclick="setItemDiscType(${id}, 'fixed')">{{ currency() }}</button>
                            <button type="button" class="toggle-btn ${item.discount_type === 'percent' ? 'active' : ''}" onclick="setItemDiscType(${id}, 'percent')">%</button>
                        </div>
                        <input type="number" class="item-discount-input" value="${item.discount}" min="0" step="0.01"
                            onchange="updateItemDiscount(${id}, this.value)">
                    </div>
                    <div class="cart-item-subtotal">{{ currency() }}${subtotal}</div>
                </div>
            `;
        });

        recalculate();
    }

    // ───────────────────────────────────────
    //  CALCULATIONS
    // ───────────────────────────────────────
    function recalculate() {
        const ids = Object.keys(cart);
        let subtotal = 0;
        
        ids.forEach(id => {
            const item = cart[id];
            let itemDiscount = item.discount_type === 'percent' 
                ? (item.price * item.qty) * (item.discount / 100) 
                : item.discount;
            subtotal += (item.price * item.qty) - itemDiscount;
        });

        const discInput = parseFloat(document.getElementById('discountInput').value) || 0;
        let discountAmount = orderDiscountType === 'percent' 
            ? subtotal * (discInput / 100) 
            : discInput;

        const taxRate = parseFloat(document.getElementById('taxRateInput').value) || 0;
        const tax = (subtotal - discountAmount) * taxRate / 100;
        const total = Math.max(0, subtotal - discountAmount + tax);

        document.getElementById('subtotalDisplay').textContent = '{{ currency() }}' + subtotal.toFixed(2);
        document.getElementById('discountDisplay').textContent = '-{{ currency() }}' + discountAmount.toFixed(2);
        document.getElementById('taxDisplay').textContent = '+{{ currency() }}' + tax.toFixed(2);
        document.getElementById('totalDisplay').textContent = '{{ currency() }}' + total.toFixed(2);
        document.getElementById('checkoutTotal').textContent = '{{ currency() }}' + total.toFixed(2);

        const btn = document.getElementById('checkoutBtn');
        btn.disabled = ids.length === 0 || total <= 0;

        return { subtotal, disc: discountAmount, tax, total };
    }

    // ───────────────────────────────────────
    //  PAYMENT MODAL
    // ───────────────────────────────────────
    function openPayment() {
        const { total } = recalculate();
        document.getElementById('modalTotal').textContent = '{{ currency() }}' + total.toFixed(2);
        document.getElementById('paidAmountInput').value = '';
        document.getElementById('changeDisplay').style.display = 'none';

        // Quick amount buttons
        const amounts = [Math.ceil(total), Math.ceil(total / 10) * 10, Math.ceil(total / 50) * 50, Math.ceil(total / 100) * 100];
        const uniqueAmounts = [...new Set(amounts.filter(a => a >= total))].slice(0, 4);
        document.getElementById('quickAmounts').innerHTML = uniqueAmounts.map(a =>
            `<button onclick="document.getElementById('paidAmountInput').value=${a}; calcChange();"
             style="flex: 1; padding: 7px; border: 1px solid var(--border); border-radius: 8px; background: #fff; cursor: pointer; font-size: 13px; font-weight: 600;">
             {{ currency() }}${a}</button>`
        ).join('');

        document.getElementById('paymentModal').classList.add('open');
        setTimeout(() => document.getElementById('paidAmountInput').focus(), 300);
    }

    function closePayment() {
        document.getElementById('paymentModal').classList.remove('open');
    }

    function selectPayMethod(method) {
        payMethod = method;
        document.querySelectorAll('.pay-method-btn').forEach(b => {
            b.classList.toggle('selected', b.dataset.method === method);
        });
        if (method === 'card') {
            const { total } = recalculate();
            document.getElementById('paidAmountInput').value = total.toFixed(2);
            calcChange();
        }
    }

    function calcChange() {
        const { total } = recalculate();
        const paid = parseFloat(document.getElementById('paidAmountInput').value) || 0;
        const change = paid - total;
        const display = document.getElementById('changeDisplay');
        const confirmBtn = document.getElementById('confirmPayBtn');

        if (paid > 0) {
            display.style.display = 'block';
            document.getElementById('changeAmount').textContent = '{{ currency() }}' + Math.max(0, change).toFixed(2);
            display.style.background = change >= 0 ? 'rgba(16,185,129,0.1)' : 'rgba(239,68,68,0.1)';
            document.getElementById('changeAmount').style.color = change >= 0 ? '#10b981' : '#ef4444';
        } else {
            display.style.display = 'none';
        }

        confirmBtn.disabled = paid < total;
    }

    async function processPayment() {
        const { total, disc, tax } = recalculate();
        const paid = parseFloat(document.getElementById('paidAmountInput').value);
        const change = Math.max(0, paid - total);

        const items = Object.values(cart).map(item => {
            let itemDiscountAmount = item.discount_type === 'percent' 
                ? (item.price * item.qty) * (item.discount / 100) 
                : item.discount;

            return {
                product_id: item.id,
                quantity: item.qty,
                unit_price: item.price,
                discount: itemDiscountAmount,
            };
        });

        const btn = document.getElementById('confirmPayBtn');
        btn.disabled = true;
        btn.innerHTML = '<div class="spinner"></div> Processing...';

        try {
            const res = await fetch(`{{ route('sales.store') }}`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
                body: JSON.stringify({
                    items,
                    customer_name: document.getElementById('customerName').value || null,
                    customer_phone: document.getElementById('customerPhone').value || null,
                    discount_amount: disc,
                    tax_amount: tax,
                    paid_amount: paid,
                    payment_method: payMethod,
                })
            });

            const result = await res.json();

            if (result.success) {
                closePayment();
                showSuccessScreen(result.invoice_no, change, result.sale_id);
                clearCart();
            } else {
                alert('Error: ' + (result.message || 'Payment failed.'));
            }
        } catch (err) {
            alert('Network error. Please try again.');
        } finally {
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-check-circle-fill"></i> Confirm Payment';
        }
    }

    // ───────────────────────────────────────
    //  SUCCESS SCREEN
    // ───────────────────────────────────────
    function showSuccessScreen(invoiceNo, change, saleId) {
        const overlay = document.createElement('div');
        overlay.className = 'success-overlay';
        overlay.innerHTML = `
            <div class="success-modal">
                <i class="bi bi-check-circle-fill success-icon"></i>
                <div class="success-title">Payment Complete!</div>
                <div class="success-change">Invoice: <strong>${invoiceNo}</strong></div>
                <div class="success-change">Change: <span class="change-big">{{ currency() }}${change.toFixed(2)}</span></div>
                <div style="display: flex; gap: 10px; margin-top: 8px; justify-content: center; flex-wrap: wrap;">
                    <button onclick="printSmart(${saleId})" 
                       style="padding: 10px 20px; background: var(--primary); color: #fff; border-radius: 10px; border:none; text-decoration: none; font-weight: 600; font-size: 14px; cursor:pointer;">
                        <i class="bi bi-printer"></i> Print Receipt
                    </button>
                    <a href="/sales/${saleId}/receipt" target="_blank" id="fallbackPrintLink" style="display:none;"></a>
                    <button onclick="this.closest('.success-overlay').remove()"
                        style="padding: 10px 20px; border: 1px solid var(--border); border-radius: 10px; background: #fff; cursor: pointer; font-weight: 600; font-size: 14px;">
                        New Sale
                    </button>
                </div>
            </div>
        `;
        document.body.appendChild(overlay);
        setTimeout(() => overlay.remove(), 8000);
    }

    // ───────────────────────────────────────
    //  UTILS
    // ───────────────────────────────────────
    function escapeHtml(str) {
        return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }
    </script>

    <!-- Session Start Modal -->
    <div class="session-modal-overlay" id="sessionStartOverlay">
        <div class="session-modal">
            <div class="session-modal-icon"><i class="bi bi-safe2-fill"></i></div>
            <h2>Start New Shift</h2>
            <p>Please enter the cash amount currently in your drawer to begin processing sales.</p>
            
            <div class="form-group">
                <label>Opening Balance ({{ currency() }})</label>
                <input type="number" id="openingBalanceInput" step="0.01" value="0.00" onfocus="this.select()">
            </div>
            
            <button onclick="startSession()">Open POS & Start Shift</button>
            <a href="{{ route('dashboard') }}" style="display: block; margin-top: 16px; text-decoration: none; color: #64748b; font-size: 13px; font-weight: 600; transition: 0.2s;" onmouseover="this.style.color='#1e293b'" onmouseout="this.style.color='#64748b'">
                <i class="bi bi-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </div>

    <!-- Session End Modal -->
    <div class="session-modal-overlay" id="sessionEndOverlay">
        <div class="session-modal" style="width: 480px;">
            <div class="session-modal-icon" style="background: #fef2f2; color: var(--danger);"><i class="bi bi-calendar-check-fill"></i></div>
            <h2>Close Current Shift</h2>
            <p>Verify your total cash in hand before closing the terminal.</p>
            
            <div style="background: #f8fafc; border-radius: 12px; padding: 16px; margin-bottom: 16px; text-align: left;">
                <div style="display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 8px;">
                    <span style="color: #64748b;">Opening Balance:</span>
                    <span id="summaryOpeningBalance" style="font-weight: 600;">{{ currency() }}0.00</span>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 8px;">
                    <span style="color: #64748b;">Total Cash Sales:</span>
                    <span id="summaryCashSales" style="font-weight: 600;">{{ currency() }}0.00</span>
                </div>
                <div style="height: 1px; background: #e2e8f0; margin: 10px 0;"></div>
                <div style="display: flex; justify-content: space-between; font-size: 15px; font-weight: 700; color: var(--primary);">
                    <span>Expected in Drawer:</span>
                    <span id="summaryExpectedBalance">{{ currency() }}0.00</span>
                </div>
            </div>

            <div class="form-group">
                <label>Actual Cash in Hand ({{ currency() }})</label>
                <input type="number" id="closingBalanceInput" step="0.01" value="0.00" onfocus="this.select()">
            </div>
            
            <div class="form-group">
                <label>Notes (Optional)</label>
                <textarea id="sessionNotes" style="width: 100%; border: 2px solid #e2e8f0; border-radius: 12px; padding: 10px; font-size: 13px; min-height: 60px; font-family: inherit;"></textarea>
            </div>
            
            <div style="display: flex; gap: 12px;">
                <button onclick="document.getElementById('sessionEndOverlay').style.display='none'" style="background: #f1f5f9; color: #475569; border:none; border-radius:12px; padding:12px; font-weight:600; cursor:pointer; flex: 1;">Cancel</button>
                <button onclick="endSession()" style="background: var(--danger); color:#fff; border:none; border-radius:12px; padding:12px; font-weight:600; cursor:pointer; flex: 2;">Finish & Close Shift</button>
            </div>
        </div>
    </div>

    <script>
    let activeSession = null;

    document.addEventListener('DOMContentLoaded', function() {
        checkSession();
    });

    async function checkSession() {
        try {
            const response = await fetch('{{ route("cash-sessions.check") }}');
            const data = await response.json();
            
            if (!data.has_active_session) {
                document.getElementById('sessionStartOverlay').style.display = 'flex';
                setTimeout(() => {
                    const input = document.getElementById('openingBalanceInput');
                    input.focus();
                    input.select();
                }, 300);
            } else {
                activeSession = data.session;
                document.getElementById('sessionStartOverlay').style.display = 'none';
            }
        } catch (error) {
            console.error('Session check failed', error);
        }
    }

    async function startSession() {
        const balanceInput = document.getElementById('openingBalanceInput');
        const balance = balanceInput.value;
        const btn = document.querySelector('#sessionStartOverlay button[onclick="startSession()"]');

        if (btn) { btn.disabled = true; btn.textContent = 'Starting...'; }

        try {
            const response = await fetch('{{ route("cash-sessions.start") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ opening_balance: parseFloat(balance) || 0 })
            });
            const data = await response.json();
            if (data.success) {
                // Directly update state and hide overlay — no re-check needed
                activeSession = data.session || { opening_balance: balance };
                document.getElementById('sessionStartOverlay').style.display = 'none';
                showAlert('Shift started! You can now process sales.', 'success');
            } else if (data.message === 'A session is already active.') {
                // Session exists, just hide the modal and fetch it
                document.getElementById('sessionStartOverlay').style.display = 'none';
                const checkRes = await fetch('{{ route("cash-sessions.check") }}');
                const checkData = await checkRes.json();
                if (checkData.session) activeSession = checkData.session;
            } else {
                let msg = data.message || 'Failed to start shift';
                if (data.errors) {
                    msg = Object.values(data.errors).flat().join('\n');
                }
                alert(msg);
                if (btn) { btn.disabled = false; btn.textContent = 'Open POS & Start Shift'; }
            }
        } catch (error) {
            alert('Network error. Please check your connection and try again.');
            if (btn) { btn.disabled = false; btn.textContent = 'Open POS & Start Shift'; }
        }
    }

    async function openCloseSessionModal() {
        // Don't block on activeSession being null — always try to fetch stats
        try {
            const response = await fetch('{{ route("cash-sessions.stats") }}');
            const data = await response.json();
            
            if (data.success) {
                document.getElementById('summaryOpeningBalance').textContent = '{{ currency() }}' + data.opening_balance.toLocaleString(undefined, {minimumFractionDigits: 2});
                document.getElementById('summaryCashSales').textContent = '{{ currency() }}' + data.cash_sales.toLocaleString(undefined, {minimumFractionDigits: 2});
                document.getElementById('summaryExpectedBalance').textContent = '{{ currency() }}' + data.expected_balance.toLocaleString(undefined, {minimumFractionDigits: 2});
                document.getElementById('closingBalanceInput').value = data.expected_balance.toFixed(2);
                document.getElementById('sessionEndOverlay').style.display = 'flex';
            } else {
                showAlert('No active shift found. Please start a shift first.', 'warning');
            }
        } catch (error) {
            console.error('Stats fetch failed', error);
            showAlert('Error connecting to shift service. Please try again.', 'warning');
        }
    }

    async function endSession() {
        const balance = document.getElementById('closingBalanceInput').value;
        const notes = document.getElementById('sessionNotes').value;
        const btn = document.querySelector('#sessionEndOverlay button[onclick="endSession()"]');

        if (btn) { btn.disabled = true; btn.textContent = 'Closing...'; }

        try {
            const response = await fetch('{{ route("cash-sessions.end") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ closing_balance: parseFloat(balance) || 0, notes: notes })
            });
            const data = await response.json();
            if (data.success) {
                activeSession = null;
                location.reload();
            } else {
                alert(data.message || 'Failed to close shift');
                if (btn) { btn.disabled = false; btn.textContent = 'Finish & Close Shift'; }
            }
        } catch (error) {
            alert('Error closing shift');
            if (btn) { btn.disabled = false; btn.textContent = 'Finish & Close Shift'; }
        }
    }

    function showAlert(msg, type = 'info') {
        const div = document.createElement('div');
        div.style.cssText = `position:fixed;top:70px;right:20px;padding:12px 20px;border-radius:10px;font-size:13px;font-weight:600;z-index:99999;background:${type === 'warning' ? '#fef3c7' : '#f0fdf4'};color:${type === 'warning' ? '#92400e' : '#065f46'};box-shadow:0 4px 20px rgba(0,0,0,0.15);`;
        div.textContent = msg;
        document.body.appendChild(div);
        setTimeout(() => div.remove(), 2500);
    }
      // ───────────────────────────────────────
    //  BLUETOOTH PRINTING
    // ───────────────────────────────────────
    let btDevice = null;
    let btCharacteristic = null;

    async function toggleBluetooth() {
        if (btDevice && btDevice.gatt.connected) {
            btDevice.gatt.disconnect();
            updateBTStatus(false);
            return;
        }

        try {
            btDevice = await navigator.bluetooth.requestDevice({
                filters: [{ services: ['000018f0-0000-1000-8000-00805f9b34fb'] }],
                optionalServices: ['000018f0-0000-1000-8000-00805f9b34fb']
            });

            const server = await btDevice.gatt.connect();
            const service = await server.getPrimaryService('000018f0-0000-1000-8000-00805f9b34fb');
            const characteristics = await service.getCharacteristics();
            btCharacteristic = characteristics.find(c => c.properties.write);

            if (!btCharacteristic) throw new Error('No write characteristic found');

            updateBTStatus(true);
            btDevice.addEventListener('gattserverdisconnected', () => updateBTStatus(false));

        } catch (err) {
            console.error('Bluetooth error:', err);
            showAlert('Could not connect: ' + err.message, 'danger');
        }
    }

    function updateBTStatus(connected) {
        const btn = document.getElementById('btConnectBtn');
        const text = document.getElementById('btStatusText');
        if (connected) {
            btn.style.background = 'rgba(16, 185, 129, 0.15)';
            btn.style.borderColor = 'rgba(16, 185, 129, 0.2)';
            btn.style.color = '#10b981';
            text.textContent = 'Printer Connected';
        } else {
            btn.style.background = 'rgba(99, 102, 241, 0.15)';
            btn.style.borderColor = 'rgba(99, 102, 241, 0.2)';
            btn.style.color = 'var(--primary)';
            text.textContent = 'Connect Printer';
            btCharacteristic = null;
        }
    }

    async function printSmart(saleId) {
        if (btCharacteristic) {
            try {
                // Fetch sale data for raw printing
                const res = await fetch(`/sales/${saleId}/json`);
                const sale = await res.json();
                await printBTReceipt(sale);
            } catch (err) {
                console.error('BT Print failed:', err);
                document.getElementById('fallbackPrintLink').click();
            }
        } else {
            // Fallback to standard window.print
            const link = document.getElementById('fallbackPrintLink');
            link.href = `/sales/${saleId}/receipt`;
            link.click();
        }
    }

    async function printBTReceipt(sale) {
        if (!btCharacteristic) return;

        const esc = {
            init: [0x1B, 0x40],
            center: [0x1B, 0x61, 0x01],
            left: [0x1B, 0x61, 0x00],
            bold: [0x1B, 0x45, 0x01],
            noBold: [0x1B, 0x45, 0x00],
            double: [0x1B, 0x21, 0x30],
            normal: [0x1B, 0x21, 0x00],
            feed: [0x1B, 0x64, 0x03],
            cut: [0x1D, 0x56, 0x41, 0x00],
            line: "\n"
        };

        const encoder = new TextEncoder();
        let commands = [];

        const add = (arr) => commands.push(...(Array.isArray(arr) ? arr : encoder.encode(arr)));

        add(esc.init);
        add(esc.center);
        add(esc.double);
        add(sale.shop_name + esc.line);
        add(esc.normal);
        add(sale.shop_address + esc.line);
        add("Tel: " + sale.shop_phone + esc.line);
        add("-".repeat(32) + esc.line);
        
        add(esc.left);
        add("Invoice: " + sale.invoice_no + esc.line);
        add("Date: " + sale.date + esc.line);
        add("Cashier: " + sale.cashier + esc.line);
        add("-".repeat(32) + esc.line);

        sale.items.forEach(item => {
            add(item.name.substring(0, 32) + esc.line);
            const qtyStr = item.qty + " x " + item.price.toFixed(2);
            const subtotalStr = (item.qty * item.price).toFixed(2);
            const spaces = 32 - qtyStr.length - subtotalStr.length;
            add(qtyStr + " ".repeat(Math.max(1, spaces)) + subtotalStr + esc.line);
        });

        add("-".repeat(32) + esc.line);
        add(esc.bold);
        const totalLabel = "TOTAL";
        const totalVal = sale.total.toFixed(2);
        const totalSpaces = 32 - totalLabel.length - totalVal.length;
        add(totalLabel + " ".repeat(Math.max(1, totalSpaces)) + totalVal + esc.line);
        add(esc.noBold);
        add("-".repeat(32) + esc.line);

        add(esc.center);
        add("THANK YOU!" + esc.line);
        add("Please visit again" + esc.line);
        add(esc.feed);
        add(esc.cut);

        // Send in chunks (some printers have small buffers)
        const data = new Uint8Array(commands);
        const chunkSize = 20;
        for (let i = 0; i < data.length; i += chunkSize) {
            await btCharacteristic.writeValue(data.slice(i, i + chunkSize));
        }
    }
    // ───────────────────────────────────────
    //  MOBILE TAB LOGIC
    // ───────────────────────────────────────
    function switchPosTab(tab) {
        if (window.innerWidth > 768) return;

        const left = document.getElementById('posLeftPanel');
        const right = document.getElementById('posRightPanel');
        const btnProducts = document.getElementById('btnTabProducts');
        const btnCart = document.getElementById('btnTabCart');

        if (tab === 'products') {
            left.classList.add('active');
            right.classList.remove('active');
            btnProducts.classList.add('active');
            btnCart.classList.remove('active');
        } else {
            left.classList.remove('active');
            right.classList.add('active');
            btnProducts.classList.remove('active');
            btnCart.classList.add('active');
        }
    }

    // Auto-switch mobile view logic could go into addToCart...
    // Let's modify the add to cart count badge for mobile
    const originalAddToCart = addToCart;
    window.addToCart = function(id, name, price, stock) {
        originalAddToCart(id, name, price, stock);
        // update mobile cart badge
        const count = cart.length;
        document.getElementById('mCartCount').textContent = count;
        
        // Optional: show a quick "Added" animation or toast on mobile
        if(window.innerWidth <= 768) {
            // maybe pulse the cart button?
            const btn = document.getElementById('btnTabCart');
            btn.classList.add('pulse-anim');
            setTimeout(() => btn.classList.remove('pulse-anim'), 500);
        }
    };
  </script>
  <style>
    @keyframes pulse-anim {
        0% { transform: scale(1); }
        50% { transform: scale(1.1); color: var(--primary); }
        100% { transform: scale(1); }
    }
    .pulse-anim { animation: pulse-anim 0.5s ease; }
  </style>
</body>
</html>

