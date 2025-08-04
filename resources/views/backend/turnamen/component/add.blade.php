<div class="modal fade" id="showModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-light p-3">
                <h5 class="modal-title" id="exampleModalLabel">Tambah Data</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                    id="close-modal"></button>
            </div>
            <form class="tablelist-form" autocomplete="off" action="{{ route('turnamen.store') }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="jenis_turnamen_id" class="form-label">Jenis Turnamen <sup><span
                                            class="text-danger">*</span></sup></label>
                                <select class="form-select" data-trigger name="jenis_turnamen_id" id="jenis_turnamen_id"
                                    required>
                                    <option value="" disabled>-Pilih-</option>
                                    @foreach ($jenisTurnamen as $jt)
                                        <option value="{{ $jt->id }}">
                                            {{ $jt->nama_jenis_turnamen }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nama_turnamen" class="form-label">Nama Turnamen <sup><span
                                            class="text-danger">*</span></sup></label>
                                <input type="text" id="nama_turnamen" name="nama_turnamen" class="form-control"
                                    placeholder="Enter Name" required />
                                <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="tanggal_mulai" class="form-label">Tanggal Mulai <sup><span
                                            class="text-danger">*</span></sup></label>
                                <input type="date" id="tanggal_mulai" name="tanggal_mulai" class="form-control"
                                    placeholder="Select Date" value="{{ date('Y-m-d') }}" required />
                                <div class="invalid-feedback">Tanggal Mulai wajib diisi</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="tanggal_selesai" class="form-label">Tanggal Selesai <sup><span
                                            class="text-danger">*</span></sup></label>
                                <input type="date" id="tanggal_selesai" name="tanggal_selesai" class="form-control"
                                    placeholder="Select Date" value="{{ date('Y-m-d') }}" required />
                                <div class="invalid-feedback">Tanggal Selesai wajib diisi</div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="biaya" class="form-label">Biaya Pendaftaran <sup><span
                                            class="text-danger">*</span></sup></label>
                                <input type="number" min="0" id="biaya" name="biaya" class="form-control"
                                    placeholder="Biaya Pendaftaran" required />
                                <div class="invalid-feedback">Biaya Pendaftaran wajib diisi</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="prize_pool" class="form-label">Total Hadiah <sup><span
                                            class="text-danger">*</span></sup></label>
                                <input type="number" min="0" id="prize_pool" name="prize_pool"
                                    class="form-control" placeholder="Total Hadiah" required />
                                <div class="invalid-feedback">Total Hadiah wajib diisi</div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="jumlah_tim" class="form-label">Total Tim <sup><span
                                            class="text-danger">*</span></sup></label>
                                <input type="number" min="2" max="32" id="jumlah_tim"
                                    name="jumlah_tim" class="form-control" placeholder="Total Tim" required />
                                <div class="invalid-feedback">Total hadiah wajib diisi</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="foto" class="form-label">Logo</label>
                                <input type="file" accept=".jpg,.png,.jpeg" id="foto" name="foto"
                                    class="form-control" />
                                <div class="invalid-feedback">Foto wajib diisi</div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="contact_1" class="form-label">Contact 1<sup><span
                                            class="text-danger">*</span></sup></label>
                                <input type="tel" min="0" id="contact_1" name="contact_1"
                                    class="form-control" placeholder="Contact" required />
                                <div class="invalid-feedback">Contact 1 Wajib diisi</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="contact_2" class="form-label">Contact 2 (Optional)</label>
                                <input type="tel" min="0" id="contact_2" name="contact_2"
                                    class="form-control" placeholder="Contact" />
                                <div class="invalid-feedback">Contact 2 Wajib diisi</div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="tipe_pembayaran" class="form-label">Tipe Pembayaran <sup><span
                                            class="text-danger">*</span></sup></label>
                                <select class="form-select" data-trigger name="tipe_pembayaran" readonly
                                    id="tipe_pembayaran" required>
                                    <option value="astrapay" selected>Astrapay</option>
                                    <option value="manual">Manual - Pendaftar akan diarahkan untuk upload bukti
                                        transfer</option>
                                    {{-- <option value="OTOMATIS">Otomatis - pembayaran akan dicek otomatis via astrapay</option> --}}
                                </select>
                            </div>
                        </div>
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
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="no_rekening" class="form-label">No. Rekening Penerima
                                    <sup><span class="text-danger">*</span></sup>
                                </label>
                                <input type="number" min="0" id="no_rekening" name="no_rekening"
                                    class="form-control" placeholder="No. Rekening Penerima" />
                                <div class="invalid-feedback">No Rekening Wajib diisi</div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="atas_nama" class="form-label">Nama Pemilik Rekening
                                    <sup><span class="text-danger">*</span></sup></label>
                                <input type="text" id="atas_nama" name="atas_nama" class="form-control"
                                    placeholder="A.n ..." />
                                <div class="invalid-feedback">Atas Nama</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="qris_foto" class="form-label">Qris Penerima <span class="text-muted">(Optional)</span></label>
                                <input type="file" accept=".jpg,.png,.jpeg" id="qris_foto" name="qris_foto"
                                    class="form-control" />
                                <div class="invalid-feedback">Qris wajib diisi</div>
                            </div>
                        </div>
                    </div>
                    <div id="target-checkbox">
                        <label for="qris_foto" class="form-label">Knock Out System</label>
                        <div class="mb-3">
                            <div class="form-check form-check-inline mb-2">
                                <input class="form-check-input" type="checkbox" id="formCheck1" name="is_round32">
                                <label class="form-check-label" for="formCheck1">
                                    32 Besar
                                </label>
                            </div>
                            <div class="form-check form-check-inline mb-2">
                                <input class="form-check-input" type="checkbox" id="formCheck2" name="is_round16">
                                <label class="form-check-label" for="formCheck2">
                                    16 Besar
                                </label>
                            </div>
                            <div class="form-check form-check-inline mb-2">
                                <input class="form-check-input" type="checkbox" id="formCheck3" name="is_round8">
                                <label class="form-check-label" for="formCheck3">
                                    8 Besar
                                </label>
                            </div>
                            <div class="form-check form-check-inline mb-2">
                                <input class="form-check-input" type="checkbox" id="formCheck4" name="semi_final"
                                    checked disabled>
                                <label class="form-check-label" for="formCheck4">
                                    SEMI FINAL
                                </label>
                            </div>
                            <div class="form-check form-check-inline mb-2">
                                <input class="form-check-input" type="checkbox" id="formCheck5" name="bronze_match">
                                <label class="form-check-label" for="formCheck5">
                                    BRONZE MATCH
                                </label>
                            </div>
                            <div class="form-check form-check-inline mb-2">
                                <input class="form-check-input" type="checkbox" id="formCheck6" name="final"
                                    checked disabled>
                                <label class="form-check-label" for="formCheck6">
                                    FINAL
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Syarat Dan Panduan Pendaftaran <sup><span
                                    class="text-danger">*</span></sup></label>
                        <textarea name="deskripsi" id="deskripsi" cols="30" rows="5" class="form-control" required></textarea>
                    </div>

                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="regulasi" class="form-label">File Regulasi <span class="text-muted">(Optional)</span></label>
                            <input type="file" accept=".pdf" id="regulasi" name="regulasi"
                                class="form-control" />
                            <div class="invalid-feedback">Regulasi wajib diisi</div>
                        </div>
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

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const jenisTurnamen = document.getElementById('jenis_turnamen_id');
        const checkboxContainer = document.getElementById('target-checkbox');

        // cek jenis turnamen
        const liga = {{ $jenisTurnamen->where('nama_jenis_turnamen', 'Liga')->first()->id ?? 'null' }};
        
        // Event listener untuk perubahan dropdown
        jenisTurnamen.addEventListener('change', function () {
            if (jenisTurnamen.value == liga) {
                // Sembunyikan checkbox jika liga dipilih
                checkboxContainer.style.display = 'none';
            } else {
                // Tampilkan checkbox untuk pilihan lain
                checkboxContainer.style.display = 'block';
            }
        });

        if (jenisTurnamen.value == liga) {
            checkboxContainer.style.display = 'none';
        }
    });
</script>
@endpush
