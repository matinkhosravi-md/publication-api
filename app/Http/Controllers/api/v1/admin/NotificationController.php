<?php

namespace App\Http\Controllers\api\v1\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\admin\Notification\StoreNotificationRequest;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * @var NotificationService
     */
    protected NotificationService $notificationService;

    /**
     * NotificationController constructor.
     */
    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * لیست نوتیفیکیشن‌ها (با امکان فیلتر ساده)
     */
    public function index(Request $request)
    {
        $result = $this->notificationService->index($request);

        return response()->json($result);
    }

    /**
     * نمایش یک نوتیفیکیشن
     */
    public function show(Request $request)
    {
        $id = $request->get('id');

        $notification = $this->notificationService->show($id);

        return response()->json($notification);
    }

    /**
     * حذف نوتیفیکیشن
     */
    public function destroy(Request $request)
    {
        $id = $request->get('id');

        $this->notificationService->destroy($id);

        return response()->json([
            'status' => 'ok',
            'message' => 'Notification deleted',
        ]);
    }

    /**
     * ساخت و ارسال نوتیفیکیشن
     * فعلاً فقط به user_ids داده شده ارسال می‌شود
     */
    public function store(StoreNotificationRequest $request)
    {
        $data = $request->validated();

        // اگر فایل (تصویر) فرستاده شده باشد
        if ($request->hasFile('file')) {
            // می‌فرستم داخل storage/app/public/notifications
            $path = $request->file('file')->store('notifications', 'public');
            $data['file'] = $path;
        }

        // متد جدید که هم ذخیره می‌کند هم push می‌فرستد
        $result = $this->notificationService->createAndSend($data);

        return response()->json($result);
    }
}
