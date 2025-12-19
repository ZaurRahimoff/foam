<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Delivery;

class DeliveryController extends Controller
{
    public function index()
    {
        $item = Delivery::where('id', 1)->first();

        return view('admin.pages.delivery.index', [
            'title' => 'Catdirilma',
            'item' => $item,
            'call_request_handler' => false
        ]);
    }

    public function update(Request $request)
    {
        Delivery::where('id', 1)->update($request->all());

        return response()->json([
            'success' => true,
            'redirect_url' => route('admin.delivery.index')
        ]);
    }
}
