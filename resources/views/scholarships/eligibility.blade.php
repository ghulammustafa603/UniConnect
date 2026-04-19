@extends('layouts.app')

@section('content')
<style>
    .nav-pills .nav-link {
        color: #4a5568 !important;
        background: #edf2f7;
        margin: 0 10px;
        transition: all 0.3s ease;
        border: 1px solid transparent;
    }

    .nav-pills .nav-link:hover {
        background: #e2e8f0;
        transform: translateY(-1px);
    }

    .nav-pills .nav-link.active {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%) !important;
        color: white !important;
        box-shadow: 0 4px 15px rgba(79, 172, 254, 0.4) !important;
        border: none;
    }

    .nav-pills .nav-link.active i {
        color: white !important;
    }
</style>
<div class="row mb-4">
    <div class="col-md-8 mx-auto text-center">
        <h2 class="fw-bold text-primary"><i class="bi bi-robot me-2"></i>General Eligibility Checker</h2>
        <p class="text-muted">Search strictly for Universities and Scholarships to instantly verify if you generally qualify.</p>
        
        <div class="d-inline-flex gap-2 mt-2">
            <span class="badge @if($user->country) bg-success @else bg-warning text-dark @endif rounded-pill px-3 py-2 shadow-sm">
                <i class="bi bi-geo-alt me-1"></i> {{ $user->country ?? 'Country Not Set' }}
            </span>
            <span class="badge @if($user->program_interest) bg-primary @else bg-warning text-dark @endif rounded-pill px-3 py-2 shadow-sm">
                <i class="bi bi-mortarboard me-1"></i> Dept: {{ $user->department ?? $user->program_interest ?? 'Not Set' }}
            </span>
        </div>
        
        @if(!$user->country || (!$user->program_interest && !$user->department))
            <div class="alert alert-warning mt-3 border-warning small rounded-pill">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> Your profile is incomplete. 
                <a href="{{ route('profile.edit') }}" class="fw-bold text-dark text-decoration-none">Update profile</a> to get accurate eligibility flags.
            </div>
        @endif
    </div>
</div>

<div class="row mb-5">
    <div class="col-md-10 mx-auto">
        <div class="alert alert-info d-flex align-items-center shadow-sm rounded-4 mb-4" role="alert">
            <i class="bi bi-info-circle-fill me-3 fs-3 text-info"></i>
            <div class="small">
                <strong>Disclaimer:</strong> We evaluate your general eligibility based on your Institution, Department, CGPA, and Financial Bracket. For highly specific criteria (such as entrance test scores or domicile quotas), please refer to the official scholarship or university website.
            </div>
        </div>

        <!-- Navigation Pills -->
        <ul class="nav nav-pills justify-content-center mb-4" id="eligibility-tabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active rounded-pill px-4 fw-bold shadow-sm me-3" id="explore-all-tab" data-bs-toggle="pill" data-bs-target="#explore-all" type="button" role="tab" aria-controls="explore-all" aria-selected="true">
                    <i class="bi bi-globe me-2"></i>Explore All
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link rounded-pill px-4 fw-bold shadow-sm" id="my-matches-tab" data-bs-toggle="pill" data-bs-target="#my-matches" type="button" role="tab" aria-controls="my-matches" aria-selected="false">
                    <i class="bi bi-star-fill me-2"></i>My Matches
                </button>
            </li>
        </ul>

        <div class="tab-content" id="eligibility-tabsContent">
            
            <!-- PANE 1: EXPLORE ALL -->
            <div class="tab-pane fade show active" id="explore-all" role="tabpanel" aria-labelledby="explore-all-tab">
                
                <form method="GET" action="{{ route('scholarships.eligibility') }}" class="d-flex glass-card p-2 rounded-pill shadow-sm mb-5">
                    <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control border-0 bg-transparent px-4" placeholder="Search by University name or Scholarship title...">
                    <button type="submit" class="btn btn-primary-custom rounded-pill px-4 fw-bold">Evaluate</button>
                </form>

                <!-- Evaluated Scholarships -->
                <h5 class="fw-bold mb-3"><i class="bi bi-award text-warning me-2"></i>Scholarship Outcomes ({{ count($scholarships) }})</h5>
                @forelse($scholarships as $scholarship)
                    <div class="glass-card mb-4 p-4 border-start border-4 @if($scholarship->eligibility_report['status']) border-success @else border-danger @endif shadow-sm">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <div class="d-flex align-items-center mb-2">
                                    <h5 class="fw-bold m-0 me-3">{{ $scholarship->title }}</h5>
                                    @if($scholarship->eligibility_report['status'])
                                        <span class="badge bg-success rounded-pill px-3 py-2"><i class="bi bi-check-circle-fill me-1"></i> Eligible</span>
                                    @else
                                        <div>
                                            <span class="badge bg-danger rounded-pill px-3 py-2 mb-2"><i class="bi bi-x-circle-fill me-1"></i> Not Eligible</span>
                                            <div class="mt-1 ms-1">
                                                @foreach($scholarship->eligibility_report['reasons'] as $reason)
                                                    <small class="text-danger d-block mb-1 fw-semibold"><i class="bi bi-exclamation-circle me-1"></i> {{ $reason }}</small>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                    
                                    @if(!empty($scholarship->url) || !empty($scholarship->website) || !empty($scholarship->source))
                                        @php $link = $scholarship->url ?? $scholarship->website ?? $scholarship->source ?? ''; @endphp
                                        @if(filter_var($link, FILTER_VALIDATE_URL))
                                            <a href="{{ $link }}" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill ms-3"><i class="bi bi-box-arrow-up-right me-1"></i> Visit Official Website</a>
                                        @endif
                                    @endif
                                </div>
                                <h6 class="text-secondary mb-3"><i class="bi bi-building me-1"></i> {{ $scholarship->university->name ?? 'National/Unspecified' }}</h6>
                                <p class="text-muted small mb-0"><span class="fw-bold text-dark">Target Dept:</span> {{ $scholarship->department ?? $scholarship->eligibility_criteria ?? 'All' }}</p>
                            </div>
                            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                                <div class="mb-3">
                                    <span class="fs-4 fw-bold text-success">${{ number_format($scholarship->amount) }}</span>
                                </div>
                                <a href="{{ route('scholarships.show', $scholarship->scholarship_id) }}" class="btn btn-primary-custom px-4 fw-bold shadow-sm rounded-pill">
                                    View Details <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4 bg-light rounded shadow-sm mb-4 text-muted">
                        No scholarships found matching this query.
                    </div>
                @endforelse

                <!-- Evaluated Universities -->
                <h5 class="fw-bold mb-3 mt-5"><i class="bi bi-bank2 text-primary me-2"></i>University Outcomes ({{ count($universities) }})</h5>
                <div class="row">
                    @forelse($universities as $uni)
                        <div class="col-md-6 mb-4">
                            <div class="glass-card p-4 h-100 border-start border-4 @if($uni->is_eligible) border-success @else border-danger @endif shadow-sm">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h5 class="fw-bold m-0 text-primary">{{ $uni->name }}</h5>
                                    <div class="d-flex align-items-center">
                                        @if($uni->is_eligible)
                                            <span class="badge bg-success rounded-pill p-2"><i class="bi bi-check me-1"></i> Eligible</span>
                                        @else
                                            <span class="badge bg-danger rounded-pill p-2"><i class="bi bi-x me-1"></i> Not Eligible</span>
                                        @endif
                                        
                                        @if(!empty($uni->website) && filter_var($uni->website, FILTER_VALIDATE_URL))
                                            <a href="{{ $uni->website }}" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill ms-2 d-none d-md-inline-block"><i class="bi bi-box-arrow-up-right"></i> Site</a>
                                        @endif
                                    </div>
                                </div>
                                <p class="text-muted small mb-3"><i class="bi bi-geo-alt-fill text-danger me-1"></i> {{ $uni->country }}</p>
                                <div class="bg-light p-2 rounded small text-muted">
                                    <span class="fw-bold text-dark d-block mb-1">Offered Programs:</span> 
                                    {{ Str::limit($uni->programs, 80) }}
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center py-4 bg-light rounded shadow-sm text-muted">
                            No matching universities found.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- PANE 2: MY MATCHES -->
            <div class="tab-pane fade" id="my-matches" role="tabpanel" aria-labelledby="my-matches-tab">
                @php
                    $matchedScholarships = $scholarships->filter(function($s) { return $s->eligibility_report['status'] ?? false; });
                    $matchedUniversities = $universities->filter(function($u) { return $u->is_eligible ?? false; });
                @endphp

                @if($matchedScholarships->isEmpty() && $matchedUniversities->isEmpty())
                    <div class="text-center py-5 glass-card shadow-sm border-0">
                        <i class="bi bi-exclamation-square fs-1 text-warning mb-3"></i>
                        <h4 class="fw-bold">No perfect matches found yet.</h4>
                        <p class="text-muted">Please ensure your CGPA and Income are meticulously updated in your profile.</p>
                        <a href="{{ route('profile.edit') }}" class="btn btn-outline-primary rounded-pill mt-2 px-4 shadow-sm">Update Profile</a>
                    </div>
                @else
                    
                    @if($matchedScholarships->isNotEmpty())
                        <h5 class="fw-bold mb-3"><i class="bi bi-award text-warning me-2"></i>Matched Scholarships ({{ count($matchedScholarships) }})</h5>
                        @foreach($matchedScholarships as $scholarship)
                            <div class="glass-card mb-4 p-4 border-start border-4 border-success shadow-sm">
                                <div class="row align-items-center">
                                    <div class="col-md-8">
                                        <div class="d-flex align-items-center mb-2">
                                            <h5 class="fw-bold m-0 me-3">{{ $scholarship->title }}</h5>
                                            <span class="badge bg-success rounded-pill px-3 py-2"><i class="bi bi-check-circle-fill me-1"></i> Eligible</span>
                                            
                                            @if(!empty($scholarship->url) || !empty($scholarship->website) || !empty($scholarship->source))
                                                @php $link = $scholarship->url ?? $scholarship->website ?? $scholarship->source ?? ''; @endphp
                                                @if(filter_var($link, FILTER_VALIDATE_URL))
                                                    <a href="{{ $link }}" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill ms-3"><i class="bi bi-box-arrow-up-right me-1"></i> Visit Official Website</a>
                                                @endif
                                            @endif
                                        </div>
                                        <h6 class="text-secondary mb-3"><i class="bi bi-building me-1"></i> {{ $scholarship->university->name ?? 'National/Unspecified' }}</h6>
                                        <p class="text-muted small mb-0"><span class="fw-bold text-dark">Target Dept:</span> {{ $scholarship->department ?? $scholarship->eligibility_criteria ?? 'All' }}</p>
                                    </div>
                                    <div class="col-md-4 text-md-end mt-3 mt-md-0">
                                        <div class="mb-3">
                                            <span class="fs-4 fw-bold text-success">${{ number_format($scholarship->amount) }}</span>
                                        </div>
                                        <a href="{{ route('scholarships.show', $scholarship->scholarship_id) }}" class="btn btn-primary-custom px-4 fw-bold shadow-sm rounded-pill">
                                            View Details <i class="bi bi-arrow-right ms-1"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif

                    @if($matchedUniversities->isNotEmpty())
                        <h5 class="fw-bold mb-3 mt-5"><i class="bi bi-bank2 text-primary me-2"></i>Matched Universities ({{ count($matchedUniversities) }})</h5>
                        <div class="row">
                            @foreach($matchedUniversities as $uni)
                                <div class="col-md-6 mb-4">
                                    <div class="glass-card p-4 h-100 border-start border-4 border-success shadow-sm">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <h5 class="fw-bold m-0 text-primary">{{ $uni->name }}</h5>
                                            <div class="d-flex align-items-center">
                                                <span class="badge bg-success rounded-pill p-2"><i class="bi bi-check me-1"></i> Eligible</span>
                                                
                                                @if(!empty($uni->website) && filter_var($uni->website, FILTER_VALIDATE_URL))
                                                    <a href="{{ $uni->website }}" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill ms-2 d-none d-md-inline-block"><i class="bi bi-box-arrow-up-right"></i> Site</a>
                                                @endif
                                            </div>
                                        </div>
                                        <p class="text-muted small mb-3"><i class="bi bi-geo-alt-fill text-danger me-1"></i> {{ $uni->country }}</p>
                                        <div class="bg-light p-2 rounded small text-muted">
                                            <span class="fw-bold text-dark d-block mb-1">Offered Programs:</span> 
                                            {{ Str::limit($uni->programs, 80) }}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                @endif
            </div>

        </div>
    </div>
</div>
@endsection
