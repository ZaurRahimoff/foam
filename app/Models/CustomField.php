<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Category;
use App\Models\CustomFieldValue;

class CustomField extends Model
{
    use SoftDeletes;

    protected $table = 'custom_fields';

    protected $fillable = [
        'title'
    ];

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'custom_field_categories', 'custom_field_id', 'category_id');
    }

    public function values()
    {
        return $this->hasMany(CustomFieldValue::class, 'custom_field_id', 'id');
    }
}
