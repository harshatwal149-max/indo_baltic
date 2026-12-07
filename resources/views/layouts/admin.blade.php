<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#092c59">

    <title>@yield('title', 'Admin Panel | Indo Baltic Trade')</title>

    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6fa;
            color: #243247;
        }

        button, a {
            font: inherit;
        }

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 260px;
            background: #092c59;
            color: #fff;
            z-index: 1000;
            padding: 22px 16px;
            transition: width .3s ease, transform .3s ease;
            overflow-y: auto;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 10px 28px;
            border-bottom: 1px solid rgba(255, 255, 255, .15);
            margin-bottom: 24px;
        }

        .brand-logo {
            width: 43px;
            height: 43px;
            border-radius: 10px;
            background: #ffb900;
            color: #092c59;
            display: grid;
            place-items: center;
            font-size: 19px;
            font-weight: 900;
            flex-shrink: 0;
        }

        .brand-name {
            font-size: 16px;
            font-weight: 800;
            white-space: nowrap;
        }

        .brand-subtitle {
            font-size: 10px;
            letter-spacing: 3px;
            margin-top: 4px;
            color: #d4deeb;
        }

        .menu-label {
            padding: 0 12px;
            margin: 20px 0 10px;
            color: #9db0c8;
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 1.5px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 13px 14px;
            margin-bottom: 7px;
            color: #dce6f2;
            text-decoration: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
            transition: .2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #174778;
            color: #fff;
        }

        .sidebar a.active {
            border-left: 3px solid #ffb900;
        }

        .nav-icon {
            width: 22px;
            text-align: center;
            font-size: 17px;
            flex-shrink: 0;
        }

        .main {
            margin-left: 260px;
            min-height: 100vh;
            transition: margin-left .3s ease;
        }

        .topbar {
            height: 76px;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .04);
            position: sticky;
            top: 0;
            z-index: 500;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .hamburger {
            width: 42px;
            height: 42px;
            border: 1px solid #e5eaf0;
            background: #fff;
            border-radius: 8px;
            cursor: pointer;
            color: #092c59;
            font-size: 22px;
        }

        .topbar h2 {
            font-size: 19px;
            color: #092c59;
        }

        .admin-info {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .admin-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: #eaf0f7;
            color: #092c59;
            font-weight: 800;
        }

        .admin-name {
            font-size: 12px;
            font-weight: 700;
        }

        .admin-role {
            font-size: 10px;
            color: #8490a0;
            margin-top: 3px;
        }

        .content {
            padding: 30px;
        }

        .logout-btn {
            display: block;
            width: 100%;
            margin-top: 25px;
            padding: 13px;
            border: 1px solid rgba(255, 255, 255, .2);
            border-radius: 8px;
            color: #fff;
            background: rgba(255, 255, 255, .07);
            cursor: pointer;
            text-align: left;
            font-size: 13px;
            font-weight: 600;
        }

        .logout-btn:hover {
            background: #c63e3e;
        }

        .sidebar.collapsed {
            width: 82px;
        }

        .sidebar.collapsed .brand-name,
        .sidebar.collapsed .brand-subtitle,
        .sidebar.collapsed .menu-label,
        .sidebar.collapsed .nav-text {
            display: none;
        }

        .sidebar.collapsed .brand {
            justify-content: center;
            padding-left: 0;
            padding-right: 0;
        }

        .sidebar.collapsed a {
            justify-content: center;
            padding: 14px 5px;
        }

        .sidebar.collapsed .logout-btn {
            text-align: center;
            font-size: 0;
        }

        .sidebar.collapsed .logout-btn::after {
            content: "↪";
            font-size: 20px;
        }

        body.sidebar-collapsed .main {
            margin-left: 82px;
        }

        .overlay {
            display: none;
        }

        @media (max-width: 850px) {
            .sidebar {
                transform: translateX(-100%);
                width: 260px;
            }

            .sidebar.mobile-open {
                transform: translateX(0);
            }

            .main,
            body.sidebar-collapsed .main {
                margin-left: 0;
            }

            .sidebar.collapsed {
                width: 260px;
            }

            .sidebar.collapsed .brand-name,
            .sidebar.collapsed .brand-subtitle,
            .sidebar.collapsed .menu-label,
            .sidebar.collapsed .nav-text {
                display: block;
            }

            .sidebar.collapsed .brand {
                justify-content: flex-start;
            }

            .sidebar.collapsed a {
                justify-content: flex-start;
                padding: 13px 14px;
            }

            .sidebar.collapsed .logout-btn {
                text-align: left;
                font-size: 13px;
            }

            .sidebar.collapsed .logout-btn::after {
                content: none;
            }

            .overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(0, 0, 0, .45);
                z-index: 900;
            }
        }

        @media (max-width: 550px) {
            .topbar {
                padding: 0 15px;
                height: 66px;
            }

            .topbar h2 {
                font-size: 15px;
            }

            .admin-details {
                display: none;
            }

            .content {
                padding: 22px 15px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    @include('components.admin-sidebar')

    <div class="overlay" id="overlay"></div>

    <main class="main">

        <header class="topbar">

            <div class="topbar-left">
                <button type="button"
                    class="hamburger"
                    id="menuToggle"
                    aria-label="Toggle sidebar"
                    aria-expanded="true">
                    ☰
                </button>

                <h2>@yield('page-heading', 'Admin Panel')</h2>
            </div>

            <div class="admin-info">
                <div class="admin-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div class="admin-details">
                    <div class="admin-name">{{ auth()->user()->name }}</div>
                    <div class="admin-role">Administrator</div>
                </div>
            </div>

        </header>

        <section class="content">
            @yield('content')
        </section>

    </main>

    <script>
        const sidebar = document.getElementById('sidebar');
        const menuToggle = document.getElementById('menuToggle');
        const overlay = document.getElementById('overlay');

        function isMobile() {
            return window.innerWidth <= 850;
        }

        menuToggle.addEventListener('click', function() {
            if (isMobile()) {
                sidebar.classList.toggle('mobile-open');
                overlay.classList.toggle('show');

                menuToggle.setAttribute(
                    'aria-expanded',
                    sidebar.classList.contains('mobile-open')
                );
            } else {
                sidebar.classList.toggle('collapsed');

                document.body.classList.toggle(
                    'sidebar-collapsed',
                    sidebar.classList.contains('collapsed')
                );
            }
        });

        overlay.addEventListener('click', closeMobileMenu);

        function closeMobileMenu() {
            sidebar.classList.remove('mobile-open');
            overlay.classList.remove('show');
            menuToggle.setAttribute('aria-expanded', 'false');
        }

        window.addEventListener('resize', function() {
            if (!isMobile()) {
                closeMobileMenu();
            }
        });
    </script>

    @stack('scripts')

</body>
</html>
