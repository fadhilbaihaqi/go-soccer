@foreach ($tim->pemain as $p)
    <div id="loginModals{{ $p->id }}" class="modal fade" tabindex="-1" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 overflow-hidden">
                <div class="modal-header bg-primary p-3">
                    <h5 class="modal-title text-white">Detail</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        id="close-modal"></button>
                </div>
                <div class="modal-body login-modal p-5 mt-3"
                    style="background-image: url({{ $p->foto && Storage::exists($p->foto) ? asset('storage/' . $p->foto) : ($p->foto && filter_var($p->foto, FILTER_VALIDATE_URL) ? $p->foto : asset('assets/default.png')) }}); 
                        background-size: contain; 
                        background-position: center; 
                        background-repeat: no-repeat; 
                        height: 150px;">
                </div>
                <div class="modal-body p-3">
                    <h5 class="mb-3">{{ ucwords($p->nama_lengkap) }} (ID Card : {{ $p->id_card }})</h5>
                    <form action="#" class="form-steps" autocomplete="off">
                        <div class="step-arrow-nav mb-4">

                            <ul class="nav nav-pills custom-nav nav-justified" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="steparrow-gen-info-tab" data-bs-toggle="pill"
                                        data-bs-target="#steparrow-gen-info{{ $p->id }}" type="button"
                                        role="tab" aria-controls="steparrow-gen-info" aria-selected="true">Identitas
                                        Pribadi</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="steparrow-description-info-tab" data-bs-toggle="pill"
                                        data-bs-target="#steparrow-description-info{{ $p->id }}" type="button"
                                        role="tab" aria-controls="steparrow-description-info"
                                        aria-selected="false">Identitas Lapangan</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="pills-experience-tab" data-bs-toggle="pill"
                                        data-bs-target="#pills-experience{{ $p->id }}" type="button" role="tab"
                                        aria-controls="pills-experience" aria-selected="false">Dokument</button>
                                </li>
                                {{-- <li class="nav-item" role="presentation">
                                <button class="nav-link" id="pills-experience-tab" data-bs-toggle="pill" data-bs-target="#pills-experience" type="button" role="tab" aria-controls="pills-experience" aria-selected="false">Finish</button>
                            </li> --}}
                            </ul>
                        </div>

                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="steparrow-gen-info{{ $p->id }}"
                                role="tabpanel" aria-labelledby="steparrow-gen-info-tab">
                                <div>
                                    <div class="table-responsive">
                                        <table class="table align-middle table-nowrap table-hover">
                                            <thead class="table-light">
                                                <tr>
                                                    <td colspan="2">Informasi</td>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>Nama Lengkap</td>
                                                    <td>{{ ucwords($p->nama_lengkap) }}</td>
                                                </tr>
                                                <tr>
                                                    <td>Jenis Kelamin</td>
                                                    <td>{{ $p->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                                                </tr>
                                                <tr>
                                                    <td>Kota Lahir</td>
                                                    <td>{{ ucwords($p->kota_lahir) }}</td>
                                                </tr>
                                                <tr>
                                                    <td>Negara Lahir</td>
                                                    <td>{{ ucwords($p->negara_lahir) }}</td>
                                                </tr>
                                                <tr>
                                                    <td>Tanggal Lahir</td>
                                                    <td>{{ date('d F Y', strtotime($p->tanggal_lahir)) }}</td>
                                                <tr>
                                                    <td>Usia</td>
                                                    <td>{{ $p->usia }}</td>
                                                </tr>
                                                <tr>
                                                    <td>Kebangsaan</td>
                                                    <td>{{ $p->kebangsaan }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <!-- end tab pane -->

                            <div class="tab-pane fade" id="steparrow-description-info{{ $p->id }}"
                                role="tabpanel" aria-labelledby="steparrow-description-info-tab">
                                <div>
                                    <div class="table-responsive">
                                        <table class="table align-middle table-nowrap table-hover">
                                            <thead class="table-light">
                                                <tr>
                                                    <td colspan="2">Informasi Lapangan</td>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>Nama Punggung</td>
                                                    <td>{{ $p->nama_punggung }}</td>
                                                </tr>
                                                {{-- <tr>
                                                    <td>Posisi</td>
                                                    <td>{{ $p->posisi }}</td>
                                                </tr> --}}
                                                <tr>
                                                    <td>Posisi Main</td>
                                                    <td>{{ $p->posisi_main }}</td>
                                                </tr>
                                                <tr>
                                                    <td>No Punggung</td>
                                                    <td>{{ $p->no_punggung }}</td>
                                                </tr>
                                                <tr>
                                                    <td>Kaki Preferensi</td>
                                                    <td>{{ $p->kaki_preferensi }}</td>
                                                </tr>
                                                <tr>
                                                    <td>Tinggi Badan</td>
                                                    <td>{{ $p->tinggi }}</td>
                                                </tr>
                                                <tr>
                                                    <td>Berat Badan</td>
                                                    <td>{{ $p->berat }} kg</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- end tab pane -->

                            <div class="tab-pane fade" id="pills-experience{{ $p->id }}" role="tabpanel">

                                <div>
                                    <div class="table-responsive">
                                        <table class="table align-middle table-nowrap table-hover">
                                            <thead class="table-light">
                                                <tr>
                                                    <td colspan="2">Dokument</td>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>No HP</td>
                                                    <td>{{ $p->no_hp ?? '-' }}</td>
                                                </tr>
                                                <tr>
                                                    <td>Email</td>
                                                    <td>{{ $p->email ?? '-' }}</td>
                                                </tr>
                                                <tr>
                                                    <td>Nomer ID Card</td>
                                                    <td>{{ $p->id_card }}</td>
                                                </tr>
                                                <tr>
                                                    <td>Dokument ID Card</td>
                                                    <td>
                                                        @if ($p->file_id_card)
                                                            <a href="{{ asset('storage/' . $p->file_id_card) }}"
                                                                target="_blank" class="ms-3">
                                                                <i class="bi bi-file-earmark-pdf-fill text-danger"
                                                                    style="font-size: 2rem;"></i>
                                                                <br>
                                                                Download
                                                            </a>
                                                        @else
                                                            Tidak ada file
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Dokument Akta Kelahiran</td>
                                                    <td>
                                                        @if ($p->akta_kelahiran)
                                                            <a href="{{ asset('storage/' . $p->akta_kelahiran) }}"
                                                                target="_blank" class="ms-3">
                                                                <i class="bi bi-file-earmark-pdf-fill text-danger"
                                                                    style="font-size: 2rem;"></i>
                                                                <br>
                                                                Download
                                                            </a>
                                                        @else
                                                            Tidak ada file
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Dokument Kartu Keluarga</td>
                                                    <td>
                                                        @if ($p->kartu_keluarga)
                                                            <a href="{{ asset('storage/' . $p->kartu_keluarga) }}"
                                                                target="_blank" class="ms-3">
                                                                <i class="bi bi-file-earmark-pdf-fill text-danger"
                                                                    style="font-size: 2rem;"></i>
                                                                <br>
                                                                Download
                                                            </a>
                                                        @else
                                                            Tidak ada file
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Dokument Ijazah</td>
                                                    <td>
                                                        @if ($p->ijazah)
                                                            <a href="{{ asset('storage/' . $p->ijazah) }}"
                                                                target="_blank" class="ms-3">
                                                                <i class="bi bi-file-earmark-pdf-fill text-danger"
                                                                    style="font-size: 2rem;"></i>
                                                                <br>
                                                                Download
                                                            </a>
                                                        @else
                                                            Tidak ada file
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Surat Perjanjian Pinjaman/Perjanjian Transfer/Kontrak Terakhir/
                                                        <br>
                                                        Pemutusan Kontrak Sepihak/Pemutusan Kontrak Bersama/Surat Keluar
                                                    </td>
                                                    <td>
                                                        @if ($p->surat_keterangan)
                                                            <a href="{{ asset('storage/' . $p->surat_keterangan) }}"
                                                                target="_blank" class="ms-3">
                                                                <i class="bi bi-file-earmark-pdf-fill text-danger"
                                                                    style="font-size: 2rem;"></i>
                                                                <br>
                                                                Download
                                                            </a>
                                                        @else
                                                            Tidak ada file
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Dokument Surat Perjanjian</td>
                                                    <td>
                                                        @if ($p->surat_keterangan)
                                                            <a href="{{ asset('storage/' . $p->surat_keterangan) }}"
                                                                target="_blank" class="ms-3">
                                                                <i class="bi bi-file-earmark-pdf-fill text-danger"
                                                                    style="font-size: 2rem;"></i>
                                                                <br>
                                                                Download
                                                            </a>
                                                        @else
                                                            Tidak ada file
                                                        @endif
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                            </div>

                            {{-- <div class="tab-pane fade" id="pills-experience" role="tabpanel">
                            <div class="text-center">

                                <div class="avatar-md mt-5 mb-4 mx-auto">
                                    <div class="avatar-title bg-light text-success display-4 rounded-circle">
                                        <i class="ri-checkbox-circle-fill"></i>
                                    </div>
                                </div>
                                <h5>Well Done !</h5>
                                <p class="text-muted">You have Successfully Signed Up</p>
                            </div>
                        </div> --}}
                            <!-- end tab pane -->
                        </div>
                        <!-- end tab content -->
                    </form>
                </div>
            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
    </div>
@endforeach
