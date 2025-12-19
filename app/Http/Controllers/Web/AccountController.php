<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\UserDeliveryDetail;
use App\Models\Bonus;
use Illuminate\Support\Facades\Redis;

class AccountController extends Controller
{
    public function login()
    {
        $categories = Category::orderBy('id', 'desc')->get();
        $contact = Contact::where('id', 1)->first();

        return view('web.account.login', [
            'title' => 'Daxil ol',
            'categories' => $categories,
            'contact' => $contact
        ]);
    }

    public function auth(Request $request)
    {
        $auth = Auth::attempt( $request->except(['_token']) );

        if ( !$auth ) {
            return response()->json([
                'success' => false
            ], 400);
        }

        return response()->json([
            'success' => true
        ]);
    }

    public function registration()
    {
        $categories = Category::orderBy('id', 'desc')->get();
        $contact = Contact::where('id', 1)->first();

        return view('web.account.registration', [
            'title' => 'Qeydiyyat',
            'categories' => $categories,
            'contact' => $contact
        ]);
    }

    public function register(Request $request)
    {
        $request->validate([
            'first_name' => ['required', 'min:3'],
            'last_name' => ['required', 'min:5'],
            'role' => ['required'],
            'phone' => ['required', 'min:9'],
            'email' => ['required', 'email'],
            'password' => ['required', 'min:8']
        ]);

        $payload = [
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'role' => $request->role,
            'phone' => $request->phone,
            'email' => $request->email,
            'password' => bcrypt($request->password)
        ];

        $user = User::create($payload);

        Bonus::create([
            'user_id' => $user->id,
            'bonus' => 0
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Qeydiyyat uğurla tamamlandı'
        ]);
    }

    public function cabinet()
    {
        $categories = Category::orderBy('id', 'desc')->get();
        $contact = Contact::where('id', 1)->first();

        return view('web.account.cabinet', [
            'title' => 'Qeydiyyat',
            'categories' => $categories,
            'contact' => $contact
        ]);
    }

    public function orders()
    {
        $items = Order::with([
            'promoCode',
            'items' => function($q) {
                $q->with(['product']);
            }
        ])->where('user_id', auth()->user()->id)->orderBy('id', 'desc')->get();

        $categories = Category::orderBy('id', 'desc')->get();
        $contact = Contact::where('id', 1)->first();

        return view('web.account.orders', [
            'title' => 'Sifarisler',
            'items' => $items,
            'categories' => $categories,
            'contact' => $contact
        ]);
    }

    public function settings()
    {
        $categories = Category::orderBy('id', 'desc')->get();
        $contact = Contact::where('id', 1)->first();

        $delivery = auth()->user()->load('deliveryDetail');

        return view('web.account.settings', [
            'title' => 'Tenzimlemeler',
            'categories' => $categories,
            'contact' => $contact,
            'delivery' => $delivery?->deliveryDetail
        ]);
    }

    public function updateInfo(Request $request)
    {
        User::where('id', auth()->user()->id)->update($request->all());

        return response()->json([
            'success' => true
        ]);
    }

    public function updatePassword(Request $request)
    {
        User::where('id', auth()->user()->id)->update([
            'password' => bcrypt($request->password)
        ]);

        return response()->json([
            'success' => true
        ]);
    }

    public function updateDeliveryDetail(Request $request)
    {
        UserDeliveryDetail::where('user_id', auth()->user()->id)->update($request->all());

        return response()->json([
            'success' => true
        ]);
    }

    public function logout()
    {
        Auth::logout();

        return redirect()->route('web.index');
    }

    public function checkBonus(Request $request)
    {
        $total_order = (float) $request->total_order;

        $user = auth()->user()->load('bonus');

        $user_bonus = (float) $user->bonus->bonus;

        if ( $user_bonus >= $total_order ) {
            return response()->json([
                'success' => true,
                'message' => 'Bonus balansında məbləğ yeyərlidir',
                'data' => [
                    'type' => 'bonus'
                ]
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'Bonus balansında kifayət qədər məbləğ yoxdur',
            'data' => [
                'type' => 'bonus'
            ]
        ], 200);
    }
}
