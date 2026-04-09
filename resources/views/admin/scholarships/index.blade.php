@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <h3 class="fw-bold text-success"><i class="bi bi-currency-dollar me-2"></i>Scholarship Orchestration</h3>
        <div>
            <form action="{{ route('admin.scholarships.sync') }}" method="POST" class="d-inline border-end pe-3 me-2">
                @csrf
                <button type="submit" class="btn btn-warning btn-sm fw-bold text-dark shadow-sm"><i class="bi bi-cloud-arrow-down-fill me-1"></i> Trigger Global Sync</button>
            </form>
            <button class="btn btn-success btn-sm fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#createScholarshipModal">
                <i class="bi bi-plus-lg me-1"></i> Appoint New Scholarship
            </button>
        </div>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success rounded-pill fw-bold shadow-sm px-4">{{ session('success') }}</div>
@endif

<div class="glass-card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 bg-transparent">
            <thead class="bg-success text-white">
                <tr>
                    <th class="py-3 px-4">Award Title & Institution</th>
                    <th class="py-3">Funding Amount</th>
                    <th class="py-3">Strict Deadline</th>
                    <th class="py-3 px-4 text-end">Registry Controls</th>
                </tr>
            </thead>
            <tbody class="bg-light">
                @foreach($scholarships as $scholarship)
                <tr>
                    <td class="py-3 px-4">
                        <div class="fw-bold text-dark fs-6">{{ $scholarship->title }}</div>
                        <div class="text-secondary small mt-1 border-start border-3 border-success ps-2 bg-white d-inline-block py-1 pe-2 rounded shadow-sm">
                            <i class="bi bi-building me-1 text-muted"></i>{{ $scholarship->university->name ?? 'Unknown Partner' }}
                        </div>
                    </td>
                    <td class="py-3">
                        <div class="fw-bold fs-5 text-success">${{ number_format($scholarship->amount) }}</div>
                    </td>
                    <td class="py-3">
                        @if(\Carbon\Carbon::parse($scholarship->deadline)->isPast())
                            <span class="badge bg-danger rounded-pill px-3 py-2"><i class="bi bi-exclamation-circle me-1"></i>Expired</span>
                        @else
                            <span class="badge bg-dark rounded-pill px-3 py-2 shadow-sm">{{ \Carbon\Carbon::parse($scholarship->deadline)->format('M d, Y') }}</span>
                        @endif
                    </td>
                    <td class="py-3 px-4 text-end">
                        <form action="{{ route('admin.scholarships.destroy', $scholarship->scholarship_id) }}" method="POST" class="d-inline" onsubmit="return confirm('Revoke this scholarship entirely?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger px-3 rounded-pill fw-bold"><i class="bi bi-x-circle me-1"></i> Revoke</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<div class="d-flex justify-content-center mt-4">{{ $scholarships->links('pagination::bootstrap-5') }}</div>

<!-- Create Modal -->
<div class="modal fade" id="createScholarshipModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('admin.scholarships.store') }}" method="POST" class="modal-content glass-card border-0">
            @csrf
            <div class="modal-header bg-success text-white border-0">
                <h5 class="modal-title fw-bold">Appoint New Scholarship</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4 bg-light">
                <div class="mb-3">
                    <label class="form-label fw-bold small text-secondary">Partner University</label>
                    <select name="university_id" class="form-select border-success shadow-sm" required>
                        <option value="">Select Institution...</option>
                        @foreach($universities as $uni)
                            <option value="{{ $uni->university_id }}">{{ $uni->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold small text-secondary">Scholarship Title</label>
                    <input type="text" name="title" class="form-control border-success shadow-sm" placeholder="e.g. Excellence Fellowship 2026" required>
                </div>
                <div class="row mb-3">
                    <div class="col-6">
                        <label class="form-label fw-bold small text-secondary">Amount ($)</label>
                        <input type="number" name="amount" class="form-control border-success shadow-sm" placeholder="10000" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-bold small text-secondary">Deadline</label>
                        <input type="date" name="deadline" class="form-control border-success shadow-sm" required>
                    </div>
                </div>
                <div class="mb-0">
                    <label class="form-label fw-bold small text-secondary">Eligibility Criteria</label>
                    <textarea name="eligibility_criteria" class="form-control border-success shadow-sm" rows="4" placeholder="Detail the requirements..." required></textarea>
                </div>
            </div>
            <div class="modal-footer border-0 bg-light">
                <button type="submit" class="btn btn-success fw-bold px-4 rounded-pill shadow-sm">Save Registry</button>
            </div>
        </form>
    </div>
</div>
@endsection
