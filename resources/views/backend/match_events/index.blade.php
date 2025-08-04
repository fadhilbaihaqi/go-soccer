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
                                Events</button>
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
                                <th class="sort" data-sort="match_detail_id">Match Detail</th>
                                <th class="sort" data-sort="waktu">Waktu</th>
                                <th class="sort" data-sort="peristiwa">Peristiwa</th>
                                <th class="sort" data-sort="action">Action</th>
                            </tr>
                        </thead>
                        <tbody class="list form-check-all">
                            @foreach ($match_events as $t)
                                <tr>
                                    <td class="no">{{ $loop->iteration }}</td>
                                    <td class="match_detail_id">{{ $t->match_detail_id }}</td>
                                    <td class="waktu">{{ $t->waktu }}</td>
                                    <td class="peristiwa">{{ $t->peristiwa }}</td>
                                    <td class="action">
                                        <div class="d-flex gap-2 mb-2">
                                            <div class="edit">
                                                <button class="btn btn-sm btn-success edit-item-btn" data-bs-toggle="modal"
                                                    data-bs-target="#showModal{{ $t->id }}">Edit</button>
                                            </div>
                                            <div class="remove">
                                                <form action="{{ route('match_events.destroy', $t->id) }}" method="post"
                                                    class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-danger remove-item-btn" type="submit"
                                                        onclick="return confirm('Ingin menghapus data?')">Delete</button>
                                                </form>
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
    @foreach ($match_events as $t)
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
                    <form class="tablelist-form" autocomplete="off" action="{{ route('match_events.update', $t->id) }}"
                        method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="pertandingan_id" class="form-label">Pertandingan</label>
                                        <input type="text" id="pertandingan_id" name="pertandingan_id"
                                            class="form-control" value="{{ $t->pertandingan_id }}" required />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="waktu" class="form-label">Waktu</label>
                                        <input type="text" id="waktu" name="waktu" class="form-control"
                                            value="{{ $t->waktu }}" required />
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="peristiwa" class="form-label">Peristiwa</label>
                                        <input type="text" id="peristiwa" name="peristiwa" class="form-control"
                                            value="{{ $t->peristiwa }}" required />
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
                <form class="tablelist-form" autocomplete="off" action="{{ route('match_events.store') }}"
                    method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="pertandingan_id" class="form-label">Pertandingan</label>
                                    <input type="text" id="pertandingan_id" name="pertandingan_id"
                                        class="form-control" required />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="waktu" class="form-label">Waktu</label>
                                    <input type="text" id="waktu" name="waktu" class="form-control" required />
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="peristiwa" class="form-label">Peristiwa</label>
                                    <input type="text" id="peristiwa" name="peristiwa" class="form-control"
                                        required />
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
