<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Actual extends Model
{
    use SoftDeletes;
    
    protected $table = 'actuals';

    protected $fillable = [
        'title',
        'url',
        'image'
    ];
}
