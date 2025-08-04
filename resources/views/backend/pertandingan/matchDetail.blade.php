@extends('layouts.backend.main')
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="row">
                <div class="col-xxl-12">
                    <div class="card">
                        <div class="row g-0">
                            <div class="col-md-12">
                                <div class="card-header d-flex justify-content-between">
                                    <h5 class="card-title mb-0 ">{{ $pertandingan->tuanRumah->nama_tim }}
                                        {{ $pertandingan->skor_tuan_rumah }} vs {{ $pertandingan->skor_tamu }}
                                        {{ $pertandingan->timTamu->nama_tim }}</h5>
                                    <div class="pull-right">
                                        <form
                                            action="{{ route('pertandingan.update.result', ['id' => $pertandingan->id]) }}"
                                            method="POST" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="skor_tuan_rumah"
                                                value="{{ $pertandingan->skor_tuan_rumah }}">
                                            <input type="hidden" name="skor_tamu" value="{{ $pertandingan->skor_tamu }}">
                                            <button class="btn btn-danger btn-sm" type="submit"
                                                onclick="return confirm('Ingin menyelesaikan pertandingan?')">Selesai
                                            </button>
                                        </form>
                                        {{-- <buttton class="btn btn-success btn-sm" data-bs-toggle="modal" id="skor-btn"
                                            data-bs-target="#showModalSkor">Input Skor</buttton> --}}
                                        <buttton class="btn btn-outline-success btn-sm" data-bs-toggle="modal"
                                            id="create-btn" data-bs-target="#showModal">Edit Detail</buttton>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <table class="table table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Stadion</th>
                                                        <td>:</td>
                                                        <td>{{ $pertandingan->stadion }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Cuaca</th>
                                                        <td>:</td>
                                                        <td>{{ $pertandingan->matchDetail->cuaca }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Suhu</th>
                                                        <td>:</td>
                                                        <td>{{ $pertandingan->matchDetail->suhu }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Penonton</th>
                                                        <td>:</td>
                                                        <td>{{ $pertandingan->matchDetail->penonton }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>General Coordinator</th>
                                                        <td>:</td>
                                                        <td>{{ $pertandingan->matchDetail->general_coordinator }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Match Commisoner</th>
                                                        <td>:</td>
                                                        <td>{{ $pertandingan->matchDetail->match_commisioner }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Media Officer</th>
                                                        <td>:</td>
                                                        <td>{{ $pertandingan->matchDetail->media_officer }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Addtional Time</th>
                                                        <td>:</td>
                                                        <td>HT : {{ $pertandingan->matchDetail->first_half }}
                                                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; FT:
                                                            {{ $pertandingan->matchDetail->second_half }}</td>
                                                    </tr>
                                                </thead>
                                            </table>
                                        </div>
                                        <div class="col-md-6">
                                            <table class="table table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Wasit</th>
                                                        <td>:</td>
                                                        <td>{{ $pertandingan->matchDetail->wasit }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>assisten Wasit 1</th>
                                                        <td>:</td>
                                                        <td>{{ $pertandingan->matchDetail->assisten_wasit_1 }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>assisten Wasit 2</th>
                                                        <td>:</td>
                                                        <td>{{ $pertandingan->matchDetail->assisten_wasit_2 }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Wasit Cadangan</th>
                                                        <td>:</td>
                                                        <td>{{ $pertandingan->matchDetail->wasit_cadangan }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Penilai Wasit</th>
                                                        <td>:</td>
                                                        <td>{{ $pertandingan->matchDetail->penilai_wasit }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Jersey Tuan Rumah</th>
                                                        <td>:</td>
                                                        <td>{{ $pertandingan->matchDetail->jersey_home }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Jersey Tim Tamu</th>
                                                        <td>:</td>
                                                        <td>{{ $pertandingan->matchDetail->jersey_away }}</td>
                                                    </tr>
                                                </thead>
                                            </table>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div><!-- end card -->
                </div><!-- end col -->
            </div><!-- end row -->
            <div class="row">
                <div class="col-xxl-12">
                    <div class="card">
                        <div class="row g-0">
                            <div class="col-md-12">
                                <div class="card-header d-flex justify-content-between">
                                    <h5 class="card-title mb-0 ">Line Up</h5>
                                    <buttton class="btn btn-success btn-sm pull-right" data-bs-toggle="modal"
                                        id="create-btn" data-bs-target="#showModalLineUp">Update Line Up</buttton>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        @foreach ($squad as $s)
                                            <div class="col-sm-6">
                                                <div class="row">
                                                    <u>
                                                        <h5 class="d-block">{{ $s['nama_tim'] }}</h5>
                                                    </u>
                                                    <div class="col-sm-6">
                                                        <h6>Line Up</h6>
                                                        @foreach ($s['squad'] as $sq)
                                                            @if ($sq->status == 'LINEUP')
                                                                <li style="list-style: none;">
                                                                    [{{ $sq->no_punggung }}] {{ $sq->nama_pemain }}
                                                                </li>
                                                            @endif
                                                        @endforeach
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <h6>Substitution</h6>
                                                        @foreach ($s['squad'] as $sq)
                                                            @if ($sq->status == 'SUBSTITUTION')
                                                                <li style="list-style: none;">
                                                                    [{{ $sq->no_punggung }}] {{ $sq->nama_pemain }}
                                                                </li>
                                                            @endif
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div><!-- end card -->
                </div><!-- end col -->
            </div><!-- end row -->
            <div class="row">
                <div class="col-xxl-12">
                    <div class="card">
                        <div class="row g-0">
                            <div class="col-md-12">
                                <div class="card-header d-flex justify-content-between">
                                    <h5 class="card-title mb-0 ">Event</h5>
                                    <buttton class="btn btn-success btn-sm pull-right" data-bs-toggle="modal"
                                        id="create-btn" data-bs-target="#showModalEvent">Update Event</buttton>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-12">

                                            <table class="table table-hover text-center">
                                                <thead>
                                                    <tr>
                                                        <th>Pemain</th>
                                                        <th>Peristiwa</th>
                                                        <th>Waktu</th>
                                                        <th>Peristiwa</th>
                                                        <th>Pemain</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse ($event as $e)
                                                        <tr>
                                                            @if ($e->tim_id == $pertandingan->tuanRumah->id)
                                                                <td>
                                                                    [{{ $e->pemain->no_punggung }}]
                                                                    {{ $e->pemain->nama_pemain }} -
                                                                    {{ $e->pemain->nama_lengkap }}
                                                                </td>
                                                                <td>
                                                                    @switch($e->peristiwa)
                                                                        @case('GOL')
                                                                            <img src="{{ asset('icon-events/ball.png') }}"
                                                                                width="20">
                                                                        @break

                                                                        @case('KUNING')
                                                                            <img src="{{ asset('icon-events/yellow-card.png') }}"
                                                                                width="20">
                                                                        @break

                                                                        @case('MERAH')
                                                                            <img src="{{ asset('icon-events/red-card.png') }}"
                                                                                width="20">
                                                                        @break

                                                                        @case('PERGANTIAN MASUK')
                                                                            <img src="{{ asset('icon-events/triangle-up.png') }}"
                                                                                width="20">
                                                                        @break

                                                                        @case('PERGANTIAN KELUAR')
                                                                            <img src="{{ asset('icon-events/triangle-down.png') }}"
                                                                                width="20">
                                                                        @break

                                                                        @default
                                                                    @endswitch
                                                                </td>
                                                                <td>'{{ $e->waktu }}</td>
                                                                <td></td>
                                                                <td></td>
                                                            @endif
                                                            @if ($e->tim_id == $pertandingan->timTamu->id)
                                                                <td></td>
                                                                <td></td>
                                                                <td>'{{ $e->waktu }}</td>
                                                                <td>
                                                                    @switch($e->peristiwa)
                                                                        @case('GOL')
                                                                            <img src="{{ asset('icon-events/ball.png') }}"
                                                                                width="20">
                                                                        @break

                                                                        @case('KUNING')
                                                                            <img src="{{ asset('icon-events/yellow-card.png') }}"
                                                                                width="20">
                                                                        @break

                                                                        @case('MERAH')
                                                                            <img src="{{ asset('icon-events/red-card.png') }}"
                                                                                width="20">
                                                                        @break

                                                                        @case('PERGANTIAN MASUK')
                                                                            <img src="{{ asset('icon-events/triangle-up.png') }}"
                                                                                width="20">
                                                                        @break

                                                                        @case('PERGANTIAN KELUAR')
                                                                            <img src="{{ asset('icon-events/triangle-down.png') }}"
                                                                                width="20">
                                                                        @break

                                                                        @default
                                                                    @endswitch
                                                                </td>
                                                                <td>[{{ $e->pemain->no_punggung }}]
                                                                    {{ $e->pemain->nama_pemain }} -
                                                                    {{ $e->pemain->nama_lengkap }}</td>
                                                            @endif
                                                            <td>
                                                                <div class="d-flex gap-2 justify-content-center">
                                                                    <div class="edit">
                                                                        {{-- <button class="btn btn-sm btn-warning edit-item-btn"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#showModalEvent{{ $e->id }}" onclick="getPemainEvent('#tim_id_update{{ $loop->iteration }}', '#target-select-update{{ $loop->iteration }}', '{{ $e->id }}', '{{ $e->tim_id }}')">Edit</button> --}}
                                                                    </div>
                                                                    <div class="remove">
                                                                        <form
                                                                            action="{{ route('match_events.destroy', $e->id) }}"
                                                                            method="post" class="d-inline">
                                                                            @csrf
                                                                            @method('DELETE')
                                                                            <button
                                                                                class="btn btn-sm btn-danger remove-item-btn"
                                                                                type="submit"
                                                                                onclick="return confirm('Ingin menghapus data?')">Delete</button>
                                                                        </form>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <div class="modal fade" id="showModalEvent{{ $e->id }}"
                                                            tabindex="-1" aria-labelledby="exampleModalLabel"
                                                            aria-hidden="true">
                                                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                                                <div class="modal-content">
                                                                    <div class="modal-header bg-light p-3">
                                                                        <h5 class="modal-title" id="exampleModalLabel">
                                                                            Update Event</h5>
                                                                        <button type="button" class="btn-close"
                                                                            data-bs-dismiss="modal" aria-label="Close"
                                                                            id="close-modal"></button>
                                                                    </div>
                                                                    <form class="tablelist-form" autocomplete="off"
                                                                        action="{{ route('match_events.update', $e->id) }}"
                                                                        method="POST">
                                                                        @csrf
                                                                        @method('PUT')
                                                                        <div class="modal-body">
                                                                            <div class="row">
                                                                                <div class="row">
                                                                                    <div class="col-md-6">
                                                                                        <div class="mb-3">
                                                                                            <label
                                                                                                for="tim_id_update{{ $loop->iteration }}"
                                                                                                class="form-label">TIM</label>
                                                                                            <input type="hidden"
                                                                                                name="march_detail_id"
                                                                                                value="{{ $pertandingan->id }}"
                                                                                                readonly>
                                                                                            <select name="tim_id"
                                                                                                id="tim_id_update{{ $loop->iteration }}"
                                                                                                class="form-control"
                                                                                                onchange="getPemainEvent('#tim_id_update{{ $loop->iteration }}', '#target-select-update{{ $loop->iteration }}', '{{ $e->id }}')"
                                                                                                required>
                                                                                                <option value=""
                                                                                                    selected disabled>-Pilih
                                                                                                    Tim-</option>
                                                                                                <option
                                                                                                    value="{{ $pertandingan->tuanRumah->id }}"
                                                                                                    {{ $e->tim_id == $pertandingan->tuanRumah->id ? 'selected' : '' }}>
                                                                                                    {{ $pertandingan->tuanRumah->nama_tim }}
                                                                                                </option>
                                                                                                <option
                                                                                                    value="{{ $pertandingan->timTamu->id }}"
                                                                                                    {{ $e->tim_id == $pertandingan->timTamu->id ? 'selected' : '' }}>
                                                                                                    {{ $pertandingan->timTamu->nama_tim }}
                                                                                                </option>
                                                                                            </select>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-md-6">
                                                                                        <div class="mb-3">
                                                                                            <label for="peristiwa"
                                                                                                class="form-label">Peristiwa</label>
                                                                                            <select name="peristiwa"
                                                                                                id="peristiwa"
                                                                                                class="form-control"
                                                                                                required>
                                                                                                <option value=""
                                                                                                    selected disabled>-Pilih
                                                                                                    Peristiwa-</option>
                                                                                                <option
                                                                                                    value="PERGANTIAN MASUK"
                                                                                                    {{ $e->peristiwa == 'PERGANTIAN MASUK' ? 'selected' : '' }}>
                                                                                                    Pergantian Pemain Masuk
                                                                                                </option>
                                                                                                <option
                                                                                                    value="PERGANTIAN KELUAR"
                                                                                                    {{ $e->peristiwa == 'PERGANTIAN KELUAR' ? 'selected' : '' }}>
                                                                                                    Pergantian Pemain Keluar
                                                                                                </option>
                                                                                                <option value="GOL"
                                                                                                    {{ $e->peristiwa == 'GOL' ? 'selected' : '' }}>
                                                                                                    Gol</option>
                                                                                                <option value="KUNING"
                                                                                                    {{ $e->peristiwa == 'KUNING' ? 'selected' : '' }}>
                                                                                                    Kartu Kuning</option>
                                                                                                <option value="MERAH"
                                                                                                    {{ $e->peristiwa == 'MERAH' ? 'selected' : '' }}>
                                                                                                    Kartu Merah</option>
                                                                                            </select>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row">
                                                                                    <div class="col-md-6">
                                                                                        <div class="mb-3">
                                                                                            <label for="pemain_id"
                                                                                                class="form-label">Pemain</label>
                                                                                            <div
                                                                                                id="target-select-update{{ $loop->iteration }}">
                                                                                                <select name="pemain_id"
                                                                                                    id="pemain_id"
                                                                                                    class="form-control"
                                                                                                    required>
                                                                                                    <option value=""
                                                                                                        selected disabled>
                                                                                                        -Pilih Pemain-
                                                                                                    </option>

                                                                                                </select>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-md-6">
                                                                                        <div class="mb-3">
                                                                                            <label for="waktu"
                                                                                                class="form-label">Waktu</label>
                                                                                            <input type="text"
                                                                                                name="waktu"
                                                                                                id="waktu"
                                                                                                class="form-control"
                                                                                                value="{{ $e->waktu }}"
                                                                                                placeholder="Menit Pertandingan"
                                                                                                required>
                                                                                        </div>

                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="modal-footer">
                                                                            <div class="hstack gap-2 justify-content-end">
                                                                                <button type="button"
                                                                                    class="btn btn-light"
                                                                                    data-bs-dismiss="modal">Close</button>
                                                                                <button type="submit"
                                                                                    class="btn btn-success">Update</button>
                                                                                <!-- <button type="button" class="btn btn-success" id="edit-btn">Update</button> -->
                                                                            </div>
                                                                        </div>
                                                                    </form>
                                                                </div>

                                                            </div>
                                                        </div>
                                                        @empty
                                                            <tr>
                                                                <td colspan="8">No Data Found</td>
                                                            </tr>
                                                        @endforelse
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div><!-- end card -->
                    </div><!-- end col -->
                </div><!-- end row -->
            </div><!-- end col -->
        </div>
        <!-- end row -->

        
        @include('backend.pertandingan.component.matchDetail.editSkor')

        @include('backend.pertandingan.component.matchDetail.editDetail')

        @include('backend.pertandingan.component.matchDetail.editEvent')

        @include('backend.pertandingan.component.matchDetail.editLineup')

        
    @endsection
    @push('scripts')
        <script src="{{ asset('js/jquery-3.3.1.min.js') }}"></script>
        <script>
            function getPemainSquad() {
                let tim_id = $("#tim_id_line_up").val();

                $.ajax({
                    url: "{{ route('pemain.getPemain.api') }}", // Ganti dengan URL tempat Anda memproses data
                    type: "POST",
                    header: {
                        _token: "{{ csrf_token() }}"
                    },
                    data: {
                        tim_id: tim_id,
                        pertandingan_id: "{{ $pertandingan->id }}",
                    },
                    success: function(res) {
                        // console.log(res);
                        $('#tim-target').html("");
                        $('#tim-target').append(res.html);
                        $('#count-player').html("");
                        $('#count-player').append('<input type="hidden" name="count-player" value="' + res.count +
                            '">');
                    }
                });
            }

            function getPemainEvent(id, target, match_id = null, selected_id = null) {
                let tim_id = $(id).val();
                $.ajax({
                    url: "{{ route('pemain.getPemainEvent.api') }}", // Ganti dengan URL tempat Anda memproses data
                    type: "GET",
                    header: {
                        _token: "{{ csrf_token() }}"
                    },
                    data: {
                        match_id: match_id,
                        tim_id: selected_id ? selected_id : tim_id,
                        pertandingan_id: "{{ $pertandingan->id }}",
                    },
                    success: function(res) {
                        console.log(res.html);
                        $(target).html("");
                        $(target).append(res.html);
                    }
                });
            }
        </script>
    @endpush
