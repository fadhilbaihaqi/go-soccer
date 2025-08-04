@extends('layouts.main')
@section('title', 'Turnamen Berlangsung')
@push('pusher')
    <style>
        .row-logo {
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        .logo-container {
            width: 100px;
            /* Lebar kontainer logo */
            height: 110px;
            /* Path ke gambar */
            /* background-size: cover; */
            /* Ukuran gambar akan menyesuaikan lebar dan tinggi kontainer */
            background-position: center;
            /* Posisi gambar di tengah kontainer */
            background-repeat: no-repeat;
            /* Menghindari pengulangan gambar */
        }

        .bg-cover-logo {
            background-size: cover;
        }
    </style>
@endpush
@section('slider')
    <!--Main Slider Start-->
    <div class="inner-banner-header wf100">
        <h1 data-generated="Fixtures">{{ $turnamen->nama_turnamen }}</h1>
        <div class="gt-breadcrumbs">
            <ul>
                <li> <a href="{{ route('/') }}" class="active"> <i class="fas fa-home"></i> Home </a> </li>
                <li> <a href="#">{{ $title }} </a> </li>
            </ul>
        </div>
    </div>
    <!--Main Slider Start-->
@endsection

@section('content')

    <!--Main Content Start-->
    <div class="innerpagebg wf100">
        <!--team Page Start-->
        <div class="team wf100 p80 bg-main-front-custom">
            <!--Start-->
            <div class="player-squad">
                <div class="container">
                    <div class="row">
                        <!--Fixture Start-->
                        <div class="col-lg-8 col-md-7 col-sm-12">
                            <!--Last Match Result Start-->
                            <div class="next-match-box">
                                <h6>Next Match</h6>
                                <div class="row">
                                    @if (empty($listPertandingan[0]))
                                        <div class="col-md-12">
                                            <div class="team-logo-right">
                                                <strong>Belum ada pertandingan</strong>
                                            </div>
                                        </div>
                                    @else
                                        <div class="col-sm-4">
                                            <div class="team-logo-right" style="padding: 10px 0;">
                                                @if ($listPertandingan[0]->tuanRumah->logo != 'default.png' && Storage::disk('public')->exists($listPertandingan[0]->tuanRumah->logo))
                                                    <div class="row-logo">
                                                        <div class="logo-container bg-cover-logo"
                                                            style="background-image: url('{{ asset('storage/' . $listPertandingan[0]->tuanRumah->logo) }}')">
                                                        </div>
                                                    </div>
                                                @elseif ($listPertandingan[0]->tuanRumah->logo != 'default.png' && filter_var($listPertandingan[0]->tuanRumah->logo, FILTER_VALIDATE_URL))
                                                    <div class="row-logo">
                                                        <div class="logo-container bg-cover-logo"
                                                            style="background-image: url('{{ $listPertandingan[0]->tuanRumah->logo }}')">
                                                        </div>
                                                    </div>
                                                @else
                                                    <div class="row-logo">
                                                        <div class="logo-container"
                                                            style="background-image: url('{{ asset('images/mlogo1.png') }}')">
                                                        </div>
                                                    </div>
                                                @endif
                                                <strong>{{ $listPertandingan[0]->tuanRumah->nama_tim }} </strong>
                                            </div>
                                        </div>
                                        <div class="col-sm-4">
                                            <div class="nms-info">
                                                <strong class="vs">VS</strong>
                                                <p> <strong>{{ $listPertandingan[0]->nama_turnamen }}</strong></p>
                                                <p>{{ $listPertandingan[0]->tanggal }} |
                                                    {{ $listPertandingan[0]->waktu }}</p>
                                                <p><span>{{ $listPertandingan[0]->stadion }}</span> </p>
                                                <a
                                                    href="{{ route('turnamen.going_front.detail', ['id' => $listPertandingan[0]->id]) }}">Detail
                                                    Pertandingan</a>
                                            </div>
                                        </div>

                                        <div class="col-sm-4">
                                            <div class="team-logo-left" style="padding: 10px 0;">
                                                @if ($listPertandingan[0]->timTamu->logo != 'default.png' && Storage::disk('public')->exists($listPertandingan[0]->timTamu->logo))
                                                    <div class="row-logo">
                                                        <div class="logo-container bg-cover-logo"
                                                            style="background-image: url('{{ asset('storage/' . $listPertandingan[0]->timTamu->logo) }}')">
                                                        </div>
                                                    </div>
                                                @elseif ($listPertandingan[0]->timTamu->logo != 'default.png' && filter_var($listPertandingan[0]->timTamu->logo, FILTER_VALIDATE_URL))
                                                    <div class="row-logo">
                                                        <div class="logo-container bg-cover-logo"
                                                            style="background-image: url('{{ $listPertandingan[0]->timTamu->logo }}')">
                                                        </div>
                                                    </div>
                                                @else
                                                    <div class="row-logo">
                                                        <div class="logo-container"
                                                            style="background-image: url('{{ asset('images/mlogo1.png') }}')">
                                                        </div>
                                                    </div>
                                                @endif
                                                <strong>{{ $listPertandingan[0]->timTamu->nama_tim }} </strong>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                                {{-- <div class="defaultCountdown"></div> --}}
                            </div>
                            <!--Last Match Result End-->
                        </div>
                        <!--Fixture End-->
                        <!--Sidebar Start-->
                        <div class="col-lg-4 col-md-5">
                            <div class="sidebar">
                                <!--widget start-->
                                <div class="widget text-center">
                                    <h4>Last Match Result</h4>
                                    @if (empty($pertandinganTerakhir[0]))
                                        <div class="last-match"></div>
                                        <div class="team-logo-left">
                                            <strong>Belum ada pertandingan</strong>
                                        </div>
                                </div>
                            @else
                                <div class="last-match-widget">
                                    <p> <strong>{{ $pertandinganTerakhir[0]->nama_turnamen }}</strong>
                                        {{ $pertandinganTerakhir[0]->tanggal }} |
                                        {{ $pertandinganTerakhir[0]->waktu }}
                                    </p>
                                    <ul class="match-teams-vs" style="display:flex; justify-content:space-around;">
                                        <li class="team-logo">
                                            @if ($pertandinganTerakhir[0]->tuanRumah->logo != 'default.png' && Storage::disk('public')->exists($pertandinganTerakhir[0]->tuanRumah->logo))
                                                <img src="{{ asset('storage/' . $pertandinganTerakhir[0]->tuanRumah->logo) }}" alt="" style="height: 50px">
                                                {{-- <div class="logo-container bg-cover-logo"
                                                    style="background-image: url('{{ asset('storage/' . $pertandinganTerakhir[0]->tuanRumah->logo) }}'); height:60px;">
                                                </div> --}}
                                                {{-- <img src="{{ asset('storage/' . $pertandinganTerakhir[0]->tuanRumah->logo) }}"
                                                    alt="Logo tim" width="50" height="60" class="img-fit-content"> --}}
                                            @elseif ( $pertandinganTerakhir[0]->tuanRumah->logo != 'default.png' && filter_var($pertandinganTerakhir[0]->tuanRumah->logo, FILTER_VALIDATE_URL))
                                                <img src="{{ $pertandinganTerakhir[0]->tuanRumah->logo }}" alt="" style="height: 50px">
                                            @else
                                                {{-- <div class="logo-container bg-cover-logo" style="height:60px;"> --}}
                                                    <img src="{{ asset('images/mlogo1.png') }}" alt="Logo tim"
                                                        class="img-fit-content">
                                                {{-- </div> --}}
                                            @endif
                                            <strong>{{ $pertandinganTerakhir[0]->tuanRumah->nama_tim }}</strong>
                                        </li>
                                        <li class="mvs">
                                            <ul class="mres" style="display: flex;">
                                                <li>
                                                    <strong>{{ $pertandinganTerakhir[0]->skor_tuan_rumah }}</strong>`
                                                    <span>
                                                        @if (empty($pertandinganTerakhir[0]))
                                                            -
                                                        @elseif ($pertandinganTerakhir[0]->skor_tuan_rumah == $pertandinganTerakhir[0]->skor_tamu)
                                                            D
                                                        @elseif ($pertandinganTerakhir[0]->skor_tuan_rumah < $pertandinganTerakhir[0]->skor_tamu)
                                                            L
                                                        @else
                                                            W
                                                        @endif
                                                    </span>
                                                </li>

                                                <li> <strong>{{ $pertandinganTerakhir[0]->skor_tamu }}</strong>
                                                    <span>
                                                        @if (empty($pertandinganTerakhir[0]))
                                                            -
                                                        @elseif ($pertandinganTerakhir[0]->skor_tamu == $pertandinganTerakhir[0]->skor_tuan_rumah)
                                                            D
                                                        @elseif ($pertandinganTerakhir[0]->skor_tamu < $pertandinganTerakhir[0]->skor_tuan_rumah)
                                                            L
                                                        @else
                                                            W
                                                        @endif
                                                    </span>
                                                </li>
                                            </ul>
                                        </li>
                                        <li class="team-logo">
                                            @if ($pertandinganTerakhir[0]->timTamu->logo != 'default.png' && Storage::disk('public')->exists($pertandinganTerakhir[0]->timTamu->logo))
                                                <img src="{{ asset('storage/' . $pertandinganTerakhir[0]->timTamu->logo) }}" alt="" style="height: 50px">
                                                {{-- <div class="logo-container bg-cover-logo"
                                                    style="background-image: url('{{ asset('storage/' . $pertandinganTerakhir[0]->timTamu->logo) }}'); height:60px;">
                                                </div> --}}
                                                {{-- <img src="{{ asset('storage/' . $pertandinganTerakhir[0]->timTamu->logo) }}"
                                                alt="Logo tim" width="50" height="60" class="img-fit-content"> --}}
                                            @elseif ($pertandinganTerakhir[0]->timTamu->logo != 'default.png' && filter_var($pertandinganTerakhir[0]->timTamu->logo, FILTER_VALIDATE_URL))
                                                <img src="{{ $pertandinganTerakhir[0]->timTamu->logo }}" alt="" style="height: 50px">
                                            @else
                                                {{-- <div class="logo-container" style="height:60px;"> --}}
                                                    <img src="{{ asset('images/mlogo1.png') }}" alt="Logo tim" style="height: 50px">
                                                {{-- </div> --}}
                                            @endif
                                            <strong>{{ $pertandinganTerakhir[0]->timTamu->nama_tim }}</strong>
                                        </li>
                                    </ul>
                                    <div class="matchreport"> <a
                                            href="{{ route('turnamen.going_front.detail', ['id' => $pertandinganTerakhir[0]->id]) }}">Match
                                            Report</a> </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <!--Sidebar End-->


                </div>
                <div class="container my-4">
                    @include('turnamen.component.tabList')
                    @if ($turnamen->jenis_turnamen_id != 2)
                        <hr>
                        @include('turnamen.component.groups')
                    @endif
                </div>

            </div>
        </div>
        <!--End-->
    </div>


    <!--team Page End-->
@endsection
