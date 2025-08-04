@extends('layouts.backend.main')
@section('content')
<div class="row">
    <div class="col-xxl">
        <h5 class="mb-3">Kelola Turnamen {{ $turnamen->nama_turnamen }}</h5>
        <div class="card">
            <div class="card-body">
                <!-- Nav tabs -->
                <ul class="nav nav-pills nav-customs nav-danger mb-3" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-bs-toggle="tab" href="#border-navs-pembayaran" role="tab">Pembayaran</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#border-navs-home" role="tab">Pendaftar</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#border-navs-profile" role="tab">Fase Grup</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#border-navs-pertandingan" role="tab">Pertandingan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#border-navs-messages" role="tab">Bagan</a>
                    </li>
                    {{-- <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#border-navs-settings" role="tab">Report</a>
                    </li> --}}
                </ul><!-- Tab panes -->
                <div class="tab-content text-muted">
                    @include('backend.pertandingan.component.fase.pembayaran')
                    @include('backend.pertandingan.component.fase.pendaftar')
                    @include('backend.pertandingan.component.fase.grup')
                    @include('backend.pertandingan.component.fase.knockout')
                    @include('backend.pertandingan.component.fase.pertandingan')
                    @include('backend.pertandingan.component.fase.report')
                </div>
            </div><!-- end card-body -->
        </div>
    </div>
</div>

{{-- @include('backend.pertandingan.component.detail.trx_manual') --}}

@endsection