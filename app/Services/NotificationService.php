<?php

namespace App\Services;

use App\Repositories\Notification\NotificationRepository;
use App\Repositories\Device\DeviceRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Kutia\Larafirebase\Facades\Larafirebase;

class NotificationService extends BaseService
{
    protected NotificationRepository $notificationRepository;
    protected DeviceRepository $deviceRepository;

    public function __construct(
        NotificationRepository $notificationRepository,
        DeviceRepository $deviceRepository
    ) {
        parent::__construct($notificationRepository);
        $this->notificationRepository = $notificationRepository;
        $this->deviceRepository = $deviceRepository;
    }

    /**
     * لیست نوتیفیکیشن‌ها
     */
    public function index(Request $request)
    {
        return $this->notificationRepository->readAll($request);
    }

    /**
     * نمایش یک نوتیفیکیشن
     */
    public function show($id)
    {
        return $this->notificationRepository->show($id);
    }

    /**
     * حذف نوتیفیکیشن
     */
    public function destroy($id)
    {
        return $this->notificationRepository->destroy($id);
    }

    /**
     * ساخت نوتیف و ارسال به user_ids مشخص‌شده
     * این متد جدید هست و جایگزین create() پدر نمیشه
     *
     * structure $data تقریباً همون StoreNotificationRequest هست:
     * - user_ids: array
     * - title: string
     * - message: string
     * - destination: string|null
     * - args: mixed|null
     * - file: string|null (مسیر فایل ذخیره‌شده)
     * - priority: string|null
     */
    public function createAndSend(array $data): array
    {
        $userIds = $data['user_ids'] ?? [];

        if (empty($userIds)) {
            throw new \InvalidArgumentException('user_ids is required');
        }

        // گرفتن FCM token ها برای همین user_ids
        $tokens = $this->deviceRepository->getFcmToken($userIds);

        // ذخیره در دیتابیس + ریلیشن با user_has_notifications
        DB::beginTransaction();

        try {
            // هر چی تو فرم آمده (به جز user_ids) به عنوان attributes نوتیف می‌فرستیم
            $attributes = $data;
            unset($attributes['user_ids']);

            // اگر args آرایه بود، json ش کنیم
            if (isset($attributes['args']) && is_array($attributes['args'])) {
                $attributes['args'] = json_encode($attributes['args']);
            }

            $notification = $this->notificationRepository
                ->createWithRelation($attributes, $userIds);

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }

        // اگر توکن داریم، با Larafirebase می‌فرستیم
        if (!empty($tokens)) {
            $firebase = Larafirebase::withTitle($data['title'])
                ->withBody($data['message']);

            // تصویر (اگر فایل ذخیره شده باشد)
            if (!empty($data['file'])) {
                // اگر asset لازم داری، اینجا می‌تونی تبدیلش کنی به URL کامل
                $firebase->withImage($data['file']);
            }

            // priority اختیاری
            if (!empty($data['priority'])) {
                $firebase->withPriority($data['priority']);
            }

            // دیتاهای اضافه (destination / args و غیره) به صورت additionalData
            $additional = [];

            if (!empty($data['destination'])) {
                $additional['destination'] = $data['destination'];
            }

            if (isset($data['args'])) {
                $additional['args'] = $data['args'];
            }

            if (!empty($additional)) {
                $firebase->withAdditionalData($additional);
            }

            // ارسال نهایی
            $firebase->sendNotification($tokens);
        }

        return [
            'status' => 'ok',
            'notification_id' => $notification->id ?? null,
            'sent_to' => $userIds,
            'tokens' => $tokens,
        ];
    }
}
