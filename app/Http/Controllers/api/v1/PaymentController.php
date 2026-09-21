<?php
namespace App\Http\Controllers\api\v1;

use App\Enums\PaymentDriverEnum;
use App\Enums\PaymentStatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Payment\ShowPaymentRequest;
use App\Http\Requests\Payment\VerifyWithoutPaymentRequest;
use App\Services\BasketService;
use App\Services\OrderService;
use App\Services\PaymentService;
use App\Services\ProductService;
use App\Services\UserProductService;
use App\Traits\UserHasSubscription;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Shetabit\Multipay\Exceptions\InvalidPaymentException;
use Shetabit\Multipay\Invoice;
use Shetabit\Payment\Facade\Payment;
use App\Services\DigipayService;

class PaymentController extends Controller
{
    use UserHasSubscription;

    protected $orderService;
    protected $paymentService;
    protected $userProductService;
    protected $productService;
    protected $digipayService;
    protected $client;

    public function __construct(OrderService $orderService, PaymentService $paymentService, UserProductService $userService, ProductService $productService, DigipayService $digipayService)
    {
        $this->orderService = $orderService;
        $this->paymentService = $paymentService;
        $this->userProductService = $userService;
        $this->productService = $productService;
        $this->digipayService = $digipayService;


        // اضافه کردن Guzzle Client برای دیجی‌پی
        $this->client = new Client([
            'base_uri' => env('DIGIPAY_BASE_URL', 'https://api.mydigipay.com/digipay/api'),
            'timeout' => 60.0, // افزایش به 60 ثانیه
            'connect_timeout' => 10.0,
        ]);
    }

    private function getAccessToken()
    {
        try {
            $clientId=config('payment.drivers.digipay.client_id');
            $clientSecret = config('payment.drivers.digipay.client_secret');
            $username = config('payment.drivers.digipay.username');
            $password = config('payment.drivers.digipay.password');

            if (!$clientId || !$clientSecret || !$username || !$password) {
                \Log::error('Missing environment variables', [
                    'DIGIPAY_CLIENT_ID' => $clientId,
                    'DIGIPAY_CLIENT_SECRET' => $clientSecret,
                    'DIGIPAY_USERNAME' => $username,
                    'DIGIPAY_PASSWORD' => $password,
                ]);
                throw new \Exception('یکی از متغیرهای DIGIPAY_CLIENT_ID، DIGIPAY_CLIENT_SECRET، DIGIPAY_USERNAME یا DIGIPAY_PASSWORD تعریف نشده');
            }

            $authString = $clientId . ':' . $clientSecret;
            $authHeader = 'Basic ' . base64_encode($authString);

            $payload = [
                'username' => $username,
                'password' => $password,
                'grant_type' => 'password',
            ];
            \Log::info('Token request payload: ' . json_encode($payload));
            \Log::info('Auth header: ' . $authHeader);

            $response = $this->client->post('api/oauth/token', [
                'headers' => [
                    'Authorization' => $authHeader,
                    'Content-Type' => 'application/x-www-form-urlencoded',
                ],
                'form_params' => $payload,
                'debug' => true,
            ]);
            $status = $response->getStatusCode();
            $body = $response->getBody()->getContents();
            \Log::info('Token response status: ' . $status);
            \Log::info('Token response body: ' . $body);

            $data = json_decode($body, true);

            if (isset($data['access_token'])) {
                \Log::info('Access token retrieved successfully');
                return $data['access_token'];
            } else {
                \Log::error('No access token in response: ' . json_encode($data));
                throw new \Exception('توکن دسترسی دریافت نشد: ' . ($data['message'] ?? 'Unknown error'));
            }
        } catch (\GuzzleHttp\Exception\ClientException $e) {
            $response = $e->getResponse();
            $body = $response ? $response->getBody()->getContents() : 'No response body';
            \Log::error('Digipay token error: ' . $e->getMessage() . ' | Response: ' . $body);
            throw new \Exception('خطا در دریافت توکن دیجی‌پی: ' . $e->getMessage() . ' | Response: ' . $body);
        } catch (\Exception $e) {
            \Log::error('Digipay token error: ' . $e->getMessage());
            throw new \Exception('خطا در دریافت توکن دیجی‌پی: ' . $e->getMessage());
        }
    }

    public function createDigipayPayment(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'cell_number' => 'required|string|regex:/^09[0-9]{9}$/',
        ]);

        $order = $this->orderService->show($request->input('order_id'));
        $user = $order->user;

        if (!$user) {
            Log::error('User not found for order_id: ' . $request->order_id);
            throw new \Exception('کاربر مرتبط با سفارش یافت نشد', 404);
        }

        $cell_number = $request->cell_number;
//        $providerId = uniqid('digipay_', true);
//
//        $input = [
//            'order_id' => $request->order_id,
//            'full_price' => $order->full_price_after_discount,
//            'driver' => 'digipay',
//            'status' => PaymentStatusEnum::PENDING()->value,
//            'uuid' => $providerId,
//            'user_id' => $user->id,
//            'detail' => "پرداخت سفارش {$request->order_id} با دیجی‌پی",
//            'transactionId' => $providerId,
//            'refrenceId' => null,
//        ];

        //$payment = $this->paymentService->create($input);
        $payment = $this->paymentService->show($request->payment_id);

        try {
            $data = $this->digipayService->createTicket(
                $cell_number,
                (int)($order->full_price_after_discount * 10),
                $payment->uuid
            );
;
            if (isset($data['result']['status']) && (int)$data['result']['status'] === 0) {
                $ticket = $data['ticket'] ?? null;
                $redirectUrl = $data['redirectUrl'] ?? $data['payment_url'] ?? null;

                if ($ticket) {
                    $payment->update(['ticket' => $ticket]);
                }
                if ($redirectUrl) {
                    return redirect()->away($redirectUrl);
                }

                throw new \Exception('آدرس پرداخت از دیجی‌پی برگشت داده نشد.');
            } else {
                $message = $data['result']['message'] ?? ($data['message'] ?? 'Unknown error from Digipay');
                Log::error('Digipay API failed: ' . $message);
                throw new \Exception('خطا در ایجاد تیکت: ' . $message);
            }
        } catch (\Exception $e) {
            Log::error('Digipay ticket error: ' . $e->getMessage(), ['exception' => $e]);
            return redirect()->to(env('DIGIPAY_FRONT_URL', 'https://pnashr.pub') . '/payment/failed');
        }
    }

    public function payWithDigipay(Request $request)
    {
        $amount = 11000; // مبلغ تستی
        $cellNumber = "09120000000";
        $providerId = uniqid();
        $callbackUrl = route('payment.digipay.callback');

        // درخواست به سرویس Digipay
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->getAccessToken(),
            'Agent' => 'WEB',
            'Digipay-Version' => '2022-02-02',
            'Content-Type' => 'application/json',
        ])->post(config('payment.digipay.base_url').'tickets/business?type=11', [
            'amount' => $amount,
            'cellNumber' => $cellNumber,
            'providerId' => $providerId,
            'callbackUrl' => $callbackUrl,
        ]);

        $data = $response->json();
        if (isset($data['payment_url'])) {
            // اینجا ریدایرکت به درگاه Digipay
            return redirect()->away($data['payment_url']);
        }

        return back()->withErrors('خطا در اتصال به درگاه دیجی‌پی');
    }


    public function verifyDigipayPayment(Request $request)
    {
        $request->validate([
            'trackingCode' => 'required|string',
            'providerId' => 'required|string',
            'result' => 'required|in:SUCCESS,FAILURE,CANCEL',
        ]);

        $payment = \App\Models\Payment::where('uuid', $request->providerId)->first();

        if (!$payment || $payment->driver !== 'digipay') {
            return response()->json(['error' => 'پرداخت یافت نشد یا درگاه اشتباه است'], 404);
        }

        if ($payment->status === 'payed') {
            return redirect()->to(env('DIGIPAY_FRONT_URL', 'https://pnashr.pub') . '/payment/success?ref=' . $payment->referenceId);
        }
        if (in_array($request->result, ['FAILURE', 'CANCEL'], true)) {
            \App\Models\Payment::whereKey($payment->id)->where('status', 'pending')->update(['status' => PaymentStatusEnum::CANCELED()->value]);
            return redirect()->to(env('DIGIPAY_FRONT_URL', 'https://pnashr.pub') . '/payment/failed');
        }

        try {
            $data = $this->digipayService->verifyPayment($request->trackingCode, $request->providerId);

            if (isset($data['result']['status']) && (int)$data['result']['status'] === 0) {
                $inputs = [
                    'status' => PaymentStatusEnum::PAYED()->value,
                    'referenceId' => $request->trackingCode,
                    'transactionId' => $request->trackingCode,
                ];

                $this->finalizeVerifiedPayment($payment, $inputs);

                return redirect()->to(env('DIGIPAY_FRONT_URL', 'https://pnashr.pub') . '/payment/success?ref=' . $request->trackingCode);
            } else {
                \App\Models\Payment::whereKey($payment->id)->where('status', 'pending')->update(['status' => PaymentStatusEnum::CANCELED()->value]);
                return redirect()->to(env('DIGIPAY_FRONT_URL', 'https://pnashr.pub') . '/payment/failed');
            }
        } catch (\Exception $e) {
            Log::error('Digipay verify error: ' . $e->getMessage());
            \App\Models\Payment::whereKey($payment->id)->where('status', 'pending')->update(['status' => PaymentStatusEnum::CANCELED()->value]);
            return redirect()->to(env('DIGIPAY_FRONT_URL', 'https://pnashr.pub') . '/payment/failed');
        }
    }


    public function index(Request $request)
    {
        return success('لیست خریدهای شما با موفقیت نمایش داده شد.', $this->paymentService->read($request->user()->id));
    }

    public function show(ShowPaymentRequest $request)
    {
        return success('خرید شما با موفقیت نمایش داده شد.', $this->paymentService->show($request->input('payment_id')));
    }


    public function create(Request $request)
    {
//        $order = $this->orderService->show($request->input('order_id'));
//        return view('chooseDriver', compact('order'));
        $order = $this->orderService->show($request->input('order_id'));
        $drivers = $this->paymentService->types(); // لیست درگاه‌های فعال از Enum

        $fakeUrl = null;
        if (config('payment.fake_enabled')) {
            abort_unless($order && (int) $order->user_id === (int) $request->user()->id, 404);
            $fakeUrl = \Illuminate\Support\Facades\URL::temporarySignedRoute('pay', now()->addMinutes(30), [
                'driver' => 'fake', 'order_id' => $order->id, 'user' => $order->user_id,
            ]);
        }
        return view('chooseDriver', compact('order', 'drivers', 'fakeUrl'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @param Request $request
     * @return mixed
     * @throws /Exception
     */
//    public function pay(Request $request): mixed
//    {
//        $RedirectURL = "https://pnashr.pub/gateway/api/v1/users/payment/verify";
//        $order = $this->orderService->show($request->input('order_id'));
//        $input["full_price"] = $order->full_price_after_discount;
//        $input["order_id"] = $request->input('order_id');
//        $input["driver"] = 'parsian';
//        $input["detail"] = "پرداخت محصولات با درگاه اینترنتی" . ' ' . 'parsian' . ' ' . "به مبلغ" . ' ' . $input["full_price"] . " " . "با موفقیت پرداخت شد.";
//        $amount = $input["full_price"];
//        $invoice = new Invoice;
//        $invoice->amount($amount);
//        $invoice->via($input["driver"]);
//        $input["uuid"] = $invoice->getUuid();
//        return Payment::via($input["driver"])->callbackUrl($RedirectURL)->purchase($invoice, function ($driver, $transactionId) use ($input) {
//            $input["transactionId"] = $transactionId;
//            $this->paymentService->create($input);
//        })->pay()->render();
//    }

    public function pay(Request $request): mixed
    {
        if ($request->query('driver') === 'fake') {
            abort_unless(config('payment.fake_enabled'), 404);
            abort_unless($request->hasValidSignature(), 403);
            $entryUrl = \Illuminate\Support\Facades\URL::temporarySignedRoute(
                'payment.fake.entry', now()->addMinutes(30), [
                    'order' => $request->query('order_id'), 'user' => $request->query('user'),
                ]
            );
            return redirect()->away($entryUrl);
        }

        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'driver' => 'required|in:parsian,digipay',
        ]);

        $RedirectURL = $request->driver === 'digipay'
            ? config('payment.drivers.digipay.callback_url')
            : 'https://pnashr.pub/gateway/api/v1/users/payment/verify';

        $order = $this->orderService->show($request->input('order_id'));
        $user = $order->user;

        if (!$user) {
            \Log::error('User not found for order_id: ' . $request->order_id);
            throw new \Exception('کاربر مرتبط با سفارش یافت نشد', 404);
        }

        if ($request->driver === 'digipay' && !$user->phone) {
            \Log::error('Phone number not found for user_id: ' . $user->id);
            throw new \Exception('شماره موبایل برای پرداخت با دیجی‌پی لازم است', 422);
        }

        $input = [
            'full_price' => $order->full_price_after_discount,
            'order_id' => $request->order_id,
            'driver' => $request->driver,
            'user_id' => $user->id,
            'detail' => "پرداخت محصولات با درگاه {$request->driver} به مبلغ {$order->full_price_after_discount}",
            'transactionId' => $request->driver === 'digipay' ? uniqid('digipay_', true) : null,
        ];

        \Log::info('Pay input: ' . json_encode($input));

        if ($request->driver === 'digipay') {
            $input['uuid'] = uniqid('digipay_', true);
            $input['status'] = \App\Enums\PaymentStatusEnum::PENDING()->value;
            $payment = $this->paymentService->create($input);
            \Log::info('Calling createDigipayPayment for order_id: ' . $request->order_id);
            $request->merge(['cell_number' => $user->phone,'payment_id' => $payment->id]); // اضافه کردن cell_number به درخواست
            //dd($request->all());
            return $this->createDigipayPayment($request); // صدا زدن مستقیم
        }

        $amount = $input['full_price'];
        $invoice = new Invoice;
        $invoice->amount($amount);
        $invoice->via($input['driver']);
        $input['uuid'] = $invoice->getUuid();

        return Payment::via($input['driver'])
            ->callbackUrl($RedirectURL)
            ->purchase($invoice, function ($driver, $transactionId) use ($input) {
                $input['transactionId'] = $transactionId;
                \Log::info('Parsian input: ' . json_encode($input));
                $this->paymentService->create($input);
            })->pay()->render();
    }



    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     * @return mixed
     * @throws GuzzleException
     */
    public function verify(Request $request): mixed
    {
//        if ($request->creditProvider === "DIGIPAY") {
//            //dd($request->all());
//            try {
//                // پیدا کردن پرداخت توی دیتابیس خودت
//                $payment = $this->paymentService->showByTransactionId($request);
//                if (!$payment) {
//                    return response()->json(['message' => 'پرداخت یافت نشد'], 404);
//                }
//
//
//
//                $response = Http::withHeaders([
//                    'Authorization' => 'Bearer ' . cache::get('digipay_token'),
//                    'Content-Type'  => 'application/json; charset=UTF-8',
//                ])->post("https://api.mydigipay.com/digipay/api/purchases/verify?type=".$request->type, [
//                    'trackingCode' => $request->trackingCode,
//                    'providerId'   => $request->providerId,
//                ]);
//
//                //dd($request->trackingCode,$response->successful(),$data);
//                $data = $response->json();
//                if ($response->successful() && isset($data['result']) && $data['result'] === 'SUCCESS') {
//                    // آپدیت وضعیت پرداخت توی دیتابیس
//                    $inputs = [
//                        'referenceId' => $data['trackingCode'] ?? null,
//                        'status'      => PaymentStatusEnum::PAYED()->value,
//                        'full_price'  => $request->amount,
//                    ];
//                    $updatePayment = $this->paymentService->updatePaymentWithRelation($payment, $inputs);
//
//                    return view('success', compact('updatePayment'));
//                } else {
//                    return response()->json([
//                        'message' => 'پرداخت Digipay ناموفق بود',
//                        'response' => $data,
//                    ], 422);
//                }
//            } catch (\Exception $e) {
//                return response()->json([
//                    'message' => 'خطا در ارتباط با Digipay',
//                    'error'   => $e->getMessage(),
//                ], 500);
//            }
//        }

        //dd($request->all());
        if($request->result === "FAILURE" || $request->result === "CANCEL"){
            return "پرداخت توسط کاربر لغو شد";
        }

        if ($request->creditProvider === "DIGIPAY") {
            try {
                // 🔹 پیدا کردن پرداخت از دیتابیس خودت
                $payment = $this->paymentService->showByTransactionId($request);
                if (!$payment) {
                    return response()->json(['message' => 'پرداخت یافت نشد'], 404);
                }

                abort_unless($payment->driver === 'digipay', 404);
                if ($payment->status === 'payed') return view('success', ['updatePayment' => $payment]);
                $transaction_id = $payment->transactionId;
                $paymentId = $payment->id;
                $userId = $payment->order->user_id;
                $amount = $payment->order->full_price_after_discount * 10; // مبلغ نهایی از دیتابیس
                $vipCustomer = 0;
                // 🔹 ارسال درخواست وریفای به Digipay
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . Cache::get('digipay_token'),
                    'Content-Type'  => 'application/json; charset=UTF-8',
                ])->post("https://api.mydigipay.com/digipay/api/purchases/verify?type=" . $request->type, [
                    'trackingCode' => $request->trackingCode,
                    'providerId'   => $request->providerId,
                ]);

                $data = $response->json();

                // 🔹 بررسی نتیجه وریفای
                if ($response->successful() && isset($data['result']['title']) && $data['result']['title'] === 'SUCCESS') {

                    $inputs = [
                        'referenceId' => $data['trackingCode'] ?? null,
                        'status'      => PaymentStatusEnum::PAYED()->value,
                        'full_price'  => $amount,
                    ];

                    $updatePayment = $this->finalizeVerifiedPayment($payment, $inputs);
                    $productIds = $this->paymentService->getProductIdOfPayment($paymentId);
                    $productsList = $this->productService->getProductsByList($productIds);

                    $this->deliverOrder($request->trackingCode, $payment->order->id, $productsList, now(),$request->type);

                    return view('success', compact('updatePayment'));

                }
                else {
                    return response()->json([
                        'message'  => 'پرداخت Digipay ناموفق بود',
                        'response' => $data,
                    ], 422);
                }
            } catch (\Exception $e) {
                return response()->json([
                    'message' => 'خطا در ارتباط با Digipay',
                    'error'   => $e->getMessage(),
                ], 500);
            }
        }



        else{
            //dd($request->all());
            $payment = $this->paymentService->showByTransactionId($request);
            abort_unless($payment && $payment->driver !== 'fake', 404);
            if ($payment->status === 'payed') return view('success', ['updatePayment' => $payment]);
            $transaction_id = $payment->transactionId;
            $paymentId = $payment->id;
            $userId = $payment->order->user_id;
            $amount = $payment->order->full_price_after_discount * 10;
            $vipCustomer = 0;
            try {
                $receipt = Payment::via($payment->driver)->amount($amount)->transactionId($transaction_id)->verify();
                $inputs["referenceId"] = $receipt->getReferenceId();
                $inputs["status"] = PaymentStatusEnum::PAYED()->value;
                $inputs["full_price"] = $amount;
                $updatePayment = $this->finalizeVerifiedPayment($payment, $inputs);
                return view('success', compact('updatePayment'));
            } catch (InvalidPaymentException $exception) {
                return $exception->getMessage();
            }
        }

    }


    /**
     * @param
     * @return boolean برای نمایش موفقیت آمیز بودن درخواست تحویل
     */
    protected function deliverOrder($trackingCode, $invoiceNumber, $productsList, $deliveryDate,$paymentType){
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . Cache::get('digipay_token'),
                'Content-Type'  => 'application/json; charset=UTF-8',
            ])->post("https://api.mydigipay.com/digipay/api/purchases/deliver?type=".$paymentType, [
                'deliveryDate'  => $deliveryDate,
                'invoiceNumber' => (string) $invoiceNumber,
                'trackingCode'  => (string) $trackingCode,
                'products'      => $productsList,
            ]);

            // اگر خواستی وضعیت رو لاگ بگیری:
            // Log::info('Digipay deliver response', ['data' => $response->json()]);
        } catch (\Exception $e) {
            // Log::error('DeliverOrder failed', ['error' => $e->getMessage()]);
        }
    }



    /**
     * @param $subscriptionId
     * @param $userId
     * @return mixed
     */
    public function finalizeVerifiedPayment($payment, array $inputs)
    {
        return \Illuminate\Support\Facades\DB::transaction(function () use ($payment, $inputs) {
            $order = \App\Models\Order::lockForUpdate()->findOrFail($payment->order_id);
            $payment = \App\Models\Payment::lockForUpdate()->findOrFail($payment->id);
            if ($payment->status === 'payed') return $payment;
            abort_unless($order->status === 'progress', 409);
            abort_if(\App\Models\Payment::where('order_id', $order->id)->where('status', 'payed')->exists(), 409);
            // Serialize entitlement changes for separate orders belonging to the same user.
            \App\Models\User::lockForUpdate()->findOrFail($order->user_id);
            $paymentId = $payment->id;
            $userId = $payment->order->user_id;
            $vipCustomer = 0;
            $subscriptionId = $this->paymentService->getSubscriptionId($paymentId);
            if ($subscriptionId != null) {
                $productIds = $this->subscriptionVerifyPayment($subscriptionId, $userId);
                $vipCustomer = 1;
            } else {
                $productIds = $this->basketVerifyPayment($paymentId, $userId);
            }
            $this->userProductService->syncUserProduct($userId, $productIds, $vipCustomer);
            $updatePayment = $this->paymentService->updatePaymentWithRelation($payment, $inputs);
            $this->orderService->updateCreditCodeFlag($payment->order->id, $userId);
            return $updatePayment;
        });
    }

    protected function subscriptionVerifyPayment($subscriptionId, $userId): mixed
    {
        $productIds = $this->productService->getVipProductIds();
        $this->storeSubscriptionDuration($subscriptionId, $userId);
        return $productIds;
    }

    /**
     * @param $paymentId
     * @param $userId
     * @return mixed
     * @throws GuzzleException
     */
    protected function basketVerifyPayment($paymentId, $userId): mixed
    {
        $windowsPlayerProductIds = $this->paymentService->getWindowsPlayerProductIdOfPayment($paymentId);
        $productIds = $this->paymentService->getProductIdOfPayment($paymentId);
        $license = $this->getWindowsPlayerLicense($userId, $windowsPlayerProductIds);
        if ($license != null) {
            $this->userProductService->syncProductLicense($userId, $windowsPlayerProductIds, $license);
        }
        return $productIds;
    }

    /**
     * @param $userId
     * @param $productIds
     * @return mixed
     * @throws GuzzleException
     */
    protected function getWindowsPlayerLicense($userId, $productIds): mixed
    {
        $userInfo = $this->userProductService->getUserInfo($userId);
        $course = $this->productService->getWindowsPlayerCourse($productIds);
        $input = array();
        if (count($course) > 0) {
            foreach ($course as $item) {
                $input[$item] = '1-';
            }
            $client = new Client();
            $header = ['Accept' => 'application/json', 'Content-Type' => 'application/json', '$Level' => '-1', '$API' => 'Ybs/xm1iz5F5bXdEno7T6AWri3Nn'];
            $data = [
                'course' => $course,
                'name' => $userInfo->name,
                'data' => [
                    'limit' => [
                        $input
                    ]
                ],
                'watermark' => [
                    'texts' => [
                        [
                            'text' => $userInfo->phone
                        ],
                    ]
                ],
                'device' => [
                    'all' => 1,
                    'p1' => 1,
                    'p2' => 1,
                    'p3' => 0,
                    'p4' => 0,
                    'p5' => 0
                ]
            ];

            $response = $client->request('POST', 'https://panel.spotplayer.ir/license/edit/', [
                'headers' => $header,
                'json' => $data
            ]);

            $response = $response->getBody()->getContents();
            $response = json_decode($response);
            return $response->key;
        } else {
            return null;
        }


    }


    /**
     * @param VerifyWithoutPaymentRequest $request
     * @return JsonResponse
     */
    public function verifyWithoutPayment(VerifyWithoutPaymentRequest $request): JsonResponse
    {
        $order = $this->orderService->show($request->input('order_id'));
        if ($order->full_price_after_discount == 0) {
            $transactionId = $this->makeTransactionId();
            $input["full_price"] = $order->full_price_after_discount;
            $input["order_id"] = $request->input('order_id');
            $input["transactionId"] = $transactionId;
            $input["driver"] = $request->input('driver');
            $input["detail"] = 'پرداخت برای اپلیکیشن نشرپ';
            $input["uuid"] = uniqid('pay', true);
            $inputs["status"] = PaymentStatusEnum::PAYED()->value;
            $inputs["referenceId"] = 0;
            $payment = $this->paymentService->create($input);
            $paymentId = $payment->id;
            $updatePayment = $this->paymentService->updatePaymentWithRelation($payment, $inputs);
            $productIds = $this->paymentService->getProductIdOfPayment($paymentId);
            $userId = $this->paymentService->getUserIdOfPayment($paymentId);
            $this->userProductService->syncUserProduct($userId, $productIds, 0);
            $this->orderService->updateCreditCodeFlag($request->input('order_id'), $userId);
            return success('Successfully Add Products', $payment);
        } else {
            return failed('مبلغ پرداخت شما برابر با 0 ریال نمی باشد به مسیر اشتباهی آمده اید.');
        }
    }

    /**
     * @return string
     */
    protected function makeTransactionId(): string
    {
        return generate_otp(12);
    }
/*
public function showDrivers()
{
    return success('درگاه پرداخت موقتاً غیرفعال است.', []);
}
*/


    public function showDrivers(Request $request)
    {
        $drivers = $this->paymentService->types();
        if (config('payment.fake_enabled') && $request->filled('order_id')) {
            $order = \App\Models\Order::where('user_id', $request->user()->id)->findOrFail($request->order_id);
            foreach ($drivers as &$driver) {
                if ($driver['driver'] === 'fake') {
                    $driver['payment_url'] = \Illuminate\Support\Facades\URL::temporarySignedRoute(
                        'pay', now()->addMinutes(30), ['driver' => 'fake', 'order_id' => $order->id, 'user' => $order->user_id]);
                }
            }
            unset($driver);
        }

        /*
        if(array_sum(auth()->user()->baskets->where('status','pending')->pluck('price')->toArray()) < 500000){
            array_pop($drivers);
        }
        */
        return success('درایور ها با موفقیت نمایش داده شده است.', $drivers);
    }

}
