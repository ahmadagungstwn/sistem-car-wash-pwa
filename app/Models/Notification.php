<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Notification extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'booking_id',
        'title',
        'message',
        'testimonial_link',
    ];

    public function booking()
    {
        return $this->belongsTo(BookingTransaction::class, 'booking_id');
    }
}
