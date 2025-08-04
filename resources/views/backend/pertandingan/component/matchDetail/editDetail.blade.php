{{-- Modal Edit Detail --}}
<div class="modal fade" id="showModal" tabindex="-1" aria-labelledby="showModal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-light p-3">
                <h5 class="modal-title" id="exampleModalLabel">Update Data</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                    id="close-modal"></button>
            </div>
            <form class="tablelist-form" autocomplete="off"
                action="{{ route('pertandingan.update.detail', $pertandingan->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">

                    <div class="row">
                        <h4>Match Report</h4>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="stadion" class="form-label">Stadion <sup><span
                                                class="text-danger">*</span></sup></label>
                                    <input type="text" id="stadion" name="stadion" class="form-control"
                                        value="{{ $pertandingan->stadion }}" placeholder="Masukan nama stadion" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="penonton" class="form-label">Jumlah Penonton</label>
                                    <input type="number" id="penonton" name="penonton" class="form-control"
                                        value="{{ $pertandingan->matchDetail->penonton }}"
                                        placeholder="Masukan Penonton" />
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="wasit" class="form-label">Wasit <sup><span
                                                class="text-danger">*</span></sup></label>
                                    <input type="text" id="wasit" name="wasit" class="form-control"
                                        value="{{ $pertandingan->matchDetail->wasit }}"
                                        placeholder="Masukan Wasit" />
                                    <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="assisten_wasit_1" class="form-label">Assisten Wasit 1</label>
                                    <input type="text" id="assisten_wasit_1" name="assisten_wasit_1"
                                        value="{{ $pertandingan->matchDetail->assisten_wasit_1 }}"
                                        class="form-control" placeholder="Masukan Assisten Wasit 1" />
                                    <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="assisten_wasit_2" class="form-label">Assisten Wasit 2</label>
                                    <input type="text" id="assisten_wasit_2" name="assisten_wasit_2"
                                        value="{{ $pertandingan->matchDetail->assisten_wasit_2 }}"
                                        class="form-control" placeholder="Masukan Assisten Wasit 2" />
                                    <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="wasit_cadangan" class="form-label">Wasit Cadangan</label>
                                    <input type="text" id="wasit_cadangan" name="wasit_cadangan"
                                        value="{{ $pertandingan->matchDetail->wasit_cadangan }}" class="form-control"
                                        placeholder="Masukan Wasit Cadangan" />
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="jersey_home" class="form-label">Jersey Tuan Rumah <sup><span
                                                class="text-danger">*</span></sup></label>
                                    <input type="text" id="jersey_home" name="jersey_home"
                                        value="{{ $pertandingan->matchDetail->jersey_home }}" class="form-control"
                                        placeholder="Jersey Tuan Rumah" />
                                    <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="jersey_away" class="form-label">Jersey Tim Tamu <sup><span
                                                class="text-danger">*</span></sup></label>
                                    <input type="text" id="jersey_away" name="jersey_away"
                                        value="{{ $pertandingan->matchDetail->jersey_away }}" class="form-control"
                                        placeholder="Jersey Tim Tamu" />
                                    <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="penilai_wasit" class="form-label">Penilai Wasit</label>
                                    <input type="text" id="penilai_wasit" name="penilai_wasit"
                                        value="{{ $pertandingan->matchDetail->penilai_wasit }}" class="form-control"
                                        placeholder="Masukan Penilai Wasit" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="match_commisioner" class="form-label">Match Commisioner</label>
                                    <input type="text" id="match_commisioner" name="match_commisioner"
                                        value="{{ $pertandingan->matchDetail->match_commisioner }}"
                                        class="form-control" placeholder="Masukan Match Commisioner" />
                                    <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="general_coordinator" class="form-label">General Coordinator</label>
                                    <input type="text" id="general_coordinator" name="general_coordinator"
                                        value="{{ $pertandingan->matchDetail->general_coordinator }}"
                                        class="form-control" placeholder="Masukan General Coordinator" />
                                    <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="media_officer" class="form-label">Media Officer</label>
                                    <input type="text" id="media_officer" name="media_officer"
                                        value="{{ $pertandingan->matchDetail->media_officer }}" class="form-control"
                                        placeholder="Masukan Media Officer" />
                                    <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="first_half" class="form-label">Addtional Half Time</label>
                                    <input type="number" id="first_half" name="first_half"
                                        value="{{ $pertandingan->matchDetail->first_half }}" class="form-control"
                                        placeholder="Addtional Half Time" />
                                    <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="second_half" class="form-label">Addtional Full Time</label>
                                    <input type="number" id="second_half" name="second_half"
                                        value="{{ $pertandingan->matchDetail->second_half }}" class="form-control"
                                        placeholder="Addtional Full Time" />
                                    <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="suhu" class="form-label">Suhu</label>
                                    <input type="number" id="suhu" name="suhu" class="form-control"
                                        value="{{ $pertandingan->matchDetail->suhu }}" placeholder="Masukan Suhu" />
                                    <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="cuaca" class="form-label">Cuaca</label>
                                    <input type="text" id="cuaca" name="cuaca" class="form-control"
                                        value="{{ $pertandingan->matchDetail->cuaca }}"
                                        placeholder="Masukan Cuaca" />
                                    <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                </div>
                            </div>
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
{{-- End Modal Edit Detail --}}