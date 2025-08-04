<div class="tab-pane" id="border-navs-pendaftaran" role="tabpanel">
    <div class="table-responsive table-nowrap align-middle table-borderless mb-0">
        <table class="table table-nowrap mb-0">
            <thead class="table-light text-muted">
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Nama Turnamen</th>
                    <th scope="col">Total Hadiah</th>
                    <th scope="col">Tanggal Mulai</th>
                    <th scope="col">Tanggal Selesai</th>
                    <th scope="col">Status Pendaftaran</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($turnamen->where('pembayaran', false) as $t)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $t->nama_turnamen }}</td>
                        <td>Rp. {{ number_format($t->prize_pool, 0, '', '.') }}</td>
                        <td>{{ date('d-m-Y', strtotime($t->tanggal_mulai)) }}</td>
                        <td>{{ date('d-m-Y', strtotime($t->tanggal_selesai)) }}</td>
                        <td><span class="badge bg-warning">Waiting Validation</span></td>
                    </tr>
                @empty
                @endforelse
            </tbody>
        </table>
    </div>
</div>
