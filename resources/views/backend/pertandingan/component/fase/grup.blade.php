<div class="tab-pane" id="border-navs-profile" role="tabpanel">
    <button type="button" class="btn btn-outline-success add-btn" data-bs-toggle="modal" id="create-btn"
        data-bs-target="#showModal"><i class="ri-add-line align-bottom me-1"></i> Tambah Grup
    </button>
    @if ($turnamen->faseGrup->count() > 0)
        <button type="button" class="btn btn-outline-primary add-btn" data-bs-toggle="modal" id="add-tim-btn"
            data-bs-target="#showModalTim"><i class="ri-add-line align-bottom me-1"></i> Tambah Tim
        </button>
    @endif
    <button type="button" class="btn btn-outline-info overview-btn" id="overview-btn"
        data-bs-target="#">Overview</button>
    @forelse ($turnamen->faseGrup as $fg)
        <hr>
        <h5 class="d-inline">Grup {{ $fg->nama_fase }}</h5>
        <button type="button" class="btn btn-outline-warning edit-btn btn-sm ms-2" data-bs-toggle="modal"
            id="edit-tim-btn" data-bs-target="#showModalEditGrup{{ $fg->id }}">Edit
        </button>
        <div class="table-responsive table-card mt-3 mb-1">
            <table class="table table-nowrap align-middle table-borderless mb-0">
                <thead class="table-light text-muted">
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">Logo</th>
                        <th scope="col">Nama Tim</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($fg->grupDetail as $gd)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="logo">
                                <img src="{{ asset('storage/' . $gd->tim->logo) }}" alt="logo" width="50">
                            </td>
                            <td class="name">
                                {{ $gd->tim->nama_tim }}
                            </td>
                            <td>
                                <form class="d-inline" action="{{ route('fase_grup.tim.destroy', ['id' => $gd->id]) }}"
                                    method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger delete-item-btn"
                                        onclick="return confirm('Ingin menghapus tim dari grup ?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <td colspan="4">
                            <h4 class="text-muted text-center">
                                No data found!
                            </h4>
                        </td>
                    @endforelse
                </tbody>
            </table>
        </div>
        @include('backend.pertandingan.component.fase.subcomponent.grupEdit')
    @empty
        <h2 class="text-center text-light">
            No data found!
        </h2>
    @endforelse


    @include('backend.pertandingan.component.fase.subcomponent.grupAdd')
    @include('backend.pertandingan.component.fase.subcomponent.timAdd')
</div>
