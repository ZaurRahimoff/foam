<?php

namespace App\Http\Controllers\Root;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RootController extends Controller
{
    public function index()
    {
        return view('admin.pages.root.index', [
            'title' => 'Login',
            'call_request_handler' => true
        ]);
    }

    public function auth(Request $request)
    {
        $result = Auth::attempt($request->all());
        $status = $result ? 200 : 400;
        $redirect_url = $result ? route('admin.category.index') : null;
        
        return response()->json([
            'success' => $result,
            'redirect_url' => $redirect_url
        ], $status);
    }
}
