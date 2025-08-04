<div class="container">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible shadow fade show" role="alert">
            {{ session('success') }}
            {{-- <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button> --}}
        </div>
    @endif
    @if (session('error'))
        <!-- Danger Alert -->
        <div class="alert alert-danger alert-dismissible shadow fade show" role="alert">
            {{ session('error') }}
            {{-- <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button> --}}
        </div>
    @endif
    <div class="row my-5">
        <div class="col">
            <form action="" method="get">
                <div class="input-group">
                    <input type="text" name="nama_turnamen" class="form-control" placeholder="Search..."
                        aria-label="Search..." value="{{ request('nama_turnamen') }}">
                    {{-- <select name="orderby" class="form-select">
                        <option value="popularity" selected="selected">Sort by popularity</option>
                        <option value="rating">Sort by average rating</option>
                        <option value="date">Sort by latest</option>
                        <option value="price">Sort by price: low to high</option>
                        <option value="price-desc">Sort by price: high to low</option>
                    </select> --}}
                    <button type="submit" class="btn btn-danger bg-button-red-custom !important">Search</button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card border-0">
                <div class="card-body">
                    <!-- Nav tabs -->
                    <ul class="nav nav-tabs nav-tabs-custom nav-danger nav-justified mb-3" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" data-bs-toggle="tab" href="#turnamenOpen" role="tab" aria-selected="true">
                                Turnamen Open
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" data-bs-toggle="tab" href="#turnamenOnGoing" role="tab" aria-selected="false" tabindex="-1">
                                Turnamen On Going
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" data-bs-toggle="tab" href="#turnamenClose" role="tab" aria-selected="false" tabindex="-1">
                                Turnamen Close
                            </a>
                        </li>
                        {{-- <li class="nav-item" role="presentation">
                            <a class="nav-link" data-bs-toggle="tab" href="#settings1" role="tab" aria-selected="false" tabindex="-1">
                                Settings
                            </a>
                        </li> --}}
                    </ul>
    
                    <!-- Tab panes -->
                    <div class="tab-content text-muted">
                        {{-- turnamen open --}}
                        <div class="tab-pane" id="turnamenOpen" role="tabpanel">
                            <div class="d-flex">
                                <div class="flex-grow-1 ms-2">
                                    {{-- <h2 class="mb-3">Turnamen Open</h2>
                                    <hr> --}}
                                    @if (count($turnamen['open']) > 0)
                                        <div class="row">
                                            <!--Product Start-->
                                            @forelse ($turnamen['open'] as $t)
                                                {{-- <div class="col-md-4 col-sm-6 mb-3">
                                                    <div class="pro-box">
                                                        <div class="pro-thumb">

                                                            @if (date('Y-m-d') >= $t->tanggal_mulai && date('Y-m-d') <= $t->tanggal_selesai)
                                                                <span class="sale-tag bg-primary">On Going</span>
                                                            @elseif (date('Y-m-d') < $t->tanggal_mulai)
                                                                <span class="sale-tag bg-success">Open</span>
                                                            @else
                                                                <span class="sale-tag bg-dark">Close</span>
                                                            @endif

                                                            <a href="{{ route('turnamen.going_front', ['id' => $t->id]) }}"><i
                                                                    class="fas fa-link"></i></a>
                                                            @if ($t->foto == null)
                                                                <img src="{{ asset('images/award3.png') }}" alt="">
                                                            @else
                                                                <img src="{{ asset('storage/' . $t->foto) }}" alt="foto" width="100"
                                                                    height="100">
                                                            @endif
                                                        </div>
                                                        <div class="pro-txt">
                                                            <h4> <a
                                                                    href="{{ route('turnamen.going_front', ['id' => $t->id]) }}">{{ $t->nama_turnamen }}</a>
                                                            </h4>
                                                            <p class="price"><strong>Rp. {{ number_format($t->prize_pool, 0, '', '.') }}</strong> </p>
                                                            <a href="{{ route('turnamen.going_front', ['id' => $t->id]) }}" class="add2cart">Detail</a>
                                                        </div>
                                                    </div>
                                                </div> --}}
                                                <div class="col-md-4 col-sm-6 mb-3">
                                                    <div class="card plan-box border mb-0 ribbon-box right h-100">
                                                        <div class="card-body">
                                                            @if (date('Y-m-d') >= $t->tanggal_mulai && date('Y-m-d') <= $t->tanggal_selesai)
                                                            <div class="ribbon-two ribbon-two-primary"><span>On Going</span></div>
                                                                {{-- <span class="sale-tag bg-primary">On Going</span> --}}
                                                            @elseif (date('Y-m-d') < $t->tanggal_mulai)
                                                            <div class="ribbon-two ribbon-two-success"><span>Open</span></div>
                                                                {{-- <span class="sale-tag bg-success">Open</span> --}}
                                                            @else
                                                            <div class="ribbon-two ribbon-two-danger"><span>Close</span></div>
                                                                {{-- <span class="sale-tag bg-dark">Close</span> --}}
                                                            @endif
                                                            
                                                            <div class="d-flex align-items-center">
                                                                <div class="flex-grow-1">
                                                                    <h6 class="mb-1 fw-semibold">Jenis : {{ $t->jenisTurnamen->nama_jenis_turnamen }}</h6>
                                                                    <p class="text-muted mb-3">Slot Tim : {{ $t->pendaftar->count() }}/{{ $t->jumlah_tim }}</p>
                                                                </div>
                                                                {{-- <div class="avatar-sm">
                                                                    <div class="avatar-title bg-light rounded-circle text-primary">
                                                                        <i class="ri-medal-fill fs-20"></i>
                                                                    </div>
                                                                </div> --}}
                                                            </div>
                                                            <div class="py-2 text-center">
                                                                @if ($t->foto == null)
                                                                    <img src="{{ asset('images/award3.png') }}" alt="" class="turnamen-logo-grid" style="height: 200px">
                                                                @else
                                                                    <img src="{{ asset('storage/' . $t->foto) }}" alt="foto" class="turnamen-logo-grid" style="height: 200px">
                                                                @endif
                                                                <h6 class="month mt-2 mb-2" style="display: block;"><span class="ff-secondary fw-bold">{{ $t->nama_turnamen }}</span></h6>
                                                                {{-- <h1 class="annual" style="display: none;"><sup><small>$</small></sup><span class="ff-secondary fw-bold">261</span> <span class="fs-13 text-muted">/Year</span></h1> --}}
                                                            </div>

                                                            <div>
                                                                <div class="mt-2">
                                                                    <a href="{{ route('turnamen.going_front', ['id' => $t->id]) }}" class="btn btn-danger bg-button-red-custom !important w-100">Detail</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @empty
                                                <div class="col-md-12 my-5">
                                                    <h1 class="text-secondary text-center">
                                                        Data Tidak Ditemukan!
                                                    </h1>
                                                    <p class="text-secondary text-center">
                                                        kita tidak dapat menemukan apa yang kamu cari...
                                                    </p>
                                                </div>
                                            @endforelse
                                            <!--Product End-->
                                        </div>
                                    @else
                                        <div class="col-md-12 my-5">
                                            <h3 class="text-center">
                                                Data Tidak Ditemukan!
                                            </h3>
                                            @if (count($turnamen['open']) == 0 && count($turnamen['going']) == 0 && count($turnamen['close']) == 0)
                                                <div class="my-1">
                                                    {{-- <h2 class="text-secondary text-center">
                                                        Data tidak ditemukan
                                                    </h2> --}}
                                                    <p class="text-center text-dark">
                                                        Silahkan cari turnamen yang tersedia!. <a href="{{ Request::is('turnamen_front*') ? route('turnamen.indexFront') : route('/')}}">Kembali</a>
                                                    </p>
                                                </div>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        {{-- turnamen on going --}}
                        <div class="tab-pane" id="turnamenOnGoing" role="tabpanel">
                            <div class="d-flex">
                                <div class="flex-grow-1 ms-2">
                                    {{-- <h2 class="mb-3">Turnamen On Going</h2>
                                    <hr> --}}
                                    @if (count($turnamen['going']) > 0)
                                        <div class="row">
                                            @forelse ($turnamen['going'] as $t)
                                                <div class="col-md-4 col-sm-6 mb-3">
                                                    <div class="card plan-box border mb-0 ribbon-box right h-100">
                                                        <div class="card-body">
                                                            @if (date('Y-m-d') >= $t->tanggal_mulai && date('Y-m-d') <= $t->tanggal_selesai)
                                                            <div class="ribbon-two ribbon-two-primary"><span>On Going</span></div>
                                                                {{-- <span class="sale-tag bg-primary">On Going</span> --}}
                                                            @elseif (date('Y-m-d') < $t->tanggal_mulai)
                                                            <div class="ribbon-two ribbon-two-success"><span>Open</span></div>
                                                                {{-- <span class="sale-tag bg-success">Open</span> --}}
                                                            @else
                                                            <div class="ribbon-two ribbon-two-danger"><span>Close</span></div>
                                                                {{-- <span class="sale-tag bg-dark">Close</span> --}}
                                                            @endif
                                                            
                                                            <div class="d-flex align-items-center">
                                                                <div class="flex-grow-1">
                                                                    <h6 class="mb-1 fw-semibold">Jenis : {{ $t->jenisTurnamen->nama_jenis_turnamen }}</h6>
                                                                    <p class="text-muted mb-3">Slot Tim : {{ $t->pendaftar->count() }}/{{ $t->jumlah_tim }}</p>
                                                                </div>
                                                                {{-- <div class="avatar-sm">
                                                                    <div class="avatar-title bg-light rounded-circle text-primary">
                                                                        <i class="ri-medal-fill fs-20"></i>
                                                                    </div>
                                                                </div> --}}
                                                            </div>
                                                            <div class="py-2 text-center">
                                                                @if ($t->foto == null)
                                                                    <img src="{{ asset('images/award3.png') }}" alt="" class="turnamen-logo-grid" style="height: 200px">
                                                                @else
                                                                    <img src="{{ asset('storage/' . $t->foto) }}" alt="foto" class="turnamen-logo-grid" style="height: 200px">
                                                                @endif
                                                                <h6 class="month mt-2 mb-2" style="display: block;"><span class="ff-secondary fw-bold">{{ $t->nama_turnamen }}</span></h6>
                                                                {{-- <h1 class="annual" style="display: none;"><sup><small>$</small></sup><span class="ff-secondary fw-bold">261</span> <span class="fs-13 text-muted">/Year</span></h1> --}}
                                                            </div>

                                                            <div>
                                                                <div class="mt-2">
                                                                    <a href="{{ route('turnamen.going_front', ['id' => $t->id]) }}" class="btn btn-danger bg-button-red-custom !important w-100">Detail</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                {{-- <div class="col-md-4 col-sm-6 mb-3">
                                                    <div class="pro-box">
                                                        <div class="pro-thumb">

                                                            @if (date('Y-m-d') >= $t->tanggal_mulai && date('Y-m-d') <= $t->tanggal_selesai)
                                                                <span class="sale-tag bg-primary">On Going</span>
                                                            @elseif (date('Y-m-d') < $t->tanggal_mulai)
                                                                <span class="sale-tag bg-success">Open</span>
                                                            @else
                                                                <span class="sale-tag bg-dark">Close</span>
                                                            @endif

                                                            <a href="{{ route('turnamen.going_front', ['id' => $t->id]) }}"><i
                                                                    class="fas fa-link"></i></a>
                                                            @if ($t->foto == null)
                                                                <img src="{{ asset('images/award3.png') }}" alt="" class="turnamen-logo-grid">
                                                            @else
                                                                <img src="{{ asset('storage/' . $t->foto) }}" alt="foto" class="turnamen-logo-grid">
                                                            @endif
                                                        </div>
                                                        <div class="pro-txt">
                                                            <h4> <a
                                                                    href="{{ route('turnamen.going_front', ['id' => $t->id]) }}">{{ $t->nama_turnamen }}</a>
                                                            </h4>
                                                            <p class="price"><strong>Rp. {{ number_format($t->prize_pool, 0, '', '.') }}</strong> </p>
                                                            <a href="{{ route('turnamen.going_front', ['id' => $t->id]) }}" class="add2cart">Detail</a>
                                                        </div>
                                                    </div>
                                                </div> --}}
                                            @empty
                                                <div class="col-md-12 my-5">
                                                    <h1 class="text-secondary text-center">
                                                        Data Tidak Ditemukan!
                                                    </h1>
                                                    <p class="text-secondary text-center">
                                                        kita tidak dapat menemukan apa yang kamu cari...
                                                    </p>
                                                </div>
                                            @endforelse
                                        </div>
                                    @else
                                        <div class="col-md-12 my-5">
                                            <h3 class="text-center">
                                                Data Tidak Ditemukan!
                                            </h3>
                                            @if (count($turnamen['open']) == 0 && count($turnamen['going']) == 0 && count($turnamen['close']) == 0)
                                                <div class="my-1">
                                                    {{-- <h2 class="text-secondary text-center">
                                                        Data tidak ditemukan
                                                    </h2> --}}
                                                    <p class="text-center text-dark">
                                                        Silahkan cari turnamen yang tersedia!. <a href="{{ Request::is('turnamen_front*') ? route('turnamen.indexFront') : route('/')}}">Kembali</a>
                                                    </p>
                                                </div>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        {{-- turnamen close --}}
                        <div class="tab-pane" id="turnamenClose" role="tabpanel">
                            <div class="d-flex">
                                <div class="flex-grow-1 ms-2">
                                    {{-- <h2 class="mb-3">Turnamen Close</h2>
                                    <hr> --}}
                                    @if (count($turnamen['close']) > 0)
                                        <div class="row">
                                            @forelse ($turnamen['close'] as $t)
                                                {{-- <div class="col-md-4 col-sm-6 mb-3">
                                                    <div class="pro-box">
                                                        <div class="pro-thumb">

                                                            @if (date('Y-m-d') >= $t->tanggal_mulai && date('Y-m-d') <= $t->tanggal_selesai)
                                                                <span class="sale-tag bg-primary">On Going</span>
                                                            @elseif (date('Y-m-d') < $t->tanggal_mulai)
                                                                <span class="sale-tag bg-success">Open</span>
                                                            @else
                                                                <span class="sale-tag bg-dark">Close</span>
                                                            @endif

                                                            <a href="{{ route('turnamen.going_front', ['id' => $t->id]) }}"><i
                                                                    class="fas fa-link"></i></a>
                                                            @if ($t->foto == null)
                                                                <img src="{{ asset('images/award3.png') }}" alt="" class="turnamen-logo-grid">
                                                            @else
                                                                <img src="{{ asset('storage/' . $t->foto) }}" alt="foto" class="turnamen-logo-grid">
                                                            @endif
                                                        </div>
                                                        <div class="pro-txt">
                                                            <h4> <a
                                                                    href="{{ route('turnamen.going_front', ['id' => $t->id]) }}">{{ $t->nama_turnamen }}</a>
                                                            </h4>
                                                            <p class="price"><strong>Rp. {{ number_format($t->prize_pool, 0, '', '.') }}</strong> </p>
                                                            <a href="{{ route('turnamen.going_front', ['id' => $t->id]) }}" class="add2cart">Detail</a>
                                                        </div>
                                                    </div>
                                                </div> --}}
                                                <div class="col-md-4 col-sm-6 mb-3">
                                                    <div class="card plan-box border mb-0 ribbon-box right h-100">
                                                        <div class="card-body">
                                                            @if (date('Y-m-d') >= $t->tanggal_mulai && date('Y-m-d') <= $t->tanggal_selesai)
                                                            <div class="ribbon-two ribbon-two-primary"><span>On Going</span></div>
                                                                {{-- <span class="sale-tag bg-primary">On Going</span> --}}
                                                            @elseif (date('Y-m-d') < $t->tanggal_mulai)
                                                            <div class="ribbon-two ribbon-two-success"><span>Open</span></div>
                                                                {{-- <span class="sale-tag bg-success">Open</span> --}}
                                                            @else
                                                            <div class="ribbon-two ribbon-two-dark"><span>Close</span></div>
                                                                {{-- <span class="sale-tag bg-dark">Close</span> --}}
                                                            @endif
                                                            
                                                            <div class="d-flex align-items-center">
                                                                <div class="flex-grow-1">
                                                                    <h6 class="mb-1 fw-semibold">Jenis : {{ $t->jenisTurnamen->nama_jenis_turnamen }}</h6>
                                                                    <p class="text-muted mb-3">Slot Tim : {{ $t->pendaftar->count() }}/{{ $t->jumlah_tim }}</p>
                                                                </div>
                                                                {{-- <div class="avatar-sm">
                                                                    <div class="avatar-title bg-light rounded-circle text-primary">
                                                                        <i class="ri-medal-fill fs-20"></i>
                                                                    </div>
                                                                </div> --}}
                                                            </div>
                                                            <div class="py-2 text-center">
                                                                @if ($t->foto == null)
                                                                    <img src="{{ asset('images/award3.png') }}" alt="" class="turnamen-logo-grid" style="height: 200px">
                                                                @else
                                                                    <img src="{{ asset('storage/' . $t->foto) }}" alt="foto" class="turnamen-logo-grid" style="height: 200px">
                                                                @endif
                                                                <h6 class="month mt-2 mb-2" style="display: block;"><span class="ff-secondary fw-bold">{{ $t->nama_turnamen }}</span></h6>
                                                                {{-- <h1 class="annual" style="display: none;"><sup><small>$</small></sup><span class="ff-secondary fw-bold">261</span> <span class="fs-13 text-muted">/Year</span></h1> --}}
                                                            </div>

                                                            <div>
                                                                <div class="mt-2">
                                                                    <a href="{{ route('turnamen.going_front', ['id' => $t->id]) }}" class="btn btn-danger bg-button-red-custom !important w-100">Detail</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @empty
                                                <div class="col-md-12 my-5">
                                                    <h1 class="text-secondary text-center">
                                                        Data Tidak Ditemukan!
                                                    </h1>
                                                    <p class="text-secondary text-center">
                                                        kita tidak dapat menemukan apa yang kamu cari...
                                                    </p>
                                                </div>
                                            @endforelse
                                        </div>
                                    @else
                                        <div class="col-md-12 my-5">
                                            <h3 class="text-center">
                                                Data Tidak Ditemukan!
                                            </h3>
                                            @if (count($turnamen['open']) == 0 && count($turnamen['going']) == 0 && count($turnamen['close']) == 0)
                                                <div class="my-1">
                                                    {{-- <h2 class="text-secondary text-center">
                                                        Data tidak ditemukan
                                                    </h2> --}}
                                                    <p class="text-center text-dark">
                                                        Silahkan cari turnamen yang tersedia!. <a href="{{ Request::is('turnamen_front*') ? route('turnamen.indexFront') : route('/')}}">Kembali</a>
                                                    </p>
                                                </div>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        {{-- <div class="tab-pane" id="settings1" role="tabpanel">
                            <div class="d-flex">
                                <div class="flex-shrink-0">
                                    <i class="ri-checkbox-multiple-blank-fill text-success"></i>
                                </div>
                                <div class="flex-grow-1 ms-2">
                                    when darkness overspreads my eyes, and heaven and earth seem to dwell in my soul and absorb its power, like the form of a beloved mistress, then I often think with longing, Oh, would I could describe these conceptions, could impress upon paper all that is living so full and warm within me, that it might be the.
                                    <div class="mt-2">
                                        <a href="javascript:void(0);" class="btn btn-sm btn-soft-primary">Read More <i class="ri-arrow-right-line ms-1 align-middle"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div> --}}
                    </div>
                </div><!-- end card-body -->
            </div><!-- end card -->
        </div>
    </div>
    {{-- @if (count($turnamen['open']) > 0)
        <h2 class="mb-3">Turnamen Open</h2>
        <div class="row">
            <!--Product Start-->
            @forelse ($turnamen['open'] as $t)
                <div class="col-md-4 col-sm-6 mb-3">
                    <div class="pro-box">
                        <div class="pro-thumb">

                            @if (date('Y-m-d') >= $t->tanggal_mulai && date('Y-m-d') <= $t->tanggal_selesai)
                                <span class="sale-tag bg-primary">On Going</span>
                            @elseif (date('Y-m-d') < $t->tanggal_mulai)
                                <span class="sale-tag bg-success">Open</span>
                            @else
                                <span class="sale-tag bg-dark">Close</span>
                            @endif

                            <a href="{{ route('turnamen.going_front', ['id' => $t->id]) }}"><i
                                    class="fas fa-link"></i></a>
                            @if ($t->foto == null)
                                <img src="{{ asset('images/award3.png') }}" alt="">
                            @else
                                <img src="{{ asset('storage/' . $t->foto) }}" alt="foto" width="100"
                                    height="100">
                            @endif
                        </div>
                        <div class="pro-txt">
                            <h4> <a
                                    href="{{ route('turnamen.going_front', ['id' => $t->id]) }}">{{ $t->nama_turnamen }}</a>
                            </h4>
                            <p class="price"><strong>Rp. {{ number_format($t->prize_pool, 0, '', '.') }}</strong> </p>
                            <a href="{{ route('turnamen.going_front', ['id' => $t->id]) }}" class="add2cart">Detail</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-md-12 my-5">
                    <h1 class="text-secondary text-center">
                        Data Tidak Ditemukan!
                    </h1>
                    <p class="text-secondary text-center">
                        kita tidak dapat menemukan apa yang kamu cari...
                    </p>
                </div>
            @endforelse
            <!--Product End-->
        </div>
    @endif
    @if (count($turnamen['going']) > 0)
        <hr>
        <h2 class="mb-3">Turnamen On Going</h2>
        <div class="row">
            @forelse ($turnamen['going'] as $t)
                <div class="col-md-4 col-sm-6 mb-3">
                    <div class="pro-box">
                        <div class="pro-thumb">

                            @if (date('Y-m-d') >= $t->tanggal_mulai && date('Y-m-d') <= $t->tanggal_selesai)
                                <span class="sale-tag bg-primary">On Going</span>
                            @elseif (date('Y-m-d') < $t->tanggal_mulai)
                                <span class="sale-tag bg-success">Open</span>
                            @else
                                <span class="sale-tag bg-dark">Close</span>
                            @endif

                            <a href="{{ route('turnamen.going_front', ['id' => $t->id]) }}"><i
                                    class="fas fa-link"></i></a>
                            @if ($t->foto == null)
                                <img src="{{ asset('images/award3.png') }}" alt="" class="turnamen-logo-grid">
                            @else
                                <img src="{{ asset('storage/' . $t->foto) }}" alt="foto" class="turnamen-logo-grid">
                            @endif
                        </div>
                        <div class="pro-txt">
                            <h4> <a
                                    href="{{ route('turnamen.going_front', ['id' => $t->id]) }}">{{ $t->nama_turnamen }}</a>
                            </h4>
                            <p class="price"><strong>Rp. {{ number_format($t->prize_pool, 0, '', '.') }}</strong> </p>
                            <a href="{{ route('turnamen.going_front', ['id' => $t->id]) }}" class="add2cart">Detail</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-md-12 my-5">
                    <h1 class="text-secondary text-center">
                        Data Tidak Ditemukan!
                    </h1>
                    <p class="text-secondary text-center">
                        kita tidak dapat menemukan apa yang kamu cari...
                    </p>
                </div>
            @endforelse
        </div>
    @endif
    @if (count($turnamen['close']) > 0)
        <hr>
        <h2 class="mb-3">Turnamen Close</h2>
        <div class="row">
            @forelse ($turnamen['close'] as $t)
                <div class="col-md-4 col-sm-6 mb-3">
                    <div class="pro-box">
                        <div class="pro-thumb">

                            @if (date('Y-m-d') >= $t->tanggal_mulai && date('Y-m-d') <= $t->tanggal_selesai)
                                <span class="sale-tag bg-primary">On Going</span>
                            @elseif (date('Y-m-d') < $t->tanggal_mulai)
                                <span class="sale-tag bg-success">Open</span>
                            @else
                                <span class="sale-tag bg-dark">Close</span>
                            @endif

                            <a href="{{ route('turnamen.going_front', ['id' => $t->id]) }}"><i
                                    class="fas fa-link"></i></a>
                            @if ($t->foto == null)
                                <img src="{{ asset('images/award3.png') }}" alt="" class="turnamen-logo-grid">
                            @else
                                <img src="{{ asset('storage/' . $t->foto) }}" alt="foto" class="turnamen-logo-grid">
                            @endif
                        </div>
                        <div class="pro-txt">
                            <h4> <a
                                    href="{{ route('turnamen.going_front', ['id' => $t->id]) }}">{{ $t->nama_turnamen }}</a>
                            </h4>
                            <p class="price"><strong>Rp. {{ number_format($t->prize_pool, 0, '', '.') }}</strong> </p>
                            <a href="{{ route('turnamen.going_front', ['id' => $t->id]) }}" class="add2cart">Detail</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-md-12 my-5">
                    <h1 class="text-secondary text-center">
                        Data Tidak Ditemukan!
                    </h1>
                    <p class="text-secondary text-center">
                        kita tidak dapat menemukan apa yang kamu cari...
                    </p>
                </div>
            @endforelse
        </div>
    @endif
    @if (count($turnamen['open']) == 0 && count($turnamen['going']) == 0 && count($turnamen['close']) == 0)
        <div class="my-5">
            <h2 class="text-secondary text-center">
                Data tidak ditemukan
            </h2>
            <p class="text-center">
                Silahkan cari turnamen yang tersedia!. <a href="{{ Request::is('turnamen_front*') ? route('turnamen.indexFront') : route('/')}}">Kembali</a>
            </p>
        </div>
    @endif --}}
    {{-- <div class="row">
        <div class="gt-pagination my-4">
            <nav aria-label="Page navigation example">
                <ul class="pagination justify-content-center">
                    <li class="page-item"> <a class="page-link" href="#" tabindex="-1" aria-disabled="true"><i
                                class="fas fa-angle-left"></i></a> </li>
                    <li class="page-item"><a class="page-link" href="#">1</a></li>
                    <li class="page-item active"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                    <li class="page-item"> <a class="page-link" href="#"><i class="fas fa-angle-right"></i></a>
                    </li>
                </ul>
            </nav>
        </div>
    </div> --}}
</div>
@push('script')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        let activeTab = localStorage.getItem("activeTurnamenTab");

        if (activeTab) {
            // Cek apakah tab yang disimpan masih ada
            let selectedTab = document.querySelector(`a[href="${activeTab}"]`);
            if (selectedTab) {
                new bootstrap.Tab(selectedTab).show();
            } else {
                // Jika tidak ditemukan, set default ke #turnamenOpen
                new bootstrap.Tab(document.querySelector('a[href="#turnamenOpen"]')).show();
            }
        } else {
            // Jika tidak ada data di localStorage, set default ke #turnamenOpen
            new bootstrap.Tab(document.querySelector('a[href="#turnamenOpen"]')).show();
        }

        // Simpan tab terakhir yang diklik ke localStorage
        document.querySelectorAll('.nav-link').forEach(tab => {
            tab.addEventListener("shown.bs.tab", function (event) {
                localStorage.setItem("activeTurnamenTab", event.target.getAttribute("href"));
            });
        });

        // Hapus localStorage kalau user pindah halaman
        window.addEventListener("pageshow", function () {
            if (performance.navigation.type !== 1) { // Jika bukan refresh
                localStorage.removeItem("activeTurnamenTab"); // Reset ke default tab
            }
        });
    });
</script>
@endpush
