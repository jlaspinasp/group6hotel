<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $rooms = Room::with('roomType')
            ->when($request->q, fn ($query, $term) => $query->where('room_number', 'like', "%{$term}%"))
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->when($request->room_type_id, fn ($query, $id) => $query->where('room_type_id', $id))
            ->orderBy('room_number')
            ->paginate(10)
            ->withQueryString();

        return view('rooms.index', [
            'rooms' => $rooms,
            'roomTypes' => RoomType::orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('rooms.create', ['roomTypes' => RoomType::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('rooms', 'public');
        }

        Room::create($data);

        return redirect()->route('rooms.index')->with('success', 'Room added.');
    }

    public function edit(Room $room)
    {
        return view('rooms.edit', [
            'room' => $room,
            'roomTypes' => RoomType::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Room $room)
    {
        $data = $this->validated($request, $room);

        if ($request->hasFile('image')) {
            if ($room->image) {
                Storage::disk('public')->delete($room->image);
            }
            $data['image'] = $request->file('image')->store('rooms', 'public');
        }

        $room->update($data);

        return redirect()->route('rooms.index')->with('success', 'Room updated.');
    }

    public function destroy(Room $room)
    {
        if ($room->reservations()->exists()) {
            return back()->with('error', 'Cannot delete: this room has reservations.');
        }

        if ($room->image) {
            Storage::disk('public')->delete($room->image);
        }

        $room->delete();

        return redirect()->route('rooms.index')->with('success', 'Room deleted.');
    }

    private function validated(Request $request, ?Room $room = null): array
    {
        return $request->validate([
            'room_number' => ['required', 'string', 'max:20', Rule::unique('rooms', 'room_number')->ignore($room?->id)],
            'room_type_id' => ['required', 'exists:room_types,id'],
            'floor' => ['required', 'integer', 'min:1', 'max:100'],
            'status' => ['required', Rule::in(Room::STATUSES)],
            'image' => ['nullable', 'image', 'max:10240'],
        ]);
    }
}