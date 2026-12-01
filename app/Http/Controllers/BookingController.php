<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\User;
use App\Notifications\ReservationConfirmed;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    // ---------- search and booking ----------

    public function search(Request $request)
    {
        if ($this->isStaff($request)) {
            return redirect()->route('reservations.create');
        }

        $rooms = collect();
        $nights = 0;
        $searched = false;
        $validator = null;

        if ($request->filled('check_in_date') || $request->filled('check_out_date')) {
            $validator = Validator::make($request->all(), [
                'check_in_date' => ['required', 'date', 'after_or_equal:today'],
                'check_out_date' => ['required', 'date', 'after:check_in_date'],
                'guests' => ['required', 'integer', 'min:1', 'max:20'],
            ]);

            if ($validator->passes()) {
                $data = $validator->validated();
                $searched = true;
                $nights = (int) Carbon::parse($data['check_in_date'])->diffInDays(Carbon::parse($data['check_out_date']));

                $rooms = Room::with('roomType')
                    ->availableBetween($data['check_in_date'], $data['check_out_date'])
                    ->whereHas('roomType', fn ($q) => $q->where('capacity', '>=', $data['guests']))
                    ->orderBy('room_number')
                    ->get();
            }
        }

        $response = view('booking.search', compact('rooms', 'nights', 'searched'));

        if ($validator && $validator->fails()) {
            $response->withErrors($validator);
        }

        return $response;
    }

    public function details(Request $request)
    {
        if ($this->isStaff($request)) {
            return redirect()->route('reservations.create');
        }

        $validator = Validator::make($request->all(), $this->selectionRules());

        if ($validator->fails()) {
            return redirect()->route('booking.search')->withErrors($validator);
        }

        $sel = $validator->validated();
        $room = Room::with('roomType')->findOrFail($sel['room_id']);
        $back = ['check_in_date' => $sel['check_in_date'], 'check_out_date' => $sel['check_out_date'], 'guests' => $sel['guests']];

        if ($sel['guests'] > $room->roomType->capacity) {
            return redirect()->route('booking.search', $back)
                ->withErrors(['guests' => "That room fits at most {$room->roomType->capacity} guests."]);
        }

        $available = Room::whereKey($room->id)->availableBetween($sel['check_in_date'], $sel['check_out_date'])->exists();

        if (! $available) {
            return redirect()->route('booking.search', $back)
                ->withErrors(['room_id' => 'That room is no longer available for those dates. Please choose another.']);
        }

        $account = $this->account($request);

        if ($account && blank($account->last_name)) {
            return redirect()->route('profile.edit')->with('error', 'Please add your last name before booking.');
        }

        $checkIn = Carbon::parse($sel['check_in_date']);
        $checkOut = Carbon::parse($sel['check_out_date']);
        $nights = (int) $checkIn->diffInDays($checkOut);
        $total = $nights * (float) $room->roomType->base_price;

        return view('booking.details', compact('room', 'sel', 'account', 'checkIn', 'checkOut', 'nights', 'total'));
    }

    public function store(Request $request)
    {
        if ($this->isStaff($request)) {
            return redirect()->route('reservations.create');
        }

        $account = $this->account($request);

        if ($account && blank($account->last_name)) {
            return redirect()->route('profile.edit')->with('error', 'Please add your last name before booking.');
        }

        $rules = $this->selectionRules();

        if (! $account) {
            $rules += [
                'first_name' => ['required', 'string', 'max:100'],
                'last_name' => ['required', 'string', 'max:100'],
                'email' => ['required', 'email', 'max:150'],
                'phone' => ['required', 'string', 'max:30'],
            ];
        }

        $data = $request->validate($rules);

        $room = Room::with('roomType')->findOrFail($data['room_id']);

        if ($data['guests'] > $room->roomType->capacity) {
            throw ValidationException::withMessages(['guests' => "This room fits at most {$room->roomType->capacity} guests."]);
        }

        $reservation = DB::transaction(function () use ($data, $room, $account) {
            // Lock the room row so two visitors can't book it at the same moment
            Room::whereKey($room->id)->lockForUpdate()->first();

            $available = Room::whereKey($room->id)
                ->availableBetween($data['check_in_date'], $data['check_out_date'])
                ->exists();

            if (! $available) {
                throw ValidationException::withMessages([
                    'room_id' => 'Sorry, that room was just booked for those dates. Please search again.',
                ]);
            }

            $guest = $account ?? $this->findOrCreateGuest($data);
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
                'created_by' => $account?->user_id,
            ]);
        });

        $reservation->load(['guest', 'room']);
        Notification::send(User::whereIn('role', ['admin', 'staff'])->get(), new ReservationConfirmed($reservation));

        if ($account && $request->user()) {
            $request->user()->notify(new ReservationConfirmed($reservation, true));
        }

        $this->grantAccess($reservation->id);

        if ($account) {
            return redirect()->route('portal.reservations')->with('success', 'Your reservation is confirmed.');
        }

        return redirect()->route('booking.show', $reservation)
            ->with('success', 'Your booking is confirmed. Please save your reference number.');
    }

    // ---------- find, view, cancel, bill ----------

    public function lookupForm()
    {
        return view('booking.lookup');
    }

    public function lookup(Request $request)
    {
        $data = $request->validate([
            'reference_no' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:150'],
        ]);

        $reservation = Reservation::where('reference_no', strtoupper(trim($data['reference_no'])))
            ->whereHas('guest', fn ($q) => $q->where('email', $data['email']))
            ->first();

        if (! $reservation) {
            return back()->withInput()->withErrors([
                'reference_no' => 'We could not find a booking with that reference number and email.',
            ]);
        }

        $this->grantAccess($reservation->id);

        return redirect()->route('booking.show', $reservation);
    }

    public function show(Reservation $reservation)
    {
        if (! $this->hasAccess($reservation)) {
            return $this->noAccess();
        }

        $reservation->load(['guest', 'room.roomType', 'invoice']);

        return view('booking.show', compact('reservation'));
    }

    public function cancel(Reservation $reservation)
    {
        if (! $this->hasAccess($reservation)) {
            return $this->noAccess();
        }

        if (! in_array($reservation->status, ['pending', 'confirmed'], true)) {
            return back()->with('error', 'This booking can no longer be cancelled online. Please contact the front desk.');
        }

        $reservation->update(['status' => 'cancelled']);

        return back()->with('success', 'Booking cancelled.');
    }

    public function bill(Reservation $reservation)
    {
        if (! $this->hasAccess($reservation)) {
            return $this->noAccess();
        }

        $invoice = $reservation->invoice;

        if (! $invoice) {
            return back()->with('error', 'Your bill is created when you check in at the front desk.');
        }

        $invoice->load(['items', 'payments', 'reservation.guest', 'reservation.room.roomType']);

        return view('invoices.print', [
            'invoice' => $invoice,
            'backUrl' => route('booking.show', $reservation),
        ]);
    }

    // ---------- helpers ----------

    private function selectionRules(): array
    {
        return [
            'room_id' => ['required', 'exists:rooms,id'],
            'check_in_date' => ['required', 'date', 'after_or_equal:today'],
            'check_out_date' => ['required', 'date', 'after:check_in_date'],
            'guests' => ['required', 'integer', 'min:1', 'max:20'],
        ];
    }

    private function isStaff(Request $request): bool
    {
        return $request->user()?->hasRole('admin', 'staff') ?? false;
    }

    private function account(Request $request): ?Guest
    {
        $user = $request->user();

        return $user && $user->hasRole('guest') ? $user->guest : null;
    }

    /** A visitor's guest record is never linked to a user account. */
    private function findOrCreateGuest(array $data): Guest
    {
        return Guest::whereNull('user_id')
            ->where('email', $data['email'])
            ->where('first_name', $data['first_name'])
            ->where('last_name', $data['last_name'])
            ->first()
            ?? Guest::create([
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
            ]);
    }

    private function grantAccess(int $reservationId): void
    {
        $ids = session('booking_access', []);
        $ids[] = $reservationId;
        session(['booking_access' => array_values(array_unique($ids))]);
    }

    private function hasAccess(Reservation $reservation): bool
    {
        return in_array($reservation->id, session('booking_access', []), true);
    }

    private function noAccess()
    {
        return redirect()->route('booking.lookup')
            ->with('error', 'Enter your reference number and email to view this booking.');
    }
}