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
            var btn = e.target.closest('#sidebar-toggle');
            if (!btn) return;
            e.preventDefault();
            var hidden = document.getElementById('main-wrapper').classList.toggle('sidebar-hidden');
            try { localStorage.setItem('sidebarHidden', hidden ? '1' : '0'); } catch (err) {}
        });
    </script>

    @yield('js')
</body>
</html>