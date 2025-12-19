<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Category;
use App\Models\Brand;
use App\Models\ProductDetail;
use App\Models\Favorite;

class Product extends Model
{
    use SoftDeletes;

    protected $table = 'products';

    protected $fillable = [
        'image',
        'part_code',
        'title',
        'description',
        'category_id',
        'initial_price',
        'sale_price',
        'special_price',
        'brand_id',
        'stock',
        'bonus',
        'variation',
        'video_url'
    ];

    public function brand()
    {
        return $this->hasOne(Brand::class, 'id', 'brand_id');
    }

    public function category()
    {
        return $this->hasOne(Category::class, 'id', 'category_id');
    }

    public function details()
    {
        return $this->hasMany(ProductDetail::class, 'product_id', 'id');
    }
}
