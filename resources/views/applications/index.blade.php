@extends('layouts.app')

@section('content')
<div class="row mb-5">
    <div class="col-12 text-center mb-4">
        <h2 class="fw-bold text-success"><i class="bi bi-rocket-takeoff me-2"></i>My Applications Tracker</h2>
        <p class="text-muted">Monitor the progression of your submitted scholarship applications.</p>
    </div>
</div>

<div class="row">
    @if(session('success'))
        <div class="col-12 mb-4">
            <div class="alert alert-success shadow-sm rounded-pill fw-bold px-4">
                {{ session('success') }}
            </div>
        </div>
    @endif

    <div class="col-12">
        <div class="glass-card overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 bg-transparent">
                    <thead class="bg-light text-primary">
                        <tr>
                            <th class="py-3 px-4 fw-bold">Scholarship Details</th>
                            <th class="py-3 fw-bold">Target Institution</th>
                            <th class="py-3 fw-bold">Submission Date</th>
                            <th class="py-3 px-4 fw-bold text-end">Current Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($applications as $app)
                        <tr>
                            <td class="py-3 px-4">
                                <h6 class="fw-bold mb-1"><a href="{{ route('scholarships.show', $app->scholarship_id) }}" class="text-decoration-none text-dark hover-primary">{{ $app->scholarship->title }}</a></h6>
                                <span class="badge bg-success shadow-sm">${{ number_format($app->scholarship->amount) }} Award</span>
                            </td>
                            <td class="py-3">
                                <span class="text-secondary fw-semibold">{{ $app->scholarship->university->name ?? 'Unknown' }}</span>
                            </td>
                            <td class="py-3">
                                <span class="text-muted">{{ \Carbon\Carbon::parse($app->application_date)->format('M d, Y h:i A') }}</span>
                            </td>
                            <td class="py-3 px-4 text-end">
                                @if($app->status == 'Pending')
                                    <span class="badge bg-warning text-dark border border-warning px-3 py-2 rounded-pill"><i class="bi bi-hourglass-split me-1"></i> Pending Review</span>
                                @elseif($app->status == 'Approved')
                                    <span class="badge bg-success px-3 py-2 rounded-pill shadow-sm"><i class="bi bi-check-circle me-1"></i> Pre-Approved</span>
                                @else
                                    <span class="badge bg-danger px-3 py-2 rounded-pill shadow-sm"><i class="bi bi-x-circle me-1"></i> Rejected</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 mb-3"></i>
                                <h5>No active applications found.</h5>
                                <p>Once you apply to a scholarship, its status will be tracked here.</p>
                                <a href="{{ route('scholarships.index') }}" class="btn btn-outline-primary rounded-pill mt-2">Browse Scholarships</a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
