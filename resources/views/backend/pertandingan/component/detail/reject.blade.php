<div class="modal fade" id="showModal{{ $tm->tim_id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-light p-3">
                <h5 class="modal-title" id="exampleModalLabel">Alasan Tidak Valid</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                    id="close-modal"></button>
            </div>


            {{-- FORM POST --}}
            <form class="tablelist-form" autocomplete="off" action="{{ route('turnamen.turnamen_batal', ['id' => $tm->turnamen_id]) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                                <label for="reason" class="form-label">Alasan Dibatalkan :</label>
                                    <textarea class="form-control" id="reason" name="reason" placeholder="Alasan Dibatalkan" required>Bukti Pembayaran Tidak Valid</textarea>
                                    <input type="hidden" id="tim_id" name="tim_id" value="{{ $tm->tim_id }}">
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <div class="hstack gap-2 justify-content-end">
                        <button type="submit" class="btn btn-success">Kirim</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>