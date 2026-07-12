<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [

        'reservation_id',

        'payment_code',

        'amount',

        'payment_method',

        'proof',

        'status',

        'paid_at',

        'note'

    ];


    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }
}