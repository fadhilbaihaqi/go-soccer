@extends('layouts.backend.main')
@section('content')
    <div class="container-fluid">
        @foreach ($tim as $t)
            <div class="profile-foreground position-relative mx-n4 mt-n4">
                <div class="profile-wid-bg">
                    <img src="{{ asset('images/logo-soccer.png') }}" alt="" class="profile-wid-img" />
                </div>
            </div>
            <div class="pt-4 mb-4 mb-lg-3 pb-lg-4">
                <div class="row g-4">
                    <div class="col-auto">
                        <div class="avatar-lg">
                            @if ($t->logo == 'default.png')
                                <span>Belum Upload Foto</span>
                            @else
                                <img src="{{ asset('storage/' . $t->logo) }}" alt="Logo tim"
                                    style="width: 50px; height: 50px; object-fit: cover;">
                            @endif
                            {{-- <img src="assets/images/users/avatar-1.jpg" alt="user-img" class="img-thumbnail rounded-circle" /> --}}
                        </div>
                    </div>
                    <!--end col-->
                    <div class="col">
                        <div class="p-2">
                            <h3 class="text-white mb-1">{{ $t->nama_tim }}</h3>
                            {{-- <p class="text-white-75">Owner & Founder</p> --}}
                            <div class="hstack text-white-50 gap-1">
                                <div class="me-2"><i
                                        class="ri-map-pin-line me-1 text-white-75 fs-16 align-middle"></i>{{ $t->alamat }}
                                </div>
                                <div>
                                    <i
                                        class="ri-building-line me-1 text-white-75 fs-16 align-middle"></i>{{ $t->tahun_didirikan }}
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
                                    <a class="nav-link fs-14 active" data-bs-toggle="tab" href="#overview-tab"
                                        role="tab">
                                        <i class="ri-airplay-fill d-inline-block d-md-none"></i> <span
                                            class="d-none d-md-inline-block">Overview</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link fs-14" data-bs-toggle="tab" href="#details" role="tab">
                                        <i class="ri-list-unordered d-inline-block d-md-none"></i> <span
                                            class="d-none d-md-inline-block">Details</span>
                                    </a>
                                </li>
                                @if (auth()->user()->id == $t->user_id)
                                    <li class="nav-item">
                                        <a class="nav-link fs-14" data-bs-toggle="tab" href="#edit" role="tab">
                                            <i class="ri-list-unordered d-inline-block d-md-none"></i> <span
                                                class="d-none d-md-inline-block">Edit</span>
                                        </a>
                                    </li>
                                @endif
                            </ul>
                        </div>
                        <!-- Tab panes -->
                        <div class="tab-content pt-4 text-muted">
                            {{-- overview --}}
                            <div class="tab-pane active" id="overview-tab" role="tabpanel">
                                <div class="row">
                                    <div class="col-xxl-3">
                                        <div class="card">
                                            <div class="card-body">
                                                <h5 class="card-title mb-3">Info</h5>
                                                <div class="table-responsive">
                                                    <table class="table">
                                                        <tbody>
                                                            <tr>
                                                                <th scope="row">Nama Tim</th>
                                                                <td>{{ $t->nama_tim }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th scope="row">Alamat</th>
                                                                <td>{{ $t->alamat }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th scope="row">Tahun Berdiri</th>
                                                                <td>{{ $t->tahun_didirikan }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th scope="row">Stadion</th>
                                                                <td>{{ $t->stadion }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th scope="row">Media Officer</th>
                                                                <td>{{ $t->media_officer ?? '-' }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th scope="row">Observers</th>
                                                                <td>{{ $t->observers ?? '-' }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th scope="row">Analyst</th>
                                                                <td>{{ $t->analyst ?? '-' }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th scope="row">Manager Tim</th>
                                                                <td>{{ $t->manager_tim }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th scope="row">Kit Man</th>
                                                                <td>{{ $t->kit_man ?? '-' }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th scope="row">Pelatih</th>
                                                                <td>{{ $t->pelatih }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th scope="row">Asisten Pelatih</th>
                                                                <td>{{ $t->asisten_pelatih ?? '-' }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th scope="row">Messeur</th>
                                                                <td>{{ $t->messeur ?? '-' }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th scope="row">Kapten Tim</th>
                                                                <td>{{ $t->kapten_tim }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th scope="row">About</th>
                                                                <td>{{ $t->about ?? '-' }}</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div><!-- end card body -->
                                        </div><!-- end card -->
                                    </div>
                                    <!--end col-->

                                </div>
                                <!--end row-->
                            </div>
                            {{-- details --}}
                            <div class="tab-pane fade" id="details" role="tabpanel">
                                <div class="row">
                                    <div class="col-xxl-3">
                                        <div class="card">
                                            <div class="card-body">
                                                <h5 class="card-title mb-3">Details</h5>
                                                <div class="table-responsive">
                                                    <table class="table">
                                                        <tbody>
                                                            <tr>
                                                                <th scope="row">Nama Tim</th>
                                                                <td>{{ $t->nama_tim }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th scope="row">Logo</th>
                                                                <td><img src="{{ asset('storage/' . $t->logo) }}"
                                                                        alt="Logo tim"
                                                                        style="width: 100px; height: 100px; object-fit: cover;">
                                                                </td>
                                                            <tr>
                                                                <th scope="row">Alamat</th>
                                                                <td>{{ $t->alamat ?? '-' }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th scope="row">About</th>
                                                                <td>{{ $t->about ?? '-' }}</td>
                                                            </tr>

                                                            <tr>
                                                                <th scope="row">Tahun Didirikan</th>
                                                                <td>{{ $t->tahun_didirikan ?? '-' }}</td>
                                                            </tr>

                                                            <tr>
                                                                <th scope="row">Stadion</th>
                                                                <td>{{ $t->stadion }}</td>
                                                            </tr>

                                                            <tr>
                                                                <th scope="row">Media Officer</th>
                                                                <td>{{ $t->media_officer ?? '-' }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th scope="row">Foto Media Officer</th>
                                                                <td><img src="{{ asset('storage/' . $t->foto_media_officer) }}"
                                                                        alt="Foto media officer"
                                                                        style="width: 100px; height: 100px; object-fit: cover;">
                                                                </td>
                                                            </tr>

                                                            <tr>
                                                                <th scope="row">Observers</th>
                                                                <td>{{ $t->observers ?? '-' }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th scope="row">Foto Observers</th>
                                                                <td><img src="{{ asset('storage/' . $t->foto_observers) }}"
                                                                        alt="Foto observers"
                                                                        style="width: 100px; height: 100px; object-fit: cover;">
                                                                </td>
                                                            </tr>

                                                            <tr>
                                                                <th scope="row">Analyst</th>
                                                                <td>{{ $t->analyst ?? '_' }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th scope="row">Foto Analyst</th>
                                                                <td><img src="{{ asset('storage/' . $t->foto_analyst) }}"
                                                                        alt="Foto analyst"
                                                                        style="width: 100px; height: 100px; object-fit: cover;">
                                                                </td>
                                                            </tr>

                                                            <tr>
                                                                <th scope="row">Manager Tim</th>
                                                                <td>{{ $t->manager_tim ?? '-' }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th scope="row">Foto Manager Tim</th>
                                                                <td><img src="{{ asset('storage/' . $t->foto_manager_tim) }}"
                                                                        alt="Foto manager tim"
                                                                        style="width: 100px; height: 100px; object-fit: cover;">
                                                                </td>
                                                            </tr>

                                                            <tr>
                                                                <th scope="row">Kit Man</th>
                                                                <td>{{ $t->kit_man ?? '-' }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th scope="row">Foto Kit Man</th>
                                                                <td><img src="{{ asset('storage/' . $t->foto_kit_man) }}"
                                                                        alt="Foto Kit Man"
                                                                        style="width: 100px; height: 100px; object-fit: cover;">
                                                                </td>
                                                            </tr>

                                                            <tr>
                                                                <th scope="row">Pelatih</th>
                                                                <td>{{ $t->pelatih }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th scope="row">Foto Pelatih</th>
                                                                <td><img src="{{ asset('storage/' . $t->foto_pelatih) }}"
                                                                        alt="Foto pelatih"
                                                                        style="width: 100px; height: 100px; object-fit: cover;">
                                                                </td>
                                                            </tr>

                                                            <tr>
                                                                <th scope="row">Asisten Pelatih</th>
                                                                <td>{{ $t->asisten_pelatih ?? '-' }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th scope="row">Foto Asisten Pelatih</th>
                                                                <td><img src="{{ asset('storage/' . $t->foto_asisten_pelatih) }}"
                                                                        alt="Foto asisten pelatih"
                                                                        style="width: 100px; height: 100px; object-fit: cover;">
                                                                </td>
                                                            </tr>

                                                            <tr>
                                                                <th scope="row">Messeur</th>
                                                                <td>{{ $t->messeur ?? '-' }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th scope="row">Foto Messeur</th>
                                                                <td><img src="{{ asset('storage/' . $t->foto_messeur) }}"
                                                                        alt="Foto messeur"
                                                                        style="width: 100px; height: 100px; object-fit: cover;">
                                                                </td>
                                                            </tr>

                                                            <tr>
                                                                <th scope="row">Kapten Tim</th>
                                                                <td>{{ $t->kapten_tim ?? '-' }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th scope="row">Foto Kapten Tim</th>
                                                                <td><img src="{{ asset('storage/' . $t->foto_kapten_tim) }}"
                                                                        alt="Foto kapten tim"
                                                                        style="width: 100px; height: 100px; object-fit: cover;">
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div><!-- end card body -->
                                        </div><!-- end card -->
                                    </div>
                                    <!--end col-->
                                </div>
                                <!--end row-->
                            </div>
                            {{-- edit --}}
                            <div class="tab-pane fade" id="edit" role="tabpanel">
                                <div class="row">
                                    <div class="col-xxl-3">
                                        <div class="card">
                                            <div class="card-body p-4">
                                                <form class="tablelist-form" autocomplete="off"
                                                    action="{{ route('tim.update', $t->id) }}" method="POST"
                                                    enctype="multipart/form-data">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="text-start">
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="mb-3">
                                                                    <label for="nama" class="form-label">Nama
                                                                        Tim</label>
                                                                    <input type="text" id="nama_tim" name="nama_tim"
                                                                        class="form-control" placeholder="Masukan Nama"
                                                                        value="{{ $t->nama_tim }}" required />
                                                                    <div class="invalid-feedback">Kolom ini wajib diisi.
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <div class="mb-3">
                                                                    <label for="logo" class="form-label">Logo</label>
                                                                    <input type="file" accept=".jpg,.png,.jpeg"
                                                                        id="logo" name="logo"
                                                                        class="form-control"
                                                                        placeholder="Masukan foto logo" />
                                                                    <div class="invalid-feedback">Foto wajib diisi</div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label for="alamat" class="form-label">Alamat</label>
                                                            <input type="text" id="alamat" name="alamat"
                                                                class="form-control" placeholder="Masukan Alamat"
                                                                value="{{ $t->alamat }}" required />
                                                            <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                                        </div>

                                                        {{-- <div class="mb-3">
                                                            <label for="user_id" class="form-label">User Id</label>
                                                            <input type="text" id="user_id" name="user_id" class="form-control"
                                                                placeholder="Masukan user_id" value="{{ $t->user_id }}" required />
                                                            <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                                        </div> --}}

                                                        <div class="mb-3">
                                                            <label for="about" class="form-label">About</label>
                                                            <input type="text" id="about" name="about"
                                                                class="form-control" placeholder="Masukan about"
                                                                value="{{ $t->about }}" required />
                                                            <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                                        </div>

                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="mb-3">
                                                                    <label for="tahun_didirikan" class="form-label">Tahun
                                                                        Didirikan</label>
                                                                    <input type="number" id="tahun_didirikan"
                                                                        name="tahun_didirikan" class="form-control"
                                                                        placeholder="Masukan tahun_didirikan"
                                                                        value="{{ $t->tahun_didirikan }}" required />
                                                                    <div class="invalid-feedback">Kolom ini wajib diisi.
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <div class="mb-3">
                                                                    <label for="stadion"
                                                                        class="form-label">Stadion</label>
                                                                    <input type="text" id="stadion" name="stadion"
                                                                        class="form-control" placeholder="Masukan stadion"
                                                                        value="{{ $t->stadion }}" required />
                                                                    <div class="invalid-feedback">Kolom ini wajib diisi.
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="mb-3">
                                                                    <label for="media_officer" class="form-label">Media
                                                                        Officer</label>
                                                                    <input type="text" min="0"
                                                                        id="media_officer" name="media_officer"
                                                                        value="{{ $t->media_officer }}"
                                                                        class="form-control"
                                                                        placeholder="Masukan media officer" />
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="mb-3">
                                                                    <label for="foto_media_officer"
                                                                        class="form-label">Foto Media Officer</label>
                                                                    <input type="file" accept=".jpg,.png,.jpeg"
                                                                        id="foto_media_officer" name="foto_media_officer"
                                                                        class="form-control"
                                                                        placeholder="Masukan foto media officer" />
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="mb-3">
                                                                    <label for="observers"
                                                                        class="form-label">Observers</label>
                                                                    <input type="text" min="0" id="observers"
                                                                        name="observers" value="{{ $t->observers }}"
                                                                        class="form-control"
                                                                        placeholder="Masukan observers" />
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="mb-3">
                                                                    <label for="foto_observers" class="form-label">Foto
                                                                        Observers</label>
                                                                    <input type="file" accept=".jpg,.png,.jpeg"
                                                                        id="foto_observers" name="foto_observers"
                                                                        class="form-control"
                                                                        placeholder="Masukan foto observers" />
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="mb-3">
                                                                    <label for="analyst"
                                                                        class="form-label">Analyst</label>
                                                                    <input type="text" min="0" id="analyst"
                                                                        name="analyst" value="{{ $t->analyst }}"
                                                                        class="form-control"
                                                                        placeholder="Masukan analyst" />
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="mb-3">
                                                                    <label for="foto_analyst" class="form-label">Foto
                                                                        Analyst</label>
                                                                    <input type="file" accept=".jpg,.png,.jpeg"
                                                                        id="foto_analyst" name="foto_analyst"
                                                                        class="form-control"
                                                                        placeholder="Masukan foto analyst" />
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="mb-3">
                                                                    <label for="manager_tim" class="form-label">Manager
                                                                        Tim</label>
                                                                    <input type="text" min="0" id="manager_tim"
                                                                        name="manager_tim" value="{{ $t->manager_tim }}"
                                                                        class="form-control"
                                                                        placeholder="Masukan manager tim" />
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="mb-3">
                                                                    <label for="foto_manager_tim" class="form-label">Foto
                                                                        Manager Tim</label>
                                                                    <input type="file" accept=".jpg,.png,.jpeg"
                                                                        id="foto_manager_tim" name="foto_manager_tim"
                                                                        class="form-control"
                                                                        placeholder="Masukan foto manager tim" />
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="mb-3">
                                                                    <label for="kit_man" class="form-label">Kit
                                                                        Man</label>
                                                                    <input type="text" min="0" id="kit_man"
                                                                        name="kit_man" value="{{ $t->kit_man }}"
                                                                        class="form-control"
                                                                        placeholder="Masukan Kit Man" />
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="mb-3">
                                                                    <label for="foto_kit_man" name="foto_kit_man"
                                                                        class="form-label">Foto Kit Man</label>
                                                                    <input type="file" accept=".jpg,.png,.jpeg"
                                                                        id="foto_kit_man" name="foto_kit_man"
                                                                        class="form-control"
                                                                        placeholder="Masukan foto kit man" />
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="mb-3">
                                                                    <label for="pelatih"
                                                                        class="form-label">Pelatih</label>
                                                                    <input type="text" min="0" id="pelatih"
                                                                        name="pelatih" value="{{ $t->pelatih }}"
                                                                        class="form-control"
                                                                        placeholder="Masukan pelatih" />
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="mb-3">
                                                                    <label for="foto_pelatih" class="form-label">Foto
                                                                        Pelatih</label>
                                                                    <input type="file" accept=".jpg,.png,.jpeg"
                                                                        id="foto_pelatih" name="foto_pelatih"
                                                                        class="form-control"
                                                                        placeholder="Masukan foto pelatih" />
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="mb-3">
                                                                    <label for="asisten_pelatih"
                                                                        class="form-label">Asisten Pelatih</label>
                                                                    <input type="text" min="0"
                                                                        id="asisten_pelatih" name="asisten_pelatih"
                                                                        value="{{ $t->asisten_pelatih }}"
                                                                        class="form-control"
                                                                        placeholder="Masukan asisten pelatih" />
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="mb-3">
                                                                    <label for="foto_asisten_pelatih"
                                                                        class="form-label">Foto Asisten Pelatih</label>
                                                                    <input type="file" accept=".jpg,.png,.jpeg"
                                                                        id="foto_asisten_pelatih"
                                                                        name="foto_asisten_pelatih" class="form-control"
                                                                        placeholder="Masukan foto asisten pelatih" />
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="mb-3">
                                                                    <label for="messeur"
                                                                        class="form-label">Messeur</label>
                                                                    <input type="text" min="0" id="messeur"
                                                                        name="messeur" value="{{ $t->messeur }}"
                                                                        class="form-control"
                                                                        placeholder="Masukan messeur" />
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="mb-3">
                                                                    <label for="foto_messeur" class="form-label">Foto
                                                                        Messeur</label>
                                                                    <input type="file" accept=".jpg,.png,.jpeg"
                                                                        id="foto_messeur" name="foto_messeur"
                                                                        class="form-control"
                                                                        placeholder="Masukan foto messeur" />
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="mb-3">
                                                                    <label for="kapten_tim" class="form-label">Kapten
                                                                        Tim</label>
                                                                    <input type="text" min="0" id="kapten_tim"
                                                                        name="kapten_tim" value="{{ $t->kapten_tim }}"
                                                                        class="form-control"
                                                                        placeholder="Masukan kapten tim" />
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="mb-3">
                                                                    <label for="foto_kapten_tim" class="form-label">Foto
                                                                        Kapten Tim</label>
                                                                    <input type="file" accept=".jpg,.png,.jpeg"
                                                                        id="foto_kapten_tim" name="foto_kapten_tim"
                                                                        class="form-control"
                                                                        placeholder="Masukan foto kapten tim" />
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="card-footer">
                                                        <div class="hstack gap-2 justify-content-start">
                                                            <button type="submit" class="btn btn-success">Update</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <!--end col-->
                                </div>
                                <!--end row-->
                            </div>
                        </div>
                        <!--end tab-content-->
                    </div>
                </div>
                <!--end col-->
            </div>
        @endforeach
    </div>
@endsection
