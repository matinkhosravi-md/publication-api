<?php

require __DIR__ . '/bulk_import.php';

use App\Http\Controllers\api\v1\AddressController;
use App\Http\Controllers\api\v1\admin\AnswerController;
use App\Http\Controllers\api\v1\admin\CoworkerController;
//use App\Http\Controllers\api\v1\admin\ExamController;
use App\Http\Controllers\api\v1\admin\ImageController;
use App\Http\Controllers\api\v1\admin\NavbarController;
use App\Http\Controllers\api\v1\admin\NotificationController;
use App\Http\Controllers\api\v1\admin\QuestionController;
use App\Http\Controllers\api\v1\admin\SalesRepresentativeController;
use App\Http\Controllers\api\v1\admin\WebinarController;
use App\Http\Controllers\api\v1\admin\WebinarUserController;
use App\Http\Controllers\api\v1\UserExamController;
use App\Http\Controllers\api\v1\WebinarUserController as WebinarUser;
use App\Http\Controllers\api\v1\BookmarkController;
use App\Http\Controllers\api\v1\DeviceController;
use App\Http\Controllers\api\v1\MobileController;
use App\Http\Controllers\api\v1\BasketController;
use App\Http\Controllers\api\v1\FieldController as Field;
use App\Http\Controllers\api\v1\OrientationController as Orientation;
use App\Http\Controllers\api\v1\CommentController as Comment;
use App\Http\Controllers\api\v1\AuthController;
use App\Http\Controllers\api\v1\SubscriptionController as UserSubscriptionController;
use App\Http\Controllers\api\v1\admin\SubscriptionController;
use App\Http\Controllers\api\v1\UserController;
use App\Http\Controllers\api\v1\admin\UserController as User;
use App\Http\Controllers\api\v1\CreatorController as creator;
use App\Http\Controllers\api\v1\PublisherController as publisher;
use App\Http\Controllers\api\v1\PackageController;
use App\Http\Controllers\api\v1\admin\PackageController as Package;
use App\Http\Controllers\api\v1\BookController;
use App\Http\Controllers\api\v1\CourseController;
use App\Http\Controllers\api\v1\admin\CourseController as Course;
use App\Http\Controllers\api\v1\EpisodeController;
use App\Http\Controllers\api\v1\admin\EpisodeController as Episode;
use App\Http\Controllers\api\v1\SoundController;
use App\Http\Controllers\api\v1\VideoController;
use App\Http\Controllers\api\v1\OrderController;
use App\Http\Controllers\api\v1\admin\OrderController as AdminOrderController;
use App\Http\Controllers\api\v1\admin\BasketController as AdminBasketController;
use App\Http\Controllers\api\v1\TaxController as Tax;
use App\Http\Controllers\api\v1\TransferController as Transfer;
use App\Http\Controllers\api\v1\ProductController;
use App\Http\Controllers\api\v1\RecommendationController;
use App\Http\Controllers\api\v1\SearchController;
use App\Http\Controllers\api\v1\CategoryController;
use App\Http\Controllers\api\v1\UserProductController;
use App\Http\Controllers\api\v1\AnnotationController;
use App\Http\Controllers\api\v1\UserWatchLastPositionController;
use App\Http\Controllers\api\v1\CreditController as UserCreditCodeController;
use App\Http\Controllers\api\v1\admin\OrientationController;
use App\Http\Controllers\api\v1\admin\CreatorController;
use App\Http\Controllers\api\v1\admin\PublisherController;
use App\Http\Controllers\api\v1\admin\TagController;
use App\Http\Controllers\api\v1\admin\MobileController as Mobile;
use App\Http\Controllers\api\v1\admin\CommentController;
use App\Http\Controllers\api\v1\admin\FieldController;
use App\Http\Controllers\api\v1\admin\TaxController;
use App\Http\Controllers\api\v1\admin\TransferController;
use App\Http\Controllers\api\v1\admin\CreditController;
use App\Http\Controllers\api\v1\admin\BannerController;
use App\Http\Controllers\api\v1\admin\ProductController as Product;
use App\Http\Controllers\api\v1\RateController;
use App\Http\Controllers\api\v1\admin\BankController;
use App\Http\Controllers\api\v1\admin\FileController;
use App\Http\Controllers\api\v1\PaymentController;
use App\Http\Controllers\api\v1\CountryCodeController;
use App\Http\Controllers\api\v1\publisher\AuthController as Auth;
use App\Http\Controllers\api\v1\admin\AuthController as AuthAdmin;
use \App\Http\Controllers\api\v1\NavbarController as UserNavbarController;
use App\Http\Controllers\api\v1\admin\CategoryController as Category;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\api\v1\admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\api\v1\admin\WordpressController;
use App\Http\Controllers\api\v1\admin\SyncController;
use App\Http\Controllers\api\v1\admin\TicketingController;
use App\Http\Controllers\api\v1\TicketController;
use App\Http\Controllers\api\v1\admin\DepartmentController;
use App\Http\Controllers\api\v1\publisher\CheckoutController;
use App\Http\Controllers\api\v1\publisher\AccountController;
use \App\Http\Controllers\api\v1\CoworkerController as UserCoworkerController;
use \App\Http\Controllers\api\v1\SalesRepresentativeController as UserSalesRepresentativeController;
use App\Http\Controllers\api\v1\DepartmentController as UserDepartmentController;
use App\Http\Controllers\api\v1\admin\DashboardController;
use App\Http\Controllers\api\v1\publisher\AdvertisementController;
use App\Http\Controllers\api\v1\admin\AdvertisementController as Advertise;
use App\Http\Controllers\api\v1\admin\ScratchController;
use App\Http\Controllers\api\v1\ScratchController as Scratch;
use App\Http\Controllers\api\v1\StartupController;
use App\Http\Controllers\Api2\ProductActivationController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::get('v1/_whoami', function () {
    return response()->json([
        'whoami' => 'webserver-local-project',
        'time' => now()->toDateTimeString(),
        'path' => base_path(),
    ]);
});


Route::get('v1/activate-products', [ProductController::class, 'search']);
Route::prefix('v1/external')->group(function () {
    Route::get('products/search', [\App\Http\Controllers\api\v1\admin\ProductController::class, 'search']);
    Route::get('users/search', [\App\Http\Controllers\api\v1\admin\UserController::class, 'search']);
    Route::get('users/{id}/products', [\App\Http\Controllers\api\v1\admin\UserController::class, 'showProducts']);

    // Add to library: POST /api/v1/external/users/{user_id}/products/{product_id}/add
    Route::post('users/{user_id}/products/add/{product_id}', [UserProductController::class, 'addToLibrary']);

    // Remove from library: DELETE /api/v1/external/users/{user_id}/products/{product_id}/remove
    Route::delete('users/{user_id}/products/remove/{product_id}', [UserProductController::class, 'removeFromLibrary']);
});

Route::any('../v1/users/payment/digipay/verify', [PaymentController::class, 'verifyDigipayPayment']);

Route::prefix('v1')->namespace('App\Http\Controllers\api\v1')->group(function () {
    Route::post('/panel/login', [\App\Http\Controllers\api\v1\PanelAuthController::class, 'login']);
    Route::post('startup', [StartupController::class, 'index']);



    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/refresh', [AuthController::class, 'refresh']);
    Route::get('/file', [FileController::class, 'store']);
    Route::any('users/payment/verify', [PaymentController::class, 'verify']);
    Route::any('users/payment/pay', [PaymentController::class, 'pay'])->name('pay');
    Route::get('/getLicensePrice', [PackageController::class, 'getLicensePrice'])->name('getLicensePrice');
    Route::get('/test', [UserController::class, 'book']);
    Route::post('/sync', [SyncController::class, 'sync']);
    Route::prefix('countryCode')->group(function () {
        Route::get('index', [CountryCodeController::class, 'index']);
    });

    // شروع پرداخت دیجی‌پی
    Route::get('users/payment/digipay/start', [PaymentController::class, 'createDigipayPayment'])->name('digipay.start');

    // پرداخت با دیجی پی
    Route::post('/payment/digipay', [PaymentController::class, 'payWithDigipay'])->name('payment.digipay');

    // Callback دیجی‌پی
    Route::any('users/payment/digipay/verify', [PaymentController::class, 'verifyDigipayPayment'])->name('digipay.verify');

    // روت‌های محافظت‌شده برای کاربران
    Route::middleware(['auth:api', 'verifiedPhone'])->group(function () {
        Route::prefix('users/payment/digipay')->group(function () {
            // بررسی وضعیت پرداخت
            Route::get('status/{id}', [PaymentController::class, 'getDigipayPaymentStatus'])->name('digipay.status');
            // لیست پرداخت‌ها
            Route::get('index', [PaymentController::class, 'indexDigipayPayments'])->name('digipay.index');
            // جزئیات پرداخت
            Route::get('show/{id}', [PaymentController::class, 'showDigipayPayment'])->name('digipay.show');
        });
    });


});
Route::prefix('v1')->namespace('App\Http\Controllers\api\v1')->middleware(['auth:api'])->group(function () {
    Route::post('/checkForUpdate', [MobileController::class, 'checkForUpdate']);
    Route::get('/product/recommendations', [RecommendationController::class, 'index']);
    Route::prefix('users')->group(function () {
        Route::get('payment/result', [\App\Http\Controllers\api\v1\PaymentResultController::class, 'status']);
        Route::post('/verify', [AuthController::class, 'verify']);
        Route::get('/resend', [AuthController::class, 'resend']);
        Route::prefix('coworkers')->group(function () {
            Route::get('index', [UserCoworkerController::class, 'index']);
        });
        Route::prefix('subscription')->group(function () {
            Route::get('index', [UserSubscriptionController::class, 'index']);
            Route::get('activeSubscription', [UserController::class, 'activeSubscription']);
        });
/*
        Route::prefix('exam')->group(function () {
            Route::post('show', [App\Http\Controllers\api\v1\ExamController::class, 'show']);
        });

        Route::prefix('userExam')->group(function () {
            Route::post('show', [UserExamController::class, 'show']);
            Route::post('store', [UserExamController::class, 'store']);
        });
*/
        Route::prefix('sales-representative')->group(function () {
            Route::get('index', [UserSalesRepresentativeController::class, 'index']);
        });
        Route::prefix('navbar')->group(function () {
            Route::get('index', [UserNavbarController::class, 'index']);
            Route::get('children', [UserNavbarController::class, 'children']);
        });
        Route::middleware('verifiedPhone')->group(function () {
            Route::get('/logout', [AuthController::class, 'logout']);
            Route::get('/me', [UserController::class, 'user']);
            Route::post('/fcmToken', [UserController::class, 'fcmToken']);
            Route::post('/complete', [UserController::class, 'complete']);
            Route::post('/uploadAvatar', [UserController::class, 'uploadAvatar']);
            Route::post('/uploadAvatarBase64', [UserController::class, 'uploadAvatarBase64']);
            Route::middleware('has.profile')->group(function () {
                Route::post('/chooseOrientation', [UserController::class, 'chooseOrientation']);
                Route::post('/chooseField', [UserController::class, 'chooseField']);
                Route::post('/edit', [UserController::class, 'edit']);
                Route::post('/addToWatchlist', [UserController::class, 'addToWatchlist']);
                Route::prefix('address')->group(function () {
                    Route::post('/createAddress', [AddressController::class, 'createAddress'])->middleware(['addressAddLimit']);
                    Route::put('/updateAddress', [AddressController::class, 'updateAddress']);
                    Route::delete('/deleteAddress', [AddressController::class, 'deleteAddress']);
                    Route::get('/indexAddress', [AddressController::class, 'indexAddress']);
                    Route::get('/showAddress', [AddressController::class, 'showAddress']);
                });
                Route::prefix('field')->group(function () {
                    Route::get('/index', [Field::class, 'index']);
                    Route::get('/show', [Field::class, 'show']);
                });
                Route::prefix('orientation')->group(function () {
                    Route::get('/index', [Orientation::class, 'index']);
                });
                Route::prefix('department')->group(function () {
                    Route::get('/index', [UserDepartmentController::class, 'index']);
                });

                Route::prefix('comment')->group(function () {
                    Route::post('/store', [Comment::class, 'store'])->middleware('canComment');
                    Route::post('/show', [Comment::class, 'show']);
                    Route::get('/showSingleComment', [Comment::class, 'showSingleComment']);
                    Route::delete('/delete', [Comment::class, 'delete']);
                    Route::post('/roots', [Comment::class, 'roots']);
                    Route::get('/children', [Comment::class, 'children']);
                    Route::get('/parent', [Comment::class, 'parent']);
                    Route::get('/descendants', [Comment::class, 'descendants']);
                    Route::get('/ancestors', [Comment::class, 'ancestors']);
                });
                Route::prefix('bookmark')->group(function () {
                    Route::post('/store', [BookmarkController::class, 'store']);
                    Route::put('/update', [BookmarkController::class, 'update']);
                    Route::delete('/destroy', [BookmarkController::class, 'destroy']);
                    Route::get('/show', [BookmarkController::class, 'show']);
                    Route::get('/countBookmarkByType', [BookmarkController::class, 'countBookmarkByType']);
                });

                Route::prefix('basket')->group(function () {
                    Route::post('/store', [BasketController::class, 'store']);
                    Route::put('/update', [BasketController::class, 'update']);
                    Route::delete('/destroy', [BasketController::class, 'destroy']);
                    Route::get('/index', [BasketController::class, 'index']);
                    Route::get('/countBasketItemOfUser', [BasketController::class, 'countBasketItemOfUser']);
                });
                Route::prefix('creator')->group(function () {
                    Route::get('/index', [creator::class, 'index']);
                });
                Route::prefix('publisher')->group(function () {
                    Route::get('/index', [publisher::class, 'index']);
                    Route::post('/show', [publisher::class, 'show']);
                    Route::get('/showFieldOfPublisher', [publisher::class, 'showFieldOfPublisher']);

                });
                Route::prefix('package')->group(function () {
                    Route::get('/index', [PackageController::class, 'index']);
                    Route::get('/show', [PackageController::class, 'show']);
                });
                Route::prefix('course')->group(function () {
                    Route::get('/index', [CourseController::class, 'index']);
                    Route::get('/show', [CourseController::class, 'show']);
                });
                Route::prefix('episode')->group(function () {
                    Route::get('/index', [EpisodeController::class, 'index']);
                    Route::get('/show', [EpisodeController::class, 'show']);
                    Route::get('/showFilenameByEpisodeId', [EpisodeController::class, 'showFilenameByEpisodeId'])->middleware('userIsBuyingProduct');


                });
                Route::prefix('order')->group(function () {
                    Route::get('/index', [OrderController::class, 'index']);
                    Route::get('/show', [OrderController::class, 'show']);
                    Route::post('/store', [OrderController::class, 'store']);
                    Route::post('/update', [OrderController::class, 'update']);
                    Route::delete('/destroy', [OrderController::class, 'destroy']);
                    Route::get('/makeFileFromOrder', [OrderController::class, 'makeFileFromOrder']);

                });

                Route::prefix('ticket')->group(function () {
                    Route::get('/index', [TicketController::class, 'index']);
                    Route::post('/store', [TicketController::class, 'store']);
                    Route::get('/show', [TicketController::class, 'show']);
                    Route::get('/subjects', [TicketController::class, 'subjects']);
                    Route::put('/update', [TicketController::class, 'update']);
                });

                Route::prefix('tax')->group(function () {
                    Route::get('/index', [Tax::class, 'index']);
                });
                Route::prefix('transfer')->group(function () {
                    Route::get('/index', [Transfer::class, 'index']);
                });
                Route::prefix('product')->group(function () {
                    Route::get('/index', [ProductController::class, 'index']);
                    Route::get('/show', [ProductController::class, 'show']);
                    Route::get('/filterByCategory', [ProductController::class, 'filterByCategory']);
                    Route::get('/byType', [\App\Http\Controllers\api\v1\HomeProductTypeController::class, 'index']);
                    Route::get('/showTypeOfProducts', [ProductController::class, 'showTypeOfProducts']);
                    Route::get('/similarProduct', [ProductController::class, 'similarProduct']);
                    Route::get('/recommendations', [RecommendationController::class, 'index']);
                    Route::get('/recommendedProduct', [ProductController::class, 'recommendedProduct']);
                    Route::get('/showByPublisherId', [ProductController::class, 'showByPublisherId']);
                    Route::get('/showSampleOfProduct', [ProductController::class, 'showSampleOfProduct']);
                });
                Route::prefix('search')->group(function () {
                    Route::post('/searchKey', [SearchController::class, 'search']);
                    Route::get('/show', [SearchController::class, 'show']);
                    Route::get('/showTrend', [SearchController::class, 'showTrend']);
                    Route::post('/searchByTrend', [SearchController::class, 'searchByTrend']);

                });

                Route::prefix('setting')->group(function () {
                    Route::get('/showSetting', [MobileController::class, 'showSetting']);
                });
                Route::prefix('banner')->group(function () {
                    Route::get('/showBanner', [MobileController::class, 'showBanner']);
                });
                Route::prefix('category')->group(function () {
                    Route::get('/roots', [CategoryController::class, 'roots']);
                    Route::get('/showCategoryByField', [CategoryController::class, 'showCategoryByField']);
                    Route::get('{category}/children', [CategoryController::class, 'children']);
                    Route::get('{category}/parent', [CategoryController::class, 'parent']);
                    Route::get('{category}/descendants', [CategoryController::class, 'descendants']);
                    Route::get('{category}/ancestors', [CategoryController::class, 'ancestors']);
                });
                Route::prefix('library')->group(function () {
                    Route::get('/index', [UserProductController::class, 'index']);
                    Route::post('/store', [UserProductController::class, 'store']);
                });
                Route::prefix('creditCode')->group(function () {
                    Route::post('checkCode', [UserCreditCodeController::class, 'checkCreditCode']);
                });
                Route::prefix('rating')->group(function () {
                    Route::post('store', [RateController::class, 'store'])->middleware('canComment');
                    Route::put('update', [RateController::class, 'update'])->middleware('canComment');
                    Route::get('show', [RateController::class, 'show']);
                });
                Route::prefix('payment')->group(function () {
//                    Route::get('pay', [PaymentController::class, 'pay'])->name('pay');
                    Route::get('create', [PaymentController::class, 'create']);
                    Route::get('verifyWithoutPayment', [PaymentController::class, 'verifyWithoutPayment']);
                    Route::get('show', [PaymentController::class, 'show']);
                    Route::get('index', [PaymentController::class, 'index']);
                    Route::get('showDrivers', [PaymentController::class, 'showDrivers']);
//                    Route::get('verify', [PaymentController::class, 'verify']);
                });

                Route::prefix('stream')->group(function () {
                    Route::get('sound/show/{episodeId}/{file}', [SoundController::class, 'show']);
                    Route::get('video/show/{episodeId}/{type}/{file}', [VideoController::class, 'show']);
                    Route::get('book/show/{episodeId}/{file}', [BookController::class, 'show']);
                });
                Route::prefix('annotation')->group(function () {
                    Route::get('/show', [AnnotationController::class, 'show']);
                    Route::get('/index', [AnnotationController::class, 'index']);
                    Route::post('/store', [AnnotationController::class, 'store']);
                    Route::put('/update', [AnnotationController::class, 'update']);
                    Route::delete('/destroy', [AnnotationController::class, 'destroy']);
                });
                Route::prefix('userWatchLastPosition')->group(function () {
                    Route::get('/show', [UserWatchLastPositionController::class, 'show']);
                    Route::post('/store', [UserWatchLastPositionController::class, 'store']);
                });
                Route::prefix('device')->group(function () {
                    Route::get('/index', [DeviceController::class, 'index']);
                    Route::get('/show', [DeviceController::class, 'show']);
                    Route::delete('/destroy', [DeviceController::class, 'destroy'])->middleware('userDeleteDevice');
                });
                Route::prefix('scratch')->group(function () {
                    Route::post('/checkScratchAndActiveProduct', [Scratch::class, 'checkScratchAndActiveProduct']);
                });
                Route::prefix('webinar')->group(function () {
                    Route::post('/userHasWebinar', [WebinarUser::class, 'userHasWebinar']);
                });
            });
        });
    });


    Route::prefix('admin')->namespace('App\Http\Controllers\api\v1\admin')->middleware(['auth:api'])->group(function () {
        Route::middleware('admin')->group(function () {
            Route::get('product/{product}/preview', [\App\Http\Controllers\api\v1\admin\ProductPreviewController::class, 'show']);
            Route::get('product/{product}/preview/{episode}/sample/{file}', [\App\Http\Controllers\api\v1\admin\ProductPreviewController::class, 'sampleFile'])
                ->name('admin.product.preview.sample');
            Route::post('file/upload-temp', [\App\Http\Controllers\api\v1\admin\FileController::class, 'uploadTemp']);
        });
        Route::prefix('dashboard')->middleware(['publisher', 'addPublisherIdToRequest'])->group(function () {
            Route::get('index', [DashboardController::class, 'index']);
        });
        Route::prefix('field')->middleware('admin')->group(function () {
            Route::post('/store', [FieldController::class, 'store']);
            Route::get('/show', [FieldController::class, 'show']);
            Route::put('/update', [FieldController::class, 'update']);
            Route::delete('/destroy', [FieldController::class, 'destroy']);
            Route::post('/fieldOrientation', [FieldController::class, 'fieldOrientation']);
            Route::post('/fieldCategory', [FieldController::class, 'fieldCategory']);
        });



        Route::prefix('orientation')->middleware('admin')->group(function () {
            Route::post('/store', [OrientationController::class, 'store']);
            Route::get('/show', [OrientationController::class, 'show']);
            Route::put('/update', [OrientationController::class, 'update']);
            Route::delete('/destroy', [OrientationController::class, 'destroy']);
            Route::get('/index', [OrientationController::class, 'index']);
        });
        Route::prefix('scratch')->middleware('admin')->group(function () {
            Route::post('/store', [ScratchController::class, 'store']);
            Route::get('/show', [ScratchController::class, 'show']);
            Route::put('/update', [ScratchController::class, 'update']);
            Route::delete('/destroy', [ScratchController::class, 'destroy']);
            Route::get('/index', [ScratchController::class, 'index']);
        });
        Route::prefix('bank')->middleware('admin')->group(function () {
            Route::post('/store', [BankController::class, 'store']);
            Route::get('/show', [BankController::class, 'show']);
            Route::put('/update', [BankController::class, 'update']);
            Route::delete('/destroy', [BankController::class, 'destroy']);
        });
        Route::prefix('bank')->middleware('publisher')->group(function () {
            Route::get('/index', [BankController::class, 'index']);
        });
        Route::prefix('creator')->middleware('admin')->group(function () {
            Route::post('/store', [CreatorController::class, 'store']);
            Route::put('/update', [CreatorController::class, 'update']);
            Route::delete('/destroy', [CreatorController::class, 'destroy']);
            Route::get('/saleReport', [CreatorController::class, 'saleReport']);
        });
        Route::prefix('notification')->middleware('admin')->group(function () {
            Route::get('index', [NotificationController::class, 'index']);
            Route::post('store', [NotificationController::class, 'store']);
            Route::get('show', [NotificationController::class, 'show']);
            Route::delete('destroy', [NotificationController::class, 'destroy']);
        });
        Route::middleware(['creator'])->group(function () {
            Route::get('creator/show', [CreatorController::class, 'show']);
            Route::put('creator/update', [CreatorController::class, 'update']);
            Route::get('creator/saleReport', [CreatorController::class, 'saleReport']);
        });

        Route::prefix('publisher')->middleware(['admin'])->group(function () {
            Route::post('/store', [PublisherController::class, 'store']);
            Route::get('/show', [PublisherController::class, 'show']);
            Route::put('/update', [PublisherController::class, 'update']);
            Route::delete('/destroy', [PublisherController::class, 'destroy']);
//            Route::get('/index', [PublisherController::class, 'index']);
            Route::get('/makePublisherVip', [PublisherController::class, 'makePublisherVip']);
            Route::get('/disablePublisherVip', [PublisherController::class, 'disablePublisherVip']);
            Route::get('/saleReport', [PublisherController::class, 'saleReport']);

        });

        Route::middleware(['publisher'])->group(function () {
            Route::get('publisher/index', [PublisherController::class, 'index']);
            Route::get('publisher/show', [PublisherController::class, 'show']);
            Route::put('publisher/update', [PublisherController::class, 'update']);
            Route::get('publisher/saleReport', [PublisherController::class, 'saleReport']);
            Route::get('tag/index', [TagController::class, 'index']);
            Route::get('category/roots', [Category::class, 'roots']);
            Route::get('category/showCategoryByField', [Category::class, 'showCategoryByField']);
            Route::get('category/{category}/children', [Category::class, 'children']);
            Route::get('category/{category}/parent', [Category::class, 'parent']);
            Route::get('category/{category}/descendants', [Category::class, 'descendants']);
            Route::get('category/{category}/ancestors', [Category::class, 'ancestors']);
            Route::get('category/index', [Category::class, 'index']);
            Route::get('creator/index', [CreatorController::class, 'index']);
            Route::get('creator/show', [CreatorController::class, 'show']);
            Route::get('field/index', [FieldController::class, 'index']);
        });

        Route::prefix('account')->middleware('publisher')->group(function () {
            Route::post('/store', [AccountController::class, 'store']);
            Route::get('/show', [AccountController::class, 'show']);
            Route::get('/activeAccount', [AccountController::class, 'activeAccount']);
            Route::get('/index', [AccountController::class, 'index']);
            Route::put('/update', [AccountController::class, 'update']);
            Route::delete('/destroy', [AccountController::class, 'destroy']);
        });

        Route::prefix('checkout')->middleware('publisher')->group(function () {
            Route::get('/showReportOfSale', [CheckoutController::class, 'showReportOfSale']);
            Route::get('/index', [CheckoutController::class, 'index']);
        });

        Route::prefix('tag')->middleware('admin')->group(function () {
            Route::post('/store', [TagController::class, 'store']);
            Route::get('/show', [TagController::class, 'show']);
            Route::put('/update', [TagController::class, 'update']);
            Route::delete('/destroy', [TagController::class, 'destroy']);
        });

        Route::prefix('comment')->middleware('admin')->group(function () {
            Route::get('/show', [CommentController::class, 'show']);
            Route::post('/store', [CommentController::class, 'store']);
            Route::put('/update', [CommentController::class, 'update']);
            Route::delete('/destroy', [CommentController::class, 'destroy']);
            Route::get('/index', [CommentController::class, 'index']);
        });

        Route::prefix('setting')->middleware('admin')->group(function () {
            Route::get('/show', [Mobile::class, 'show']);
            Route::put('/update', [Mobile::class, 'update']);
            Route::delete('/destroy', [Mobile::class, 'destroy']);
            Route::get('/index', [Mobile::class, 'index']);
            Route::post('/store', [Mobile::class, 'store']);
        });

        Route::prefix('tax')->middleware('admin')->group(function () {
            Route::get('/show', [TaxController::class, 'show']);
            Route::put('/update', [TaxController::class, 'update']);
            Route::delete('/destroy', [TaxController::class, 'destroy']);
            Route::get('/index', [TaxController::class, 'index']);
            Route::post('/store', [TaxController::class, 'store']);
        });

        Route::prefix('transfer')->middleware('admin')->group(function () {
            Route::get('/show', [TransferController::class, 'show']);
            Route::put('/update', [TransferController::class, 'update']);
            Route::delete('/destroy', [TransferController::class, 'destroy']);
            Route::get('/index', [TransferController::class, 'index']);
            Route::post('/store', [TransferController::class, 'store']);
        });

        Route::prefix('credit')->middleware('admin')->group(function () {
            Route::get('/index', [CreditController::class, 'index']);
            Route::get('/show', [CreditController::class, 'show']);
            Route::post('/store', [CreditController::class, 'store']);
            Route::put('/update', [CreditController::class, 'update']);
        });

        Route::prefix('user')->middleware('admin')->group(function () {
            Route::get('/index', [User::class, 'index']);
            Route::get('/show', [User::class, 'show']);
            Route::post('/store', [User::class, 'store']);
            Route::post('/update', [User::class, 'update']);
            Route::delete('/destroy', [User::class, 'destroy']);
            Route::get('/disableUserSubscription', [User::class, 'disableUserSubscription']);
        });
        Route::prefix('category')->group(function () {
            Route::post('store', [Category::class, 'store']);
            Route::put('update', [Category::class, 'update']);
            Route::delete('destroy', [Category::class, 'destroy']);

        });
        Route::prefix('order')->middleware('admin')->group(function () {
            Route::get('/index', [AdminOrderController::class, 'index']);
            Route::get('/summary', [AdminOrderController::class, 'summary']);
            Route::get('/show', [AdminOrderController::class, 'show']);
            Route::put('/seen', [AdminOrderController::class, 'seen']);
            Route::get('/getAllOrders', [AdminOrderController::class, 'getAllOrders']);
            Route::get('/getBookOrderOfToday', [AdminOrderController::class, 'getBookOrderOfToday']);
            Route::get('/getOrderByProductType', [AdminBasketController::class, 'getOrderByProductType']);
        });

        Route::prefix('banner')->middleware('admin')->group(function () {
            Route::get('/index', [BannerController::class, 'index']);
            Route::post('/store', [BannerController::class, 'store']);
            Route::get('/show', [BannerController::class, 'show']);
            Route::post('/update', [BannerController::class, 'update']);
            Route::delete('/destroy', [BannerController::class, 'destroy']);
        });

        Route::prefix('product')->middleware(['publisher'])->group(function () {
            Route::get('/index', [Product::class, 'index']);
            Route::post('/store', [Product::class, 'store']);
            Route::get('/show', [Product::class, 'show']);
            Route::post('/update', [Product::class, 'update']);
            Route::delete('/destroy', [Product::class, 'destroy']);
            Route::put('/publishingStatus', [Product::class, 'publishingStatus']);
            Route::get('/getAll', [Product::class, 'getAll'])->middleware('addPublisherIdToRequest');
        });
        Route::prefix('image')->middleware(['publisher'])->group(function () {
            Route::get('/index', [ImageController::class, 'index']);
            Route::post('/syncImage', [ImageController::class, 'syncImage']);
            Route::post('/store', [ImageController::class, 'store']);
            Route::post('/storeBase64', [ImageController::class, 'storeBase64']);
            Route::get('/show', [ImageController::class, 'show']);
            Route::post('/update', [ImageController::class, 'update']);
            Route::delete('/destroy', [ImageController::class, 'destroy']);
        });
        Route::prefix('course')->middleware(['publisher'])->group(function () {
            Route::get('/index', [Course::class, 'index']);
            Route::post('/store', [Course::class, 'store']);
            Route::get('/show', [Course::class, 'show']);
            Route::put('/update', [Course::class, 'update']);
            Route::delete('/destroy', [Course::class, 'destroy']);
            Route::get('/indexCourseWithoutProductId', [Course::class, 'indexCourseWithoutProductId']);

        });
        Route::prefix('episode')->middleware(['publisher'])->group(function () {
            Route::get('/index', [Episode::class, 'index']);
            Route::post('/store', [Episode::class, 'store']);
            Route::get('/show', [Episode::class, 'show']);
            Route::put('/update', [Episode::class, 'update']);
            Route::delete('/destroy', [Episode::class, 'destroy']);
        });

        Route::prefix('package')->middleware('admin')->group(function () {
            Route::get('/index', [Package::class, 'index']);
            Route::post('/store', [Package::class, 'store']);
            Route::get('/show', [Package::class, 'show']);
            Route::put('/update', [Package::class, 'update']);
            Route::delete('/destroy', [Package::class, 'destroy']);
        });
        Route::prefix('ticket')->middleware('supporter')->group(function () {
            Route::get('/index', [TicketingController::class, 'index']);
            Route::post('/store', [TicketingController::class, 'store']);
            Route::get('/show', [TicketingController::class, 'show']);
            Route::get('/subjects', [TicketingController::class, 'subjects']);
            Route::put('/update', [TicketingController::class, 'update']);
        });
        Route::prefix('department')->middleware('publisher')->group(function () {
            Route::get('/index', [DepartmentController::class, 'index']);
            Route::post('/store', [DepartmentController::class, 'store']);
            Route::get('/show', [DepartmentController::class, 'show']);
            Route::put('/update', [DepartmentController::class, 'update']);
            Route::delete('/destroy', [DepartmentController::class, 'destroy']);
        });


        Route::prefix('advertisement')->middleware('admin')->group(function () {
            Route::get('/index', [Advertise::class, 'index']);
            Route::get('/show', [Advertise::class, 'show']);
            Route::put('/update', [Advertise::class, 'update']);
            Route::delete('/destroy', [Advertise::class, 'destroy']);
        });

        Route::prefix('coworker')->middleware('admin')->group(function () {
            Route::get('/index', [CoworkerController::class, 'index']);
            Route::get('/show', [CoworkerController::class, 'show']);
            Route::post('/store', [CoworkerController::class, 'store']);
            Route::put('/update', [CoworkerController::class, 'update']);
            Route::delete('/destroy', [CoworkerController::class, 'destroy']);
        });

        Route::prefix('webinar')->middleware('admin')->group(function () {
            Route::get('/index', [WebinarController::class, 'index']);
            Route::get('/show', [WebinarController::class, 'show']);
            Route::post('/store', [WebinarController::class, 'store']);
            Route::post('/update', [WebinarController::class, 'update']);
            Route::delete('/destroy', [WebinarController::class, 'destroy']);
        });

        Route::prefix('webinarUser')->middleware('admin')->group(function () {
            Route::post('/importWebinars', [WebinarUserController::class, 'import']);
        });

        Route::prefix('subscription')->middleware('admin')->group(function () {
            Route::get('/index', [SubscriptionController::class, 'index']);
            Route::get('/show', [SubscriptionController::class, 'show']);
            Route::post('/store', [SubscriptionController::class, 'store']);
            Route::post('/update', [SubscriptionController::class, 'update']);
            Route::delete('/destroy', [SubscriptionController::class, 'destroy']);
        });
/*
        Route::prefix('exam')->middleware('admin')->group(function () {
            Route::get('/index', [ExamController::class, 'index']);
            Route::get('/show', [ExamController::class, 'show']);
            Route::post('/store', [ExamController::class, 'store']);
            Route::post('/update', [ExamController::class, 'update']);
            Route::delete('/destroy', [ExamController::class, 'destroy']);
        });
*/
        /*
        Route::prefix('question')->middleware('admin')->group(function () {
            Route::get('/index', [QuestionController::class, 'index']);
            Route::get('/show', [QuestionController::class, 'show']);
            Route::post('/store', [QuestionController::class, 'store']);
            Route::post('/update', [QuestionController::class, 'update']);
            Route::delete('/destroy', [QuestionController::class, 'destroy']);
        });

        Route::prefix('answer')->middleware('admin')->group(function () {
            Route::get('/index', [AnswerController::class, 'index']);
            Route::get('/show', [AnswerController::class, 'show']);
            Route::post('/store', [AnswerController::class, 'store']);
            Route::post('/update', [AnswerController::class, 'update']);
            Route::delete('/destroy', [AnswerController::class, 'destroy']);
        });
        */
        Route::prefix('salesRepresentative')->middleware('admin')->group(function () {
            Route::get('/index', [SalesRepresentativeController::class, 'index']);
            Route::get('/show', [SalesRepresentativeController::class, 'show']);
            Route::post('/store', [SalesRepresentativeController::class, 'store']);
            Route::put('/update', [SalesRepresentativeController::class, 'update']);
            Route::delete('/destroy', [SalesRepresentativeController::class, 'destroy']);
        });

        Route::prefix('navbar')->middleware('admin')->group(function () {
            Route::get('/index', [NavbarController::class, 'index']);
            Route::get('/show', [NavbarController::class, 'show']);
            Route::post('/store', [NavbarController::class, 'store']);
            Route::put('/update', [NavbarController::class, 'update']);
            Route::delete('/destroy', [NavbarController::class, 'destroy']);
            Route::get('/children/{id}', [NavbarController::class, 'children']);
            Route::get('/parent/{id}', [NavbarController::class, 'parent']);
            Route::get('/roots', [NavbarController::class, 'roots']);
        });
        Route::prefix('file')->middleware('admin')->group(function () {
            Route::get('/index', [FileController::class, 'index']);
            Route::delete('/destroy', [FileController::class, 'destroy']);
            Route::post('/store', [FileController::class, 'store']);
        });
        Route::prefix('payment')->middleware('admin')->group(function () {
            Route::get('/index', [AdminPaymentController::class, 'index']);
            Route::delete('/destroy', [AdminPaymentController::class, 'destroy']);
            Route::get('/getPaymentOfLastMonth', [AdminPaymentController::class, 'getPaymentOfLastMonth']);
            Route::get('/getPaymentOfToday', [AdminPaymentController::class, 'getPaymentOfToday']);
            Route::get('/show', [AdminPaymentController::class, 'show']);

        });
        Route::get('payment/saleReport', [AdminPaymentController::class, 'saleReport'])->middleware(['publisher', 'addPublisherIdToRequest']);
    });

    Route::prefix('publisher')->namespace('App\Http\Controllers\api\v1\publisher')->group(function () {
        Route::post('/register', [Auth::class, 'register'])->withoutMiddleware('auth:api');
        Route::post('/login', [Auth::class, 'login'])->withoutMiddleware('auth:api');
        Route::prefix('users')->group(function () {
            Route::post('/verify', [Auth::class, 'verify']);
            Route::middleware('verifiedPhone')->group(function () {
                Route::post('/completePublisher', [Auth::class, 'completePublisher']);
                Route::prefix('advertisement')->middleware('publisher')->group(function () {
                    Route::get('/index', [AdvertisementController::class, 'index']);
                    Route::post('/store', [AdvertisementController::class, 'store']);
                    Route::get('/show', [AdvertisementController::class, 'show']);
                    Route::post('/update', [AdvertisementController::class, 'update'])->middleware('canUpdateAdvertise');
                    Route::delete('/destroy', [AdvertisementController::class, 'destroy']);
                    Route::post('/getPrice', [AdvertisementController::class, 'getPrice']);
                });
            });
        });
    });
    Route::prefix('admin')->namespace('App\Http\Controllers\api\v1\admin')->group(function () {
        Route::post('/registerAdmin', [AuthAdmin::class, 'register'])->withoutMiddleware('auth:api');
        Route::post('/loginAdmin', [AuthAdmin::class, 'login'])->withoutMiddleware('auth:api');
        Route::prefix('users')->group(function () {
            Route::post('/getWordpressDetail', [WordpressController::class, 'getWordpressDetail']);
            Route::post('/getSubscriptionDuration', [WordpressController::class, 'getSubscriptionDuration']);
            Route::post('/subscriptionDiscountPercent', [WordpressController::class, 'subscriptionDiscountPercent']);
        });
    });


});
