<div class="app-menu navbar-menu">
    <!-- LOGO -->
    <div class="navbar-brand-box">
        <!-- Dark Logo-->
        <a href="index.html" class="logo logo-dark">
            <span class="logo-sm">
                <img src="{{ asset('images/logo-soccer-sidebar.png') }}" alt="" height="40">
            </span>
            <span class="logo-lg">
                <img src="{{ asset('images/logo-soccer-white.png') }}" alt="" height="90">
            </span>
        </a>
        <!-- Light Logo-->
        <a href="index.html" class="logo logo-light">
            <span class="logo-sm">
                <img src="{{ asset('images/logo-soccer-sidebar.png') }}" alt="" height="40">
            </span>
            <span class="logo-lg">
                <img src="{{ asset('images/logo-soccer-white.png') }}" alt="" height="90">
            </span>
        </a>
        <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover"
            id="vertical-hover">
            <i class="ri-record-circle-line"></i>
        </button>
    </div>

    <div id="scrollbar">
        <div class="container-fluid">

            <div id="two-column-menu">
            </div>
            <ul class="navbar-nav" id="navbar-nav">
                <li class="menu-title"><span data-key="t-menu">Menu</span></li>
                <li class="nav-item">
                    <a class="nav-link menu-link" href="{{ route('/') }}">
                        <i class="mdi mdi-home"></i> <span data-key="t-widgets">Home</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link menu-link" href="{{ route('dashboard.index') }}">
                        <i class="mdi mdi-desktop-mac"></i> <span data-key="t-widgets">Dashboard</span>
                    </a>
                </li>

                {{-- UNTUK ROLE SUPER ADMIN --}}
                @if (auth()->user()->role_id == 1)
                    <li class="nav-item">
                        <a class="nav-link menu-link" href="{{ route('users.index') }}">
                            <i class="mdi mdi-account"></i> <span data-key="t-widgets">Users</span>
                        </a>
                    </li>
                @endif

                <li class="nav-item">
                    <a class="nav-link menu-link" href="{{ auth()->user()->role_id == 3 ? route('tim.show', ['tim' => session('user')->tim_id ]) : route('tim.index') }}">
                        <i class="mdi mdi-security"></i> <span data-key="t-widgets">Tim</span>
                    </a>
                </li>

                {{-- <li class="nav-item">
                    <a class="nav-link menu-link" href="{{ route('pemain.index') }}">
                        <i class="mdi mdi-speedometer"></i> <span data-key="t-widgets">Pemain</span>
                    </a>
                </li> --}}
            </ul>

            {{-- UNTUK ROLE SUPER ADMIN DAN ADMIN --}}
            @if (auth()->user()->role_id != 3)
                <ul class="navbar-nav" id="navbar-nav">
                    <li class="menu-title"><span data-key="t-menu">Turnamen</span></li>
                    <li class="nav-item">
                        <a class="nav-link menu-link" href="{{ route('turnamen.index') }}">
                            <i class="mdi mdi-trophy"></i> <span data-key="t-widgets">Turnamen</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link menu-link" href="{{ route('pertandingan.index') }}">
                            <i class="mdi mdi-soccer"></i> <span data-key="t-widgets">Pertandingan</span>
                        </a>
                    </li>
                </ul>
            @endif

            {{-- START SETTING | ROLE SUPER ADMIN --}}

            @if (auth()->user()->role_id == 1)
                <ul class="navbar-nav" id="navbar-nav">
                    <li class="menu-title"><span data-key="t-menu">Setting</span></li>
                    <li class="nav-item">
                        <a class="nav-link menu-link" href="{{ route('jenis_turnamen.index') }}">
                            <i class="mdi mdi-trophy-award"></i> <span data-key="t-widgets">Jenis Turnamen</span>
                        </a>
                    </li>
                </ul>
            @endif

            {{-- END SETTING ADMIN --}}

            {{-- UNTUK ROLE USER, DAN ADMIN --}}
            {{-- @if (auth()->user()->role_id != 1)
                <li class="nav-item">
                    <a class="nav-link menu-link" href="{{ route('logout') }}">
                        <i class="mdi mdi-speedometer"></i> <span data-key="t-widgets">Logout</span>
                    </a>
                </li>
            @endif --}}

        </div>
        <!-- Sidebar -->
    </div>

    <div class="sidebar-background"></div>
</div>
