<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CustomFieldValue;

class CustomFieldValueController extends Controller
{
    public function index(int $custom_field_id)
    {

        $items = CustomFieldValue::where('custom_field_id', $custom_field_id)->get();

        return view('admin.pages.custom_field_value.index', [
            'title' => 'List',
            'items' => $items,
            'call_request_handler' => true
        ]);
    }

    public function store(Request $request, int $custom_field_id)
    {
        CustomFieldValue::create([
            'title' => $request->title,
            'custom_field_id' => $custom_field_id
        ]);

        return response()->json([
            'success' => true,
            'redirect_url' => route('admin.custom_field.value.index', ['custom_field_id' => $custom_field_id])
        ], 201);
    }

    public function delete(int $custom_field_id, int $custom_field_value_id)
    {
        CustomFieldValue::where('custom_field_id', $custom_field_id)
            ->where('id', $custom_field_value_id)
            ->delete();
        
        return redirect()->route('admin.custom_field.value.index', ['custom_field_id' => $custom_field_id]);
    }
}
