@extends('layouts.main')
@section('title', 'Turnamen Berlangsung')
@section('slider')
    <!--Main Slider Start-->
    <div class="inner-banner-header wf100">
        <h1 data-generated="Fixtures">{{ $title }}</h1>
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
    <div class="main-content innerpagebg wf100">
        <!--team Page Start-->
        <div class="team wf100 p80">
            <!--Start-->
            <div class="player-squad">
                <div class="container">
                    <div class="row">
                        <!--Fixture Start-->
                        <div class="col-lg-12 col-md-12">
                            <!--Last Match Result Start-->
                            <div class="next-match-box">
                                <h6>Now Playing</h6>
                                <div class="row">
                                    @if (empty($pertandingan))
                                        <div class="col-md-12">
                                            <div class="team-logo-right">
                                                <strong>Belum ada pertandingan</strong>
                                            </div>
                                        </div>
                                    @else
                                        <div class="col-md-4">
                                            <div class="team-logo-right"><img
                                                    src="{{ asset('storage/' . $pertandingan->tuanRumah->logo) }}"
                                                    alt="Logo tim" width="50" height="60">
                                                <strong>{{ $pertandingan->tuanRumah->nama_tim }} </strong>
                                                <h1 class="text-center py-3">{{ $pertandingan->skor_tuan_rumah }}</h1>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="nms-info">
                                                <strong class="vs">VS</strong>
                                                <p> <strong>{{ $pertandingan->nama_turnamen }}</strong></p>
                                                <p>{{ $pertandingan->tanggal }} |
                                                    {{ $pertandingan->waktu }}</p>
                                                <p><span>{{ $pertandingan->stadion }}</span> </p>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="team-logo-left"><img
                                                    src="{{ asset('storage/' . $pertandingan->timTamu->logo) }}"
                                                    alt="Logo tim" width="50" height="60">
                                                <strong>{{ $pertandingan->timTamu->nama_tim }} </strong>
                                                <h1 class="text-center py-3">{{ $pertandingan->skor_tamu }}</h1>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                                {{-- <div class="defaultCountdown"></div> --}}
                            </div>
                            <!--Last Match Result End-->

                            <!--Mathes Grid-->
                            <!--Mathes Grid-->
                        </div>
                        <!--Fixture End-->
                        <!--Sidebar Start-->

                    </div>
                    <!--Sidebar End-->
                </div>
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="point-table-widget">
                                <table class="table table-hover text-center">
                                    <thead>
                                        <tr>
                                            <th colspan="6">Live</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {{-- <tr class="text-center">
                                            <td width="50%">{{ $pertandingan->tuanRumah->nama_tim }}</td>
                                            <td colspan="3">Waktu</td>
                                            <td width="50%">{{ $pertandingan->timTamu->nama_tim }}</td>
                                        </tr> --}}
                                        @forelse ($pertandingan->matchDetail->matchEvent as $e)
                                            <tr>
                                                @if ($e->tim_id == $pertandingan->tuanRumah->id)
                                                    <td>
                                                        [{{ $e->pemain->no_punggung }}]
                                                        {{ $e->pemain->nama_pemain }} -
                                                        {{ $e->pemain->nama_lengkap }}
                                                    </td>
                                                    <td>
                                                        @switch($e->peristiwa)
                                                            @case('GOL')
                                                                <img src="{{ asset('icon-events/ball.png') }}" width="20">
                                                            @break

                                                            @case('KUNING')
                                                                <img src="{{ asset('icon-events/yellow-card.png') }}"
                                                                    width="20">
                                                            @break

                                                            @case('MERAH')
                                                                <img src="{{ asset('icon-events/red-card.png') }}" width="20">
                                                            @break

                                                            @case('PERGANTIAN MASUK')
                                                                <img src="{{ asset('icon-events/triangle-up.png') }}"
                                                                    width="20">
                                                            @break

                                                            @case('PERGANTIAN KELUAR')
                                                                <img src="{{ asset('icon-events/triangle-down.png') }}"
                                                                    width="20">
                                                            @break

                                                            @default
                                                        @endswitch
                                                    </td>
                                                    <td>'{{ $e->waktu }}</td>
                                                    <td></td>
                                                    <td></td>
                                                @endif
                                                @if ($e->tim_id == $pertandingan->timTamu->id)
                                                    <td></td>
                                                    <td></td>
                                                    <td>'{{ $e->waktu }}</td>
                                                    <td>
                                                        @switch($e->peristiwa)
                                                            @case('GOL')
                                                                <img src="{{ asset('icon-events/ball.png') }}" width="20">
                                                            @break

                                                            @case('KUNING')
                                                                <img src="{{ asset('icon-events/yellow-card.png') }}"
                                                                    width="20">
                                                            @break

                                                            @case('MERAH')
                                                                <img src="{{ asset('icon-events/red-card.png') }}" width="20">
                                                            @break

                                                            @case('PERGANTIAN MASUK')
                                                                <img src="{{ asset('icon-events/triangle-up.png') }}"
                                                                    width="20">
                                                            @break

                                                            @case('PERGANTIAN KELUAR')
                                                                <img src="{{ asset('icon-events/triangle-down.png') }}"
                                                                    width="20">
                                                            @break

                                                            @default
                                                        @endswitch
                                                    </td>
                                                    <td>[{{ $e->pemain->no_punggung }}]
                                                        {{ $e->pemain->nama_pemain }} -
                                                        {{ $e->pemain->nama_lengkap }}</td>
                                                @endif

                                            </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="8">No Data Found</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="container mt-5">
                        <div class="row">
                            @forelse ($squad as $s)

                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header">
                                            <u>
                                                <h5 class="d-block">{{ $s['nama_tim'] }}</h5>
                                            </u>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">

                                                <div class="col-lg-6">
                                                    <h6>Line Up</h6>
                                                    @foreach ($s['squad'] as $sq)
                                                        @if ($sq->status == 'LINEUP')
                                                            <li style="list-style: none;">
                                                                [{{ $sq->no_punggung }}] {{ $sq->nama_pemain }}
                                                            </li>
                                                        @endif
                                                    @endforeach
                                                </div>
                                                <div class="col-lg-6">
                                                    <h6>Substitution</h6>
                                                    @foreach ($s['squad'] as $sq)
                                                        @if ($sq->status == 'SUBSTITUTION')
                                                            <li style="list-style: none;">
                                                                [{{ $sq->no_punggung }}] {{ $sq->nama_pemain }}
                                                            </li>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <h1 class="text-center text-secondary">No Squad Found</h1>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
            <!--End-->
        </div>
        <!--team Page End-->
        </div>
        <!--Main Content End-->
    @endsection
