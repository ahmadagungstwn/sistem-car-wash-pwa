<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Voucher extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'code',
        'title',
        'description',
        'discount_percent',
        'max_usage',
        'used_count',
        'start_date',
        'end_date',
        'is_active',
    ];
}
