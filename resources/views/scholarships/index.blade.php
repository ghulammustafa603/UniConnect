@extends('layouts.app')

@section('content')
<div class="row mb-5">
    <div class="col-12 text-center mb-4">
        <h2 class="fw-bold text-warning"><i class="bi bi-award-fill me-2"></i>Global Scholarships</h2>
        <p class="text-muted">Discover funding opportunities tailored for you.</p>
    </div>

    <!-- Filtering Form -->
    <div class="col-12 mb-5">
        <div class="glass-card p-4">
            <form action="{{ route('scholarships.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-12 mb-2">
                    <label class="form-label text-secondary fw-semibold"><i class="bi bi-search"></i> Search Scholarship Title</label>
                    <input type="text" name="search" class="form-control form-control-lg border-warning shadow-sm" placeholder="e.g. HEC Indigenous, Fulbright..." value="{{ request('search') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label text-secondary fw-semibold">Minimum Amount ($)</label>
                    <input type="number" name="amount_min" class="form-control" placeholder="e.g. 5000" value="{{ request('amount_min') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label text-secondary fw-semibold">Target Country</label>
                    <select name="country" class="form-select">
                        <option value="">All Countries</option>
                        @foreach($countries as $country)
                            <option value="{{ $country }}" {{ request('country') == $country ? 'selected' : '' }}>{{ $country }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label text-secondary fw-semibold">Degree Level</label>
                    <select name="degree_level" class="form-select">
                        <option value="">All Levels</option>
                        <option value="Bachelor" {{ request('degree_level') == 'Bachelor' ? 'selected' : '' }}>Bachelor</option>
                        <option value="Master" {{ request('degree_level') == 'Master' ? 'selected' : '' }}>Master</option>
                        <option value="PhD" {{ request('degree_level') == 'PhD' ? 'selected' : '' }}>PhD</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label text-secondary fw-semibold">Deadline Before</label>
                    <input type="date" name="deadline_before" class="form-control" value="{{ request('deadline_before') }}">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-warning fw-bold text-white shadow-sm w-100">Filter</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="row">
    @forelse($scholarships as $scholarship)
        <div class="col-md-6 mb-4">
            <div class="glass-card h-100 p-4 border-start border-4 border-warning position-relative overflow-hidden transition hover-shadow">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3 shadow-sm"
                             style="height: 50px; width: 50px; background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);">
                             <i class="bi bi-award text-warning fs-3"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0 pe-4">{{ $scholarship->title }}</h5>
                            <h6 class="text-primary fw-semibold mb-0 small"><i class="bi bi-building me-1"></i> {{ $scholarship->university->name ?? 'Unknown' }}</h6>
                        </div>
                    </div>
                    <x-shortlist-button :model="$scholarship" />
                </div>
                
                <p class="text-muted small mb-3 flex-grow-1">
                    <strong>Eligibility:</strong> {{ Str::limit($scholarship->eligibility_criteria, 120) }}
                </p>

                <div class="d-flex align-items-center justify-content-between mt-auto border-top pt-3">
                    <span class="badge @if(\Carbon\Carbon::parse($scholarship->deadline)->isPast()) bg-danger @else bg-success @endif rounded-pill px-3 py-2">
                        <i class="bi bi-calendar-event me-1"></i> Deadline: {{ \Carbon\Carbon::parse($scholarship->deadline)->format('M d, Y') }}
                    </span>
                    <span class="badge @if($scholarship->degree_level == 'Bachelor') bg-primary @elseif($scholarship->degree_level == 'Master') bg-success @else bg-dark @endif rounded-pill px-3 py-2">
                        <i class="bi bi-mortarboard me-1"></i> {{ $scholarship->degree_level }}
                    </span>
                    <a href="{{ route('scholarships.show', $scholarship->scholarship_id) }}" class="btn btn-sm btn-outline-primary rounded-pill">View Details</a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center text-muted py-5">
            <i class="bi bi-journal-x fs-1 mb-3"></i>
            <h4>No Scholarships Found</h4>
            <p>We couldn't find matches. Check back later or adjust your filters.</p>
        </div>
    @endforelse

    <div class="col-12 mt-4 d-flex justify-content-center">
        {{ $scholarships->withQueryString()->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
