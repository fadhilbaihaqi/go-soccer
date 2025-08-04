@extends('layouts.main')
@section('title', 'Point Table')
@section('slider')
    <!--Main Slider Start-->
    <div class="inner-banner-header wf100">
        <h1 data-generated="Point Table">Point Table</h1>
        <div class="gt-breadcrumbs">
            <ul>
                <li> <a href="{{ route('/') }}" class="active"> <i class="fas fa-home"></i> Home </a> </li>
                <li> <a href="{{ route('point_table') }}"> Point Table </a> </li>
            </ul>
        </div>
    </div>
    <!--Main Slider Start-->
@endsection

@section('content')
    <!--Main Content Start-->
    <div class="">
        <!--team Page Start-->
        <div class="team wf100 p80 bg-main-front-custom">
            {{-- new point table --}}
            <div class="row">
                <div class="col-xxl-3">
                    <div class="container">
                        <h2 class="text-center mb-5">List Turnamen</h2>
                        @forelse ($goingTurnamen as $t)
                            <div class="card border mb-5 ribbon-box ribbon-fill ribbon-sm">
                                <div class="card-body">
                                    <a class="d-flex align-items-center" data-bs-toggle="collapse" href="#leadDiscovered3{{ $t->id }}" role="button" aria-expanded="false" aria-controls="leadDiscovered3">
                                        <div class="flex-shrink-0">
                                            @if ($t->foto == null)
                                                <img src="{{ asset('images/award3.png') }}" alt="" class="avatar-lg shadow" height="150">
                                            @else
                                                <img src="{{ asset('storage/' . $t->foto) }}" alt="foto" class="avatar-lg shadow" height="150">
                                            @endif
                                            {{-- <img src="assets/images/users/avatar-3.jpg" alt="" class="avatar-lg  shadow"> --}}
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h2 class="mb-1">{{ $t->nama_turnamen }}</h2>
                                            <p class="text-muted mb-0">{{ $t->jenisTurnamen->nama_jenis_turnamen }}</p>
                                        </div>
                                    </a>
                                </div>
                                <div class="collapse border-top border-top-dashed show" id="leadDiscovered3{{ $t->id }}">
                                    <div class="card-body bg-point-mycustom">
                                        <div class="row d-md-flex flex-md-row flex-column">
                                            <div class="col">
                                                <ul class="list-unstyled vstack gap-2 mb-0">
                                                    {{-- <li>
                                                        <div class="d-flex">
                                                            <div class="flex-shrink-0 avatar-xxs text-muted">
                                                                <i class="ri-money-dollar-box-line"></i>
                                                            </div>
                                                            <div class="flex-grow-1">
                                                                <h6 class="fs-15 mb-0">Prize Pool : Rp.{{ number_format($t->prize_pool, 0, '', '.') }}</h6>
                                                            </div>
                                                        </div>
                                                    </li> --}}
                                                    <li>
                                                        <div class="d-flex">
                                                            <div class="flex-shrink-0 avatar-xxs text-muted">
                                                                <i class="ri-calendar-2-line"></i>
                                                            </div>
                                                            <div class="flex-grow-1">
                                                                <h6 class="fs-15 mb-0">Tanggal : {{ date('Y-m-d', strtotime($t->tanggal_mulai)) }} - {{ date('Y-m-d', strtotime($t->tanggal_selesai)) }}</h6>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <div class="d-flex">
                                                            <div class="flex-shrink-0 avatar-xxs text-muted">
                                                                <i class="ri-shield-line"></i>
                                                            </div>
                                                            <div class="flex-grow-1">
                                                                <h6 class="fs-15 mb-3">Jumlah Tim : {{ $t->pendaftar->count() }}/{{ $t->jumlah_tim }}</h6>
                                                            </div>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="col order-md-last">
                                                <textarea class="form-control border-0 bg-light" rows="5" disabled>{{ substr($t->deskripsi, 0, 200) }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                
                                    <div class="card-footer hstack gap-2">
                                        @if (date('Y-m-d') >= $t->tanggal_mulai && date('Y-m-d') <= $t->tanggal_selesai)
                                            <a href="{{ route('turnamen.going_front', ['id' => $t->id]) }}" class="btn btn-primary btn-sm w-100">ON GOING</a>
                                        @elseif(date('Y-m-d') < $t->tanggal_mulai)
                                            <a class="btn btn-success btn-sm w-100" href="#">Open</a>
                                        @else
                                            <a class="btn btn-dark btn-sm w-100" href="#">Close</a>
                                        @endif
                                        <a href="{{ route('point_table.detail', ['id' => $t->id]) }}" class="btn btn-danger btn-sm w-100 bg-button-red-custom !important">DETAILS POINT TABLE</a>
                                    </div>
                                </div>
                                
                            </div>
                            <!--end card-->
                        @empty
                            <h1 class="text-center">
                                No Data Found
                            </h1>
                        @endforelse
                    </div>
                </div>
            </div>
            {{-- new point table --}}
        </div>
        <!--team Page End-->
    </div>
    <!--Main Content End-->
@endsection
