@extends('payment.layout')
@section('content')
<h1>{{ $payment->status === 'pending' ? 'درگاه پرداخت آزمایشی' : 'پرداخت ناموفق' }}</h1>
<p>این پرداخت آزمایشی است و وجهی منتقل نمی‌شود.</p>
<dl><dt>شناسه پرداخت</dt><dd dir="ltr">{{ $payment->transactionId }}</dd><dt>مبلغ قابل پرداخت</dt><dd>{{ number_format($payment->full_price) }} ریال</dd><dt>درگاه</dt><dd>آزمایشی (fake)</dd></dl>
@if($payment->status === 'pending')
<form method="post" action="{{ route('payment.fake.success', ['reference' => $payment->uuid]) }}">@csrf<button type="submit">تست پرداخت موفق</button></form>
<form method="post" action="{{ route('payment.fake.fail', ['reference' => $payment->uuid]) }}">@csrf<button type="submit" class="fail">تست پرداخت ناموفق</button></form>
@else
<p>پرداخت لغو شد. سفارش پرداخت نشده است.</p><a class="return" href="{{ \App\Http\Controllers\api\v1\PaymentResultController::returnUrl('failure') }}">بازگشت به برنامه</a>
@endif
@endsection
