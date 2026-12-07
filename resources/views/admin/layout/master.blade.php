<!DOCTYPE html>
<html dir="ltr" lang="en">
<head>
    @include('admin.includes.head')
    <style>
        .page-breadcrumb nav[aria-label="breadcrumb"] { display: none !important; }

        /* Dropdown user */
        .topbar .nav-item.dropdown { position: relative; }
        .user-menu-custom {
            display: none;
            position: absolute;
            top: 100%;
            right: 0;
            left: auto;
            min-width: 200px;
            padding: 8px 0;
            background: #fff;
            border: 1px solid rgba(0, 0, 0, .15);
            border-radius: 4px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .2);
            z-index: 99999;
        }
        .user-menu-custom.open { display: block; }
        .user-menu-custom .dropdown-item,
        .user-menu-custom .dropdown-item-text { display: block; padding: 8px 20px; color: #3e5569; }
        .user-menu-custom .dropdown-item:hover { background: #f2f4f8; }
    </style>
    @yield('css')
</head>
<body>
    <div id="main-wrapper"
         data-theme="light"
         data-layout="vertical"
         data-navbarbg="skin5"
         data-sidebartype="full"
         data-sidebar-position="fixed"
         data-header-position="fixed"
         data-boxed-layout="full">

        @include('admin.includes.sidebar')

        @yield('content')
    </div>

    @include('admin.includes.scripts')

    <script>
        // Hapus sisa state lama dari versi sebelumnya
        try { localStorage.removeItem('sidebarHidden'); } catch (e) {}

        // Dropdown user (satu-satunya handler)
        document.addEventListener('click', function (e) {
            var menu = document.getElementById('user-dropdown-menu');
            if (!menu) return;

            if (e.target.closest('#user-dropdown-toggle')) {
                e.preventDefault();
                menu.classList.toggle('open');
            } else if (!e.target.closest('#user-dropdown-menu')) {
                menu.classList.remove('open');
            }
        });
    </script>

    @yield('js')
</body>
</html>