@extends('layouts.app')

@section('content')
<style>
    body {
        font-family: Arial, sans-serif;
    }

    .login {
        background-image: url('/storage/assets/backgroundweb.jpg');
        background-size: 100%;
    }

    .login-section {
        text-align: center;
        padding: 100px;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .login-section img, .login-section .card {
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

<div class="login">
    <div class="container login-section">
        <div class="row no-gutters">
            <div class="col-md-6">
                <img src="/storage/assets/Loginpage.jpeg" alt="Login page" style="width:430px; height: 500px;">
            </div>
            <div class="col-md-6">
                <div class="card" style="height: 500px;">
                    <div class="card-header">{{ __('Login') }}</div>
                    <div class="card-body pt-5">
                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            <div class="mb-3">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="Email Address" autofocus>
                                @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="Password">
                                @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-3" style="gap: 20px;">
                                <div class="form-check" style="font-size:0.9rem;">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="remember">
                                        {{ __('Remember Me') }}
                                    </label>
                                </div>
                                @if (Route::has('password.request'))
                                <a class="btn-link" href="{{ route('password.request') }}" style="font-size:0.9rem;">
                                    {{ __('Forgot Your Password?') }}
                                </a>
                                @endif
                            </div>
                            <div class="mb-0">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Login') }}
                                </button>
                            </div>
                        </form>
                        <p class="mt-3">Don't have an account? Register <a href="/register">here</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
