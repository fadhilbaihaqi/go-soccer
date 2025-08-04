@extends('layouts.main')
@section('title', 'Homepage')
@section('slider')
    <div class="main-slider">
        <div class="home2-slider rev_slider_wrapper">
            <!-- START REVOLUTION SLIDER -->
            <div class="rev_slider_wrapper fullwidthbanner-container">
                <div id="rev-slider2" class="rev_slider fullwidthabanner">
                    <ul>
                        <li data-transition="fade">
                            <img src="images/banner-home-1.png" alt="" width="1920" height="750"
                                data-bgposition="top center" data-bgfit="cover" data-bgrepeat="no-repeat"
                                data-bgparallax="1">
                            <div class="tp-caption  tp-resizeme" data-x="right" data-hoffset="350" data-y="top"
                                data-voffset="0" data-transform_idle="o:1;"
                                data-transform_in="x:[-75%];y:0px;z:0;rX:0;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;opacity:0.01;s:3000;e:Power3.easeOut;"
                                data-transform_out="s:1000;e:Power3.easeInOut;s:1000;e:Power3.easeInOut;"
                                data-mask_in="x:[100%];y:0;s:inherit;e:inherit;" data-splitin="none" data-splitout="none"
                                data-start="700">
                                {{-- <div class="slide-content-box">
                                    <img src="images/slide1-player.png" alt="">
                                </div> --}}
                            </div>
                            <div class="tp-caption  tp-resizeme" data-x="right" data-hoffset="850" data-y="bottom"
                                data-voffset="100" data-transform_idle="o:1;"
                                data-transform_in="x:[-75%];y:0px;z:0;rX:0;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;opacity:0.01;s:3000;e:Power3.easeOut;"
                                data-transform_out="s:1000;e:Power3.easeInOut;s:1000;e:Power3.easeInOut;"
                                data-mask_in="x:[100%];y:0;s:inherit;e:inherit;" data-splitin="none" data-splitout="none"
                                data-start="700">
                                {{-- <div class="slide-content-box">
                                    <img src="images/slide1-football.png" alt="">
                                </div> --}}
                            </div>
                            <div class="tp-caption  tp-resizeme" data-x="left" data-hoffset="400" data-y="top"
                                data-voffset="205" data-transform_idle="o:1;"
                                data-transform_in="x:[-75%];y:0px;z:0;rX:0;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;opacity:0.01;s:3000;e:Power3.easeOut;"
                                data-transform_out="s:1000;e:Power3.easeInOut;s:1000;e:Power3.easeInOut;"
                                data-mask_in="x:[100%];y:0;s:inherit;e:inherit;" data-splitin="none" data-splitout="none"
                                data-start="700">
                                {{-- <div class="slide-content-box">
                                    <h1><span>Elven Stort:</span><br>
                                        Elective Player </h1>
                                </div> --}}
                            </div>
                            <div class="tp-caption  tp-resizeme" data-x="left" data-hoffset="400" data-y="top"
                                data-voffset="430" data-transform_idle="o:1;"
                                data-transform_in="x:[-175%];y:0px;z:0;rX:0;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;opacity:0.01;s:3000;e:Power3.easeOut;"
                                data-transform_out="s:1000;e:Power3.easeInOut;s:1000;e:Power3.easeInOut;"
                                data-mask_in="x:[100%];y:0;s:inherit;e:inherit;" data-splitin="none" data-splitout="none"
                                data-start="700">
                                {{-- <div class="slide-content-box"> 
                                    <a href="#">Learn More</a> 
                                </div> --}}
                            </div>
                        </li>

                        <li data-transition="fade"> <img src="images/banner-home-2.png" alt="" width="1920"
                                height="750" data-bgposition="top center" data-bgfit="cover" data-bgrepeat="no-repeat"
                                data-bgparallax="1">
                            <div class="tp-caption  tp-resizeme" data-x="right" data-hoffset="350" data-y="top"
                                data-voffset="0" data-transform_idle="o:1;"
                                data-transform_in="x:[-75%];y:0px;z:0;rX:0;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;opacity:0.01;s:3000;e:Power3.easeOut;"
                                data-transform_out="s:1000;e:Power3.easeInOut;s:1000;e:Power3.easeInOut;"
                                data-mask_in="x:[100%];y:0;s:inherit;e:inherit;" data-splitin="none" data-splitout="none"
                                data-start="700">
                                {{-- <div class="slide-content-box"> 
                                    <img src="images/slide3player.png" alt=""> 
                                </div> --}}
                            </div>
                            <div class="tp-caption  tp-resizeme" data-x="left" data-hoffset="400" data-y="top"
                                data-voffset="205" data-transform_idle="o:1;"
                                data-transform_in="x:[-75%];y:0px;z:0;rX:0;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;opacity:0.01;s:3000;e:Power3.easeOut;"
                                data-transform_out="s:1000;e:Power3.easeInOut;s:1000;e:Power3.easeInOut;"
                                data-mask_in="x:[100%];y:0;s:inherit;e:inherit;" data-splitin="none" data-splitout="none"
                                data-start="700">
                                {{-- <div class="slide-content-box">
                                    <h1><span>Power Kick to</span><br>
                                        Get Your Goals... </h1>
                                </div> --}}
                            </div>
                            <div class="tp-caption  tp-resizeme" data-x="left" data-hoffset="400" data-y="top"
                                data-voffset="430" data-transform_idle="o:1;"
                                data-transform_in="x:[-175%];y:0px;z:0;rX:0;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;opacity:0.01;s:3000;e:Power3.easeOut;"
                                data-transform_out="s:1000;e:Power3.easeInOut;s:1000;e:Power3.easeInOut;"
                                data-mask_in="x:[100%];y:0;s:inherit;e:inherit;" data-splitin="none" data-splitout="none"
                                data-start="700">
                                {{-- <div class="slide-content-box"> 
                                    <a href="#">Learn More</a> 
                                </div> --}}
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
            <!-- END REVOLUTION SLIDER -->
        </div>
    </div>
@endsection

@section('content')
    <div class=" wf100" >
        <!--Slide tabs start-->
        {{-- <div class="slider-tabs wf100">
            <div class="container">
                <div class="row">
                    <ul>
                        <li class="col-lg-4">
                            <div class="slidetab-box"> <span>01</span>
                                <h6><a href="#">Success is not Accident it’s a Result of Hard Work</a></h6>
                                <strong>NFL League</strong>
                            </div>
                        </li>
                        <li class="col-lg-4">
                            <div class="slidetab-box"> <span>02</span>
                                <h6><a href="#">Marit Lion: Player of the Month in December 2018</a></h6>
                                <strong>MBL Premiere League</strong>
                            </div>
                        </li>
                        <li class="col-lg-4">
                            <div class="slidetab-box"> <span>03</span>
                                <h6><a href="#">The will to prepare to win
                                        that makes the difference</a> </h6>
                                <strong>Carolina Baltimore</strong>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div> --}}
        <!--Slide tabs end-->

        <!--Sports Widgets Start-->
        <section class="wf100 p40 bg-main-front-custom">
            <div class="container">
                
                <div class="row">
                    <div class="col-12">
                        <div class="card bg-card-mycustom">
                            <div class="card-body">
                                <div class="justify-content-center d-flex align-items-center mt-3 mb-4">
                                    <h1 class="mb-3 pb-1 text-decoration-underline text-light">Jenis Turnamen</h1>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 col-lg-4">
                                        <div class="card">
                                            <div class="card-header text-center">
                                                <h6 class="card-title mb-0">Liga</h6>
                                            </div>
                                            <div class="card-body">
                                                <blockquote class="card-blockquote mb-0">
                                                    <ul class="list-group">
                                                        <li class="list-group-item border-0 "><i class="mdi mdi-soccer align-middle lh-1 me-2"></i>Setiap tim bertanding melawan semua tim lain dalam sistem <strong>round-robin</strong>.</li>
                                                        <li class="list-group-item border-0 "><i class="mdi mdi-soccer align-middle lh-1 me-2"></i>Pemenang ditentukan berdasarkan akumulasi poin dari seluruh pertandingan.</li>
                                                    </ul>
                                                </blockquote>
                                            </div>
                                        </div>
                                    </div><!-- end col -->
                                    <div class="col-md-4 col-lg-4">
                                        <div class="card">
                                            <div class="card-header text-center">
                                                <h6 class="card-title mb-0">Liga & Knockout</h6>
                                            </div>
                                            <div class="card-body">
                                                <blockquote class="card-blockquote mb-0">
                                                    <ul class="list-group">
                                                        <li class="list-group-item border-0 "><i class="mdi mdi-soccer align-middle lh-1 me-2"></i>Menggabungkan sistem liga dan knockout.</li>
                                                        <li class="list-group-item border-0 "><i class="mdi mdi-soccer align-middle lh-1 me-2"></i>Tahap awal menggunakan sistem liga, kemudian tim terbaik akan maju ke fase knockout.</li>
                                                    </ul>
                                                </blockquote>
                                            </div>
                                        </div>
                                    </div><!-- end col -->
                                    <div class="col-md-4 col-lg-4">
                                        <div class="card">
                                            <div class="card-header text-center">
                                                <h6 class="card-title mb-0">Knockout</h6>
                                            </div>
                                            <div class="card-body">
                                                <blockquote class="card-blockquote mb-0">
                                                    <ul class="list-group">
                                                        <li class="list-group-item border-0 "><i class="mdi mdi-soccer align-middle lh-1 me-2"></i>Tim yang kalah langsung tersingkir dari turnamen.</li>
                                                        <li class="list-group-item border-0 "><i class="mdi mdi-soccer align-middle lh-1 me-2"></i>Dimainkan dalam format single elimination (sekali kalah langsung keluar).</li>
                                                    </ul>
                                                </blockquote>
                                            </div>
                                        </div>
                                    </div><!-- end col -->
                                </div><!-- end row -->
                            </div>
                        </div>
                    </div><!-- end col -->
                </div>
                <u>
                    <h1 class="text-center mt-5">
                        Daftar Turnamen
                    </h1>
                </u>
                @include('turnamen.listTurnamen')
            </div>
        </section>
        <!--Sports Widgets End-->
    </div>
@endsection
