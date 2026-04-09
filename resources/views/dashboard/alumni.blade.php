@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12 mb-4">
        <h2 class="fw-bold">Alumni Dashboard</h2>
        <p class="text-muted">Welcome back, {{ $user->name }}! Thanks for being available to guide prospective students.</p>
    </div>
    
    <div class="col-md-6 mb-4">
        <div class="glass-card p-4 h-100 position-relative border-start border-4 border-success">
            <div class="d-flex align-items-center mb-3">
                <i class="bi bi-people fs-2 text-success me-3"></i>
                <h4 class="fw-bold mb-0">Mentorship Requests</h4>
            </div>
            <p class="text-muted">View questions from students interested in your university or program.</p>
            <button class="btn btn-success btn-sm mt-3 px-4 rounded-pill">View Requests</button>
        </div>
    </div>
    
    <div class="col-md-6 mb-4">
        <div class="glass-card p-4 h-100 position-relative border-start border-4 border-info">
            <div class="d-flex align-items-center mb-3">
                <i class="bi bi-card-text fs-2 text-info me-3"></i>
                <h4 class="fw-bold mb-0">Community Forum</h4>
            </div>
            <p class="text-muted">Participate in community discussions and share your college experience.</p>
            <button class="btn btn-info text-white btn-sm mt-3 px-4 rounded-pill">Go to Forum</button>
        </div>
    </div>
</div>

@include('components.chatbot')
@endsection
