@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12 mb-4">
        <h2 class="fw-bold">Student Dashboard</h2>
        <p class="text-muted">Welcome, {{ $user->name }}! Explore universities, find scholarships, and connect with mentors.</p>
    </div>
    
    <div class="col-md-6 col-lg-3 mb-4">
        <div class="glass-card p-4 h-100 text-center">
            <i class="bi bi-building fs-1 text-primary mb-3 text-gradient"></i>
            <h4 class="fw-bold">Universities</h4>
            <p class="text-muted small">Search top ranking universities globally based on your interests.</p>
            <a href="{{ route('universities.index') }}" class="btn btn-outline-primary btn-sm rounded-pill mt-2 px-4 shadow-sm">Search</a>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-3 mb-4">
        <div class="glass-card p-4 h-100 text-center">
            <i class="bi bi-award fs-1 text-warning mb-3"></i>
            <h4 class="fw-bold">Scholarships</h4>
            <p class="text-muted small">Check eligibility & apply for scholarships right from the dashboard.</p>
            <a href="{{ route('scholarships.index') }}" class="btn btn-outline-primary btn-sm rounded-pill mt-2 px-4 shadow-sm">Matches</a>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-3 mb-4">
        <div class="glass-card p-4 h-100 text-center">
            <i class="bi bi-chat-dots fs-1 text-success mb-3"></i>
            <h4 class="fw-bold">Community</h4>
            <p class="text-muted small">Join forums and connect with knowledgeable alumni for insights.</p>
            <a href="{{ route('forum.index') }}" class="btn btn-outline-primary btn-sm rounded-pill mt-2 px-4 shadow-sm">Enter Forum</a>
        </div>
    </div>

    <!-- NEW SHORTLIST CARD -->
    <div class="col-md-6 col-lg-3 mb-4">
        <div class="glass-card p-4 h-100 text-center position-relative border-bottom border-4 border-danger">
            <i class="bi bi-bookmark-heart-fill fs-1 text-danger mb-3"></i>
            <h4 class="fw-bold">My Shortlist</h4>
            <p class="text-muted small">Access your quickly saved Universities, Scholarships, and Forums.</p>
            <a href="{{ route('shortlist.index') }}" class="btn btn-danger btn-sm rounded-pill mt-2 px-4 shadow-sm fw-bold">View Items</a>
        </div>
    </div>
    
    <!-- Profile Widget -->
    <div class="col-12 mt-4">
        <div class="glass-card p-4 text-start d-flex align-items-center justify-content-between">
            <div>
                <h5 class="fw-bold mb-1">Your Profile Details</h5>
                <span class="badge bg-primary rounded-pill me-2">Country: {{ $user->country ?? 'Not Set' }}</span>
                <span class="badge bg-success rounded-pill">Interest: {{ $user->program_interest ?? 'Not Set' }}</span>
            </div>
            <a href="{{ route('profile.edit') }}" class="btn btn-light btn-sm text-primary fw-bold shadow-sm">Edit Profile</a>
        </div>
    </div>
</div>

@endsection
