<div class="modal fade" id="showModalTim" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-light p-3">
                <h5 class="modal-title" id="exampleModalLabel">Tambah Tim</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                    id="close-modal"></button>
            </div>
            <form class="tablelist-form" autocomplete="off" action="{{ route('fase_grup.tim.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="tim_id" class="form-label">Nama Tim<sup><span
                                    class="text-danger">*</span></sup></label>
                        <select class="form-select" name="tim_id" id="tim_id"
                            required>
                            <option value="" selected disabled>-Pilih-</option>
                            @foreach ($turnamen->manualTrx->where('status', 1) as $tm)
                                <option value="{{ $tm->tim->id }}">
                                    {{ $tm->tim->nama_tim }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="fase_grup_id" class="form-label">Grup<sup><span
                                    class="text-danger">*</span></sup></label>
                        <select class="form-select" name="fase_grup_id" id="fase_grup_id"
                            required>
                            <option value="" selected disabled>-Pilih-</option>
                            @foreach ($turnamen->faseGrup as $tm)
                                <option value="{{ $tm->id }}">
                                    {{ $tm->nama_fase }}</option>
                            @endforeach
                        </select>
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
