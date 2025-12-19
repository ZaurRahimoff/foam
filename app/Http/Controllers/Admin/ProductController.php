<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductDetail;
use App\Models\Brand;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $part_code = $request->get('part_code', null);
        $category_id = $request->get('category_id', null);
        $on_sale = $request->get('on_sale', null);

        $items = Product::orderBy('id', 'desc');

        if ( $part_code ) {
            $items = $items->where('part_code', $part_code);
        }

        if ( $category_id ) {
            $items = $items->where('category_id', $category_id);
        }

        if ( $on_sale ) {

            if ( $on_sale == '0' ) {
                $items = $items->whereNull('discounted_price');
            } else {
                $items = $items->whereNull('discounted_price');
            }
        }

        $items = $items->paginate(6);

        $categories = Category::orderBy('id', 'desc')->get();
        $brands = Brand::orderBy('id', 'desc')->get();

        return view('admin.pages.product.index', [
            'title' => 'List',
            'call_request_handler' => false,
            'items' => $items,
            'categories' => $categories,
            'brands' => $brands
        ]);
    }

    public function create()
    {
        $categories = Category::orderBy('id', 'asc')->get();
        $brands = Brand::orderBy('id', 'desc')->get();

        return view('admin.pages.product.create', [
            'title' => 'Create',
            'categories' => $categories,
            'brands' => $brands,
            'call_request_handler' => false
        ]);
    }

    public function store(Request $request)
    {
        $product = $request->except(['parameters']);
        $parameters = $request->parameters;

        $record = Product::create($product);

        foreach ( $parameters as $parameter ) {
            $parameter['product_id'] = $record->id;

            ProductDetail::create($parameter);
        }

        return response()->json([
            'success' => true,
            'redirect_url' => route('admin.product.index')
        ]);
    }

    public function edit(int $product_id)
    {
        $item = Product::with([
            'brand',
            'category',
            'details' => function($q) {
                $q->with(['field', 'value']);
            }
        ])->where('id', $product_id)->first();

        $categories = Category::orderBy('id', 'asc')->get();
        $brands = Brand::orderBy('id', 'desc')->get();
        
        return view('admin.pages.product.edit', [
            'title' => 'Edit',
            'item' => $item,
            'categories' => $categories,
            'brands' => $brands,
            'call_request_handler' => false
        ]);
    }

    public function update(Request $request, int $product_id)
    {
        $product = $request->except(['parameters']);
        $parameters = $request->parameters;

        $record = Product::where('id', $product_id)->update($product);

        ProductDetail::where('product_id', $product_id)->delete();

        foreach ( $parameters as $parameter ) {
            $parameter['product_id'] = $product_id;

            ProductDetail::create($parameter);
        }

        return response()->json([
            'success' => true,
            'redirect_url' => route('admin.product.edit', ['product_id' => $product_id])
        ]);
    }

    public function delete(int $product_id)
    {
        Product::where('id', $product_id)->delete();

        return redirect()->route('admin.product.index');
    }
}
