<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\WeeklyCampaignProduct;
use Illuminate\Database\Eloquent\SoftDeletes;

class WeeklyCampaign extends Model
{
    use SoftDeletes;
    
    protected $table = 'weekly_campaigns';

    protected $fillable = [
        'title',
        'image',
        'expire_at'
    ];

    public function products()
    {
        return $this->hasMany(WeeklyCampaignProduct::class, 'weekly_campaign_id', 'id');
    }
}
