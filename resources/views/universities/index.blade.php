@extends('layouts.app')

@section('content')
<div class="row mb-5">
    <div class="col-12 text-center mb-4">
        <h2 class="fw-bold">Discover Global Universities</h2>
        <p class="text-muted">Find the best fit for your academic journey.</p>
    </div>

    <!-- Search Form -->
    <div class="col-12 mb-5">
        <div class="glass-card p-4">
            <form action="{{ route('universities.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-12 mb-2">
                    <label class="form-label text-secondary fw-semibold"><i class="bi bi-search"></i> Search University Name</label>
                    <input type="text" name="search" class="form-control form-control-lg border-primary shadow-sm" placeholder="e.g. Sukkur IBA, MIT, Oxford..." value="{{ request('search') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label text-secondary fw-semibold">Country</label>
                    <select name="country" class="form-select bg-light shadow-sm">
                        <option value="">All Countries</option>
                        @foreach($countries as $country)
                            <option value="{{ $country }}" {{ request('country') == $country ? 'selected' : '' }}>
                                {{ $country }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label text-secondary fw-semibold">Program Interest</label>
                    <input type="text" name="program" class="form-control" placeholder="e.g. Engineering" value="{{ request('program') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label text-secondary fw-semibold">Max Rank (1-500)</label>
                    <input type="number" name="ranking_max" class="form-control" value="{{ request('ranking_max') }}">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary-custom w-100">Find</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="row">
    @forelse($universities as $uni)
        <div class="col-md-4 mb-4">
            <div class="glass-card h-100 p-4 d-flex flex-column border-0 shadow-sm transition hover-shadow">
                <!-- University Placeholder/Logo -->
                <div class="d-flex align-items-center justify-content-center mb-3 rounded-3" 
                     style="height: 80px; width: 80px; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                    <i class="bi bi-bank text-primary fs-2"></i>
                </div>
                <div class="mb-auto">
                    <div class="d-flex justify-content-between align-items-start">
                        <h5 class="fw-bold text-primary mb-1">{{ $uni->name }}</h5>
                        <x-shortlist-button :model="$uni" />
                    </div>
                    <p class="text-muted small mb-2"><i class="bi bi-geo-alt-fill text-danger me-1"></i> {{ $uni->country }}</p>
                    
                    <div class="mt-3 mb-3 d-flex flex-wrap gap-2">
                        <span class="badge bg-success rounded-pill">Rank: {{ $uni->ranking }}</span>
                    </div>
                </div>
                <div class="mt-3">
                    <p class="small text-secondary fw-semibold mb-2 line-clamp-2">Programs: <span class="fw-normal">{{ $uni->programs }}</span></p>
                    <a href="{{ $uni->website }}" target="_blank" class="btn btn-outline-primary btn-sm w-100 rounded-pill">Visit Website <i class="bi bi-box-arrow-up-right ms-1"></i></a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center text-muted py-5">
            <i class="bi bi-search fs-1 mb-3"></i>
            <h4>No Universities Found</h4>
            <p>Try adjusting your search filters.</p>
        </div>
    @endforelse

    <div class="col-12 mt-4 d-flex justify-content-center">
        {{ $universities->withQueryString()->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
