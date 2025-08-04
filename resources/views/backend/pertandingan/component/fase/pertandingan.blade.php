<div class="tab-pane" id="border-navs-pertandingan" role="tabpanel">
    <button type="button" class="btn btn-outline-success add-btn" data-bs-toggle="modal" id="create-btn"
        data-bs-target="#showModalPertandingan"><i class="ri-add-line align-bottom me-1"></i> Tambah Pertandingan
    </button>
    @include('backend.pertandingan.component.detail.table')
</div>

@include('backend.pertandingan.component.detail.add')