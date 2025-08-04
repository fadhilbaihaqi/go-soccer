@extends('layouts.main')
@section('title', 'Fixtures')
@section('slider')
    <!--Main Slider Start-->
    <div class="inner-banner-header wf100">
        <h1 data-generated="Fixtures">{{ $turnamen->nama_turnamen }}</h1>
        <div class="gt-breadcrumbs">
            <ul>
                <li> <a href="#" class="active"> <i class="fas fa-home"></i> Home </a> </li>
                <li> <a href="#"> {{ $turnamen->nama_turnamen }} </a> </li>
            </ul>
        </div>
    </div>
    <!--Main Slider Start-->
@endsection

@section('content')
    <div class="innerpagebg wf100">
        <div class="team wf100 p80 bg-main-front-custom">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xxl-9">
                        <div class="card border" id="demo">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="card-header border-bottom-dashed p-4">
                                        <div class="row text-center g-3">
                                            <div class="col">
                                                <div class="player-bio-2">
                                                    <h4 class="text-center mb-5">DETAIL TURNAMEN</h4>
                                                </div>
                                                @if ($turnamen->foto == null)
                                                    <img src="{{ asset('images/award3.png') }}" alt="" class="card-logo" height="100">
                                                @else
                                                    <img src="{{ asset('storage/' . $turnamen->foto) }}" alt="foto" class="card-logo" height="100">
                                                @endif
                                            </div>
                                            {{-- <div class="col-lg-3 col-6">
                                                <p class="text-danger mb-2 text-uppercase fw-semibold">Nama Turnamen</p>
                                                <h5 class="fs-14 mb-0"><span id="invoice-no">{{ $turnamen->nama_turnamen }}</span></h5>
                                            </div>
                                            <!--end col-->
                                            <div class="col-lg-2 col-6">
                                                <p class="text-danger mb-2 text-uppercase fw-semibold">Total Hadiah</p>
                                                <h5 class="fs-14 mb-0"><span id="total-amount">Rp.{{ number_format($turnamen->prize_pool, 0, '', '.') }}</span></h5>
                                            </div> --}}
                                            <!--end col-->
                                        </div>
                                        <!--end row-->
                                    </div>
                                    <!--end card-body-->
                                </div>
                                <!--end col-->
                                <div class="col-lg-12">
                                    <div class="card-body p-4">
                                        <div class="row text-justify g-3">
                                            <div class="col-lg-3 col-6">
                                                <p class="text-danger mb-2 text-uppercase fw-semibold fs-15">Nama Turnamen</p>
                                                <h5 class="fs-14 mb-0"><span id="invoice-no">{{ $turnamen->nama_turnamen }}</span></h5>
                                            </div>
                                            <div class="col-lg-3 col-6">
                                                <p class="text-danger mb-2 text-uppercase fw-semibold fs-15">Slot Tim</p>
                                                <h5 class="fs-14 mb-0"><span id="invoice-no">{{ $turnamen->pendaftar->count() }}/{{ $turnamen->jumlah_tim }}</span></h5>
                                            </div>
                                            <!--end col-->
                                            <div class="col-lg-3 col-6">
                                                <p class="text-danger mb-2 text-uppercase fw-semibold fs-15">Total Hadiah</p>
                                                <h5 class="fs-14 mb-0"><span id="total-amount">Rp.{{ number_format($turnamen->prize_pool, 0, '', '.') }}</span></h5>
                                            </div>
                                            <!--end col-->
                                            <div class="col-lg-3 col-6">
                                                <p class="text-danger mb-2 text-uppercase fw-semibold fs-15">Tanggal Mulai</p>
                                                <h5 class="fs-14 mb-0"><span id="invoice-date">{{ date('d-m-Y', strtotime($turnamen->tanggal_mulai)) }}</span></h5>
                                            </div>
                                            <!--end col-->
                                            <div class="col-lg-3 col-6">
                                                <p class="text-danger mb-2 text-uppercase fw-semibold fs-15">Tanggal Selesai</p>
                                                <h5 class="fs-14 mb-0"><span id="invoice-date">{{ date('d-m-Y', strtotime($turnamen->tanggal_selesai)) }}</span></h5>
                                            </div>
                                            <!--end col-->
                                            
                                            <div class="col-lg-3 col-6">
                                                <p class="text-danger mb-2 text-uppercase fw-semibold fs-15">Contact 1</p>
                                                <h5 class="fs-14 mb-0"><span id="total-amount">{{ $turnamen->contact_1 }}</span></h5>
                                            </div>
                                            <div class="col-lg-3 col-6">
                                                <p class="text-danger mb-2 text-uppercase fw-semibold fs-15">Contact 2</p>
                                                <h5 class="fs-14 mb-0"><span id="total-amount">{{ $turnamen->contact_2 }}</span></h5>
                                            </div>
                                            @if ($turnamen->regulasi != null)
                                                <div class="col-lg-3 col-6">
                                                    <p class="text-danger mb-2 text-uppercase fw-semibold fs-15">Regulasi</p>
                                                    <a href="{{ asset('storage/' . $turnamen->regulasi) }}" download>
                                                        <h5 class="fs-14 mb-0"><span id="total-amount"></span></h5>Download Regulasi
                                                    </a>
                                                </div>
                                            @endif
                                            <!--end col-->
                                        </div>
                                        <!--end row-->
                                    </div>
                                    <!--end card-body-->
                                </div>
                                <!--end col-->
                                <div class="col-lg-12">
                                    <div class="card-body p-4">
                                        {{-- <div class="table-responsive">
                                            <table class="table table-borderless text-center table-nowrap align-middle mb-0">
                                                <thead>
                                                    <tr class="table-active">
                                                        <th scope="col" style="width: 50px;">#</th>
                                                        <th scope="col">Product Details</th>
                                                        <th scope="col">Rate</th>
                                                        <th scope="col">Quantity</th>
                                                        <th scope="col" class="text-end">Amount</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="products-list">
                                                    <tr>
                                                        <th scope="row">01</th>
                                                        <td class="text-start">
                                                            <span class="fw-medium">Sweatshirt for Men (Pink)</span>
                                                            <p class="text-muted mb-0">Graphic Print Men &amp; Women Sweatshirt</p>
                                                        </td>
                                                        <td>$119.99</td>
                                                        <td>02</td>
                                                        <td class="text-end">$239.98</td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="row">02</th>
                                                        <td class="text-start">
                                                            <span class="fw-medium">Noise NoiseFit Endure Smart Watch</span>
                                                            <p class="text-muted mb-0">32.5mm (1.28 Inch) TFT Color Touch Display</p>
                                                        </td>
                                                        <td>$94.99</td>
                                                        <td>01</td>
                                                        <td class="text-end">$94.99</td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="row">03</th>
                                                        <td class="text-start">
                                                            <span class="fw-medium">350 ml Glass Grocery Container</span>
                                                            <p class="text-muted mb-0">Glass Grocery Container (Pack of 3, White)</p>
                                                        </td>
                                                        <td>$24.99</td>
                                                        <td>01</td>
                                                        <td class="text-end">$24.99</td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="row">04</th>
                                                        <td class="text-start">
                                                            <span class="fw-medium">Fabric Dual Tone Living Room Chair</span>
                                                            <p class="text-muted mb-0">Chair (White)</p>
                                                        </td>
                                                        <td>$340.00</td>
                                                        <td>01</td>
                                                        <td class="text-end">$340.00</td>
                                                    </tr>
                                                </tbody>
                                            </table><!--end table-->
                                        </div>
                                        <div class="border-top border-top-dashed mt-2">
                                            <table class="table table-borderless table-nowrap align-middle mb-0 ms-auto" style="width:250px">
                                                <tbody>
                                                    <tr>
                                                        <td>Sub Total</td>
                                                        <td class="text-end">$699.96</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Estimated Tax (12.5%)</td>
                                                        <td class="text-end">$44.99</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Discount <small class="text-muted">(VELZON15)</small></td>
                                                        <td class="text-end">- $53.99</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Shipping Charge</td>
                                                        <td class="text-end">$65.00</td>
                                                    </tr>
                                                    <tr class="border-top border-top-dashed fs-15">
                                                        <th scope="row">Total Amount</th>
                                                        <th class="text-end">$755.96</th>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <!--end table-->
                                        </div> --}}
                                        {{-- <div class="mt-3">
                                            <h6 class="text-muted text-uppercase fw-semibold mb-3">Payment Details:</h6>
                                            <p class="text-muted mb-1">Payment Method: <span class="fw-medium" id="payment-method">Mastercard</span></p>
                                            <p class="text-muted mb-1">Card Holder: <span class="fw-medium" id="card-holder-name">David Nichols</span></p>
                                            <p class="text-muted mb-1">Card Number: <span class="fw-medium" id="card-number">xxx xxxx xxxx 1234</span></p>
                                            <p class="text-muted">Total Amount: <span class="fw-medium" id="">$ </span><span id="card-total-amount">755.96</span></p>
                                        </div> --}}
                                        <div class="mt-3">
                                            <div class="alert alert-light">
                                                <p class="mb-3 text-dark"><span class="fw-bold">Syarat Dan Panduan Pendaftaran : </span></p>
                                                <textarea name="" id="" cols="30" rows="15" class="form-control" disabled>{{ $turnamen->deskripsi }}</textarea>
                                            </div>
                                        </div>
                                        <div class="d-grid gap-2 mt-4 mb-5">
                                            @auth
                                                @if (auth()->user()->role_id == 3)
                                                    @if ($buktiTransfer)
                                                        @if ($buktiTransfer->foto == null && $buktiTransfer->status == 0 && $buktiTransfer->reason == null)
                                                            {{-- SUDAH DAFTAR TAPI BELUM KIRIM BUKTI TRANSFER --}}
                                                            <div class="alert alert-warning text-center">
                                                                <strong>Silakan upload bukti transfer untuk menyelesaikan pembayaran.</strong>
                                                            </div>
                                                            {{-- <div class="d-flex justify-content-center"> --}}
                                                                <a href="{{ route('turnamen.turnamen_bayar_end', ['id' => $turnamen->id]) }}" class="btn btn-success mb-3 btn-lg text-center">
                                                                    Selesaikan Pembayaran
                                                                </a>
                                                            {{-- </div> --}}
                                                        @elseif ($buktiTransfer->foto != null && $buktiTransfer->status == 0)
                                                            {{-- SUDAH DAFTAR & SUDAH KIRIM BUKTI TRANSFER, MENUNGGU KONFIRMASI --}}
                                                            <div class="alert alert-info text-center">
                                                                <strong>Bukti transfer telah dikirim, menunggu konfirmasi admin.</strong>
                                                            </div>
                                                        @elseif ($buktiTransfer->status == 1)
                                                            {{-- SUDAH DIVERIFIKASI / SELESAI --}}
                                                            <div class="alert alert-success alert-solid text-center">
                                                                <strong>Pembayaran telah diverifikasi, Anda berhasil mendaftar!</strong>
                                                            </div>
                                                        @elseif ($buktiTransfer->foto == null && $buktiTransfer->status == 0 && $buktiTransfer->reason != null)
                                                            {{-- PENDAFTARAN DITOLAK --}}
                                                            <div class="col-lg-12 col-md-12">
                                                                <div class="ng-box">
                                                                    <div class="ng-txt">
                                                                        <h4><a href="#">Pendaftaran Tim Anda Ditolak</a></h4>
                                                                        <ul class="post-meta">
                                                                            <li>
                                                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-chat-square-text" viewBox="0 0 16 16">
                                                                                    <path d="M2.5 1a.5.5 0 0 1 .5.5v9a.5.5 0 0 1-1 0v-9a.5.5 0 0 1 .5-.5z"/>
                                                                                    <path d="M6.5 4a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 .5-.5z"/>
                                                                                    <path fill-rule="evenodd" d="M11 0a1 1 0 0 1 1 1v10a1 1 0 0 1-1 1H7.5l-3 3v-3H2a1 1 0 0 1-1-1V1a1 1 0 0 1 1-1h9zM9 5v1H4V5h5zm-1 2v1H4V7h4zm0 2v1H4V9h4z"/>
                                                                                </svg>
                                                                                Alasan ditolak :
                                                                            </li>
                                                                        </ul>
                                                                        <p>{{ ucwords($buktiTransfer->reason) }}</p>
                                                                        <p style="font-size: 10px; margin-bottom: 2px;">
                                                                            <span class="text-danger">*</span> Silakan lakukan pembayaran ulang atau hubungi kontak di bawah.
                                                                        </p>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            {{-- TOMBOL SELESAIKAN PEMBAYARAN & BATALKAN PENDAFTARAN --}}
                                                            <div class="d-flex justify-content-center gap-3">
                                                                <a href="{{ route('turnamen.turnamen_bayar_end', ['id' => $turnamen->id]) }}" class="btn btn-success mb-3 btn-lg">
                                                                    Selesaikan Pembayaran
                                                                </a>
                                                                <form action="{{ route('turnamen.turnamen_batal', ['id' => $turnamen->id]) }}" method="POST">
                                                                    @csrf
                                                                    <button type="submit" class="btn btn-danger mb-3 btn-lg">
                                                                        Batalkan Pendaftaran
                                                                    </button>
                                                                </form>
                                                            </div>
                                                        @endif
                                                    @elseif ($turnamen->pendaftar->count() == $turnamen->jumlah_tim)
                                                        {{-- KUOTA PENUH --}}
                                                        <a href="#" class="btn btn-success disabled">
                                                            <i class="ri-printer-line align-bottom me-1"></i> Kuota Penuh
                                                        </a>
                                                    @else
                                                        {{-- SUDAH LOGIN TAPI BELUM MENDAFTAR --}}
                                                        <a href="{{ route('turnamen.turnamen_daftar', ['id' => $turnamen->id]) }}" class="btn btn-success">
                                                            Daftar Sekarang
                                                        </a>
                                                    @endif
                                                @endif
                                            @endauth

                                            @guest
                                                {{-- PENGGUNA BELUM LOGIN --}}
                                                <div class="alert alert-danger text-center">
                                                    <strong>Silakan login untuk mendaftar turnamen.</strong>
                                                </div>
                                                <a href="{{ route('login') }}" class="btn btn-success text-center">
                                                    Login
                                                </a>
                                            @endguest

                                        </div>
                                        
                                            <hr>
                                        
                                        {{-- Pendaftar --}}
                                        <div class="row rounded">
                                            <div class="col">
                                                <div class="player-bio-2">
                                                    <h4 class="text-center ">TIM TERDAFTAR</h4>
                                                </div>
                                                <div class="col bg-white">
                                                    <div class="row">
                                                        @forelse ($turnamen->pendaftar as $p)
                                                            <div class="col-lg-4 mt-3 mb-3">
                                                                <div class="next-match-fixtures light">
                                                                    <ul class="match-teams-vs">
                                                                        <div class="row text-center">
                                                                            <div class="col">
                                                                                @if ($p->tim->logo != 'default.png' && Storage::disk('public')->exists($p->tim->logo))
                                                                                    <img class="rounded img-fit-content"
                                                                                        src="{{ asset('storage/' . $p->tim->logo) }}">
                                                                                @elseif ($p->tim->logo && filter_var($p->tim->logo, FILTER_VALIDATE_URL))
                                                                                    <img src="{{ $p->tim->logo }}" alt="{{ $p->tim->nama_tim }}" class="rounded img-fit-content" />
                                                                                @else
                                                                                    <img class="rounded img-fit-content"
                                                                                        src="{{ asset('images/mlogo1.png') }}">
                                                                                @endif
                                                                                <h4 class="my-2">{{ $p->tim->nama_tim }}</h4>
                                                                                <p class="mb-2">Pelatih : {{ $p->tim->pelatih != '' ? $p->tim->pelatih : '-' }} <br> Tanggal Daftar : {{ date('d-m-Y', strtotime($p->created_at)) }}</p>
                                                                            </div>
                                                                        </div>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        @empty
                                                            <h2 class="p-5 text-center">
                                                                No Data Found
                                                            </h2>
                                                        @endforelse
                                                    </div>
                                                    {{-- <div class="row p-2">
                                                        @forelse ($turnamen->pendaftar as $p)
                                                            <div class="card col-4 px-4 pt-2 mr-4">
                                                                <div class="row">
                                                                    <div class="col-3">
                                                                        @if ($p->tim->logo != 'default.png' && Storage::disk('public')->exists($p->tim->logo))
                                                                            <img class="rounded img-lg-res"
                                                                                src="{{ asset('storage/' . $p->tim->logo) }}">
                                                                        @elseif ($p->tim->logo && filter_var($p->tim->logo, FILTER_VALIDATE_URL))
                                                                            <img src="{{ $p->tim->logo }}" alt="{{ $p->tim->nama_tim }}"
                                                                                class="rounded img-lg-res" />
                                                                        @else
                                                                            <img class="rounded img-lg-res"
                                                                                src="{{ asset('assets/default.png') }}">
                                                                        @endif
                                                                    </div>
                                                                    <div class="col">
                                                                        <h5 class="wrapper-custom">{{ $p->tim->nama_tim }}</h5>
                                                                        <p>Pelatih : {{ $p->tim->pelatih != '' ? $p->tim->pelatih : '-' }} <br>
                                                                            Tanggal Daftar :
                                                                            {{ date('d-m-Y', strtotime($p->created_at)) }}</p>
                                                                    </div>
                                                                </div>

                                                            </div>

                                                        @empty
                                                            <h1 class="text-dark text-center bg-white p-4">
                                                                No Data Found
                                                            </h1>
                                                        @endforelse
                                                    </div> --}}
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <!--end card-body-->
                                </div>
                                <!--end col-->
                            </div>
                            <!--end row-->
                        </div>
                        <!--end card-->
                    </div>
                    <!--end col-->
                </div>
            </div>
        </div>
    </div>
@endsection
