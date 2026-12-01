<?php

namespace App\Http\Controllers;

use App\Models\RoomType;
use Illuminate\Http\Request;

class RoomTypeController extends Controller
{
    public function index()
    {
        $roomTypes = RoomType::withCount('rooms')->orderBy('name')->paginate(10);

        return view('room-types.index', compact('roomTypes'));
    }

    public function create()
    {
        return view('room-types.create');
    }

    public function store(Request $request)
    {
        RoomType::create($this->validated($request));

        return redirect()->route('room-types.index')->with('success', 'Room type created.');
    }

    public function edit(RoomType $room_type)
    {
        return view('room-types.edit', ['roomType' => $room_type]);
    }

    public function update(Request $request, RoomType $room_type)
    {
        $room_type->update($this->validated($request));

        return redirect()->route('room-types.index')->with('success', 'Room type updated.');
    }

    public function destroy(RoomType $room_type)
    {
        if ($room_type->rooms()->exists()) {
            return back()->with('error', 'Cannot delete: rooms still use this type.');
        }

        $room_type->delete();

        return redirect()->route('room-types.index')->with('success', 'Room type deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
            'base_price' => ['required', 'numeric', 'min:0'],
            'capacity' => ['required', 'integer', 'min:1', 'max:20'],
        ]);
    }
}