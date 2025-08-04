@extends('layouts.main')
@section('title', 'Point Table')
@section('slider')
    <!--Main Slider Start-->
    <div class="inner-banner-header wf100">
        <h1 data-generated="Point Table">Point Table {{ ucwords($namaTurnamen) }}</h1>
        <div class="gt-breadcrumbs">
            <ul>
                <li> <a href="#" class="active"> <i class="fas fa-home"></i> Home </a> </li>
                <li> <a href="#"> Point Table {{ ucwords($namaTurnamen) }} </a> </li>
            </ul>
        </div>
    </div>
    <!--Main Slider Start-->
@endsection

@section('content')
    <!--Main Content Start-->
    <div class="">
        <!--team Page Start-->
        <div class="team wf100 p80 bg-main-front-custom !important">
            <!--Start-->
            <div class="point-table">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="point-table-widget">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Rank</th>
                                            <th>Logo Tim</th>
                                            <th>Nama Tim</th>
                                            <th>Played</th>
                                            <th>Win</th>
                                            <th>Draw</th>
                                            <th>Loss</th>
                                            <th>Points</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($klasemen as $k)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>
                                                    @if ($k->logo != 'default.png' && Storage::disk('public')->exists($k->logo))
                                                        <img src="{{ asset('storage/' . $k->logo) }}" alt="logo" style="width: 50px; height: 50px;">
                                                    @elseif ($k->logo != 'default.png' && filter_var($k->logo, FILTER_VALIDATE_URL))
                                                        <img src="{{ $k->logo }}" alt="logo" style="width: 50px; height: 50px;">
                                                    @else
                                                        <img src="{{ asset('images/mlogo1.png') }}" alt="logo" style="width: 50px; height: 50px;">
                                                    @endif
                                                    {{-- <img src="{{ asset('storage/' . $k->logo) }}" alt="logo" style="width: 50px; height: 50px;"> --}}
                                                    {{-- <strong>{{ $k->nama_tim }}</strong> --}}
                                                </td>
                                                <td><strong>{{ $k->nama_tim }}</strong></td>
                                                <td>{{ $k->total_main }}</td>
                                                <td>{{ $k->total_menang }}</td>
                                                <td>{{ $k->total_draw }}</td>
                                                <td>{{ $k->total_kalah }}</td>
                                                <td><strong>{{ $k->point }}</strong></td>
                                            </tr>
                                        @endforeach
                                        
                                    </tbody>
                                </table>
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
