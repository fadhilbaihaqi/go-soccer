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

                    {{-- FORM TAMBAH USER KHUSUS AKUN SUPER ADMIN --}}
                    @if (auth()->user()->role_id == 1)
                    <div class="col-sm-auto">
                        <div>
                            <button type="button" class="btn btn-success add-btn" data-bs-toggle="modal" id="create-btn"
                                data-bs-target="#showModal"><i class="ri-add-line align-bottom me-1"></i> Tambah Data
                                Users</button>
                            {{-- <button class="btn btn-soft-danger" onClick="deleteMultiple()"><i
                                                class="ri-delete-bin-2-line"></i></button> --}}
                        </div>
                    </div>
                    @endif

                    
                    <div class="col-sm">
                        <div class="d-flex justify-content-sm-end">
                            <div class="search-box ms-2">
                                <input type="text" class="form-control search" placeholder="Search...">
                                <i class="ri-search-line search-icon"></i>
                            </div>
                        </div>
                    </div>
                </div>


                {{-- TABEL DATA TIM --}}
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
                                <th class="sort" data-sort="nama">Nama</th>
                                <th class="sort" data-sort="foto">Foto</th>
                                <th class="sort" data-sort="email">Email</th>
                                <th class="sort" data-sort="username">username</th>
                                <th class="sort" data-sort="no_hp">NO HP</th>
                                <th class="sort" data-sort="role_name">Role</th>
                                <th class="sort" data-sort="action">Action</th>
                            </tr>
                        </thead>
                        <tbody class="list form-check-all">
                            @foreach ($users as $t)
                                <tr>
                                    <td class="no">{{ $loop->iteration }}</td>
                                    <td class="nama">{{ $t->nama }}</td>
                                    <td class="foto">
                                        @if($t->foto == 'default.png')
                                        <img src="{{ asset('assets/' .  $t->foto) }}" alt="Default Foto" width="50px">
                                    @else
                                        <img src="{{ asset('storage/' .  $t->foto) }}" alt="User Foto" width="50px">
                                    @endif
                                    </td>
                                    <td class="email">{{ $t->email }}</td>
                                    <td class="username">{{ $t->username }}</td>
                                    <td class="no_hp">{{ $t->no_hp }}</td>
                                    <td class="role_name">{{ $t->role_name }}</td>
                                    <td class="action">
                                        <div class="d-flex gap-2 mb-2">
                                            <div class="edit">
                                                <button class="btn btn-sm btn-success edit-item-btn"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#showModal{{ $t->id }}">Edit</button>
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
    @foreach ($users as $t)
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
                    <form class="tablelist-form" autocomplete="off" action="{{ route('users.update', $t->id) }}"
                        method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="modal-body">

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="nama" class="form-label">Nama</label>
                                        <input type="text" id="nama" name="nama" class="form-control"
                                            value="{{ $t->nama }}" required />
                                        <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="foto" class="form-label">Foto</label>
                                        <input type="file" accept=".jpg,.png,.jpeg" id="foto" name="foto"
                                            class="form-control" />
                                        <div class="invalid-feedback">Foto wajib diisi</div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" id="email" name="email" class="form-control"
                                            value="{{ $t->email }}" required />
                                        <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="username" class="form-label">Username</label>
                                        <input type="text" id="username" name="username" class="form-control"
                                            value="{{ $t->username }}" required />
                                        <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="password" class="form-label">Ganti Password</label>
                                        <input type="password" id="password" name="password" class="form-control"
                                          />
                                        <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                                        <input type="password" id="password_confirmation" name="password_confirmation"
                                            class="form-control"  />
                                        <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="no_hp" class="form-label">No HP</label>
                                        <input type="text" id="no_hp" name="no_hp" class="form-control"
                                            value="{{ $t->no_hp }}" required />
                                        <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="role_id" class="form-label">Role</label>
                                        <select class="form-select" id="role_id" name="role_id" required>
                                            <option value="">Pilih Role</option>
                                            @foreach ($roles as $role)
                                                <option value="{{ $role->id }}" @if ($role->id == $t->role_id) selected @endif>
                                                    {{ $role->name }}
                                                </option>
                                            @endforeach
                                        </select>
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
                <form class="tablelist-form" autocomplete="off" action="{{ route('users.store') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nama" class="form-label">Nama</label>
                                    <input type="text" id="nama" name="nama" class="form-control" required />
                                    <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="foto" class="form-label">Foto</label>
                                    <input type="file" accept=".jpg,.png,.jpeg" id="foto" name="foto" class="form-control"
                                        required />
                                    <div class="invalid-feedback">Foto wajib diisi</div>
                                </div>
                            </div>
                        </div>


                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" id="email" name="email" class="form-control" required />
                                    <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="username" class="form-label">Username</label>
                                    <input type="text" id="username" name="username" class="form-control" required />
                                    <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                </div>
                            </div>
                        </div>


                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" id="password" name="password" class="form-control" required />
                                    <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="no_hp" class="form-label">No HP</label>
                                    <input type="text" id="no_hp" name="no_hp" class="form-control" required />
                                    <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="role_id" class="form-label">Role</label>
                                    <select class="form-select" id="role_id" name="role_id" required>
                                        <option value="">Pilih Role</option>
                                        @foreach ($roles as $role)
                                            <option value="{{ $role->id }}">{{ $role->name }}</option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback">Kolom ini wajib diisi.</div>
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
