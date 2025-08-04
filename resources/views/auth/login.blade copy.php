@extends('layouts.main')
@section('title', 'Login')
@section('slider')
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
@endsection

@section('content')
    <!--Main Content Start-->
    <div class="main-content p80 innerpagebg wf100">
        <!--Contact Page Start-->
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible shadow fade show" role="alert">
                    {{ session('success') }}
                    {{-- <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button> --}}
                </div>
            @endif
            @if (session('error'))
                <!-- Danger Alert -->
                <div class="alert alert-danger alert-dismissible shadow fade show" role="alert">
                    {{ session('error') }}
                    {{-- <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button> --}}
                </div>
            @endif
            <div class="row justify-content-center mt-5">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header bg-violet-500">
                            Login
                        </div>
                        <div class="card-body">
                            <form method="POST" action="{{ route('login') }}">
                                @csrf
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="email" name="email" class="form-control" id="email"
                                        placeholder="Masukkan Email Anda" autofocus required>
                                </div>
                                <div class="form-group">
                                    <label for="password">Password</label>
                                    <input type="password" name="password" class="form-control" id="password"
                                        placeholder="Masukkan Password Anda" required>
                                </div>
                                <div class="d-flex justify-content-between">
                                <button type="submit" class="btn btn-primary">Login</button>
                                <a class="btn btn-success pull-right" href="{{ route('register') }}">Register</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--Contact Page End-->
    </div>
    <!--Main Content End-->
@endsection
