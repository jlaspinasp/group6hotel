<?php

namespace App\Http\Controllers;

use App\Models\CheckIn;
use App\Models\Invoice;
use App\Models\Reservation;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class FrontDeskController extends Controller
{
    public function index()
    {
        $arrivals = Reservation::with(['guest', 'room.roomType'])
            ->where('status', 'confirmed')
            ->whereDate('check_in_date', '<=', today())
            ->orderBy('check_in_date')
            ->get();

        $inHouse = Reservation::with(['guest', 'room.roomType', 'invoice'])
            ->where('status', 'checked_in')
            ->orderBy('check_out_date')
            ->get();

        $cleaning = Room::with('roomType')
            ->where('status', 'cleaning')
            ->orderBy('room_number')
            ->get();

        return view('front-desk.index', compact('arrivals', 'inHouse', 'cleaning'));
    }

    public function checkIn(Request $request, Reservation $reservation)
    {
        if ($reservation->check_in_date->gt(today())) {
            return back()->with('error', 'Too early: check-in date is ' . $reservation->check_in_date->format('M d, Y') . '.');
        }

        try {
            DB::transaction(function () use ($reservation, $request) {
                $res = Reservation::whereKey($reservation->id)->lockForUpdate()->first();

                if ($res->status !== 'confirmed') {
                    throw new RuntimeException('Only confirmed reservations can be checked in.');
                }

                $room = Room::whereKey($res->room_id)->lockForUpdate()->first();

                if ($room->status !== 'available') {
                    throw new RuntimeException("Room {$room->room_number} is not available (status: {$room->status}).");
                }

                CheckIn::create([
                    'reservation_id' => $res->id,
                    'checked_in_at' => now(),
                    'processed_by' => $request->user()->id,
                ]);

                $invoice = Invoice::create([
                    'reservation_id' => $res->id,
                    'subtotal' => $res->total_amount,
                    'tax' => 0,
                    'discount' => 0,
                    'total' => $res->total_amount,
                    'status' => 'unpaid',
                ]);

                $invoice->items()->create([
                    'description' => "Room {$room->room_number} charge ({$res->nights} night(s))",
                    'amount' => $res->total_amount,
                ]);

                $res->update(['status' => 'checked_in']);
                $room->update(['status' => 'occupied']);
            });
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Guest checked in.');
    }

    public function checkOut(Request $request, Reservation $reservation)
    {
        try {
            DB::transaction(function () use ($reservation) {
                $res = Reservation::whereKey($reservation->id)->lockForUpdate()->first();

                if ($res->status !== 'checked_in') {
                    throw new RuntimeException('Only checked-in reservations can be checked out.');
                }

                $invoice = $res->invoice;

                if ($invoice && $invoice->balance > 0) {
                    throw new RuntimeException(
                        'Outstanding balance of ₱' . number_format($invoice->balance, 2) . '. Record the payment first.'
                    );
                }

                $res->checkIn()->update(['checked_out_at' => now()]);
                $res->update(['status' => 'checked_out']);
                Room::whereKey($res->room_id)->update(['status' => 'cleaning']);
            });
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Guest checked out. Room is now marked for cleaning.');
    }

    public function markClean(Room $room)
    {
        if ($room->status !== 'cleaning') {
            return back()->with('error', 'This room is not marked for cleaning.');
        }

        $room->update(['status' => 'available']);

        return back()->with('success', "Room {$room->room_number} is available again.");
    }
}