<div class="tab-pane" id="border-navs-home" role="tabpanel">
    <table class="table table-nowrap align-middle table-borderless mb-0">
        <thead class="table-light text-muted">
            <tr>
                <th scope="col">No</th>
                <th scope="col">Logo</th>
                <th scope="col">Nama Tim</th>
                <th scope="col" class="text-center">Tanggal Daftar</th>
                <th scope="col" class="text-center">Tanggal Validasi Pembayaran</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($turnamen->manualTrx->where('status', 1) as $tm)
                <tr>
                    <td>
                        {{ $loop->iteration }}
                    </td>
                    <td>
                        <img src="{{ asset('storage/' . $tm->tim->logo) }}" alt="" class="img-fluid d-block"
                            width="50">
                    </td>
                    <td>
                        <h5 class="fs-15">
                            <a href="#" class="link-primary">{{ $tm->tim->nama_tim }}</a>
                        </h5>
                    </td>
                    <td class="text-center">
                        {{ date('d-m-Y H:i:s', strtotime($tm->created_at)) }}
                    </td>
                    <td class="text-center">
                        {{ date('d-m-Y H:i:s', strtotime($tm->updated_at)) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No Data Found</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

