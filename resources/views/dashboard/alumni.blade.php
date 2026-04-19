@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12 mb-4">
        <h2 class="fw-bold">Alumni Dashboard</h2>
        <p class="text-muted">Welcome back, {{ $user->name }}! Thanks for being available to guide prospective students.</p>
    </div>
    
    <div class="col-md-6 mb-4">
        <div class="glass-card p-4 h-100 position-relative border-start border-4 border-info">
            <div class="d-flex align-items-center mb-3">
                <i class="bi bi-card-text fs-2 text-info me-3"></i>
                <h4 class="fw-bold mb-0">Community Mentorship</h4>
            </div>
            <p class="text-muted">Directly answer questions, guide prospective students, and share your college experience in discussions.</p>
            <a href="{{ route('forum.index') }}" class="btn btn-info text-white btn-sm mt-auto px-4 rounded-pill shadow-sm fw-bold">Go to Forum</a>
        </div>
    </div>

    <!-- NEW SHORTLIST CARD -->
    <div class="col-md-6 mb-4">
        <div class="glass-card p-4 h-100 position-relative border-start border-4 border-danger">
            <div class="d-flex align-items-center mb-3">
                <i class="bi bi-bookmark-heart fs-2 text-danger me-3"></i>
                <h4 class="fw-bold mb-0 text-danger">My Shortlist</h4>
            </div>
            <p class="text-muted">Quickly access universities and discussions you saved for later.</p>
            <a href="{{ route('shortlist.index') }}" class="btn btn-outline-danger btn-sm mt-auto px-4 rounded-pill shadow-sm fw-bold">View Saved Items</a>
        </div>
    </div>
</div>

@include('components.chatbot')
@endsection
