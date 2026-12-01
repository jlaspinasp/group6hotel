<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    public const STATUSES = ['available', 'occupied', 'cleaning', 'maintenance'];

    protected $fillable = ['room_number', 'room_type_id', 'floor', 'status', 'image'];

    public function roomType(): BelongsTo
    {
        return $this->belongsTo(RoomType::class);
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function scopeAvailableBetween($query, string $in, string $out)
    {
        return $query
            ->where('status', '!=', 'maintenance')
            ->whereDoesntHave('reservations', function ($q) use ($in, $out) {
                $q->whereIn('status', Reservation::ACTIVE_STATUSES)
                  ->where('check_in_date', '<', $out)
                  ->where('check_out_date', '>', $in);
            });
    }
}