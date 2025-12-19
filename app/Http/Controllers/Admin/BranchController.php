<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Branch;

class BranchController extends Controller
{
    public function index(Request $request)
    {
        $items = Branch::orderBy('id', 'desc')->get();

        return view('admin.pages.branch.index', [
            'title' => 'Filiallar',
            'call_request_handler' => false,
            'items' => $items
        ]);
    }

    public function create()
    {
        return view('admin.pages.branch.create', [
            'title' => 'Yeni filial',
            'call_request_handler' => false
        ]);
    }

    public function store(Request $request)
    {
        $images = json_decode($request->images, true);

        $data = $request->except(['images']);
        $data['images'] = $images;

        Branch::create($data);

        return response()->json([
            'success' => true,
            'redirect_url' => route('admin.branch.index')
        ]);
    }

    public function edit(int $branch_id)
    {
        $item = Branch::where('id', $branch_id)->first();

        return view('admin.pages.branch.edit', [
            'title' => 'Filial edit',
            'call_request_handler' => false,
            'item' => $item
        ]);
    }

    public function update(Request $request, int $branch_id)
    {
        $images = json_decode($request->images, true);

        $data = $request->except(['images']);
        $data['images'] = $images;

        Branch::where('id', $branch_id)->update($data);

        return response()->json([
            'success' => true,
            'redirect_url' => route('admin.branch.edit', ['branch_id' => $branch_id])
        ]);
    }

    public function delete(int $branch_id)
    {
        Branch::where('id', $branch_id)->delete();

        return redirect()->back();
    }
}
