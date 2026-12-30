@extends('admin.layout')
@section('title', 'Rooms & Suites')
@section('header', 'Manage Rooms & Suites')

@section('content')
<div style="display:flex; justify-content:flex-end; margin-bottom:18px;">
    <a href="{{ route('admin.rooms.create') }}" class="btn btn-gold"><i class="fas fa-plus"></i> Add Room</a>
</div>
<div class="card" style="padding:0; overflow-x:auto;">
    <table>
        <thead><tr><th>Room</th><th>Inventory</th><th>Price/Night</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
            @foreach($rooms as $room)
            <tr>
                <td style="display:flex; gap:12px; align-items:center;">
                    <img src="{{ $room->card_image_url }}" alt="" style="width:60px;height:42px;object-fit:cover;border-radius:6px;">
                    <div><strong style="color:#fff;">{{ $room->name }}</strong><br><small style="color:var(--muted);">/rooms/{{ $room->slug }}</small></div>
                </td>
                <td>{{ $room->room_count_label }}</td>
                <td>{{ $room->price_per_night ? '₹' . number_format((float)$room->price_per_night) : '—' }}</td>
                <td><span class="badge {{ $room->is_active ? 'badge-green' : 'badge-red' }}">{{ $room->is_active ? 'Active' : 'Hidden' }}</span></td>
                <td style="white-space:nowrap;">
                    <a href="{{ $room->url }}" target="_blank" class="btn btn-ghost btn-sm"><i class="fas fa-eye"></i></a>
                    <a href="{{ route('admin.rooms.edit', $room) }}" class="btn btn-sky btn-sm"><i class="fas fa-pen"></i></a>
                    <form action="{{ route('admin.rooms.destroy', $room) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this room?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
