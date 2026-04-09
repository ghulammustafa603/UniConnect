@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="glass-card p-5 border-top border-4 border-primary">
            <div class="text-center mb-4">
                <h2 class="fw-bold">Create an Account</h2>
                <p class="text-muted">Join the UniConnect platform today</p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger rounded-3">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-secondary">Full Name</label>
                        <input type="text" name="name" class="form-control bg-light" value="{{ old('name') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-secondary">Email Address</label>
                        <input type="email" name="email" class="form-control bg-light" value="{{ old('email') }}" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-secondary">Password</label>
                        <input type="password" name="password" class="form-control bg-light" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-secondary">Confirm Password</label>
                        <input type="password" name="password_confirmation" class="form-control bg-light" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-3">
                        <label class="form-label fw-semibold text-secondary">Role</label>
                        <select name="role" class="form-select bg-light" required>
                            <option value="">Select Role</option>
                            <option value="Student" @if(old('role') == 'Student') selected @endif>Student</option>
                            <option value="Alumni" @if(old('role') == 'Alumni') selected @endif>Alumni</option>
                            <option value="Admin" @if(old('role') == 'Admin') selected @endif>Administrator</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold text-secondary">Degree Level</label>
                        <select name="degree_level" class="form-select bg-light" required>
                            <option value="">Select Level</option>
                            <option value="Bachelor" @if(old('degree_level') == 'Bachelor') selected @endif>Bachelor</option>
                            <option value="Master" @if(old('degree_level') == 'Master') selected @endif>Master</option>
                            <option value="PhD" @if(old('degree_level') == 'PhD') selected @endif>PhD</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold text-secondary">Country</label>
                        <input type="text" name="country" class="form-control bg-light" value="{{ old('country') }}" placeholder="e.g. USA">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold text-secondary">Program Interest</label>
                        <input type="text" name="program_interest" class="form-control bg-light" value="{{ old('program_interest') }}" placeholder="e.g. Computer Science">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold text-secondary">Bio (Optional)</label>
                    <textarea name="bio" class="form-control bg-light" rows="3">{{ old('bio') }}</textarea>
                </div>

                <div class="d-grid mb-3 mt-4">
                    <button type="submit" class="btn btn-primary-custom btn-lg text-white">Create Account</button>
                </div>
                
                <div class="text-center mt-3">
                    <p class="text-muted small">Already have an account? <a href="{{ route('login') }}" class="text-decoration-none fw-bold text-primary">Login here</a></p>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
