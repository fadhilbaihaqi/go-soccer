@foreach ($turnamen as $t)
    <div class="modal fade" id="showModal{{ $t->id }}" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-light p-3">
                    <h5 class="modal-title" id="exampleModalLabel">Edit Turnamen</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        id="close-modal"></button>
                </div>
                <form class="tablelist-form" autocomplete="off"
                    action="{{ route('turnamen.update', ['id' => $t->id]) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="jenis_turnamen_id_edit" class="form-label">Jenis Turnamen</label>
                                    <select class="form-control" data-trigger name="jenis_turnamen_id"
                                        id="jenis_turnamen_id_edit" required>
                                        <option value="" disabled>-Pilih-</option>
                                        @foreach ($jenisTurnamen as $jt)
                                            <option value="{{ $jt->id }}"
                                                {{ $t->jenis_turnamen_id == $jt->id ? 'selected' : '' }}>
                                                {{ $jt->nama_jenis_turnamen }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nama_turnamen" class="form-label">Nama Turnamen</label>
                                    <input type="text" id="nama_turnamen" name="nama_turnamen" class="form-control"
                                        placeholder="Enter Name" value="{{ $t->nama_turnamen }}" required />
                                    <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tanggal_mulai" class="form-label">Tanggal Mulai</label>
                                    <input type="date" id="tanggal_mulai" name="tanggal_mulai" class="form-control"
                                        placeholder="Select Date"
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
                                        value="{{ $t->biaya }}" class="form-control" placeholder="Biaya Pendaftaran"
                                        required />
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
                                        value="{{ $t->contact_1 }}" class="form-control" placeholder="Contact"
                                        required />
                                    <div class="invalid-feedback">Contact 1 Wajib diisi</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="contact_2" class="form-label">Contact 2 <span class="text-muted">(Optional)</span></label>
                                    <input type="text" min="0" id="contact_2" name="contact_2"
                                        value="{{ $t->contact_2 }}" class="form-control" placeholder="Contact" />
                                    <div class="invalid-feedback">Contact 2 Wajib diisi</div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="jumlah_tim" class="form-label">Total Tim</label>
                                    <input type="number" min="2" max="32" id="jumlah_tim"
                                        value="{{ $t->jumlah_tim }}" name="jumlah_tim" class="form-control"
                                        placeholder="Total Tim" required />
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
                                    <label for="tipe_pembayaran" class="form-label">Tipe Pembayaran <sup><span
                                                class="text-danger">*</span></sup></label>
                                    <select class="form-select" data-trigger name="tipe_pembayaran" readonly id="tipe_pembayaran" required>
                                        {{-- <option value="" selected disabled>-Pilih-</option> --}}
                                        <option value="astrapay" {{ $t->tipe_pembayaran == 'astrapay' ? 'selected' : '' }}>Astrapay</option>
                                        <option value="manual" {{ $t->tipe_pembayaran == 'manual' ? 'selected' : '' }}>Manual</option>
                                        {{-- <option value="OTOMATIS">Otomatis - pembayaran akan dicek otomatis via astrapay</option> --}}
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="age_groups" class="form-label">Kategori Usia<sup><span class="text-danger">*</span></sup></label>
                                    <select class="form-select" data-trigger name="age_groups" readonly id="age_groups" required>
                                        @php
                                        $ageGroups = ['senior', 'u23', 'u21', 'u18', 'u16', 'u14', 'u12', 'u10', 'u8'];
                                        @endphp
                                        <option value="" selected disabled>Kategori</option>
                                            @foreach ($ageGroups as $group)
                                                <option value="{{ $group }}" {{ $t->age_groups == $group ? 'selected' : '' }}>
                                                    {{ ucfirst($group) }}
                                                </option>
                                            @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="no_rekening" class="form-label">Nomor Rekening Penerima</label>
                                    <input type="text" id="no_rekening" name="no_rekening" class="form-control"
                                        placeholder="Nomor Rekening" value="{{ $t->no_rekening }}" />
                                    <div class="invalid-feedback">Nomor Rekening wajib diisi</div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="atas_nama" class="form-label">Nama Pemilik Rekening</label>
                                    <input type="text" id="atas_nama" name="atas_nama" class="form-control"
                                        placeholder="Nama Pemilik Rekening" value="{{ $t->atas_nama }}" />
                                    <div class="invalid-feedback">Nama Pemilik Rekening wajib diisi</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="qris" class="form-label">Edit foto QRIS <span class="text-muted">(Optional)</span></label>
                                    <input type="file" accept=".jpg,.png,.jpeg" id="qris_foto" name="qris_foto"
                                        class="form-control" />
                                </div>
                            </div>
                        </div>
                        <div id="target-checkbox-edit">
                            <div class="mb-3">
                                <div class="form-check form-check-inline mb-2">
                                    <input class="form-check-input" type="checkbox" id="formCheck1"
                                        name="is_round32" {{ $t->is_round32 == 1 ? 'checked' : '' }}>
                                    <label class="form-check-label">
                                        32 Besar
                                    </label>
                                </div>
                                <div class="form-check form-check-inline mb-2">
                                    <input class="form-check-input" type="checkbox" id="formCheck2"
                                        name="is_round16" {{ $t->is_round16 == 1 ? 'checked' : '' }}>
                                    <label class="form-check-label">
                                        16 Besar
                                    </label>
                                </div>
                                <div class="form-check form-check-inline mb-2">
                                    <input class="form-check-input" type="checkbox" id="formCheck3" name="is_round8"
                                        {{ $t->is_round8 == 1 ? 'checked' : '' }}>
                                    <label class="form-check-label">
                                        8 Besar
                                    </label>
                                </div>
                                <div class="form-check form-check-inline mb-2">
                                    <input class="form-check-input" type="checkbox" id="formCheck4"
                                        name="semi_final" {{ $t->semi_final == 1 ? 'checked' : '' }} checked disabled>
                                    <label class="form-check-label">
                                        SEMI FINAL
                                    </label>
                                </div>
                                <div class="form-check form-check-inline mb-2">
                                    <input class="form-check-input" type="checkbox" id="formCheck5"
                                        name="bronze_match" {{ $t->bronze_match == 1 ? 'checked' : '' }}>
                                    <label class="form-check-label">
                                        BRONZE MATCH
                                    </label>
                                </div>
                                <div class="form-check form-check-inline mb-2">
                                    <input class="form-check-input" type="checkbox" id="formCheck6" name="final"
                                        {{ $t->final == 1 ? 'checked' : '' }} checked disabled>
                                    <label class="form-check-label">
                                        FINAL
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">Syarat Dan Panduan Pendaftaran <sup><span
                                class="text-danger">*</span></sup></label>
                            <textarea name="deskripsi" id="deskripsi" cols="30" rows="10" class="form-control">{{ $t->deskripsi }}</textarea>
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
                            <button type="submit" class="btn btn-success">Update</button>
                            <!-- <button type="button" class="btn btn-success" id="edit-btn">Update</button> -->
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const jenisTurnamen = document.getElementById('jenis_turnamen_id_edit');
        const checkboxContainer = document.getElementById('target-checkbox-edit');

        // cek jenis turnamen
        const liga = {{ $jenisTurnamen->where('nama_jenis_turnamen', 'Liga')->first()->id ?? 'null' }};
        const knockOut = {{ $jenisTurnamen->where('nama_jenis_turnamen', 'Knock Out')->first()->id ?? 'null' }};
        const ligaKnockOut = {{ $jenisTurnamen->where('nama_jenis_turnamen', 'Liga & Knock Out')->first()->id ?? 'null' }};
        
        // Event listener untuk perubahan dropdown
        jenisTurnamen.addEventListener('change', function () {
            if (jenisTurnamen.value == knockOut || jenisTurnamen.value == ligaKnockOut) {
                // Sembunyikan checkbox jika liga dipilih
                checkboxContainer.style.display = 'block';
            } else {
                // Tampilkan checkbox untuk pilihan lain
                checkboxContainer.style.display = 'none';
                console.log('test')
            }
        });

        if (jenisTurnamen.value == knockOut || jenisTurnamen.value == ligaKnockOut) {
            checkboxContainer.style.display = 'block';
        } else {
            checkboxContainer.style.display = 'none';
        }
    });
</script>
@endpush