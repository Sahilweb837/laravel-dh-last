@extends('admin.layout')
@section('title', 'Dashboard')
@section('header', 'Dashboard Overview')

@section('content')
<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(210px,1fr)); gap:18px; margin-bottom:26px;">
    @foreach([
        ['label' => 'Published Blogs', 'value' => $stats['published_blogs'], 'icon' => 'fa-newspaper', 'color' => '#5dc5e3'],
        ['label' => 'Total Blog Views', 'value' => number_format($stats['total_views']), 'icon' => 'fa-eye', 'color' => '#cf9a2c'],
        ['label' => 'New Inquiries', 'value' => $stats['new_inquiries'], 'icon' => 'fa-envelope', 'color' => '#34d399'],
        ['label' => 'Avg Review Rating', 'value' => $stats['avg_rating'] . ' ★', 'icon' => 'fa-star', 'color' => '#fbbf24'],
        ['label' => 'Active Rooms', 'value' => $stats['total_rooms'], 'icon' => 'fa-bed', 'color' => '#a78bfa'],
        ['label' => 'Subscribers', 'value' => $stats['subscribers'], 'icon' => 'fa-users', 'color' => '#fb7185'],
    ] as $kpi)
    <div class="card" style="display:flex; justify-content:space-between; align-items:center;">
        <div>
            <div style="font-size:12px; color:var(--muted); margin-bottom:6px; font-weight:600;">{{ $kpi['label'] }}</div>
            <div style="font-size:26px; font-weight:800; color:#fff;">{{ $kpi['value'] }}</div>
        </div>
        <div style="width:46px;height:46px;border-radius:12px;background:rgba(255,255,255,0.04);display:flex;align-items:center;justify-content:center;font-size:20px;color:{{ $kpi['color'] }};">
            <i class="fas {{ $kpi['icon'] }}"></i>
        </div>
    </div>
    @endforeach
</div>

<div style="display:flex; gap:12px; flex-wrap:wrap; margin-bottom:26px;">
    <a href="{{ route('admin.blogs.builder') }}" class="btn btn-gold"><i class="fas fa-cubes"></i> Open Visual Blog Builder</a>
    <a href="{{ route('admin.blogs.create') }}" class="btn btn-sky"><i class="fas fa-plus"></i> New Classic Blog</a>
    <a href="{{ route('admin.reviews.create') }}" class="btn btn-ghost"><i class="fas fa-star"></i> Add Review</a>
    <a href="{{ route('admin.seo.index') }}" class="btn btn-ghost"><i class="fas fa-magnifying-glass-chart"></i> Manage SEO</a>
</div>

<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(340px,1fr)); gap:22px;">
    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
            <h3 style="font-size:16px;">Recent Blogs</h3>
            <a href="{{ route('admin.blogs.index') }}" style="color:var(--sky); font-size:12.5px; text-decoration:none;">View all →</a>
        </div>
        <table>
            <thead><tr><th>Title</th><th>Status</th><th>Views</th></tr></thead>
            <tbody>
                @forelse($recentBlogs as $blog)
                <tr>
                    <td><a href="{{ route('admin.blogs.builder.edit', $blog) }}" style="color:#fff; text-decoration:none; font-weight:600;">{{ \Illuminate\Support\Str::limit($blog->title, 38) }}</a></td>
                    <td><span class="badge {{ $blog->status === 'published' ? 'badge-green' : 'badge-yellow' }}">{{ $blog->status }}</span></td>
                    <td>{{ number_format($blog->views) }}</td>
                </tr>
                @empty
                <tr><td colspan="3" style="color:var(--muted);">No blogs yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
            <h3 style="font-size:16px;">Recent Inquiries</h3>
            <a href="{{ route('admin.inquiries.index') }}" style="color:var(--sky); font-size:12.5px; text-decoration:none;">View all →</a>
        </div>
        <table>
            <thead><tr><th>Guest</th><th>Type</th><th>Status</th></tr></thead>
            <tbody>
                @forelse($recentInquiries as $inq)
                <tr>
                    <td><strong style="color:#fff;">{{ $inq->name }}</strong><br><small style="color:var(--muted);">{{ $inq->email }}</small></td>
                    <td><span class="badge badge-blue">{{ $inq->type }}</span></td>
                    <td><span class="badge {{ $inq->status === 'new' ? 'badge-yellow' : 'badge-green' }}">{{ $inq->status }}</span></td>
                </tr>
                @empty
                <tr><td colspan="3" style="color:var(--muted);">No inquiries received yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
