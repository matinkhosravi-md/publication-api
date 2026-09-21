<?php

namespace App\Http\Controllers\api\v1;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

class FakePaymentController extends \App\Http\Controllers\Controller
{
    private function enabled(): void
    {
        abort_unless(config('payment.fake_enabled'), 404);
    }

    private function checkoutOrder(Request $request): Order
    {
        $this->enabled();
        abort_unless($request->hasValidSignature(), 403);
        $order = Order::where('user_id', $request->query('user'))->lockForUpdate()->findOrFail($request->route('order') ?? $request->query('order_id'));
        abort_unless($order->status === 'progress' && $order->full_price_after_discount > 0, 409);
        abort_if(Payment::where('order_id', $order->id)->where('status', 'payed')->exists(), 409);
        return $order;
    }

    public function entry(Request $request)
    {
        $order = $this->checkoutOrder($request);
        $startUrl = URL::temporarySignedRoute('payment.fake.start', now()->addMinutes(30), [
            'order' => $order->id, 'user' => $order->user_id,
        ]);
        return response()->view('payment.fake-entry', compact('order', 'startUrl'))->header('Cache-Control', 'no-store')->header('Referrer-Policy', 'no-referrer');
    }

    public function start(Request $request)
    {
        $payment = DB::transaction(function () use ($request) {
            $order = $this->checkoutOrder($request);
            // One attempt per order keeps the existing hasOne payment relation unambiguous.
            $payment = Payment::where('order_id', $order->id)->lockForUpdate()->first();
            if ($payment) {
                abort_unless($payment->driver === 'fake', 409);
                return $payment;
            }
            return Payment::create([
                'order_id' => $order->id, 'driver' => 'fake', 'status' => 'pending',
                'uuid' => Str::random(64), 'transactionId' => 'TEST-'.strtoupper(Str::random(16)),
                'full_price' => $order->full_price_after_discount * 10,
                'detail' => 'پرداخت آزمایشی — بدون انتقال وجه',
            ]);
        });
        return redirect()->route('payment.fake.show', ['reference' => $payment->uuid]);
    }

    private function payment(string $reference): Payment
    {
        $this->enabled();
        return Payment::where('driver', 'fake')->where('uuid', $reference)->firstOrFail();
    }

    public function show(string $reference)
    {
        $payment = $this->payment($reference);
        abort_unless($payment->order, 404);
        if ($payment->status !== 'pending') return PaymentResultController::redirectToResult($payment);
        $view = 'payment.fake';
        return response()->view($view, ['payment' => $payment, 'updatePayment' => $payment])
            ->header('Cache-Control', 'no-store')->header('Referrer-Policy', 'no-referrer');
    }

    public function success(string $reference)
    {
        return $this->resolve($reference, true);
    }

    public function fail(string $reference)
    {
        return $this->resolve($reference, false);
    }

    private function resolve(string $reference, bool $success)
    {
        $found = $this->payment($reference);
        DB::transaction(function () use ($found, $success) {
            // Always serialize by order before locking an attempt.
            $order = Order::lockForUpdate()->findOrFail($found->order_id);
            $payment = Payment::where('driver', 'fake')->lockForUpdate()->findOrFail($found->id);
            if ($payment->status !== 'pending') return;
            abort_unless($order->status === 'progress', 409);
            abort_if(Payment::where('order_id', $order->id)->where('status', 'payed')->exists(), 409);
            abort_unless((string) $payment->full_price === (string) ($order->full_price_after_discount * 10), 409);
            $baskets = $order->baskets()->orderBy('baskets.id')->lockForUpdate()->get();
            abort_if($baskets->contains(fn ($basket) => $basket->status !== 'pending'
                || (int) $basket->user_id !== (int) $order->user_id), 409);
            if (!$success) {
                $payment->update(['status' => 'canceled']);
                return;
            }
            app(PaymentController::class)->finalizeVerifiedPayment($payment, [
                'status' => 'payed', 'referenceId' => $payment->transactionId,
                'full_price' => $payment->full_price,
            ]);
        });
        return PaymentResultController::redirectToResult($found->fresh());
    }
}
