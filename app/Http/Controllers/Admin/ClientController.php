<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Client;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $items = Client::orderBy('id', 'desc')->get();

        return view('admin.pages.client.index', [
            'title' => 'Alicilar',
            'call_request_handler' => false,
            'items' => $items
        ]);
    }

    public function create()
    {
        return view('admin.pages.client.create', [
            'title' => 'Yeni alici',
            'call_request_handler' => false
        ]);
    }

    public function store(Request $request)
    {
        Client::create($request->all());

        return response()->json([
            'success' => true,
            'redirect_url' => route('admin.client.index')
        ]);
    }

    public function edit(int $client_id)
    {
        $item = Client::where('id', $client_id)->first();

        return view('admin.pages.client.edit', [
            'title' => $item->title,
            'item' => $item,
            'call_request_handler' => false
        ]);
    }

    public function update(Request $request, int $client_id)
    {
        Client::where('id', $client_id)->update($request->all());

        return response()->json([
            'success' => true,
            'redirect_url' => route('admin.client.edit', ['client_id' => $client_id])
        ]);
    }

    public function delete(int $client_id)
    {
        Client::where('id', $client_id)->delete();

        return redirect()->back();
    }
}
