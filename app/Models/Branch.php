<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Branch extends Model
{
    use SoftDeletes;

    protected $table = 'branches';

    protected $fillable = [
        'title',
        'address',
        'metro',
        'work_hours',
        'phone',
        'email',
        'images',
        'yandex_map_url',
        'google_map_url',
        '2_gis_url',
        'telegram',
        'whatsapp'
    ];

    protected $casts = [
        'images' => 'array'
    ];
}
