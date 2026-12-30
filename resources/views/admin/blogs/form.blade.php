@extends('admin.layout')
@section('title', $blog->exists ? 'Edit Blog' : 'Create Blog')
@section('header', $blog->exists ? 'Edit Blog Post' : 'Create Blog Post')

@section('content')
<div class="card">
    <form action="{{ $blog->exists ? route('admin.blogs.update', $blog) : route('admin.blogs.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if($blog->exists) @method('PUT') @endif

        <div class="form-grid">
            <div class="form-group full">
                <label>Blog Title *</label>
                <input type="text" name="title" value="{{ old('title', $blog->title) }}" required>
            </div>
            <div class="form-group">
                <label>URL Slug (auto-generated if blank)</label>
                <input type="text" name="slug" value="{{ old('slug', $blog->slug) }}" placeholder="my-awesome-blog-post">
            </div>
            <div class="form-group">
                <label>Category *</label>
                <input type="text" name="category" list="catList" value="{{ old('category', $blog->category ?: 'Travel') }}" required>
                <datalist id="catList">
                    @foreach($categories as $c)<option value="{{ $c->name }}">@endforeach
                </datalist>
            </div>
            <div class="form-group">
                <label>Author</label>
                <input type="text" name="author" value="{{ old('author', $blog->author ?: (auth()->user()->name ?? 'Admin')) }}">
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <option value="published" {{ old('status', $blog->status) === 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ old('status', $blog->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                </select>
            </div>
            <div class="form-group">
                <label>Featured Image Upload</label>
                <input type="file" name="featured_image" accept="image/*">
            </div>
            <div class="form-group">
                <label>Or Existing Image Path / URL</label>
                <input type="text" name="featured_image_url" value="{{ old('featured_image_url', $blog->featured_image) }}" placeholder="images/DSC09631-scaled.jpg">
            </div>
            <div class="form-group full">
                <label>Excerpt (Summary)</label>
                <textarea name="excerpt" rows="2">{{ old('excerpt', $blog->excerpt) }}</textarea>
            </div>
            <div class="form-group full">
                <label>Content (HTML supported)</label>
                <textarea name="content" rows="10">{{ old('content', $blog->content) }}</textarea>
            </div>

            <div class="form-group full" style="border-top:1px solid var(--border); padding-top:16px;">
                <h3 style="font-size:15px; color:var(--accent); margin-bottom:6px;"><i class="fas fa-magnifying-glass-chart"></i> SEO Optimization</h3>
            </div>
            <div class="form-group">
                <label>Meta Title</label>
                <input type="text" name="meta_title" value="{{ old('meta_title', $blog->meta_title) }}">
            </div>
            <div class="form-group">
                <label>Canonical URL</label>
                <input type="url" name="canonical_url" value="{{ old('canonical_url', $blog->canonical_url) }}">
            </div>
            <div class="form-group full">
                <label>Meta Description</label>
                <textarea name="meta_description" rows="2">{{ old('meta_description', $blog->meta_description) }}</textarea>
            </div>
            <div class="form-group full">
                <label>Meta Keywords</label>
                <input type="text" name="meta_keywords" value="{{ old('meta_keywords', $blog->meta_keywords) }}">
            </div>
        </div>

        <div style="display:flex; gap:12px; margin-top:12px;">
            <button type="submit" class="btn btn-gold"><i class="fas fa-save"></i> {{ $blog->exists ? 'Update Blog' : 'Publish Blog' }}</button>
            <a href="{{ route('admin.blogs.index') }}" class="btn btn-ghost">Cancel</a>
        </div>
    </form>
</div>
@endsection
