<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CarService extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'photo',
        'icon',
        'about',
        'price',
        'duration_in_hour',
    ];

    public function storeServices(): HasMany
    {
        return $this->hasMany(StoreService::class, 'car_service_id');
    }
}
