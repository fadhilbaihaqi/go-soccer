{{-- Modal Edit Skor --}}
<div class="modal fade" id="showModalSkor" tabindex="-1" aria-labelledby="showModalSkor" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-light p-3">
                <h5 class="modal-title" id="exampleModalLabel">Update Data</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                    id="close-modal"></button>
            </div>
            <form class="tablelist-form" autocomplete="off"
                action="{{ route('pertandingan.update.skor', $pertandingan->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">

                    <div class="row">
                        <div class="col-lg-5">
                            <div class="row">
                                <div class="col">
                                    <h3 class="text-center">Home Tim</h3>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-6">
                                    <img class="rounded" src="{{ asset('storage/' . $pertandingan->tuanRumah->logo) }}"
                                        width="50" height="50">
                                </div>
                                <div class="col-lg-6">
                                    <input type="text" name="skor_tuan_rumah"
                                        value="{{ $pertandingan->skor_tuan_rumah }}"
                                        class="form-control form-control-lg">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2">
                            <h3 class="text-center mt-5">VS</h3>
                        </div>
                        <div class="col-lg-5">
                            <div class="row">
                                <div class="col">
                                    <h3 class="text-center">Away Tim</h3>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-6">
                                    <input type="text" name="skor_tamu" value="{{ $pertandingan->skor_tamu }}"
                                        class="form-control form-control-lg">
                                </div>
                                <div class="col-lg-6">
                                    <img class="rounded" src="{{ asset('storage/' . $pertandingan->timTamu->logo) }}"
                                        width="50" height="50">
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
{{-- End Modal Edit Skor --}}
