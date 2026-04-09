@extends('layouts.app')

@section('content')
<div class="row mb-5">
    <div class="col-md-8 mx-auto text-center">
        <h2 class="fw-bold text-primary"><i class="bi bi-robot me-2"></i>Smart Eligibility Checker</h2>
        <p class="text-muted">We've scanned all available scholarships based on your profile attributes.</p>
        
        <div class="d-inline-flex gap-2 mt-2">
            <span class="badge @if($user->country) bg-success @else bg-warning text-dark @endif rounded-pill px-3 py-2 shadow-sm">
                <i class="bi bi-geo-alt me-1"></i> Country: {{ $user->country ?? 'Not Set' }}
            </span>
            <span class="badge @if($user->program_interest) bg-primary @else bg-warning text-dark @endif rounded-pill px-3 py-2 shadow-sm">
                <i class="bi bi-mortarboard me-1"></i> Interest: {{ $user->program_interest ?? 'Not Set' }}
            </span>
        </div>
        
        @if(!$user->country || !$user->program_interest)
            <div class="alert alert-warning mt-3 border-warning small rounded-pill">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> Your profile is incomplete. 
                <a href="{{ route('profile.edit') }}" class="fw-bold text-dark text-decoration-none">Update profile</a> to get better matches.
            </div>
        @endif
    </div>
</div>

<div class="row">
    <div class="col-md-10 mx-auto">
        <h5 class="fw-bold mb-4">Your Matched Opportunities ({{ count($matches) }})</h5>
        
        @forelse($matches as $match)
            @php $scholarship = $match['scholarship']; $result = $match['result']; @endphp
            <div class="glass-card mb-4 p-4 border-start border-4 @if($result['status'] == 'Eligible') border-success @else border-warning @endif shadow-sm">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="d-flex align-items-center mb-2">
                            <h5 class="fw-bold m-0 me-3">{{ $scholarship->title }}</h5>
                            <span class="badge @if($result['status'] == 'Eligible') bg-success @else bg-warning text-dark @endif rounded-pill px-3">
                                {{ $result['score'] }}% Match
                            </span>
                        </div>
                        <h6 class="text-secondary mb-3"><i class="bi bi-building me-1"></i> {{ $scholarship->university->name ?? 'Unknown' }}</h6>
                        
                        <div class="bg-light p-3 rounded border mb-0 small">
                            <div class="fw-bold text-muted text-uppercase mb-2" style="font-size: 0.65rem;">Matching Rationale</div>
                            <ul class="list-unstyled mb-0">
                                @foreach($result['reasons'] as $reason)
                                    <li class="mb-1 fw-medium text-dark">{{ $reason }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-4 text-md-end mt-3 mt-md-0">
                        <div class="mb-3">
                            <span class="fs-4 fw-bold text-success">${{ number_format($scholarship->amount) }}</span>
                            <div class="text-muted small">Scholarship Award</div>
                        </div>
                        <a href="{{ route('scholarships.show', $scholarship->scholarship_id) }}" class="btn btn-primary-custom px-4 fw-bold shadow-sm rounded-pill">
                            View Details <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-5 glass-card">
                <i class="bi bi-search-heart fs-1 text-muted mb-3"></i>
                <h4 class="fw-bold">No Personalised Matches Found</h4>
                <p class="text-muted">Try updating your profile countries or interests to discover new funding opportunities.</p>
                <a href="{{ route('scholarships.index') }}" class="btn btn-outline-primary rounded-pill mt-2">Browse All Scholarships</a>
            </div>
        @endforelse
    </div>
</div>
@endsection
