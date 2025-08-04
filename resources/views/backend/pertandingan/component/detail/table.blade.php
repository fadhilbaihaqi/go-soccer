<div class="table-responsive table-card mt-3 mb-1">
    <table class="table align-middle table-nowrap table-hover" id="customerTable">
        <thead class="table-light">
            <tr>
                <th class="sort" data-sort="customer_name">No</th>
                <th class="sort" data-sort="email">Pertandingan</th>
                <th class="sort" data-sort="email">Round</th>
                <th class="sort" data-sort="email">Hasil</th>
                <th class="sort" data-sort="email">Tanggal</th>
                <th class="sort" data-sort="email">Waktu</th>
                <th class="sort" data-sort="email">Tempat</th>
                <th class="sort" data-sort="email">Dibuat Tanggal</th>
                <th class="sort" data-sort="action">Action</th>
            </tr>
        </thead>
        <tbody class="list form-check-all">
            @forelse ($turnamen->pertandingan as $p)
                <tr>
                    <td class="customer_name">{{ $loop->iteration }}</td>
                    <td class="pertandingan">{{ $p->tuanRumah->nama_tim . ' ' . $p->skor_tuan_rumah }} vs
                        {{ $p->skor_tamu . ' ' . $p->timTamu->nama_tim }}
                    </td>
                    <td>{{ $p->round }}</td>
                    <td class="pertandingan">
                        @if (!$p->result)
                        @elseif($p->result == 'D-D')
                            <span class="badge bg-warning">Draw</span>
                        @else
                            @php
                                $result = explode('-', $p->result);
                            @endphp
                            <span class="badge bg-{{ $result[0] == 'W' ? 'success' : 'danger' }}">{{ $result[0] }}
                            </span> - <span
                                class="badge bg-{{ $result[1] == 'W' ? 'success' : 'danger' }}">{{ $result[1] }}
                            </span>
                        @endif
                    </td>
                    <td class="tanggal">{{ date('d-m-Y', strtotime($p->tanggal)) }}</td>
                    <td class="tanggal">{{ date('H:i', strtotime($p->waktu)) }}</td>
                    <td class="tanggal">{{ $p->stadion }}</td>
                    <td class="tanggal">{{ date('d-m-Y H:i:s', strtotime($p->created_at)) }}</td>
                    <td>
                        <div class="d-flex gap-2">
                            <div class="detail">
                                @if ($p->result)
                                    <a href="{{ route('turnamen.going_front.detail', ['id' => $p->id]) }}"
                                        class="btn btn-sm btn-info edit-item-btn">Result</a>
                                    {{-- DOWNLOAD PDF --}}
                                    @if(!empty($p->pdf))
                                        <a href="{{ asset('storage/' . $p->pdf) }}" class="btn btn-sm btn-success edit-item-btn" target="_blank"></i>Download PDF</a>
                                    @else
                                    <a href="{{ route('match_detail.show', $p->id) }}"
                                        class="btn btn-sm btn-outline-info edit-item-btn">Kelola
                                        Event</a>
                                    @endif
                                @else
                                    <button class="btn btn-sm btn-warning edit-item-btn" data-bs-toggle="modal"
                                    data-bs-target="#showModal{{ $p->id }}">Edit</button>
                                    <a href="{{ route('match_detail.show', $p->id) }}"
                                    class="btn btn-sm btn-outline-info edit-item-btn">Kelola
                                    Event</a>
                                @endif
                            </div>
                        </div>
                    </td>
                </tr>
                @include('backend.pertandingan.component.detail.edit')
            @empty
                <td colspan="10">
                    <h4 class="text-center text-muted">No data found</h4>
                </td>
            @endforelse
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
