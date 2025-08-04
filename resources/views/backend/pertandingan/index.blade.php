@extends('layouts.backend.main')

@section('content')
    <div class="card">
        <div class="card-header">
            <h4 class="card-title mb-0">{{ $title }}</h4>
        </div><!-- end card header -->

        <div class="card-body">
            <div id="customerList">
                <div class="row g-4 mb-3">
                    <div class="col-sm-auto">
                        <div>
                            {{-- <button type="button" class="btn btn-success add-btn" data-bs-toggle="modal" id="create-btn"
                                data-bs-target="#showModal"><i class="ri-add-line align-bottom me-1"></i> Tambah</button> --}}
                            {{-- <button class="btn btn-soft-danger" onClick="deleteMultiple()"><i
                                                class="ri-delete-bin-2-line"></i></button> --}}
                        </div>
                    </div>
                    <div class="col-sm">
                        <div class="d-flex justify-content-sm-end">
                            {{-- <div class="search-box ms-2">
                                            <input type="text" class="form-control search" placeholder="Search...">
                                            <i class="ri-search-line search-icon"></i>
                                        </div> --}}
                        </div>
                    </div>
                </div>

                <div class="table-responsive table-card mt-3 mb-1">
                    <table class="table align-middle table-nowrap table-hover" id="customerTable">
                        <thead class="table-light">
                            <tr>
                                {{-- <th scope="col" style="width: 50px;">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" id="checkAll"
                                                        value="option">
                                                </div>
                                            </th> --}}
                                <th class="sort" data-sort="customer_name">No</th>
                                <th class="sort" data-sort="email">Nama Turnamen</th>
                                <th class="sort" data-sort="email">Jenis Turnamen</th>
                                <th class="sort" data-sort="email">Jumlah Tim</th>
                                <th class="sort" data-sort="email">Biaya Pendaftaran /Tim</th>
                                <th class="sort" data-sort="email">Total Hadiah</th>
                                <th class="sort" data-sort="email">Tanggal Mulai</th>
                                <th class="sort" data-sort="email">Tanggal Selesai</th>
                                <th class="sort" data-sort="email">Status Publikasi</th>
                                <th class="sort" data-sort="email">Status Turnamen</th>
                                <th class="sort" data-sort="action">Action</th>
                            </tr>
                        </thead>
                        <tbody class="list form-check-all">
                            @foreach ($turnamen as $t)
                                <tr>
                                    <td class="customer_name">{{ $loop->iteration }}</td>
                                    <td class="turnamen">{{ $t->nama_turnamen }}</td>
                                    <td class="jenis_turnamen">{{ $t->jenisTurnamen->nama_jenis_turnamen }}</td>
                                    <td class="jenis_turnamen">{{ $t->jumlah_tim }}</td>
                                    <td class="turnamen">Rp. {{ number_format($t->biaya, 0, '', '.') }}</td>
                                    <td class="turnamen">Rp. {{ number_format($t->prize_pool, 0, '', '.') }}</td>
                                    <td class="tanggal_mulai">{{ date('d-m-Y', strtotime($t->tanggal_mulai)) }}</td>
                                    <td class="tanggal_selesai">{{ date('d-m-Y', strtotime($t->tanggal_selesai)) }}</td>
                                    <td class="tanggal_selesai"><span
                                            class="badge bg-{{ $t->publish == 0 ? 'warning' : 'success' }}">{{ $t->publish == 0 ? 'On Hold' : 'Publish' }}</span>
                                    </td>
                                    @if (date('Y-m-d') >= $t->tanggal_mulai && date('Y-m-d') <= $t->tanggal_selesai)
                                        <td class="status"><span class="badge bg-info">On Going</span></td>
                                    @elseif(date('Y-m-d') < $t->tanggal_mulai)
                                        <td class="status"><span class="badge bg-success">Open</span></td>
                                    @else
                                        <td class="status"><span class="badge bg-dark">Close</span></td>
                                    @endif
                                    <td>
                                        <div class="d-flex gap-2">
                                            <div class="detail">
                                                <a href="{{ route('turnamen.detail', ['id' => $t->id ]) }}" class="btn btn-sm btn-primary edit-item-btn">Detail</a>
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
    @foreach ($turnamen as $t)
        <div class="modal fade" id="showModal{{ $t->id }}" tabindex="-1" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light p-3">
                        <h5 class="modal-title" id="exampleModalLabel">Edit Data</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                            id="close-modal"></button>
                    </div>
                    <form class="tablelist-form" autocomplete="off"
                        action="{{ route('turnamen.update', ['id' => $t->id]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="nama_turnamen" class="form-label">Nama Turnamen</label>
                                <input type="text" id="nama_turnamen" name="nama_turnamen" class="form-control"
                                    placeholder="Enter Name" value="{{ $t->nama_turnamen }}" required />
                                <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="tanggal_mulai" class="form-label">Tanggal Mulai</label>
                                        <input type="date" id="tanggal_mulai" name="tanggal_mulai"
                                            class="form-control" placeholder="Select Date"
                                            value="{{ date('Y-m-d', strtotime($t->tanggal_mulai)) }}" required />
                                        <div class="invalid-feedback">Tanggal Mulai wajib diisi</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="tanggal_selesai" class="form-label">Tanggal Selesai</label>
                                        <input type="date" id="tanggal_selesai" name="tanggal_selesai"
                                            class="form-control" placeholder="Select Date"
                                            value="{{ date('Y-m-d', strtotime($t->tanggal_selesai)) }}" required />
                                        <div class="invalid-feedback">Tanggal Selesai wajib diisi</div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="biaya" class="form-label">Biaya Pendaftaran</label>
                                        <input type="number" min="0" id="biaya" name="biaya"
                                            value="{{ $t->biaya }}" class="form-control"
                                            placeholder="Biaya Pendaftaran" required />
                                        <div class="invalid-feedback">Biaya Pendaftaran wajib diisi</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="prize_pool" class="form-label">Total Hadiah</label>
                                        <input type="number" min="0" id="prize_pool" name="prize_pool"
                                            value="{{ $t->prize_pool }}" class="form-control" placeholder="Total Hadiah"
                                            required />
                                        <div class="invalid-feedback">Total hadiah wajib diisi</div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="contact_1" class="form-label">Contact 1</label>
                                        <input type="text" min="0" id="contact_1" name="contact_1"
                                            value="{{ $t->contact_1 }}" class="form-control"
                                            placeholder="Contact" required />
                                        <div class="invalid-feedback">Contact 1 Wajib diisi</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="contact_2" class="form-label">Contact 2 (Optional)</label>
                                        <input type="text" min="0" id="contact_2" name="contact_2"
                                            value="{{ $t->contact_2 }}" class="form-control"
                                            placeholder="Contact" />
                                        <div class="invalid-feedback">Contact 2 Wajib diisi</div>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="jumlah_tim" class="form-label">Total Tim</label>
                                <input type="number" min="8" max="32" id="jumlah_tim" name="jumlah_tim"
                                    value="{{ $t->jumlah_tim }}" class="form-control" placeholder="Total Tim"
                                    required />
                                <div class="invalid-feedback">Total hadiah wajib diisi</div>
                            </div>
                            <div class="mb-3">
                                <label for="deskripsi" class="form-label">Deskripsi</label>
                                <textarea name="deskripsi" id="deskripsi" cols="30" rows="10" class="form-control">{{ $t->deskripsi }}</textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <div class="hstack gap-2 justify-content-end">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-success">Update</button>
                                <!-- <button type="button" class="btn btn-success" id="edit-btn">Update</button> -->
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
    <div class="modal fade" id="showModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-light p-3">
                    <h5 class="modal-title" id="exampleModalLabel">Tambah Data</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        id="close-modal"></button>
                </div>
                <form class="tablelist-form" autocomplete="off" action="{{ route('turnamen.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="nama_turnamen" class="form-label">Nama Turnamen</label>
                            <input type="text" id="nama_turnamen" name="nama_turnamen" class="form-control"
                                placeholder="Enter Name" required />
                            <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tanggal_mulai" class="form-label">Tanggal Mulai</label>
                                    <input type="date" id="tanggal_mulai" name="tanggal_mulai" class="form-control"
                                        placeholder="Select Date" value="{{ date('Y-m-d') }}" required />
                                    <div class="invalid-feedback">Tanggal Mulai wajib diisi</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tanggal_selesai" class="form-label">Tanggal Selesai</label>
                                    <input type="date" id="tanggal_selesai" name="tanggal_selesai"
                                        class="form-control" placeholder="Select Date" value="{{ date('Y-m-d') }}"
                                        required />
                                    <div class="invalid-feedback">Tanggal Selesai wajib diisi</div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="biaya" class="form-label">Biaya Pendaftaran</label>
                                    <input type="number" min="0" id="biaya" name="biaya"
                                        class="form-control" placeholder="Biaya Pendaftaran" required />
                                    <div class="invalid-feedback">Biaya Pendaftaran wajib diisi</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="prize_pool" class="form-label">Total Hadiah</label>
                                    <input type="number" min="0" id="prize_pool" name="prize_pool"
                                        class="form-control" placeholder="Total Hadiah" required />
                                    <div class="invalid-feedback">Total Hadiah wajib diisi</div>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="jumlah_tim" class="form-label">Total Tim</label>
                            <input type="number" min="8" max="32" id="jumlah_tim" name="jumlah_tim"
                                class="form-control" placeholder="Total Tim" required />
                            <div class="invalid-feedback">Total hadiah wajib diisi</div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="contact_1" class="form-label">Contact 1</label>
                                    <input type="text" min="0" id="contact_1" name="contact_1" class="form-control" placeholder="Contact"
                                        required />
                                    <div class="invalid-feedback">Contact 1 Wajib diisi</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="contact_2" class="form-label">Contact 2 (Optional)</label>
                                    <input type="text" min="0" id="contact_2" name="contact_2" class="form-control"
                                        placeholder="Contact" />
                                    <div class="invalid-feedback">Contact 2 Wajib diisi</div>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">Deskripsi</label>
                            <textarea name="deskripsi" id="deskripsi" cols="30" rows="5" class="form-control"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="hstack gap-2 justify-content-end">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-success">Tambah</button>
                            <!-- <button type="button" class="btn btn-success" id="edit-btn">Update</button> -->
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
