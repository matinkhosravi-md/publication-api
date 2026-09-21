<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>پرداخت شما موفقیت آمیز بود</title>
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
    <h1 style="color: #00dd68">
        پرداخت موفق
    </h1>

    <span>
        کاربر گرامی پرداخت شما با موفقیت انجام شده است.
    </span>

    <div class="w-100"
         style="background-image: linear-gradient(to bottom,#e8f1f9,#edf5fc) ;border-radius: 8px;box-shadow: 8px 3px #cbd7e5;margin-top: 16px;width: 25%;">
        <div class="d-flex flex-row">
            <div class="d-flex p-4">
                <p style="color: #486f8d;font-weight: bolder">
                    قیمت نهایی
                </p>
            </div>
            <div class="d-flex p-4" style="margin-right:auto">
                <p style="color: #7e98ab;font-size: 14px">
                    {{number_format($updatePayment->full_price)}} ریال
                </p>
            </div>
        </div>
        <div class="d-flex flex-row">
            <div class="d-flex p-4">
                <p style="color: #486f8d;font-weight: bolder">
                    شماره تراکنش
                </p>
            </div>
            <div class="d-flex p-4" style="margin-right:auto">
                <p style="color: #7e98ab;font-size: 14px">
                    {{$updatePayment->transactionId}}
                </p>
            </div>
        </div>
        <div class="d-flex flex-row">
            <div class="d-flex p-4">
                <p style="color: #486f8d;font-weight: bolder">
                    نام درگاه
                </p>
            </div>
            <div class="d-flex p-4" style="margin-right:auto">
                <p style="color: #7e98ab;font-size: 14px">
                    {{$updatePayment->driver}}
                </p>
            </div>
        </div>
        <div class="d-flex flex-row">
            <div class="d-flex p-4">
                <p style="color: #486f8d;font-weight: bolder">
                    شماره ارجاع
                </p>
            </div>
            <div class="d-flex p-4" style="margin-right:auto">
                <p style="color: #7e98ab;font-size: 14px">
                    {{$updatePayment->referenceId}}
                </p>
            </div>
        </div>
        <div class="d-flex flex-row">
            <div class="d-flex p-4">
                <p style="color: #486f8d;font-weight: bolder">
                    تاریخ
                </p>
            </div>
            <div class="d-flex p-4" style="margin-right:auto">
                <p style="color: #7e98ab;font-size: 14px">
                    {{$updatePayment->created_at}}
                </p>
            </div>
        </div>

    </div>
    <div class="d-flex flex-row justify-content-center mt-5 w-50 ">
        <button class="btn rounded w-50"
                style="background-color: #00dd68;border-color:#00dd68;box-shadow: 3px 1px 1px #b2b2b2"
                type="submit">
            <a
                    href="payment-pnashr://pnashr.pub/gateway/success" class="text-dark"
                    style="font-size: 22px;text-decoration: none">
                تایید
            </a>
        </button>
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
