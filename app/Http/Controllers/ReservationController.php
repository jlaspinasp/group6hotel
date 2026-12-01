<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\Reservation;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use App\Models\User;
use App\Notifications\ReservationConfirmed;
use Illuminate\Support\Facades\Notification;

class ReservationController extends Controller
{
    public function index(Request $request)
    {
        $reservations = Reservation::with(['guest', 'room.roomType'])
            ->when($request->q, function ($query, $term) {
                $query->where(function ($q) use ($term) {
                    $q->where('reference_no', 'like', "%{$term}%")
                      ->orWhereHas('guest', function ($g) use ($term) {
                          $g->where('first_name', 'like', "%{$term}%")
                            ->orWhere('last_name', 'like', "%{$term}%");
                      });
                });
            })
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->when($request->from, fn ($query, $date) => $query->whereDate('check_in_date', '>=', $date))
            ->when($request->to, fn ($query, $date) => $query->whereDate('check_in_date', '<=', $date))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('reservations.index', compact('reservations'));
    }

    public function create()
    {
        return view('reservations.create', $this->formData());
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, true);
        $room = Room::with('roomType')->findOrFail($data['room_id']);

        $this->ensureBookable($room, $data);

        $reservation = DB::transaction(function () use ($data, $room, $request) {
            // Lock the room row so two staff can't book the same room at the same moment
            Room::whereKey($room->id)->lockForUpdate()->first();

            $this->ensureAvailable($room->id, $data['check_in_date'], $data['check_out_date']);

            return Reservation::create([
                'reference_no' => 'RES-' . now()->format('ymd') . '-' . strtoupper(Str::random(4)),
                'guest_id' => $data['guest_id'],
                'room_id' => $room->id,
                'check_in_date' => $data['check_in_date'],
                'check_out_date' => $data['check_out_date'],
                'adults' => $data['adults'],
                'children' => $data['children'] ?? 0,
                'status' => 'confirmed',
                'total_amount' => $this->computeTotal($room, $data['check_in_date'], $data['check_out_date']),
                'created_by' => $request->user()->id,
            ]);
        });

        // Notify all staff/admin, and the guest's own account if they have one
        $reservation->load(['guest.user', 'room']);
        Notification::send(User::whereIn('role', ['admin', 'staff'])->get(), new ReservationConfirmed($reservation));

        if ($reservation->guest->user) {
            $reservation->guest->user->notify(new ReservationConfirmed($reservation, true));
        }

        return redirect()->route('reservations.index')->with('success', 'Reservation created.');
    }

    public function edit(Reservation $reservation)
    {
        if (! in_array($reservation->status, ['pending', 'confirmed'], true)) {
            return redirect()->route('reservations.index')
                ->with('error', 'Only pending or confirmed reservations can be edited.');
        }

        return view('reservations.edit', $this->formData() + ['reservation' => $reservation]);
    }

    public function update(Request $request, Reservation $reservation)
    {
        if (! in_array($reservation->status, ['pending', 'confirmed'], true)) {
            return redirect()->route('reservations.index')
                ->with('error', 'Only pending or confirmed reservations can be edited.');
        }

        $data = $this->validated($request, false);
        $room = Room::with('roomType')->findOrFail($data['room_id']);

        $this->ensureBookable($room, $data);

        DB::transaction(function () use ($data, $room, $reservation) {
            Room::whereKey($room->id)->lockForUpdate()->first();

            if ($data['status'] !== 'cancelled') {
                $this->ensureAvailable($room->id, $data['check_in_date'], $data['check_out_date'], $reservation->id);
            }

            $reservation->update([
                'guest_id' => $data['guest_id'],
                'room_id' => $room->id,
                'check_in_date' => $data['check_in_date'],
                'check_out_date' => $data['check_out_date'],
                'adults' => $data['adults'],
                'children' => $data['children'] ?? 0,
                'status' => $data['status'],
                'total_amount' => $this->computeTotal($room, $data['check_in_date'], $data['check_out_date']),
            ]);
        });

        return redirect()->route('reservations.index')->with('success', 'Reservation updated.');
    }

    public function cancel(Reservation $reservation)
    {
        if (! in_array($reservation->status, ['pending', 'confirmed'], true)) {
            return back()->with('error', 'This reservation can no longer be cancelled.');
        }

        $reservation->update(['status' => 'cancelled']);

        return back()->with('success', 'Reservation cancelled.');
    }

    public function destroy(Reservation $reservation)
    {
        if (! in_array($reservation->status, ['pending', 'cancelled'], true)) {
            return back()->with('error', 'Only pending or cancelled reservations can be deleted.');
        }

        $reservation->delete();

        return redirect()->route('reservations.index')->with('success', 'Reservation deleted.');
    }

    // ---------- helpers ----------

    private function formData(): array
    {
        return [
            'guests' => Guest::orderBy('last_name')->orderBy('first_name')->get(),
            'rooms' => Room::with('roomType')->where('status', '!=', 'maintenance')->orderBy('room_number')->get(),
        ];
    }

    private function validated(Request $request, bool $isNew): array
    {
        return $request->validate([
            'guest_id' => ['required', 'exists:guests,id'],
            'room_id' => ['required', 'exists:rooms,id'],
            'check_in_date' => array_filter(['required', 'date', $isNew ? 'after_or_equal:today' : null]),
            'check_out_date' => ['required', 'date', 'after:check_in_date'],
            'adults' => ['required', 'integer', 'min:1', 'max:20'],
            'children' => ['nullable', 'integer', 'min:0', 'max:20'],
            'status' => $isNew ? ['nullable'] : ['required', Rule::in(['pending', 'confirmed', 'cancelled'])],
        ]);
    }

    private function ensureBookable(Room $room, array $data): void
    {
        if ($room->status === 'maintenance') {
            throw ValidationException::withMessages(['room_id' => 'This room is under maintenance.']);
        }

        $guests = (int) $data['adults'] + (int) ($data['children'] ?? 0);

        if ($guests > $room->roomType->capacity) {
            throw ValidationException::withMessages([
                'adults' => "This room fits at most {$room->roomType->capacity} guests.",
            ]);
        }
    }

    private function ensureAvailable(int $roomId, string $in, string $out, ?int $ignoreId = null): void
    {
        $conflict = Reservation::where('room_id', $roomId)
            ->whereIn('status', Reservation::ACTIVE_STATUSES)
            ->when($ignoreId, fn ($q, $id) => $q->where('id', '!=', $id))
            ->where('check_in_date', '<', $out)
            ->where('check_out_date', '>', $in)
            ->exists();

        if ($conflict) {
            throw ValidationException::withMessages([
                'room_id' => 'This room is already booked for the selected dates.',
            ]);
        }
    }

    private function computeTotal(Room $room, string $in, string $out): float
    {
        $nights = (int) Carbon::parse($in)->diffInDays(Carbon::parse($out));

        return $nights * (float) $room->roomType->base_price;
    }
}