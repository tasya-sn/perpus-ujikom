<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PerpusGo | Dashboard Admin</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* Reset & Global */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { display: flex; background-color: #f8fafc; min-height: 100vh; }
        
        /* Menghapus dekorasi link default agar tidak bentrok dengan Bootstrap */
        a { text-decoration: none; }

        /* Sidebar Styling */
        .sidebar { width: 260px; background-color: #0f172a; color: white; padding: 25px; flex-shrink: 0; display: flex; flex-direction: column; position: fixed; height: 100vh; z-index: 1000; }
        .logo { font-size: 24px; font-weight: 800; color: #3b82f6; margin-bottom: 35px; display: flex; align-items: center; gap: 10px; }
        .menu-label { font-size: 11px; color: #64748b; font-weight: 700; text-transform: uppercase; margin-bottom: 15px; margin-top: 25px; letter-spacing: 0.5px; }
        .menu-item { display: flex; align-items: center; gap: 12px; padding: 12px 15px; color: #94a3b8; text-decoration: none; border-radius: 10px; margin-bottom: 5px; transition: 0.3s; }
        .menu-item:hover, .menu-item.active { background: #1e293b; color: white; }
        .menu-item.active i { color: #3b82f6; }

        /* Main Content Styling */
        .main-content { flex-grow: 1; margin-left: 260px; padding: 0; width: calc(100% - 260px); }
        
        .header-nav { background: white; padding: 15px 30px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; }
        .search-wrapper { position: relative; width: 400px; }
        .search-wrapper i { position: absolute; left: 15px; top: 12px; color: #94a3b8; }
        .search-wrapper input { width: 100%; padding: 10px 15px 10px 45px; border-radius: 12px; border: 1px solid #e2e8f0; background: #f8fafc; outline: none; transition: 0.3s; }

        .admin-profile { display: flex; align-items: center; gap: 12px; }
        .admin-info { text-align: right; }
        .admin-name { font-weight: 600; color: #1e293b; font-size: 14px; display: block; }
        .admin-status { color: #10b981; font-size: 11px; font-weight: 600; }
        .avatar-box { width: 40px; height: 40px; background: #f1f5f9; border-radius: 10px; display: flex; align-items: center; justify-content: center; border: 1px solid #e2e8f0; }

        .content-body { padding: 30px; }

        .btn-logout { width: 100%; background: #ef4444; color: white; border: none; padding: 12px; border-radius: 10px; cursor: pointer; font-weight: 700; display: flex; align-items: center; justify-content: center; gap: 10px; margin-top: auto; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="logo"><i class="fas fa-book-reader"></i> PerpusGo</div>

        <div class="menu-label">Main Menu</div>
        <a href="{{ route('admin.dashboard') }}" class="menu-item {{ Request::is('admin/dashboard*') ? 'active' : '' }}"><i class="fas fa-chart-pie"></i> Dashboard</a>
        <a href="{{ route('admin.books') }}" class="menu-item {{ Request::is('admin/books*') ? 'active' : '' }}"><i class="fas fa-book"></i> Data Buku</a>
        <a href="{{ route('admin.member') }}" class="menu-item {{ Request::is('admin/member*') ? 'active' : '' }}"><i class="fas fa-users"></i> Data Anggota</a>

        <div class="menu-label">Transaksi</div>
        <a href="{{ route('admin.loans') }}" class="menu-item {{ Request::is('admin/loans*') ? 'active' : '' }}"><i class="fas fa-exchange-alt"></i> Peminjaman</a>
        <div style="margin-top: auto; padding-top: 20px;">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</button>
            </form>
        </div>
    </div>

    <div class="main-content">
        @if(View::hasSection('header'))
            <header class="header-nav">
                @yield('header')
                <div class="admin-profile">
                    <div class="admin-info">
                        <span class="admin-name">{{ Auth::user()->name ?? 'Admin' }}</span>
                        <span class="admin-status">● Online</span>
                    </div>
                    <div class="avatar-box"><i class="fas fa-user-shield"></i></div>
                </div>
            </header>
        @endif

        <div class="content-body">
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function adminLiveSearch() {
            let input = document.getElementById("globalSearch").value.toLowerCase();
            let rows = document.querySelectorAll("table tbody tr");
            rows.forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(input) ? "" : "none";
            });
        }
    </script>
</body>
</html>