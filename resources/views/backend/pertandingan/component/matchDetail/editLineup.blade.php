{{-- Modal Lineup --}}
<div class="modal fade" id="showModalLineUp" tabindex="-1" aria-labelledby="showModalLineUp" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-light p-3">
                <h5 class="modal-title" id="exampleModalLabel">Line Up</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                    id="close-modal"></button>
            </div>
            <form class="tablelist-form" autocomplete="off" action="{{ route('lineup.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row justify-content-center">
                        <div class="row">
                            <div class="col-md-12">
                                <div id="count-player"></div>
                                <input type="hidden" value="{{ $pertandingan->id }}" name="pertandingan_id">
                                <div class="mb-3">
                                    <label for="tim_id_line_up" class="form-label">TIM</label>
                                    <select name="tim_id_line_up" id="tim_id_line_up" class="form-control"
                                        onchange="getPemainSquad()" required>
                                        <option value="" selected disabled>-Pilih Tim-</option>
                                        <option value="{{ $pertandingan->tuanRumah->id }}">
                                            {{ $pertandingan->tuanRumah->nama_tim }}</option>
                                        <option value="{{ $pertandingan->timTamu->id }}">
                                            {{ $pertandingan->timTamu->nama_tim }}</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-4 fw-bold">Nama Pemain - Nama Punggung</div>
                            <div class="col-lg-2 fw-bold text-center">Line Up</div>
                            <div class="col-lg-3 fw-bold text-center">Substitution</div>
                            <div class="col-lg-3 fw-bold text-center">Not-Played</div>
                        </div>
                        <hr>
                        <div id="tim-target">
                            <h4 class="text-center">No Data</h4>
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
{{-- End Modal Lineup --}}