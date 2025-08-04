@extends('layouts.main')

@section('title', 'Knock Out')


<style>
    .bracket {
        display: flex;
    }

    .round {
        display: flex;
        flex-direction: column;
        align-items: center;
        border-right: 1px solid #ccc;
        padding-right: 20px;
        margin-right: 20px;
        position: relative;
    }

    .match {
        display: flex;
        align-items: center;
        margin-bottom: 20px;
        position: relative;
    }

    .team {
        padding: 10px;
        border: 1px solid #ccc;
        background-color: #f9f9f9;
    }

    .connector {
        position: absolute;
        border: 2px solid #ccc;
        width: 20px;
        z-index: -1;
    }

    .connector.middle {
        top: 50%;
        transform: translateY(-50%);
    }

    .connector.top {
        top: 0;
        border-top: none;
        border-radius: 0 0 5px 5px;
    }

    .connector.bottom {
        bottom: 0;
        border-bottom: none;
        border-radius: 5px 5px 0 0;
    }

    .match:nth-child(2n) .connector {
        height: calc(100% + 40px);
    }

    .match:nth-child(2n) .connector.middle {
        height: calc(50% + 20px);
    }

    .match:first-child .connector {
        top: calc(50% + 20px);
    }

    .match:last-child .connector {
        bottom: calc(50% + 20px);
    }

    .match:nth-child(4) .connector.top {
        height: calc(25% + 10px);
    }

    .match:nth-child(4) .connector.bottom {
        height: calc(75% + 10px);
    }

    .match:nth-child(8) .connector.top {
        height: calc(12.5% + 5px);
    }

    .match:nth-child(8) .connector.bottom {
        height: calc(37.5% + 5px);
    }

    .match:nth-child(6) .connector.top {
        height: calc(37.5% + 5px);
    }

    .match:nth-child(6) .connector.bottom {
        height: calc(62.5% + 5px);
    }

    .match:nth-child(2) .connector.top {
        height: calc(62.5% + 5px);
    }

    .match:nth-child(2) .connector.bottom {
        height: calc(87.5% + 5px);
    }

    .match:nth-child(3) .connector.top {
        height: calc(75% + 10px);
    }

    .match:nth-child(3) .connector.bottom {
        height: calc(25% + 10px);
    }

    .match:nth-child(5) .connector.top {
        height: calc(87.5% + 5px);
    }

    .match:nth-child(5) .connector.bottom {
        height: calc(12.5% + 5px);
    }

    .match:last-child .connector {
        display: none;
    }
</style>

@section('slider')
    <!--Main Slider Start-->
    <div class="inner-banner-header wf100">
        <h1 data-generated="Groups">Knock Out</h1>
        <div class="gt-breadcrumbs">
            <ul>
                <li> <a href="#" class="active"> <i class="fas fa-home"></i> Home </a> </li>
                <li> <a href="#"> Pages </a> </li>
                <li> <a href="#"> Knock Out </a> </li>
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
            <div class="container">
                <div class="bracket">
                    <div class="round">
                        <h2>Putaran 16 Besar</h2>
                        <div class="match">
                            <div class="team">Tim A</div>
                            <div class="team">vs</div>
                            <div class="team">Tim B</div>
                        </div>
                        <div class="match">
                            <div class="team">Tim C</div>
                            <div class="team">vs</div>
                            <div class="team">Tim D</div>
                        </div>
                        <div class="match">
                            <div class="team">Tim E</div>
                            <div class="team">vs</div>
                            <div class="team">Tim F</div>
                        </div>
                        <div class="match">
                            <div class="team">Tim G</div>
                            <div class="team">vs</div>
                            <div class="team">Tim H</div>
                        </div>
                        <div class="match">
                            <div class="team">Tim I</div>
                            <div class="team">vs</div>
                            <div class="team">Tim J</div>
                        </div>
                        <div class="match">
                            <div class="team">Tim K</div>
                            <div class="team">vs</div>
                            <div class="team">Tim L</div>
                        </div>
                        <div class="match">
                            <div class="team">Tim M</div>
                            <div class="team">vs</div>
                            <div class="team">Tim N</div>
                        </div>
                        <div class="match">
                            <div class="team">Tim O</div>
                            <div class="team">vs</div>
                            <div class="team">Tim P</div>
                        </div>
                    </div>
                    <div class="round">
                        <h2>Putaran 8 Besar</h2>
                        <div class="match">
                            <div class="team">Pemenang Tim A / B</div>
                            <div class="team">vs</div>
                            <div class="team">Pemenang Tim C / D</div>
                        </div>
                        <div class="match">
                            <div class="team">Pemenang Tim E / F</div>
                            <div class="team">vs</div>
                            <div class="team">Pemenang Tim G / H</div>
                        </div>
                        <div class="match">
                            <div class="team">Pemenang Tim I / J</div>
                            <div class="team">vs</div>
                            <div class="team">Pemenang Tim K / L</div>
                        </div>
                        <div class="match">
                            <div class="team">Pemenang Tim M / N</div>
                            <div class="team">vs</div>
                            <div class="team">Pemenang Tim O / p</div>
                        </div>
                    </div>
                    <div class="round">
                        <h2>Semi Final</h2>
                        <div class="match">
                            <div class="team">Pemenang </div>
                            <div class="team">vs</div>
                            <div class="team">Pemenang </div>
                        </div>
                        <div class="match">
                            <div class="team">Pemenang </div>
                            <div class="team">vs</div>
                            <div class="team">Pemenang </div>
                        </div>
                    </div>
                    <div class="round">
                        <h2>Final</h2>
                        <div class="match">
                            <div class="team">Finalis 1</div>
                            <div class="team">vs</div>
                            <div class="team">Finalis 2</div>
                        </div>
                    </div>
                    <div class="round">
                        <h2>Juara</h2>
                        <div class="match">
                            <div class="team">Juara Turnamen</div>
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
