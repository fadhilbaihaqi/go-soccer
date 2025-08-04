{{-- Modal Event Event --}}
<div class="modal fade" id="showModalEvent" tabindex="-1" aria-labelledby="showModalEvent" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-light p-3">
                <h5 class="modal-title" id="exampleModalLabel">Event</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                    id="close-modal"></button>
            </div>
            <form class="tablelist-form" autocomplete="off" action="{{ route('match_events.store') }}" method="POST">
                @csrf
                <div class="modal-body">

                    <div class="row">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tim_id" class="form-label">TIM</label>
                                    <input type="hidden" value="{{ $pertandingan->id }}" name="pertandingan_id"
                                        readonly>
                                    <select name="tim_id" id="tim_id" class="form-select"
                                        onchange="getPemainEvent('#tim_id', '#target-select')" required>
                                        <option value="" selected disabled>-Pilih Tim-</option>
                                        <option value="{{ $pertandingan->tuanRumah->id }}">
                                            {{ $pertandingan->tuanRumah->nama_tim }}</option>
                                        <option value="{{ $pertandingan->timTamu->id }}">
                                            {{ $pertandingan->timTamu->nama_tim }}</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="peristiwa" class="form-label">Peristiwa</label>
                                    <select name="peristiwa" id="peristiwa" class="form-select" required>
                                        <option value="" selected disabled>-Pilih Peristiwa-</option>
                                        <option value="PERGANTIAN MASUK">Pergantian Pemain Masuk</option>
                                        <option value="PERGANTIAN KELUAR">Pergantian Pemain Keluar</option>
                                        <option value="GOL">Gol</option>
                                        <option value="KUNING">Kartu Kuning</option>
                                        <option value="MERAH">Kartu Merah</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="pemain_id" class="form-label">Pemain</label>
                                    <div id="target-select">
                                        <select name="pemain_id" id="pemain_id" class="form-select" required>
                                            <option value="" selected disabled>-Pilih Pemain-</option>

                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="waktu" class="form-label">Waktu</label>
                                    <input type="number" name="waktu" id="waktu" class="form-control"
                                        placeholder="Menit Pertandingan" required>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="hstack gap-2 justify-content-end">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-success">Save</button>
                        <!-- <button type="button" class="btn btn-success" id="edit-btn">Update</button> -->
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
{{-- End Modal Event Event --}}
