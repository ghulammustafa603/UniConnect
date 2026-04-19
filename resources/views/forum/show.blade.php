@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <a href="{{ route('forum.index') }}" class="btn btn-outline-secondary btn-sm mb-3">
            <i class="bi bi-arrow-left"></i> Back to Forum
        </a>

        @if(session('success'))
            <div class="alert alert-success rounded-pill px-4 shadow-sm fw-bold"><i class="bi bi-check-circle me-1"></i> {{ session('success') }}</div>
        @endif

        <!-- Original Post -->
        <div class="glass-card mb-4 p-4 border-start border-4 @if($post->user->role == 'Alumni') border-success @elseif($post->user->role == 'Admin') border-danger @else border-primary @endif shadow-sm">
            <div class="d-flex justify-content-between">
                <div>
                    <h5 class="fw-bold text-primary mb-1">{{ $post->user->name }} <span class="badge @if($post->user->role == 'Alumni') bg-success @elseif($post->user->role == 'Admin') bg-danger @else bg-primary @endif fw-normal ms-1" style="font-size:0.7rem">{{ $post->user->role }}</span></h5>
                    <span class="badge bg-light text-dark border border-secondary rounded-pill px-2" style="font-size:0.7rem">{{ $post->category }}</span>
                    <small class="text-muted ms-2">{{ \Carbon\Carbon::parse($post->created_at)->format('M d, Y h:i A') }}</small>
                </div>
                
                <div class="d-flex align-items-center">
                    <x-shortlist-button :model="$post" />
                    
                    @if(Auth::user()->user_id == $post->user_id || Auth::user()->role == 'Admin')
                    <div class="dropdown ms-2">
                        <button class="btn btn-sm btn-light rounded-circle" type="button" data-bs-toggle="dropdown"><i class="bi bi-three-dots-vertical"></i></button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                            @if(Auth::user()->user_id == $post->user_id)
                            <li><a class="dropdown-item" href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#editPostModal"><i class="bi bi-pencil me-2 text-warning"></i>Edit</a></li>
                            @endif
                            <li>
                                <form action="{{ route('forum.destroy', $post->post_id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this post?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="dropdown-item text-danger"><i class="bi bi-trash me-2"></i>Delete</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                    @endif
                </div>
            </div>
            
            <p class="mt-4 mb-2 lh-lg text-dark fw-medium" style="white-space: pre-line;">{{ $post->content }}</p>
        </div>

        <!-- Replies Section -->
        <div class="ps-4 mb-4 border-start border-2 ms-3 border-secondary">
            <h6 class="fw-bold mb-3 text-secondary"><i class="bi bi-reply-fill me-1"></i> Threaded Replies ({{ $post->replies_count }})</h6>
            
            @forelse($post->replies as $reply)
                <div class="glass-card mb-3 p-3 bg-white border border-light">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-person-circle fs-3 me-2 text-secondary"></i>
                            <div>
                                <span class="fw-bold small {{ $reply->user->role == 'Alumni' ? 'text-success' : 'text-primary' }}">{{ $reply->user->name }}</span> 
                                <span class="badge bg-secondary ms-1 fw-normal" style="font-size:0.6rem">{{ $reply->user->role }}</span>
                                <br>
                                <small class="text-muted" style="font-size:0.7rem">{{ \Carbon\Carbon::parse($reply->timestamp)->diffForHumans() }}</small>
                            </div>
                        </div>
                        @if(Auth::user()->user_id == $reply->user_id || Auth::user()->role == 'Admin')
                            <form action="{{ route('forum.reply.destroy', $reply->reply_id) }}" method="POST" onsubmit="return confirm('Delete reply?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm text-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        @endif
                    </div>
                    <p class="mb-0 small text-dark ms-5">{{ $reply->message }}</p>
                </div>
            @empty
                <p class="text-muted small italic ms-5 mb-4">No replies yet.</p>
            @endforelse

            <!-- Add Reply Form -->
            <div class="mt-4 pt-3">
                <form action="{{ route('forum.reply.store', $post->post_id) }}" method="POST">
                    @csrf
                    <div class="d-flex">
                        <textarea name="message" class="form-control form-control-sm bg-light shadow-sm me-2 border-primary border-opacity-25" rows="1" placeholder="Write a reply..." required style="resize:none; padding-top: 10px;"></textarea>
                        <button type="submit" class="btn btn-primary-custom btn-sm fw-bold shadow-sm px-4">Reply</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit Modal -->
@if(Auth::user()->user_id == $post->user_id)
<div class="modal fade" id="editPostModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('forum.update', $post->post_id) }}" method="POST" class="modal-content glass-card border-0">
            @csrf @method('PUT')
            <div class="modal-header border-bottom border-light">
                <h5 class="modal-title fw-bold">Edit Post</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <textarea name="content" class="form-control" rows="5" required>{{ $post->content }}</textarea>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary fw-bold px-4">Save Changes</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection
