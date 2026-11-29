@extends('layouts/blankLayout')

@section('title', 'Masuk Admin - PLN BBN')

@section('page-style')
    @vite(['resources/assets/vendor/scss/pages/page-auth.scss'])
@endsection

@section('content')
    <div class="container-xxl">
        <div class="authentication-wrapper authentication-basic container-p-y">
            <div class="authentication-inner">
                <div class="card px-sm-6 px-0">
                    <div class="card-body">

                        {{-- Logo PLN BBN --}}
                        <div class="app-brand justify-content-center mb-4">
                            <a href="{{ url('/') }}" class="app-brand-link gap-2">
                                <img src="{{ asset('assets/img/branding/logo-pln-symbol.jpg') }}"
                                    alt="Logo PLN BBN"
                                    style="width: 42px; height: 42px; object-fit: contain;">

                                <span class="app-brand-text demo text-heading fw-bold">
                                    PLN BBN
                                </span>
                            </a>
                        </div>

                        <h4 class="mb-1">Masuk Admin 👋</h4>

                        <p class="mb-4">
                            Silakan masuk ke akun Admin Anda.
                        </p>

                        @if (session('status'))
                            <div class="alert alert-success" role="alert">
                                {{ session('status') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger" role="alert">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('auth-login-basic.store') }}"
                            method="POST" class="mb-4">

                            @csrf

                            <div class="mb-4">
                                <label for="email-username" class="form-label">
                                    Email atau Username
                                </label>

                                <input type="text"
                                    class="form-control"
                                    id="email-username"
                                    name="email-username"
                                    value="{{ old('email-username') }}"
                                    placeholder="Masukkan email atau username"
                                    autofocus
                                    required>
                            </div>

                            <div class="mb-4 form-password-toggle">
                                <label class="form-label" for="password">
                                    Kata Sandi
                                </label>

                                <div class="input-group input-group-merge">
                                    <input type="password"
                                        id="password"
                                        class="form-control"
                                        name="password"
                                        placeholder="Masukkan kata sandi"
                                        aria-describedby="password"
                                        required>

                                    <span class="input-group-text cursor-pointer">
                                        <i class="icon-base bx bx-hide"></i>
                                    </span>
                                </div>
                            </div>

                            <div class="mb-4">
                                <div class="d-flex justify-content-between">
                                    <div class="form-check mb-0">
                                        <input class="form-check-input"
                                            type="checkbox"
                                            id="remember-me"
                                            name="remember"
                                            value="1">

                                        <label class="form-check-label" for="remember-me">
                                            Ingat Saya
                                        </label>
                                    </div>

                                    <a href="{{ route('auth-reset-password-basic') }}">
                                        Lupa Kata Sandi?
                                    </a>
                                </div>
                            </div>

                            <div>
                                <button class="btn btn-primary d-grid w-100" type="submit">
                                    Masuk
                                </button>
                            </div>
                        </form>

                        <p class="text-center mb-2">
                            Belum memiliki akun?
                            <a href="{{ route('auth-register-basic') }}">Daftar</a>
                        </p>

                        <p class="text-center mb-0">
                            Masuk sebagai Karyawan?
                            <a href="{{ route('employee-login') }}">Klik di sini</a>
                        </p>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
