@extends('layouts.backend.main')

@section('content')
    <div class="card">
        <div class="card-header">
            {{-- <h4 class="card-title mb-0">{{ $useritle }}</h4> --}}
        </div>
        <!-- end card header -->

        <div class="card-body">
            <form class="tablelist-form" autocomplete="off" action="{{ route('profile.update', $user->id) }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama</label>
                            <input type="text" id="nama" name="nama" class="form-control"
                                value="{{ $user->nama }}" required />
                            <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="foto" class="form-label">Ganti Foto Profile</label>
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
                                value="{{ $user->email }}" required />
                            <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" id="username" name="username" class="form-control"
                                value="{{ $user->username }}" required />
                            <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="password" class="form-label">Ganti Password</label>
                            <input type="password" id="password" name="password" class="form-control" />
                            <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                class="form-control" />
                            <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="no_hp" class="form-label">No HP</label>
                            <input type="text" id="no_hp" name="no_hp" class="form-control"
                                value="{{ $user->no_hp }}" required />
                            <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                        </div>
                    </div>
                </div>
                <div class="hstack gap-2 justify-content-end">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success">Update</button>
                </div>
            </form>


        </div>
    </div><!-- end card -->
@endsection
