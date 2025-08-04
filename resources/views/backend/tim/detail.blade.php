@extends('layouts.backend.main')
@section('content')
    <div class="container-fluid">
        <div class="profile-foreground position-relative mx-n4 mt-n4">
            <div class="profile-wid-bg">
                @if ($tim->logo != 'default.png' && Storage::disk('public')->exists($tim->logo))
                    <img src="{{ asset('storage/' . $tim->logo) }}" alt="" class="profile-wid-img" />
                @elseif ($tim->logo && filter_var($tim->logo, FILTER_VALIDATE_URL))
                    <img src="{{ $tim->logo }}" alt="" class="profile-wid-img" />
                @endif
            </div>
        </div>
        <div class="pt-4 mb-4 mb-lg-3 pb-lg-4">
            <div class="row g-4">
                <div class="col-auto">
                    @if ($tim->logo != 'default.png' && Storage::disk('public')->exists($tim->logo))
                        <img src="{{ asset('storage/' . $tim->logo) }}" alt="{{ $tim->nama_tim }}" style="width: 200px" />
                    @elseif ($tim->logo != 'default.png' && filter_var($tim->logo, FILTER_VALIDATE_URL))
                        <img src="{{ $tim->logo }}" alt="{{ $tim->nama_tim }}" style="width: 200px" />
                    @else
                        <img src="{{ asset('assets/default.png') }}" alt="{{ $tim->nama_tim }}" style="width: 150px" />
                    @endif
                </div>
                <!--end col-->
                <div class="col">
                    <div class="p-2">
                        <h3 class="text-white mb-1">{{ $tim->nama_tim }}</h3>
                        <div class="hstack text-white-50 gap-1">
                            <div class="me-2"><i
                                    class="ri-map-pin-user-line me-1 text-white-75 fs-16 align-middle"></i>{{ $tim->stadion }}
                            </div>
                            <div>
                                <i class="ri-building-line me-1 text-white-75 fs-16 align-middle"></i>{{ $tim->alamat }}
                            </div>
                        </div>
                    </div>
                </div>
                <!--end col-->
                <div class="col-12 col-lg-auto order-last order-lg-0">
                    <div class="row text text-white-50 text-center">
                        <div class="col-lg-6 col-4">
                            <div class="p-2">
                                <h4 class="text-white mb-1">{{ $tim->pemain->count() }}</h4>
                                <p class="fs-14 mb-0">Squad Player</p>
                            </div>
                        </div>
                        <div class="col-lg-6 col-4">
                            <div class="p-2">
                                {{-- <h4 class="text-muted mb-1">Soon</h4> --}}
                                <p class="text-muted fs-14 mb-0">Squad Academy</p>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end col-->

            </div>
            <!--end row-->
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div>
                    <div class="d-flex">
                        <!-- Nav tabs -->
                        <ul class="nav nav-pills animation-nav profile-nav gap-2 gap-lg-3 flex-grow-1" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link fs-14 active" data-bs-toggle="tab" href="#overview-tab" role="tab">
                                    <i class="ri-airplay-fill d-inline-block d-md-none"></i> <span
                                        class="d-none d-md-inline-block">Overview</span>
                                </a>
                            </li>
                            {{-- <li class="nav-item">
                                <a class="nav-link fs-14" data-bs-toggle="tab" href="#activities" role="tab">
                                    <i class="ri-list-unordered d-inline-block d-md-none"></i> <span
                                        class="d-none d-md-inline-block">Activities</span>
                                </a>
                            </li> --}}
                            <li class="nav-item">
                                <a class="nav-link fs-14" data-bs-toggle="tab" href="#projects" role="tab">
                                    <i class="ri-price-tag-line d-inline-block d-md-none"></i> <span
                                        class="d-none d-md-inline-block">Squad</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link fs-14" data-bs-toggle="tab" href="#activities" role="tab">
                                    <i class="ri-price-tag-line d-inline-block d-md-none"></i> <span
                                        class="d-none d-md-inline-block">Yooscout</span>
                                </a>
                            </li>
                            {{-- <li class="nav-item">
                                <a class="nav-link fs-14" data-bs-toggle="tab" href="#documents" role="tab">
                                    <i class="ri-folder-4-line d-inline-block d-md-none"></i> <span
                                        class="d-none d-md-inline-block">Documents</span>
                                </a>
                            </li> --}}
                        </ul>
                        @if ($tim->user->id == auth()->user()->id)
                            <div class="flex-shrink-0">
                                <a href="{{ route('tim.edit', ['tim' => $tim->id]) }}" class="btn btn-success"><i
                                        class="ri-edit-box-line align-bottom"></i> Edit
                                    Profile</a>
                            </div>
                        @endif
                    </div>
                    <!-- Tab panes -->
                    <div class="tab-content pt-4 text-muted">
                        @include('backend.tim.component.overview')

                        @include('backend.tim.component.activities')
                        <!--end tab-pane-->
                        @include('backend.tim.component.squad')
                        <!--end tab-pane-->
                        {{-- @include('backend.tim.component.document') --}}
                        <!--end tab-pane-->
                    </div>
                    <!--end tab-content-->
                </div>
            </div>
            <!--end col-->
        </div>
        <!--end row-->

    </div><!-- container-fluid -->
@endsection

@push('script')
    <script src="{{ asset('assets/libs/swiper/swiper-bundle.min.js') }}"></script>
@endpush
