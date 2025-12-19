<?php

namespace App\Http\Controllers\Admin\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CustomField;
use App\Http\Resources\CustomFieldResource;

class CustomFieldController extends Controller
{
    public function index(Request $request)
    {
        $category_id = $request->get('category_id', 1);

        $items = CustomField::with(['values'])->whereHas('categories', function($query) use ($category_id) {
            $query->where('category_id', $category_id);
        })->get();

        return response()->json([
            'success' => true,
            'data' => [
                'items' => CustomFieldResource::collection($items)
            ]
        ]);
    }
}
