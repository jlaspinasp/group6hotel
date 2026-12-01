<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class CompleteProfile extends Notification
{
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Complete your profile',
            'message' => 'Add your last name in your profile so we can confirm your bookings.',
            'url' => route('profile.edit', absolute: false),
        ];
    }
}