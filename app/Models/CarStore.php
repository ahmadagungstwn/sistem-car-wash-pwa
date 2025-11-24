<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CarStore extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'thumbnail',
        'phone_number',
        'description',
        'cs_user_id',
        'address',
        'is_open',
        'is_full',
        'city_id',
    ];

    public function City(): BelongsTo
    {
        return $this->belongsTo(City::class, 'city_id');
    }

    public function Photos(): HasMany
    {
        return $this->hasMany(StorePhoto::class, 'car_store_id');
    }

    public function StoreServices(): HasMany
    {
        return $this->hasMany(StoreService::class, 'car_store_id');
    }

    public function csUser()
    {
        return $this->belongsTo(User::class, 'cs_user_id');
    }
}
