<div class="logo-navbar">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-2 col-sm-5">
                <a href="{{ route('/') }}"><img src="{{ asset('images/logo-soccer.png') }}" alt="" width="200" height="80" class="img-logo-main"></a>
                {{-- <div class="logo">
                    <h2>GO-SOCCER</h2>
                </div> --}}
            </div>
            <div class="col-md-10 col-sm-7">
                <nav class="main-nav mt-2">
                    <ul>
                        <li class="nav-item"> <a href="{{ route('/') }}">Home</a></li>
                        {{-- <ul>
                                <li><a href="{{ route('/') }}">Home One</a></li>
                                <li><a href="{{ route('turnamen.indexFront') }}">Home Two</a></li>
                            </ul> --}}


                        <li class="nav-item drop-down"> <a href="#">Turnamen</a>
                            <ul>
                                <li><a href="{{ route('turnamen.indexFront') }}">Daftar Liga</a></li>
                                {{-- <li><a href="{{ route('matchresult') }}">Daftar Turnamen</a></li> --}}

                            </ul>
                        </li>
                        {{-- <li class="nav-item drop-down"> <a href="{{ route('upcomingmatch') }}">Pertandingan</a> --}}
                        {{-- <li class="nav-item drop-down"> <a href="#">Pertandingan</a>
                            <ul>
                                <li><a href="{{ route('upcomingmatch') }}">Pertandingan Yang Akan Datang</a></li>
                                <li><a href="{{ route('matchresult') }}">Hasil Pertandingan</a></li>
                                <li><a href="#">Pertandingan Yang Akan Datang</a></li>
                                <li><a href="#">Hasil Pertandingan</a></li>
                                <li><a href="#">Match Result Two</a></li>
                                <li><a href="#">Match Result Three</a></li>
                                <li><a href="#">Match Details</a></li>
                            </ul>
                        </li> --}}


                        {{-- <li class="nav-item"> <a href="{{ route('news') }}">News</a> --}}
                        {{-- <li class="nav-item"> <a href="#">News</a> --}}


                        {{-- <li class="nav-item drop-down"> <a href="#">Tim</a>
                            <li class="nav-item drop-down"> <a href="{{ route('team_one') }}">Tim</a>
                            <ul>
                                <li><a href="{{ route('team_one') }}">Team One</a></li>
                                <li><a href="#">Team Two</a></li>
                                <li><a href="#">Team Three</a></li>
                                <li><a href="#">Team Four</a></li>
                                <li><a href="#">Team Details</a></li>
                                <li><a href="{{ route('staff_details') }}">Staff Details</a></li>
                            </ul>
                        </li> --}}


                        {{-- <li class="nav-item drop-down"> <a href="{{ route('fixtures') }}">Fixtures</a>
                            <ul>
                                <li><a href="{{ route('fixtures') }}">Fixtures One</a></li>
                                <li><a href="#">Fixtures Two</a></li>
                            </ul>
                        </li> --}}


                        <li class="nav-item"> <a href="{{ route('point_table') }}">Point Table</a> </li>

                        <li class="nav-item drop-down"> 
                            <a href="#">
                                @auth
                                    <i class="fa fa-user-circle"></i> : {{ ucwords(auth()->user()->username) }}
                                @else
                                    My Account
                                @endauth
                            </a>
                            <ul>
                                @auth
                                    <li><a href="{{ route('dashboard.index') }}">Dashboard</a></li>
                                    <li><a href="{{ route('logout') }}">Logout</a></li>
                                @else
                                    <li><a href="{{ route('login') }}">Login</a></li>
                                    <li><a href="{{ route('register') }}">Register</a></li>
                                @endauth
                            </ul>
                        </li>
                        {{-- <li class="nav-item drop-down"> <a href="news">News</a>
                            <ul>
                                <li><a href="{{ route('news') }}">News Grid</a></li>
                                <li><a href="#">News Large</a></li>
                                <li><a href="#">News List</a></li>
                                <li><a href="#">News Details</a></li>
                            </ul>
                        </li>
                        <li class="nav-item drop-down"> <a href="{{ route('features') }}">Features</a>
                            <ul>
                                <li class="drop-down"> <a href="#">Shop</a>
                                    <ul>
                                        <li><a href="{{ route('features') }}">Product Grid</a></li>
                                        <li><a href="products-grid-two.html">Product Grid Two</a></li>
                                        <li><a href="products-grid-three.html">Product Grid Three</a></li>
                                        <li><a href="products-list.html">Product List</a></li>
                                        <li><a href="shop-details.html">Shop Details</a></li>
                                    </ul>
                                </li>
                                <li class="drop-down"> <a href="#">Gallery</a>
                                    <ul>
                                        <li><a href="gallery-2-col.html">Gallery Two Col</a></li>
                                        <li><a href="gallery-3-col.html">Gallery Three Col</a></li>
                                        <li><a href="gallery-clasic.html">Gallery Classic</a></li>
                                        <li><a href="gallery-massonry.html">Gallery Massonry</a></li>
                                        <li><a href="gallery-modern.html">Galery Modern</a></li>
                                    </ul>
                                </li>
                                <li><a href="{{ route('group') }}">Groups</a></li>
                                <li><a href="{{ route('knock_out') }}">Knock Out</a></li>
                                <li><a href="page-404.html">Page 404</a></li>
                                <li><a href="page-404-one.html">Page 404 Two</a></li>
                            </ul>
                        </li>
                        <li class="nav-item drop-down"> <a href="{{ route('contact') }}">Contact</a>
                            <ul>
                                <li><a href="{{ route('contact') }}">Contact One</a></li>
                                <li><a href="contact-two.html">Contact Two</a></li>
                            </ul>
                        </li>
                        <li class="nav-item buy-ticket"> <a href="#">Buy Tickets</a> </li> --}}
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</div>
