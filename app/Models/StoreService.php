<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StoreService extends Model
{
    use SoftDeletes;

    protected $table = 'store_services';

    protected $fillable = [
        'car_store_id',
        'car_service_id',
    ];

    public function store(): BelongsTo
    {
        return $this->belongsTo(CarStore::class, 'car_store_id');
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(CarService::class, 'car_service_id');
    }
}
