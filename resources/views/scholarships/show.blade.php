@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <a href="{{ route('scholarships.index') }}" class="btn btn-outline-secondary btn-sm mb-3"><i class="bi bi-arrow-left"></i> Back to Search</a>
    </div>
</div>

<div class="row">
    <!-- Scholarship Details -->
    <div class="col-md-7 mb-4">
        <div class="glass-card p-5 h-100">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <h2 class="fw-bold text-primary">{{ $scholarship->title }}</h2>
                <x-shortlist-button :model="$scholarship" />
            </div>
            <div class="d-flex align-items-center mb-4">
                <h5 class="text-secondary fw-semibold mb-0 me-3"><i class="bi bi-bank me-2 text-primary"></i>{{ $scholarship->university->name ?? 'Unknown' }}</h5>
                <span class="badge @if($scholarship->degree_level == 'Bachelor') bg-primary @elseif($scholarship->degree_level == 'Master') bg-success @else bg-dark @endif rounded-pill px-3 py-2">
                    <i class="bi bi-mortarboard me-1"></i> {{ $scholarship->degree_level }}
                </span>
            </div>
            
            <div class="row mt-4 mb-4 g-3">
                <div class="col-sm-6">
                    <div class="p-3 bg-light rounded-3 border border-secondary shadow-sm text-center">
                        <p class="text-muted small mb-1 fw-bold text-uppercase">Award Amount</p>
                        <h4 class="text-success fw-bold m-0">${{ number_format($scholarship->amount) }}</h4>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="p-3 bg-light rounded-3 border border-secondary shadow-sm text-center">
                        <p class="text-muted small mb-1 fw-bold text-uppercase">Application Deadline</p>
                        <h4 class="text-danger fw-bold m-0">{{ \Carbon\Carbon::parse($scholarship->deadline)->format('M d, Y') }}</h4>
                    </div>
                </div>
            </div>

            <h5 class="fw-bold mt-4 mb-3">Eligibility Criteria Overview</h5>
            <p class="text-muted lh-lg bg-light p-3 rounded border">
                {{ $scholarship->eligibility_criteria }}
            </p>
        </div>
    </div>

    <!-- Eligibility Engine Panel -->
    <div class="col-md-5 mb-4">
        <div class="glass-card p-4 h-100 border-top border-4 @if($eligibility['status'] == 'Eligible') border-success @elseif($eligibility['status'] == 'Partially Eligible') border-warning @else border-danger @endif">
            <h4 class="fw-bold mb-3 d-flex align-items-center">
                <i class="bi bi-robot me-2 text-primary"></i> Eligibility Checker
            </h4>
            <p class="text-muted small mb-4">Our rule-based engine evaluates your active profile attributes to calculate a Fit Score.</p>

            <div class="d-flex align-items-center mb-4">
                <div class="display-4 fw-bold me-3 text-primary">{{ $eligibility['score'] }}<span class="fs-4">%</span></div>
                <div>
                    <h5 class="mb-0 fw-bold 
                        @if($eligibility['status'] == 'Eligible') text-success 
                        @elseif($eligibility['status'] == 'Partially Eligible') text-warning 
                        @else text-danger @endif">
                        {{ $eligibility['status'] }}
                    </h5>
                    <span class="text-muted small">Fit Score Result</span>
                </div>
            </div>

            <div class="bg-light p-3 rounded mb-4 shadow-sm border border-secondary">
                <p class="fw-bold small text-uppercase text-secondary mb-3">Engine Reasoning</p>
                <ul class="list-unstyled mb-0 ms-2">
                    @foreach($eligibility['reasons'] as $reason)
                        <li class="mb-2 text-secondary fw-medium fs-7">{{ $reason }}</li>
                    @endforeach
                </ul>
            </div>

            @if(session('error'))
                <div class="alert alert-danger rounded-pill px-4">{{ session('error') }}</div>
            @endif

            @if(session('success'))
                <div class="alert alert-success rounded-pill px-4">{{ session('success') }}</div>
            @endif

            @if($eligibility['status'] != 'Not Eligible')
            <form action="{{ route('applications.store') }}" method="POST" class="mt-auto">
                @csrf
                <input type="hidden" name="scholarship_id" value="{{ $scholarship->scholarship_id }}">
                <button type="submit" class="btn btn-primary-custom w-100 py-3 shadow-lg fs-5">
                    Submit Application <i class="bi bi-send ms-2"></i>
                </button>
            </form>
            @else
            <div class="alert alert-warning border border-warning" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i> Your fit score is too low. Application submission is restricted.
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
