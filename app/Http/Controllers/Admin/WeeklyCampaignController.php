<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WeeklyCampaign;
use App\Models\WeeklyCampaignProduct;
use App\Models\Product;

class WeeklyCampaignController extends Controller
{
    public function index()
    {
        $items = WeeklyCampaign::orderBy('id', 'desc')->get();

        return view('admin.pages.weekly_campaign.index', [
            'title' => 'Heftelik endirimler',
            'items' => $items,
            'call_request_handler' => false
        ]);
    }

    public function create()
    {
        $products = Product::orderBy('id', 'desc')->get();

        return view('admin.pages.weekly_campaign.create', [
            'title' => 'Yeni',
            'products' => $products,
            'call_request_handler' => false
        ]);
    }

    public function store(Request $request)
    {
        $campaign = [
            'title' => $request->title,
            'expire_at' => $request->expire_date,
            'image' => $request->image
        ];

        $products = json_decode($request->products, true);
        
        $record = WeeklyCampaign::create($campaign);

        foreach ( $products as $product ) {
            WeeklyCampaignProduct::create([
                'weekly_campaign_id' => $record->id,
                'product_id' => $product
            ]);
        }

        return response()->json([
            'success' => true,
            'redirect_url' => route('admin.weekly_campaign.index')
        ]);
    }

    public function edit(int $weekly_campaign_id)
    {
        $item = WeeklyCampaign::with([
            'products' => function($query) {
                return $query->with(['product']);
            }
        ])->where('id', $weekly_campaign_id)->first();

        return view('admin.pages.weekly_campaign.edit', [
            'title' => 'Redakte',
            'item' => $item,
            'call_request_handler' => $item
        ]);
    }

    public function update(Request $request, int $weekly_campaign_id)
    {
        $payload = [
            'title' => $request->title,
            'expire_at' => $request->expire_date,
            'image' => $request->image
        ];

        WeeklyCampaign::where('id', $weekly_campaign_id)->update($payload);

        return response()->json([
            'success' => true,
            'redirect_url' => route('admin.weekly_campaign.edit', ['weekly_campaign_id' => $weekly_campaign_id])
        ]);
    }

    public function delete(int $weekly_campaign_id)
    {
        WeeklyCampaign::where('id', $weekly_campaign_id)->delete();

        return redirect()->back();
    }
}
