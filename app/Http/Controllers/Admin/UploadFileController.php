<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UploadFileController extends Controller
{
    public function handle(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:jpg,jpeg,png,pdf,svg,webp|max:2048'
        ]);
    
        $path = $request->file('file')->store('uploads', 'public');
    
        $fullUrl = asset('storage/' . $path);

        return response()->json([
            'url' => $fullUrl
        ]);
    }
}
