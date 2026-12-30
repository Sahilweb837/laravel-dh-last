@extends('admin.layout')
@section('title', 'Newsletter Subscribers')
@section('header', 'Newsletter Subscribers')

@section('content')
<div class="card" style="padding:0; overflow-x:auto;">
    <table>
        <thead><tr><th>Email</th><th>Status</th><th>Subscribed On</th></tr></thead>
        <tbody>
            @forelse($subscribers as $sub)
            <tr>
                <td style="color:#fff;">{{ $sub->email }}</td>
                <td><span class="badge {{ $sub->is_active ? 'badge-green' : 'badge-red' }}">{{ $sub->is_active ? 'Active' : 'Unsubscribed' }}</span></td>
                <td><small style="color:var(--muted);">{{ $sub->created_at?->format('d M Y, h:i A') }}</small></td>
            </tr>
            @empty
            <tr><td colspan="3" style="text-align:center; padding:28px; color:var(--muted);">No subscribers yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div style="margin-top:16px;">{{ $subscribers->links() }}</div>
@endsection
