@extends('layouts.app')

@section('title', 'Giriş Yap')

@section('content')
    <section class="vh-100 d-flex align-items-center">

        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-md-6 col-lg-5">
                    <div class="card shadow-lg rounded-4">
                        <div class="card-body p-5">

                            <h3 class="text-center text-primary mb-4 fw-bold">Admin Panel</h3>

                            @if (session('status'))
                                <div class="alert alert-success">{{ session('status') }}</div>
                            @endif

                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('login') }}">
                                @csrf

                                <div class="mb-4">
                                    <label for="email" class="form-label fw-semibold">Email adresi</label>
                                    <input type="email" id="email" name="email" class="form-control form-control-lg" required autofocus value="{{ old('email') }}" />
                                </div>

                                <div class="mb-4">
                                    <label for="password" class="form-label fw-semibold">Şifre</label>
                                    <input type="password" id="password" name="password" class="form-control form-control-lg" required />
                                </div>

                                <div class="form-check mb-4">
                                    <input type="checkbox" class="form-check-input" id="remember" name="remember" />
                                    <label class="form-check-label" for="remember">Beni Hatırla</label>
                                </div>

                                <button type="submit" class="btn btn-primary btn-lg w-100">Giriş Yap</button>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
