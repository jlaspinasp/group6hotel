<?php

namespace App\Notifications;

use App\Models\Reservation;
use Illuminate\Notifications\Notification;

class ReservationConfirmed extends Notification
{
    public function __construct(public Reservation $reservation, public bool $forGuest = false)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $r = $this->reservation;
        $guestName = $r->guest->full_name;
        $dates = $r->check_in_date->format('M d') . ' – ' . $r->check_out_date->format('M d, Y');

        return [
            'reservation_id' => $r->id,
            'title' => $this->forGuest ? 'Your reservation is confirmed' : 'New reservation',
            'message' => $this->forGuest
                ? "{$r->reference_no}: Room {$r->room->room_number}, {$dates}."
                : "{$r->reference_no} for {$guestName}, Room {$r->room->room_number}, {$dates}.",
            'url' => $this->forGuest
                ? route('portal.reservations', absolute: false)
                : route('reservations.index', absolute: false),
        ];
    }
}