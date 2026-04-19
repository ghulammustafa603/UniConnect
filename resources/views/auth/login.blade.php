@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="glass-card p-5">
            <div class="text-center mb-4">
                <h2 class="fw-bold">Welcome Back</h2>
                <p class="text-muted">Login to your account to continue</p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger rounded-3 fs-7">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold text-secondary">Email Address</label>
                    <input type="email" name="email" class="form-control form-control-lg bg-light" value="{{ old('email') }}" required autofocus>
                </div>

                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <label class="form-label fw-semibold text-secondary mb-0">Password</label>
                        <a href="{{ route('password.request') }}" class="text-decoration-none small fw-bold text-primary">Forgot Password?</a>
                    </div>
                    <input type="password" name="password" class="form-control form-control-lg bg-light" required>
                </div>

                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-primary-custom btn-lg text-white">Login</button>
                </div>
                
                <div class="text-center mt-4">
                    <p class="text-muted small">Don't have an account? <a href="{{ route('register') }}" class="text-decoration-none fw-bold text-primary">Register here</a></p>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
