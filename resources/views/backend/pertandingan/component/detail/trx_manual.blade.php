<br>
    {{-- KELOLA PEMBAYARAN TURNAMEN --}}
    <div class="card">
        <div class="card-header">
            <h4 class="card-title mb-0">{{ 'Kelola Pembayaran Turnamen ' . ucwords($turnamen->nama_turnamen) }}</h4>
        </div><!-- end card header -->

        <div class="card-body">
            <div id="customerList">
                <div class="table-responsive table-card mt-3 mb-1">
                    <table class="table align-middle table-nowrap table-hover" id="customerTable">
                        <thead class="table-light">
                            <tr>
                                <th class="sort" data-sort="customer_name">No</th>
                                <th class="sort" data-sort="email">Logo Tim</th>
                                <th class="sort" data-sort="email">Nama Tim</th>
                                <th class="sort" data-sort="email">Nominal</th>
                                <th class="sort" data-sort="email">Bukti Transfer</th>
                                <th class="sort" data-sort="email">Dibuat Tanggal</th>
                                <th class="sort" data-sort="action">Status</th>
                            </tr>
                        </thead>
                        <tbody class="list form-check-all">
                            @foreach ($turnamen->manualTrx as $tm)
                                <tr>
                                    <td class="customer_name">{{ $loop->iteration }}</td>
                                    <td class="foto">
                                    @if($tm->tim->logo == 'default.png')
                                        <img src="{{ asset('assets/' .  $tm->tim->logo) }}" alt="Default Foto" width="50px">
                                    @else
                                        <img src="{{ asset('storage/' .  $tm->tim->logo) }}" alt="User Foto" width="50px">
                                    @endif
                                    <td class="tanggal">{{ ucwords($tm->tim->nama_tim) }}</td>
                                    <td class="tanggal">{{ "Rp. " . number_format($tm->nominal, 0,"", ".") }}</td>
                                    {{-- TAMPILAN UNTUK LIHAT GAMBAR KETIKA DI KLIK DOWNLOAD --}}
                                    <td class="bukti_transfer">
                                        @if($tm->foto == null)
                                            <span class="text-center badge bg-danger">Tidak Ada Bukti Transfer</span>
                                        @else
                                            <a href="{{ asset('storage/' . $tm->foto) }}" data-lightbox="bukti_transfer" data-title="Bukti Transfer" target="_blank">
                                                <img src="{{ asset('storage/' . $tm->foto) }}" alt="Bukti Transfer" width="50px">
                                            </a>
                                        @endif
                                    </td>
                                    <td class="tanggal">{{ date('d-m-Y H:i:s', strtotime($tm->created_at)) }}</td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            @if ($tm->foto === null)
                                                <p class="text-center badge bg-warning">Menunggu Bukti Pembayaran</p>
                                            @elseif($tm->status == null)
                                                <div class="detail">
                                                    <form class="d-inline" action="{{ route('turnamen.turnamen_valid', ['id' => $tm->turnamen_id]) }}"
                                                        method="POST">
                                                        @csrf
                                                        <input type="hidden" id="tim_id" name="tim_id" value="{{ $tm->tim_id }}">
                                                        <button type="submit" class="btn btn-sm btn-success edit-item-btn">Valid</button>
                                                    </form>
                                                    <div class="delete d-inline">
                                                        <button class="btn btn-sm btn-danger edit-item-btn"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#showModal{{ $tm->tim_id }}">Tidak Valid</button>
                                                    </div>
                                                </div>
                                            @elseif ($tm->status == true)
                                                <p class="text-center badge bg-success">Valid</p>
                                            @else
                                                <p class="text-center badge bg-danger">Tidak Valid</p>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @include('backend.pertandingan.component.detail.reject')
                            @endforeach
                        </tbody>
                    </table>
                    <div class="noresult" style="display: none">
                        <div class="text-center">
                            <lord-icon src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop"
                                colors="primary:#121331,secondary:#08a88a" style="width:75px;height:75px">
                            </lord-icon>
                            <h5 class="mt-2">Sorry! No Result Found</h5>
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
    