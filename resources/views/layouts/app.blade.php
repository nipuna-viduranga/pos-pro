<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Powerful POS & Inventory Management System for modern retail businesses">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <title>@yield('title', 'Dashboard') — POS Pro</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --primary-light: #818cf8;
            --secondary: #0ea5e9;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --dark: #0f172a;
            --sidebar-bg: #0f172a;
            --sidebar-hover: rgba(99,102,241,0.15);
            --sidebar-active: rgba(99,102,241,0.25);
            --card-bg: #ffffff;
            --body-bg: #f1f5f9;
            --text-primary: #1e293b;
            --text-secondary: #64748b;
            --border-color: #e2e8f0;
            --shadow: 0 1px 3px rgba(0,0,0,0.05), 0 1px 2px rgba(0,0,0,0.1);
            --shadow-lg: 0 10px 40px rgba(0,0,0,0.08);
        }

        @keyframes pulse-red {
            0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); }
            70% { box-shadow: 0 0 0 10px rgba(239, 68, 68, 0); }
            100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
        }

        .notification-dropdown {
            position: absolute; top: calc(100% + 10px); right: 0;
            width: 320px; background: #fff; border-radius: 16px;
            box-shadow: var(--shadow-lg); border: 1px solid var(--border-color);
            display: none; flex-direction: column; z-index: 2000;
            overflow: hidden; animation: slideDown 0.2s ease-out;
        }

        .notification-dropdown.show { display: flex; }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .notification-header {
            padding: 16px; background: #f8fafc; border-bottom: 1px solid var(--border-color);
            display: flex; justify-content: space-between; align-items: center;
        }

        .notification-header h3 { font-size: 14px; font-weight: 700; color: var(--dark); }

        .notification-list { max-height: 350px; overflow-y: auto; }

        .notification-item {
            padding: 12px 16px; border-bottom: 1px solid #f1f5f9;
            display: flex; gap: 12px; transition: 0.2s; text-decoration: none;
        }
        .notification-item:hover { background: #f8fafc; }
        .notification-item:last-child { border-bottom: none; }

        .notification-item-icon {
            width: 40px; height: 40px; background: #fef2f2; color: var(--danger);
            border-radius: 10px; display: flex; align-items: center; justify-content: center;
            font-size: 18px; flex-shrink: 0;
        }

        .notification-item-content { flex: 1; min-width: 0; }
        .notification-item-title { font-size: 13px; font-weight: 600; color: var(--dark); margin-bottom: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .notification-item-desc { font-size: 12px; color: var(--text-secondary); }

        .badge-pulse {
            position: absolute; top: -2px; right: -2px;
            width: 10px; height: 10px; background: var(--danger);
            border-radius: 50%; border: 2px solid #fff;
            animation: pulse-red 2s infinite;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--body-bg);
            color: var(--text-primary);
            display: flex;
            min-height: 100vh;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: var(--sidebar-bg);
            display: flex;
            flex-direction: column;
            position: fixed;
            left: 0; top: 0; bottom: 0;
            z-index: 1000;
            transition: all 0.3s ease;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .sidebar::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-thumb { background: rgba(99,102,241,0.4); border-radius: 4px; }

        .sidebar-brand {
            padding: 24px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }

        .sidebar-brand-icon {
            width: 42px; height: 42px;
            background: #fff;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            padding: 2px;
        }

        .sidebar-brand-icon img {
            width: 100%; height: 100%; object-fit: cover; border-radius: 8px;
        }

        .sidebar-brand-text { color: #fff; font-weight: 700; font-size: 18px; line-height: 1; }
        .sidebar-brand-sub { color: rgba(255,255,255,0.4); font-size: 11px; font-weight: 400; }

        .sidebar-nav { padding: 12px 0; flex: 1; }

        .nav-label {
            padding: 6px 20px;
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: rgba(255,255,255,0.3);
            margin-top: 8px;
        }

        .nav-item {
            padding: 0 12px;
            margin: 1px 0;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            border-radius: 10px;
            color: rgba(255,255,255,0.6);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s ease;
            position: relative;
        }

        .nav-link:hover {
            background: var(--sidebar-hover);
            color: rgba(255,255,255,0.9);
            transform: translateX(2px);
        }

        .nav-link.active {
            background: var(--sidebar-active);
            color: var(--primary-light);
        }

        .nav-link.active::before {
            content: '';
            position: absolute;
            left: 0; top: 20%; bottom: 20%;
            width: 3px;
            background: var(--primary);
            border-radius: 0 3px 3px 0;
            left: -14px;
        }

        .nav-link i { font-size: 16px; width: 20px; text-align: center; }

        .nav-badge {
            margin-left: auto;
            background: var(--danger);
            color: #fff;
            font-size: 10px;
            padding: 2px 6px;
            border-radius: 10px;
            font-weight: 600;
        }

        .sidebar-user {
            padding: 16px 20px;
            border-top: 1px solid rgba(255,255,255,0.06);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-avatar {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 14px; font-weight: 600;
            flex-shrink: 0;
        }

        .user-name { color: #fff; font-size: 13px; font-weight: 600; }
        .user-role { color: rgba(255,255,255,0.4); font-size: 11px; }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            margin-left: 260px;
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* ===== TOPBAR ===== */
        .topbar {
            background: #fff;
            border-bottom: 1px solid var(--border-color);
            padding: 0 24px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: var(--shadow);
        }

        .topbar-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-primary);
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn-icon {
            width: 38px; height: 38px;
            border: 1px solid var(--border-color);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            color: var(--text-secondary);
            background: #fff;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
        }

        .btn-icon:hover { background: var(--body-bg); color: var(--primary); border-color: var(--primary); }

        .btn-icon-dark {
            width: 38px; height: 38px;
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            color: rgba(255,255,255,0.6);
            background: transparent;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
        }
        .btn-icon-dark:hover { background: rgba(239,68,68,0.15); color: #ef4444; border-color: rgba(239,68,68,0.3); }

        /* ===== PAGE CONTENT ===== */
        .page-content { padding: 24px; flex: 1; }

        /* ===== CARDS ===== */
        .card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .card-header {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #fff;
        }

        .card-title {
            font-size: 15px;
            font-weight: 700;
            color: var(--text-primary);
        }

        .card-body { padding: 20px; }

        /* ===== STAT CARDS ===== */
        .stat-card {
            background: #fff;
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 20px;
            display: flex;
            align-items: flex-start;
            gap: 16px;
            transition: all 0.3s ease;
            box-shadow: var(--shadow);
        }

        .stat-card:hover { transform: translateY(-2px); box-shadow: var(--shadow-lg); }

        .stat-icon {
            width: 48px; height: 48px;
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .stat-value { font-size: 28px; font-weight: 800; line-height: 1; margin-bottom: 4px; }
        .stat-label { font-size: 13px; color: var(--text-secondary); font-weight: 500; }
        .stat-trend { font-size: 12px; font-weight: 600; }

        /* ===== BUTTONS ===== */
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            box-shadow: 0 4px 14px rgba(99,102,241,0.3);
        }

        .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(99,102,241,0.4); color: #fff; }

        .btn-secondary {
            background: var(--body-bg);
            color: var(--text-primary);
            border: 1px solid var(--border-color);
            padding: 10px 20px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-secondary:hover { background: var(--border-color); color: var(--text-primary); }

        .btn-success { background: linear-gradient(135deg, #10b981, #059669); color: #fff; border: none; padding: 10px 20px; border-radius: 10px; font-size: 14px; font-weight: 600; cursor: pointer; transition: all 0.2s; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; }
        .btn-success:hover { transform: translateY(-1px); color: #fff; }

        .btn-danger { background: linear-gradient(135deg, #ef4444, #dc2626); color: #fff; border: none; padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.2s; display: inline-flex; align-items: center; gap: 6px; text-decoration: none; }
        .btn-danger:hover { transform: translateY(-1px); color: #fff; }

        .btn-sm { padding: 6px 12px !important; font-size: 12px !important; }

        /* ===== FORMS ===== */
        .form-control, .form-select {
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 14px;
            color: var(--text-primary);
            background: #fff;
            transition: all 0.2s;
            width: 100%;
            font-family: 'Inter', sans-serif;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(99,102,241,0.1);
        }

        .form-label { font-size: 13px; font-weight: 600; color: var(--text-primary); margin-bottom: 6px; display: block; }

        .form-group { margin-bottom: 18px; }

        /* ===== TABLES ===== */
        .table-container { overflow-x: auto; }

        table { width: 100%; border-collapse: collapse; }

        thead th {
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-secondary);
            padding: 12px 16px;
            border-bottom: 1px solid var(--border-color);
            text-align: left;
            background: var(--body-bg);
        }

        tbody td {
            padding: 14px 16px;
            border-bottom: 1px solid var(--border-color);
            font-size: 14px;
            color: var(--text-primary);
        }

        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover { background: #fafbfc; }

        /* ===== BADGES ===== */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .badge-success { background: rgba(16,185,129,0.1); color: #059669; }
        .badge-danger  { background: rgba(239,68,68,0.1);  color: #dc2626; }
        .badge-warning { background: rgba(245,158,11,0.1); color: #d97706; }
        .badge-info    { background: rgba(14,165,233,0.1);  color: #0284c7; }
        .badge-primary { background: rgba(99,102,241,0.1);  color: var(--primary-dark); }

        /* ===== ALERTS ===== */
        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 16px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success { background: rgba(16,185,129,0.1); color: #065f46; border-left: 4px solid #10b981; }
        .alert-danger  { background: rgba(239,68,68,0.1); color: #991b1b; border-left: 4px solid #ef4444; }
        .alert-warning { background: rgba(245,158,11,0.1); color: #92400e; border-left: 4px solid #f59e0b; }

        /* ===== GRID ===== */
        .grid { display: grid; gap: 20px; }
        .grid-2 { grid-template-columns: repeat(2, 1fr); }
        .grid-3 { grid-template-columns: repeat(3, 1fr); }
        .grid-4 { grid-template-columns: repeat(4, 1fr); }

        /* ===== UTILITY ===== */
        .text-primary-c { color: var(--primary) !important; }
        .text-success { color: var(--success) !important; }
        .text-danger  { color: var(--danger) !important; }
        .text-warning { color: var(--warning) !important; }
        .text-muted   { color: var(--text-secondary) !important; }
        .fw-700 { font-weight: 700; }
        .fw-600 { font-weight: 600; }
        .mb-4 { margin-bottom: 16px; }
        .mb-6 { margin-bottom: 24px; }
        .mt-4 { margin-top: 16px; }
        .flex { display: flex; }
        .items-center { align-items: center; }
        .justify-between { justify-content: space-between; }
        .gap-2 { gap: 8px; }
        .gap-3 { gap: 12px; }
        .gap-4 { gap: 16px; }

        /* ===== RESPONSIVE ===== */

        /* --- Tablet (≤1024px) --- */
        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-100%);
                position: fixed;
                z-index: 1050;
                transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0 !important; width: 100%; }
            .grid-4 { grid-template-columns: repeat(2, 1fr); }
            .topbar { padding: 10px 16px; }
            .topbar-right { gap: 8px; }
            #btStatusText { display: none; }
        }

        /* --- Mobile (≤768px) --- */
        @media (max-width: 768px) {
            body { padding-bottom: 70px; } /* Space for mobile nav */
            .grid-2, .grid-3 { grid-template-columns: 1fr; }
            .grid-4 { grid-template-columns: repeat(2, 1fr); }
            .card { border-radius: 12px; margin-bottom: 16px; }
            .topbar { padding: 10px 12px; height: 56px; }
            .topbar-title { font-size: 15px !important; }
            .topbar-right { gap: 4px; }
            .topbar-right .btn-primary { padding: 6px 10px; font-size: 12px; }
            .lang-switcher, .topbar-right .badge { display: none !important; }
            
            /* Responsive Forms in Index Pages */
            form.flex.gap-3.items-center { 
                flex-direction: column; 
                align-items: stretch; 
                gap: 12px !important; 
            }
            form.flex.gap-3.items-center > * { width: 100% !important; margin: 0 !important; }
            form.flex.gap-3.items-center .btn-primary, 
            form.flex.gap-3.items-center .btn-secondary { 
                padding: 12px !important; 
                justify-content: center; 
            }

            .table-container { 
                margin: 0 -12px; 
                padding: 0;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
                border: none;
            }
            table { min-width: 600px; }
            th, td { padding: 12px 10px !important; font-size: 13px !important; }
            
            .page-content { padding: 16px 12px; }
            footer { display: none; } 

            /* Global Modal Refinement */
            [style*="position:fixed"][style*="inset:0"] > div {
                width: 100% !important;
                max-width: 100% !important;
                height: 100% !important;
                border-radius: 0 !important;
                padding: 24px !important;
                display: flex;
                flex-direction: column;
                justify-content: center;
            }
            
            /* Compact Header on Mobile Index Pages */
            .flex.justify-between.items-center.mb-6 {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
                margin-bottom: 20px !important;
            }
            .flex.justify-between.items-center.mb-6 .btn-primary {
                width: 100%;
                justify-content: center;
                padding: 12px;
            }
        }

        /* --- Small Mobile (≤480px) --- */
        @media (max-width: 480px) {
            .grid-4, .grid-3, .grid-2 { grid-template-columns: 1fr; }
            .topbar-right .btn-primary span { display: none; } /* Show icon only if needed */
            .topbar-right .btn-primary i { margin: 0; }
        }

        /* Sidebar overlay */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.6);
            z-index: 1040;
            backdrop-filter: blur(4px);
            opacity: 0; transition: opacity 0.3s ease;
        }
        .sidebar-overlay.show { display: block; opacity: 1; }

        /* Mobile Bottom Nav */
        .mobile-nav {
            display: none;
            position: fixed;
            bottom: 16px; left: 16px; right: 16px;
            height: 64px;
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(12px);
            border-radius: 20px;
            z-index: 1000;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            border: 1px solid rgba(255,255,255,0.1);
            padding: 0 12px;
            align-items: center;
            justify-content: space-around;
        }

        @media (max-width: 768px) {
            .mobile-nav { display: flex; }
        }

        .m-nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            color: rgba(255,255,255,0.5);
            text-decoration: none;
            font-size: 10px;
            font-weight: 600;
            gap: 4px;
            transition: 0.2s;
            padding: 8px;
        }

        .m-nav-item i { font-size: 20px; }
        .m-nav-item.active { color: #fff; }
        .m-nav-item.active i { color: var(--primary-light); }

        .m-nav-pos {
            width: 52px; height: 52px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 24px;
            margin-top: -30px;
            box-shadow: 0 8px 20px rgba(99,102,241,0.4);
            border: 4px solid var(--body-bg);
        }

    </style>

    @stack('styles')
</head>
<body>
    <!-- Sidebar overlay for mobile -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

    <!-- Sidebar -->
    <nav class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="sidebar-brand-icon"><img src="{{ asset('images/logo.png') }}" alt="POS Pro"></div>
            <div>
                <div class="sidebar-brand-text">POS Pro</div>
                <div class="sidebar-brand-sub">Inventory & Sales</div>
            </div>
        </div>

        <div class="sidebar-nav">
            <div class="nav-label">{{ __('Main') }}</div>
            <div class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill"></i> {{ __('Dashboard') }}
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('pos') }}" class="nav-link {{ request()->routeIs('pos') ? 'active' : '' }}">
                    <i class="bi bi-cart3"></i> {{ __('Point of Sale') }}
                    <span class="nav-badge pulse" style="background: var(--success);">POS</span>
                </a>
            </div>

            <div class="nav-label">{{ __('Inventory') }}</div>
            <div class="nav-item">
                <a href="{{ route('products.index') }}" class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam"></i> {{ __('Products') }}
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('categories.index') }}" class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                    <i class="bi bi-tags"></i> {{ __('Categories') }}
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('suppliers.index') }}" class="nav-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
                    <i class="bi bi-truck"></i> {{ __('Suppliers') }}
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('purchases.index') }}" class="nav-link {{ request()->routeIs('purchases.*') ? 'active' : '' }}">
                    <i class="bi bi-receipt"></i> {{ __('Purchases (GRN)') }}
                </a>
            </div>

            <div class="nav-label">{{ __('Sales') }}</div>
            <div class="nav-item">
                <a href="{{ route('sales.index') }}" class="nav-link {{ request()->routeIs('sales.*') ? 'active' : '' }}">
                    <i class="bi bi-cash-stack"></i> {{ __('Invoice History') }}
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('refunds.index') }}" class="nav-link {{ request()->routeIs('refunds.*') ? 'active' : '' }}">
                    <i class="bi bi-arrow-return-left"></i> {{ __('Refunds') }}
                </a>
            </div>

            <div class="nav-label">{{ __('Analytics') }}</div>
            <div class="nav-item">
                <a href="{{ route('reports.daily') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart-fill"></i> {{ __('Reports') }}
                </a>
            </div>

            @if(auth()->user()->isAdmin())
            <div class="nav-label">{{ __('Administration') }}</div>
            <div class="nav-item">
                <a href="{{ route('branches.index') }}" class="nav-link {{ request()->routeIs('branches.*') ? 'active' : '' }}">
                    <i class="bi bi-building"></i> {{ __('Branches') }}
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <i class="bi bi-people-fill"></i> {{ __('Users') }}
                </a>
            </div>
            @endif
        </div>

        <div class="sidebar-user">
            @if(auth()->user()->avatar)
                <img src="{{ asset('storage/' . auth()->user()->avatar) }}" class="user-avatar" style="object-fit: cover; border: 2px solid rgba(255,255,255,0.1);">
            @else
                <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
            @endif
            <div style="flex:1; min-width:0;">
                <div class="user-name">{{ auth()->user()->name }}</div>
                <div class="user-role">{{ ucfirst(auth()->user()->role) }}</div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-icon-dark" title="Logout">
                    <i class="bi bi-box-arrow-right"></i>
                </button>
            </form>
        </div>
    </nav>

    <!-- Mobile Navigation -->
    <nav class="mobile-nav">
        <a href="{{ route('dashboard') }}" class="m-nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2{{ request()->routeIs('dashboard') ? '-fill' : '' }}"></i>
            <span>Home</span>
        </a>
        <a href="{{ route('products.index') }}" class="m-nav-item {{ request()->routeIs('products.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam{{ request()->routeIs('products.*') ? '-fill' : '' }}"></i>
            <span>Catalog</span>
        </a>
        <a href="{{ route('pos') }}" class="m-nav-pos">
            <i class="bi bi-cart3"></i>
        </a>
        <a href="{{ route('sales.index') }}" class="m-nav-item {{ request()->routeIs('sales.*') ? 'active' : '' }}">
            <i class="bi bi-receipt-cutoff{{ request()->routeIs('sales.*') ? '-fill' : '' }}"></i>
            <span>History</span>
        </a>
        <a href="javascript:void(0)" onclick="toggleSidebar()" class="m-nav-item">
            <i class="bi bi-list"></i>
            <span>Menu</span>
        </a>
    </nav>

    <!-- Main Content -->

    <div class="main-content">
        <!-- Topbar -->
        <header class="topbar">
            <div class="flex items-center gap-3">
                <button class="btn-icon" id="sidebarToggle" onclick="toggleSidebar()">
                    <i class="bi bi-list"></i>
                </button>
                <h1 class="topbar-title">@yield('title', 'Dashboard')</h1>
            </div>

            <div class="topbar-right">
                @if(session('active_branch_id'))
                <div class="badge badge-primary" style="padding: 6px 12px; flex-shrink: 0;">
                    <i class="bi bi-building me-1"></i>
                    {{ \App\Models\Branch::find(session('active_branch_id'))?->name ?? __('All Branches') }}
                </div>
                @endif

                <button onclick="toggleBluetooth()" id="btConnectBtn" style="background: var(--bg-surface); border: 1px solid var(--border-color); color: var(--primary-c); padding: 6px 14px; border-radius: 10px; font-size: 12px; font-weight: 700; cursor: pointer; transition: 0.2s; display: flex; align-items: center; gap: 8px; flex-shrink: 0; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
                    <i class="bi bi-bluetooth"></i> <span id="btStatusText">Connect Printer</span>
                </button>

                <div class="lang-switcher" style="display: flex; gap: 4px; background: var(--body-bg); padding: 4px; border-radius: 8px; border: 1px solid var(--border-color); flex-shrink: 0;">
                    <a href="{{ route('lang.switch', 'en') }}" class="btn-icon {{ app()->getLocale() == 'en' ? 'text-primary-c' : '' }}" style="width:34px; height:34px; font-weight:700; font-size:12px; border-color:transparent; background: {{ app()->getLocale() == 'en' ? '#fff' : 'transparent' }}; box-shadow: {{ app()->getLocale() == 'en' ? '0 2px 4px rgba(0,0,0,0.05)' : 'none' }}; border-radius:6px; text-decoration:none;">En</a>
                    <a href="{{ route('lang.switch', 'si') }}" class="btn-icon {{ app()->getLocale() == 'si' ? 'text-primary-c' : '' }}" style="width:34px; height:34px; font-weight:700; font-size:13px; border-color:transparent; background: {{ app()->getLocale() == 'si' ? '#fff' : 'transparent' }}; box-shadow: {{ app()->getLocale() == 'si' ? '0 2px 4px rgba(0,0,0,0.05)' : 'none' }}; border-radius:6px; text-decoration:none;">සිං</a>
                    <a href="{{ route('lang.switch', 'ta') }}" class="btn-icon {{ app()->getLocale() == 'ta' ? 'text-primary-c' : '' }}" style="width:34px; height:34px; font-weight:700; font-size:13px; border-color:transparent; background: {{ app()->getLocale() == 'ta' ? '#fff' : 'transparent' }}; box-shadow: {{ app()->getLocale() == 'ta' ? '0 2px 4px rgba(0,0,0,0.05)' : 'none' }}; border-radius:6px; text-decoration:none;">த</a>
                </div>

                <!-- Notifications -->
                @php
                    $lowStockProducts = \App\Models\Product::whereRaw('stock_quantity <= low_stock_threshold')
                        ->where('is_active', true)
                        ->orderBy('stock_quantity', 'asc')
                        ->take(5)
                        ->get();
                    $lowStockCount = \App\Models\Product::whereRaw('stock_quantity <= low_stock_threshold')
                        ->where('is_active', true)
                        ->count();
                @endphp

                <div style="position: relative; flex-shrink: 0;">
                    <button class="btn-icon" id="notificationBtn" onclick="toggleNotifications()">
                        <i class="bi bi-bell"></i>
                        @if($lowStockCount > 0)
                            <span class="badge-pulse"></span>
                        @endif
                    </button>

                    <div class="notification-dropdown" id="notificationDropdown">
                        <div class="notification-header">
                            <h3>{{ __('Stock Alerts') }}</h3>
                            @if($lowStockCount > 0)
                                <span class="badge badge-danger" style="font-size: 10px;">{{ $lowStockCount }} {{ __('Low') }}</span>
                            @endif
                        </div>
                        <div class="notification-list">
                            @forelse($lowStockProducts as $product)
                                <a href="{{ route('products.edit', $product->id) }}" class="notification-item">
                                    <div class="notification-item-icon">
                                        <i class="bi bi-exclamation-triangle"></i>
                                    </div>
                                    <div class="notification-item-content">
                                        <div class="notification-item-title">{{ $product->name }}</div>
                                        <div class="notification-item-desc">
                                            {{ __('Stock') }}: <span class="text-danger" style="font-weight: 700;">{{ $product->stock_quantity }}</span> 
                                            · {{ __('Min') }}: {{ $product->low_stock_threshold }}
                                        </div>
                                    </div>
                                </a>
                            @empty
                                <div style="padding: 32px 16px; text-align: center; color: var(--text-secondary);">
                                    <i class="bi bi-check2-circle" style="font-size: 24px; display: block; margin-bottom: 8px; color: var(--success);"></i>
                                    <div style="font-size: 13px; font-weight: 600;">{{ __('Everything in stock') }}</div>
                                    <div style="font-size: 11px;">{{ __('No products need restocking.') }}</div>
                                </div>
                            @endforelse
                        </div>
                        @if($lowStockCount > 0)
                            <a href="{{ route('products.index') }}" style="padding: 12px; text-align: center; font-size: 12px; font-weight: 600; color: var(--primary); text-decoration: none; border-top: 1px solid var(--border-color); background: #f8fafc;">
                                {{ __('View Inventory') }}
                            </a>
                        @endif
                    </div>
                </div>

                <a href="{{ route('pos') }}" class="btn-primary btn-sm">
                    <i class="bi bi-cart3"></i> {{ __('Open POS') }}
                </a>

                <a href="{{ route('profile.edit') }}" class="btn-icon" style="overflow: hidden;">
                    @if(auth()->user()->avatar)
                        <img src="{{ asset('storage/' . auth()->user()->avatar) }}" style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        <i class="bi bi-person-circle"></i>
                    @endif
                </a>
            </div>
        </header>

        <!-- Flash Messages -->
        <div style="padding: 0 24px; margin-top: 16px;">
            @if(session('success'))
            <div class="alert alert-success">
                <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
            </div>
            @endif
            @if($errors->any())
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <ul style="margin: 0; padding-left: 16px;">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
        </div>

        <!-- Page Content -->
        <main class="page-content">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer style="padding: 12px 24px; text-align: center; font-size: 11px; color: var(--text-secondary); border-top: 1px solid var(--border-color); background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(8px); position: sticky; bottom: 0; z-index: 50; margin-top: auto;">
            <div style="display: flex; align-items: center; justify-content: center; gap: 6px;">
                <i class="bi bi-cpu-fill" style="color: var(--primary); font-size: 14px;"></i>
                <span>The System Powered by <strong style="color: var(--text-primary);">Creativedesigns - Nipuna Viduranga</strong></span>
            </div>
        </footer>
    </div>

    @stack('scripts')
    <script>
        // ── Sidebar drawer (mobile) ──────────────────────
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const isOpen = sidebar.classList.toggle('open');
            overlay.classList.toggle('show', isOpen);
        }

        function closeSidebar() {
            document.getElementById('sidebar').classList.remove('open');
            document.getElementById('sidebarOverlay').classList.remove('show');
        }

        // Auto-close sidebar on nav link tap (mobile UX)
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 1024) closeSidebar();
            });
        });

        function toggleNotifications() {
            const dropdown = document.getElementById('notificationDropdown');
            dropdown.classList.toggle('show');
        }

        // Close dropdown when clicking outside
        window.onclick = function(event) {
            const dropdown = document.getElementById('notificationDropdown');
            const btn = document.getElementById('notificationBtn');
            if (dropdown && dropdown.classList.contains('show')) {
                if (btn && !btn.contains(event.target) && !dropdown.contains(event.target)) {
                    dropdown.classList.remove('show');
                }
            }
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
                // alert('Could not connect: ' + err.message);
            }
        }

        function updateBTStatus(connected) {
            const btn = document.getElementById('btConnectBtn');
            const text = document.getElementById('btStatusText');
            if (btn) {
                if (connected) {
                    btn.style.color = '#10b981';
                    if(text) text.textContent = 'Printer Connected';
                } else {
                    btn.style.color = 'var(--primary-c)';
                    if(text) text.textContent = 'Connect Printer';
                    btCharacteristic = null;
                }
            }
        }
    </script>
</body>
</html>

</body>
</html>
