<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Bloq;

class BlogController extends Controller
{
    public function index()
    {
        $items = Bloq::orderBy('id', 'desc')->get();

        return view('admin.pages.blog.index', [
            'title' => 'Bloq',
            'items' => $items,
            'call_request_handler' => false
        ]);
    }

    public function create()
    {
        return view('admin.pages.blog.create', [
            'title' => 'Yeni',
            'call_request_handler' => false
        ]);
    }

    public function store(Request $request)
    {
        Bloq::create($request->all());

        return response()->json([
            'success' => true,
            'redirect_url' => route('admin.blog.index')
        ]);
    }

    public function edit(int $blog_id)
    {
        $item = Bloq::where('id', $blog_id)->first();

        return view('admin.pages.blog.edit', [
            'title' => 'Edit',
            'call_request_handler' => false,
            'item' => $item
        ]);
    }

    public function update(Request $request, int $blog_id)
    {
        Bloq::where('id', $blog_id)->update($request->all());

        return response()->json([
            'success' => true,
            'redirect_url' => route('admin.blog.edit', ['blog_id' => $blog_id])
        ]);
    }

    public function delete(int $blog_id)
    {
        Bloq::where('id', $blog_id)->delete();

        return redirect()->back();
    }
}
