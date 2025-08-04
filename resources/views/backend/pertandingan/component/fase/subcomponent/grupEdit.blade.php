<div class="modal fade" id="showModalEditGrup{{ $fg->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-light p-3">
                <h5 class="modal-title" id="exampleModalLabel">Edit Grup</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                    id="close-modal"></button>
            </div>
            <form class="tablelist-form" autocomplete="off" action="{{ route('fase_grup.update', ['fase_grup' => $fg->id]) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nama_fase" class="form-label">Nama Grup</label>
                        <input type="text" id="nama_fase" name="nama_fase" value="{{ $fg->nama_fase }}" class="form-control"
                            placeholder="Nama Grup" required />
                        <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                        <input type="hidden" name="turnamen_id" value="{{ $turnamen->id }}" readonly>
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