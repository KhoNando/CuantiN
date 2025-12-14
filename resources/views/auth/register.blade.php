@extends('layouts.app')

@section('content')

<style>
    body {
        font-family: Arial, sans-serif;
    }

    .register {
        background-image: url('/storage/assets/backgroundweb.jpg');
        background-size: 100%;
    }

    .register-section {
        text-align: center;
        padding: 100px;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .register-section img, .register-section .card {
        border-bottom: 1px solid #ddd;
        object-fit: cover;
        border-radius: 15px;
    }

    .card-header, .card-body {
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .card-header {
        font-size: 2.5rem;
        font-weight: bold;
        background-color: #CC163A;
        color: whitesmoke;
    }

    .btn {
        background-color: #CC163A;
        color: white;
        padding: 10px 20px;
        font-size: 1rem;
        transition: background-color 0.3s ease;
        width: 100%; /* Increase the width */
    }

    .btn:hover {
        background-color: #a10e25;
    }
</style>

<div class="register">
    <div class="container register-section">
        <div class="row no-gutters">
            <div class="col-md-6">
                <img src="/storage/assets/Loginpage.jpeg" alt="Login page" style="width:500px; height: 700px;">
            </div>
            <div class="col-md-6">
                <div class="card" style="height: 700px;">
                    <div class="card-header">{{ __('Register') }}</div>
                    <div class="card-body pt-5">
                        <form method="POST" action="{{ route('register') }}">
                            @csrf
                            <div class="row mb-3">
                                <label for="name" class="col-md-4 col-form-label text-md-end">{{ __('Name') }}</label>

                                <div class="col-md-6">
                                    <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>

                                    @error('name')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="email" class="col-md-4 col-form-label text-md-end">{{ __('Email Address') }}</label>

                                <div class="col-md-6">
                                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">

                                    @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="password" class="col-md-4 col-form-label text-md-end">{{ __('Password') }}</label>

                                <div class="col-md-6">
                                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="password-confirm" class="col-md-4 col-form-label text-md-end">{{ __('Confirm Password') }}</label>

                                <div class="col-md-6">
                                    <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="phone_number" class="col-md-4 col-form-label text-md-end">{{ __('Phone number') }}</label>

                                <div class="col-md-6">
                                    <input id="phone_number" type="tel" class="form-control @error('phone_number') is-invalid @enderror" name="phone_number" value="{{ old('phone_number') }}">
                                    @error('phone_number')
                                        <span class="invalid-number" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-0">
                                <button type="submit" class="btn btn-primary fw-bold">
                                        {{ __('Register') }}
                                </button>
                            </div>
                        </form>
                        <p class="mt-3">Already have an account? <a href="/login">Login here</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
