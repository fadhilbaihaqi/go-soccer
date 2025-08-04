@extends('layouts.main')
@section('title', 'Register')
{{-- @section('slider')
    <!--Main Slider Start-->
    <div class="inner-banner-header wf100">
        <h1 data-generated="Contact">Register</h1>
        <div class="gt-breadcrumbs">
            <ul>
                <li> <a href="#" class="active"> <i class="fas fa-home"></i> Home </a> </li>
                <li> <a href="#"> Register </a> </li>
            </ul>
        </div>
    </div>
    <!--Main Slider Start-->
@endsection --}}

@section('content')
<div class="container">
    <div class="row justify-content-center">

        <div class="col-xl-6">

            <div class="card my-5">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible shadow fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if (session('error'))
                    <!-- Danger Alert -->
                    <div class="alert alert-danger alert-dismissible shadow fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                <div class="card-header">
                    <h4 class="card-title mb-0">Register</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <form action="{{ route('register') }}" method="post" class="form-steps" autocomplete="off"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="text-center pt-3 pb-4 mb-1">
                            <h5>Tahap</h5>
                        </div>
                        <div id="custom-progress-bar" class="progress-nav mb-4">
                            <div class="progress" style="height: 1px;">
                                <div class="progress-bar" role="progressbar" style="width: 0%;" aria-valuenow="0"
                                    aria-valuemin="0" aria-valuemax="100"></div>
                            </div>

                            <ul class="nav nav-pills progress-bar-tab custom-nav" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link rounded-pill active" data-progressbar="custom-progress-bar"
                                        id="pills-gen-info-tab" data-bs-toggle="pill" data-bs-target="#pills-gen-info"
                                        type="button" role="tab" aria-controls="pills-gen-info"
                                        aria-selected="true">1</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link rounded-pill" data-progressbar="custom-progress-bar"
                                        id="pills-info-desc-tab" data-bs-toggle="pill" data-bs-target="#pills-info-desc"
                                        type="button" role="tab" aria-controls="pills-info-desc"
                                        aria-selected="false">2</button>
                                </li>
                                {{-- <li class="nav-item" role="presentation">
                                    <button class="nav-link rounded-pill" data-progressbar="custom-progress-bar"
                                        id="pills-success-tab" data-bs-toggle="pill" data-bs-target="#pills-success"
                                        type="button" role="tab" aria-controls="pills-success"
                                        aria-selected="false">3</button>
                                </li> --}}
                            </ul>
                        </div>

                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="pills-gen-info" role="tabpanel"
                                aria-labelledby="pills-gen-info-tab">
                                <div>
                                    <div class="mb-4">
                                        <div>
                                            <h5 class="mb-1">Informasi Akun</h5>
                                            <p class="text-muted">Mohon diisi dengan benar</p>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label class="form-label" for="gen-info-nama-input">Nama <span
                                                        class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="nama"
                                                    id="gen-info-nama-input" placeholder="Nama..." required>
                                                <div class="invalid-feedback">Nama wajib diisi!</div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label class="form-label" for="gen-info-email-input">Email <span
                                                        class="text-danger">*</span></label>
                                                <input type="email" class="form-control" name="email"
                                                    id="gen-info-email-input" placeholder="Email..." required>
                                                <div class="invalid-feedback">Email wajib diisi dengan format yang benar!
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label class="form-label" for="gen-info-username-input">Username <span
                                                        class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="username"
                                                    id="gen-info-username-input" placeholder="Username ..." required>
                                                <div class="invalid-feedback">Username wajib diisi!</div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label class="form-label" for="gen-info-password-input">Password <span
                                                        class="text-danger">*</span></label>
                                                <input type="password" class="form-control" name="password"
                                                    id="gen-info-password-input" placeholder="*********" required>
                                                <div class="invalid-feedback">Password Wajib diisi!</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label class="form-label" for="gen-info-no-hp-input">No. Handphone
                                                    <span class="text-danger">*</span></label>
                                                <input type="tel" min="0" class="form-control" name="no_hp"
                                                    id="gen-info-no-hp-input" placeholder=" Contoh : 62 ..."
                                                    pattern="[0-9]*" required>
                                                <div class="invalid-feedback">No. Handphone wajib diisi dengan diawali kode
                                                    negara tanpa tanda + !</div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="foto">Foto Profile</label>
                                                <input type="file" name="foto" class="form-control"
                                                    accept=".jpg,.png,.jpeg" id="foto">
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <div class="d-flex align-items-start gap-3 mt-4">
                                    <a type="button" class="btn btn-link text-decoration-none btn-label previestab"
                                        href="{{ route('login') }}"><i
                                            class="ri-arrow-left-line label-icon align-middle fs-16 me-2"></i>
                                        Login</a>
                                    <button type="button" class="btn btn-success btn-label right ms-auto nexttab nexttab"
                                        data-nexttab="pills-info-desc-tab"><i
                                            class="ri-arrow-right-line label-icon align-middle fs-16 ms-2"></i>Next</button>
                                </div>
                            </div>
                            <!-- end tab pane -->

                            <div class="tab-pane fade" id="pills-info-desc" role="tabpanel"
                                aria-labelledby="pills-info-desc-tab">
                                <div>
                                    <div class="mb-4">
                                        <div>
                                            <h5 class="mb-1">Informasi Tim</h5>
                                            <p class="text-muted">Mohon diisi dengan benar</p>
                                        </div>
                                    </div>
                                    {{-- <div class="text-center">
                                        <div class="profile-user position-relative d-inline-block mx-auto mb-2">
                                            <img src="{{ asset('images/backend/users/user-dummy-img.jpg') }}"
                                                class="rounded-circle avatar-lg img-thumbnail user-profile-image"
                                                alt="user-profile-image">
                                            <div class="avatar-xs p-0 rounded-circle profile-photo-edit">
                                                <input type="file" class="profile-img-file-input" name="logo"
                                                    accept="image/png, image/jpeg">
                                                <label for="profile-img-file-input" class="profile-photo-edit avatar-xs">
                                                    <span class="avatar-title rounded-circle bg-light text-body">
                                                        <i class="ri-camera-fill"></i>
                                                    </span>
                                                </label>
                                            </div>
                                        </div>
                                        <h5 class="fs-14">Tambahkan Logo</h5>

                                    </div>
                                    <hr> --}}
                                    <div>
                                        <div class="row mt-2">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="logo">Logo Tim</label>
                                                    <input type="file" name="logo" class="form-control"
                                                        accept=".jpg,.png,.jpeg" id="logo">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label class="form-label" for="gen-info-nama-tim-input">Nama Tim <span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" class="form-control" name="nama_tim"
                                                        id="gen-info-nama-tim-input" placeholder="Nama Tim..." required>
                                                    <div class="invalid-feedback">Nama Tim wajib diisi!</div>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="mb-3">
                                                    <label class="form-label" for="gen-info-stadion-input">Stadion <span
                                                            class="text-secondary">(optional)</span></label>
                                                    <input type="text" class="form-control" name="stadion"
                                                        id="gen-info-stadion-input" placeholder="Nama Stadion...">
                                                    <div class="invalid-feedback">Nama Tim wajib diisi!</div>
                                                </div>
                                            </div>
                                        </div>
                                        <label class="form-label" for="gen-info-description-input">Alamat <span
                                                class="text-danger">*</span></label>
                                        <textarea class="form-control" name="alamat" placeholder="Masukan Alamat" id="gen-info-description-input"
                                            rows="2" required></textarea>
                                        <div class="invalid-feedback">Masukan Alamat</div>
                                    </div>
                                </div>
                                <div class="d-flex align-items-start gap-3 mt-4">
                                    <button type="button" class="btn btn-link text-decoration-none btn-label previestab"
                                        data-previous="pills-gen-info-tab"><i
                                            class="ri-arrow-left-line label-icon align-middle fs-16 me-2"></i>
                                        Kembali</button>
                                    <button type="submit" class="btn btn-success btn-label right ms-auto nexttab nexttab"
                                        data-nexttab="pills-success-tab"><i
                                            class="ri-arrow-right-line label-icon align-middle fs-16 ms-2"></i>Submit</button>
                                </div>
                            </div>
                            <!-- end tab pane -->

                            {{-- <div class="tab-pane fade" id="pills-success" role="tabpanel"
                                aria-labelledby="pills-success-tab">
                                <div>
                                    <div class="text-center">

                                        <div class="mb-4">
                                            <lord-icon src="https://cdn.lordicon.com/lupuorrc.json" trigger="loop"
                                                colors="primary:#0ab39c,secondary:#405189"
                                                style="width:120px;height:120px"></lord-icon>
                                        </div>
                                        <h5>Well Done !</h5>
                                        <p class="text-muted">You have Successfully Signed Up</p>
                                    </div>
                                </div>
                            </div> --}}
                            <!-- end tab pane -->
                        </div>
                        <!-- end tab content -->
                    </form>
                </div>
                <!-- end card body -->
            </div>
            <!-- end card -->
        </div>
        <!-- end col -->


        <!-- end col -->
    </div>
</div>


@endsection

@push('script')
    <script>
        var inputField = document.getElementById('gen-info-no-hp-input');

        // Menambahkan event listener untuk mengontrol input
        inputField.addEventListener('input', function() {
            // Menghapus karakter yang bukan angka
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    </script>
@endpush
