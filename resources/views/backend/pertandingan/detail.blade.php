@extends('layouts.backend.main')

@section('content')

<div class="row">
    <div class="col-xxl">
        <h5 class="mb-3">{{ $title . ' ' . ucwords($turnamen->nama_turnamen) }}</h5>

        <div class="card">
            <div class="card-body">


                <!-- Nav tabs -->
                <ul class="nav nav-pills nav-customs nav-danger mb-3" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-bs-toggle="tab" href="#border-navs-tambah-pertandingan" role="tab">Pertandingan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#border-navs-pendaftaran" role="tab">Pendaftaran Turnamen Transaksi Manual</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#border-navs-trx-manual" role="tab">Pendaftaran Turnamen</a>
                    </li>
                </ul>
                <!-- Tab panes -->
                <div class="tab-content text-muted">
                    @include('backend.dashboard.component.my_turnamen')
                    @include('backend.dashboard.component.pendaftaran')
                </div>


            </div><!-- end card-body -->
        </div><!-- end card -->
    </div><!-- end col -->
</div> <!-- end row -->

@endsection
