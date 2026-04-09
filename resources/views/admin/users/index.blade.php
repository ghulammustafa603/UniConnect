@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <h3 class="fw-bold text-danger"><i class="bi bi-shield-lock-fill me-2"></i>Accounts Management</h3>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">Back to Dashboard</a>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success rounded-pill fw-bold shadow-sm px-4">{{ session('success') }}</div>
@endif

<div class="glass-card mb-5 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 bg-transparent">
            <thead class="bg-light text-primary">
                <tr>
                    <th class="py-3 px-4">User Details</th>
                    <th class="py-3">Current Role</th>
                    <th class="py-3">Platform Activity</th>
                    <th class="py-3 px-4 text-end">Administrative Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $usr)
                <tr>
                    <td class="py-3 px-4">
                        <div class="fw-bold">{{ $usr->name }}</div>
                        <div class="text-secondary small">{{ $usr->email }}</div>
                        <div class="text-muted small mt-1"><i class="bi bi-globe me-1"></i>{{ $usr->country ?? 'N/A' }}</div>
                    </td>
                    <td class="py-3">
                        <span class="badge @if($usr->role == 'Admin') bg-danger @elseif($usr->role == 'Alumni') bg-success @else bg-primary @endif rounded-pill px-3 py-2 shadow-sm">{{ $usr->role }}</span>
                    </td>
                    <td class="py-3">
                        <span class="badge bg-light text-dark border me-1">{{ $usr->posts->count() ?? 0 }} Posts</span>
                        <span class="badge bg-light text-dark border">{{ $usr->applications->count() ?? 0 }} Apps</span>
                    </td>
                    <td class="py-3 px-4 text-end">
                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill me-2 fw-bold px-3" data-bs-toggle="modal" data-bs-target="#editRoleModal-{{ $usr->user_id }}">
                            <i class="bi bi-person-gear me-1"></i> Role
                        </button>
                        <form action="{{ route('admin.users.destroy', $usr->user_id) }}" method="POST" class="d-inline" onsubmit="return confirm('WARNING: Are you certain you wish to completely wipe this user account from the system?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger rounded-circle shadow-sm" title="Suspend/Delete"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>

                <!-- Role Edit Modal -->
                <div class="modal fade" id="editRoleModal-{{ $usr->user_id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <form action="{{ route('admin.users.update', $usr->user_id) }}" method="POST" class="modal-content glass-card border-0">
                            @csrf @method('PUT')
                            <div class="modal-header border-bottom border-light text-white bg-primary">
                                <h5 class="modal-title fw-bold">Modify User Privilege</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body p-4 bg-light">
                                <div class="alert alert-warning small border-warning"><i class="bi bi-lock me-2"></i>Security Policy: Password resets and email changes are locked to users directly. Admins may only arbitrate Roles.</div>
                                <label class="fw-bold mb-2 text-dark">Select Target Role for {{ $usr->name }}:</label>
                                <select name="role" class="form-select border-primary shadow-sm">
                                    <option value="Student" {{ $usr->role == 'Student' ? 'selected' : '' }}>Student (Default)</option>
                                    <option value="Alumni" {{ $usr->role == 'Alumni' ? 'selected' : '' }}>Alumni (Mentor)</option>
                                    <option value="Admin" {{ $usr->role == 'Admin' ? 'selected' : '' }}>Administrator (Warning: High Access)</option>
                                </select>
                            </div>
                            <div class="modal-footer border-0 bg-light">
                                <button type="submit" class="btn btn-success fw-bold px-4 rounded-pill shadow-sm">Commit Change</button>
                            </div>
                        </form>
                    </div>
                </div>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<div class="d-flex justify-content-center">{{ $users->links('pagination::bootstrap-5') }}</div>
@endsection
