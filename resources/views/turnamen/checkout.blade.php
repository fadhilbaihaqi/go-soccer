@extends('layouts.main')
@section('title', 'Fixtures')
@section('slider')
    <!--Main Slider Start-->
    <div class="inner-banner-header wf100">
        <h1 data-generated="Fixtures">Checkout</h1>
        <div class="gt-breadcrumbs">
            <ul>
                <li> <a href="#" class="active"> <i class="fas fa-home"></i> Home </a> </li>
                <li> <a href="#"> Checkout </a> </li>
            </ul>
        </div>
    </div>
    <!--Main Slider Start-->
@endsection

@section('content')
    <!--Main Content Start-->
    <div class="innerpagebg wf100 bg-main-front-custom">
        <div class="team p-5 bg-main-front-custom">
            <div class="container">
                <div class="row">
                    <div class="col-xxl-12">
                        {{-- <h5 class="mb-3">Custom Tabs Bordered</h5> --}}
                        <div class="card border">
                            <div class="card-body">
                                {{-- <p class="text-muted">Use <code>nav-tabs-custom</code> class to create custom tabs with borders.</p> --}}
                                <!-- Nav tabs -->
                                <ul class="nav nav-tabs nav-tabs-custom nav-danger nav-justified mb-3" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link active" data-bs-toggle="tab" href="#home1" role="tab" aria-selected="true">
                                            IDENTITAS TIM
                                        </a>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link" data-bs-toggle="tab" href="#profile1" role="tab" aria-selected="false" tabindex="-1">
                                            INFO TURNAMEN
                                        </a>
                                    </li>
                                </ul>
                                <!-- Tab panes -->
                                <div class="tab-content text-muted">
                                    <div class="tab-pane active show" id="home1" role="tabpanel">
                                        <div class="table-responsive">
                                            <table class="table align-middle mb-3">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th scope="col">logo</th>
                                                        <th scope="col">Nama Tim</th>
                                                        <th scope="col">Tahun Didirikan</th>
                                                        <th scope="col">Pelatih</th>
                                                        <th scope="col">Asisten Pelatih</th>
                                                        <th scope="col">Stadion</th>
                                                        {{-- <th scope="col">Observers</th> --}}
                                                        {{-- <th scope="col">Analyst</th> --}}
                                                        {{-- <th scope="col">Kit Man</th> --}}
                                                        {{-- <th scope="col">Messeur</th> --}}
                                                        {{-- <th scope="col">Manager Tim</th> --}}
                                                        {{-- <th scope="col">Media Officer</th> --}}
                                                        <th scope="col">Kapten Tim</th>
                                                        {{-- <th scope="col">Pilih Kategori Pemain</th> --}}
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>
                                                            @if ($user->logo != 'default.png' && Storage::disk('public')->exists($user->logo))
                                                                <img class="img-fit-content" src="{{ asset('storage/' . $user->logo) }}" width="100" height="100">
                                                            @elseif ($user->logo && filter_var($user->logo, FILTER_VALIDATE_URL))
                                                                <img src="{{ $user->logo }}" alt="{{ $user->nama_tim }}" class="img-fit-content" width="100" height="100"/>
                                                            @else
                                                                <img class="img-fit-content" src="{{ asset('images/mlogo1.png') }}" width="100" height="100">
                                                            @endif
                                                        </td>
                                                        <td>{{ $user->nama_tim }}</td>
                                                        <td>{{ $user->tahun_didirikan }}</td>
                                                        <td>{{ $user->pelatih }}</td>
                                                        <td>{{ $user->asisten_pelatih }}</td>
                                                        <td>{{ $user->stadion }}</td>
                                                        <td>{{ $user->kapten_tim }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table class="table align-middle mb-0">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th scope="col">Pilih Kategori Pemain</th>
                                                        <th scope="col">Observers</th>
                                                        <th scope="col">Analyst</th>
                                                        <th scope="col">Kit Man</th>
                                                        <th scope="col">Messeur</th>
                                                        <th scope="col">Manager Tim</th>
                                                        <th scope="col">Media Officer</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>
                                                            <select class="form-select" data-trigger name="age_groups" id="age_groups" style="width: auto" required>
                                                                <option value="" selected disabled>Pilih Kategori</option>
                                                                <option value="senior">Senior</option>
                                                                <option value="u23">U-23</option>
                                                                <option value="u21">U-21</option>
                                                                <option value="u18">U-18</option>
                                                                <option value="u16">U-16</option>
                                                                <option value="u14">U-14</option>
                                                                <option value="u12">U-12</option>
                                                                <option value="u10">U-10</option>
                                                                <option value="u8">U-8</option>
                                                            </select>
                                                        </td>
                                                        <td>{{ $user->observers }}</td>
                                                        <td>{{ $user->analyst }}</td>
                                                        <td>{{ $user->kit_man }}</td>
                                                        <td>{{ $user->messeur }}</td>
                                                        <td>{{ $user->manager_tim }}</td>
                                                        <td>{{ $user->media_officer }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            
                                            <!-- end table -->
                                        </div>
                                        <!-- end table responsive -->
                                    </div>
                                    <div class="tab-pane" id="profile1" role="tabpanel">
                                        <div class="table-responsive">
                                            <table class="table align-middle mb-3">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th scope="col">LogoTurnamen</th>
                                                        <th scope="col">Nama Turnamen</th>
                                                        <th scope="col">Jenis Kompetisi</th>
                                                        <th scope="col">Slot Tim</th>
                                                        <th scope="col">Tanggal Mulai</th>
                                                        <th scope="col">Tanggal Selesai</th>
                                                        <th scope="col">Biaya Pendaftaran</th>
                                                        <th scope="col">Prize Pool</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>
                                                            @if ($user->logo != 'default.png' && Storage::disk('public')->exists($user->logo))
                                                                <img class="img-fit-content" src="{{ asset('storage/' . $user->logo) }}" width="100" height="100">
                                                            @elseif ($user->logo && filter_var($user->logo, FILTER_VALIDATE_URL))
                                                                <img src="{{ $user->logo }}" alt="{{ $user->nama_tim }}" class="img-fit-content" width="100" height="100"/>
                                                            @else
                                                                <img class="img-fit-content" src="{{ asset('images/mlogo1.png') }}" width="100" height="100">
                                                            @endif
                                                        </td>
                                                        <td>{{ $turnamen->nama_turnamen }}</td>
                                                        <td>{{ $turnamen->jenisTurnamen->nama_jenis_turnamen }}</td>
                                                        <td>{{ $turnamen->pendaftar->count() }} / {{ $turnamen->jumlah_tim }}</td>
                                                        <td>{{ date('d-m-Y', strtotime($turnamen->tanggal_mulai)) }}</td>
                                                        <td>{{ date('d-m-Y', strtotime($turnamen->tanggal_selesai)) }}</td>
                                                        <td>Rp. {{ number_format($turnamen->biaya, 0, '', '.') }}</td>
                                                        <td>Rp. {{ number_format($turnamen->prize_pool, 0, '', '.') }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <!-- end table -->
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-3 mb-3">
                                    <p style="display: inline; margin-left:;">
                                        Dengan melanjutkan pembayaran, Anda akan mendaftarkan tim Anda untuk
                                        berpartisipasi dalam turnamen (<strong class="fw-bold">{{ $turnamen->nama_turnamen }}</strong>) menggunakan
                                        identitas yang
                                        telah tercantum di atas. Mohon
                                        pastikan bahwa identitas yang Anda daftarkan sesuai dengan yang telah disebutkan
                                        sebelumnya!
                                    </p>
                                    <div class="form-check mt-4">
                                        <input class="form-check-input" type="checkbox" id="exampleCheckbox"
                                            onclick="cekCheckbox()">
                                        <label class="form-check-label" for="exampleCheckbox">Saya telah memeriksa
                                            identitas</label>
                                    </div>
                                    {{-- <div class="d-inline">
                                        <input type="checkbox" name="" id=""
                                            style="vertical-align: middle;">

                                    </div> --}}
                                </div>
                                <div class="d-grid gap-2" >
                                    {{-- <button class="btn btn-primary waves-effect waves-light" type="button">Button</button> --}}
                                    {{-- <button class="btn btn-primary waves-effect waves-light" type="button">Button</button> --}}
                                    @if ($turnamen->tipe_pembayaran == 'astrapay')
                                        <button class="btn btn-danger bg-button-red-custom  waves-effect waves-light" id="submitButton" disabled>Lanjutkan Pembayaran</button>
                                    @elseif ($turnamen->tipe_pembayaran == 'manual')
                                        <button class="btn btn-danger bg-button-red-custom !important waves-effect waves-light" id="submitManualButton" disabled>Lanjutkan Pembayaran</button>
                                    @endif
                                </div>
                            </div><!-- end card-body -->
                        </div><!-- end card -->
                    </div>
                    <!--end col-->
                </div>
            </div>
        </div>
        
    </div>
    <!--Main Content End-->
@endsection

@push('script')
    <script src="{{ asset('js/sweetalert2@11.js') }}"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // Cek apakah tombol submitManualButton ada
            var submitManualButton = document.getElementById("submitManualButton");
            if (submitManualButton) {
                submitManualButton.addEventListener("click", function () {
                    let selectedAgeGroup = document.getElementById("age_groups").value;

                    if (selectedAgeGroup === "") {
                        Swal.fire({
                            icon: "error",
                            title: "Oops...",
                            text: "Silahkan Pilih Kategori Pemain!",
                        });
                        return;
                    }
                    // Redirect ke controller dengan GET request
                    window.location.href =
                        "{{ route('turnamen.turnamen_bayar', $turnamen->id) }}?age_groups=" +
                        selectedAgeGroup;
                });
            }

            // Cek apakah tombol submitButton ada sebelum menambahkan event listener
            var submitButton = document.getElementById("submitButton");
            if (submitButton) {
                submitButton.addEventListener("click", function () {
                    // Mendapatkan nilai inputan
                    const turnamenIdValue = "{{ $turnamen->id }}";
                    const timId = "{{ $user->id }}"; // Mengambil id tim dari user yang sedang login
                    const userIdValue = "{{ auth()->user()->id }}";
                    const hargaValue = "{{ $turnamen->biaya }}";
                    const descriptionValue =
                        "Payment Turnamen {{ $turnamen->nama_turnamen }}";
                    const ageGroups = document.getElementById("age_groups").value;

                    if (ageGroups === "") {
                        Swal.fire({
                            icon: "error",
                            title: "Oops...",
                            text: "Silahkan Pilih Kategori Pemain!",
                        });
                        return;
                    }

                    Swal.fire({
                        title: "Please Wait...",
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        },
                    });

                    // Objek data yang akan dikirim ke server
                    const data = {
                        turnamen_id: turnamenIdValue,
                        user_id: userIdValue,
                        tim_id: timId,
                        harga: hargaValue,
                        description: descriptionValue,
                        age_groups: ageGroups,
                    };

                    // Mengirim data ke server dengan Fetch API
                    fetch("/create/payment-h2h", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                        },
                        body: JSON.stringify(data),
                    })
                        .then((response) => {
                            if (!response.ok) {
                                throw new Error("Network response was not ok");
                            }
                            return response.json(); // Pakai response.json() biar langsung objek
                        })
                        .then((responseData) => {
                            console.log("Response Data", responseData);

                            if (responseData.webRedirectUrl) {
                                window.location.href = responseData.webRedirectUrl;
                            }
                            Swal.close();
                        })
                        .catch((error) => {
                            console.error("Error:", error);
                            Swal.close();
                            Swal.fire({
                                icon: "error",
                                title: "Oops...",
                                text: "Something went wrong!",
                            });
                        });
                });
            }
        }); 
        // Mengambil referensi tombol
        // var submitButton = document.getElementById('submitButton');

        // // // Menambahkan event listener untuk event 'click'
        // submitButton.addEventListener('click', function() {
        // //     // Mengarahkan pengguna ke halaman lain
        //     window.location.href = "{{ route('turnamen.turnamen_bayar', $turnamen->id) }}";
        // });

        // Mengambil referensi tombol
        // var submitButton = document.getElementById('submitButton');

        // Menambahkan event listener untuk event 'click'
        // submitButton.addEventListener('click', function() {
        //     // Mendapatkan nilai inputan
        //     const turnamenIdValue       = '{{ $turnamen->id }}';
        //     const timId                 = '{{ $user->id }}'; // Mengambil id tim dari user yang sedang login
        //     const userIdValue           = '{{ auth()->user()->id }}';
        //     const hargaValue            = '{{ $turnamen->biaya }}';
        //     const descriptionValue      = 'Payment Turnamen {{ $turnamen->nama_turnamen }}';
        //     const ageGroups             = document.getElementById('age_groups').value;
        //     if (ageGroups == "") {
        //         Swal.fire({
        //             icon: "error",
        //             title: "Oops...",
        //             text: "Silahkan Pilih Kategori Pemain!",
        //         });
        //         return;
        //     }

        //     Swal.fire({
        //         title: 'Please Wait...',
        //         allowOutsideClick: false,
        //         showConfirmButton: false,
        //         didOpen: () => {
        //             Swal.showLoading();
        //         }
        //     });
            
        //     // Objek data yang akan dikirim ke server
        //     const data = {
        //         turnamen_id: turnamenIdValue,
        //         user_id: userIdValue,
        //         tim_id: timId,
        //         harga: hargaValue,
        //         description: descriptionValue,
        //         age_groups: ageGroups
        //     };

        //     // Mengirim data ke server dengan Fetch API
        //     fetch("/create/payment-h2h", {
        //             method: 'POST',
        //             headers: {
        //                 'Content-Type': 'application/json'
        //             },
        //             body: JSON.stringify(data)
        //         })
        //         .then(response => {
        //             if (!response.ok) {
        //                 throw new Error('Network response was not ok');
        //             }
        //             return response.text();
        //         })
        //         .then(bodyText => {
        //             const responseData = JSON.parse(bodyText);
        //             console.log("Response Data", responseData);

        //             const webRedirectUrl = responseData.webRedirectUrl;

        //             if (webRedirectUrl) {
        //                 window.location.href = webRedirectUrl;
        //             }
        //             Swal.close();
        //         })
        //         .catch(error => {
        //             console.error('Error:', error);
        //             Swal.close();
        //             Swal.fire({
        //                 icon: "error",
        //                 title: "Oops...",
        //                 text: "Something went wrong!",
        //             });
        //         });
        // });
    </script>
@endpush
