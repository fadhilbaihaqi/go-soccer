<div class="modal fade" id="showModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-light p-3">
                <h5 class="modal-title" id="exampleModalLabel">Tambah Pemain</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                    id="close-modal"></button>
            </div>
            <form class="tablelist-form" autocomplete="off" action="{{ route('pemain.store') }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <div class="modal-body">

                    <!-- Step 1 -->
                    <div id="add-step-1" class="step-add">

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nama_lengkap" class="form-label">Nama Lengkap<sup><span
                                                class="text-danger">*</span></sup></label>
                                    <input type="text" id="nama_lengkap" name="nama_lengkap"
                                        class="form-control required" placeholder="Masukan Nama Lengkap" required />
                                    <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="jenis_kelamin" class="form-label">Jenis Kelamin<sup><span
                                                class="text-danger">*</span></sup></label>
                                    <select name="jenis_kelamin" id="jenis_kelamin" class="form-select required"
                                        required>
                                        <option value="L">Laki-laki</option>
                                        <option value="P">Perempuan</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="kota_lahir" class="form-label">Kota Lahir<sup><span
                                                class="text-danger">*</span></sup></label>
                                    <input type="text" id="kota_lahir" name="kota_lahir"
                                        class="form-control required" placeholder="Masukan Kota Lahir" required />
                                    <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="negara_lahir" class="form-label">Negara Lahir<sup><span
                                                class="text-danger">*</span></sup></label>
                                    <input type="text" min="0" id="negara_lahir" name="negara_lahir"
                                        class="form-control required" placeholder="Masukan Negara Lahir" required />
                                    <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nama_punggung" class="form-label">Nama Punggung<sup><span
                                                class="text-danger">*</span></sup></label>
                                    <input type="text" id="nama_punggung" name="nama_punggung"
                                        class="form-control required" placeholder="Masukan Nama Punggung" required />
                                    <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="kaki_preferensi" class="form-label">Kaki Preferensi<sup><span
                                                class="text-danger">*</span></sup></label>
                                    <select name="kaki_preferensi" id="kaki_preferensi" class="form-select required"
                                        required>
                                        <option value="R">Kanan</option>
                                        <option value="L">Kiri</option>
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
                                        class="form-control required" placeholder="Masukan media officer" required />
                                    <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="posisi" class="form-label">Posisi<sup><span
                                                class="text-danger">*</span></sup></label></label>
                                    <select name="posisi" id="posisi" data-choices id="choices-single-default"
                                        class="form-select required" required>
                                        @foreach ($posisi as $ps)
                                            <option value="{{ $ps->nama }}">{{ $ps->nama }}</option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="kebangsaan" class="form-label">Kebangsaan<sup><span
                                                class="text-danger">*</span></sup></label>
                                    <input type="text" min="0" id="kebangsaan" name="kebangsaan"
                                        class="form-control required" placeholder="Masukan Kebangsaan" required />
                                    <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="no_punggung" class="form-label">No Punggung<sup><span
                                                class="text-danger">*</span></sup></label>
                                    <input type="number" id="no_punggung" name="no_punggung"
                                        class="form-control required" placeholder="Masukan No Punggung" required />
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
                                        class="form-control required" placeholder="Masukan Tinggi" required />
                                    <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="berat" class="form-label">Berat<sup><span
                                                class="text-danger">*</span></sup></label>
                                    <input type="number" min="0" id="berat" name="berat"
                                        class="form-control required" placeholder="Masukan Berat" required />
                                    <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="age_groups" class="form-label">Kategori Usia<sup><span class="text-danger">*</span></sup></label>
                                    <select class="form-select" data-trigger name="age_groups" readonly
                                        id="age_groups" required>
                                        <option value="" selected disabled>Kategori</option>
                                        <option value="senior">Senior</option>
                                        <option value="u23">U-23</option>
                                        <option value="u21">U-21</option>
                                        <option value="u18">U-18</option>
                                        <option value="u16">U-16</option>
                                        <option value="u14">U-14</option>
                                        <option value="u12">U-12</option>
                                        <option value="u10">U-10</option>
                                        <option value="u8">U-8</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                    </div>


                    <!-- FORM KEDUA -->
                    <div id="add-step-2" class="step-add" style="display:none;">

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="no_hp" class="form-label">No HP</label>
                                    <input type="text" id="no_hp" name="no_hp" class="form-control"
                                        placeholder="Masukan No HP +62" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="text" id="email" name="email" class="form-control"
                                        placeholder="Masukan Email" />
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="id_card" class="form-label">Nomor ID Card<sup><span
                                                class="text-danger">*</span></sup></label>
                                    <input type="text" id="id_card" name="id_card"
                                        class="form-control required" placeholder="Masukan ID Card (nik/nisn)"
                                        required />
                                    <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="foto" class="form-label">Foto<sup><span
                                                class="text-danger">*</span></sup></label>
                                    <input type="file" accept=".jpg,.png,.jpeg" id="foto" name="foto"
                                        class="form-control required" placeholder="Masukan foto" required />
                                    <div class="invalid-feedback">Foto wajib diisi</div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="file_id_card" class="form-label">Id Card (ktp/nisn)<sup><span
                                                class="text-danger">* .pdf</span></sup></label>
                                    <input type="file" id="file_id_card" accept=".jpg,.png,.jpeg,.pdf" name="file_id_card"
                                        class="form-control required" required />
                                    <div class="invalid-feedback">File ini wajib diisi.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="akta_kelahiran" class="form-label">Akta Kelahiran<sup><span
                                                class="text-danger">* .pdf</span></sup></label>
                                    <input type="file" accept=".jpg,.png,.jpeg,.pdf" id="akta_kelahiran" name="akta_kelahiran"
                                        class="form-control required" required />
                                    <div class="invalid-feedback">File ini wajib diisi.</div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="kartu_keluarga" class="form-label">Kartu Keluarga<sup><span
                                                class="text-danger">* .pdf</span></sup></label>
                                    <input type="file" id="kartu_keluarga" accept=".jpg,.png,.jpeg,.pdf" name="kartu_keluarga"
                                        class="form-control required" required />
                                    <div class="invalid-feedback">File ini wajib diisi.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="ijazah" class="form-label">Ijazah<sup><span class="text-danger">*
                                                .pdf</span></sup></label>
                                    <input type="file" accept=".jpg,.png,.jpeg,.pdf" id="ijazah" name="ijazah"
                                        class="form-control required" required />
                                    <div class="invalid-feedback">File ini wajib diisi.</div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="surat_keterangan" class="form-label">Surat Perjanjian
                                        Pinjaman/Perjanjian
                                        Transfer/
                                        <br>
                                        Kontrak Terakhir/Pemutusan Kontrak Sepihak/
                                        <br>
                                        Pemutusan Kontrak Bersama/SuratKeluar</label>
                                    <input type="file" id="surat_keterangan" accept=".jpg,.png,.jpeg,.pdf"
                                        name="surat_keterangan" class="form-control" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <br><br>
                                    <label for="perjanjian_amatir" class="form-label">Perjanjian Amatir</label>
                                    <input type="file" accept=".jpg,.png,.jpeg,.pdf" id="perjanjian_amatir"
                                        name="perjanjian_amatir" class="form-control" />
                                </div>
                            </div>
                        </div>

                    </div>

                </div>

                <div class="modal-footer">
                    <div class="hstack gap-2 justify-content-end">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-secondary" id="add-prev-step"
                            style="display:none;">Kembali</button>
                        <button type="button" class="btn btn-primary" id="add-next-step">Selanjutnya</button>
                        <button type="submit" class="btn btn-success" id="add-submit-btn"
                            style="display:none;">Simpan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
