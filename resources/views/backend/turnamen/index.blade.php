@extends('layouts.backend.main')

@section('content')
    <div class="card">
        <div class="card-header">
            <h4 class="card-title mb-0">{{ $title }}</h4>
        </div><!-- end card header -->

        <div class="card-body">
            <div id="customerList">
                <div class="row g-4 mb-3">
                    <div class="col-sm-auto">
                        <div>
                            <button type="button" class="btn btn-success add-btn" data-bs-toggle="modal" id="create-btn"
                                data-bs-target="#showModal"><i class="ri-add-line align-bottom me-1"></i> Tambah</button>
                        </div>
                    </div>
                    <div class="col-sm">
                        <div class="d-flex justify-content-sm-end">
                        </div>
                    </div>
                </div>

                <div class="table-responsive table-card mt-3 mb-1">
                    <table class="table align-middle table-nowrap table-hover" id="customerTable">
                        <thead class="table-light">
                            <tr>
                                {{-- <th scope="col" style="width: 50px;">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" id="checkAll"
                                                        value="option">
                                                </div>
                                            </th> --}}
                                <th class="sort" data-sort="customer_name">No</th>
                                <th class="sort" data-sort="email">Nama Turnamen</th>
                                <th class="sort" data-sort="email">Logo</th>
                                <th class="sort" data-sort="email">Jenis Turnamen</th>
                                <th class="sort" data-sort="email">Jumlah Tim</th>
                                <th class="sort" data-sort="email">Biaya Pendaftaran /Tim</th>
                                <th class="sort" data-sort="email">Total Hadiah</th>
                                <th class="sort" data-sort="email">Tanggal Mulai</th>
                                <th class="sort" data-sort="email">Tanggal Selesai</th>
                                <th class="sort" data-sort="email">Kategori</th>
                                <th class="sort" data-sort="email">Status Publikasi</th>
                                <th class="sort" data-sort="email">Status Turnamen</th>
                                <th class="sort" data-sort="action">Action</th>
                            </tr>
                        </thead>
                        <tbody class="list form-check-all">
                            @foreach ($turnamen as $t)
                                <tr>
                                    <td class="customer_name">{{ $loop->iteration }}</td>
                                    <td class="turnamen">{{ $t->nama_turnamen }}</td>
                                    <td class="foto">
                                        @if ($t->foto == null)
                                            <span>Belum Upload Foto</span>
                                        @else
                                            <img src="{{ asset('storage/' . $t->foto) }}" alt="foto" width="50px">
                                        @endif
                                    </td>
                                    <td class="jenis_turnamen">{{ $t->jenisTurnamen->nama_jenis_turnamen }}</td>
                                    <td class="jenis_turnamen">{{ $t->jumlah_tim }}</td>
                                    <td class="turnamen">Rp. {{ number_format($t->biaya, 0, '', '.') }}</td>
                                    <td class="turnamen">Rp. {{ number_format($t->prize_pool, 0, '', '.') }}</td>
                                    <td class="tanggal_mulai">{{ date('d-m-Y', strtotime($t->tanggal_mulai)) }}</td>
                                    <td class="tanggal_selesai">{{ date('d-m-Y', strtotime($t->tanggal_selesai)) }}</td>
                                    <td class="kategori">{{ $t->age_groups }}</td>
                                    <td class="tanggal_selesai"><span
                                            class="badge bg-{{ $t->publish == 0 ? 'warning' : 'success' }}">{{ $t->publish == 0 ? 'On Hold' : 'Publish' }}</span>
                                    </td>
                                    @if (date('Y-m-d') >= $t->tanggal_mulai && date('Y-m-d') <= $t->tanggal_selesai)
                                        <td class="status"><span class="badge bg-info">On Going</span></td>
                                    @elseif(date('Y-m-d') < $t->tanggal_mulai)
                                        <td class="status"><span class="badge bg-success">Open</span></td>
                                    @else
                                        <td class="status"><span class="badge bg-dark">Close</span></td>
                                    @endif
                                    <td>
                                        <div class="d-flex gap-2 mb-2">

                                        </div>
                                        <div class="d-flex gap-2">
                                            <div class="edit">
                                                <button class="btn btn-sm btn-warning edit-item-btn" data-bs-toggle="modal"
                                                    data-bs-target="#showModal{{ $t->id }}">Edit</button>
                                            </div>
                                            @if ($t->publish == 0)
                                                {{-- @if (date('Y-m-d') < $t->tanggal_mulai) --}}
                                                <div class="remove">
                                                    <form action="{{ route('turnamen.delete', ['id' => $t->id]) }}"
                                                        method="post" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-sm btn-danger remove-item-btn" type="submit"
                                                            onclick="return confirm('Ingin menghapus data?')">Delete</button>
                                                    </form>
                                                </div>
                                            @endif
                                            <div class="detail">
                                                <a href="{{ route('turnamen.detail', ['id' => $t->id]) }}"
                                                    class="btn btn-sm btn-primary edit-item-btn">Detail</a>
                                            </div>
                                            <div class="detail">
                                                <form action="{{ route('turnamen.publish', ['id' => $t->id]) }}"
                                                    method="post" class="d-inline">
                                                    @csrf
                                                    <button
                                                        class="btn btn-sm btn-{{ $t->publish == 0 ? 'outline-success' : 'outline-danger' }} edit-item-btn"
                                                        type="submit"
                                                        onclick="return confirm('Ingin {{ $t->publish == 0 ? 'publish' : 'unpublish' }} turnamen?')">{{ $t->publish == 0 ? 'Publish' : 'Unpublish' }}</button>
                                                </form>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="noresult" style="display: none">
                        <div class="text-center">
                            <lord-icon src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop"
                                colors="primary:#121331,secondary:#08a88a" style="width:75px;height:75px">
                            </lord-icon>
                            <h5 class="mt-2">Sorry! No Result Found</h5>
                            {{-- <p class="text-muted mb-0">We've searched more than 150+ Orders We did not find any
                                            orders for you search.</p> --}}
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end">
                    <div class="pagination-wrap hstack gap-2">
                        <a class="page-item pagination-prev disabled" href="#">
                            Previous
                        </a>
                        <ul class="pagination listjs-pagination mb-0"></ul>
                        <a class="page-item pagination-next" href="#">
                            Next
                        </a>
                    </div>
                </div>
            </div>
        </div><!-- end card -->
    </div>
    @include('backend.turnamen.component.add')
    @include('backend.turnamen.component.edit')
@endsection
