<form class="tablelist-form" autocomplete="off" method="POST" id="edit-form-custom"
    enctype="multipart/form-data">
{{-- <form class="tablelist-form" autocomplete="off" action="{{ route('pemain.update') }}" method="POST"
    enctype="multipart/form-data"> --}}
    @csrf
    @method('PUT')

    <div class="modal-body">

        <!-- Step 1 -->
        <div id="edit-step-1" class="step-edit">


            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="nama_lengkap_edit" class="form-label">Nama Lengkap<sup><span
                                    class="text-danger">*</span></sup></label>
                        <input type="text" id="nama_lengkap_edit" name="nama_lengkap_edit" class="form-control required"
                            placeholder="Masukan Nama Lengkap" required />
                        <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="jenis_kelamin_edit" class="form-label">Jenis Kelamin<sup><span
                                    class="text-danger">*</span></sup></label>
                        <select name="jenis_kelamin_edit" id="jenis_kelamin_edit" data-choices id="choices-single-default"
                            class="form-select">
                            <option value="L">Laki-laki
                            </option>
                            <option value="P">Perempuan
                            </option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="kota_lahir_edit" class="form-label">Kota Lahir<sup><span
                                    class="text-danger">*</span></sup></label>
                        <input type="text" id="kota_lahir_edit" name="kota_lahir_edit" class="form-control required"
                            placeholder="Masukan Kota Lahir" required />
                        <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="negara_lahir_edit" class="form-label">Negara Lahir<sup><span
                                    class="text-danger">*</span></sup></label>
                        <input type="text" min="0" id="negara_lahir_edit" name="negara_lahir_edit"
                            class="form-control required" placeholder="Masukan Negara Lahir"
                            required />
                        <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="nama_punggung_edit" class="form-label">Nama Punggung<sup><span
                                    class="text-danger">*</span></sup></label>
                        <input type="text" id="nama_punggung_edit" name="nama_punggung_edit" class="form-control required"
                            placeholder="Masukan Nama Punggung" required />
                        <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="kaki_preferensi_edit" class="form-label">Kaki Preferensi<sup><span
                                    class="text-danger">*</span></sup></label>
                        <select name="kaki_preferensi_edit" id="kaki_preferensi_edit" data-choices id="choices-single-default"
                            class="form-select required">
                            <option value="R">Kanan</option>
                            <option value="L">Kiri</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="tanggal_lahir_edit" class="form-label">Tanggal Lahir<sup><span
                                    class="text-danger">*</span></sup></label>
                        <input type="date" min="0" id="tanggal_lahir_edit" name="tanggal_lahir_edit"
                            class="form-control required" placeholder="Masukan media officer"
                             required />
                        <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="posisi_edit" class="form-label">Posisi</label>
                        <select name="posisi_edit" id="posisi_edit" data-choices id="choices-single-default"
                            class="form-select">
                            @foreach ($posisi as $ps)
                                <option value="{{ $ps->nama }}" {{ $ps->posisi == $ps->nama ? 'selected' : '' }}>
                                    {{ $ps->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="kebangsaan_edit" class="form-label">Kebangsaan<sup><span
                                    class="text-danger">*</span></sup></label>
                        <input type="text" min="0" id="kebangsaan_edit" name="kebangsaan_edit"
                            class="form-control required" placeholder="Masukan Kebangsaan"
                             required />
                        <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="no_punggung_edit" class="form-label">No Punggung<sup><span
                                    class="text-danger">*</span></sup></label>
                        <input type="number" id="no_punggung_edit" name="no_punggung_edit" class="form-control required"
                            placeholder="Masukan No Punggung"  required />
                        <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="tinggi_edit" class="form-label">Tinggi<sup><span
                                    class="text-danger">*</span></sup></label>
                        <input type="number" min="0" id="tinggi_edit" name="tinggi_edit"
                            class="form-control required" placeholder="Masukan Tinggi"
                            required />
                        <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="berat_edit" class="form-label">Berat<sup><span
                                    class="text-danger">*</span></sup></label>
                        <input type="number" min="0" id="berat_edit" name="berat_edit"
                            class="form-control required" placeholder="Masukan Berat"
                            required />
                        <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="age_groups_edit" class="form-label">Kategori Usia<sup><span
                                    class="text-danger">*</span></sup></label>
                        <select class="form-select" data-trigger name="age_groups_edit" readonly id="age_groups_edit" required>
                            <option value="" selected disabled>Kategori</option>
                            @foreach ($tabColumn as $key => $val)
                                <option value="{{ $key }}"> {{ $val->label }}</option>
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
                        <label for="no_hp_edit" class="form-label">No HP</label>
                        <input type="text" id="no_hp_edit" name="no_hp_edit" class="form-control"
                            placeholder="Masukan No HP +62" />
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="email_edit" class="form-label">Email</label>
                        <input type="text" id="email_edit" name="email_edit" class="form-control"
                            placeholder="Masukan Email" />
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="id_card_edit" class="form-label">Nomor ID Card</label>
                        <input type="text" id="id_card_edit" name="id_card_edit" class="form-control required"
                            placeholder="Masukan ID Card (nik/nisn)"/>
                        <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3 d-flex align-items-center">
                        <div>
                            <label for="foto_edit" class="form-label">Edit Foto</label>
                            <input type="file" accept=".jpg,.png,.jpeg" id="foto_edit" name="foto_edit"
                                class="form-control" placeholder="Masukan foto" />
                            <div class="invalid-feedback">Foto wajib diisi</div>
                        </div>
                        <div id="foto_file"></div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3 d-flex align-items-center">
                        <div>
                            <label for="file_id_card_edit" class="form-label">
                                Edit Id Card (ktp/nisn)<sup><span class="text-danger">.pdf</span></sup>
                            </label>
                            <input type="file" accept=".jpg,.png,.jpeg,.pdf" id="file_id_card_edit" name="file_id_card_edit"
                                class="form-control" />
                            <div class="invalid-feedback">File ini wajib diisi.</div>
                        </div>
                        <div id="id-card-file"></div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3 d-flex align-items-center">
                        <div>
                            <label for="akta_kelahiran_edit" class="form-label">
                                Edit Akta Kelahiran<sup><span class="text-danger">.pdf</span></sup>
                            </label>
                            <input type="file" accept=".jpg,.png,.jpeg,.pdf" id="akta_kelahiran_edit" name="akta_kelahiran_edit"
                                class="form-control" />
                            <div class="invalid-feedback">File ini wajib diisi.</div>
                        </div>
                        <div id="akta_kelahiran_file"></div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3 d-flex align-items-center">
                        <div>
                            <label for="kartu_keluarga_edit" class="form-label">Kartu Keluarga<sup><span
                                        class="text-danger">* .pdf</span></sup></label>
                            <input type="file" id="kartu_keluarga_edit" accept=".jpg,.png,.jpeg,.pdf" name="kartu_keluarga_edit"
                                class="form-control" />
                            <div class="invalid-feedback">File ini wajib diisi.</div>
                        </div>
                        <div id="kartu_keluarga_file"></div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3 d-flex align-items-center">
                        <div>
                            <label for="ijazah_edit" class="form-label">Ijazah<sup><span class="text-danger">*
                                        .pdf</span></sup></label>
                            <input type="file" accept=".jpg,.png,.jpeg,.pdf" id="ijazah_edit" name="ijazah_edit"
                                class="form-control" />
                            <div class="invalid-feedback">File ini wajib diisi.</div>
                        </div>
                        <div id="ijazah_file"></div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3 d-flex align-items-center">
                        <div>
                            <label for="surat_keterangan_edit" class="form-label">Surat Perjanjian Pinjaman/Perjanjian
                                Transfer/
                                <br>
                                Kontrak Terakhir/Pemutusan Kontrak Sepihak/
                                <br>
                                Pemutusan Kontrak Bersama/Surat Keluar</label>
                            <input type="file" id="surat_keterangan_edit" accept=".jpg,.png,.jpeg,.pdf" name="surat_keterangan_edit"
                                class="form-control" />
                        </div>
                        <div id="surat_keterangan_file"></div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3 d-flex align-items-center">
                        <div>
                            <br><br>
                            <label for="perjanjian_amatir_edit" class="form-label">Perjanjian Amatir</label>
                            <input type="file" accept=".jpg,.png,.jpeg,.pdf" id="perjanjian_amatir_edit" name="perjanjian_amatir_edit"
                                class="form-control" />
                        </div>
                        <div id="perjanjian_amatir_file"></div>
                    </div>
                </div>
            </div>


        </div>
    </div>

    <div class="modal-footer">
        <div class="hstack gap-2 justify-content-end">
            <button type="button" class="btn btn-light" data-bs-dismiss="modal" id="close-modal">Close</button>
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
