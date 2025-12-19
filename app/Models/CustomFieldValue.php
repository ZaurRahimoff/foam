<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CustomFieldValue extends Model
{
    use SoftDeletes;

    protected $table = 'custom_field_values';

    protected $fillable = [
        'custom_field_id',
        'title'
    ];
}
