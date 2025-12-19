<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Contact;
use App\Models\Category;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $category_id = $request->get('category_id', null);
        $brand_id = $request->get('brand_id', null);
        $search = $request->get('search', null);
        $on_sale = $request->get('on_sale', null);

        $contact = Contact::where('id', 1)->first();
        $categories = Category::orderBy('id', 'desc')->get();
        $items = Product::orderBy('id', 'desc');

        if ( $category_id ) {
            $items = $items->where('category_id', $category_id);
        }

        if ( $brand_id ) {
            $items = $items->where('brand_id', $brand_id);
        }

        if ( $search ) {
            $items = $items->where(function($query) use($search) {
                $query->where('title', 'like', "%$search%")
                    ->orWhere('description', 'like', "%$search%")
                    ->orWhere('part_code', 'like', "%$search%");
            });
        }

        if ( $on_sale && $on_sale == 1 ) {
            $items = $items->whereNotNull('discounted_price');
        }

        $items = $items->paginate(12);

        return view('web.products', [
            'title' => 'Məhsullar',
            'items' => $items,
            'contact' => $contact,
            'categories' => $categories,
        ]);
    }

    public function sale()
    {

    }

    public function read(int $product_id)
    {
        $item = Product::with([
            'category',
            'brand',
            'details' => function( $query ) {
                return $query->with(['field', 'value']);
            },
        ])->where('id', $product_id)->first();
        $contact = Contact::where('id', 1)->first();
        $categories = Category::orderBy('id', 'desc')->get();

        $variation = $item->variation;
        $variation_products = null;
        $variantions = [];

        if ( $variation ) {
            $variation_products = Product::with([
                'details' => function( $query ) {
                    return $query->with(['field', 'value']);
                },
            ])->where('variation', $variation)->get();

            foreach ( $variation_products as $vp ) {
                $details = $vp->details;
    
                foreach ( $details as $detail ) {
                    if ( $detail->field->id == 1 ) {
                        $variantions[] = [
                            'pid' => $vp->id,
                            'title' => $detail->value->title
                        ];
                    }
                }
            }
        }

        $products = Product::where('category_id', $item->category->id)->orderBy('id', 'desc')->limit(3)->get();

        return view('web.product', [
            'title' => $item->title,
            'item' => $item,
            'contact' => $contact,
            'categories' => $categories,
            'products' => $products,
            'variations' => $variantions
        ]);
    }
}
