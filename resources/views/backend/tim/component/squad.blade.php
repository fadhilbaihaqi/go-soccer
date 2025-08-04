<div class="tab-pane fade" id="projects" role="tabpanel">
    @if ($tim->user->id == auth()->user()->id)
        <div class="d-flex my-2">
            <div class="flex-shrink-0">
                <a href="javascript:void(0);" class="btn btn-outline-success" data-bs-toggle="modal"
                    data-bs-target="#showModal"><i class="ri-add-fill align-bottom"></i> Tambah pemain</a>
            </div>
            @include('backend.pemain.component.add')
        </div>
    @endif
    <div class="card">
        <div class="card-body">
            <!-- Nav tabs -->

            <ul class="nav nav-pills nav-custom-outline nav-primary mb-3" role="tablist">
                @foreach ($tabColumn as $key => $val)
                    <li class="nav-item waves-effect waves-light" role="presentation">
                        <a class="nav-link {{ $val->class }}" data-bs-toggle="tab"
                            href="#border-nav-{{ $key }}" role="tab"
                            aria-selected="false">{{ $val->label }}</a>
                    </li>
                @endforeach

            </ul>

            <!-- Tab content -->
            <div class="tab-content text-muted">
                @foreach ($tabColumn as $key => $val)
                    @php
                        $playersData = $key == 'all-player' ? $tim->pemain : $pemainByAgeGroup[$key];
                    @endphp
                    <div class="tab-pane {{ $val->tabContentClass }}" id="border-nav-{{ $key }}"
                        role="tabpanel">
                        <div class="row">
                            @forelse ($playersData as $p)
                                <div class="col-xxl-4 col-sm-6">
                                    <div class="card profile-project-card profile-project-primary">
                                        <a href="javascript:void(0);" data-bs-toggle="modal"
                                            data-bs-target="#loginModals{{ $p->id }}">
                                            <div class="card-body p-4">
                                                <div class="d-flex">
                                                    @if ($p->foto != null && Storage::disk('public')->exists($p->foto))
                                                        <img src="{{ asset('storage/' . $p->foto) }}"
                                                            alt="{{ ucwords($p->nama_lengkap) }}"
                                                            class="img-thumbnail rounded-circle me-4"
                                                            style="width: 80px;">
                                                    @elseif ($p->foto && filter_var($p->foto, FILTER_VALIDATE_URL))
                                                        <img src="{{ $p->foto }}"
                                                            alt="{{ ucwords($p->nama_lengkap) }}"
                                                            class="img-thumbnail rounded-circle me-4"
                                                            style="width: 80px;">
                                                    @else
                                                        <img src="{{ asset('assets/default.png') }}"
                                                            alt="{{ ucwords($p->nama_lengkap) }}"
                                                            class="img-thumbnail rounded-circle me-4"
                                                            style="width: 80px;">
                                                    @endif
                                                    <div class="flex-grow-1 text-muted overflow-hidden">
                                                        <h5 class="fs-14 text-truncate">{{ ucwords($p->nama_lengkap) }}
                                                        </h5>
                                                        <p class="text-muted text-truncate mb-0">Posisi : <span
                                                                class="fw-semibold text-dark">{{ $p->posisi }}</span>
                                                        </p>
                                                        <p class="text-muted text-truncate mb-0">Join Date : <span
                                                                class="fw-semibold text-dark">{{ date('d F Y', strtotime($p->created_at)) }}</span>
                                                        </p>
                                                    </div>
                                                    <div class="flex-shrink-0 ms-2">
                                                        <div class="badge badge-soft-primary fs-10">Pemain</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                        @if ($tim->user->id == auth()->user()->id)
                                            <div class="d-flex justify-content-end p-3 p-3">
                                                <button type="button"
                                                    class="btn rounded-pill btn-sm btn-warning waves-effect waves-light me-1"
                                                    data-bs-toggle="modal" data-bs-target="#showModalEdit"
                                                    onclick="getDataPemain('{{ $p->id }}')">
                                                    <i class="ri-pencil-line"></i>
                                                </button>
                                                <form action="{{ route('pemain.destroy', $p->id) }}" method="post"
                                                    class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="btn rounded-pill btn-sm btn-danger waves-effect waves-light"
                                                        onclick="return confirm('Ingin menghapus data?')">
                                                        <i class="ri-delete-bin-line"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="p-4">
                                    <h1 class="text-muted text-center">No Data</h1>
                                    <p class="text-muted text-center">Silahkan tambah pemain!</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                @endforeach


            </div>
        </div>
    </div>
    @include('backend.tim.component.modal_squad')
    @if ($tim->user->id == auth()->user()->id)
        <div class="modal fade" id="showModalEdit" tabindex="-1" aria-labelledby="exampleModalLabelEdit"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light p-3">
                        <h5 class="modal-title" id="exampleModalLabelEdit">Edit Data</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                            id="close-modal"></button>
                    </div>

                    @include('backend.pemain.component.edit')
                </div>
            </div>
        </div>
        {{-- @foreach ($tim->pemain as $p)
                <div class="modal fade" id="showModal{{ $p->id }}" tabindex="-1"
                    aria-labelledby="exampleModalLabel{{ $p->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content">
                            <div class="modal-header bg-light p-3">
                                <h5 class="modal-title" id="exampleModalLabel{{ $p->id }}">Edit Data</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                                    id="close-modal"></button>
                            </div>

                            @include('backend.pemain.component.edit')
                        </div>
                    </div>
                </div>
            @endforeach --}}
    @endif
    <!--end card-body-->
</div>
<!--end card-->
</div>
@push('scripts')
    <script src="{{ asset('js/jquery-3.3.1.min.js') }}"></script>


    <script>
        const fields = [
            'nama_lengkap', 'jenis_kelamin', 'kota_lahir', 'negara_lahir', 'nama_punggung',
            'kaki_preferensi', 'tanggal_lahir', 'posisi', 'kebangsaan', 'no_punggung',
            'tinggi', 'berat', 'age_groups', 'no_hp', 'email', 'id_card'
        ];

        function getDataPemain(id) {
            $.ajax({
                url: "{{ route('pemain.detail.api') }}",
                type: "POST",
                header: {
                    _token: "{{ csrf_token() }}"
                },
                data: {
                    id: id,
                },
                success: function(res) {
                    // console.log(res);

                    clearInput();
                    setInput(res);

                }
            });

        }

        function clearInput() {


            fields.forEach(field => {
                $(`#${field}_edit`).val('');
            });


            $('#id-card-file').html("");
            $('#foto_file').html("");
            $('#akta_kelahiran_file').html("");
            $('#ijazah_file').html("");
            $('#surat_keterangan_file').html("");
            $('#perjanjian_amatir_file').html("");
        }

        function setInput(res) {

            fields.forEach(field => {
                $(`#${field}_edit`).val(res.data[field] || '');
            });

            const fileFields = [{
                    key: 'foto',
                    container: 'foto_file'
                },
                {
                    key: 'file_id_card',
                    container: 'id-card-file'
                },
                {
                    key: 'akta_kelahiran',
                    container: 'akta_kelahiran_file'
                },
                {
                    key: 'kartu_keluarga',
                    container: 'kartu_keluarga_file'
                },
                {
                    key: 'ijazah',
                    container: 'ijazah_file'
                },
                {
                    key: 'surat_keterangan',
                    container: 'surat_keterangan_file'
                },
                {
                    key: 'perjanjian_amatir',
                    container: 'perjanjian_amatir_file'
                }
            ];

            fileFields.forEach(({
                key,
                container
            }) => {
                setFileDisplay(res.data[key], `#${container}`);
            });

            setFormAction(res.data.id);
        }

        function setFileDisplay(fileUrl, container) {
            $(container).html("");
            if (!fileUrl) return;

            const fileExtension = fileUrl.split('.').pop().toLowerCase();
            const imageExtensions = ['jpg', 'jpeg', 'png', 'gif'];

            if (imageExtensions.includes(fileExtension)) {
                $(container).html(
                    `<img src="{{ asset('storage/' . '${fileUrl}') }}" alt="File Preview" style="max-width: 100px; max-height: 100px;" />`
                );
                return;
            }
            $(container).html(`<a href="{{ asset('storage/' . '${fileUrl}') }}" target="_blank" class="ms-3">View</a>`);
        }

        function setFormAction(id) {
            $('#edit-form-custom').attr('action', `{{ route('pemain.update.api', '') }}/${id}`);
        }
        $(document).ready(function() {
            $('#edit-submit-btn').on('click', function(event) {
                event.preventDefault();

                const formData = {
                    _token: '{{ csrf_token() }}'
                };

                $("#edit-form input, #edit-form select").each(function() {
                    const name = $(this).attr("id").replace("_edit", "");
                    formData[name] = $(this).val();
                });
                fields.forEach(field => {
                    formData[field] = $(`#${field}_edit`).val();
                });

                formData['tim_id'] = "{{ session('user')->tim_id }}";

                let url = $('#edit-form-custom').attr('action');
                
                $.ajax({
                    url: url,
                    type: 'PUT',
                    data: formData,
                    success: function(response) {
                        // console.log(response);
                        
                        alert('Data berhasil diperbarui');
                        window.location.href = window.location.href;
                    },
                    error: function(xhr) {
                        alert('Terjadi kesalahan saat mengupdate data');
                        // console.log(xhr);

                    }
                });
            });
        });

        function resetForm() {
            const steps = document.querySelectorAll('.step-edit');
            const requiredFields = document.querySelectorAll('.required');
            const nextStepButton = document.getElementById('edit-next-step');
            const prevStepButton = document.getElementById('edit-prev-step');
            const submitButton = document.getElementById('edit-submit-btn');

            // Reset semua input
            requiredFields.forEach(field => {
                field.value = '';
                field.classList.remove('is-invalid');
            });

            // Kembali ke langkah pertama
            steps.forEach(step => step.style.display = 'none');
            steps[0].style.display = 'block';

            // Atur ulang tombol navigasi
            prevStepButton.style.display = 'none';
            nextStepButton.style.display = 'inline-block';
            submitButton.style.display = 'none';

            // Reset indeks langkah
            currentStep = 0;
        }
    </script>
@endpush
