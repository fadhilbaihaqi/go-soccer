<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PDF MATCH RESULT</title>
    <style>
        /* reset css */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Impact, Haettenschweiler, 'Arial Narrow Bold', sans-serif;
        }

        .img {
            width: 100px;
        }

        .header {
            padding: 20px;
        }

        .table-header {
            width: 100%;
        }

        /* .pt-20 {
            padding-top: 20px;
        } */

        .pt-40 {
            padding-top: 40px;
        }

        /* .pr-5 {
            padding-right: 5px;
        } */

        /* .pl-10 {
            padding-left: 10px;
        } */

        /* .pl-40 {
            padding-left: 40px;
        } */

        /* .mr-5 {
            margin-right: 5px;
        } */

        /* .table-item {
            width: 100%;
        } */

        /* .table-striped {
            border-collapse: collapse;
            width: 100%;
        } */

        /* .table-striped th {
            background-color: #f2f2f2;
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        } */

        /* .table-striped td {
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        } */

        /* .table-stripedz {
            border-collapse: collapse;
            width: 100%;
        } */

        /* .table-stripedz th {
            background-color: #ffffff;
            padding: 4px;
            text-align: left;
        } */

        /* .table-stripedz td {
            padding: 4px;
            text-align: left;
        } */

        .card {
            border: 1px solid #ddd;
            padding: 10px;
            width: 300px;
            background-color: #f2f2f2;
            border-radius: 10px;
        }
    </style>
</head>

<body>
    <div class="main">
        <div class="header">
            <table class="table-header" width="100%">
                <tr>
                    <td width="20%">
                        <img class="img" src="https://socceracademia.id/images/logo-soccer-sidebar.png" alt="logo" class="img">
                    </td>
                    <td style="text-align: center; width: 60%;">
                        <h2><b>MATCH REPORT</b></h2>
                        <h3>{{ strtoupper($data['nama_turnamen']) }} - {{ $data['date'] }}</h3>
                    </td>
                    <td width="20%" align="right">
                        <img class="img" src="{{$data['logo_turnamen']}}" alt="logo_turnamen" class="img">
                    </td>
                </tr>
            </table>
            <hr style="border:0.2px solid grey pt-20">

            <br>
            <div style="margin-bottom: 6px">
                <b>
                    <h5>{{ strtoupper($data['pertandingan']['tuan_rumah']) }}
                        &nbsp; VS &nbsp;
                        {{ strtoupper($data['pertandingan']['tim_tamu']) }}
                        &nbsp; &nbsp; &nbsp;
                        {{ strtoupper($data['pertandingan']['skor_tuan_rumah']) }}
                        -
                        {{ strtoupper($data['pertandingan']['skor_tamu']) }}
                    </h5>
                </b>
            </div>
            <table>
                <thead>
                    <tr style="font-size: 12px">
                        {{-- <td>#</td> --}}
                        <td width="20%">Tanggal: {{ $data['pertandingan']['waktu'] }}</td>
                        <td width="20%">Stadion: {{ $data['pertandingan']['stadion'] }}</td>
                        <td width="20%">Cuaca: {{ $data['pertandingan']['cuaca'] }}</td>
                        <td width="20%">Penonton: {{ $data['pertandingan']['penonton'] ?? 0 }}</td>
                    </tr>
                </thead>
            </table>
            <br>

            <table width="100%" style="font-size: 12px; font-weight:100;">
                <tbody>
                    <tr>
                        <td>Wasit: </td>
                        <td>{{ ucwords($data['pertandingan']['wasit']) }}</td>
                        <td>Cadangan Wasit: </td>
                        <td>{{ ucwords($data['pertandingan']['wasit_cadangan']) }}</td>
                        <td>General Coordinator:</td>
                        <td>{{ ucwords($data['pertandingan']['general_coordinator']) }}</td>
                    </tr>
                    <tr>
                        <td>Asisten Wasit 1:</td>
                        <td>{{ ucwords($data['pertandingan']['asisten_wasit_1']) }}</td>
                        <td>Penilai Wasit: </td>
                        <td>{{ ucwords($data['pertandingan']['penilai_wasit']) }}</td>
                        <td>Media Officer: </td>
                        <td>{{ ucwords($data['pertandingan']['media_officer']) }}</td>
                    </tr>
                    <tr>
                        <td>Asisten Wasit 2: </td>
                        <td>{{ ucwords($data['pertandingan']['asisten_wasit_2']) }}</td>
                        <td>Match Commissioner:</td>
                        <td>{{ ucwords($data['pertandingan']['match_commisioner']) }}</td>
                        <td>Jersey </td>
                        <td> {{ ucwords($data['pertandingan']['jersey']) }}</td>
                    </tr>
                </tbody>
            </table>

            <br>
            <table width="100%">
                <tr>
                    <th>{{ strtoupper($data['pertandingan']['tuan_rumah']) }}</th>
                    <th>{{ strtoupper($data['pertandingan']['tim_tamu']) }}</th>
                </tr>
            </table>

            {{-- TABEL SQUAD TIM TAMU DAN TIM TUAN RUMAH --}}
            <table width="100%">
                <tr align="left">
                    <th width="50%" colspan="3">Line Up</th>
                    <th width="50%" colspan="3">Line Up</th>
                </tr>
                <tr>
                    <td colspan="3">
                        <table>
                            @foreach ($data['squad_tuan_rumah']['squad'] as $sq)
                                @if ($sq->status == 'LINEUP')
                                    <tr>
                                        <td width="1%">[{{ $sq->no_punggung }}] - </td>
                                        <td width="30%">{{ $sq->nama_pemain }}</td>
                                        <td></td>
                                    </tr>
                                @endif
                            @endforeach
                        </table>
                    </td>
                    <td colspan="3">
                        <table>
                            @foreach ($data['squad_tamu']['squad'] as $sq)
                                @if ($sq->status == 'LINEUP')
                                    <tr>
                                        <td width="1%">[{{ $sq->no_punggung }}] - </td>
                                        <td width="30%">{{ $sq->nama_pemain }}</td>
                                        <td></td>
                                    </tr>
                                @endif
                            @endforeach
                        </table>
                    </td>
                </tr>
            </table>


            <br>
            {{-- SUBTITUTES TIM TUAN RUMAH DAN TIM TAMU --}}
            <table width="100%">
                <tr align="left">
                    <th width="50%" colspan="3">Substitutes</th>
                    <th width="50%" colspan="3">Substitutes</th>
                </tr>
                <tr>
                    <td colspan="3">
                        <table>
                            @foreach ($data['squad_tuan_rumah']['squad'] as $sq)
                                @if ($sq->status == 'SUBSTITUTION')
                                    <tr>
                                        <td width="1%">[{{ $sq->no_punggung }}] - </td>
                                        <td width="30%">{{ $sq->nama_pemain }}</td>
                                        <td></td>
                                    </tr>
                                @endif
                            @endforeach
                        </table>
                    </td>
                    <td colspan="3">
                        <table>
                            @foreach ($data['squad_tamu']['squad'] as $sq)
                                @if ($sq->status == 'SUBSTITUTION')
                                    <tr>
                                        <td width="1%">[{{ $sq->no_punggung }}] - </td>
                                        <td width="30%">{{ $sq->nama_pemain }}</td>
                                        <td></td>
                                    </tr>
                                @endif
                            @endforeach
                        </table>
                    </td>
                </tr>
            </table>


            <br>
            <table width="100%">
                <tr>
                    <td align="left">Head Coach: {{ strtoupper($data['pertandingan']['pelatih_tuan_rumah']) }}</td>
                    <td align="left">Head Coach: {{ strtoupper($data['pertandingan']['pelatih_tim_tamu']) }}</td>
                </tr>
            </table>


            {{-- MATCH EVENT --}}
            <br>
            <h4>Match Events</h4>
            <table width="100%">
            @forelse ($data['event'] as $e)
                <tr>
                @if ($e->tim_id == $data['pertandingan']['tuan_rumah_id'])
                    <td>
                        [{{ $e->pemain->no_punggung }}]
                        {{ $e->pemain->nama_pemain }} -
                        {{ $e->pemain->nama_lengkap }}
                    </td>
                    <td>
                        @switch($e->peristiwa)
                            @case('GOL')
                                <img src="https://socceracademia.id/icon-events/ball.png"
                                    width="14">
                            @break

                            @case('KUNING')
                                <img src="https://socceracademia.id/icon-events/yellow-card.png"
                                    width="16">
                            @break

                            @case('MERAH')
                                <img src="https://socceracademia.id/icon-events/red-card.png"
                                    width="16">
                            @break

                            @case('PERGANTIAN MASUK')
                                <img src="https://socceracademia.id/icon-events/triangle-up.png"
                                    width="14">
                            @break

                            @case('PERGANTIAN KELUAR')
                                <img src="https://socceracademia.id/icon-events/triangle-down.png"
                                    width="14">
                            @break

                            @default
                        @endswitch
                    </td>
                    <td>'{{ $e->waktu }}</td>
                    <td></td>
                    <td></td>
                @endif
                @if ($e->tim_id == $data['pertandingan']['tim_tamu_id'])
                    <td></td>
                    <td></td>
                    <td>'{{ $e->waktu }}</td>
                    <td>
                        @switch($e->peristiwa)
                            @case('GOL')
                                <img src="https://socceracademia.id/icon-events/ball.png"
                                    width="14">
                            @break

                            @case('KUNING')
                                <img src="https://socceracademia.id/icon-events/yellow-card.png"
                                    width="16">
                            @break

                            @case('MERAH')
                                <img src="https://socceracademia.id/icon-events/red-card.png"
                                    width="16">
                            @break

                            @case('PERGANTIAN MASUK')
                                <img src="https://socceracademia.id/icon-events/triangle-up.png"
                                    width="14">
                            @break

                            @case('PERGANTIAN KELUAR')
                                <img src="https://socceracademia.id/icon-events/triangle-down.png"
                                    width="14">
                            @break

                            @default
                        @endswitch
                    </td>
                    <td>[{{ $e->pemain->no_punggung }}]
                        {{ $e->pemain->nama_pemain }} -
                        {{ $e->pemain->nama_lengkap }}
                    </td>
                @endif
                </tr>
                @endforeach
            </table>

            <br><br><br>
            <table class="pt-40">
                <tr>
                    <td class="card">
                        <b>Soccer Academia</b>
                        <p>
                            Jln Wanamulya no 7 Karang Mulya
                        </p>
                        <p>Karang Tengah.</p>
                        <p>Tangerang Kode Pos: 15157.</p>
                        <p>Banten, Indonesia.</p>
                    </td>
                </tr>
            </table> 
        </div>
    </div>
</body>

</html>
