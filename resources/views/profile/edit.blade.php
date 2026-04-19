@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm mb-3">
            <i class="bi bi-arrow-left"></i> Back to Dashboard
        </a>
        
        <div class="glass-card p-5 border-top border-4 border-primary shadow-lg">
            <div class="text-center mb-5">
                <h2 class="fw-bold text-primary">Manage Your Profile</h2>
                <p class="text-muted">Keep your educational preferences and background up to date.</p>
            </div>

            @if(session('success'))
                <div class="alert alert-success rounded-pill px-4 shadow-sm mb-4">
                    <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PUT')

                <div class="row mb-4">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label class="form-label fw-bold text-secondary">Full Name</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-person text-muted"></i></span>
                            <input type="text" name="name" class="form-control border-start-0 bg-white" value="{{ old('name', $user->name) }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-secondary">Email Address (Read-only)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope text-muted"></i></span>
                            <input type="email" class="form-control border-start-0 bg-light" value="{{ $user->email }}" readonly>
                        </div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label class="form-label fw-bold text-secondary">Country of Residence</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-geo-alt text-muted"></i></span>
                            <input type="text" name="country" class="form-control border-start-0 bg-white" value="{{ old('country', $user->country) }}" placeholder="e.g. United Kingdom">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-secondary">Program of Interest</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-book text-muted"></i></span>
                            <input type="text" name="program_interest" class="form-control border-start-0 bg-white" value="{{ old('program_interest', $user->program_interest) }}" placeholder="e.g. Data Science">
                        </div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-4 mb-3 mb-md-0">
                        <label class="form-label fw-bold text-secondary">Current CGPA</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-mortarboard-fill text-muted"></i></span>
                            <input type="number" step="0.01" max="4.00" name="cgpa" class="form-control border-start-0 bg-white" value="{{ old('cgpa', $user->cgpa) }}" placeholder="e.g. 3.50">
                        </div>
                    </div>
                    <div class="col-md-4 mb-3 mb-md-0">
                        <label class="form-label fw-bold text-secondary">Annual Family Income ($)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-wallet2 text-muted"></i></span>
                            <input type="number" name="family_income" class="form-control border-start-0 bg-white" value="{{ old('family_income', $user->family_income) }}" placeholder="e.g. 50000">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold text-secondary">Current University</label>
                        <div class="input-group mb-1">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-bank text-muted"></i></span>
                            <select name="university_id" class="form-select border-start-0 bg-white">
                                <option value="">-- Other / Not Currently Studying --</option>
                                @foreach($universities as $uni)
                                    <option value="{{ $uni->university_id }}" @if(old('university_id', $user->university_id) == $uni->university_id) selected @endif>{{ $uni->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <small class="text-muted" style="font-size: 0.75rem;">If your university is not listed, simply select 'Other'.</small>
                    </div>
                </div>

                <div class="mb-5">
                    <label class="form-label fw-bold text-secondary">Your Bio / Background</label>
                    <textarea name="bio" class="form-control bg-white" rows="5" placeholder="Tell us about your educational background and goals...">{{ old('bio', $user->bio) }}</textarea>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary-custom btn-lg shadow-sm py-3 fw-bold">
                        <i class="bi bi-save me-2"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
