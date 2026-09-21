<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

class PaymentResultController extends Controller
{
    public static function redirectToResult(Payment $payment)
    {
        return redirect(URL::temporarySignedRoute('payment.result', now()->addHours(24), ['payment' => $payment->id]));
    }

    public static function returnUrl(string $status, ?string $reference = null): string
    {
        $base = rtrim(config('payment.result_return_url'), '/');
        // Existing Pnashr clients identify success from the final path segment.
        if (str_starts_with($base, 'payment-pnashr://')) $base .= '/' . $status;
        return $base . (str_contains($base, '?') ? '&' : '?') . http_build_query([
            'status' => $status, 'reference' => $reference,
        ]);
    }

    private function state(Payment $payment): string
    {
        if ($payment->status === 'payed' && $payment->order && $payment->order->status === 'completed') return 'success';
        return $payment->status === 'canceled' ? 'failure' : 'pending';
    }

    public function show(Request $request, Payment $payment)
    {
        abort_unless($request->hasValidSignature(), 403);
        // Query parameters never determine payment state. This route cannot finalize anything.
        $status = $this->state($payment);
        $deepLink = self::returnUrl($status, $payment->uuid);
        return response()->view('payment.result', compact('status', 'deepLink'))
            ->header('Cache-Control', 'no-store')->header('Referrer-Policy', 'no-referrer');
    }

    public function failure()
    {
        return response()->view('payment.result', ['status' => 'failure', 'deepLink' => self::returnUrl('failure')])
            ->header('Cache-Control', 'no-store')->header('Referrer-Policy', 'no-referrer');
    }

    public function status(Request $request)
    {
        $request->validate(['reference' => 'required|string|max:255']);
        $payment = Payment::where('uuid', $request->reference)
            ->whereHas('order', fn ($order) => $order->where('user_id', $request->user()->id))->firstOrFail();
        return success('وضعیت پرداخت', ['status' => $this->state($payment), 'reference' => $payment->uuid]);
    }
}
