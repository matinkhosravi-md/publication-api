@extends('payment.layout')
@section('content')
<h1>درگاه پرداخت آزمایشی</h1><p>این پرداخت آزمایشی است و وجهی منتقل نمی‌شود.</p>
<dl><dt>مبلغ قابل پرداخت</dt><dd>{{ number_format($order->full_price_after_discount * 10) }} ریال</dd><dt>درگاه</dt><dd>آزمایشی (fake)</dd></dl>
<form method="post" action="{{ $startUrl }}">@csrf<button type="submit">شروع پرداخت آزمایشی</button></form>
@endsection
