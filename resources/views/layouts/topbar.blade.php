{{-- <div class="topbar">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-xs-6 col-xs-6">
                <ul class="topsocial">
                    <li><a href="#" class="fb"><i class="fab fa-facebook-f"></i></a></li>
                    <li><a href="#" class="tw"><i class="fab fa-twitter"></i></a></li>
                    <li><a href="#" class="insta"><i class="fab fa-instagram"></i></a></li>
                    <li><a href="#" class="in"><i class="fab fa-linkedin-in"></i></a></li>
                    <li><a href="#" class="yt"><i class="fab fa-youtube"></i></a></li>
                </ul>
            </div>
            <div class="col-xs-6 col-xs-6">
                <ul class="toplinks">
                    <li class="lang-btn">
                        <div class="dropdown">
                            <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> ID </button>
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton"> <a class="dropdown-item"
                                    href="#">ENG</a> <a class="dropdown-item" href="#">FR</a> <a
                                    class="dropdown-item" href="#">GR</a> <a class="dropdown-item"
                                    href="#">AR</a> </div>
                        </div>
                    </li>

                    <li class="currency-btn">
                        <div class="dropdown">
                            <button class="btn btn-secondary dropdown-toggle" type="button" id="currencydropdown"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> USD </button>
                            <div class="dropdown-menu" aria-labelledby="currencydropdown"> <a class="dropdown-item"
                                    href="#">USD</a> <a class="dropdown-item" href="#">Euro</a> <a
                                    class="dropdown-item" href="#">Pound</a> </div>
                        </div>
                    </li>

                    <li class="acctount-btn">
                        <div class="dropdown">
                            <button class="btn btn-secondary dropdown-toggle" type="button" id="accountDropdown"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                @auth
                                    {{ ucwords(auth()->user()->username) }}
                                @else
                                    My Account
                                @endauth
                            </button>
                            <div class="dropdown-menu" aria-labelledby="accountDropdown">
                                @auth
                                    <a class="dropdown-item" href="{{ route('dashboard.index') }}">Dashboard</a>
                                    <a class="dropdown-item" href="{{ route('logout') }}">Logout</a>
                                @else
                                    <a class="dropdown-item" href="{{ route('login') }}">Login</a>
                                    <a class="dropdown-item" href="{{ route('register') }}">Register</a>
                                @endauth
                            </div>
                        </div>

                    </li>
                    <li class="search-btn"> <a class="search-icon" href="#search"><i class="fas fa-search"></i></a>
                    </li>
                </ul>

                <div id="search">
                    <button type="button" class="close">×</button>
                    <form class="search-overlay-form">
                        <input type="search" value="" placeholder="type keyword(s) here" />
                        <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i></button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div> --}}
