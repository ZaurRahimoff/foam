<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Bonus;
use App\Models\UserDeliveryDetail;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $items = User::orderBy('id', 'desc')
            ->get();

        return view('admin.pages.user.index', [
            'title' => 'Users',
            'items' => $items,
            'call_request_handler' => false
        ]);
    }

    public function edit(int $user_id)
    {
        $item = User::with([
            'bonus',
            'deliveryDetail'
        ])->where('id', $user_id)->first();

        return view('admin.pages.user.edit', [
            'title' => 'User',
            'item' => $item,
            'call_request_handler' => false
        ]);
    }

    public function update(Request $request, int $user_id)
    {
        User::where('id', $user_id)->update($request->all());

        return response()->json([
            'status' => true,
            'redirect_url' => route('admin.user.edit', ['user_id' => $user_id])
        ]);
    }

    public function updateBonus(Request $request, int $user_id)
    {
        Bonus::where('user_id', $user_id)->update($request->all());

        return response()->json([
            'status' => true,
            'redirect_url' => route('admin.user.edit', ['user_id' => $user_id])
        ]);
    }

    public function updateDelivery(Request $request, int $user_id)
    {
        UserDeliveryDetail::where('user_id', $user_id)->update($request->all());

        return response()->json([
            'status' => true,
            'redirect_url' => route('admin.user.edit', ['user_id' => $user_id])
        ]);
    }
}
