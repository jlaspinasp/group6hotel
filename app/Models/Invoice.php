<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invoice extends Model
{
    public const STATUSES = ['unpaid', 'partial', 'paid'];
    public const PAYMENT_METHODS = ['cash', 'card', 'gcash', 'bank'];

    protected $fillable = ['reservation_id', 'subtotal', 'tax', 'discount', 'total', 'status'];

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function getNumberAttribute(): string
    {
        return 'INV-' . str_pad((string) $this->id, 5, '0', STR_PAD_LEFT);
    }

    public function getPaidAmountAttribute(): float
    {
        return (float) $this->payments()->sum('amount');
    }

    public function getBalanceAttribute(): float
    {
        return max(0, round((float) $this->total - $this->paid_amount, 2));
    }

    /** Recalculate subtotal, total and status from items and payments. */
    public function recalculate(): void
    {
        $subtotal = (float) $this->items()->sum('amount');
        $total = max(0, $subtotal - (float) $this->discount + (float) $this->tax);
        $paid = (float) $this->payments()->sum('amount');

        if ($paid <= 0) {
            $status = $total <= 0 ? 'paid' : 'unpaid';
        } else {
            $status = $paid >= $total ? 'paid' : 'partial';
        }

        $this->update([
            'subtotal' => $subtotal,
            'total' => $total,
            'status' => $status,
        ]);
    }
}