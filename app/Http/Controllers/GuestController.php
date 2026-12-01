<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class GuestController extends Controller
{
    public function index(Request $request)
    {
        $guests = Guest::withCount('reservations')
            ->when($request->q, function ($query, $term) {
                $query->where(function ($q) use ($term) {
                    $q->where('first_name', 'like', "%{$term}%")
                      ->orWhere('last_name', 'like', "%{$term}%")
                      ->orWhere('email', 'like', "%{$term}%")
                      ->orWhere('phone', 'like', "%{$term}%");
                });
            })
            ->when($request->id_type, fn ($query, $type) => $query->where('id_type', $type))
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->paginate(10)
            ->withQueryString();

        return view('guests.index', compact('guests'));
    }

    public function create()
    {
        return view('guests.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('id_file')) {
            $data['id_file'] = $request->file('id_file')->store('guest-ids', 'public');
        }

        Guest::create($data);

        return redirect()->route('guests.index')->with('success', 'Guest added.');
    }

    public function edit(Guest $guest)
    {
        return view('guests.edit', compact('guest'));
    }

    public function update(Request $request, Guest $guest)
    {
        $data = $this->validated($request);

        if ($request->hasFile('id_file')) {
            if ($guest->id_file) {
                Storage::disk('public')->delete($guest->id_file);
            }
            $data['id_file'] = $request->file('id_file')->store('guest-ids', 'public');
        }

        $guest->update($data);

        return redirect()->route('guests.index')->with('success', 'Guest updated.');
    }

    public function destroy(Guest $guest)
    {
        if ($guest->reservations()->exists()) {
            return back()->with('error', 'Cannot delete: this guest has reservations.');
        }

        if ($guest->id_file) {
            Storage::disk('public')->delete($guest->id_file);
        }

        $guest->delete();

        return redirect()->route('guests.index')->with('success', 'Guest deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'id_type' => ['nullable', Rule::in(Guest::ID_TYPES)],
            'id_number' => ['nullable', 'string', 'max:50'],
            'id_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
        ]);
    }
}