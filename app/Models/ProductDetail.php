<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\CustomField;
use App\Models\CustomFieldValue;

class ProductDetail extends Model
{
    protected $table = 'product_details';

    protected $fillable = [
        'product_id',
        'custom_field_id',
        'custom_field_value_id'
    ];

    public function field()
    {
        return $this->hasOne(CustomField::class, 'id', 'custom_field_id');
    }

    public function value()
    {
        return $this->hasOne(CustomFieldValue::class, 'id', 'custom_field_value_id');
    }
}
