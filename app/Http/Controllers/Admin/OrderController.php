<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

use function PHPSTORM_META\map;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $items = Order::with([
            'user',
            'items' => function($q) {
                $q->with([
                    'product'
                ]);
            }
        ])->orderBy('id', 'desc')->get();

        return view('admin.pages.order.index', [
            'title' => 'Order',
            'items' => $items,
            'call_request_handler' => false
        ]);
    }

    public function view(int $order_id)
    {
        $item = Order::with([
            'user' => function($q) {
                $q->with([
                    'deliveryDetail'
                ]);
            },
            'items' => function($q) {
                $q->with([
                    'product'
                ]);
            }
        ])->where('id', $order_id)->first();

        return view('admin.pages.order.view', [
            'title' => 'Order',
            'item' => $item,
            'call_request_handler' => false
        ]);
    }

    public function update(Request $request, int $order_id)
    {
        Order::where('id', $order_id)->update([
            'status' => $request->status
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Sifariş statusu uğurla dəyişdi',
            'redirect_url' => route('admin.order.view', ['order_id' => $order_id])
        ]);
    }
}
