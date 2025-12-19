<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Campaign;
use App\Models\CampaignProduct;
use App\Models\Product;

class CampaignController extends Controller
{
    public function index()
    {
        $items = Campaign::orderBy('id', 'desc')->get();

        return view('admin.pages.campaign.index', [
            'title' => 'Kampaniya',
            'items' => $items,
            'call_request_handler' => false
        ]);
    }

    public function create()
    {
        $products = Product::select([
            'id',
            'title',
            'image'
        ])->orderBy('id', 'desc')->get();

        return view('admin.pages.campaign.create', [
            'title' => 'Yeni kampaniya',
            'call_request_handler' => false,
            'products' => $products
        ]);
    }

    public function store(Request $request)
    {
        $campaign = [
            'title' => $request->title,
            'expire_date' => $request->expire_date
        ];

        $products = json_decode($request->products, true);
        
        $record = Campaign::create($campaign);

        foreach ( $products as $product ) {
            CampaignProduct::create([
                'campaign_id' => $record->id,
                'product_id' => $product
            ]);
        }

        return response()->json([
            'success' => true,
            'redirect_url' => route('admin.campaign.index')
        ]);
    }

    public function edit(int $campaign_id)
    {
        $item = Campaign::with([
            'products' => function($query) {
                return $query->with(['product']);
            }
        ])->where('id', $campaign_id)->first();

        return view('admin.pages.campaign.edit', [
            'title' => $item->title,
            'call_request_handler' => false,
            'item' => $item
        ]);
    }

    public function update(Request $request, int $campaign_id)
    {
        Campaign::where('id', $campaign_id)->update($request->all());

        return response()->json([
            'success' => true,
            'redirect_url' => route('admin.campaign.edit', ['campaign_id' => $campaign_id])
        ]);
    }

    public function delete(int $campaign_id)
    {
        Campaign::where('id', $campaign_id)->delete();

        return redirect()->back();
    }
}
