@props(['model'])

@php
    $isShortlisted = auth()->check() ? auth()->user()->hasShortlisted($model) : false;
@endphp

<form action="{{ route('shortlist.toggle') }}" method="POST" class="d-inline">
    @csrf
    <input type="hidden" name="shortlistable_id" value="{{ $model->getKey() }}">
    <input type="hidden" name="shortlistable_type" value="{{ get_class($model) }}">
    
    <button type="submit" 
            class="btn btn-sm {{ $isShortlisted ? 'btn-primary' : 'btn-outline-primary' }} rounded-circle shadow-sm" 
            title="{{ $isShortlisted ? 'Remove from Shortlist' : 'Add to Shortlist' }}"
            style="width: 40px; height: 40px; display: inline-flex; align-items: center; justify-content: center; transition: all 0.2s;">
        <i class="bi {{ $isShortlisted ? 'bi-bookmark-fill' : 'bi-bookmark' }} fs-5"></i>
    </button>
</form>
