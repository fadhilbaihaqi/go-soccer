<form class="tablelist-form" autocomplete="off" action="{{ route('pemain.update', $p->id) }}" method="POST"
    enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="modal-body">

        <!-- Step 1 -->
        <div id="edit-step-1" class="step-edit">


            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="nama_lengkap" class="form-label">Nama Lengkap<sup><span
                                    class="text-danger">*</span></sup></label>
                        <input type="text" id="nama_lengkap" name="nama_lengkap" class="form-control required"
                            placeholder="Masukan Nama Lengkap" value="{{ $p->nama_lengkap }}" required />
                        <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="jenis_kelamin" class="form-label">Jenis Kelamin<sup><span
                                    class="text-danger">*</span></sup></label>
                        <select name="jenis_kelamin" id="jenis_kelamin" data-choices id="choices-single-default"
                            class="form-select">
                            <option value="L" {{ $p->jenis_kelamin == 'L' ? 'selected' : '' }}>Laki-laki
                            </option>
                            <option value="P" {{ $p->jenis_kelamin == 'P' ? 'selected' : '' }}>Perempuan
                            </option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="kota_lahir" class="form-label">Kota Lahir<sup><span
                                    class="text-danger">*</span></sup></label>
                        <input type="text" id="kota_lahir" name="kota_lahir" class="form-control required"
                            placeholder="Masukan Kota Lahir" value="{{ $p->kota_lahir }}" required />
                        <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="negara_lahir" class="form-label">Negara Lahir<sup><span
                                    class="text-danger">*</span></sup></label>
                        <input type="text" min="0" id="negara_lahir" name="negara_lahir"
                            class="form-control required" placeholder="Masukan Negara Lahir"
                            value="{{ $p->negara_lahir }}" required />
                        <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="nama_punggung" class="form-label">Nama Punggung<sup><span
                                    class="text-danger">*</span></sup></label>
                        <input type="text" id="nama_punggung" name="nama_punggung" class="form-control required"
                            placeholder="Masukan Nama Punggung" value="{{ $p->nama_punggung }}" required />
                        <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="kaki_preferensi" class="form-label">Kaki Preferensi<sup><span
                                    class="text-danger">*</span></sup></label>
                        <select name="kaki_preferensi" id="kaki_preferensi" data-choices id="choices-single-default"
                            class="form-select required">
                            <option value="R" {{ $p->kaki_preferensi == 'R' ? 'selected' : '' }}>Kanan</option>
                            <option value="L" {{ $p->kaki_preferensi == 'L' ? 'selected' : '' }}>Kiri</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="tanggal_lahir" class="form-label">Tanggal Lahir<sup><span
                                    class="text-danger">*</span></sup></label>
                        <input type="date" min="0" id="tanggal_lahir" name="tanggal_lahir"
                            class="form-control required" placeholder="Masukan media officer"
                            value="{{ $p->tanggal_lahir }}" required />
                        <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="posisi" class="form-label">Posisi</label>
                        <select name="posisi" id="posisi" data-choices id="choices-single-default"
                            class="form-select">
                            @foreach ($posisi as $ps)
                                <option value="{{ $ps->nama }}" {{ $p->posisi == $ps->nama ? 'selected' : '' }}>
                                    {{ $ps->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="kebangsaan" class="form-label">Kebangsaan<sup><span
                                    class="text-danger">*</span></sup></label>
                        <input type="text" min="0" id="kebangsaan" name="kebangsaan"
                            class="form-control required" placeholder="Masukan Kebangsaan"
                            value="{{ $p->kebangsaan }}" required />
                        <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="no_punggung" class="form-label">No Punggung<sup><span
                                    class="text-danger">*</span></sup></label>
                        <input type="number" id="no_punggung" name="no_punggung" class="form-control required"
                            placeholder="Masukan No Punggung" value="{{ $p->no_punggung }}" required />
                        <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="tinggi" class="form-label">Tinggi<sup><span
                                    class="text-danger">*</span></sup></label>
                        <input type="number" min="0" id="tinggi" name="tinggi"
                            class="form-control required" placeholder="Masukan Tinggi" value="{{ $p->tinggi }}"
                            required />
                        <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="berat" class="form-label">Berat<sup><span
                                    class="text-danger">*</span></sup></label>
                        <input type="number" min="0" id="berat" name="berat"
                            class="form-control required" placeholder="Masukan Berat" value="{{ $p->berat }}"
                            required />
                        <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="age_groups" class="form-label">Kategori Usia<sup><span
                                    class="text-danger">*</span></sup></label>
                        <select class="form-select" data-trigger name="age_groups" readonly id="age_groups" required>
                            <option value="" selected disabled>Kategori</option>
                            @foreach ($tabColumn as $key => $val)
                                <option value="{{ $key }}" {{ $p->age_groups == $key ? 'selected' : '' }}> {{ $val->label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

        </div>

        <!-- Step 2 -->
        <div id="edit-step-2" class="step-edit" style="display:none;">


            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="no_hp" class="form-label">No HP</label>
                        <input type="text" id="no_hp" name="no_hp" class="form-control"
                            placeholder="Masukan No HP +62" value="{{ $p->no_hp }}" />
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="text" id="email" name="email" class="form-control"
                            placeholder="Masukan Email" value="{{ $p->email }}" />
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="id_card" class="form-label">Nomor ID Card</label>
                        <input type="text" id="id_card" name="id_card" class="form-control required"
                            placeholder="Masukan ID Card (nik/nisn)" value="{{ $p->id_card }}" />
                        <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3 d-flex align-items-center">
                        <div>
                            <label for="foto" class="form-label">Edit Foto</label>
                            <input type="file" accept=".jpg,.png,.jpeg" id="foto" name="foto"
                                class="form-control" placeholder="Masukan foto" />
                            <div class="invalid-feedback">Foto wajib diisi</div>
                        </div>
                        <img src="{{ asset('storage/' . $p->foto) }}" alt="Foto" class="img-fluid me-3"
                            style="width: 50px; height: 50px; object-fit: cover; margin-left: 20px;">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3 d-flex align-items-center">
                        <div>
                            <label for="file_id_card" class="form-label">
                                Edit Id Card (ktp/nisn)<sup><span class="text-danger">.pdf</span></sup>
                            </label>
                            <input type="file" accept=".pdf" id="file_id_card" name="file_id_card"
                                class="form-control" />
                            <div class="invalid-feedback">File ini wajib diisi.</div>
                        </div>
                        @if ($p->file_id_card)
                            <a href="{{ asset('storage/' . $p->file_id_card) }}" target="_blank" class="ms-3">
                                <i class="bi bi-file-earmark-pdf-fill text-danger" style="font-size: 2rem;"></i>
                                <br>
                                View
                            </a>
                        @endif
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3 d-flex align-items-center">
                        <div>
                            <label for="akta_kelahiran" class="form-label">
                                Edit Akta Kelahiran<sup><span class="text-danger">.pdf</span></sup>
                            </label>
                            <input type="file" accept=".pdf" id="akta_kelahiran" name="akta_kelahiran"
                                class="form-control" />
                            <div class="invalid-feedback">File ini wajib diisi.</div>
                        </div>
                        @if ($p->akta_kelahiran)
                            <a href="{{ asset('storage/' . $p->akta_kelahiran) }}" target="_blank" class="ms-3">
                                <i class="bi bi-file-earmark-pdf-fill text-danger" style="font-size: 2rem;"></i>
                                <br>
                                View
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3 d-flex align-items-center">
                        <div>
                            <label for="kartu_keluarga" class="form-label">Kartu Keluarga<sup><span
                                        class="text-danger">* .pdf</span></sup></label>
                            <input type="file" id="kartu_keluarga" accept=".pdf" name="kartu_keluarga"
                                class="form-control" />
                            <div class="invalid-feedback">File ini wajib diisi.</div>
                        </div>
                        @if ($p->kartu_keluarga)
                            <a href="{{ asset('storage/' . $p->kartu_keluarga) }}" target="_blank" class="ms-3">
                                <i class="bi bi-file-earmark-pdf-fill text-danger" style="font-size: 2rem;"></i>
                                <br>
                                View
                            </a>
                        @endif
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3 d-flex align-items-center">
                        <div>
                            <label for="ijazah" class="form-label">Ijazah<sup><span class="text-danger">*
                                        .pdf</span></sup></label>
                            <input type="file" accept=".pdf" id="ijazah" name="ijazah"
                                class="form-control" />
                            <div class="invalid-feedback">File ini wajib diisi.</div>
                        </div>
                        @if ($p->ijazah)
                            <a href="{{ asset('storage/' . $p->ijazah) }}" target="_blank" class="ms-3">
                                <i class="bi bi-file-earmark-pdf-fill text-danger" style="font-size: 2rem;"></i>
                                <br>
                                View
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3 d-flex align-items-center">
                        <div>
                            <label for="surat_keterangan" class="form-label">Surat Perjanjian Pinjaman/Perjanjian
                                Transfer/
                                <br>
                                Kontrak Terakhir/Pemutusan Kontrak Sepihak/
                                <br>
                                Pemutusan Kontrak Bersama/Surat Keluar</label>
                            <input type="file" id="surat_keterangan" accept=".pdf" name="surat_keterangan"
                                class="form-control" />
                        </div>
                        @if ($p->surat_keterangan)
                            <a href="{{ asset('storage/' . $p->surat_keterangan) }}" target="_blank" class="ms-3">
                                <i class="bi bi-file-earmark-pdf-fill text-danger" style="font-size: 2rem;"></i>
                                <br>
                                View
                            </a>
                        @endif
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3 d-flex align-items-center">
                        <div>
                            <br><br>
                            <label for="perjanjian_amatir" class="form-label">Perjanjian Amatir</label>
                            <input type="file" accept=".pdf" id="perjanjian_amatir" name="perjanjian_amatir"
                                class="form-control" />
                        </div>
                        @if ($p->perjanjian_amatir)
                            <a href="{{ asset('storage/' . $p->perjanjian_amatir) }}" target="_blank"
                                class="ms-3">
                                <i class="bi bi-file-earmark-pdf-fill text-danger" style="font-size: 2rem;"></i>
                                <br>
                                View
                            </a>
                        @endif
                    </div>
                </div>
            </div>


        </div>
    </div>

    <div class="modal-footer">
        <div class="hstack gap-2 justify-content-end">
            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
            <button type="button" class="btn btn-secondary" id="edit-prev-step"
                style="display:none;">Kembali</button>
            <button type="button" class="btn btn-primary" id="edit-next-step">Selanjutnya</button>
            <button type="submit" class="btn btn-success" id="edit-submit-btn"
                style="display:none;">Simpan</button>
        </div>
    </div>
</form>


@push('scripts')
    <script src="{{ asset('js/jquery-3.3.1.min.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const nextStepButton = document.getElementById('edit-next-step');
            const prevStepButton = document.getElementById('edit-prev-step');
            const submitButton = document.getElementById('edit-submit-btn');
            const steps = document.querySelectorAll('.step-edit');
            let currentStep = 0;

            function validateStep(step) {
                let isValid = true;
                const requiredFields = steps[step].querySelectorAll('.required');

                requiredFields.forEach(function(field) {
                    if (!field.value) {
                        isValid = false;
                        field.classList.add('is-invalid');
                    } else {
                        field.classList.remove('is-invalid');
                    }
                });

                return isValid;
            }

            nextStepButton.addEventListener('click', function() {
                if (validateStep(currentStep)) {
                    if (currentStep < steps.length - 1) {
                        steps[currentStep].style.display = 'none';
                        currentStep++;
                        steps[currentStep].style.display = 'block';
                        prevStepButton.style.display = 'inline-block';
                    }
                    if (currentStep === steps.length - 1) {
                        nextStepButton.style.display = 'none';
                        submitButton.style.display = 'inline-block';
                    }
                }
            });

            prevStepButton.addEventListener('click', function() {
                if (currentStep > 0) {
                    steps[currentStep].style.display = 'none';
                    currentStep--;
                    steps[currentStep].style.display = 'block';
                    nextStepButton.style.display = 'inline-block';
                    submitButton.style.display = 'none';
                }
                if (currentStep === 0) {
                    prevStepButton.style.display = 'none';
                }
            });

            submitButton.addEventListener('click', function(event) {
                if (!validateStep(currentStep)) {
                    event.preventDefault();
                }
            });
        });
    </script>
    
@endpush
