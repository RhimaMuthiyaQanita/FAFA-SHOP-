<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin — Fafa Shop')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Mulish:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Mulish', sans-serif; background: #f0f2f5; display: flex; }

        /* SIDEBAR */
        .admin-sidebar {
            width: 260px;
            background: #12172B;
            min-height: 100vh;
            position: fixed;
            top: 0; left: 0;
            display: flex;
            flex-direction: column;
            z-index: 100;
        }
        .sidebar-logo {
            padding: 24px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            border-bottom: 1px solid rgba(255,255,255,.1);
        }
        .sidebar-logo img {
            height: 70px;
            object-fit: contain;
            filter: brightness(0) invert(1);
        }
        .sidebar-logo span {
            color: white;
            font-weight: 800;
            font-size: .95rem;
            margin-top: 8px;
        }
        .sidebar-section {
            padding: 16px 20px 4px;
            font-size: .7rem;
            color: rgba(255,255,255,.4);
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 20px;
            color: rgba(255,255,255,.6);
            text-decoration: none;
            font-size: .875rem;
            font-weight: 600;
            transition: all .2s;
            margin: 2px 8px;
            border-radius: 8px;
        }
        .sidebar-menu a:hover { background: rgba(255,255,255,.08); color: white; }
        .sidebar-menu a.active { background: #E91E8C; color: white; }
        .sidebar-menu a .material-symbols-outlined { font-size: 1.2rem; }

        /* TOPBAR */
        .admin-topbar {
            background: white;
            padding: 14px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 1px 4px rgba(0,0,0,.06);
            margin-bottom: 24px;
            border-radius: 10px;
        }
        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: .875rem;
            color: #747474;
        }
        .breadcrumb a { color: #747474; text-decoration: none; }
        .breadcrumb span { color: #181818; font-weight: 600; }

        /* CONTENT */
        .admin-content {
            margin-left: 260px;
            padding: 24px 32px;
            min-height: 100vh;
            width: calc(100% - 260px);
        }

        /* CARDS */
        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 20px 24px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: 0 1px 4px rgba(0,0,0,.06);
        }
        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: #fce4f0;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .stat-icon .material-symbols-outlined { color: #E91E8C; font-size: 1.4rem; }

        /* TABLE */
        .card {
            background: white;
            border-radius: 10px;
            padding: 24px;
            box-shadow: 0 1px 4px rgba(0,0,0,.06);
        }
        table { width: 100%; border-collapse: collapse; }
        th {
            text-align: left;
            padding: 12px 16px;
            font-size: .8rem;
            color: #747474;
            font-weight: 700;
            border-bottom: 2px solid #f0f0f0;
        }
        td { padding: 12px 16px; font-size: .875rem; border-bottom: 1px solid #f5f5f5; vertical-align: middle; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #fafafa; }

        /* BADGES */
        .badge { padding: 5px 12px; border-radius: 20px; font-size: .75rem; font-weight: 700; }
        .badge-green  { background: #d1fae5; color: #065f46; }
        .badge-blue   { background: #dbeafe; color: #1e40af; }
        .badge-yellow { background: #fef3c7; color: #92400e; }
        .badge-red    { background: #fee2e2; color: #991b1b; }
        .badge-gray   { background: #f3f4f6; color: #374151; }
        .badge-purple { background: #ede9fe; color: #5b21b6; }

        /* BUTTONS */
        .btn-admin {
            background: #E91E8C;
            color: white;
            border: none;
            padding: 9px 20px;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-family: 'Mulish', sans-serif;
            font-size: .875rem;
            transition: background .2s;
        }
        .btn-admin:hover { background: #c0176f; color: white; }
        .btn-success {
            background: #16a34a;
            color: white;
            border: none;
            padding: 9px 20px;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-family: 'Mulish', sans-serif;
            font-size: .875rem;
        }
        .btn-success:hover { background: #15803d; color: white; }
        .btn-danger {
            background: #dc2626;
            color: white;
            border: none;
            padding: 7px 14px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            font-family: 'Mulish', sans-serif;
            font-size: .8rem;
        }
        .btn-outline {
            background: white;
            color: #333;
            border: 1px solid #ddd;
            padding: 7px 14px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-family: 'Mulish', sans-serif;
            font-size: .8rem;
        }

        /* FORM */
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-size: .85rem; font-weight: 700; color: #333; margin-bottom: 6px; }
        .form-group label span { color: #E91E8C; }
        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-family: 'Mulish', sans-serif;
            font-size: .875rem;
            outline: none;
            transition: border .2s;
        }
        .form-control:focus { border-color: #E91E8C; }
        textarea.form-control { resize: vertical; min-height: 100px; }

        /* SEARCH */
        .search-bar {
            display: flex;
            align-items: center;
            border: 1px solid #eee;
            border-radius: 8px;
            padding: 10px 16px;
            gap: 8px;
            margin-bottom: 16px;
            background: white;
        }
        .search-bar input {
            border: none;
            outline: none;
            font-family: 'Mulish', sans-serif;
            font-size: .875rem;
            width: 100%;
        }
    </style>
    @stack('styles')
</head>
<body>

{{-- SIDEBAR --}}
<div class="admin-sidebar">
    <div class="sidebar-logo">
        <img src="{{ asset('images/logo.png') }}" alt="Fafa Shop">
        <span>Admin Panel</span>
    </div>

    <div class="sidebar-menu" style="flex:1; padding:8px 0;">
        <div class="sidebar-section">Menu Utama</div>
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <span class="material-symbols-outlined">dashboard</span> Dashboard
        </a>
        <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products*') ? 'active' : '' }}">
            <span class="material-symbols-outlined">inventory_2</span> Produk
        </a>
        <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders*') ? 'active' : '' }}">
            <span class="material-symbols-outlined">shopping_basket</span> Pesanan
        </a>

        <div class="sidebar-section" style="margin-top:8px;">Lainnya</div>
        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <span class="material-symbols-outlined">logout</span> Logout
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">@csrf</form>
    </div>
</div>

{{-- MAIN CONTENT --}}
<div class="admin-content">

    {{-- TOPBAR --}}
    <div class="admin-topbar">
        <div class="breadcrumb">
            <a href="{{ route('admin.dashboard') }}">
                <span class="material-symbols-outlined" style="font-size:1.1rem; vertical-align:middle;">home</span>
            </a>
            @yield('breadcrumb')
        </div>
        <div style="display:flex; align-items:center; gap:16px;">
            <div style="background:#f0f2f5; padding:8px 16px; border-radius:8px; font-size:.875rem; display:flex; align-items:center; gap:6px;">
                <span class="material-symbols-outlined" style="font-size:1rem; color:#747474;">calendar_today</span>
                {{ now()->format('d M Y') }}
            </div>
            <span class="material-symbols-outlined" style="font-size:1.8rem; color:#747474;">account_circle</span>
        </div>
    </div>

    @if(session('success'))
    <div style="background:#d1fae5; color:#065f46; padding:12px 20px; border-radius:8px; margin-bottom:16px; font-size:.875rem; display:flex; align-items:center; gap:8px;">
        <span class="material-symbols-outlined" style="font-size:1.1rem;">check_circle</span>
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div style="background:#fee2e2; color:#991b1b; padding:12px 20px; border-radius:8px; margin-bottom:16px; font-size:.875rem; display:flex; align-items:center; gap:8px;">
        <span class="material-symbols-outlined" style="font-size:1.1rem;">error</span>
        {{ session('error') }}
    </div>
    @endif

    @yield('content')
</div>

@stack('scripts')
</body>
</html>
