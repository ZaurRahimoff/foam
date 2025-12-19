<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Actual;

class ActualController extends Controller
{
    public function index()
    {
        $items = Actual::orderBy('id', 'desc')->get();

        return view('admin.pages.actual.index', [
            'title' => 'Aktual',
            'items' => $items,
            'call_request_handler' => false
        ]);
    }

    public function create()
    {
        return view('admin.pages.actual.create', [
            'title' => 'Aktual yarat',
            'call_request_handler' => false
        ]);
    }

    public function store(Request $request)
    {
        Actual::create($request->all());

        return response()->json([
            'success' => true,
            'redirect_url' => route('admin.actual.index')
        ]);
    }

    public function edit(int $actual_id)
    {
        $item = Actual::where('id', $actual_id)->first();

        return view('admin.pages.actual.edit', [
            'title' => 'Aktual edit',
            'item' => $item,
            'call_request_handler' => false
        ]);
    }

    public function update(Request $request, int $actual_id)
    {
        Actual::where('id', $actual_id)->update($request->all());

        return response()->json([
            'success' => true,
            'redirect_url' => route('admin.actual.edit', ['actual_id' => $actual_id])
        ]);
    }

    public function delete(int $actual_id)
    {
        Actual::where('id', $actual_id)->delete();

        return redirect()->back();
    }
}
