<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Brand;

class BrandController extends Controller
{
    public function index(Request $request)
    {
        $items = Brand::orderBy('id', 'desc')->get();

        return view('admin.pages.brand.index', [
            'title' => 'List',
            'items' => $items,
            'call_request_handler' => false
        ]);
    }

    public function create()
    {
        return view('admin.pages.brand.create', [
            'title' => 'Create',
            'call_request_handler' => false
        ]);
    }

    public function store(Request $request)
    {
        Brand::create($request->all());

        return response()->json([
            'success' => true,
            'redirect_url' => route('admin.brand.index')
        ], 201);
    }

    public function edit(int $brand_id)
    {
        $item = Brand::where('id', $brand_id)->first();

        return view('admin.pages.brand.edit', [
            'title' => 'Edit',
            'item' => $item,
            'call_request_handler' => false
        ]);
    }

    public function update(Request $request, int $brand_id)
    {
        Brand::where('id', $brand_id)->update($request->all());

        return response()->json([
            'success' => true,
            'redirect_url' => route('admin.brand.edit', ['brand_id' => $brand_id])
        ], 200);
    }

    public function delete(int $brand_id)
    {
        Brand::where('id', $brand_id)->delete();

        return redirect()->route('admin.brand.index');
    }
}
