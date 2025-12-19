<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserDeliveryDetail extends Model
{
    use SoftDeletes;

    protected $table = 'user_delivery_details';

    protected $fillable = [
        'user_id',
        'address',
        'city',
        'region'
    ];
}
