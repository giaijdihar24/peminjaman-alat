<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PinjamAlat</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        * { box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; background: #f0f4ff; }

        /* Sidebar */
        .sidebar-link {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 12px; border-radius: 10px;
            color: #4b5563; font-size: 13.5px; font-weight: 500;
            text-decoration: none; transition: all 0.15s;
            white-space: nowrap;
        }
        .sidebar-link:hover { background: linear-gradient(135deg,#ede9fe,#dbeafe); color: #6d28d9; }
        .sidebar-link.active { background: linear-gradient(135deg,#6d28d9,#2563eb); color: #fff; box-shadow: 0 4px 12px rgba(109,40,217,0.25); }
        .sidebar-link.active i { color: #fff; }
        .sidebar-link i { width: 16px; text-align: center; flex-shrink: 0; }

        /* Badges */
        .badge { display: inline-flex; align-items: center; padding: 2px 10px; border-radius: 999px; font-size: 11px; font-weight: 600; }
        .badge-green  { background: #dcfce7; color: #15803d; }
        .badge-blue   { background: #dbeafe; color: #1d4ed8; }
        .badge-yellow { background: #fef9c3; color: #a16207; }
        .badge-red    { background: #fee2e2; color: #b91c1c; }
        .badge-gray   { background: #f3f4f6; color: #374151; }
        .badge-orange { background: #ffedd5; color: #c2410c; }

        /* Buttons */
        .btn-primary   { display: inline-flex; align-items: center; gap: 6px; background: linear-gradient(135deg,#7c3aed,#2563eb); color: #fff; padding: 8px 18px; border-radius: 10px; font-size: 13px; font-weight: 600; border: none; cursor: pointer; text-decoration: none; transition: all 0.15s; box-shadow: 0 4px 12px rgba(124,58,237,0.3); }
        .btn-primary:hover { opacity: 0.9; transform: translateY(-1px); }
        .btn-secondary { display: inline-flex; align-items: center; background: #fff; border: 1px solid #d1d5db; color: #374151; padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 500; cursor: pointer; text-decoration: none; transition: background 0.15s; }
        .btn-secondary:hover { background: #f9fafb; }
        .btn-danger    { display: inline-flex; align-items: center; background: #fef2f2; color: #dc2626; padding: 5px 12px; border-radius: 6px; font-size: 12px; font-weight: 500; border: none; cursor: pointer; text-decoration: none; transition: background 0.15s; }
        .btn-danger:hover { background: #fee2e2; }
        .btn-success   { display: inline-flex; align-items: center; background: #f0fdf4; color: #16a34a; padding: 5px 12px; border-radius: 6px; font-size: 12px; font-weight: 500; border: none; cursor: pointer; text-decoration: none; transition: background 0.15s; }
        .btn-success:hover { background: #dcfce7; }

        /* Card */
        .card { background: #fff; border-radius: 16px; border: 1px solid #e5e7eb; box-shadow: 0 2px 12px rgba(109,40,217,0.06); }

        /* Input */
        .input { width: 100%; border: 1px solid #d1d5db; border-radius: 8px; padding: 8px 12px; font-size: 13.5px; outline: none; transition: border 0.15s, box-shadow 0.15s; }
        .input:focus { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,0.1); }
        .label { display: block; font-size: 13px; font-weight: 500; color: #374151; margin-bottom: 4px; }

        /* Table */
        table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
        thead tr { background: #f9fafb; }
        th { text-align: left; padding: 10px 20px; font-size: 11px; font-weight: 600; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em; }
        td { padding: 12px 20px; color: #374151; border-top: 1px solid #f3f4f6; }
        tbody tr:hover { background: #fafafa; }

        /* Layout */
        .app-layout { display: flex; height: 100vh; overflow: hidden; }
        .sidebar { width: 220px; background: linear-gradient(180deg,#faf5ff 0%,#eff6ff 100%); border-right: 1px solid #e9d5ff; display: flex; flex-direction: column; flex-shrink: 0; }
        .main-content { flex: 1; overflow-y: auto; padding: 24px; }

        /* Filter tabs */
        .tab { padding: 7px 14px; border-radius: 8px; font-size: 13px; font-weight: 500; cursor: pointer; text-decoration: none; border: 1px solid #d1d5db; color: #4b5563; background: #fff; transition: all 0.15s; }
        .tab:hover { background: #f3f4f6; }
        .tab.active { background: #2563eb; color: #fff; border-color: #2563eb; }

        /* Search */
        .search-wrap { position: relative; }
        .search-wrap i { position: absolute; left: 10px; top: 50%; transform: translateY(-50%); color: #9ca3af; font-size: 12px; }
        .search-input { border: 1px solid #d1d5db; border-radius: 8px; padding: 7px 12px 7px 30px; font-size: 13px; outline: none; width: 220px; }
        .search-input:focus { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,0.1); }
    </style>
</head>
<body class="bg-gray-50 font-sans">
<div class="app-layout">
    {{-- Sidebar --}}
    <aside class="sidebar">
        <div style="padding:18px 16px; border-bottom:1px solid #e9d5ff;">
            <div style="display:flex; align-items:center; gap:10px;">
                <div style="width:36px;height:36px;background:linear-gradient(135deg,#7c3aed,#2563eb);border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 4px 10px rgba(124,58,237,0.3);">
                    <i class="fa-solid fa-wrench" style="color:#fff;font-size:14px;"></i>
                </div>
                <div>
                    <span style="font-weight:800;color:#111827;font-size:15px;">PinjamAlat</span>
                    <p style="font-size:10px;color:#8b5cf6;margin:0;">✨ Sistem Peminjaman</p>
                </div>
            </div>
        </div>
        <nav style="flex:1;padding:12px 10px;display:flex;flex-direction:column;gap:2px;">
            <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-gauge-high"></i> Dashboard
            </a>
            <a href="{{ route('alat.index') }}" class="sidebar-link {{ request()->routeIs('alat.*') ? 'active' : '' }}">
                <i class="fa-solid fa-toolbox"></i> Kelola Alat
            </a>
            <a href="{{ route('peminjaman.index') }}" class="sidebar-link {{ request()->routeIs('peminjaman.*') ? 'active' : '' }}">
                <i class="fa-solid fa-clipboard-list"></i> Peminjaman
            </a>
            <a href="{{ route('pengembalian.index') }}" class="sidebar-link {{ request()->routeIs('pengembalian.*') ? 'active' : '' }}">
                <i class="fa-solid fa-rotate-left"></i> Pengembalian
            </a>
            @if(auth()->user()->isAdmin())
            <a href="{{ route('pengguna.index') }}" class="sidebar-link {{ request()->routeIs('pengguna.*') ? 'active' : '' }}">
                <i class="fa-solid fa-users"></i> Pengguna
            </a>
            @endif
            @if(!auth()->user()->isPeminjam())
            <a href="{{ route('kategori.index') }}" class="sidebar-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                <i class="fa-solid fa-tags"></i> Kategori
            </a>
            <a href="{{ route('laporan.index') }}" class="sidebar-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-bar"></i> Laporan
            </a>
            @endif
        </nav>
        <div style="padding:10px;border-top:1px solid #e9d5ff;">
            <div style="display:flex;align-items:center;gap:8px;padding:8px 10px;margin-bottom:4px;background:linear-gradient(135deg,#faf5ff,#eff6ff);border-radius:10px;">
                <div style="width:30px;height:30px;background:linear-gradient(135deg,#7c3aed,#2563eb);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="fa-solid fa-user" style="color:#fff;font-size:11px;"></i>
                </div>
                <div style="min-width:0;">
                    <p style="font-size:12px;font-weight:700;color:#111827;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;margin:0;">{{ auth()->user()->nama }}</p>
                    <p style="font-size:11px;color:#8b5cf6;text-transform:capitalize;margin:0;">{{ auth()->user()->role }} 🎯</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="sidebar-link" style="width:100%;background:none;border:none;cursor:pointer;color:#ef4444;" onmouseover="this.style.background='#fef2f2'" onmouseout="this.style.background='none'">
                    <i class="fa-solid fa-right-from-bracket"></i> Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Content --}}
    <main class="main-content">
        @if(session('success'))
            <div style="margin-bottom:16px;background:#f0fdf4;border:1px solid #bbf7d0;color:#15803d;padding:12px 16px;border-radius:8px;font-size:13px;display:flex;align-items:center;gap:8px;">
                <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
            </div>
        @endif
        @if($errors->any())
            <div style="margin-bottom:16px;background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;padding:12px 16px;border-radius:8px;font-size:13px;">
                <ul style="margin:0;padding-left:16px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </main>
</div>
</body>
</html>
