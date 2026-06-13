<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GlowCare Dashboard</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script src="https://cdn.tailwindcss.com"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * { font-family: 'Inter', sans-serif; }

        body { margin: 0; padding: 0; background: #f6f7fb; }

        .layout { display: flex; min-height: 100vh; }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            background: white;
            border-right: 1px solid #edf2f7;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 24px 18px;
            position: fixed;
            left: 0; top: 0; bottom: 0;
            z-index: 100;
        }

        .main-wrapper {
            margin-left: 260px;
            width: calc(100% - 260px);
            overflow: visible;
        }

        /* LOGO */
        .logo-box {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 42px;
        }

        .logo-icon {
            width: 64px; height: 64px;
            border-radius: 22px;
            background: linear-gradient(to bottom right, #ff5ab1, #ff2d8d);
            display: flex; align-items: center; justify-content: center;
            color: white;
        }

        .logo-title { font-size: 22px; font-weight: 800; color: #ff4da0; line-height: 1; }
        .logo-sub   { font-size: 11px; letter-spacing: 4px; color: #64748b; margin-top: 8px; }

        /* MENU */
        .sidebar-menu {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 16px;
            border-radius: 16px;
            text-decoration: none;
            color: #475569;
            font-size: 15px;
            font-weight: 500;
            margin-bottom: 6px;
            transition: 0.25s;
        }

        .sidebar-menu svg { width: 20px; height: 20px; }
        .sidebar-menu:hover { background: #fff1f7; color: #ff2d8d; }
        .sidebar-active { background: #fff1f7; color: #ff2d8d; font-weight: 700; }

        /* Menu disabled (belum ada) */
        .sidebar-menu-disabled {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 16px;
            border-radius: 16px;
            text-decoration: none;
            color: #cbd5e1;
            font-size: 15px;
            font-weight: 500;
            margin-bottom: 6px;
            cursor: not-allowed;
        }
        .sidebar-menu-disabled svg { width: 20px; height: 20px; }
        .coming-soon {
            margin-left: auto;
            font-size: 10px;
            font-weight: 700;
            background: #f1f5f9;
            color: #94a3b8;
            padding: 2px 8px;
            border-radius: 20px;
        }

        /* NAVBAR */
        .navbar {
            height: 92px;
            background: #f6f7fb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            position: relative;
            z-index: 9999;
            overflow: visible;
        }

        .page-title    { font-size: 32px; font-weight: 800; color: #0f172a; line-height: 1; }
        .page-subtitle { margin-top: 8px; color: #94a3b8; font-size: 16px; }

        /* CONTENT */
        .content { padding: 0 28px 28px; position: relative; z-index: 1; overflow: visible; }

        /* PROFILE */
        .profile-dropdown-wrapper { position: relative; }

        .profile-box {
            background: white;
            border: none;
            height: 64px;
            padding: 0 18px;
            border-radius: 22px;
            display: flex;
            align-items: center;
            gap: 14px;
            cursor: pointer;
            box-shadow: 0 2px 10px rgba(15,23,42,0.03);
        }

        .profile-avatar {
            width: 44px; height: 44px;
            border-radius: 50%;
            background: linear-gradient(to bottom right, #ff5ab1, #ff2d8d);
        }

        .profile-name    { font-size: 15px; font-weight: 700; color: #0f172a; }
        .profile-chevron { width: 18px; height: 18px; color: #64748b; }

        .profile-menu {
            position: absolute;
            top: 78px; right: 0;
            width: 260px;
            background: white;
            border-radius: 24px;
            padding: 14px;
            box-shadow: 0 15px 40px rgba(15,23,42,0.12);
            display: none;
            z-index: 999999;
        }

        .profile-menu.show { display: block; }

        .profile-menu-header { padding: 8px 10px 14px; }
        .profile-menu-title  { font-size: 18px; font-weight: 800; color: #0f172a; }
        .profile-menu-email  { margin-top: 6px; font-size: 13px; color: #94a3b8; }
        .profile-divider     { height: 1px; background: #edf2f7; margin: 8px 0; }

        .profile-item {
            width: 100%;
            display: flex; align-items: center; gap: 12px;
            padding: 14px;
            border-radius: 16px;
            border: none;
            background: white;
            text-decoration: none;
            font-size: 15px; font-weight: 600;
            color: #0f172a;
            transition: 0.2s;
            cursor: pointer;
        }

        .profile-item svg { width: 18px; height: 18px; }
        .profile-item:hover { background: #fff1f7; color: #ff2d8d; }
        .logout-btn { color: #ff2d8d; font-weight: 700; }

        /* REFRESH BTN */
        .refresh-btn {
            background: #ff4fa3;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 14px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: 0.2s;
        }
        .refresh-btn:hover { background: #e91e7a; }
    </style>
</head>

<body>
<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div>
            <!-- LOGO -->
            <div class="logo-box">
                <div class="logo-icon">
                    <i data-lucide="sparkles"></i>
                </div>
                <div>
                    <div class="logo-title">GlowCare</div>
                    <div class="logo-sub">CLINIC</div>
                </div>
            </div>

            <!-- MENU -->
            <nav>

                {{-- Dashboard --}}
                <a href="{{ route('superadmin.dashboard') }}"
                   class="sidebar-menu {{ request()->routeIs('superadmin.dashboard') ? 'sidebar-active' : '' }}">
                    <i data-lucide="home"></i>
                    Dashboard
                </a>

                {{-- Reports --}}
                <a href="{{ route('superadmin.reports') }}"
                   class="sidebar-menu {{ request()->routeIs('superadmin.reports') ? 'sidebar-active' : '' }}">
                    <i data-lucide="file-text"></i>
                    Reports
                </a>
                <hr class="my-4">

<form id="etlForm"
      action="{{ route('superadmin.refresh-etl') }}"
      method="POST">

    @csrf

    <button id="etlBtn"
            type="submit"
            class="w-full bg-blue-500 hover:bg-blue-600 text-white px-4 py-3 rounded-xl transition duration-200">

        🔄 Refresh ETL

    </button>

</form>

<div id="etlMessage" class="hidden mt-3 text-center"></div>
@if(session('etl_success'))

<div
class="mt-3 bg-green-100 border border-green-300 text-green-700 p-3 rounded-xl text-center">

    ✅ ETL berhasil dijalankan

</div>
<div class="mt-3 text-center text-xs text-gray-500">

    ETL Terakhir:

    <br>

    {{ cache('last_etl', 'Belum pernah dijalankan') }}

</div>

@endif

                <!-- {{-- Menu belum tersedia — ditampilkan tapi tidak bisa diklik --}}
                <span class="sidebar-menu-disabled">
                    <i data-lucide="bar-chart-3"></i>
                    Analytics
                    <span class="coming-soon">Soon</span>
                </span> -->

                <!-- <span class="sidebar-menu-disabled">
                    <i data-lucide="receipt"></i>
                    Transactions
                    <span class="coming-soon">Soon</span>
                </span>

                <span class="sidebar-menu-disabled">
                    <i data-lucide="users"></i>
                    Customers
                    <span class="coming-soon">Soon</span>
                </span>

                <span class="sidebar-menu-disabled">
                    <i data-lucide="sparkles"></i>
                    Treatments
                    <span class="coming-soon">Soon</span>
                </span>

                <span class="sidebar-menu-disabled">
                    <i data-lucide="building-2"></i>
                    Branches
                    <span class="coming-soon">Soon</span>
                </span>

                <span class="sidebar-menu-disabled">
                    <i data-lucide="user-cog"></i>
                    Users
                    <span class="coming-soon">Soon</span>
                </span>

                <span class="sidebar-menu-disabled">
                    <i data-lucide="settings"></i>
                    Settings
                    <span class="coming-soon">Soon</span>
                </span> -->

            </nav>
        </div>

    </aside>

    <!-- MAIN -->
    <div class="main-wrapper">

        <!-- NAVBAR -->
        <div class="navbar">

            <div>
                <div class="page-title">
                    @yield('page-title', 'Dashboard Super Admin')
                </div>
                <div class="page-subtitle">
                    @yield('page-subtitle', 'Business Intelligence GlowCare Clinic')
                </div>
            </div>

            <div style="display:flex; align-items:center; gap:14px;">

                {{-- Flash success --}}
                @if(session('success'))
                    <div style="background:#dcfce7; color:#16a34a; padding:10px 16px; border-radius:12px; font-weight:600; font-size:13px;">
                        ✓ {{ session('success') }}
                    </div>
                @endif

  

                {{-- Profile --}}
                <div class="profile-dropdown-wrapper">
                    <button id="profileToggle" class="profile-box" type="button">
                        <div class="profile-avatar"></div>
                        <div class="profile-name">Super Admin</div>
                        <i data-lucide="chevron-down" class="profile-chevron"></i>
                    </button>

                    <div id="profileMenu" class="profile-menu">
                        <div class="profile-menu-header">
                            <div class="profile-menu-title">Super Admin</div>
                            <div class="profile-menu-email">superadmin@clinic.com</div>
                        </div>
                        <div class="profile-divider"></div>
                        <a href="#" class="profile-item">
                            <i data-lucide="user"></i>
                            <span>Profil Saya</span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="profile-item logout-btn">
                                <i data-lucide="log-out"></i>
                                <span>Logout</span>
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>

        <!-- PAGE CONTENT -->
        <div class="content">
            @yield('content')
        </div>

    </div>
</div>

<script>
    lucide.createIcons();

    const toggle = document.getElementById('profileToggle');
    const menu   = document.getElementById('profileMenu');

    toggle.addEventListener('click', function(e) {
        e.stopPropagation();
        menu.classList.toggle('show');
    });

    document.addEventListener('click', function(e) {
        if (!menu.contains(e.target) && !toggle.contains(e.target)) {
            menu.classList.remove('show');
        }
    });
</script>
@push('scripts')
<script>

document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('etlForm');
    const btn = document.getElementById('etlBtn');

    if(form){

        form.addEventListener('submit', function(){

            btn.disabled = true;

            btn.innerHTML =
                '⏳ Menjalankan ETL...';

            btn.classList.remove('bg-blue-500');
            btn.classList.add('bg-gray-500');

        });

    }

});

</script>
@endpush
</body>
</html>