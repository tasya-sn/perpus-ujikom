<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Siswa | PerpusGo</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --student-primary: #0ea5e9; --bg-body: #f8fafc; --sidebar-student: #0f172a; }
        body { font-family: 'Inter', sans-serif; background-color: var(--bg-body); margin: 0; display: flex; }
        .sidebar { width: 260px; height: 100vh; background: var(--sidebar-student); color: #94a3b8; position: fixed; display: flex; flex-direction: column; }
        .sidebar-brand { padding: 30px 25px; color: white; font-size: 22px; font-weight: 700; display: flex; align-items: center; gap: 10px; }
        .menu-item { padding: 12px 25px; display: flex; align-items: center; color: #94a3b8; text-decoration: none; margin: 4px 15px; border-radius: 10px; transition: 0.2s; }
        .menu-item:hover { background: #1e293b; color: white; }
        .menu-item.active { background: #0ea5e9; color: white; }
        .main-content { margin-left: 260px; width: 100%; padding: 30px 40px; box-sizing: border-box; }
        .card { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-brand"><i class="fas fa-graduation-cap"></i> PerpusGo</div>
        <div style="padding: 10px 25px; font-size: 11px; color: #475569; text-transform: uppercase;">Menu Utama</div>
        
        {{-- Menu Dashboard --}}
        <a href="/student/dashboard" class="menu-item {{ Request::is('student/dashboard') ? 'active' : '' }}">
            <i class="fas fa-th-large"></i> &nbsp; Dashboard
        </a>

        {{-- Menu Katalog Buku (Ditambahkan 'student/' agar aktif saat dibuka) --}}
        <a href="/student/katalog" class="menu-item {{ Request::is('student/katalog*') ? 'active' : '' }}">
            <i class="fas fa-search"></i> &nbsp; Katalog Buku
        </a>

        {{-- Menu Peminjaman (Ditambahkan '*' agar tetap aktif saat di halaman detail) --}}
        <a href="/student/history" class="menu-item {{ Request::is('student/history*') ? 'active' : '' }}">
            <i class="fas fa-book-reader"></i> &nbsp; Peminjaman
        </a>

        <div style="margin-top: auto; padding-bottom: 20px;">
            <a href="#" class="menu-item" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="fas fa-sign-out-alt"></i> &nbsp; Keluar
            </a>
            
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </div>
    </div>

    <div class="main-content">
        @yield('content')
    </div>
</body>
</html>