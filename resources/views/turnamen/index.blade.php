@extends('layouts.main')
@section('title', 'Upcoming Match')
@section('slider')
    <!--Main Slider Start-->
    <div class="match-header-turnamen upcoming-match wf100">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <u>
                        <h1 class="text-center text-white">{{ $title }}</h1>
                    </u>
                    <ul class="teamz">
                        <div class="gt-breadcrumbs">
                            <ul>
                                <li> <a href="{{ route('/') }}" class="active"> <i class="fas fa-home"></i> Home </a> </li>
                                <li> <a href="#">{{ $title }} </a> </li>
                            </ul>
                        </div>
                    </ul>
                </div>
            </div>
        </div>
        {{-- <div class="match-counter">
            <div class="container">
                <div class="defaultCountdown"></div>
            </div>
        </div> --}}
    </div>
    <!--Main Slider Start #b4b4b4-->
@endsection
@section('content')
    {{-- <div class="main-content"> --}}
        <!--Product Page Start-->
        <div class="shop wf100 bg-main-front-custom">
            <!--Products Filter Start-->
            @include('turnamen.listTurnamen');
            <!--Products Filter End-->
        </div>
        <!--Product Page End-->
    {{-- </div> --}}
@endsection
