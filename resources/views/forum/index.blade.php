@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-8 mx-auto text-center">
        <h2 class="fw-bold text-primary"><i class="bi bi-people-fill me-2"></i>Community Forum</h2>
        <p class="text-muted">Engage with alumni and fellow students. Ask questions or share experiences!</p>
    </div>
</div>

<div class="row">
    <div class="col-md-8 mx-auto mb-5">
        @if(session('success'))
            <div class="alert alert-success rounded-pill px-4 shadow-sm fw-bold"><i class="bi bi-check-circle me-1"></i> {{ session('success') }}</div>
        @endif

        <div class="glass-card p-4 mb-4">
            <form action="{{ route('forum.index') }}" method="GET" class="row g-2">
                <div class="col-md-10">
                    <input type="text" name="search" class="form-control form-control-lg border-primary shadow-sm" placeholder="Fuzzy Search discussions by category or keywords..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary-custom w-100 h-100 fw-bold">Search</button>
                </div>
            </form>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold text-secondary mb-0">Recent Discussions</h5>
            <a href="{{ route('forum.create') }}" class="btn btn-primary-custom px-4 fw-bold shadow-sm rounded-pill">
                <i class="bi bi-plus-lg me-1"></i> Start Discussion
            </a>
        </div>

        @forelse($posts as $post)
            <div class="glass-card mb-3 p-4 border-start border-4 @if($post->user->role == 'Alumni') border-success @elseif($post->user->role == 'Admin') border-danger @else border-primary @endif hover-shadow transition">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <span class="badge bg-light text-dark border border-secondary rounded-pill fw-semibold me-2 px-3">{{ $post->category }}</span>
                        <small class="text-muted"><i class="bi bi-clock me-1"></i>{{ \Carbon\Carbon::parse($post->created_at)->diffForHumans() }}</small>
                    </div>
                    <x-shortlist-button :model="$post" />
                </div>
                
                <p class="mt-3 mb-3 text-dark">{{ Str::limit($post->content, 200) }}</p>

                <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                    <div class="d-flex align-items-center">
                        <div class="fw-bold text-primary me-2">{{ $post->user->name }}</div>
                        <span class="badge @if($post->user->role == 'Alumni') bg-success @elseif($post->user->role == 'Admin') bg-danger @else bg-primary @endif" style="font-size: 0.65rem;">{{ $post->user->role }}</span>
                    </div>
                    <div>
                        <a href="{{ route('forum.show', $post->post_id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-bold">
                            <i class="bi bi-chat-left-text me-1"></i> {{ $post->replies_count }} Replies
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center text-muted p-5">
                <i class="bi bi-chat-square-dotted fs-1 mb-3"></i>
                <h5>No discussions yet.</h5>
                <p>Be the first to start a conversation!</p>
            </div>
        @endforelse

        <div class="mt-4 d-flex justify-content-center">
            {{ $posts->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection
