<?php

namespace App\Notifications;

use App\Models\Reservation;
use Illuminate\Notifications\Notification;

class CheckoutReminder extends Notification
{
    public function __construct(public Reservation $reservation)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $r = $this->reservation;

        return [
            'reservation_id' => $r->id,
            'title' => 'Check-out due today',
            'message' => "{$r->guest->full_name} in Room {$r->room->room_number} ({$r->reference_no}) is due to check out today.",
            'url' => route('front-desk.index', absolute: false),
        ];
    }
}