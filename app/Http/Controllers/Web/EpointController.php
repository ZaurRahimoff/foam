<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Order;
use Illuminate\Support\Facades\Http;
use App\Services\MSolutionService;

class EpointController extends Controller
{
    public function wallet()
    {
        return view('web.test_wallet');
    }

    public function success(Request $request)
    {
        return view('web.epoint.success', [
            'title' => 'Uğurlu ödəmə'
        ]);
    }

    public function error(Request $request)
    {
        return view('web.epoint.error', [
            'title' => 'Uğursuz ödəmə'
        ]);
    }

    public function result(Request $request)
    {
        $data = json_decode(base64_decode($request->data), true);

        Log::info('Json:', $data);

        $transaction_id = $data['transaction'];
        $order_id = $data['order_id'];

        if ( $data['status'] === 'success' ) {
            Order::where('transaction_id', $transaction_id)
                ->update([
                    'payment_status' => 1
                ]);

            return response()->json([
                'success' => true,
                'message' => $data['message']
            ]);
        }

        Order::where('transaction_id', $transaction_id)
            ->update([
                'payment_status' => 2
            ]);

        return response()->json([
            'success' => false,
            'message' => $data['message']
        ]);
    }

    public function checkStatus($transaction_id)
    {
        $msol = new MSolutionService();

        return $msol->checkStatus($transaction_id);

        // $public_key = env('EPOINT_PUBLIC_KEY');
        // $private_key = env('EPOINT_PRIVATE_KEY');

        // $data = [
        //     'public_key' => $public_key,
        //     'transaction' => $request->transaction
        // ];

        // $payload = base64_encode(json_encode($data));
        // $signature = base64_encode(sha1($private_key.$payload.$private_key, 1));

        // $req = Http::post('https://epoint.az/api/1/get-status', [
        //     'data' => $payload,
        //     'signature' => $signature
        // ]);

        // return response()->json([
        //     'data' => $req->json(),
        //     'redirect_url' => route('web.account.orders')
        // ]);
    }
}