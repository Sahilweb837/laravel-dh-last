@extends('admin.layout')
@section('title', $room->exists ? 'Edit Room' : 'Add Room')
@section('header', $room->exists ? 'Edit Room: ' . $room->name : 'Add Room')

@section('content')
<div class="card">
    <form action="{{ $room->exists ? route('admin.rooms.update', $room) : route('admin.rooms.store') }}" method="POST">
        @csrf
        @if($room->exists) @method('PUT') @endif
        <div class="form-grid">
            <div class="form-group"><label>Room Name *</label><input type="text" name="name" value="{{ old('name', $room->name) }}" required></div>
            <div class="form-group"><label>URL Slug</label><input type="text" name="slug" value="{{ old('slug', $room->slug) }}"></div>
            <div class="form-group full"><label>Short Heading *</label><input type="text" name="short_title" value="{{ old('short_title', $room->short_title) }}" required></div>
            <div class="form-group"><label>Inventory Label</label><input type="text" name="room_count_label" value="{{ old('room_count_label', $room->room_count_label) }}" placeholder="40 ROOMS"></div>
            <div class="form-group"><label>Price per Night (₹)</label><input type="number" step="0.01" name="price_per_night" value="{{ old('price_per_night', $room->price_per_night) }}"></div>
            <div class="form-group"><label>Card Image Path</label><input type="text" name="card_image" value="{{ old('card_image', $room->card_image) }}" placeholder="images/executivesuite.jpg"></div>
            <div class="form-group"><label>Hero Image Path</label><input type="text" name="hero_image" value="{{ old('hero_image', $room->hero_image) }}" placeholder="images/executivesuite2.jpg"></div>
            <div class="form-group"><label>Bed Type</label><input type="text" name="bed_type" value="{{ old('bed_type', $room->bed_type) }}"></div>
            <div class="form-group"><label>Size (sq ft)</label><input type="text" name="size_sqft" value="{{ old('size_sqft', $room->size_sqft) }}"></div>
            <div class="form-group full"><label>Description *</label><textarea name="description" rows="4" required>{{ old('description', $room->description) }}</textarea></div>
            <div class="form-group full"><label>Amenities (one per line)</label><textarea name="amenities_text" rows="4">{{ old('amenities_text', implode("\n", $room->amenities ?? [])) }}</textarea></div>
            <div class="form-group"><label>SEO Meta Title</label><input type="text" name="meta_title" value="{{ old('meta_title', $room->meta_title) }}"></div>
            <div class="form-group"><label>SEO Meta Keywords</label><input type="text" name="meta_keywords" value="{{ old('meta_keywords', $room->meta_keywords) }}"></div>
            <div class="form-group full"><label>SEO Meta Description</label><textarea name="meta_description" rows="2">{{ old('meta_description', $room->meta_description) }}</textarea></div>
            <div class="form-group"><label style="display:flex;align-items:center;gap:8px;cursor:pointer;"><input type="checkbox" name="is_active" value="1" {{ old('is_active', $room->is_active) ? 'checked' : '' }}> Active on site</label></div>
        </div>
        <button type="submit" class="btn btn-gold"><i class="fas fa-save"></i> Save Room</button>
        <a href="{{ route('admin.rooms.index') }}" class="btn btn-ghost">Cancel</a>
    </form>
</div>
@endsection
