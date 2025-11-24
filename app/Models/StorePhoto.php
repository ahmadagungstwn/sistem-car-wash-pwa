<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StorePhoto extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'photo',
        'car_store_id',
    ];

    public function CarStore(): BelongsTo
    {
        return $this->belongsTo(CarStore::class, 'car_store_id');
    }
}
