
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard QRIS')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background:#f5f7fb; font-size:14px; }
        .sidebar {
            width:245px; position:fixed; inset:0 auto 0 0;
            background:#172033; color:white; padding:24px 15px;
            z-index:10;
        }
        .brand { font-size:21px; font-weight:700; padding:10px 12px 30px; }
        .sidebar a {
            display:flex; align-items:center; gap:12px;
            color:#aeb8ca; text-decoration:none; padding:12px 14px;
            border-radius:8px; margin-bottom:5px;
        }
        .sidebar a:hover,.sidebar a.active {
            background:#293956; color:white;
        }
        .sidebar a i { font-size:18px; }
        .main { margin-left:245px; padding:28px; }
        .topbar {
            background:white; padding:16px 22px; border-radius:12px;
            margin-bottom:24px; display:flex; justify-content:space-between;
            align-items:center;
        }
        .content-card {
            background:white; border:0; border-radius:12px;
            padding:22px; box-shadow:0 2px 12px rgba(0,0,0,.035);
        }
        .table th { background:#f7f8fc; color:#64748b; font-size:12px; white-space:nowrap; }
        .table td { vertical-align:middle; white-space:nowrap; }
        .table-responsive { overflow-x:auto; }
        .status {
            padding:5px 10px; border-radius:20px; font-size:11px;
            font-weight:600;
        }
        .success { background:#dcfce7; color:#15803d; }
        .pending { background:#fef3c7; color:#a16207; }
        .secondary { background:#e2e8f0; color:#475569; }
        @media(max-width:768px) {
            .sidebar { width:65px; padding:15px 7px; }
            .brand { font-size:0; padding:10px 5px 25px; }
            .sidebar a { justify-content:center; padding:13px 5px; font-size:0; }
            .sidebar a i { font-size:20px; }
            .main { margin-left:65px; padding:12px; }
        }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="brand">
        <i class="bi bi-qr-code"></i> QRIS PANEL
    </div>

    <small class="text-secondary px-3">MENU UTAMA</small>

    <a href="{{ route('admin.qris') }}"
       class="{{ request()->routeIs('admin.qris') ? 'active' : '' }}">
        <i class="bi bi-qr-code-scan"></i> QRIS
    </a>

    <a href="{{ route('admin.transactions') }}"
       class="{{ request()->routeIs('admin.transactions') ? 'active' : '' }}">
        <i class="bi bi-arrow-left-right"></i> Transaksi
    </a>

    <a href="{{ route('admin.settlement') }}"
       class="{{ request()->routeIs('admin.settlement') ? 'active' : '' }}">
        <i class="bi bi-wallet2"></i> Settlement
    </a>

    <a href="{{ route('admin.settings') }}"
       class="{{ request()->routeIs('admin.settings') ? 'active' : '' }}">
        <i class="bi bi-gear"></i> Pengaturan
    </a>
</aside>

<main class="main">
    <div class="topbar">
        <div>
            <strong>@yield('page-title', 'Dashboard')</strong>
            <div class="text-muted small">QRIS Management System</div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-person-circle fs-4"></i>
            <span>Administrator</span>
        </div>
    </div>

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>