<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Favorite;
use App\Models\Product;
use App\Models\Category;
use App\Models\Contact;

class FavoriteController extends Controller
{
    public function index()
    {
        $items = auth()->user()->load([
            'favorites' => function($q) {
                $q->with(['product']);
            }
        ]);
        $contact = Contact::where('id', 1)->first();
        $categories = Category::orderBy('id', 'desc')->get();

        return view('web.account.favorites', [
            'title' => 'Favoritlerim',
            'items' => $items,
            'contact' => $contact,
            'categories' => $categories
        ]);
    }

    public function getCount()
    {
        $user_id = auth()->user()->id;

        $count = Favorite::where('user_id', $user_id)->count();

        return response()->json([
            'success' => true,
            'data' => $count
        ]);
    }

    public function add(int $product_id)
    {
        $user_id = auth()->user()->id;

        $count = Favorite::where('user_id', $user_id)
            ->where('product_id', $product_id)
            ->count();

        if ( $count > 0 ) {
            return response()->json([
                'success' => false,
                'message' => 'Bu mehsul favorit siyahinizda movcuddur'
            ], 400);
        }

        Favorite::create([
            'user_id' => $user_id,
            'product_id' => $product_id
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Məhsul uğurla əlavə olundu'
        ]);
    }

    public function drop(int $product_id)
    {
        Favorite::where('user_id', auth()->user()->id)
            ->where('product_id', $product_id)
            ->delete();

        return response()->json([
            'success' => true,
        ]);
    }
}
