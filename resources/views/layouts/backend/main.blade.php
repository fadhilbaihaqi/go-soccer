<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg"
    data-sidebar-image="none" data-preloader="disable">

<head>

    <meta charset="utf-8" />
    <title>Go Soccer Administrator</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
    <meta content="Themesbrand" name="author" />
    <!-- App favicon -->
    <link rel="icon" href="{{ asset('images/favicon.ico') }}" type="image/png">

    <!-- Layout config Js -->
    <script src="{{ asset('js/backend/layout.js') }}"></script>
    <!-- Bootstrap Css -->
    <link href="{{ asset('css/backend/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="{{ asset('css/backend/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="{{ asset('css/backend/app.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- custom Css-->
    <link href="{{ asset('css/backend/custom.min.css') }}" rel="stylesheet" type="text/css" />

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.8.1/font/bootstrap-icons.min.css">

</head>

<body>

    <!-- Begin page -->
    <div id="layout-wrapper">

        @include('layouts.backend.header')

        <!-- removeNotificationModal -->
        <div id="removeNotificationModal" class="modal fade zoomIn" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                            id="NotificationModalbtn-close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mt-2 text-center">
                            <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop"
                                colors="primary:#f7b84b,secondary:#f06548" style="width:100px;height:100px"></lord-icon>
                            <div class="mt-4 pt-2 fs-15 mx-4 mx-sm-5">
                                <h4>Are you sure ?</h4>
                                <p class="text-muted mx-4 mb-0">Are you sure you want to remove this Notification ?</p>
                            </div>
                        </div>
                        <div class="d-flex gap-2 justify-content-center mt-4 mb-2">
                            <button type="button" class="btn w-sm btn-light" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn w-sm btn-danger" id="delete-notification">Yes, Delete
                                It!</button>
                        </div>
                    </div>

                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- ========== App Menu ========== -->
        @include('layouts.backend.sidebar')
        <!-- Left Sidebar End -->
        <!-- Vertical Overlay-->
        <div class="vertical-overlay"></div>

        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid">

                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                <h4 class="mb-sm-0">{{ $title }}</h4>

                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Pages</a></li>
                                        <li class="breadcrumb-item active">{{ $title }}</li>
                                    </ol>
                                </div>

                            </div>
                        </div>
                    </div>
                    <!-- end page title -->

                </div>
                <!-- container-fluid -->
                <div class="row">
                    <div class="col-lg-12">
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible shadow fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif
                        @if (session('error'))
                            <!-- Danger Alert -->
                            <div class="alert alert-danger alert-dismissible shadow fade show" role="alert">
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        @yield('content')
                        <!-- end col -->
                    </div>
                    <!-- end col -->
                </div>
            </div>
            <!-- end main content-->
            @include('layouts.backend.footer')
        </div>

    </div>
    <!-- END layout-wrapper -->



    <!--start back-to-top-->
    <button onclick="topFunction()" class="btn btn-danger btn-icon" id="back-to-top">
        <i class="ri-arrow-up-line"></i>
    </button>
    <!--end back-to-top-->

    <!--preloader-->
    @include('layouts.backend.preloader')

    <!-- Theme Settings -->
    @include('layouts.backend.themeSetting')

    <!-- JAVASCRIPT -->
    <script src="{{ asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/libs/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ asset('assets/libs/node-waves/waves.min.js') }}"></script>
    <script src="{{ asset('assets/libs/feather-icons/feather.min.js') }}"></script>
    <script src="{{ asset('assets/libs/prismjs/prism.js') }}"></script>
    <script src="{{ asset('assets/libs/list.js/list.min.js') }}"></script>
    <script src="{{ asset('assets/libs/list.pagination.js/list.pagination.min.js') }}"></script>

    <!-- listjs init -->
    <script src="{{ asset('js/backend/pages/listjs.init.js') }}"></script>
    <script src="{{ asset('js/backend/pages/plugins/lord-icon-2.1.0.js') }}"></script>
    <script src="{{ asset('js/backend/plugins.js') }}"></script>

    <!-- App js -->
    <script src="{{ asset('js/backend/app.js') }}"></script>

    {{-- SCRIPT ADD PEMAIN --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const nextStepButton = document.getElementById('add-next-step');
            const prevStepButton = document.getElementById('add-prev-step');
            const submitButton = document.getElementById('add-submit-btn');
            const steps = document.querySelectorAll('.step-add');
            let currentStep = 0;

            function validateStep(step) {
                let isValid = true;
                const requiredFields = steps[step].querySelectorAll('.required');

                requiredFields.forEach(function(field) {
                    if (!field.value) {
                        isValid = false;
                        field.classList.add('is-invalid');
                    } else {
                        field.classList.remove('is-invalid');
                    }
                });

                return isValid;
            }

            nextStepButton.addEventListener('click', function() {
                if (validateStep(currentStep)) {
                    if (currentStep < steps.length - 1) {
                        steps[currentStep].style.display = 'none';
                        currentStep++;
                        steps[currentStep].style.display = 'block';
                        prevStepButton.style.display = 'inline-block';
                    }
                    if (currentStep === steps.length - 1) {
                        nextStepButton.style.display = 'none';
                        submitButton.style.display = 'inline-block';
                    }
                }
            });

            prevStepButton.addEventListener('click', function() {
                if (currentStep > 0) {
                    steps[currentStep].style.display = 'none';
                    currentStep--;
                    steps[currentStep].style.display = 'block';
                    nextStepButton.style.display = 'inline-block';
                    submitButton.style.display = 'none';
                }
                if (currentStep === 0) {
                    prevStepButton.style.display = 'none';
                }
            });

            submitButton.addEventListener('click', function(event) {
                if (!validateStep(currentStep)) {
                    event.preventDefault();
                }
            });
        });
    </script>

    @stack('scripts')
</body>

</html>
