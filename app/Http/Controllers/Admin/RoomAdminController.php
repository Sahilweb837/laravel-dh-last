<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class RoomAdminController extends Controller
{
    public function index(): View
    {
        $rooms = Room::orderBy('display_order')->get();
        return view('admin.rooms.index', compact('rooms'));
    }

    public function create(): View
    {
        return view('admin.rooms.form', ['room' => new Room(['is_active' => true, 'max_guests' => 2, 'display_order' => 0])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateRoom($request);
        $data['slug'] = $data['slug'] ?: Str::slug($data['name']);
        Room::create($data);
        return redirect()->route('admin.rooms.index')->with('success', 'Room created successfully!');
    }

    public function edit(Room $room): View
    {
        return view('admin.rooms.form', compact('room'));
    }

    public function update(Request $request, Room $room): RedirectResponse
    {
        $data = $this->validateRoom($request);
        $data['slug'] = $data['slug'] ?: Str::slug($data['name']);
        $room->update($data);
        return redirect()->route('admin.rooms.index')->with('success', 'Room updated successfully!');
    }

    public function destroy(Room $room): RedirectResponse
    {
        $room->delete();
        return redirect()->route('admin.rooms.index')->with('success', 'Room deleted.');
    }

    protected function validateRoom(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:150'],
            'short_title' => ['required', 'string', 'max:255'],
            'room_count_label' => ['nullable', 'string', 'max:50'],
            'description' => ['required', 'string'],
            'card_image' => ['nullable', 'string', 'max:500'],
            'hero_image' => ['nullable', 'string', 'max:500'],
            'price_per_night' => ['nullable', 'numeric', 'min:0'],
            'max_guests' => ['nullable', 'integer', 'min:1', 'max:20'],
            'bed_type' => ['nullable', 'string', 'max:100'],
            'size_sqft' => ['nullable', 'string', 'max:50'],
            'view_type' => ['nullable', 'string', 'max:100'],
            'amenities_text' => ['nullable', 'string'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'meta_keywords' => ['nullable', 'string', 'max:500'],
            'display_order' => ['nullable', 'integer'],
        ]);

        $data['amenities'] = array_values(array_filter(array_map('trim', explode("\n", $data['amenities_text'] ?? ''))));
        unset($data['amenities_text']);
        $data['is_active'] = $request->boolean('is_active', true);
        $data['display_order'] = (int) ($data['display_order'] ?? 0);
        return $data;
    }
}
