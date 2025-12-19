<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\CampaignProduct;

class Campaign extends Model
{
    use SoftDeletes;

    protected $table = 'campaigns';

    protected $fillable = [
        'title',
        'expire_date'
    ];

    public function products()
    {
        return $this->hasMany(CampaignProduct::class, 'campaign_id', 'id');
    }
}
