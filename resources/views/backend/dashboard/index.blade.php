@extends('layouts.backend.main')

@section('content')

<div class="row">
    <div class="col-xxl">
        @if (auth()->user()->role_id == 3)
            <h5 class="mb-3">My Turnamen</h5>
        @elseif (auth()->user()->role_id == 1)
            <h4 class="text-center card-title mb-0">Hallo, Selamat Datang Dihalaman Administrator</h4>
        @endif

        @if (auth()->user()->role_id == 3)
            <div class="card">
                <div class="card-body">


                    <!-- Nav tabs -->
                    <ul class="nav nav-pills nav-customs nav-danger mb-3" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-bs-toggle="tab" href="#border-navs-my-turnamen" role="tab">My Turnamen</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#border-navs-pendaftaran" role="tab">Pendaftaran Turnamen</a>
                        </li>
                    </ul>
                    <!-- Tab panes -->
                    <div class="tab-content text-muted">
                        @include('backend.dashboard.component.my_turnamen')
                        @include('backend.dashboard.component.pendaftaran')
                    </div>


                </div><!-- end card-body -->
            </div><!-- end card -->
        @endif
    </div><!-- end col -->
</div> <!-- end row -->

@endsection
