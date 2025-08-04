<div class="modal fade" id="showModal{{ $p->id }}" tabindex="-1"
    aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-light p-3">
                <h5 class="modal-title" id="exampleModalLabel">Edit Data</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close" id="close-modal"></button>
            </div>
            <form class="tablelist-form" autocomplete="off"
                action="{{ route('pertandingan.update', $p->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="tanggal" class="form-label">Tanggal</label>
                                <input type="date" id="tanggal" name="tanggal"
                                    class="form-control" placeholder="Select Date"
                                    value="{{ old($p->tanggal, date('Y-m-d')) }}"
                                    required />
                                <div class="invalid-feedback">Tanggal Mulai wajib diisi
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="waktu" class="form-label">Waktu</label>
                                <input type="time" id="waktu" name="waktu"
                                    class="form-control" placeholder="Select Date"
                                    value="{{ old($p->waktu, date('H:i')) }}" required />
                                <div class="invalid-feedback">Waktu wajib diisi</div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="stadion" class="form-label">Stadion</label>
                                <input type="text" id="stadion" name="stadion"
                                    value="{{ $p->stadion }}" class="form-control"
                                    placeholder="Stadion Pertandingan" required />
                                <div class="invalid-feedback">Stadion wajib diisi</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="round" class="form-label">Round</label>
                                <select name="round" id="round" class="form-select" required>
                                    @if ($turnamen->jenis_turnamen_id == 1 || $turnamen->jenis_turnamen_id != 2)
                                        <option value="GRUP" {{ $turnamen->round == 'GRUP' ?? 'checked'}} >GRUP</option>
                                    @endif
                                    @if ($turnamen->jenis_turnamen_id == 2 || ($turnamen->jenis_turnamen_id != 1 && $turnamen->is_round32 == 1))
                                        <option value="ROUND32" {{ $turnamen->round == 'ROUND32' ?? 'checked'}} >ROUND 32</option>
                                    @endif
                                    @if ($turnamen->jenis_turnamen_id == 2 || ($turnamen->jenis_turnamen_id != 1 && $turnamen->is_round16 == 1))
                                        <option value="ROUND16" {{ $turnamen->round == 'ROUND16' ?? 'checked'}}>ROUND 16</option>
                                    @endif
                                    @if ($turnamen->jenis_turnamen_id == 2 || ($turnamen->jenis_turnamen_id != 1 && $turnamen->is_round8 == 1))
                                        <option value="ROUND8" {{ $turnamen->round == 'ROUND8' ?? 'checked'}}>QUARTER FINAL</option>
                                    @endif
                                    @if ($turnamen->jenis_turnamen_id == 2 || ($turnamen->jenis_turnamen_id != 1 && $turnamen->semi_final == 1))
                                        <option value="SEMI-FINAL" {{ $turnamen->round == 'SEMI_FINAL' ?? 'checked'}}>SEMI FINAL</option>
                                    @endif
                                    @if ($turnamen->jenis_turnamen_id == 2 || ($turnamen->jenis_turnamen_id != 1 && $turnamen->bronze_match == 1))
                                        <option value="BRONZE-MATCH" {{ $turnamen->round == 'BRONZE-MATCH' ?? 'checked'}}>BRONZE MATCH</option>
                                    @endif
                                    @if ($turnamen->jenis_turnamen_id == 2 || ($turnamen->jenis_turnamen_id != 1 && $turnamen->final == 1))
                                        <option value="FINAL" {{ $turnamen->round == 'FINAL' ?? 'checked'}}>FINAL</option>
                                    @endif
                                </select>
                                <div class="invalid-feedback">Round wajib diisi</div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="tim_tuan_rumah_id" class="form-label">Tuan
                                    Rumah</label>
                                <select name="tim_tuan_rumah_id" id="tim_tuan_rumah_id"
                                    class="form-control" required>
                                    <option value="" selected disabled>-Pilih Tim-
                                    </option>
                                    @foreach ($turnamen->pendaftar as $t)
                                        <option value="{{ $t->tim->id }}"
                                            {{ $t->tim->id == $p->tim_tuan_rumah_id ? 'selected' : '' }}>
                                            {{ $t->tim->nama_tim }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="tim_tamu_id" class="form-label">Tim
                                    Tamu</label>
                                <select name="tim_tamu_id" id="tim_tamu_id"
                                    class="form-control" required>
                                    <option value="" selected disabled>-Pilih Tim-
                                    </option>
                                    @foreach ($turnamen->pendaftar as $t)
                                        <option value="{{ $t->tim->id }}"
                                            {{ $t->tim->id == $p->tim_tuan_rumah_id ? 'selected' : '' }}>
                                            {{ $t->tim->nama_tim }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <h4>Official</h4>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="wasit" class="form-label">Wasit</label>
                                <input type="text" id="wasit" name="wasit"
                                    value="{{ $p->matchDetail->wasit }}"
                                    class="form-control" placeholder="Masukan Wasit" />
                                <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="assisten_wasit_1" class="form-label">Assisten
                                    Wasit 1</label>
                                <input type="text" id="assisten_wasit_1"
                                    value="{{ $p->matchDetail->assisten_wasit_1 }}"
                                    name="assisten_wasit_1" class="form-control"
                                    placeholder="Masukan Assisten Wasit 1" />
                                <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="assisten_wasit_2" class="form-label">Assisten
                                    Wasit 2</label>
                                <input type="text" id="assisten_wasit_2"
                                    value="{{ $p->matchDetail->assisten_wasit_2 }}"
                                    name="assisten_wasit_2" class="form-control"
                                    placeholder="Masukan Assisten Wasit 2" />
                                <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="wasit_cadangan" class="form-label">Wasit
                                    Cadangan</label>
                                <input type="text" id="wasit_cadangan"
                                    value="{{ $p->matchDetail->wasit_cadangan }}"
                                    name="wasit_cadangan" class="form-control"
                                    placeholder="Masukan Wasit Cadangan" />
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="penilai_wasit" class="form-label">Penilai
                                    Wasit</label>
                                <input type="text" id="penilai_wasit"
                                    value="{{ $p->matchDetail->penilai_wasit }}"
                                    name="penilai_wasit" class="form-control"
                                    placeholder="Masukan Penilai Wasit" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="match_commisioner" class="form-label">Match
                                    Commisioner</label>
                                <input type="text" id="match_commisioner"
                                    value="{{ $p->matchDetail->match_commisioner }}"
                                    name="match_commisioner" class="form-control"
                                    placeholder="Masukan Match Commisioner" />
                                <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="general_coordinator"
                                    class="form-label">General Coordinator</label>
                                <input type="text" id="general_coordinator"
                                    value="{{ $p->matchDetail->general_coordinator }}"
                                    name="general_coordinator" class="form-control"
                                    placeholder="Masukan General Coordinator" />
                                <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="media_officer" class="form-label">Media
                                    Officer</label>
                                <input type="text" id="media_officer"
                                    value="{{ $p->matchDetail->media_officer }}"
                                    name="media_officer" class="form-control"
                                    placeholder="Masukan Media Officer" />
                                <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="hstack gap-2 justify-content-end">
                        <button type="button" class="btn btn-light"
                            data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-success">Update</button>
                        <!-- <button type="button" class="btn btn-success" id="edit-btn">Update</button> -->
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>