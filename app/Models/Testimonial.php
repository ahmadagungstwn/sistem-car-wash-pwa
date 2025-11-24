<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Testimonial extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'booking_transaction_id',
        'rating',
        'comment',
    ];

    public function booking()
    {
        return $this->belongsTo(BookingTransaction::class, 'booking_transaction_id');
    }
}
