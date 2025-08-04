@extends('layouts.main')
@section('title', 'Login')
{{-- @section('slider')
    <!--Main Slider Start-->
    <div class="inner-banner-header wf100">
        <h1 data-generated="Contact">Login</h1>
        <div class="gt-breadcrumbs">
            <ul>
                <li> <a href="#" class="active"> <i class="fas fa-home"></i> Home </a> </li>
                <li> <a href="#"> Login </a> </li>
            </ul>
        </div>
    </div>
    <!--Main Slider Start-->
@endsection --}}

@section('content')
    <!--Contact Page Start-->
    <div class="container bg-main-front-custom">
        <div class="row justify-content-center mt-5">
            <div class="col-md-6 my-5">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible shadow fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if (session('error'))
                    <!-- Danger Alert -->
                    <div class="alert alert-danger alert-dismissible shadow fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                <div class="card mt-4">

                    <div class="card-body p-4">
                        <div class="text-center mt-2">
                            <img src="{{ asset('images/logo-soccer.png') }}" alt="" width="200">
                            <h5 class="text-primary">Selamat datang!</h5>
                            <p class="text-muted">Silahkan login untuk masuk ke dashboard</p>
                        </div>
                        <div class="p-2 mt-4">
                            <form action="{{ route('login') }}" method="post">
                                @csrf
                                <div class="mb-3">
                                    <label for="username" class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" id="email" placeholder="email@email.com..." required>
                                </div>

                                <div class="mb-3">
                                    {{-- <div class="float-end">
                                        <a href="auth-pass-reset-basic.html" class="text-muted">Forgot password?</a>
                                    </div> --}}
                                    <label class="form-label" for="password-input">Password</label>
                                    <div class="position-relative auth-pass-inputgroup mb-3">
                                        <input type="password" class="form-control pe-5 password-input"
                                            placeholder="********" name="password" id="password-input" required>
                                        <button
                                            class="btn btn-link position-absolute end-0 top-0 text-decoration-none text-muted shadow-none password-addon"
                                            type="button" id="password-addon"><i
                                                class="ri-eye-fill align-middle"></i></button>
                                    </div>
                                </div>

                                {{-- <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="" id="auth-remember-check">
                                    <label class="form-check-label" for="auth-remember-check">Remember me</label>
                                </div> --}}

                                <div class="d-flex align-items-start gap-3 mt-4">
                                    <a href="{{ route('register') }}" class="btn btn-primary text-decoration-none"
                                        data-previous="pills-gen-info-tab">
                                        Register</a>
                                    <button type="submit" class="btn btn-success btn-label right ms-auto nexttab nexttab"
                                        data-nexttab="steparrow-description-info-tab"><i
                                            class="ri-arrow-right-line label-icon align-middle fs-16 ms-2"></i>Login</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <!-- end card body -->
                </div>
            </div>
        </div>
    </div>
    <!--Contact Page End-->

@endsection
