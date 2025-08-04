<div class="tab-pane active" id="border-navs-my-turnamen" role="tabpanel">
    <div class="table-responsive table-nowrap align-middle table-borderless mb-0">
        <table class="table table-nowrap mb-0">
            <thead class="table-light text-muted">
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Nama Turnamen</th>
                    <th scope="col">Total Hadiah</th>
                    <th scope="col">Tanggal Mulai</th>
                    <th scope="col">Tanggal Selesai</th>
                    <th scope="col">Status</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($turnamen->where('pembayaran', true) as $t)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $t->nama_turnamen }}</td>
                        <td>Rp. {{ number_format($t->prize_pool, 0, '', '.') }}</td>
                        <td>{{ date('d-m-Y', strtotime($t->tanggal_mulai)) }}</td>
                        <td>{{ date('d-m-Y', strtotime($t->tanggal_selesai)) }}</td>
                        @if (date('Y-m-d') >= $t->tanggal_mulai && date('Y-m-d') <= $t->tanggal_selesai)
                            <td class="status"><span class="badge bg-primary">On Going</span></td>
                        @elseif(date('Y-m-d') < $t->tanggal_mulai)
                            <td class="status"><span class="badge bg-success">Segera</span></td>
                        @else
                            <td class="status"><span class="badge bg-dark">Close</span></td>
                        @endif
                        <td>
                            <a class="btn btn-sm btn-primary"
                                href="{{ route('turnamen.going_front', ['id' => $t->id]) }}">Details</a>
                        </td>
                    </tr>
                @empty
                @endforelse
            </tbody>
        </table>
    </div>
</div>
