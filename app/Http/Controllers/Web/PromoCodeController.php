<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PromoCode;

class PromoCodeController extends Controller
{
    public function check(Request $request)
    {
        $code = PromoCode::select(['code', 'discount'])->where('code', $request->code)->orderBy('id', 'desc')->first();

        return response()->json([
            'success' => true,
            'data' => $code
        ]);
    }
}
