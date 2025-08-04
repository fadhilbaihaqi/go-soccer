<div class="tab-pane fade" id="activities" role="tabpanel">
    <div class="card">
        <div class="card-header align-items-xl-center d-xl-flex">
            <p class="text-muted flex-grow-1 mb-xl-0">Note : Untuk sinkronisasi data dari yooscout ini opsional <i>(for synchronize data from yooscout this is optional)</i></p>
            <div class="d-flex align-items-center">
                @if($tim->yooscout_id)
                    <!-- Form untuk sinkronisasi data Yooscout -->
                    <form method="POST" action="{{ route('tim.sync', ['id' => $tim->id]) }}" id="sync-form">
                        @csrf
                        @method('PUT')
                    </form>
                @endif
            </div>
        </div>
        <div class="card-body">
            <!-- Form untuk Simpan ID YooScout -->
            <form id="yooscout-form" method="POST" action="{{ route('tim.update_yooscout_id', ['id' => $tim->id]) }}" autocomplete="off">
                @csrf
                <div class="row">
                    <div class="col-lg-12">
                        <div class="mb-3">
                            <label for="yooscout_id" class="form-label">Yooscout Id
                                <sup><span class="text-danger">*</span></sup>
                            </label>
                            <input type="text" id="yooscout_id" name="yooscout_id"
                                class="form-control required" 
                                value="{{ $tim->yooscout_id }}" 
                                placeholder="Masukan Yooscout Id" 
                                required />
                            <div class="invalid-feedback">Kolom ini wajib diisi.</div>
                        </div>
                    </div>
                    <div class="hstack col-lg-12 justify-content-end gap-2">
                        <button form="sync-form" type="submit" class="btn btn-info" name="sync" value="1">Sync data</button>
                        <button type="button" class="btn btn-primary" id="save-button">Update yooscout ID</button>
                    </div>
                </div>
            </form>
            
            <!-- Modal Konfirmasi (Hanya untuk Update Yooscout ID) -->
            <div class="modal fade flip" id="confirmationModal" tabindex="-1" role="dialog" aria-labelledby="confirmationModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-body text-center p-5">
                            <p class="text-muted mb-4">For continue please enter your password.</p>
                            <div class="mt-4">
                                    <div class="form-group">
                                        <label for="password">Password:</label>
                                        <input type="password" id="password" name="password" class="form-control" required />
                                        <div id="password-error" class="invalid-feedback">The password field is required.</div>
                                    </div>
                                <div class="hstack gap-2 justify-content-center mt-3">
                                    <button type="button" class="btn btn-warning" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-success" id="confirm-save">Submit</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const saveButton = document.getElementById('save-button');
        const confirmSaveButton = document.getElementById('confirm-save');
        const yooscoutForm = document.getElementById('yooscout-form');
        const passwordInput = document.getElementById('password');
        const confirmationModal = new bootstrap.Modal(document.getElementById('confirmationModal'));
        const loadingIcon = document.getElementById('loading-icon');

        // show modal 
        saveButton.addEventListener('click', function () {
            confirmationModal.show();
        });

        // hide error message
        passwordInput.addEventListener('input', function () {
            if (passwordInput.value.trim() === "") {
                passwordInput.classList.add('is-invalid');
                document.getElementById('password-error').style.display = 'block';
            } else {
                passwordInput.classList.remove('is-invalid');
                document.getElementById('password-error').style.display = 'none';
            }
        });

        // confirm save
        confirmSaveButton.addEventListener('click', function () {
            const password = passwordInput.value.trim();

            // Validasi password 
            if (password === "") {
                passwordInput.classList.add('is-invalid');
                document.getElementById('password-error').style.display = 'block';
                return;
            } else {
                document.getElementById('password-error').style.display = 'none';
            }

            // add hidden input password
            const hiddenPasswordInput = document.createElement('input');
            hiddenPasswordInput.type = 'hidden';
            hiddenPasswordInput.name = 'password';
            hiddenPasswordInput.value = password;
            yooscoutForm.appendChild(hiddenPasswordInput);

            // submit
            yooscoutForm.submit();
        });
    });
</script>
@endpush