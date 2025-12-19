<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Client extends Model
{
    use SoftDeletes;

    protected $table = 'clients';

    protected $fillable = [
        'title',
        'address',
        'metro',
        'work_hours',
        'phone',
        'email',
        'image',
        'yandex_map_url',
        'google_map_url',
        '2_gis_url',
        'telegram',
        'whatsapp'
    ];
}
