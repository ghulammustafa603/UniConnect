@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row mb-5 text-center">
        <div class="col-12">
            <h1 class="fw-bold display-5 text-primary"><i class="bi bi-bookmark-heart text-danger"></i> My Shortlist</h1>
            <p class="text-muted fs-5">Your saved Universities, Scholarships, and Discussions in one place.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <!-- Universities Section -->
        <div class="col-12 mb-5">
            <h3 class="fw-bold border-bottom pb-2 mb-4 text-dark"><i class="bi bi-building me-2 text-primary"></i>Shortlisted Universities</h3>
            @if($universities->isEmpty())
                <div class="alert alert-light border border-secondary border-opacity-25" role="alert">
                    <i class="bi bi-info-circle me-2"></i> You haven't bookmarked any universities yet.
                </div>
            @else
                <div class="row g-4">
                    @foreach($universities as $university)
                        <div class="col-md-6 col-lg-4">
                            <div class="card glass-card h-100 border-0 rounded-4">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <h5 class="card-title fw-bold mb-0 text-dark">{{ $university->name }}</h5>
                                        <x-shortlist-button :model="$university" />
                                    </div>
                                    <p class="text-muted small"><i class="bi bi-geo-alt-fill text-danger me-1"></i>{{ $university->country ?? 'Unknown' }}</p>
                                    @if($university->ranking)
                                        <span class="badge bg-primary mb-2">Rank #{{ $university->ranking }}</span>
                                    @endif
                                </div>
                                <div class="card-footer bg-transparent border-0 pb-3 text-end">
                                    <a href="{{ route('universities.index') }}" class="btn btn-sm btn-outline-dark rounded-pill px-3">View Details</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Scholarships Section -->
        <div class="col-12 mb-5">
            <h3 class="fw-bold border-bottom pb-2 mb-4 text-dark"><i class="bi bi-mortarboard me-2 text-success"></i>Shortlisted Scholarships</h3>
            @if($scholarships->isEmpty())
                <div class="alert alert-light border border-secondary border-opacity-25" role="alert">
                    <i class="bi bi-info-circle me-2"></i> You haven't bookmarked any scholarships yet.
                </div>
            @else
                <div class="row g-4">
                    @foreach($scholarships as $scholarship)
                        <div class="col-md-6 col-lg-4">
                            <div class="card glass-card h-100 border-0 rounded-4">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <h5 class="card-title fw-bold mb-0 text-success">{{ $scholarship->title }}</h5>
                                        <x-shortlist-button :model="$scholarship" />
                                    </div>
                                    <h6 class="text-muted"><i class="bi bi-building"></i> {{ optional($scholarship->university)->name ?? 'N/A' }}</h6>
                                    <p class="mb-1 text-dark fw-semibold mt-3"><i class="bi bi-cash me-1"></i>Amount: ${{ number_format($scholarship->amount, 2) }}</p>
                                    <p class="mb-0 text-danger small"><i class="bi bi-calendar-event me-1"></i>Deadline: {{ \Carbon\Carbon::parse($scholarship->deadline)->format('d M, Y') }}</p>
                                </div>
                                <div class="card-footer bg-transparent border-0 pb-3 text-end">
                                    <a href="{{ route('scholarships.show', $scholarship->scholarship_id) }}" class="btn btn-sm btn-outline-success rounded-pill px-3">Details</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Saved Discussions Section -->
        <div class="col-12 mb-5">
            <h3 class="fw-bold border-bottom pb-2 mb-4 text-dark"><i class="bi bi-chat-left-text me-2 text-info"></i>Saved Discussions</h3>
            @if($posts->isEmpty())
                <div class="alert alert-light border border-secondary border-opacity-25" role="alert">
                    <i class="bi bi-info-circle me-2"></i> You haven't bookmarked any forum discussions yet.
                </div>
            @else
                <div class="row g-4">
                    @foreach($posts as $post)
                        <div class="col-md-12">
                            <div class="card glass-card border-0 rounded-4">
                                <div class="card-body p-4">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <span class="badge bg-secondary mb-2">{{ $post->category ?? 'General' }}</span>
                                            <h5 class="card-title fw-bold text-dark">{{ Str::limit($post->content, 120) }}</h5>
                                            <p class="text-muted small mb-0 mt-2">
                                                <i class="bi bi-person-circle"></i> By {{ optional($post->user)->name ?? 'Anonymous' }} &bull; 
                                                <i class="bi bi-reply-fill text-primary ms-2"></i> {{ $post->replies_count }} updates
                                            </p>
                                        </div>
                                        <div class="d-flex align-items-center ms-4">
                                            <a href="{{ route('forum.show', $post->post_id) }}" class="btn btn-dark btn-sm rounded-pill px-4 py-2 me-3 fw-bold shadow-sm">Enter</a>
                                            <x-shortlist-button :model="$post" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>
</div>
@endsection
