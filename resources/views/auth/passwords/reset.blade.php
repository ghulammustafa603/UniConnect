@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="glass-card p-5">
            <div class="text-center mb-4">
                <i class="bi bi-key text-primary" style="font-size: 3rem;"></i>
                <h2 class="fw-bold mt-2">Create New Password</h2>
                <p class="text-muted">Choose a strong, secure password for your account.</p>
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

            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div class="mb-3">
                    <label class="form-label fw-semibold text-secondary">Email Address</label>
                    <input type="email" name="email" class="form-control bg-light" value="{{ $email ?? old('email') }}" required readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold text-secondary">New Password</label>
                    <input type="password" name="password" class="form-control form-control-lg border-primary" required autofocus>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold text-secondary">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control form-control-lg border-primary" required>
                </div>

                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-primary btn-lg fw-bold rounded-pill shadow-sm">Reset Password</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
