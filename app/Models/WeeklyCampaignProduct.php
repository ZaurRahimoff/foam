<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Product;

class WeeklyCampaignProduct extends Model
{
    protected $table = 'weekly_campaign_products';

    protected $fillable = [
        'weekly_campaign_id',
        'product_id'
    ];

    public function product()
    {
        return $this->hasOne(Product::class, 'id', 'product_id');
    }
}
