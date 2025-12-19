<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Http\Resources\CartResource;
use App\Models\Contact;
use App\Models\Category;

class CartController extends Controller
{
    public function index()
    {
        $contact = Contact::where('id', 1)->first();
        $categories = Category::orderBy('id', 'desc')->get();
        $items = Cart::with([
            'product' => function($q) {
                $q->with(['category']);
            }
        ])->where('user_id', auth()->user()->id)->get();

        return view('web.cart', [
            'title' => 'Səbət',
            'contact' => $contact,
            'categories' => $categories,
            'items' => $items
        ]);
    }
    
    public function cartCount()
    {
        $count = Cart::select('quantity')->where('user_id', auth()->user()->id)->get()->pluck('quantity')->toArray();

        return response()->json([
            'success' => true,
            'data' => [
                'count' => array_sum($count)
            ]
        ]);
    }

    public function userCart()
    {
        $items = Cart::with([
            'product' => function($q) {
                $q->with(['category']);
            }
        ])->where('user_id', auth()->user()->id)->get();

        return response()->json([
            'success' => true,
            'data' => CartResource::collection($items)
        ]);
    }

    public function clearCart()
    {
        Cart::where('user_id', auth()->user()->id)->delete();

        return response()->json([
            'success' => true
        ]);
    }

    public function add(Request $request, int $product_id)
    {
        $user_id = auth()->user()->id;

        $cart = Cart::where('user_id', $user_id)
            ->where('product_id', $product_id);
        
        $check = $cart->count();

        if ( $check == 0 ) {
            Cart::create([
                'user_id' => $user_id,
                'product_id' => $product_id,
                'quantity' => 1
            ]);
        } else {
            $quantity = $cart->first()->quantity;
            $up = $quantity + 1;

            $cart->update([
                'quantity' => $up
            ]);
        }

        return response()->json([
            'success' => true
        ], 200);
    }

    public function up(int $item_id)
    {
        $item = Cart::with([
            'product'
        ])->where('id', $item_id)->where('user_id', auth()->user()->id);

        $quantity = $item->first()->quantity;

        $item->update([
            'quantity' => $quantity + 1
        ]);

        $product = $item->first();
        
        $newQuantity = $product->quantity;
        $price = (
            auth()->user()->is_special == 1
            ? $product->product->special_price
            : $product->product->sale_price
        );

        return response()->json([
            'success' => true,
            'data' => $newQuantity,
            'id' => $item_id,
            'price' => $newQuantity * $price
        ]);
    }

    public function down(int $item_id)
    {
        $item = Cart::with([
            'product'
        ])->where('id', $item_id)->where('user_id', auth()->user()->id);

        $quantity = $item->first()->quantity;

        $product = $item->first();
        $price = (
            auth()->user()->is_special == 1
            ? $product->product->special_price
            : $product->product->sale_price
        );

        if ( $quantity > 1 ) {
            $item->update([
                'quantity' => $quantity - 1
            ]);
    
            $newQuantity = $quantity - 1;
            
        } else {
            $newQuantity = 1;
        }

        return response()->json([
            'success' => true,
            'data' => $newQuantity,
            'id' => $item_id,
            'price' => $newQuantity * $price
        ]);
    }

    public function delete(int $item_id)
    {
        Cart::where('id', $item_id)->where('user_id', auth()->user()->id)->delete();

        return response()->json([
            'success' => true,
            'data' => $item_id
        ]);
    }
}
