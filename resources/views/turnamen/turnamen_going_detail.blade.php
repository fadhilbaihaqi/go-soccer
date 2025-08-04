@extends('layouts.main')
@section('title', 'Turnamen Berlangsung')
@section('slider')
    <!--Main Slider Start-->
    <div class="match-header wf100">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h5>{{ $pertandingan->turnamen->nama_turnamen }}</h5>
                    {{-- <p>Indy Eleven Qualified for Semi Final</p> --}}
                    <ul class="teamz">
                        <li class="mt-left">
                            @if ($pertandingan->tuanRumah->logo != 'default.png' && Storage::disk('public')->exists($pertandingan->tuanRumah->logo))
                                <img class="img-fit-content-head bg-white rounded-circle"
                                    src="{{ asset('storage/' . $pertandingan->tuanRumah->logo) }}" alt="">
                            @elseif ($pertandingan->tuanRumah->logo != 'default.png' && filter_var($pertandingan->tuanRumah->logo, FILTER_VALIDATE_URL))
                                <img class="img-fit-content-head bg-white rounded-circle" src="{{ $pertandingan->tuanRumah->logo }}" alt="">
                            @else
                                <img class="img-fit-content-head bg-white rounded-circle"
                                    src="{{ asset('images/mlogo1.png') }}" alt="">
                            @endif
                            <strong>{{ $pertandingan->tuanRumah->nama_tim }} </strong>
                        </li>
                        <li class="mt-center-score">
                            <div class="score-left">
                                <span id="skor-tuan-rumah-text">{{ $pertandingan->skor_tuan_rumah }}</span>
                                @if ($pertandingan->skor_tuan_rumah > $pertandingan->skor_tamu)
                                    <strong>win</strong>
                                @elseif($pertandingan->skor_tuan_rumah < $pertandingan->skor_tamu)
                                    <strong>loss</strong>
                                @else
                                    <strong>draw</strong>
                                @endif
                            </div>
                            <div class="score-right">
                                <span id="skor-tamu-text">{{ $pertandingan->skor_tamu }}</span>
                                @if ($pertandingan->skor_tuan_rumah < $pertandingan->skor_tamu)
                                    <strong>win</strong>
                                @elseif($pertandingan->skor_tuan_rumah > $pertandingan->skor_tamu)
                                    <strong>loss</strong>
                                @else
                                    <strong>draw</strong>
                                @endif
                            </div>
                        </li>
                        <li class="mt-right">
                            @if ($pertandingan->timTamu->logo != 'default.png' && Storage::disk('public')->exists($pertandingan->timTamu->logo))
                                <img class="img-fit-content-head bg-white rounded-circle"
                                    src="{{ asset('storage/' . $pertandingan->timTamu->logo) }}" alt="">
                            @elseif ($pertandingan->timTamu->logo != 'default.png' && filter_var($pertandingan->timTamu->logo, FILTER_VALIDATE_URL))
                                <img class="img-fit-content-head bg-white rounded-circle" src="{{ $pertandingan->timTamu->logo }}" alt="">
                            @else
                                <img class="img-fit-content-head bg-white rounded-circle"
                                    src="{{ asset('images/mlogo1.png') }}" alt="">
                            @endif
                            <strong>{{ $pertandingan->timTamu->nama_tim }}</strong>
                        </li>
                    </ul>
                    {{-- <ul class="match-score">
                        <li class="text-right">
                            <p>Charlie Darren <span>(1 goal)</span> <i class="fas fa-futbol"></i></p>
                            <p>kevin Jamie <span>(1 goal)</span> <i class="fas fa-futbol"></i></p>
                        </li>
                        <li class="text-left">
                            <p><i class="fas fa-futbol"></i> Jon Taylor <span>(1 goal)</span></p>
                            <p><i class="fas fa-futbol"></i> Steven Dean <span>(1 goal)</span></p>
                            <p><i class="fas fa-futbol"></i> Smith Ross <span>(1 goal)</span></p>
                        </li>
                    </ul> --}}
                </div>
            </div>
        </div>
        <ul class="m-date-loc">
            <li><i class="fas fa-calendar-alt"></i> {{ $pertandingan->tanggal }} |
                {{ $pertandingan->waktu }}</li>
            <li class="pipeline"> | </li>
            <li><i class="fas fa-map-marker-alt"></i> {{ $pertandingan->stadion }}</li>
        </ul>
    </div>
    <!--Main Slider Start-->
@endsection


@section('content')
    <!--Main Content Start-->
    <div class="innerpagebg wf100">
        <!--team Page Start-->
        <div class="team wf100 p50 bg-main-front-custom">
            <!--Start-->
            <div class="player-squad">
                <div class="container">
                    <div class="team-one-scrore">
                        <h4 class="text-center">Live Event</h4>
                        <table class="table table-hover text-center">
                            <tbody id="live-event">
                                {{-- <tr class="text-center">
                                    <td width="50%">{{ $pertandingan->tuanRumah->nama_tim }}</td>
                                    <td colspan="3">Waktu</td>
                                    <td width="50%">{{ $pertandingan->timTamu->nama_tim }}</td>
                                </tr> --}}
                                @forelse ($event as $e)
                                    <tr>
                                        @if ($e->tim_id == $pertandingan->tuanRumah->id)
                                            <td style="width: 30%">
                                                [{{ $e->pemain->no_punggung }}]
                                                {{-- {{ $e->pemain->nama_pemain }} - --}}
                                                {{ $e->pemain->nama_lengkap }}
                                            </td>
                                            <td style="width:5%;">
                                                @switch($e->peristiwa)
                                                    @case('GOL')
                                                        <img src="{{ asset('icon-events/ball.png') }}" width="20">
                                                    @break

                                                    @case('KUNING')
                                                        <img src="{{ asset('icon-events/yellow-card.png') }}" width="20">
                                                    @break

                                                    @case('MERAH')
                                                        <img src="{{ asset('icon-events/red-card.png') }}" width="20">
                                                    @break

                                                    @case('PERGANTIAN MASUK')
                                                        <img src="{{ asset('icon-events/triangle-up.png') }}" width="20">
                                                    @break

                                                    @case('PERGANTIAN KELUAR')
                                                        <img src="{{ asset('icon-events/triangle-down.png') }}" width="20">
                                                    @break

                                                    @default
                                                @endswitch
                                            </td>
                                            <td>'{{ $e->waktu }}</td>
                                            <td>&nbsp;</td>
                                            <td>&nbsp;</td>
                                        @endif
                                        @if ($e->tim_id == $pertandingan->timTamu->id)
                                            <td>&nbsp;</td>
                                            <td>&nbsp;</td>
                                            <td>'{{ $e->waktu }}</td>
                                            <td style="width:5%;">
                                                @switch($e->peristiwa)
                                                    @case('GOL')
                                                        <img src="{{ asset('icon-events/ball.png') }}" width="20">
                                                    @break

                                                    @case('KUNING')
                                                        <img src="{{ asset('icon-events/yellow-card.png') }}" width="20">
                                                    @break

                                                    @case('MERAH')
                                                        <img src="{{ asset('icon-events/red-card.png') }}" width="20">
                                                    @break

                                                    @case('PERGANTIAN MASUK')
                                                        <img src="{{ asset('icon-events/triangle-up.png') }}" width="20">
                                                    @break

                                                    @case('PERGANTIAN KELUAR')
                                                        <img src="{{ asset('icon-events/triangle-down.png') }}" width="20">
                                                    @break

                                                    @default
                                                @endswitch
                                            </td>
                                            <td style="width: 30%">[{{ $e->pemain->no_punggung }}]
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
                <div class="container">
                    <b class="mt-4"><u>
                            <h2>Squad</h2>
                        </u></b>
                    <div class="row mt-2">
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
                            <h3 class="text-center">No Squad Found</h1>
                        @endforelse
                    </div>

                </div>
                <div class="container mt-4">
                    <div class="player-bio">
                        <h4>Match Report</h4>
                        <div class="txt">
                            <div class="row">
                                <div class="col-md-6">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Stadion</th>
                                                <td>:</td>
                                                <td>{{ $pertandingan->stadion }}</td>
                                            </tr>
                                            <tr>
                                                <th>Cuaca</th>
                                                <td>:</td>
                                                <td>{{ $pertandingan->matchDetail->cuaca }}</td>
                                            </tr>
                                            <tr>
                                                <th>Suhu</th>
                                                <td>:</td>
                                                <td>{{ $pertandingan->matchDetail->suhu }}</td>
                                            </tr>
                                            <tr>
                                                <th>Penonton</th>
                                                <td>:</td>
                                                <td>{{ $pertandingan->matchDetail->penonton }}</td>
                                            </tr>
                                            <tr>
                                                <th>General Coordinator</th>
                                                <td>:</td>
                                                <td>{{ $pertandingan->matchDetail->general_coordinator }}</td>
                                            </tr>
                                            <tr>
                                                <th>Match Commisoner</th>
                                                <td>:</td>
                                                <td>{{ $pertandingan->matchDetail->match_commisioner }}</td>
                                            </tr>
                                            <tr>
                                                <th>Media Officer</th>
                                                <td>:</td>
                                                <td>{{ $pertandingan->matchDetail->media_officer }}</td>
                                            </tr>
                                            <tr>
                                                <th>Addtional Time</th>
                                                <td>:</td>
                                                <td>HT : {{ $pertandingan->matchDetail->first_half }}
                                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; FT:
                                                    {{ $pertandingan->matchDetail->second_half }}</td>
                                            </tr>
                                        </thead>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Wasit</th>
                                                <td>:</td>
                                                <td>{{ $pertandingan->matchDetail->wasit }}</td>
                                            </tr>
                                            <tr>
                                                <th>assisten Wasit 1</th>
                                                <td>:</td>
                                                <td>{{ $pertandingan->matchDetail->assisten_wasit_1 }}</td>
                                            </tr>
                                            <tr>
                                                <th>assisten Wasit 2</th>
                                                <td>:</td>
                                                <td>{{ $pertandingan->matchDetail->assisten_wasit_2 }}</td>
                                            </tr>
                                            <tr>
                                                <th>Wasit Cadangan</th>
                                                <td>:</td>
                                                <td>{{ $pertandingan->matchDetail->wasit_cadangan }}</td>
                                            </tr>
                                            <tr>
                                                <th>Penilai Wasit</th>
                                                <td>:</td>
                                                <td>{{ $pertandingan->matchDetail->penilai_wasit }}</td>
                                            </tr>
                                            <tr>
                                                <th>Jersey Tuan Rumah</th>
                                                <td>:</td>
                                                <td>{{ $pertandingan->matchDetail->jersey_home }}</td>
                                            </tr>
                                            <tr>
                                                <th>Jersey Tim Tamu</th>
                                                <td>:</td>
                                                <td>{{ $pertandingan->matchDetail->jersey_away }}</td>
                                            </tr>
                                        </thead>
                                    </table>
                                </div>
                            </div>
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

    @push('pusher')
        <script src="{{ asset('js/pusher.min.js') }}"></script>
        <script>
            // Enable pusher logging - don't include this in production
            // Pusher.logToConsole = true;

            var pusher = new Pusher('10d5a31ef3ebb754bc16', {
                cluster: 'ap1'
            });

            var channel = pusher.subscribe('{{ $pertandingan->id }}');
            channel.bind('my-event', function(data) {
                let event = document.getElementById('live-event');
                let newTr = document.createElement('tr');
                newTr.innerHTML = data.component;
                event.appendChild(newTr);
                let skorElement, skorValue;
                if (data.tuan_rumah) {
                    skorElement = document.getElementById('skor-tuan-rumah-text');
                    skorValue = parseInt(data.tuan_rumah.skor_tuan_rumah);
                } else if (data.tim_tamu) {
                    skorElement = document.getElementById('skor-tamu-text');
                    skorValue = parseInt(data.tim_tamu.skor_tamu);
                }

                if (skorElement && !isNaN(skorValue)) {
                    skorElement.innerText = skorValue;
                }
            });
        </script>
    @endpush
