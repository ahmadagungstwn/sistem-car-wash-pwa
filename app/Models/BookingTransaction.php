<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingTransaction extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'trx_id',
        'name',
        'phone_number',
        'proof',
        'total_amount',
        'is_paid',
        'started_at',
        'time_at',
        'car_service_id',
        'car_store_id',
        'review_token',
    ];

    protected $casts = [
        'started_at' => 'date',
    ];

    public static function generateUniqueTrxId()
    {
        $prefix = 'CC';
        do {
            $randomString = $prefix . mt_rand(10000, 99999);
        } while (self::where('trx_id', $randomString)->exists());

        return $randomString;
    }

    public function service_details(): BelongsTo
    {
        return $this->belongsTo(CarService::class, 'car_service_id');
    }

    public function store_details(): BelongsTo
    {
        return $this->belongsTo(CarStore::class, 'car_store_id');
    }

    public function notification()
    {
        return $this->hasOne(Notification::class, 'booking_id');
    }

    public function queue()
    {
        return $this->hasOne(\App\Models\Queue::class);
    }
}
