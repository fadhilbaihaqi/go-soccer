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
                                        <buttton class="btn btn-danger btn-sm" data-bs-toggle="modal" id="selesai-btn"
                                            data-bs-target="#showModalSelesai">Selesai</buttton>
                                        <buttton class="btn btn-success btn-sm" data-bs-toggle="modal" id="skor-btn"
                                            data-bs-target="#showModalSkor">Input Skor</buttton>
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
                                                        {{-- <th>Menit</th> --}}
                                                        {{-- <th>Status</th> --}}
                                                        <th>Waktu</th>
                                                        {{-- <th>Status</th> --}}
                                                        {{-- <th>Menit</th> --}}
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

        {{-- Modal Selesai --}}
        <div class="modal fade" id="showModalSelesai" tabindex="-1" aria-labelledby="showModalSelesai" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light p-3">
                        <h5 class="modal-title" id="exampleModalLabel">Pertandingan Selesai?</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                            id="close-modal"></button>
                    </div>
                    <form action="{{ route('pertandingan.update.result', ['id' => $pertandingan->id]) }}" method="POST"
                        class="d-inline">
                        @csrf
                        <input type="hidden" name="skor_tuan_rumah" value="{{ $pertandingan->skor_tuan_rumah }}">
                        <input type="hidden" name="skor_tamu" value="{{ $pertandingan->skor_tamu }}">
                        <h4 class="p-5 text-center">
                            Pastikan skor sudah benar, karena akan menghitung ke point table turnamen ini!
                        </h4>
                        <div class="modal-footer">
                            <button class="btn btn-danger" type="submit">Selesai
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        {{-- End Modal Selesai --}}

        {{-- Modal Skor --}}
        <div class="modal fade" id="showModalSkor" tabindex="-1" aria-labelledby="showModalSkor" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light p-3">
                        <h5 class="modal-title" id="exampleModalLabel">Update Data</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                            id="close-modal"></button>
                    </div>
                    <form class="tablelist-form" autocomplete="off"
                        action="{{ route('pertandingan.update.skor', $pertandingan->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-lg-5">
                                    <div class="row">
                                        <div class="col">
                                            <h3 class="text-center">Home Tim</h3>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <img class="rounded"
                                                src="{{ asset('storage/' . $pertandingan->tuanRumah->logo) }}" width="50"
                                                height="50">
                                        </div>
                                        <div class="col-lg-6">
                                            <input type="text" name="skor_tuan_rumah"
                                                value="{{ $pertandingan->skor_tuan_rumah }}"
                                                class="form-control form-control-lg">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-2">
                                    <h3 class="text-center mt-5">VS</h3>
                                </div>
                                <div class="col-lg-5">
                                    <div class="row">
                                        <div class="col">
                                            <h3 class="text-center">Away Tim</h3>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <input type="text" name="skor_tamu" value="{{ $pertandingan->skor_tamu }}"
                                                class="form-control form-control-lg">
                                        </div>
                                        <div class="col-lg-6">
                                            <img class="rounded" src="{{ asset('storage/' . $pertandingan->timTamu->logo) }}"
                                                width="50" height="50">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <div class="hstack gap-2 justify-content-end">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-success">Update</button>
                                <!-- <button type="button" class="btn btn-success" id="edit-btn">Update</button> -->
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        {{-- End Modal Skor --}}

        {{-- Modal Edit Detail --}}
        <div class="modal fade" id="showModal" tabindex="-1" aria-labelledby="showModal" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light p-3">
                        <h5 class="modal-title" id="exampleModalLabel">Update Data</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                            id="close-modal"></button>
                    </div>
                    <form class="tablelist-form" autocomplete="off"
                        action="{{ route('pertandingan.update.detail', $pertandingan->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">

                            <div class="row">
                                <h4>Match Report</h4>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="stadion" class="form-label">Stadion <sup><span
                                                        class="text-danger">*</span></sup></label>
                                            <input type="text" id="stadion" name="stadion" class="form-control"
                                                value="{{ $pertandingan->stadion }}" placeholder="Masukan nama stadion" />
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="penonton" class="form-label">Jumlah Penonton</label>
                                            <input type="number" id="penonton" name="penonton" class="form-control"
                                                value="{{ $pertandingan->matchDetail->penonton }}"
                                                placeholder="Masukan Penonton" />
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="wasit" class="form-label">Wasit <sup><span
                                                        class="text-danger">*</span></sup></label>
                                            <input type="text" id="wasit" name="wasit" class="form-control"
                                                value="{{ $pertandingan->matchDetail->wasit }}"
                                                placeholder="Masukan Wasit" />
                                            <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="assisten_wasit_1" class="form-label">Assisten Wasit 1</label>
                                            <input type="text" id="assisten_wasit_1" name="assisten_wasit_1"
                                                value="{{ $pertandingan->matchDetail->assisten_wasit_1 }}"
                                                class="form-control" placeholder="Masukan Assisten Wasit 1" />
                                            <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="assisten_wasit_2" class="form-label">Assisten Wasit 2</label>
                                            <input type="text" id="assisten_wasit_2" name="assisten_wasit_2"
                                                value="{{ $pertandingan->matchDetail->assisten_wasit_2 }}"
                                                class="form-control" placeholder="Masukan Assisten Wasit 2" />
                                            <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="wasit_cadangan" class="form-label">Wasit Cadangan</label>
                                            <input type="text" id="wasit_cadangan" name="wasit_cadangan"
                                                value="{{ $pertandingan->matchDetail->wasit_cadangan }}" class="form-control"
                                                placeholder="Masukan Wasit Cadangan" />
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="jersey_home" class="form-label">Jersey Tuan Rumah <sup><span
                                                        class="text-danger">*</span></sup></label>
                                            <input type="text" id="jersey_home" name="jersey_home"
                                                value="{{ $pertandingan->matchDetail->jersey_home }}" class="form-control"
                                                placeholder="Jersey Tuan Rumah" />
                                            <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="jersey_away" class="form-label">Jersey Tim Tamu <sup><span
                                                        class="text-danger">*</span></sup></label>
                                            <input type="text" id="jersey_away" name="jersey_away"
                                                value="{{ $pertandingan->matchDetail->jersey_away }}" class="form-control"
                                                placeholder="Jersey Tim Tamu" />
                                            <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="penilai_wasit" class="form-label">Penilai Wasit</label>
                                            <input type="text" id="penilai_wasit" name="penilai_wasit"
                                                value="{{ $pertandingan->matchDetail->penilai_wasit }}" class="form-control"
                                                placeholder="Masukan Penilai Wasit" />
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="match_commisioner" class="form-label">Match Commisioner</label>
                                            <input type="text" id="match_commisioner" name="match_commisioner"
                                                value="{{ $pertandingan->matchDetail->match_commisioner }}"
                                                class="form-control" placeholder="Masukan Match Commisioner" />
                                            <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="general_coordinator" class="form-label">General Coordinator</label>
                                            <input type="text" id="general_coordinator" name="general_coordinator"
                                                value="{{ $pertandingan->matchDetail->general_coordinator }}"
                                                class="form-control" placeholder="Masukan General Coordinator" />
                                            <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="media_officer" class="form-label">Media Officer</label>
                                            <input type="text" id="media_officer" name="media_officer"
                                                value="{{ $pertandingan->matchDetail->media_officer }}" class="form-control"
                                                placeholder="Masukan Media Officer" />
                                            <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="first_half" class="form-label">Addtional Half Time</label>
                                            <input type="number" id="first_half" name="first_half"
                                                value="{{ $pertandingan->matchDetail->first_half }}" class="form-control"
                                                placeholder="Addtional Half Time" />
                                            <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="second_half" class="form-label">Addtional Full Time</label>
                                            <input type="number" id="second_half" name="second_half"
                                                value="{{ $pertandingan->matchDetail->second_half }}" class="form-control"
                                                placeholder="Addtional Full Time" />
                                            <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="suhu" class="form-label">Suhu</label>
                                            <input type="number" id="suhu" name="suhu" class="form-control"
                                                value="{{ $pertandingan->matchDetail->suhu }}" placeholder="Masukan Suhu" />
                                            <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="cuaca" class="form-label">Cuaca</label>
                                            <input type="number" id="cuaca" name="cuaca" class="form-control"
                                                value="{{ $pertandingan->matchDetail->cuaca }}"
                                                placeholder="Masukan Cuaca" />
                                            <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <div class="hstack gap-2 justify-content-end">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-success">Update</button>
                                <!-- <button type="button" class="btn btn-success" id="edit-btn">Update</button> -->
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        {{-- End Modal Edit Detail --}}

        {{-- Modal Event Event --}}
        <div class="modal fade" id="showModalEvent" tabindex="-1" aria-labelledby="showModalEvent" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light p-3">
                        <h5 class="modal-title" id="exampleModalLabel">Event</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                            id="close-modal"></button>
                    </div>
                    <form class="tablelist-form" autocomplete="off" action="{{ route('match_events.store') }}"
                        method="POST">
                        @csrf
                        <div class="modal-body">

                            <div class="row">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="tim_id" class="form-label">TIM</label>
                                            <input type="hidden" value="{{ $pertandingan->id }}" name="pertandingan_id"
                                                readonly>
                                            <select name="tim_id" id="tim_id" class="form-control"
                                                onchange="getPemainEvent('#tim_id', '#target-select')" required>
                                                <option value="" selected disabled>-Pilih Tim-</option>
                                                <option value="{{ $pertandingan->tuanRumah->id }}">
                                                    {{ $pertandingan->tuanRumah->nama_tim }}</option>
                                                <option value="{{ $pertandingan->timTamu->id }}">
                                                    {{ $pertandingan->timTamu->nama_tim }}</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="peristiwa" class="form-label">Peristiwa</label>
                                            <select name="peristiwa" id="peristiwa" class="form-control" required>
                                                <option value="" selected disabled>-Pilih Peristiwa-</option>
                                                <option value="PERGANTIAN MASUK">Pergantian Pemain Masuk</option>
                                                <option value="PERGANTIAN KELUAR">Pergantian Pemain Keluar</option>
                                                <option value="GOL">Gol</option>
                                                <option value="KUNING">Kartu Kuning</option>
                                                <option value="MERAH">Kartu Merah</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="pemain_id" class="form-label">Pemain</label>
                                            <div id="target-select">
                                                <select name="pemain_id" id="pemain_id" class="form-control" required>
                                                    <option value="" selected disabled>-Pilih Pemain-</option>

                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="waktu" class="form-label">Waktu</label>
                                            <input type="text" name="waktu" id="waktu" class="form-control"
                                                placeholder="Menit Pertandingan" required>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <div class="hstack gap-2 justify-content-end">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-success">Save</button>
                                <!-- <button type="button" class="btn btn-success" id="edit-btn">Update</button> -->
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        {{-- End Modal Event Event --}}

        {{-- Modal Event Event --}}
        <div class="modal fade" id="showModalLineUp" tabindex="-1" aria-labelledby="showModalLineUp" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light p-3">
                        <h5 class="modal-title" id="exampleModalLabel">Line Up</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                            id="close-modal"></button>
                    </div>
                    <form class="tablelist-form" autocomplete="off" action="{{ route('lineup.store') }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="row">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div id="count-player"></div>
                                        <input type="hidden" value="{{ $pertandingan->id }}" name="pertandingan_id">
                                        <div class="mb-3">
                                            <label for="tim_id_line_up" class="form-label">TIM</label>
                                            <select name="tim_id_line_up" id="tim_id_line_up" class="form-control"
                                                onchange="getPemainSquad()" required>
                                                <option value="" selected disabled>-Pilih Tim-</option>
                                                <option value="{{ $pertandingan->tuanRumah->id }}">
                                                    {{ $pertandingan->tuanRumah->nama_tim }}</option>
                                                <option value="{{ $pertandingan->timTamu->id }}">
                                                    {{ $pertandingan->timTamu->nama_tim }}</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-4 fw-bold">Nama Pemain - Nama Punggung</div>
                                    <div class="col-lg-4 fw-bold text-center">Line Up</div>
                                    <div class="col-lg-4 fw-bold text-center">Substitution</div>
                                </div>
                                <hr>
                                <div id="tim-target">
                                    <h4 class="text-center">No Data</h4>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <div class="hstack gap-2 justify-content-end">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-success">Update</button>
                                <!-- <button type="button" class="btn btn-success" id="edit-btn">Update</button> -->
                            </div>

                        </div>
                    </form>
                </div>
            </div>
        </div>
        {{-- End Modal Event Event --}}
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
