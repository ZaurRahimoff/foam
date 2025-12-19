<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Bloq extends Model
{
    use SoftDeletes;

    protected $table = 'bloqs';

    protected $fillable = [
        'title',
        'image',
        'content',
        'video_url'
    ];
}
