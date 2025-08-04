@extends('layouts.main')
@section('title', 'Register')
@section('slider')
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
@endsection

@section('content')
    <!--Main Content Start-->
    <div class="main-content p80 innerpagebg wf100">
        <!--Contact Page Start-->
        <div class="container">
            <div class="row justify-content-center mt-5">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header bg-violet-500">
                            Register
                        </div>
                        <div class="card-body">
                            <u><h4>Akun Tim</h4></u>
                            <hr>
                            <form action="{{ route('register') }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="nama">Nama</label>
                                            <input type="text" name="nama" class="form-control" id="nama"
                                                placeholder="Masukkan Nama Anda" autofocus >
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="email">Email</label>
                                            <input type="email" name="email" class="form-control" id="email"
                                                placeholder="Masukkan Email Anda" >
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="username">Username</label>
                                            <input type="text" name="username" class="form-control" id="username"
                                                placeholder="Masukkan Username Anda" >
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="password">Password</label>
                                            <input type="password" name="password" class="form-control" id="password"
                                                placeholder="Masukkan Password Anda" >
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="no_hp">No HP</label>
                                            <input type="text" name="no_hp" class="form-control" id="no_hp"
                                                placeholder="Masukkan Nomor HP Anda" >
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="foto">Foto</label>
                                            <input type="file" name="foto" class="form-control" id="foto"
                                                >
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <u><h4>Identitas Tim</h4></u>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="nama_tim" class="form-label">Nama Tim</label>
                                            <input type="text" id="nama_tim" name="nama_tim" class="form-control"
                                                placeholder="Masukan Nama Tim"  />
                                            <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="logo" class="form-label">Logo</label>
                                            <input type="file" accept=".jpg,.png,.jpeg" id="logo" name="logo"
                                                class="form-control" placeholder="Masukan foto media officer"  />
                                            <div class="invalid-feedback">Foto wajib diisi</div>
                                        </div>
                                    </div>
                                </div>
        
        
                                <div class="mb-3">
                                    <label for="alamat" class="form-label">Alamat</label>
                                    <input type="text" id="alamat" name="alamat" class="form-control"
                                        placeholder="Masukan Alamat"  />
                                    <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                </div>
        
                                <div class="mb-3">
                                    <label for="about" class="form-label">About</label>
                                    <input type="text" id="about" name="about" class="form-control"
                                        placeholder="Masukan about"  />
                                    <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                </div>
        
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="tahun_didirikan" class="form-label">Tahun Didirikan</label>
                                            <input type="number" id="tahun_didirikan" name="tahun_didirikan"
                                                class="form-control" placeholder="Masukan tahun_didirikan"  />
                                            <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                        </div>
                                    </div>
        
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="stadion" class="form-label">Stadion</label>
                                            <input type="text" id="stadion" name="stadion" class="form-control"
                                                placeholder="Masukan stadion"  />
                                            <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                        </div>
                                    </div>
                                </div>
        
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="media_officer" class="form-label">Media Officer</label>
                                            <input type="text" min="0" id="media_officer" name="media_officer"
                                                class="form-control" placeholder="Masukan media officer" />
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="foto_media_officer" class="form-label">Foto Media Officer</label>
                                            <input type="file" accept=".jpg,.png,.jpeg" id="foto_media_officer"
                                                name="foto_media_officer" class="form-control"
                                                placeholder="Masukan foto media officer" />
                                        </div>
                                    </div>
                                </div>
        
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="observers" class="form-label">Observers</label>
                                            <input type="text" min="0" id="observers" name="observers"
                                                class="form-control" placeholder="Masukan observers" />
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="foto_observers" class="form-label">Foto Observers</label>
                                            <input type="file" accept=".jpg,.png,.jpeg" id="foto_observers"
                                                name="foto_observers" class="form-control"
                                                placeholder="Masukan foto observers" />
                                        </div>
                                    </div>
                                </div>
        
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="analyst" class="form-label">Analyst</label>
                                            <input type="text" min="0" id="analyst" name="analyst"
                                                class="form-control" placeholder="Masukan analyst" />
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="foto_analyst" class="form-label">Foto Analyst</label>
                                            <input type="file" accept=".jpg,.png,.jpeg" id="foto_analyst" name="foto_analyst"
                                                class="form-control" placeholder="Masukan foto analyst" />
                                        </div>
                                    </div>
                                </div>
        
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="manager_tim" class="form-label">Manager Tim</label>
                                            <input type="text" min="0" id="manager_tim" name="manager_tim"
                                                class="form-control" placeholder="Masukan manager tim"  />
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="foto_manager_tim" class="form-label">Foto Manager Tim</label>
                                            <input type="file" accept=".jpg,.png,.jpeg" id="foto_manager_tim"
                                                name="foto_manager_tim" class="form-control"
                                                placeholder="Masukan foto manager tim" />
                                        </div>
                                    </div>
                                </div>
        
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="kit_man" class="form-label">Kit Man</label>
                                            <input type="text" min="0" id="kit_man" name="kit_man"
                                                class="form-control" placeholder="Masukan kit man" />
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="foto_kit_man" class="form-label">Foto Kit Man</label>
                                            <input type="file" accept=".jpg,.png,.jpeg" id="foto_kit_man" name="foto_kit_man"
                                                class="form-control" placeholder="Masukan Foto Kit Man" />
                                        </div>
                                    </div>
                                </div>
        
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="pelatih" class="form-label">Pelatih</label>
                                            <input type="text" min="0" id="pelatih" name="pelatih"
                                                class="form-control" placeholder="Masukan pelatih" />
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="foto_pelatih" class="form-label">Foto Pelatih</label>
                                            <input type="file" accept=".jpg,.png,.jpeg" id="foto_pelatih" name="foto_pelatih"
                                                class="form-control" placeholder="Masukan foto pelatih" />
                                        </div>
                                    </div>
                                </div>
        
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="asisten_pelatih" class="form-label">Asisten Pelatih</label>
                                            <input type="text" min="0" id="asisten_pelatih" name="asisten_pelatih"
                                                class="form-control" placeholder="Masukan asisten pelatih" />
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="foto_asisten_pelatih" class="form-label">Foto Asisten Pelatih</label>
                                            <input type="file" accept=".jpg,.png,.jpeg" id="foto_asisten_pelatih"
                                                name="foto_asisten_pelatih" class="form-control"
                                                placeholder="Masukan foto asisten pelatih" />
                                        </div>
                                    </div>
                                </div>
        
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="messeur" class="form-label">Messeur</label>
                                            <input type="text" min="0" id="messeur" name="messeur"
                                                class="form-control" placeholder="Masukan messeur" />
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="foto_messeur" class="form-label">Foto Messeur</label>
                                            <input type="file" accept=".jpg,.png,.jpeg" id="foto_messeur" name="foto_messeur"
                                                class="form-control" placeholder="Masukan foto messeur" />
                                        </div>
                                    </div>
                                </div>
        
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="kapten_tim" class="form-label">Kapten Tim</label>
                                            <input type="text" min="0" id="kapten_tim" name="kapten_tim"
                                                class="form-control" placeholder="Masukan kapten tim" />
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="foto_kapten_tim" class="form-label">Foto Kapten Tim</label>
                                            <input type="file" accept=".jpg,.png,.jpeg" id="foto_kapten_tim"
                                                name="foto_kapten_tim" class="form-control"
                                                placeholder="Masukan foto kapten tim" />
                                        </div>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-danger">Register</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!--Contact Page End-->
    </div>
    <!--Main Content End-->
@endsection
