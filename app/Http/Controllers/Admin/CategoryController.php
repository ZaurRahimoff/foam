<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $items = Category::orderBy('id', 'asc')->get();

        return view('admin.pages.category.index', [
            'title' => 'List',
            'items' => $items,
            'call_request_handler' => false
        ]);
    }

    public function create()
    {

        return view('admin.pages.category.create', [
            'title' => 'Create',
            'call_request_handler' => false
        ]);
    }

    public function store(Request $request)
    {
        Category::create($request->all());

        return response()->json([
            'success' => true,
            'redirect_url' => route('admin.category.index')
        ], 201);
    }

    public function edit(int $category_id)
    {
        $item = Category::where('id', $category_id)->first();
        $categories = Category::orderBy('id', 'asc')->get();

        return view('admin.pages.category.edit', [
            'title' => 'Edit',
            'item' => $item,
            'categories' => $categories,
            'call_request_handler' => true
        ]);
    }

    public function update(Request $request, int $category_id)
    {
        Category::where('id', $category_id)->update($request->all());

        return response()->json([
            'success' => true,
            'redirect_url' => route('admin.category.edit', ['category_id' => $category_id])
        ], 200);
    }

    public function delete(int $category_id)
    {
        Category::where('id', $category_id)->delete();

        return redirect()->route('admin.category.index');
    }
}
