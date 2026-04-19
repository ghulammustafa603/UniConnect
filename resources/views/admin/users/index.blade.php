@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <h3 class="fw-bold text-danger"><i class="bi bi-shield-lock-fill me-2"></i>Accounts Management</h3>
        <div class="d-flex align-items-center">
            <form action="{{ route('admin.users.index') }}" method="GET" class="me-3">
                <div class="input-group input-group-sm shadow-sm">
                    <input type="text" name="search" class="form-control border-danger" placeholder="Search name or email..." value="{{ $search ?? '' }}">
                    <button class="btn btn-danger" type="submit"><i class="bi bi-search"></i></button>
                </div>
            </form>
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">Back to Dashboard</a>
        </div>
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
                    </td>
                    <td class="py-3 px-4 text-end">
                        <form action="{{ route('admin.users.destroy', $usr->user_id) }}" method="POST" class="d-inline" onsubmit="return confirm('WARNING: Are you certain you wish to completely wipe this user account from the system?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger rounded-circle shadow-sm" title="Suspend/Delete"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>


                @endforeach
            </tbody>
        </table>
    </div>
</div>
<div class="d-flex justify-content-center">{{ $users->links('pagination::bootstrap-5') }}</div>
@endsection
