@extends('admin.layout')
@section('title', 'Manage Blogs')
@section('header', 'Blogs & Articles')

@section('content')
<div class="card" style="margin-bottom:20px; display:flex; justify-content:space-between; flex-wrap:wrap; gap:12px; align-items:center;">
    <form method="GET" style="display:flex; gap:10px; flex-wrap:wrap;">
        <input type="text" name="q" value="{{ $search }}" placeholder="Search title or category..." style="width:240px;">
        <select name="status" style="width:150px;">
            <option value="">All Status</option>
            <option value="published" {{ $status === 'published' ? 'selected' : '' }}>Published</option>
            <option value="draft" {{ $status === 'draft' ? 'selected' : '' }}>Draft</option>
        </select>
        <button type="submit" class="btn btn-ghost">Filter</button>
    </form>
    <div style="display:flex; gap:10px;">
        <a href="{{ route('admin.blogs.builder') }}" class="btn btn-gold"><i class="fas fa-cubes"></i> Visual Builder</a>
        <a href="{{ route('admin.blogs.create') }}" class="btn btn-sky"><i class="fas fa-plus"></i> Classic Editor</a>
    </div>
</div>

<div class="card" style="padding:0; overflow-x:auto;">
    <table>
        <thead>
            <tr>
                <th>Post</th>
                <th>Category</th>
                <th>Mode</th>
                <th>Status</th>
                <th>Views</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($blogs as $blog)
            <tr>
                <td style="display:flex; gap:12px; align-items:center;">
                    <img src="{{ $blog->image_url }}" alt="" style="width:56px;height:40px;object-fit:cover;border-radius:6px;">
                    <div>
                        <strong style="color:#fff;">{{ \Illuminate\Support\Str::limit($blog->title, 52) }}</strong><br>
                        <small style="color:var(--muted);">/blog/{{ $blog->category_slug }}/{{ $blog->slug }}</small>
                    </div>
                </td>
                <td><span class="badge badge-blue">{{ $blog->category }}</span></td>
                <td><small style="color:var(--muted);">{{ strtoupper($blog->content_format) }}</small></td>
                <td><span class="badge {{ $blog->status === 'published' ? 'badge-green' : 'badge-yellow' }}">{{ $blog->status }}</span></td>
                <td>{{ number_format($blog->views) }}</td>
                <td style="white-space:nowrap;">
                    <a href="{{ $blog->url }}" target="_blank" class="btn btn-ghost btn-sm" title="View"><i class="fas fa-eye"></i></a>
                    <a href="{{ route('admin.blogs.builder.edit', $blog) }}" class="btn btn-gold btn-sm" title="Visual Builder"><i class="fas fa-cubes"></i></a>
                    <a href="{{ route('admin.blogs.edit', $blog) }}" class="btn btn-sky btn-sm" title="Edit"><i class="fas fa-pen"></i></a>
                    <form action="{{ route('admin.blogs.destroy', $blog) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this blog post?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center; padding:32px; color:var(--muted);">No blogs found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div style="margin-top:18px;">{{ $blogs->links() }}</div>
@endsection
