<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>انتخاب درگاه پرداخت</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-F3w7mX95PdgyTmZZMECAngseQB83DfGTowi0iMjiWaeVhAn4FJkqJByhZMI3AhiU" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-/bQdsTh/da6pkI1MST/rWKFNjaCP5gBSY4sEBT38Q/9RBh9AH40zEOg7Hlq2THRZ"
            crossorigin="anonymous"></script>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        @font-face {
            font-family: IRANSANS;
            src: url('{{ public_path('fonts/iranSans/ttf/IRANSansWeb.ttf') }}');
        }

        * {
            font-family: IRANSANS;
        }
    </style>
</head>
<body>
<div class="d-flex flex-column justify-content-center w-100 p-5 align-items-center">
    <h3 style="color: #001627">
        جزییات پرداخت
    </h3>
    <div style="background-image: linear-gradient(to bottom,#e8f1f9,#edf5fc) ;border-radius: 8px;box-shadow: 8px 3px #cbd7e5;margin-top: 16px;width: 25%;">
        <div class="d-flex flex-row">
            <div class="d-flex flex-column p-4">
                <p style="color: #486f8d">
                    قیمت نهایی
                </p>
            </div>
            <div class="d-flex flex-column p-4 m-auto">
                <p style="color: #7e98ab;font-size: 14px">
                   {{$order->full_price_after_discount}} تومان
                </p>
            </div>
        </div>
        <div  class="d-flex flex-row">
            <div class="d-flex flex-column p-4">
                <p style="color: #486f8d">
                    شماره سفارش
                </p>
            </div>
            <div class="d-flex flex-column p-4 m-auto">
                <p style="color: #7e98ab;font-size: 14px">
                    {{$order->id}}
                </p>
            </div>
        </div>
        <div class="d-flex flex-row">
            <div class="d-flex flex-column p-4">
                <p style="color: #486f8d">
                    تاریخ
                </p>
            </div>
            <div class="d-flex flex-column p-4 m-auto">
                <p style="color: #7e98ab;font-size: 14px">
                    {{$order->created_at}}
                </p>
            </div>
        </div>

    </div>
    <div class="row container col-3">
        @if($fakeUrl ?? null)
            <a class="btn btn-outline-primary" href="{{ $fakeUrl }}">درگاه آزمایشی (fake)</a>
        @endif
        <form action="{{ route('pay') }}" method="post">
            @csrf
            <div class="container-fluid row p-5 col-md-12">
                @foreach ($drivers as $driver)
                    @continue($driver['driver'] === 'fake')
                    <label style="width: {{ 100 / count($drivers) }}%">
                        <input type="radio" name="driver" value="{{ strtolower($driver['driver']) }}" required>
                        <img style="width: 100%" src="{{ URL::asset($driver['icon']) }}">
                    </label>
                @endforeach
                <input type="hidden" name="order_id" value="{{ $order->id }}">
            </div>
            <div class="d-flex flex-row justify-content-center">
                <button class="btn btn-outline-success" type="submit" style="width: 50%">پرداخت</button>
            </div>
        </form>
    </div>

</div>

</body>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"
        integrity="sha384-W8fXfP3gkOKtndU4JGtKDvXbO53Wy8SZCQHczT5FMiiqmQfUpWbYdTil/SxwZgAN"
        crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.min.js"
        integrity="sha384-skAcpIdS7UcVUC05LJ9Dxay8AXcDYfBJqt1CJ85S/CFujBsIzCIv+l9liuYLaMQ/"
        crossorigin="anonymous"></script>
</html>
