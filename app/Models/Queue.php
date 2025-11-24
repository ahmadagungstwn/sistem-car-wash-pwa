<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Queue extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'car_store_id',
        'booking_transaction_id',
        'queue_number',
        'status',
        'start_time',
        'end_time',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    /**
     * Relasi ke Toko (CarStore).
     */
    public function store(): BelongsTo
    {
        return $this->belongsTo(CarStore::class, 'car_store_id');
    }

    /**
     * Relasi ke Transaksi Booking (BookingTransaction).
     */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(BookingTransaction::class, 'booking_transaction_id');
    }

    // Metode statis untuk mendapatkan nomor antrian berikutnya
    public static function getNextQueueNumber(int $storeId): int
    {
        // Cari nomor antrian tertinggi hari ini di toko tertentu
        $today = now()->toDateString();
        $lastQueue = self::where('car_store_id', $storeId)
            ->whereDate('created_at', $today)
            ->max('queue_number');

        return ($lastQueue ?? 0) + 1;
    }
}
