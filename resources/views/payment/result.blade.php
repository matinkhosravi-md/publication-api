@extends('payment.layout')
@section('content')
<h1>{{ $status === 'success' ? 'پرداخت موفق' : ($status === 'failure' ? 'پرداخت ناموفق یا لغو شده' : 'پرداخت هنوز تایید نشده است') }}</h1>
<p>برای بررسی وضعیت خرید و مشاهده محصولات خود به برنامه بازگردید.</p>
<a class="return" href="{{ $deepLink }}">بازگشت به برنامه</a>
<script>window.location.replace(@json($deepLink));</script>
@endsection
