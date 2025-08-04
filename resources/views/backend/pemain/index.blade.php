@extends('layouts.backend.main')

@section('content')
    <div class="card">
        <div class="card-header">
            {{-- <h4 class="card-title mb-0">{{ $title }}</h4> --}}
        </div>
        <!-- end card header -->

        <div class="card-body">
            <div id="customerList">
                <div class="row g-4 mb-3">
                    <div class="col-sm-auto">
                        @if (auth()->user()->role_id == 3)
                            <div>
                                <button type="button" class="btn btn-success add-btn" data-bs-toggle="modal" id="create-btn"
                                    data-bs-target="#showModal"><i class="ri-add-line align-bottom me-1"></i> Tambah Data
                                    Pemain</button>
                                {{-- <button class="btn btn-soft-danger" onClick="deleteMultiple()"><i
                                                class="ri-delete-bin-2-line"></i></button> --}}
                            </div>
                        @endif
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
                                <th class="sort" data-sort="id_card">ID CARD</th>
                                <th class="sort" data-sort="nama_lengkap">Nama Lengkap</th>
                                <th class="sort" data-sort="foto">Foto</th>
                                <th class="sort" data-sort="description">Description</th>
                                <th class="sort" data-sort="nama_punggung">nama_punggung</th>
                                <th class="sort" data-sort="tim_id">Team Id</th>
                                <th class="sort" data-sort="usia">usia</th>
                                <th class="sort" data-sort="kebangsaan">Kebangsaan</th>
                                <th class="sort" data-sort="tanggal_lahir">Tanggal Lahir</th>
                                <th class="sort" data-sort="posisi">Posisi</th>
                                <th class="sort" data-sort="posisi_main">Posisi Main</th>
                                <th class="sort" data-sort="tinggi">Tinggi</th>
                                <th class="sort" data-sort="berat">Berat</th>
                                <th class="sort" data-sort="kaki_preferensi">Kaki Preferensi</th>
                                <th class="sort" data-sort="no_punggung">No punggung</th>
                                {{-- <th class="sort" data-sort="total_gol">total_gol</th>
                                <th class="sort" data-sort="total_assists">total_assists</th>
                                <th class="sort" data-sort="total_kartu_kuning">total_kartu_kuning</th>
                                <th class="sort" data-sort="total_kartu_merah">total_kartu_merah</th> --}}
                                @if (auth()->user()->role_id == 3)
                                    <th class="sort" data-sort="action">Action</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody class="list form-check-all">
                            @foreach ($pemain as $t)
                                <tr>
                                    <td class="no">{{ $loop->iteration }}</td>
                                    <td class="id_card">{{ $t->id_card }}</td>
                                    <td class="nama_lengkap">{{ $t->nama_lengkap }}</td>
                                    <td class="foto">
                                        <img src="{{ asset('storage/' . $t->foto) }}" alt="foto" width="50px">
                                    </td>
                                    <td class="description">{{ $t->description }}</td>
                                    <td class="nama_punggung">{{ $t->nama_punggung }}</td>
                                    <td class="tim_id">{{ $t->tim_id }}</td>
                                    <td class="usia">{{ $t->usia }}</td>
                                    <td class="kebangsaan">{{ $t->kebangsaan }}</td>
                                    <td class="tanggal_lahir">{{ $t->tanggal_lahir }}</td>
                                    <td class="posisi">{{ $t->posisi }}</td>
                                    <td class="posisi_main">{{ $t->posisi_main }}</td>
                                    <td class="tinggi">{{ $t->tinggi }}</td>
                                    <td class="berat">{{ $t->berat }}</td>
                                    <td class="kaki_preferensi">{{ $t->kaki_preferensi }}</td>
                                    <td class="no_punggung">{{ $t->no_punggung }}</td>
                                    {{-- <td class="total_gol">{{ $t->total_gol }}</td> --}}
                                    {{-- <td class="total_assists">{{ $t->total_assists }}</td>
                                    <td class="total_kartu_kuning">{{ $t->total_kartu_kuning }}</td>
                                    <td class="total_kartu_merah">{{ $t->total_kartu_merah }}</td> --}}
                                    @if (auth()->user()->role_id == 3)
                                        <td class="action">
                                            <div class="d-flex gap-2 mb-2">
                                                <div class="edit">
                                                    <button class="btn btn-sm btn-success edit-item-btn"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#showModal{{ $t->id }}">Edit</button>
                                                </div>
                                                {{-- <div class="remove">
                                                    <form action="{{ route('pemain.destroy', $t->id) }}"
                                                        method="post" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-sm btn-danger remove-item-btn" type="submit"
                                                            onclick="return confirm('Ingin menghapus data?')">Delete</button>
                                                    </form>
                                                </div> --}}
                                            </div>
                                            <div class="d-flex gap-2">
                                                <div class="detail">
                                                    <button class="btn btn-sm btn-success edit-item-btn"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#show{{ $t->id }}">Detail</button>
                                                </div>
                                            </div>
                                        </td>
                                    @endif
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
    @foreach ($pemain as $t)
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
                    <form class="tablelist-form" autocomplete="off" action="{{ route('pemain.update', $t->id) }}"
                        method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                                        <input type="text" id="nama_lengkap" name="nama_lengkap" class="form-control"
                                            placeholder="Masukan Nama Lengkap" value="{{ $t->nama_lengkap }}" required />
                                        <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="foto" class="form-label">Foto</label>
                                        <input type="file" accept=".jpg,.png,.jpeg" id="foto" name="foto"
                                            class="form-control" placeholder="Masukan foto media officer" />
                                        <div class="invalid-feedback">Foto wajib diisi</div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="description" class="form-label">Description</label>
                                        <input type="text" id="description" name="description" class="form-control"
                                            placeholder="Masukan description" value="{{ $t->description }}" required />
                                        <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="id_card" class="form-label">Id Card</label>
                                        <input type="text" min="0" id="id_card" name="id_card"
                                            class="form-control" value="{{ $t->id_card }}"
                                            placeholder="Masukan ID Card (NIK/NISN)" required />
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="kaki_preferensi" class="form-label">Kaki Preferensi</label>
                                        <input type="text" min="0" id="kaki_preferensi" name="kaki_preferensi"
                                            class="form-control" value="{{ $t->kaki_preferensi }}"
                                            placeholder="Masukan kaki preferensi" />
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="nama_punggung" class="form-label">Nama Punggung</label>
                                        <input type="text" id="nama_punggung" name="nama_punggung"
                                            class="form-control" placeholder="Masukan nama punggung"
                                            value="{{ $t->nama_punggung }}" required />
                                        <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                                        <input type="date" min="0" id="tanggal_lahir" name="tanggal_lahir"
                                            value="{{ $t->tanggal_lahir }}" class="form-control"
                                            placeholder="Masukan media officer" />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="usia" class="form-label">Usia</label>
                                    <input type="number" min="0" id="usia" name="usia"
                                        value="{{ $t->usia }}" class="form-control"
                                        placeholder="Masukan media officer" />
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="kebangsaan" class="form-label">Kebangsaan</label>
                                        <input type="text" min="0" id="kebangsaan" name="kebangsaan"
                                            class="form-control" value="{{ $t->kebangsaan }}"
                                            placeholder="Masukan kebangsaan" />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="no_punggung" class="form-label">No Punggung</label>
                                        <input type="number" min="0" id="no_punggung" name="no_punggung"
                                            class="form-control" value="{{ $t->no_punggung }}"
                                            placeholder="Masukan No Punggung" />
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="posisi" class="form-label">Posisi</label>
                                        <input type="text" min="0" id="posisi" name="posisi"
                                            class="form-control" value="{{ $t->posisi }}"
                                            placeholder="Masukan posisi" />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="posisi_main" class="form-label">Posisi Main</label>
                                        <input type="text" min="0" id="posisi_main" name="posisi_main"
                                            class="form-control" value="{{ $t->posisi_main }}"
                                            placeholder="Masukan posisi main" />
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="tinggi" class="form-label">Tinggi</label>
                                        <input type="number" min="0" id="tinggi" name="tinggi"
                                            class="form-control" value="{{ $t->tinggi }}"
                                            placeholder="Masukan tinggi" />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="berat" class="form-label">Berat</label>
                                        <input type="number" min="0" id="berat" name="berat"
                                            class="form-control" value="{{ $t->berat }}"
                                            placeholder="Masukan berat" />
                                    </div>
                                </div>
                            </div>

                            {{-- <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="total_gol" class="form-label">Total Gol</label>
                                    <input type="number" min="0" id="total_gol" name="total_gol" class="form-control"
                                        value="{{ $t->total_gol }}" placeholder="Masukan total gol" />
                                </div>
                            </div> --}}

                            {{-- <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="total_assists" class="form-label">Total Assists</label>
                                    <input type="number" min="0" id="total_assists" name="total_assists" class="form-control"
                                        value="{{ $t->total_assists }}" placeholder="Masukan total assists" />
                                </div>
                            
                                <div class="col-md-4 mb-3">
                                    <label for="total_kartu_kuning" class="form-label">Total Kartu Kuning</label>
                                    <input type="number" min="0" id="total_kartu_kuning" name="total_kartu_kuning" class="form-control"
                                        value="{{ $t->total_kartu_kuning }}" placeholder="Masukan total kartu kuning" />
                                </div>
                            
                                <div class="col-md-4 mb-3">
                                    <label for="total_kartu_merah" class="form-label">Total Kartu Merah</label>
                                    <input type="number" min="0" id="total_kartu_merah" name="total_kartu_merah" class="form-control"
                                        value="{{ $t->total_kartu_merah }}" placeholder="Masukan total kartu merah" />
                                </div>
                            </div> --}}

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
    @foreach ($pemain as $t)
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
                                        <th scope="row">Nama Lengkap</th>
                                        <td>{{ $t->nama_lengkap }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">ID Card</th>
                                        <td>{{ $t->id_card }}</td>
                                    <tr>
                                        <th scope="row">Foto</th>
                                        <td><img src="{{ asset('storage/' . $t->foto) }}" alt="foto" width="50px">
                                        </td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Description</th>
                                        <td>{{ $t->description }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Nama Punggung</th>
                                        <td>{{ $t->nama_punggung }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Team Id</th>
                                        <td>{{ $t->tim_id }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Usia</th>
                                        <td>{{ $t->usia }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Kebangsaan</th>
                                        <td>{{ $t->kebangsaan }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Tanggal Lahir</th>
                                        <td>{{ $t->tanggal_lahir }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Posisi</th>
                                        <td>{{ $t->posisi }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Posisi Main</th>
                                        <td>{{ $t->posisi_main }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Tinggi</th>
                                        <td>{{ $t->tinggi }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Berat</th>
                                        <td>{{ $t->berat }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Kaki Preferensi</th>
                                        <td>{{ $t->kaki_preferensi }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">No Punggung</th>
                                        <td>{{ $t->no_punggung }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Total Gol</th>
                                        <td>{{ $t->total_gol }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Total Assists</th>
                                        <td>{{ $t->total_assists }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Total Kartu Kuning</th>
                                        <td>{{ $t->total_kartu_kuning }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Total Kartu Merah</th>
                                        <td>{{ $t->total_kartu_merah }}</td>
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
                <form class="tablelist-form" autocomplete="off" action="{{ route('pemain.store') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                                    <input type="text" id="nama_lengkap" name="nama_lengkap" class="form-control"
                                        placeholder="Masukan Nama Lengkap" required />
                                    <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="foto" class="form-label">Foto</label>
                                    <input type="file" accept=".jpg,.png,.jpeg" id="foto" name="foto"
                                        class="form-control" placeholder="Masukan foto media officer" required />
                                    <div class="invalid-feedback">Foto wajib diisi</div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="description" class="form-label">Description</label>
                                    <input type="text" id="description" name="description" class="form-control"
                                        placeholder="Masukan description" required />
                                    <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="id_card" class="form-label">Id Card</label>
                                    <input type="text" min="0" id="id_card" name="id_card"
                                        class="form-control" placeholder="Masukan ID CARD (NIK/NISN)" required />
                                    <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="kaki_preferensi" class="form-label">Kaki Preferensi</label>
                                    <input type="text" min="0" id="kaki_preferensi" name="kaki_preferensi"
                                        class="form-control" placeholder="Masukan kaki preferensi" />
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nama_punggung" class="form-label">Nama Punggung</label>
                                    <input type="text" id="nama_punggung" name="nama_punggung" class="form-control"
                                        placeholder="Masukan Nama Punggung" required />
                                    <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                                    <input type="date" min="0" id="tanggal_lahir" name="tanggal_lahir"
                                        class="form-control" placeholder="Masukan media officer" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="usia" class="form-label">Usia</label>
                                <input type="number" min="0" id="usia" name="usia" class="form-control"
                                    placeholder="Masukan Usia" />
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="kebangsaan" class="form-label">Kebangsaan</label>
                                    <input type="text" min="0" id="kebangsaan" name="kebangsaan"
                                        class="form-control" placeholder="Masukan kebangsaan" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="no_punggung" class="form-label">No Punggung</label>
                                    <input type="number" min="0" id="no_punggung" name="no_punggung"
                                        class="form-control" placeholder="Masukan No Punggung" />
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="posisi" class="form-label">Posisi</label>
                                    <input type="text" min="0" id="posisi" name="posisi"
                                        class="form-control" placeholder="Masukan posisi" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="posisi_main" class="form-label">Posisi Main</label>
                                    <input type="text" min="0" id="posisi_main" name="posisi_main"
                                        class="form-control" placeholder="Masukan posisi main" />
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tinggi" class="form-label">Tinggi</label>
                                    <input type="number" min="0" id="tinggi" name="tinggi"
                                        class="form-control" placeholder="Masukan tinggi" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="berat" class="form-label">Berat</label>
                                    <input type="number" min="0" id="berat" name="berat"
                                        class="form-control" placeholder="Masukan berat" />
                                </div>
                            </div>
                        </div>

                        {{-- <div class="col-md-6">
                            <div class="mb-3">
                                <label for="total_gol" class="form-label">Total Gol</label>
                                <input type="number" min="0" id="total_gol" name="total_gol" class="form-control"
                                    placeholder="Masukan total gol" />
                            </div>
                        </div> --}}

                        {{-- <div class="row">
                            <div class="col-md-4">
                                <div class="mb-2">
                                    <label for="total_assists" class="form-label">Total Assists</label>
                                    <input type="number" min="0" id="total_assists" name="total_assists" class="form-control"
                                        placeholder="Masukan total assists" />
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-2">
                                    <label for="total_kartu_kuning" class="form-label">Total Kartu Kuning</label>
                                    <input type="number" min="0" id="total_kartu_kuning" name="total_kartu_kuning" class="form-control"
                                        placeholder="Masukan total kartu kuning" />
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-2">
                                    <label for="total_kartu_merah" class="form-label">Total Kartu Merah</label>
                                    <input type="number" min="0" id="total_kartu_merah" name="total_kartu_merah" class="form-control"
                                        placeholder="Masukan total kartu merah" />
                                </div>
                            </div>
                        </div> --}}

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
    </div>
@endsection
