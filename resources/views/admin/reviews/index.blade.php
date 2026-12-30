@extends('admin.layout')
@section('title', 'Google Reviews')
@section('header', 'Guest Reviews')

@section('content')
<div style="display:flex; justify-content:flex-end; margin-bottom:18px;">
    <a href="{{ route('admin.reviews.create') }}" class="btn btn-gold"><i class="fas fa-plus"></i> Add Review</a>
</div>
<div class="card" style="padding:0; overflow-x:auto;">
    <table>
        <thead><tr><th>Reviewer</th><th>Rating</th><th>Review</th><th>Source</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
            @forelse($reviews as $r)
            <tr>
                <td><strong style="color:#fff;">{{ $r->reviewer_name }}</strong><br><small style="color:var(--muted);">{{ $r->guest_type }}</small></td>
                <td style="color:var(--accent);">{{ str_repeat('★', $r->rating) }}</td>
                <td style="max-width:340px;">{{ \Illuminate\Support\Str::limit($r->review_text, 90) }}</td>
                <td>{{ $r->review_source }}</td>
                <td><span class="badge {{ $r->status ? 'badge-green' : 'badge-red' }}">{{ $r->status ? 'Active' : 'Hidden' }}</span></td>
                <td style="white-space:nowrap;">
                    <a href="{{ route('admin.reviews.edit', $r) }}" class="btn btn-sky btn-sm"><i class="fas fa-pen"></i></a>
                    <form action="{{ route('admin.reviews.destroy', $r) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this review?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center; padding:28px; color:var(--muted);">No reviews yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div style="margin-top:16px;">{{ $reviews->links() }}</div>
@endsection
