<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomFieldCategory extends Model
{
    protected $table = 'custom_field_categories';

    protected $fillable = [
        'custom_field_id',
        'category_id'
    ];
}
