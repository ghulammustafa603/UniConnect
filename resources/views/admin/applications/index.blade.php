@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h3 class="fw-bold text-dark"><i class="bi bi-file-earmark-check me-2"></i>Scholarship Application Management</h3>
        <p class="text-muted">Review and process student submissions for specialized funding programs.</p>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success rounded-pill px-4 shadow-sm fw-bold mb-4">
        <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
    </div>
@endif

<div class="glass-card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 bg-transparent">
            <thead class="bg-dark text-white">
                <tr>
                    <th class="py-3 px-4">Student</th>
                    <th class="py-3">Scholarship & Institution</th>
                    <th class="py-3">Submission Date</th>
                    <th class="py-3">Current Status</th>
                    <th class="py-3 px-4 text-end">Management Actions</th>
                </tr>
            </thead>
            <tbody class="bg-light">
                @forelse($applications as $app)
                <tr class="border-bottom">
                    <td class="py-3 px-4">
                        <div class="fw-bold text-primary">{{ $app->user->name }}</div>
                        <div class="text-secondary small">{{ $app->user->email }}</div>
                    </td>
                    <td class="py-3">
                        <div class="fw-bold text-dark">{{ $app->scholarship->title }}</div>
                        <div class="text-muted small"><i class="bi bi-bank me-1"></i>{{ $app->scholarship->university->name ?? 'N/A' }}</div>
                    </td>
                    <td class="py-3">
                        <div class="text-dark small">{{ \Carbon\Carbon::parse($app->application_date)->format('M d, Y') }}</div>
                        <div class="text-muted small">{{ \Carbon\Carbon::parse($app->application_date)->diffForHumans() }}</div>
                    </td>
                    <td class="py-3">
                        <span class="badge rounded-pill px-3 py-2 shadow-sm
                            @if($app->status == 'Approved') bg-success 
                            @elseif($app->status == 'Rejected') bg-danger 
                            @else bg-warning text-dark @endif">
                            {{ $app->status }}
                        </span>
                    </td>
                    <td class="py-3 px-4 text-end">
                        @if($app->status == 'Pending')
                        <div class="d-flex justify-content-end gap-2">
                            <form action="{{ route('admin.applications.approve', $app->application_id) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-success rounded-pill fw-bold px-3">Approve</button>
                            </form>
                            <form action="{{ route('admin.applications.reject', $app->application_id) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill fw-bold px-3">Reject</button>
                            </form>
                        </div>
                        @else
                        <span class="text-muted small italic">Processed</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="py-5 text-center text-muted">
                        <i class="bi bi-inbox fs-1 mb-3"></i>
                        <h5>No applications found.</h5>
                        <p>Student submissions will appear here for review.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="d-flex justify-content-center mt-4">
    {{ $applications->links('pagination::bootstrap-5') }}
</div>
@endsection
