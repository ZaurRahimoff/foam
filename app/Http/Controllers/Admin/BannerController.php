<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Banner;

class BannerController extends Controller
{
    public function index()
    {
        $items = Banner::orderBy('id', 'desc')->limit(4)->get();

        return view('admin.pages.banner.index', [
            'title' => 'Banner',
            'items' => $items,
            'call_request_handler' => false
        ]);
    }

    public function create()
    {
        return view('admin.pages.banner.create', [
            'title' => 'Yeni',
            'call_request_handler' => false
        ]);
    }

    public function store(Request $request)
    {
        Banner::create($request->all());

        return response()->json([
            'success' => true,
            'redirect_url' => route('admin.banner.index')
        ]);
    }

    public function edit(int $banner_id)
    {
        $item = Banner::where('id', $banner_id)->first();

        return view('admin.pages.banner.edit', [
            'title' => 'Edit',
            'call_request_handler' => false,
            'item' => $item
        ]);
    }

    public function update(Request $request, int $banner_id)
    {
        Banner::where('id', $banner_id)->update($request->all());

        return response()->json([
            'success' => true,
            'redirect_url' => route('admin.banner.edit', ['banner_id' => $banner_id])
        ]);
    }

    public function delete(int $banner_id)
    {
        Banner::where('id', $banner_id)->delete();

        return redirect()->back();
    }
}
