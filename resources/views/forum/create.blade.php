@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <a href="{{ route('forum.index') }}" class="btn btn-outline-secondary btn-sm mb-3">
            <i class="bi bi-arrow-left"></i> Back to Forum
        </a>

        <div class="glass-card p-5 border-top border-4 border-primary shadow-lg">
            <div class="text-center mb-4">
                <h2 class="fw-bold text-primary">Start a New Discussion</h2>
                <p class="text-muted">Share your experiences or ask a query from the community.</p>
            </div>

            <form action="{{ route('forum.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="form-label fw-bold text-secondary">Topic Category</label>
                    <input type="text" name="category" class="form-control form-control-lg bg-light" placeholder="e.g. Admissions, Scholarships, Visa Advice" required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold text-secondary">Discussion Content</label>
                    <textarea name="content" class="form-control form-control-lg bg-light" rows="6" placeholder="Describe your topic in detail..." required></textarea>
                </div>

                <div class="d-grid shadow-sm">
                    <button type="submit" class="btn btn-primary-custom btn-lg fw-bold">
                        Publish Thread <i class="bi bi-send ms-2"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
