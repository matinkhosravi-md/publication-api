<?php

namespace App\Http\Controllers\api\v1;

use App\Enums\OrderStatusEnum;
use App\Enums\PaymentDriverEnum;
use App\Enums\PaymentStatusEnum;
use App\Enums\ProductStatusEnum;
use App\Enums\ProductTypeEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\device\FcmTokenRequest;
use App\Http\Requests\field\ChooseFieldRequest;
use App\Http\Requests\orientation\ChooseOrientationRequest;
use App\Http\Requests\user\AddToWatchlistRequest;
use App\Http\Requests\User\CompleteProfileRequest;
use App\Http\Requests\User\EditProfileRequest;
use App\Http\Requests\User\UploadAvatarBase64Request;
use App\Http\Requests\User\UploadAvatarRequest;
use App\Jobs\ConvertSound;
use App\Jobs\ConvertVideo;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Course;
use App\Models\Device;
use App\Models\Episode;
use App\Models\Order;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Tag;
use App\Models\User;
use App\Services\OrderService;
use App\Services\PaymentService;
use App\Services\ProductService;
use App\Services\TagService;
use App\Services\UserProductService;
use App\Services\UserService;
use App\Traits\FieldCategoryRelationForPublisher;
use App\Traits\PublisherShowProductType;
use App\Traits\UserHasSubscription;
use Carbon\Carbon;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;
use Kutia\Larafirebase\Facades\Larafirebase;
use Morilog\Jalali\Jalalian;
use Shetabit\Multipay\Exceptions\InvalidPaymentException;
use Shetabit\Multipay\Invoice;


class UserController extends Controller
{
    use FieldCategoryRelationForPublisher, PublisherShowProductType, UserHasSubscription;

    /**
     * @var UserService
     */
    private UserService $userService;
    protected UserProductService $userProductService;
    protected ProductService $productService;

    /**
     * UserController constructor.
     *
     * @param UserService $userService
     * @param UserProductService $userProductService
     * @param ProductService $productService
     */
    public function __construct(UserService $userService, UserProductService $userProductService, ProductService $productService)
    {
        $this->userService = $userService;
        $this->userProductService = $userProductService;
        $this->productService = $productService;
    }

    /**
     * @return JsonResponse
     */
    public function user(): JsonResponse
    {
        return success('User details.', auth()->user());
    }

    /**
     * @param CompleteProfileRequest $request
     * @param Filesystem $filesystem
     * @return JsonResponse
     */
    public function complete(CompleteProfileRequest $request, Filesystem $filesystem): JsonResponse
    {
        $user = auth()->user();
        if ($this->userService->hasProfile($user->id)) {
            return failed('User profile is already complete.', 403);
        }
        $inputs = $request->only([
            'name',
            'email',
            'date_of_birth',
            'gender'
        ]);
        if (isset($request->file)) {
            $inputs["avatar"] = uploadFile($filesystem);
        }

        $inputs['has_profile'] = true;

        return $this->update($user, $inputs);
    }


    /**
     * @param $user
     * @param array $inputs
     * @return JsonResponse
     */
    private function update($user, array $inputs): JsonResponse
    {
        $updatedUser = $this->userService->updateAndFetch($user->id, $inputs);
        if (!is_null($updatedUser)) {
            return success('User profile successfully completed.', $updatedUser);
        }
        return failed('An unknown error occurred while updating the user.', 500);
    }

    /**
     * @param EditProfileRequest $request
     *
     * @param Filesystem $filesystem
     * @return JsonResponse|array
     */
    public function edit(EditProfileRequest $request, Filesystem $filesystem): JsonResponse|array
    {
        $user = auth()->user();
        $inputs = $request->only([
            'name',
            'email',
            'date_of_birth',
            'gender'
        ]);
        if (isset($request->file)) {
            $inputs["avatar"] = uploadFile($filesystem);
        }
        $updatedUser = $this->userService->updateAndFetch($user->id, $inputs);
        if (!is_null($updatedUser)) {
            return success('User profile successfully completed.', $updatedUser);
        }
        return failed('حجم عکس شما بالا میباشد لطفا دوباره بر روی دکمه ویرایش کلیک نمایید.', 500);
    }

    /**
     * @param ChooseFieldRequest $request
     * @return JsonResponse
     */
    public function chooseField(ChooseFieldRequest $request): JsonResponse
    {
        $inputs = $request->only([
            'field_id'
        ]);
        $sync = $this->userService->createUserField($inputs);
        if ($sync) {
            return success('Choose Field successfully completed.', $sync);
        }
        return failed('An unknown error occurred while Choose the Field.', 500);

    }

    /**
     * @param ChooseOrientationRequest $request
     * @return JsonResponse
     */
    public function chooseOrientation(ChooseOrientationRequest $request): JsonResponse
    {
        $inputs = $request->only([
            'orientation_id'
        ]);
        $sync = $this->userService->createUserOrientation($inputs);
        if ($sync) {
            return success('Choose Orientation successfully completed.', $sync);
        }
        return failed('An unknown error occurred while Choose the Field.', 500);
    }

    /**
     * @param Request $request
     * @param Filesystem $filesystem
     * @return JsonResponse
     */
    public function uploadAvatar(Request $request, Filesystem $filesystem): JsonResponse
    {
        $user = auth()->user();

        $inputs["avatar"] = uploadFile($filesystem);

        return $this->update($user, $inputs);
    }

    /**
     * @param UploadAvatarBase64Request $request
     * @return JsonResponse
     */
    public function uploadAvatarBase64(UploadAvatarBase64Request $request): JsonResponse
    {
        $user = auth()->user();
        $inputs["avatar"] = uploadFileBase64();
        return $this->update($user, $inputs);
    }

    /**
     * @param AddToWatchlistRequest $request
     * @return JsonResponse
     */
    public function addToWatchlist(AddToWatchlistRequest $request): JsonResponse
    {
        $watchlist = $this->userService->hasWatchlist($request->input('product_id'));
        if ($watchlist) {
            return success('watchlist is showed', $watchlist);
        } else {
            return failed('An Error Happened', 500);
        }
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function activeSubscription(Request $request): JsonResponse
    {
        $subscription = $this->userService->activeSubscription($request->user()->id);
        if ($subscription != null)
            return success('اشتراک فعال کاربر با موفقیت نمایش داده شد.', $subscription->subscription[0]);
        return success('اشتراک فعال ندارد', $subscription);

    }

    public function fcmToken(FcmTokenRequest $request): JsonResponse
    {
        $inputs = $request->only(['fcm_token', 'app_ver']);
        $update = $this->userService->updateFcmToken($request->user()->id, $inputs);
        if ($update)
            return success('fcm_token با موفقیت به روز شد.', $update);
        return failed('خطایی ناشناخته پیش آمده است.');
    }

    /**
     * @return JsonResponse
     */
    public function disableUserSubscription(): JsonResponse
    {
        $users = $this->userService->checkSubscriptionStatus();
        return success('detached successfully', $users);
    }


    public function book(Request $request)
    {
        $order = Order::query()->with(['payment', 'creditCodes'])
            ->where('id', '=', 15464)->first();
        $creditCodes = $order->creditCodes()->first();

    }
}
