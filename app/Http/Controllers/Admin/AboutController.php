<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\About;

class AboutController extends Controller
{
    public function index()
    {
        $item = About::where('id', 1)->first();

        return view('admin.pages.about.index', [
            'title' => 'About',
            'item' => $item,
            'call_request_handler' => false
        ]);
    }

    public function update(Request $request)
    {
        About::where('id', 1)->update($request->all());

        return response()->json([
            'success' => true,
            'redirect_url' => route('admin.about.index')
        ], 200);
    }
}
