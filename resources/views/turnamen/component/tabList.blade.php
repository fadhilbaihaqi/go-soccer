<div class="row mt-2">
    <div class="col-md-12">
        {{-- <h5 class="mb-3">Arrow Nav tabs</h5> --}}
        <div class="card">
            <div class="card-body">
                {{-- <p class="text-muted">Use <code>arrow-navtabs </code>class to create arrow nav tabs.</p> --}}
                <ul class="nav nav-pills arrow-navtabs nav-danger bg-light mb-3" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" data-bs-toggle="tab" href="#jadwalPertandingan" role="tab" aria-selected="false">
                            <span class="d-block d-sm-none" style="font-size: 15px; font-weight: 600">Jadwal Pertandingan</span>
                            <span class="d-none d-sm-block" style="font-size: 15px; font-weight: 600">Jadwal Pertandingan</span>
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" data-bs-toggle="tab" href="#pointTable" role="tab" aria-selected="false" tabindex="-1">
                            <span class="d-block d-sm-none" style="font-size: 15px; font-weight: 600">Point Table</span>
                            <span class="d-none d-sm-block" style="font-size: 15px; font-weight: 600">Point Table</span>
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" data-bs-toggle="tab" href="#timTerdaftar" role="tab" aria-selected="false" tabindex="-1">
                            <span class="d-block d-sm-none" style="font-size: 15px; font-weight: 600">Tim Terdaftar</span>
                            <span class="d-none d-sm-block" style="font-size: 15px; font-weight: 600">Tim Terdaftar</span>
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" data-bs-toggle="tab" href="#riwayatPertandingan" role="tab" aria-selected="false" tabindex="-1">
                            <span class="d-block d-sm-none" style="font-size: 15px; font-weight: 600">Riwayat Pertandingan</span>
                            <span class="d-none d-sm-block" style="font-size: 15px; font-weight: 600">Riwayat Pertandingan</span>
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" data-bs-toggle="tab" href="#bagan" role="tab" aria-selected="false" tabindex="-1">
                            <span class="d-block d-sm-none" style="font-size: 15px; font-weight: 600">Bagan</span>
                            <span class="d-none d-sm-block" style="font-size: 15px; font-weight: 600">Bagan</span>
                        </a>
                    </li>
                </ul>
                <!-- Tab panes -->
                <div class="tab-content text-muted">
                    {{-- jadwal pertandingan --}}
                    <div class="tab-pane" id="jadwalPertandingan" role="tabpanel">
                        <div class="row">
                            @forelse ($listPertandingan->skip(1) as $p)
                                <div class="col-lg-6 p-10 mb-3">
                                    <div class="next-match-fixtures light">
                                        <ul class="match-teams-vs">
                                            <li class="team-logo">
                                                @if ($p->tuanRumah->logo != 'default.png' && Storage::disk('public')->exists($p->tuanRumah->logo))
                                                    <img src="{{ asset('storage/' . $p->tuanRumah->logo) }}" alt="" style="height: 50px"> 
                                                @elseif ($p->tuanRumah->logo != 'default.png' && filter_var($p->tuanRumah->logo, FILTER_VALIDATE_URL)) 
                                                    <img src="{{ $p->tuanRumah->logo }}" alt="" style="height: 50px"> 
                                                @else
                                                    <img src="{{ asset('images/mlogo1.png') }}" alt="" style="height: 50px">
                                                @endif
                                                <strong>{{ $p->tuanRumah->nama_tim }}</strong> 
                                            </li>
                                            <li class="mvs">
                                                <p> 
                                                    <strong>{{ $p->turnamen->nama_turnamen }}</strong>
                                                    {{ date('d-m-Y', strtotime($p->tanggal)) }} | {{ $p->waktu }}
                                                </p>
                                                <strong class="vs">VS</strong> 
                                            </li>
                                            <li class="team-logo">
                                                @if ($p->timTamu->logo != 'default.png' && Storage::disk('public')->exists($p->timTamu->logo))
                                                    <img src="{{ asset('storage/' . $p->timTamu->logo) }}" alt="" style="height: 50px"> 
                                                @elseif ($p->timTamu->logo != 'default.png' && filter_var($p->timTamu->logo, FILTER_VALIDATE_URL)) 
                                                    <img src="{{ $p->timTamu->logo }}" alt="" style="height: 50px"> 
                                                @else
                                                    <img src="{{ asset('images/mlogo1.png') }}" alt="" style="height: 50px">
                                                @endif
                                                <strong>{{ $p->timTamu->nama_tim }}</strong> 
                                            </li>
                                        </ul>
                                        <ul class="nmf-loc">
                                            <li><i class="fas fa-map-marker-alt"></i>{{ $p->stadion }}</li>
                                            <li><a href="{{ route('turnamen.going_front.detail', ['id' => $p->id]) }}"><i class="fas fa-location-arrow"></i> Detail</a></li>
                                        </ul>
                                    </div>
                                </div>
                            @empty
                                <h6 class="text-center p-2 rounded">
                                    Belum ada pertandingan
                                </h6>
                            @endforelse
                        </div>
                    </div>
                    {{-- point table --}}
                    <div class="tab-pane" id="pointTable" role="tabpanel">
                        <div class="point-table-widget">
                            <table>
                                <thead>
                                    <tr>
                                        <th>P</th>
                                        <th>Tim</th>
                                        <th>W</th>
                                        <th>L</th>
                                        <th>Pts</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($klasemen as $k)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $k->nama_tim }}</td>
                                            <td>{{ $k->total_menang }}</td>
                                            <td>{{ $k->total_kalah }}</td>
                                            <td>{{ $k->point }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    {{-- tim terdaftar --}}
                    <div class="tab-pane" id="timTerdaftar" role="tabpanel">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table class="table align-middle mb-3">
                                        <thead class="table-light">
                                            <tr>
                                                <th scope="col">Logo</th>
                                                <th scope="col">Nama Tim</th>
                                                <th scope="col">Pelatih</th>
                                                <th scope="col">Tanggal Daftar</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($turnamen->pendaftar as $p)
                                                <tr>
                                                    <td>
                                                        @if ($p->tim->logo != 'default.png' && Storage::disk('public')->exists($p->tim->logo))
                                                            <img class="avatar-sm" src="{{ asset('storage/' . $p->tim->logo) }}">
                                                        @elseif ($p->tim->logo && filter_var($p->tim->logo, FILTER_VALIDATE_URL))
                                                            <img src="{{ $p->tim->logo }}" alt="{{ $p->tim->nama_tim }}" class="avatar-sm" />
                                                        @else
                                                            <img class="avatar-sm" src="{{ asset('images/mlogo1.png') }}">
                                                        @endif
                                                    </td>
                                                    <td>{{ $p->tim->nama_tim }}</td>
                                                    <td>{{ $p->tim->pelatih }}</td>
                                                    <td>{{ date('d-m-Y', strtotime($p->created_at)) }}</td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4" class="text-center">Belum ada pendaftar</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            
                            {{-- @forelse ($turnamen->pendaftar as $p)
                                <div class="col-md-4 mb-3">
                                    <div class="next-match-fixtures light">
                                        <ul class="match-teams-vs">
                                            <div class="row text-center">
                                                <div class="col" style="height: 190px">
                                                    @if ($p->tim->logo != 'default.png' && Storage::disk('public')->exists($p->tim->logo))
                                                        <img class="rounded img-fit-content"
                                                            src="{{ asset('storage/' . $p->tim->logo) }}">
                                                    @elseif ($p->tim->logo && filter_var($p->tim->logo, FILTER_VALIDATE_URL))
                                                        <img src="{{ $p->tim->logo }}" alt="{{ $p->tim->nama_tim }}" class="rounded img-fit-content" />
                                                    @else
                                                        <img class="rounded img-fit-content"
                                                            src="{{ asset('images/mlogo1.png') }}">
                                                    @endif
                                                    <h6 class="my-2">{{ $p->tim->nama_tim }}</h6>
                                                    <p class="mb-1">Pelatih : {{ $p->tim->pelatih }}</p>
                                                    <p>Tanggal Daftar : {{ date('d-m-Y', strtotime($p->created_at)) }}</p>
                                                </div>
                                            </div>
                                        </ul>
                                    </div>
                                </div>
                            @empty
                                <h1 class="text-light text-center">
                                    No Data Found
                                </h1>
                            @endforelse --}}
                        </div>
                    </div>
                    {{-- riwayat pertandingan --}}
                    <div class="tab-pane" id="riwayatPertandingan" role="tabpanel">
                        <div class="match-results-list">
                            <div class="row">
                                <!--box start-->
                                @forelse ($pertandinganTerakhir->skip(1) as $p)
                                    <ul class="last-match d-flex justify-content-center">
                                        <li class="team-name">
                                            @if ($p->tuanRumah->logo != 'default.png' && Storage::disk('public')->exists($p->tuanRumah->logo))
                                                <img class="img-fit-content" src="{{ asset('storage/' . $p->tuanRumah->logo) }}" alt="{{ $p->tuanRumah->nama_tim }}">
                                            @elseif ($p->tuanRumah->logo && filter_var($p->tuanRumah->logo, FILTER_VALIDATE_URL))
                                                <img src="{{ $p->tuanRumah->logo }}" alt="{{ $p->tuanRumah->nama_tim }}" class="img-fit-content" />
                                            @else
                                                <img class="img-fit-content" src="{{ asset('images/mlogo1.png') }}">
                                            @endif
                                            <strong>{{ $p->tuanRumah->nama_tim }}</strong>
                                        </li>
                                        <li class="mscore">
                                            <span>{{ $p->skor_tuan_rumah }}</span>
                                            @if ($p->skor_tuan_rumah == $p->skor_tamu)
                                                D
                                            @elseif ($p->skor_tuan_rumah < $p->skor_tamu)
                                                L
                                            @else
                                                W
                                            @endif
                                        </li>
                                        <li class="match-info">
                                            {{-- <strong>Indy Qualified for Semi Final</strong> --}}
                                            <span>{{ $p->tanggal }}
                                                {{ $p->waktu }}<em>|</em> {{ $p->stadion }}</span>
                                            <a href="{{ route('turnamen.going_front.detail', ['id' => $p->id]) }}">Match Report</a>
                                        </li>
                                        <li class="mscore">
                                            <span>{{ $p->skor_tamu }}</span>
                                            @if ($p->skor_tuan_rumah == $p->skor_tamu)
                                                D
                                            @elseif ($p->skor_tamu < $p->skor_tuan_rumah)
                                                L
                                            @else
                                                W
                                            @endif
                                        </li>
                                        <li class="team-name"> 
                                            @if ($p->timTamu->logo != 'default.png' && Storage::disk('public')->exists($p->timTamu->logo))
                                                <img class="img-fit-content" src="{{ asset('storage/' . $p->timTamu->logo) }}" alt="{{ $p->timTamu->nama_tim }}">
                                            @elseif ($p->timTamu->logo && filter_var($p->timTamu->logo, FILTER_VALIDATE_URL))
                                                <img src="{{ $p->timTamu->logo }}" alt="{{ $p->timTamu->nama_tim }}" class="img-fit-content" />
                                            @else
                                                <img class="img-fit-content" src="{{ asset('images/mlogo1.png') }}">
                                            @endif
                                            <strong>{{ $p->timTamu->nama_tim }}</strong>
                                        </li>
                                    </ul>
                                @empty
                                    <h6 class="text-center p-2 rounded">
                                        Belum ada pertandingan selesai
                                    </h6>
                                @endforelse
                                <!--box end-->
                            </div>
                        </div>
                    </div>
                    @if ($turnamen->jenis_turnamen_id != 1)
                    <div class="tab-pane" id="bagan" role="tabpanel">
                        <iframe src="{{ url('iframe/' . $turnamen->id) }}" width="100%" scrolling="auto"
                            height="500px"></iframe>
                    </div>
                @endif
                </div>
            </div><!-- end card-body -->
        </div><!-- end card -->
    </div>
</div>
@push('script')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        let activeTab = localStorage.getItem("activeTab");

        if (activeTab) {
            // Cek apakah tab yang disimpan masih ada
            let selectedTab = document.querySelector(`a[href="${activeTab}"]`);
            if (selectedTab) {
                new bootstrap.Tab(selectedTab).show();
            } else {
                // Kalau tab tidak ditemukan, reset ke tab default
                new bootstrap.Tab(document.querySelector('a[href="#jadwalPertandingan"]')).show();
            }
        } else {
            // Kalau tidak ada data di localStorage, pakai tab default
            new bootstrap.Tab(document.querySelector('a[href="#jadwalPertandingan"]')).show();
        }

        // Simpan tab terakhir yang diklik
        document.querySelectorAll('.nav-link').forEach(tab => {
            tab.addEventListener("shown.bs.tab", function (event) {
                localStorage.setItem("activeTab", event.target.getAttribute("href"));
            });
        });

        // Hapus localStorage kalau user pindah halaman
        window.addEventListener("pageshow", function () {
            if (performance.navigation.type !== 1) { // Jika bukan refresh
                localStorage.removeItem("activeTab"); // Reset tab ke default
            }
        });
    });
</script>
@endpush
