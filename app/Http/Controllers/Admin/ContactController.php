<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
    public function index()
    {
        $item = Contact::where('id', 1)->first();

        return view('admin.pages.contact.index', [
            'title' => 'Contact',
            'item' => $item,
            'call_request_handler' => false
        ]);
    }

    public function update(Request $request)
    {
        Contact::where('id', 1)->update($request->all());

        return response()->json([
            'success' => true,
            'redirect_url' => route('admin.contact.index')
        ], 200);
    }
}
