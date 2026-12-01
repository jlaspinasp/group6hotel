<?php

namespace App\Console\Commands;

use App\Models\Reservation;
use App\Models\User;
use App\Notifications\CheckoutReminder;
use Illuminate\Console\Command;

class SendCheckoutReminders extends Command
{
    protected $signature = 'hotel:checkout-reminders';

    protected $description = 'Notify staff about guests due to check out today';

    public function handle(): int
    {
        $due = Reservation::with(['guest', 'room'])
            ->where('status', 'checked_in')
            ->whereDate('check_out_date', today())
            ->get();

        $staff = User::whereIn('role', ['admin', 'staff'])->get();
        $sent = 0;

        foreach ($due as $reservation) {
            foreach ($staff as $user) {
                // Don't send the same reminder twice in one day
                $already = $user->notifications()
                    ->where('type', CheckoutReminder::class)
                    ->where('data->reservation_id', $reservation->id)
                    ->whereDate('created_at', today())
                    ->exists();

                if ($already) {
                    continue;
                }

                $user->notify(new CheckoutReminder($reservation));
                $sent++;
            }
        }

        $this->info("Sent {$sent} reminder(s).");

        return self::SUCCESS;
    }
}