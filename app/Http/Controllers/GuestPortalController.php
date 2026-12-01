<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\User;
use App\Notifications\ReservationConfirmed;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class GuestPortalController extends Controller
{
    public function search(Request $request)
    {
        $rooms = collect();
        $nights = 0;
        $searched = false;

        if ($request->filled('check_in_date')) {
            $data = $request->validate([
                'check_in_date' => ['required', 'date', 'after_or_equal:today'],
                'check_out_date' => ['required', 'date', 'after:check_in_date'],
                'guests' => ['required', 'integer', 'min:1', 'max:20'],
            ]);

            $searched = true;
            $nights = (int) Carbon::parse($data['check_in_date'])->diffInDays(Carbon::parse($data['check_out_date']));

            $rooms = Room::with('roomType')
                ->availableBetween($data['check_in_date'], $data['check_out_date'])
                ->whereHas('roomType', fn ($q) => $q->where('capacity', '>=', $data['guests']))
                ->orderBy('room_number')
                ->get();
        }

        return view('portal.search', compact('rooms', 'nights', 'searched'));
    }

    public function book(Request $request)
    {
        $guest = $request->user()->guest;
        abort_unless($guest, 403, 'No guest profile is linked to this account.');
            if (blank($guest->last_name)) {
                return redirect()->route('profile.edit')
                    ->with('error', 'Please add your last name before booking.');
            }

        $data = $request->validate([
            'room_id' => ['required', 'exists:rooms,id'],
            'check_in_date' => ['required', 'date', 'after_or_equal:today'],
            'check_out_date' => ['required', 'date', 'after:check_in_date'],
            'guests' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        $room = Room::with('roomType')->findOrFail($data['room_id']);

        if ($data['guests'] > $room->roomType->capacity) {
            throw ValidationException::withMessages(['guests' => "This room fits at most {$room->roomType->capacity} guests."]);
        }

        $reservation = DB::transaction(function () use ($data, $room, $guest) {
            Room::whereKey($room->id)->lockForUpdate()->first();

            $available = Room::whereKey($room->id)
                ->availableBetween($data['check_in_date'], $data['check_out_date'])
                ->exists();

            if (! $available) {
                throw ValidationException::withMessages([
                    'room_id' => 'Sorry, that room was just booked for those dates. Please search again.',
                ]);
            }

            $nights = (int) Carbon::parse($data['check_in_date'])->diffInDays(Carbon::parse($data['check_out_date']));

            return Reservation::create([
                'reference_no' => 'RES-' . now()->format('ymd') . '-' . strtoupper(Str::random(4)),
                'guest_id' => $guest->id,
                'room_id' => $room->id,
                'check_in_date' => $data['check_in_date'],
                'check_out_date' => $data['check_out_date'],
                'adults' => $data['guests'],
                'children' => 0,
                'status' => 'confirmed',
                'total_amount' => $nights * (float) $room->roomType->base_price,
                'created_by' => $guest->user_id,
            ]);
        });

        $reservation->load(['guest', 'room']);
        Notification::send(User::whereIn('role', ['admin', 'staff'])->get(), new ReservationConfirmed($reservation));
        $request->user()->notify(new ReservationConfirmed($reservation, true));

        return redirect()->route('portal.reservations')->with('success', 'Your reservation is confirmed.');
    }

    public function reservations(Request $request)
    {
        $guest = $request->user()->guest;

        $reservations = $guest
            ? $guest->reservations()->with(['room.roomType', 'invoice'])->latest()->paginate(10)
            : Reservation::whereRaw('1 = 0')->paginate(10);

        return view('portal.reservations', compact('reservations'));
    }

    public function cancel(Request $request, Reservation $reservation)
    {
        $this->ownReservation($request, $reservation);

        if (! in_array($reservation->status, ['pending', 'confirmed'], true)) {
            return back()->with('error', 'This reservation can no longer be cancelled online. Please contact the front desk.');
        }

        $reservation->update(['status' => 'cancelled']);

        return back()->with('success', 'Reservation cancelled.');
    }

    public function bill(Request $request, Invoice $invoice)
    {
        $invoice->load(['items', 'payments', 'reservation.guest', 'reservation.room.roomType']);
        $this->ownReservation($request, $invoice->reservation);

        return view('invoices.print', compact('invoice'))->with('portal', true);
    }

    private function ownReservation(Request $request, Reservation $reservation): void
    {
        abort_unless(
            $request->user()->guest && $reservation->guest_id === $request->user()->guest->id,
            403
        );
    }
}