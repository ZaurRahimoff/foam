<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Slide;

class SlideController extends Controller
{
    public function index(Request $request)
    {
        $items = Slide::orderBy('id', 'desc')->get();

        return view('admin.pages.slide.index', [
            'title' => 'List',
            'items' => $items,
            'call_request_handler' => false
        ]);
    }

    public function create()
    {
        return view('admin.pages.slide.create', [
            'title' => 'Create',
            'call_request_handler' => false
        ]);
    }

    public function store(Request $request)
    {
        Slide::create($request->all());

        return response()->json([
            'success' => true,
            'redirect_url' => route('admin.slide.index')
        ], 201);
    }

    public function edit(int $slide_id)
    {
        $item = Slide::where('id', $slide_id)->first();

        return view('admin.pages.slide.edit', [
            'title' => 'Edit',
            'item' => $item,
            'call_request_handler' => false
        ]);
    }

    public function update(Request $request, int $slide_id)
    {
        Slide::where('id', $slide_id)->update($request->all());

        return response()->json([
            'success' => true,
            'redirect_url' => route('admin.slide.edit', ['slide_id' => $slide_id])
        ], 200);
    }

    public function delete(int $slide_id)
    {
        Slide::where('id', $slide_id)->delete();

        return redirect()->route('admin.slide.index');
    }
}
