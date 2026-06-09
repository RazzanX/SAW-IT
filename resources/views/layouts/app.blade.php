<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - SAW-IT</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --primary: #2E7D32; --primary-dark: #1B5E20; --primary-light: #4CAF50;
            --accent: #81C784; --accent-light: #C8E6C9; --bg: #f0f4f0;
            --surface: #ffffff; --text: #1a1a1a; --text-secondary: #555;
            --border: #ddd; --danger: #e53e3e; --warning: #ed8936; --info: #3182ce;
            --success: #38a169; --sidebar-w: 260px; --radius: 12px;
        }
        body { font-family: 'Inter', sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; display: flex; }

        /* Sidebar */
        .sidebar { width: var(--sidebar-w); background: linear-gradient(180deg, var(--primary-dark), var(--primary)); color: #fff; position: fixed; top: 0; left: 0; height: 100vh; overflow-y: auto; z-index: 100; transition: transform .3s; display: flex; flex-direction: column; }
        .sidebar-brand { padding: 24px 20px; text-align: center; border-bottom: 1px solid rgba(255,255,255,.15); }
        .sidebar-brand h1 { font-size: 1.5rem; font-weight: 700; letter-spacing: 1px; }
        .sidebar-brand small { font-size: .75rem; opacity: .8; display: block; margin-top: 4px; }
        .sidebar-nav { flex: 1; padding: 16px 12px; }
        .sidebar-nav .nav-label { font-size: .65rem; text-transform: uppercase; letter-spacing: 1.5px; opacity: .5; padding: 12px 12px 6px; }
        .sidebar-nav a { display: flex; align-items: center; gap: 12px; padding: 11px 16px; border-radius: 8px; color: rgba(255,255,255,.8); text-decoration: none; font-size: .9rem; transition: all .2s; margin-bottom: 2px; }
        .sidebar-nav a:hover, .sidebar-nav a.active { background: rgba(255,255,255,.15); color: #fff; }
        .sidebar-nav a i { width: 20px; text-align: center; font-size: .95rem; }
        .sidebar-user { padding: 16px 20px; border-top: 1px solid rgba(255,255,255,.15); display: flex; align-items: center; gap: 12px; }
        .sidebar-user .avatar { width: 36px; height: 36px; border-radius: 50%; background: var(--accent); display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: .85rem; color: var(--primary-dark); }
        .sidebar-user .info { flex: 1; }
        .sidebar-user .info .name { font-size: .85rem; font-weight: 600; }
        .sidebar-user .info .role { font-size: .7rem; opacity: .7; text-transform: capitalize; }

        /* Main */
        .main { margin-left: var(--sidebar-w); flex: 1; min-height: 100vh; }
        .topbar { background: var(--surface); padding: 16px 32px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid var(--border); position: sticky; top: 0; z-index: 50; }
        .topbar h2 { font-size: 1.15rem; font-weight: 600; }
        .topbar .breadcrumb { font-size: .8rem; color: var(--text-secondary); }
        .topbar-actions { display: flex; align-items: center; gap: 16px; }
        .btn-logout { background: none; border: 1px solid var(--danger); color: var(--danger); padding: 7px 16px; border-radius: 8px; cursor: pointer; font-size: .8rem; font-family: inherit; transition: all .2s; }
        .btn-logout:hover { background: var(--danger); color: #fff; }
        .content { padding: 28px 32px; }
        .mobile-toggle { display: none; background: none; border: none; font-size: 1.3rem; color: var(--primary); cursor: pointer; }

        /* Cards */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 28px; }
        .stat-card { background: var(--surface); border-radius: var(--radius); padding: 22px; border: 1px solid var(--border); transition: transform .2s, box-shadow .2s; }
        .stat-card:hover { transform: translateY(-3px); box-shadow: 0 8px 25px rgba(0,0,0,.08); }
        .stat-card .stat-icon { width: 44px; height: 44px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; margin-bottom: 14px; }
        .stat-card .stat-icon.green { background: var(--accent-light); color: var(--primary); }
        .stat-card .stat-icon.blue { background: #dbeafe; color: var(--info); }
        .stat-card .stat-icon.orange { background: #fed7aa; color: var(--warning); }
        .stat-card .stat-icon.red { background: #fecaca; color: var(--danger); }
        .stat-card .stat-value { font-size: 1.6rem; font-weight: 700; color: var(--text); }
        .stat-card .stat-label { font-size: .8rem; color: var(--text-secondary); margin-top: 4px; }

        /* Table */
        .card { background: var(--surface); border-radius: var(--radius); border: 1px solid var(--border); margin-bottom: 24px; overflow: hidden; }
        .card-header { padding: 18px 22px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; }
        .card-header h3 { font-size: 1rem; font-weight: 600; }
        .card-body { padding: 22px; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: .88rem; }
        th { background: #f7faf7; text-align: left; padding: 12px 16px; font-weight: 600; font-size: .78rem; text-transform: uppercase; letter-spacing: .5px; color: var(--text-secondary); border-bottom: 2px solid var(--border); white-space: nowrap; }
        td { padding: 12px 16px; border-bottom: 1px solid #f0f0f0; }
        tr:hover td { background: #f7faf7; }

        /* Buttons */
        .btn { display: inline-flex; align-items: center; gap: 6px; padding: 9px 18px; border-radius: 8px; font-size: .85rem; font-family: inherit; font-weight: 500; border: none; cursor: pointer; text-decoration: none; transition: all .2s; }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: var(--primary-dark); }
        .btn-success { background: var(--success); color: #fff; }
        .btn-warning { background: var(--warning); color: #fff; }
        .btn-danger { background: var(--danger); color: #fff; }
        .btn-info { background: var(--info); color: #fff; }
        .btn-sm { padding: 5px 12px; font-size: .78rem; }
        .btn-outline { background: transparent; border: 1px solid var(--border); color: var(--text); }
        .btn-outline:hover { border-color: var(--primary); color: var(--primary); }

        /* Forms */
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; font-size: .85rem; font-weight: 500; margin-bottom: 6px; color: var(--text); }
        .form-control { width: 100%; padding: 10px 14px; border: 1px solid var(--border); border-radius: 8px; font-size: .9rem; font-family: inherit; transition: border .2s; background: #fff; }
        .form-control:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(46,125,50,.12); }
        select.form-control { appearance: auto; }
        textarea.form-control { resize: vertical; min-height: 80px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .form-error { color: var(--danger); font-size: .78rem; margin-top: 4px; }

        /* Badge */
        .badge { display: inline-block; padding: 4px 10px; border-radius: 20px; font-size: .72rem; font-weight: 600; }
        .badge-success { background: #d4edda; color: #155724; }
        .badge-warning { background: #fff3cd; color: #856404; }
        .badge-info { background: #d1ecf1; color: #0c5460; }
        .badge-danger { background: #f8d7da; color: #721c24; }
        .badge-secondary { background: #e2e8f0; color: #4a5568; }

        /* Alert */
        .alert { padding: 14px 20px; border-radius: 8px; margin-bottom: 20px; font-size: .88rem; display: flex; align-items: center; gap: 10px; animation: slideIn .3s; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        @keyframes slideIn { from { opacity: 0; transform: translateY(-8px); } to { opacity: 1; transform: translateY(0); } }

        /* Filter bar */
        .filter-bar { display: flex; gap: 12px; align-items: flex-end; flex-wrap: wrap; margin-bottom: 20px; }
        .filter-bar .form-group { margin-bottom: 0; }

        /* Capacity bar */
        .capacity-bar { height: 8px; background: #e8e8e8; border-radius: 4px; overflow: hidden; }
        .capacity-bar .fill { height: 100%; border-radius: 4px; transition: width .5s; }

        /* Pagination */
        .pagination-wrap { display: flex; justify-content: center; padding: 16px; }
        .pagination-wrap nav { display: flex; gap: 4px; }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main { margin-left: 0; }
            .mobile-toggle { display: block; }
            .content { padding: 20px 16px; }
            .topbar { padding: 12px 16px; }
            .form-row { grid-template-columns: 1fr; }
            .stats-grid { grid-template-columns: 1fr 1fr; }
        }

        /* ================= PAGINATION FIX ================= */

        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 6px;
            padding: 20px;
            flex-wrap: wrap;
        }

        .pagination svg {
            width: 16px !important;
            height: 16px !important;
        }

        .pagination a,
        .pagination span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 36px;
            height: 36px;
            padding: 0 12px;
            border-radius: 8px;
            font-size: 14px;
            text-decoration: none;
        }

        .pagination .active span {
            background: var(--primary);
            color: white;
        }

        .pagination-wrap {
            padding: 16px;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <h1>🌴 SAW-IT</h1>
            <small>Sistem Monitoring Sawit</small>
        </div>
        <nav class="sidebar-nav">
            <div class="nav-label">Menu Utama</div>
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>

            @if(auth()->user()->isAdmin() || auth()->user()->isCeo())
            <div class="nav-label">Monitoring</div>
            <a href="{{ route('gudang.index') }}" class="{{ request()->routeIs('gudang.*') ? 'active' : '' }}">
                <i class="fas fa-warehouse"></i> Gudang
            </a>
            <a href="{{ route('laporan.index') }}" class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                <i class="fas fa-chart-bar"></i> Laporan
            </a>
            @endif

            @if(auth()->user()->isKaryawan())
            <div class="nav-label">Transaksi</div>
            <a href="{{ route('barang-masuk.index') }}" class="{{ request()->routeIs('barang-masuk.*') ? 'active' : '' }}">
                <i class="fas fa-arrow-down"></i> Input Barang Transit
            </a>
            <a href="{{ route('barang-keluar.index') }}" class="{{ request()->routeIs('barang-keluar.*') ? 'active' : '' }}">
                <i class="fas fa-arrow-up"></i> Input Barang Masuk
            </a>
            <a href="{{ route('pengiriman.index') }}" class="{{ request()->routeIs('pengiriman.*') ? 'active' : '' }}">
                <i class="fas fa-truck"></i> Input Barang Keluar
            </a>
            <a href="{{ route('produksi.index') }}" class="{{ request()->routeIs('produksi.*') ? 'active' : '' }}">
                <i class="fas fa-industry"></i> Produksi
            </a>
            @endif

            @if(auth()->user()->isAdmin())
            <div class="nav-label">Kelola</div>
            <a href="{{ route('lahan.index') }}" class="{{ request()->routeIs('lahan.*') ? 'active' : '' }}">
                <i class="fas fa-map-marked-alt"></i> Lahan
            </a>
            <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
                <i class="fas fa-users-cog"></i> Manajemen User
            </a>
            @endif
        </nav>
        <div class="sidebar-user">
            <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
            <div class="info">
                <div class="name">{{ auth()->user()->name }}</div>
                <div class="role">{{ auth()->user()->role }}</div>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="main">
        <header class="topbar">
            <div>
                <button class="mobile-toggle" onclick="document.getElementById('sidebar').classList.toggle('open')">
                    <i class="fas fa-bars"></i>
                </button>
                <h2>@yield('title', 'Dashboard')</h2>
            </div>
            <div class="topbar-actions">
                <span style="font-size:.8rem;color:var(--text-secondary)">{{ now()->translatedFormat('l, d M Y') }}</span>
                <form action="{{ route('logout') }}" method="POST" style="display:inline">
                    @csrf
                    <button type="submit" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Keluar</button>
                </form>
            </div>
        </header>

        <div class="content">
            @if(session('success'))
                <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
            @endif

            @yield('content')
        </div>
    </div>

    @yield('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', function(){
        function unformat(v){ if(v==null) return ''; return v.toString().replace(/\./g,'').replace(/,/g,'.').replace(/[^0-9\.\-]/g,''); }
        function formatDisplay(v){
            if(v==null) return '';
            var s = v.toString();
            s = s.replace(/[^0-9\.,]/g,'');
            var integer = '';
            var decimal = '';
            if (s.indexOf(',') > -1) {
                var parts = s.split(',');
                integer = parts[0].replace(/[^0-9]/g,'');
                decimal = parts.slice(1).join('').replace(/[^0-9]/g,'').slice(0,2);
            } else if (s.indexOf('.') > -1) {
                var parts = s.split('.');
                if (parts.length === 2 && parts[1].length <= 2) {
                    integer = parts[0].replace(/[^0-9]/g,'');
                    decimal = parts[1].replace(/[^0-9]/g,'').slice(0,2);
                } else {
                    integer = s.replace(/\./g,'').replace(/[^0-9]/g,'');
                    decimal = '';
                }
            } else {
                integer = s.replace(/[^0-9]/g,'');
            }
            integer = integer.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            if (decimal && !/^0+$/.test(decimal)) {
                return integer + ',' + decimal;
            }
            return integer;
        }

        function setCaretAfterDigits(el, targetDigits){
            try{
                var v = el.value;
                var digitCount = 0;
                var pos = v.length;
                for(var i=0;i<v.length;i++){
                    if(/\d/.test(v[i])) digitCount++;
                    if(digitCount === targetDigits){ pos = i+1; break; }
                }
                el.setSelectionRange(pos,pos);
            }catch(e){}
        }

        document.querySelectorAll('input.format-number').forEach(function(input){
            input.setAttribute('autocomplete', 'off');
            if (!input.hasAttribute('inputmode')) {
                input.setAttribute('inputmode', 'decimal');
            }
            if(input.value) input.value = formatDisplay(input.value);

            input.addEventListener('focus', function(){ try{ var v = unformat(input.value); input.value = v; }catch(e){} });
            input.addEventListener('blur', function(){ try{ input.value = formatDisplay(input.value); }catch(e){} });

            input.addEventListener('input', function(e){
                if(e.isComposing) return;
                try{
                    var val = input.value;
                    var caret = input.selectionStart || 0;
                    var digitsBefore = 0;
                    for(var i=0;i<caret;i++){ if(/\d/.test(val[i])) digitsBefore++; }
                    var raw = unformat(val);
                    if(raw === ''){ input.value = ''; return; }
                    var formatted = formatDisplay(raw);
                    input.value = formatted;
                    setCaretAfterDigits(input, digitsBefore);
                }catch(e){}
            });
        });

        document.querySelectorAll('form').forEach(function(form){
            form.addEventListener('submit', function(){
                form.querySelectorAll('input.format-number').forEach(function(input){
                    try{ input.value = unformat(input.value); }catch(e){}
                });
            });
        });
    });
    </script>
</body>
</html>
