@extends('admin.layout')
@section('title', 'Inquiries')
@section('header', 'Guest Inquiries & Leads')

@section('content')
<div class="card" style="padding:0; overflow-x:auto;">
    <table>
        <thead><tr><th>Guest</th><th>Type</th><th>Message</th><th>Status</th><th>Date</th><th>Action</th></tr></thead>
        <tbody>
            @forelse($inquiries as $inq)
            <tr>
                <td>
                    <strong style="color:#fff;">{{ $inq->name }}</strong><br>
                    <small style="color:var(--muted);">{{ $inq->email }}<br>{{ $inq->phone }}</small>
                </td>
                <td><span class="badge badge-blue">{{ $inq->type }}</span></td>
                <td style="max-width:340px;">{{ \Illuminate\Support\Str::limit($inq->message, 120) }}</td>
                <td>
                    <form action="{{ route('admin.inquiries.update', $inq) }}" method="POST" style="display:flex; gap:6px;">
                        @csrf @method('PATCH')
                        <select name="status" onchange="this.form.submit()" style="padding:5px 8px; font-size:12px;">
                            @foreach(['new','read','replied','archived'] as $st)
                                <option value="{{ $st }}" {{ $inq->status === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                            @endforeach
                        </select>
                    </form>
                </td>
                <td><small style="color:var(--muted);">{{ $inq->created_at?->format('d M Y') }}</small></td>
                <td>
                    <form action="{{ route('admin.inquiries.destroy', $inq) }}" method="POST" onsubmit="return confirm('Delete inquiry?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center; padding:30px; color:var(--muted);">No inquiries received yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div style="margin-top:16px;">{{ $inquiries->links() }}</div>
@endsection
