@extends('layouts.app')

@section('content')
<div class="row mb-5">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="fw-bold text-dark">Platform Analytics & Command Center</h2>
                <p class="text-muted mb-0">Real-time oversight of UniConnect's global educational operations.</p>
            </div>
            <div class="text-end">
                <span class="badge bg-danger rounded-pill px-3 py-2 shadow-sm"><i class="bi bi-shield-check me-1"></i> Administrator Access</span>
            </div>
        </div>
    </div>
</div>

<!-- Statistical Analytics Grid -->
<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="glass-card p-4 border-0 shadow-sm border-top border-4 border-success h-100 transition hover-shadow">
            <div class="d-flex justify-content-between">
                <div>
                    <h6 class="text-uppercase text-muted fw-bold small">Forum Activity</h6>
                    <h2 class="fw-bold mb-0">{{ number_format($stats['totalPosts']) }}</h2>
                </div>
                <i class="bi bi-chat-dots fs-1 text-success opacity-25"></i>
            </div>
            <div class="mt-3 small">
                Total Community Discussions
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="glass-card p-4 border-0 shadow-sm border-top border-4 border-info h-100 transition hover-shadow">
            <div class="d-flex justify-content-between">
                <div>
                    <h6 class="text-uppercase text-muted fw-bold small">Reg. Userbase</h6>
                    <h2 class="fw-bold mb-0">{{ number_format($stats['totalUsers']) }}</h2>
                </div>
                <i class="bi bi-people fs-1 text-info opacity-25"></i>
            </div>
            <div class="mt-3 small">
                Active Student & Alumni Accounts
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="glass-card p-4 border-0 shadow-sm border-cyan h-100 bg-primary text-white transition hover-shadow">
            <h6 class="text-uppercase fw-bold small opacity-75">Account Moderation</h6>
            <div class="d-grid gap-2 mt-3">
                <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-light fw-bold rounded-pill">Manage Userbase</a>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-5">
    <div class="col-12">
        <div class="glass-card p-4 border-0 shadow-sm h-100">
            <h5 class="fw-bold mb-4"><i class="bi bi-layers-half me-2 text-primary"></i> System Management Modules</h5>
            <div class="row">
                <div class="col-md-4">
                    <a href="{{ route('admin.universities.index') }}" class="list-group-item list-group-item-action border-0 px-0 py-3 d-flex align-items-center">
                        <div class="bg-light p-2 rounded me-3"><i class="bi bi-bank text-primary"></i></div>
                        <div>
                            <div class="fw-bold">University Registry</div>
                            <div class="small text-muted">Directly manage institutional data.</div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('admin.scholarships.index') }}" class="list-group-item list-group-item-action border-0 px-0 py-3 d-flex align-items-center">
                        <div class="bg-light p-2 rounded me-3"><i class="bi bi-currency-dollar text-success"></i></div>
                        <div>
                            <div class="fw-bold">Scholarship Orchestration</div>
                            <div class="small text-muted">Manage global funding opportunities.</div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('forum.index') }}" class="list-group-item list-group-item-action border-0 px-0 py-3 d-flex align-items-center">
                        <div class="bg-light p-2 rounded me-3"><i class="bi bi-chat-quote text-info"></i></div>
                        <div>
                            <div class="fw-bold">Community Moderation</div>
                            <div class="small text-muted">Oversee forum discussions.</div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js Logic -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('applicationStatusChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Pending', 'Approved', 'Rejected'],
                datasets: [{
                    data: [
                        {{ $stats['pendingCount'] }}, 
                        {{ $stats['approvedCount'] }}, 
                        {{ $stats['rejectedCount'] }}
                    ],
                    backgroundColor: [
                        '#ffc107', // Warning/Yellow for Pending
                        '#198754', // Success/Green for Approved
                        '#dc3545'  // Danger/Red for Rejected
                    ],
                    borderWidth: 0,
                    hoverOffset: 15
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right',
                        labels: {
                            padding: 20,
                            font: { size: 14, weight: 'bold' }
                        }
                    }
                },
                cutout: '70%'
            }
        });
    });
</script>

<style>
    .transition { transition: all 0.3s ease-in-out; }
    .hover-shadow:hover { box-shadow: 0 0.5rem 1.5rem rgba(0,0,0,0.1) !important; transform: translateY(-3px); }
    .border-cyan { border-top: 4px solid #0dcaf0 !important; }
</style>
@endsection
