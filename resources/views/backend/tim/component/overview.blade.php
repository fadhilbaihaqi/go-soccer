<div class="tab-pane active" id="overview-tab" role="tabpanel">
    <div class="row">
        <div class="col-xxl-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-3">Info</h5>
                    <div class="table-responsive">
                        <table class="table table-borderless mb-0">
                            <tbody>
                                <tr>
                                    <th class="ps-0" scope="row">Nama Tim :</th>
                                    <td class="text-muted">{{ $tim->nama_tim }}</td>
                                </tr>
                                <tr>
                                    <th class="ps-0" scope="row">Contact :</th>
                                    <td class="text-muted">{{ $tim->user->no_hp }}</td>
                                </tr>
                                <tr>
                                    <th class="ps-0" scope="row">E-mail :</th>
                                    <td class="text-muted">{{ $tim->user->email }}</td>
                                </tr>
                                <tr>
                                    <th class="ps-0" scope="row">Alamat :</th>
                                    <td class="text-muted">{{ $tim->alamat }}
                                    </td>
                                </tr>
                                <tr>
                                    <th class="ps-0" scope="row">Tahun Berdiri :</th>
                                    <td class="text-muted">{{ $tim->tahun_didirikan }}
                                    </td>
                                </tr>
                                <tr>
                                    <th class="ps-0" scope="row">Joining Date</th>
                                    <td class="text-muted">
                                        {{ date('d F Y', strtotime($tim->user->created_at)) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div><!-- end card body -->
            </div><!-- end card -->
        </div>
        <!--end col-->
        <div class="col-xxl-9">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-3">About</h5>
                    <p>{{ $tim->about }}</p>
                    <div class="row">
                        @if ($tim->manager_tim)
                            <div class="col-6 col-md-4">
                                <div class="d-flex mt-4">
                                    <div class="flex-shrink-0 avatar-xs align-self-center me-3">
                                        <div
                                            class="avatar-title bg-light rounded-circle fs-16 text-primary shadow">
                                            <i class="ri-user-2-fill"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 overflow-hidden">
                                        <p class="mb-1">Manager :</p>
                                        <h6 class="text-truncate mb-0">{{ $tim->manager_tim }}
                                        </h6>
                                    </div>
                                </div>
                            </div>
                        @endif
                        @if ($tim->pelatih)
                            <div class="col-6 col-md-4">
                                <div class="d-flex mt-4">
                                    <div class="flex-shrink-0 avatar-xs align-self-center me-3">
                                        <div
                                            class="avatar-title bg-light rounded-circle fs-16 text-primary shadow">
                                            <i class="ri-user-2-fill"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 overflow-hidden">
                                        <p class="mb-1">Pelatih :</p>
                                        <h6 class="text-truncate mb-0">{{ $tim->pelatih }}</h6>
                                    </div>
                                </div>
                            </div>
                        @endif
                        <!--end col-->
                    </div>
                    <!--end row-->
                </div>
                <!--end card-body-->
            </div><!-- end card -->

            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Turnamen</h5>
                    <!-- Swiper -->
                    <div class="swiper project-swiper mt-n4">
                        <div class="d-flex justify-content-end gap-2 mb-2">
                            <div class="slider-button-prev">
                                <div class="avatar-title fs-18 rounded px-1 shadow">
                                    <i class="ri-arrow-left-s-line"></i>
                                </div>
                            </div>
                            <div class="slider-button-next">
                                <div class="avatar-title fs-18 rounded px-1 shadow">
                                    <i class="ri-arrow-right-s-line"></i>
                                </div>
                            </div>
                        </div>
                        @forelse ($tim->manualTrx->where('status', 1) as $item)
                            
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div
                                    class="card profile-project-card profile-project-success mb-0">
                                    <div class="card-body p-4">
                                        <div class="d-flex">
                                            <div class="flex-grow-1 text-muted overflow-hidden">
                                                <h5 class="fs-14 text-truncate mb-1">
                                                    <a href="#" class="text-dark">{{ $item->turnamen->nama_turnamen }}</a>
                                                </h5>
                                            </div>
                                            <div class="flex-shrink-0 ms-2">
                                                <div class="badge badge-soft-success fs-10">
                                                    Segera</div>
                                            </div>
                                        </div>
                                        <div class="d-flex mt-4">
                                            <div class="flex-grow-1">
                                                <div class="d-flex align-items-center gap-2">
                                                    <div>
                                                        <h5 class="fs-12 text-muted mb-0">Total Hadiah : </h5>
                                                        <h3 class="fs-14 text-success mb-0">Rp. {{ number_format($item->turnamen->prize_pool, 0, '', '.') }}</h3>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- end card body -->
                                </div>
                                <!-- end card -->
                            </div>
                        </div>
                        @empty
                            <h1 class="text-muted text-center">No Data Found!</h1>
                        @endforelse

                    </div>

                </div>
            </div><!-- end card -->

        </div>
        <!--end col-->
        <div class="row">
            <div class="col-12">
                <div class="justify-content-between d-flex align-items-center mt-3 mb-4">
                    <h5 class="mb-0 pb-1 text-decoration-underline">Official</h5>
                </div>
                <div class="row row-cols-xxl-5 row-cols-lg-3 row-cols-1">
                    @if ($tim->media_officer)
                        <div class="col">
                            <div class="card card-body">
                                <div class="d-flex mb-4 align-items-center">
                                    <div class="flex-shrink-0">
                                        @if ($tim->foto_media_officer)
                                            <img src="{{ asset('storage/' . $tim->foto_media_officer) }}"
                                                alt="" class="avatar-sm rounded-circle" />
                                        @else
                                            <img src="{{ asset('assets/default.png') }}"
                                                alt="" class="avatar-sm rounded-circle" />
                                        @endif
                                    </div>
                                    <div class="flex-grow-1 ms-2">
                                        <h5 class="card-title mb-1">{{ $tim->media_officer }}</h5>
                                        <p class="text-muted mb-0">Media Officer</p>
                                    </div>
                                </div>
                            </div>
                        </div><!-- end col -->
                    @endif
                    @if ($tim->observers)
                        <div class="col">
                            <div class="card card-body">
                                <div class="d-flex mb-4 align-items-center">
                                    <div class="flex-shrink-0">
                                        @if ($tim->foto_observers)
                                            <img src="{{ asset('storage/' . $tim->foto_observers) }}"
                                                alt="" class="avatar-sm rounded-circle" />
                                        @else
                                            <img src="{{ asset('assets/default.png') }}"
                                                alt="" class="avatar-sm rounded-circle" />
                                        @endif
                                    </div>
                                    <div class="flex-grow-1 ms-2">
                                        <h5 class="card-title mb-1">{{ $tim->observers }}</h5>
                                        <p class="text-muted mb-0">Observers</p>
                                    </div>
                                </div>
                            </div>
                        </div><!-- end col -->
                    @endif
                    @if ($tim->analyst)
                        <div class="col">
                            <div class="card card-body">
                                <div class="d-flex mb-4 align-items-center">
                                    <div class="flex-shrink-0">
                                        @if ($tim->foto_analyst)
                                            <img src="{{ asset('storage/' . $tim->foto_analyst) }}"
                                                alt="" class="avatar-sm rounded-circle" />
                                        @else
                                            <img src="{{ asset('assets/default.png') }}"
                                                alt="" class="avatar-sm rounded-circle" />
                                        @endif
                                    </div>
                                    <div class="flex-grow-1 ms-2">
                                        <h5 class="card-title mb-1">{{ $tim->analyst }}</h5>
                                        <p class="text-muted mb-0">Analyst</p>
                                    </div>
                                </div>
                            </div>
                        </div><!-- end col -->
                    @endif
                    @if ($tim->kit_man)
                        <div class="col">
                            <div class="card card-body">
                                <div class="d-flex mb-4 align-items-center">
                                    <div class="flex-shrink-0">
                                        @if ($tim->foto_kit_man)
                                            <img src="{{ asset('storage/' . $tim->foto_kit_man) }}"
                                                alt="" class="avatar-sm rounded-circle" />
                                        @else
                                            <img src="{{ asset('assets/default.png') }}"
                                                alt="" class="avatar-sm rounded-circle" />
                                        @endif
                                    </div>
                                    <div class="flex-grow-1 ms-2">
                                        <h5 class="card-title mb-1">{{ $tim->kit_man }}</h5>
                                        <p class="text-muted mb-0">Kit Man</p>
                                    </div>
                                </div>
                            </div>
                        </div><!-- end col -->
                    @endif
                    @if ($tim->asisten_pelatih)
                        <div class="col">
                            <div class="card card-body">
                                <div class="d-flex mb-4 align-items-center">
                                    <div class="flex-shrink-0">
                                        @if ($tim->foto_asisten_pelatih)
                                            <img src="{{ asset('storage/' . $tim->foto_asisten_pelatih) }}"
                                                alt="" class="avatar-sm rounded-circle" />
                                        @else
                                            <img src="{{ asset('assets/default.png') }}"
                                                alt="" class="avatar-sm rounded-circle" />
                                        @endif
                                    </div>
                                    <div class="flex-grow-1 ms-2">
                                        <h5 class="card-title mb-1">{{ $tim->asisten_pelatih }}</h5>
                                        <p class="text-muted mb-0">Asisten Pelatih</p>
                                    </div>
                                </div>
                            </div>
                        </div><!-- end col -->
                    @endif
                    @if ($tim->messeur)
                        <div class="col">
                            <div class="card card-body">
                                <div class="d-flex mb-4 align-items-center">
                                    <div class="flex-shrink-0">
                                        @if ($tim->foto_messeur)
                                            <img src="{{ asset('storage/' . $tim->foto_messeur) }}"
                                                alt="" class="avatar-sm rounded-circle" />
                                        @else
                                            <img src="{{ asset('assets/default.png') }}"
                                                alt="" class="avatar-sm rounded-circle" />
                                        @endif
                                    </div>
                                    <div class="flex-grow-1 ms-2">
                                        <h5 class="card-title mb-1">{{ $tim->messeur }}</h5>
                                        <p class="text-muted mb-0">Messeur</p>
                                    </div>
                                </div>
                            </div>
                        </div><!-- end col -->
                    @endif
                    @if ($tim->kapten_tim)
                        <div class="col">
                            <div class="card card-body">
                                <div class="d-flex mb-4 align-items-center">
                                    <div class="flex-shrink-0">
                                        @if ($tim->foto_kapten_tim)
                                            <img src="{{ asset('storage/' . $tim->foto_kapten_tim) }}"
                                                alt="" class="avatar-sm rounded-circle" />
                                        @else
                                            <img src="{{ asset('assets/default.png') }}"
                                                alt="" class="avatar-sm rounded-circle" />
                                        @endif
                                    </div>
                                    <div class="flex-grow-1 ms-2">
                                        <h5 class="card-title mb-1">{{ $tim->kapten_tim }}</h5>
                                        <p class="text-muted mb-0">Kapten Tim</p>
                                    </div>
                                </div>
                            </div>
                        </div><!-- end col -->
                    @endif
                </div><!-- end row -->
            </div><!-- end col -->
        </div><!-- end row -->
    </div>
    <!--end row-->
</div>