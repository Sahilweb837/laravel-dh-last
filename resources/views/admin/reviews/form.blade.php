@extends('admin.layout')
@section('title', $review->exists ? 'Edit Review' : 'Add Review')
@section('header', $review->exists ? 'Edit Guest Review' : 'Add Guest Review')

@section('content')
<div class="card">
    <form action="{{ $review->exists ? route('admin.reviews.update', $review) : route('admin.reviews.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if($review->exists) @method('PUT') @endif
        <div class="form-grid">
            <div class="form-group">
                <label>Reviewer Name *</label>
                <input type="text" name="reviewer_name" value="{{ old('reviewer_name', $review->reviewer_name) }}" required>
            </div>
            <div class="form-group">
                <label>Rating (1–5) *</label>
                <select name="rating">@for($i=5;$i>=1;$i--)<option value="{{ $i }}" {{ old('rating', $review->rating) == $i ? 'selected' : '' }}>{{ $i }} Stars</option>@endfor</select>
            </div>
            <div class="form-group">
                <label>Guest Type</label>
                <input type="text" name="guest_type" value="{{ old('guest_type', $review->guest_type) }}" placeholder="Holiday | Family">
            </div>
            <div class="form-group">
                <label>Source</label>
                <input type="text" name="review_source" value="{{ old('review_source', $review->review_source ?: 'Google') }}">
            </div>
            <div class="form-group">
                <label>Review Date</label>
                <input type="date" name="review_date" value="{{ old('review_date', $review->review_date?->format('Y-m-d')) }}">
            </div>
            <div class="form-group">
                <label>Reviewer Photo (optional)</label>
                <input type="file" name="reviewer_image" accept="image/*">
            </div>
            <div class="form-group full">
                <label>Review Text *</label>
                <textarea name="review_text" rows="4" required>{{ old('review_text', $review->review_text) }}</textarea>
            </div>
            <div class="form-group">
                <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                    <input type="checkbox" name="status" value="1" {{ old('status', $review->status) ? 'checked' : '' }}> Visible on website
                </label>
            </div>
        </div>
        <button type="submit" class="btn btn-gold"><i class="fas fa-save"></i> Save Review</button>
        <a href="{{ route('admin.reviews.index') }}" class="btn btn-ghost">Cancel</a>
    </form>
</div>
@endsection
