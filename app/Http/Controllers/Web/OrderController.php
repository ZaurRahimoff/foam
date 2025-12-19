<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\UserDeliveryDetail;
use App\Models\Cart;
use App\Models\User;
use App\Models\PromoCode;
use App\Utils\DiscountUtil;
use App\Models\Bonus;
use Illuminate\Support\Facades\Http;
use App\Services\MSolutionService;

class OrderController extends Controller
{
    public function index()
    {
        $contact = Contact::where('id', 1)->first();
        $categories = Category::orderBy('id', 'desc')->get();

        $cart = Cart::with([
            'product'
        ])->where('user_id', auth()->user()->id)->get();

        $user = auth()->user()->load([
            'deliveryDetail'
        ]);

        return view('web.order', [
            'title' => 'Sifariş',
            'contact' => $contact,
            'categories' => $categories,
            'cart' => $cart,
            'user' => $user
        ]);
    }

    public function submit(Request $request)
    {
        $delivery = $request->delivery;
        $note = $request->note;
        $phone = $request->phone;
        $user_id = auth()->user()->id;

        $userDeliveryDetail = UserDeliveryDetail::where('user_id', $user_id);

        $cart = Cart::with([
            'product'
        ])->where('user_id', auth()->user()->id)->get();

        $total_bonus = 0;
        $total_amount = 0;
        $discounted_price = null;

        foreach ( $cart as $cartItem ) {

            $p = (
                auth()->user()->is_special == 1
                ? $cartItem->product->special_price 
                : (
                    !is_null($cartItem->product->discounted_price)
                    ? $cartItem->product->discounted_price
                    : $cartItem->product->sale_price
                )
            );

            $total_amount += (
                $cartItem->quantity * (float) $p
            );
        }

        if ( $userDeliveryDetail->count() > 0 ) {
            $userDeliveryDetail->update($delivery);
        } else {
            $delivery['user_id'] = $user_id;
            UserDeliveryDetail::create($delivery);
        }

        $deliveryPrice = (
            $total_amount >= 50
            ? (
                $request->delivery_type_id == 2
                ? 10.00
                : 0
            )
            : ($request->delivery_type_id == 1 ? 6 : 10)
        );

        $order_payload = [
            'user_id' => $user_id,
            'status' => 0,
            'note' => $note,
            'payment_type' => 'cash',
            'total_amount' => $total_amount,
            'discounted_amount' => $discounted_price,
            'payment_type' => $request->payment_type,
            'promo_code_id' => null,
            'delivery_type_id' => $request->delivery_type_id,
            'delivery_amount' => $deliveryPrice
        ];

        if ( $request->payment_type == 'card' ) {
            $order_payload['order_id'] = $request->order_id;
            $order_payload['payment_status'] = 0;
            $order_payload['transaction_id'] = $request->transaction_id;
        }

        $order = Order::create($order_payload);

        foreach ( $cart as $item ) {

            $b = (
                $item->product->bonus
                ? $item->product->bonus * $item->quantity
                : 0
            );

            $_bonus = (
                auth()->user()->is_special == 1
                ? 0
                : (
                    is_null($item->product->discounted_price)
                    ? $b
                    : 0
                )
            );

            $total_bonus = $_bonus;

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product->id,
                'price' => (
                    auth()->user()->is_special
                    ? $item->product->special_price
                    : $item->product->sale_price
                ),
                'bonus' => $_bonus,
                'discounted_price' => null,
                'quantity' => $item->quantity
            ]);
        }

        if ( $request->payment_type == 'bonus' ) {

            $bonus = Bonus::where('user_id', $user_id);

            $fetch_user_bonus = $bonus->select('bonus')->first();
            $user_bonus = (float) $fetch_user_bonus->bonus;

            $user_new_bonus = (
                $discounted_price
                ? $user_bonus - $discounted_price
                : $user_bonus - $total_amount
            );

            $bonus->update([
                'bonus' => $user_new_bonus
            ]);
        }

        if ( in_array($request->payment_type, ['bonus', 'card']) ) {
            $userData = Bonus::where('user_id', auth()->user()->id);

            $userBonus = $userData->select(['bonus'])->first();
    
            $userData->update([
                'bonus' => $userBonus->bonus + $total_bonus
            ]);
        }

        Cart::where('user_id', $user_id)->delete();

        return response()->json([
            'success' => true
        ]);
    }

    public function requestMsol(Request $request)
    {
        try {
            $request->validate([
                'amount' => 'required|numeric|min:0.01'
            ]);

            $msol = new MSolutionService();
            $result = $msol->getPaymentLink($request->amount);

            return response()->json([
                'success' => true,
                'data' => $result
            ]);

        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка подключения к платежному сервису. Пожалуйста, попробуйте позже или обратитесь в службу поддержки.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 503);

        } catch (\Exception $e) {
            \Log::error('MSolution payment error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'amount' => $request->amount ?? null
            ]);

            $errorMessage = 'Произошла ошибка при создании платежной ссылки. Пожалуйста, попробуйте позже.';
            
            // Более детальная информация в режиме отладки
            if (config('app.debug')) {
                $errorMessage .= ' Детали: ' . $e->getMessage();
            }

            return response()->json([
                'success' => false,
                'message' => $errorMessage,
                'error' => config('app.debug') ? [
                    'message' => $e->getMessage(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                    'trace' => explode("\n", $e->getTraceAsString())
                ] : null
            ], 500);
        }
    }

    /**
     * Диагностика подключения к MSolution API
     * Используйте этот эндпоинт для проверки настроек и доступности сервера
     */
    public function diagnoseMsol()
    {
        try {
            $msol = new MSolutionService();
            $diagnostics = $msol->diagnose();

            return response()->json([
                'success' => true,
                'diagnostics' => $diagnostics,
                'recommendations' => $this->getRecommendations($diagnostics)
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'trace' => config('app.debug') ? $e->getTraceAsString() : null
            ], 500);
        }
    }

    /**
     * Получить рекомендации на основе диагностики
     */
    private function getRecommendations(array $diagnostics): array
    {
        $recommendations = [];

        if (empty($diagnostics['base_url'])) {
            $recommendations[] = 'Установите переменную окружения MSOL_BASE_URL в .env файле';
        }

        if (!$diagnostics['username_set']) {
            $recommendations[] = 'Установите переменную окружения MSOL_USERNAME в .env файле';
        }

        if (!$diagnostics['password_set']) {
            $recommendations[] = 'Установите переменную окружения MSOL_PASSWORD в .env файле';
        }

        if (isset($diagnostics['dns_resolution']) && !$diagnostics['dns_resolution']['resolved']) {
            $recommendations[] = 'Проблема с DNS разрешением. Проверьте интернет-соединение и доступность сервера MSolution';
        }

        if (isset($diagnostics['connection_test']) && !$diagnostics['connection_test']['reachable']) {
            $recommendations[] = 'Сервер MSolution недоступен. Проверьте:';
            $recommendations[] = '  - Доступность сервера payment.msolution.az';
            $recommendations[] = '  - Настройки файрвола/прокси';
            $recommendations[] = '  - Работает ли сервер MSolution';
            
            if ($diagnostics['app_env'] === 'local') {
                $recommendations[] = '  - Попробуйте установить MSOL_VERIFY_SSL=false для локальной разработки';
            }
        }

        if (isset($diagnostics['ssl_certificate']) && isset($diagnostics['ssl_certificate']['expired']) && $diagnostics['ssl_certificate']['expired']) {
            $recommendations[] = 'SSL сертификат сервера MSolution истек. Свяжитесь с поддержкой MSolution';
        }

        if (empty($recommendations)) {
            $recommendations[] = 'Все проверки пройдены успешно. Если проблема сохраняется, проверьте логи приложения.';
        }

        return $recommendations;
    }

    public function requestEpoint(Request $request)
    {
        $public_key = env('EPOINT_PUBLIC_KEY');
        $private_key = env('EPOINT_PRIVATE_KEY');

        $order_id = rand(
            100000000000,
            999999999999
        );

        $data = [
            'public_key' => $public_key,
            'amount' => $request->amount,
            // 'amount' => 0.01,
            'currency' => 'AZN',
            'language' => 'az',
            'order_id' => rand(1, 999999999999),
            'description' => 'Order payment'
        ];

        $payload = base64_encode(json_encode($data));
        $signature = base64_encode(sha1($private_key.$payload.$private_key, 1));

        $req = Http::post('https://epoint.az/api/1/request', [
            'data' => $payload,
            'signature' => $signature
        ]);


        return response()->json([
            'success' => true,
            'order_id' => $order_id,
            'data' => [
                'type' => 'card',
                'status' => $req->json()['status'],
                'payment_url' => $req->json()['redirect_url'],
                'transaction' => $req->json()['transaction']
            ]
        ]);
    }

    public function requestWallet(Request $request)
    {
        $public_key = env('EPOINT_PUBLIC_KEY');
        $private_key = env('EPOINT_PRIVATE_KEY');

        $order_id = rand(
            100000000000, 
            999999999999
        );

        $data = [
            'public_key' => $public_key,
            'amount' => $request->amount,
            'order_id' => (string) $order_id,
            'description' => 'Wallet payment'
        ];

        $payload = base64_encode(json_encode($data));
        $signature = base64_encode(sha1($private_key.$payload.$private_key, 1));

        $req = Http::post('https://epoint.az/api/1/token/widget', [
            'data' => $payload,
            'signature' => $signature
        ]);

        return response()->json([
            'success' => true,
            'order_id' => $order_id,
            'data' => [
                'type' => 'wallet',
                'status' => $req->json()['status'],
                'payment_url' => $req->json()['widget_url'],
                'transaction' => null
            ]
        ]);
    }
}
