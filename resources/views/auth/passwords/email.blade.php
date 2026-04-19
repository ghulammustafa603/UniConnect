@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="glass-card p-5">
            <div class="text-center mb-4">
                <i class="bi bi-shield-lock text-primary" style="font-size: 3rem;"></i>
                <h2 class="fw-bold mt-2">Reset Password</h2>
                <p class="text-muted">Enter your email and we'll send you a secure reset link.</p>
            </div>

            @if (session('status'))
                <div class="alert alert-success rounded-3 fs-7 fw-bold" role="alert">
                    <i class="bi bi-check-circle me-1"></i> {{ session('status') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger rounded-3 fs-7">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <div class="mb-4">
                    <label class="form-label fw-semibold text-secondary">Email Address</label>
                    <input type="email" name="email" class="form-control form-control-lg border-primary bg-light" value="{{ old('email') }}" required autofocus>
                </div>

                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-primary btn-lg fw-bold rounded-pill shadow-sm">Send Password Reset Link</button>
                </div>
                
                <div class="text-center mt-3">
                    <a href="{{ route('login') }}" class="text-decoration-none fw-bold text-secondary"><i class="bi bi-arrow-left me-1"></i>Back to Login</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
