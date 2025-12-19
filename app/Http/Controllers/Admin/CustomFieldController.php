<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CustomField;
use App\Models\CustomFieldCategory;
use App\Models\Category;

class CustomFieldController extends Controller
{
    public function index()
    {
        $items = CustomField::with([
            'categories'
        ])->orderBy('id', 'desc')->get();

        return view('admin.pages.custom_field.index', [
            'title' => 'List',
            'items' => $items,
            'call_request_handler' => false
        ]);
    }

    public function create()
    {
        $categories = Category::orderBy('id', 'asc')->get();

        return view('admin.pages.custom_field.create', [
            'title' => 'Create',
            'categories' => $categories,
            'call_request_handler' => true
        ]);
    }

    public function store(Request $request)
    {
        $field = [
            'title' => $request->title
        ];

        $categories = $request->get('categories', []);

        $fieldRecord = CustomField::create($field);

        if ( count($categories) > 0 ) {
            foreach ( $categories as $category_id ) {
                CustomFieldCategory::create([
                    'custom_field_id' => $fieldRecord->id,
                    'category_id' => $category_id
                ]);
            }
        }

        return response()->json([
            'success' => true,
            'redirect_url' => route('admin.custom_field.index')
        ], 201);
    }

    public function edit(int $custom_field_id)
    {
        $categories = Category::orderBy('id', 'asc')->get();
        $item = CustomField::with(['categories'])->where('id', $custom_field_id)->first();

        return view('admin.pages.custom_field.edit', [
            'title' => 'Create',
            'categories' => $categories,
            'item' => $item,
            'call_request_handler' => true
        ]);
    }

    public function update(Request $request, int $custom_field_id)
    {
        $field = [
            'title' => $request->title
        ];

        $categories = $request->get('categories', []);

        CustomField::where('id', $custom_field_id)->update($field);

        if ( count($categories) > 0 ) {
            CustomFieldCategory::where('custom_field_id', $custom_field_id)->delete();
            
            foreach ( $categories as $category_id ) {
                CustomFieldCategory::create([
                    'custom_field_id' => $custom_field_id,
                    'category_id' => $category_id
                ]);
            }
        }

        return response()->json([
            'success' => true,
            'redirect_url' => route('admin.custom_field.edit', ['custom_field_id' => $custom_field_id])
        ], 200);
    }

    public function delete(int $custom_field_id)
    {
        CustomField::where('id', $custom_field_id)->delete();

        return redirect()->route('admin.custom_field.index');
    }
}
