@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <h3 class="fw-bold text-primary"><i class="bi bi-bank2 me-2"></i>Global Universities Registry</h3>
        <div>
            <form action="{{ route('admin.universities.sync') }}" method="POST" class="d-inline border-end pe-3 me-2">
                @csrf
                <button type="submit" class="btn btn-warning btn-sm fw-bold text-dark shadow-sm"><i class="bi bi-cloud-arrow-down-fill me-1"></i> Trigger API Sync</button>
            </form>
            <button class="btn btn-primary btn-sm fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#createUniModal"><i class="bi bi-plus-lg me-1"></i> Add Manual Record</button>
        </div>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success rounded-pill fw-bold shadow-sm px-4"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}</div>
@endif

<div class="glass-card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 bg-transparent">
            <thead class="bg-primary text-white">
                <tr>
                    <th class="py-3 px-4">Institution Identifier</th>
                    <th class="py-3 text-center">Global Rank</th>
                    <th class="py-3">Tuition Fee Assessment</th>
                    <th class="py-3 px-4 text-end">Edit Registry</th>
                </tr>
            </thead>
            <tbody class="bg-light">
                @foreach($universities as $uni)
                <tr class="border-bottom">
                    <td class="py-3 px-4">
                        <div class="fw-bold text-dark fs-6">{{ $uni->name }}</div>
                        <div class="text-secondary small mt-1"><i class="bi bi-geo-alt-fill text-danger me-1"></i>{{ $uni->country }}</div>
                        <a href="{{ $uni->website }}" target="_blank" class="text-primary small text-decoration-none mt-1 d-block"><i class="bi bi-link-45deg"></i> Directory Website</a>
                    </td>
                    <td class="py-3 text-center">
                        <span class="badge bg-dark fw-bold px-3 py-2 fs-7 rounded-pill">{{ $uni->ranking }}</span>
                    </td>
                    <td class="py-3">
                        <div class="fw-bold text-success">${{ number_format($uni->tuition_fee) }}</div>
                    </td>
                    <td class="py-3 px-4 text-end">
                        <button class="btn btn-sm btn-light border shadow-sm text-primary rounded-circle me-1" data-bs-toggle="modal" data-bs-target="#editUniModal-{{ $uni->university_id }}"><i class="bi bi-pencil-square"></i></button>
                        <form action="{{ route('admin.universities.destroy', $uni->university_id) }}" method="POST" class="d-inline" onsubmit="return confirm('Obliterate this University from database?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger border shadow-sm rounded-circle"><i class="bi bi-trash-fill"></i></button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<div class="d-flex justify-content-center mt-4">{{ $universities->links('pagination::bootstrap-5') }}</div>

<!-- Create Modal -->
<div class="modal fade" id="createUniModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('admin.universities.store') }}" method="POST" class="modal-content glass-card border-0">
            @csrf
            <div class="modal-header bg-primary text-white border-0">
                <h5 class="modal-title fw-bold">Manual Record Entry</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4 bg-light">
                <div class="mb-3">
                    <label class="form-label fw-bold small text-secondary">Institution Name</label>
                    <input type="text" name="name" class="form-control border-primary shadow-sm" required>
                </div>
                <div class="row mb-3">
                    <div class="col-6">
                        <label class="form-label fw-bold small text-secondary">Country</label>
                        <input type="text" name="country" class="form-control border-primary shadow-sm" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-bold small text-secondary">Global Rank</label>
                        <input type="number" name="ranking" class="form-control border-primary shadow-sm" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold small text-secondary">Tuition Fee ($)</label>
                    <input type="number" name="tuition_fee" class="form-control border-primary shadow-sm" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold small text-secondary">Website URL</label>
                    <input type="url" name="website" class="form-control border-primary shadow-sm" required>
                </div>
                <div class="mb-0">
                    <label class="form-label fw-bold small text-secondary">Programs (Comma separated)</label>
                    <textarea name="programs" class="form-control border-primary shadow-sm" rows="3" required></textarea>
                </div>
            </div>
            <div class="modal-footer border-0 bg-light">
                <button type="submit" class="btn btn-primary fw-bold px-4 rounded-pill shadow-sm">Save Institution</button>
            </div>
        </form>
    </div>
</div>

@foreach($universities as $uni)
<!-- Edit Modal for {{ $uni->name }} -->
<div class="modal fade" id="editUniModal-{{ $uni->university_id }}" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('admin.universities.update', $uni->university_id) }}" method="POST" class="modal-content glass-card border-0">
            @csrf @method('PUT')
            <div class="modal-header bg-dark text-white border-0">
                <h5 class="modal-title fw-bold">Edit Registry Record</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4 bg-light">
                <div class="mb-3">
                    <label class="form-label fw-bold small text-secondary">Institution Name</label>
                    <input type="text" name="name" class="form-control border-dark shadow-sm" value="{{ $uni->name }}" required>
                </div>
                <div class="row mb-3">
                    <div class="col-6">
                        <label class="form-label fw-bold small text-secondary">Country</label>
                        <input type="text" name="country" class="form-control border-dark shadow-sm" value="{{ $uni->country }}" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-bold small text-secondary">Global Rank</label>
                        <input type="number" name="ranking" class="form-control border-dark shadow-sm" value="{{ $uni->ranking }}" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold small text-secondary">Tuition Fee ($)</label>
                    <input type="number" name="tuition_fee" class="form-control border-dark shadow-sm" value="{{ $uni->tuition_fee }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold small text-secondary">Website URL</label>
                    <input type="url" name="website" class="form-control border-dark shadow-sm" value="{{ $uni->website }}" required>
                </div>
                <div class="mb-0">
                    <label class="form-label fw-bold small text-secondary">Programs</label>
                    <textarea name="programs" class="form-control border-dark shadow-sm" rows="3" required>{{ $uni->programs }}</textarea>
                </div>
            </div>
            <div class="modal-footer border-0 bg-light">
                <button type="submit" class="btn btn-dark fw-bold px-4 rounded-pill shadow-sm">Update Record</button>
            </div>
        </form>
    </div>
</div>
@endforeach
@endsection
