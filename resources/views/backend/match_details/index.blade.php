@extends('layouts.backend.main')

@section('content')
    <div class="card">
        <div class="card-header">
            <h4 class="card-title mb-0">{{ $title }}</h4>
        </div>
        <!-- end card header -->

        <div class="card-body">
            <div id="customerList">
                <div class="row g-4 mb-3">
                    <div class="col-sm-auto">
                        <div>
                            <button type="button" class="btn btn-success add-btn" data-bs-toggle="modal" id="create-btn"
                                data-bs-target="#showModal"><i class="ri-add-line align-bottom me-1"></i> Tambah Data Match
                                Detail</button>
                            {{-- <button class="btn btn-soft-danger" onClick="deleteMultiple()"><i
                                                class="ri-delete-bin-2-line"></i></button> --}}
                        </div>
                    </div>
                    <div class="col-sm">
                        <div class="d-flex justify-content-sm-end">
                            <div class="search-box ms-2">
                                <input type="text" class="form-control search" placeholder="Search...">
                                <i class="ri-search-line search-icon"></i>
                            </div>
                        </div>
                    </div>
                </div>


                {{-- TABEL DATA PEMAIN --}}
                <div class="table-responsive table-card mt-3 mb-1">
                    <table class="table align-middle table-nowrap table-hover" id="customerTable">
                        <thead class="table-light">
                            <tr>
                                {{-- <th scope="col" style="width: 50px;">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="checkAll"value="option">
                                    </div>
                                </th> --}}
                                <th class="sort" data-sort="no">No</th>
                                <th class="sort" data-sort="pertandingan_id">Pertandingan</th>
                                <th class="sort" data-sort="skor">Skor</th>
                                <th class="sort" data-sort="stadion">Stadion</th>
                                <th class="sort" data-sort="cuaca">Cuaca</th>
                                <th class="sort" data-sort="suhu">Suhu</th>
                                <th class="sort" data-sort="penonton">Penonton</th>
                                <th class="sort" data-sort="wasit">Wasit</th>
                                <th class="sort" data-sort="assisten_wasit_1">Assisten Wasit 1</th>
                                <th class="sort" data-sort="assisten_wasit_2">Assisten Wasit 2</th>
                                <th class="sort" data-sort="wasit_cadangan">Wasit Cadangan</th>
                                <th class="sort" data-sort="penilai_wasit">Penilai Wasit</th>
                                <th class="sort" data-sort="match_commisioner">Match Commisioner</th>
                                <th class="sort" data-sort="general_coordinator">General Coordinator</th>
                                <th class="sort" data-sort="media_officer">Media Officer</th>
                                <th class="sort" data-sort="action">Action</th>
                            </tr>
                        </thead>
                        <tbody class="list form-check-all">
                            @foreach ($match_details as $t)
                                <tr>
                                    <td class="no">{{ $loop->iteration }}</td>
                                    <td class="pertandingan_id">{{ $t->pertandingan_id }}</td>
                                    <td class="skor">{{ $t->skor }}</td>
                                    <td class="stadion">{{ $t->stadion }}</td>
                                    <td class="cuaca">{{ $t->cuaca }}</td>
                                    <td class="suhu">{{ $t->suhu }}</td>
                                    <td class="penonton">{{ $t->penonton }}</td>
                                    <td class="wasit">{{ $t->wasit }}</td>
                                    <td class="assisten_wasit_1">{{ $t->assisten_wasit_1 }}</td>
                                    <td class="assisten_wasit_2">{{ $t->assisten_wasit_2 }}</td>
                                    <td class="wasit_cadangan">{{ $t->wasit_cadangan }}</td>
                                    <td class="penilai_wasit">{{ $t->penilai_wasit }}</td>
                                    <td class="match_commisioner">{{ $t->match_commisioner }}</td>
                                    <td class="general_coordinator">{{ $t->general_coordinator }}</td>
                                    <td class="media_officer">{{ $t->media_officer }}</td>
                                    <td class="action">
                                        <div class="d-flex gap-2 mb-2">
                                            <div class="edit">
                                                <button class="btn btn-sm btn-success edit-item-btn" data-bs-toggle="modal"
                                                    data-bs-target="#showModal{{ $t->id }}">Edit</button>
                                            </div>
                                            <div class="remove">
                                                <form action="{{ route('match_detail.destroy', $t->id) }}" method="post"
                                                    class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-danger remove-item-btn" type="submit"
                                                        onclick="return confirm('Ingin menghapus data?')">Delete</button>
                                                </form>
                                            </div>
                                        </div>
                                        <div class="d-flex gap-2">
                                            <div class="detail">
                                                <button class="btn btn-sm btn-success edit-item-btn" data-bs-toggle="modal"
                                                    data-bs-target="#show{{ $t->id }}">Detail</button>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>


                    <div class="noresult" style="display: none">
                        <div class="text-center">
                            <lord-icon src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop"
                                colors="primary:#121331,secondary:#08a88a" style="width:75px;height:75px">
                            </lord-icon>
                            <h5 class="mt-2">Sorry! No Result Found</h5>
                            {{-- <p class="text-muted mb-0">We've searched more than 150+ Orders We did not find any
                                            orders for you search.</p> --}}
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end">
                    <div class="pagination-wrap hstack gap-2">
                        <a class="page-item pagination-prev disabled" href="#">
                            Previous
                        </a>
                        <ul class="pagination listjs-pagination mb-0"></ul>
                        <a class="page-item pagination-next" href="#">
                            Next
                        </a>
                    </div>
                </div>
            </div>
        </div><!-- end card -->
    </div>




    {{-- MODAL EDIT DATA --}}
    @foreach ($match_details as $t)
        <div class="modal fade" id="showModal{{ $t->id }}" tabindex="-1" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light p-3">
                        <h5 class="modal-title" id="exampleModalLabel">Edit Data</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                            id="close-modal"></button>
                    </div>


                    {{-- FORM EDIT --}}
                    <form class="tablelist-form" autocomplete="off" action="{{ route('match_detail.update', $t->id) }}"
                        method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="pertandingan_id" class="form-label">Pertandingan</label>
                                        <input type="text" id="pertandingan_id" name="pertandingan_id"
                                            class="form-control" value="{{ $t->pertandingan_id }}"
                                            placeholder="Masukan Pertandingan" required readonly />
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="skor" class="form-label">Skor</label>
                                        <input type="text" id="skor" name="skor" class="form-control"
                                            value="{{ $t->skor }}" placeholder="Masukan Skor" />
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="stadion" class="form-label">Stadion</label>
                                        <input type="text" id="stadion" name="stadion" class="form-control"
                                            value="{{ $t->stadion }}" placeholder="Masukan Stadion" required />
                                        <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="cuaca" class="form-label">Cuaca</label>
                                        <input type="text" id="cuaca" name="cuaca" class="form-control"
                                            value="{{ $t->cuaca }}" placeholder="Masukan Cuaca" required />
                                        <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="suhu" class="form-label">Suhu</label>
                                        <input type="text" id="suhu" name="suhu" class="form-control"
                                            value="{{ $t->suhu }}" placeholder="Masukan Suhu" required />
                                        <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="penonton" class="form-label">Jumlah Penonton</label>
                                        <input type="text" id="penonton" name="penonton" class="form-control"
                                            value="{{ $t->penonton }}" placeholder="Masukan Penonton" />
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="wasit" class="form-label">Wasit</label>
                                        <input type="text" id="wasit" name="wasit" class="form-control"
                                            value="{{ $t->wasit }}" placeholder="Masukan Wasit" required />
                                        <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="assisten_wasit_1" class="form-label">Assisten Wasit 1</label>
                                        <input type="text" id="assisten_wasit_1" name="assisten_wasit_1"
                                            class="form-control" value="{{ $t->assisten_wasit_1 }}"
                                            placeholder="Masukan Assisten Wasit 1" required />
                                        <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="assisten_wasit_2" class="form-label">Assisten Wasit 2</label>
                                        <input type="text" id="assisten_wasit_2" name="assisten_wasit_2"
                                            class="form-control" value="{{ $t->assisten_wasit_2 }}"
                                            placeholder="Masukan Assisten Wasit 2" required />
                                        <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="wasit_cadangan" class="form-label">Wasit Cadangan</label>
                                        <input type="text" id="wasit_cadangan" name="wasit_cadangan"
                                            class="form-control" value="{{ $t->wasit_cadangan }}"
                                            placeholder="Masukan Wasit Cadangan" />
                                    </div>
                                </div>
                            </div>


                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="penilai_wasit" class="form-label">Penilai Wasit</label>
                                        <input type="text" id="penilai_wasit" name="penilai_wasit"
                                            class="form-control" value="{{ $t->penilai_wasit }}"
                                            placeholder="Masukan Penilai Wasit" />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="match_commisioner" class="form-label">Match Commisioner</label>
                                        <input type="text" id="match_commisioner" name="match_commisioner"
                                            class="form-control" value="{{ $t->match_commisioner }}"
                                            placeholder="Masukan Match Commisioner" required />
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="general_coordinator" class="form-label">General Coordinator</label>
                                        <input type="text" id="general_coordinator" name="general_coordinator"
                                            class="form-control" value="{{ $t->general_coordinator }}"
                                            placeholder="Masukan General Coordinator" required />
                                        <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="media_officer" class="form-label">Media Officer</label>
                                        <input type="text" id="media_officer" name="media_officer"
                                            class="form-control" value="{{ $t->media_officer }}"
                                            placeholder="Masukan Media Officer" required />
                                        <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="modal-footer">
                            <div class="hstack gap-2 justify-content-end">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-success">Update</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach



    {{-- MODAL DETAIL DATA --}}
    @foreach ($match_details as $t)
        <div class="modal fade" id="show{{ $t->id }}" tabindex="-1" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light p-3">
                        <h5 class="modal-title" id="exampleModalLabel">Data Detail</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                            id="close-modal"></button>
                    </div>

                    {{-- FORM EDIT --}}
                    <form class="tablelist-form" autocomplete="off">
                        @csrf
                        <div class="modal-body">
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <th scope="row">Pertandingan</th>
                                        <td>{{ $t->pertandingan_id }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Skor</th>
                                        <td>{{ $t->skor }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Stadion</th>
                                        <td>{{ $t->stadion }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Cuaca</th>
                                        <td>{{ $t->cuaca }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Suhu</th>
                                        <td>{{ $t->suhu }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Jumlah Penonton</th>
                                        <td>{{ $t->penonton }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Wasit</th>
                                        <td>{{ $t->wasit }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Assisten Wasit 1</th>
                                        <td>{{ $t->assisten_wasit_1 }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Assisten Wasit 2</th>
                                        <td>{{ $t->assisten_wasit_2 }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Wasit Cadangan</th>
                                        <td>{{ $t->wasit_cadangan }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Penilai Wasit</th>
                                        <td>{{ $t->penilai_wasit }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Match Commisioner</th>
                                        <td>{{ $t->match_commisioner }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">General Coordinator</th>
                                        <td>{{ $t->general_coordinator }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Media Officer</th>
                                        <td>{{ $t->media_officer }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="modal-footer">
                            <div class="hstack gap-2 justify-content-end">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach


    {{-- MODAL TAMBAH DATA --}}
    <div class="modal fade" id="showModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-light p-3">
                    <h5 class="modal-title" id="exampleModalLabel">Tambah Data</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        id="close-modal"></button>
                </div>


                {{-- FORM POST --}}
                <form class="tablelist-form" autocomplete="off" action="{{ route('match_detail.store') }}"
                    method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="pertandingan_id" class="form-label">Pertandingan</label>
                                    <input type="text" id="pertandingan_id" name="pertandingan_id"
                                        class="form-control" placeholder="Masukan Pertandingan" required />
                                    <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="skor" class="form-label">Skor</label>
                                    <input type="text" id="skor" name="skor" class="form-control"
                                        placeholder="Masukan Skor" />
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="stadion" class="form-label">Stadion</label>
                                    <input type="text" id="stadion" name="stadion" class="form-control"
                                        placeholder="Masukan Stadion" required />
                                    <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="cuaca" class="form-label">Cuaca</label>
                                    <input type="text" id="cuaca" name="cuaca" class="form-control"
                                        placeholder="Masukan Cuaca" required />
                                    <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="suhu" class="form-label">Suhu</label>
                                    <input type="text" id="suhu" name="suhu" class="form-control"
                                        placeholder="Masukan Suhu" required />
                                    <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="penonton" class="form-label">Jumlah Penonton</label>
                                    <input type="text" id="penonton" name="penonton" class="form-control"
                                        placeholder="Masukan Penonton" />
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="wasit" class="form-label">Wasit</label>
                                    <input type="text" id="wasit" name="wasit" class="form-control"
                                        placeholder="Masukan Wasit" required />
                                    <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="assisten_wasit_1" class="form-label">Assisten Wasit 1</label>
                                    <input type="text" id="assisten_wasit_1" name="assisten_wasit_1"
                                        class="form-control" placeholder="Masukan Assisten Wasit 1" required />
                                    <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="assisten_wasit_2" class="form-label">Assisten Wasit 2</label>
                                    <input type="text" id="assisten_wasit_2" name="assisten_wasit_2"
                                        class="form-control" placeholder="Masukan Assisten Wasit 2" required />
                                    <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="wasit_cadangan" class="form-label">Wasit Cadangan</label>
                                    <input type="text" id="wasit_cadangan" name="wasit_cadangan" class="form-control"
                                        placeholder="Masukan Wasit Cadangan" />
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="penilai_wasit" class="form-label">Penilai Wasit</label>
                                    <input type="text" id="penilai_wasit" name="penilai_wasit" class="form-control"
                                        placeholder="Masukan
                                        Penilai Wasit" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="match_commisioner" class="form-label">Match Commisioner</label>
                                    <input type="text" id="match_commisioner" name="match_commisioner"
                                        class="form-control" placeholder="Masukan Match Commisioner" required />
                                    <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="general_coordinator" class="form-label">General Coordinator</label>
                                    <input type="text" id="general_coordinator" name="general_coordinator"
                                        class="form-control" placeholder="Masukan General Coordinator" required />
                                    <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="media_officer" class="form-label">Media Officer</label>
                                    <input type="text" id="media_officer" name="media_officer" class="form-control"
                                        placeholder="Masukan Media Officer" required />
                                    <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <div class="hstack gap-2 justify-content-end">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-success">Tambah</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
