<!DOCTYPE html>
<html dir="ltr" lang="en">
<head>
    @include('admin.includes.head')
    <style>
    .left-sidebar, .page-wrapper { transition: left .25s ease, margin-left .25s ease; }
    .topbar .navbar-header { transition: width .25s ease; }

    @media (min-width: 768px) {
        #main-wrapper.sidebar-hidden .left-sidebar { left: -300px !important; }
        #main-wrapper.sidebar-hidden .page-wrapper { margin-left: 0 !important; }

        /* topbar saat sidebar disembunyikan: hanya logo kotak */
        #main-wrapper.sidebar-hidden .topbar .navbar-header { width: 65px !important; }
        #main-wrapper.sidebar-hidden .topbar .navbar-header .logo-text { display: none !important; }
    }
    .topbar .nav-item.dropdown { position: relative; }
    .user-menu-custom {
        display: none;
        position: absolute;
        top: 100%;
        right: 0;
        min-width: 200px;
        padding: 8px 0;
        background: #fff;
        border: 1px solid rgba(0,0,0,.15);
        border-radius: 4px;
        box-shadow: 0 4px 12px rgba(0,0,0,.2);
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
    <div id="main-wrapper">
        <script>
            try { if (localStorage.getItem('sidebarHidden') === '1')
                document.getElementById('main-wrapper').classList.add('sidebar-hidden'); } catch (e) {}
        </script>

        @navbar
        @endnavbar
        @include('admin.includes.sidebar')

        @yield('content')
    </div>

    @include('admin.includes.scripts')

    <script>
        document.addEventListener('click', function (e) {
            var menu = document.getElementById('user-dropdown-menu');
            if (!menu) return;

            if (e.target.closest('#user-dropdown-toggle')) {
                e.preventDefault();
                e.stopPropagation();
                menu.classList.toggle('open');
            } else if (!e.target.closest('#user-dropdown-menu')) {
                menu.classList.remove('open');
            }
        }, true);
    </script>
    
    <script>
        document.addEventListener('click', function (e) {
            var menu = document.getElementById('user-dropdown-menu');
            if (!menu) return;

            if (e.target.closest('#user-dropdown-toggle')) {
                e.preventDefault();
                var open = menu.classList.toggle('show');
                menu.style.display = open ? 'block' : '';
                menu.style.right = open ? '0' : '';
                menu.style.left = open ? 'auto' : '';
            } else if (!e.target.closest('#user-dropdown-menu')) {
                menu.classList.remove('show');
                menu.style.display = '';
            }
        });
    </script>

    @yield('js')
</body>
</html>