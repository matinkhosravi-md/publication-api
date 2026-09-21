<?php

namespace App\Repositories\Notification;

use App\Models\Notification;
use App\Repositories\BaseRepository;
use Illuminate\Http\Request;

class NotificationRepository extends BaseRepository
{

    public function __construct(Notification $notification)
    {
        parent::__construct($notification);
        $this->model = $notification;
    }

    /**
     * لیست نوتیف‌ها (با paginate)
     */
    public function readAll(Request $request)
    {
        $query = $this->model->newQuery()->with('users');

        // اگر خواستی بر اساس user فیلتر کنی
        if ($request->filled('user_id')) {
            $userId = $request->get('user_id');
            $query->whereHas('users', function ($q) use ($userId) {
                $q->where('users.id', $userId);
            });
        }

        $perPage = (int)($request->get('per_page', 15));

        return $query->orderByDesc('id')->paginate($perPage);
    }

    /**
     * نمایش یک نوتیف
     */
    public function show($id)
    {
        return $this->model->newQuery()
            ->with('users')
            ->findOrFail($id);
    }

    /**
     * حذف نوتیف + detach از pivot
     */
    public function destroy($id)
    {
        $notification = $this->model->findOrFail($id);

        if (method_exists($notification, 'users')) {
            $notification->users()->detach();
        }

        return $notification->delete();
    }

    /**
     * ساخت نوتیف و ست‌کردن ارتباط با user_has_notifications
     *
     * @param array $attributes  فیلدهای notifications
     * @param array $userIds     لیست user_ids
     */
    public function createWithRelation(array $attributes, array $userIds): Notification
    {
        $notification = $this->model->create($attributes);

        if (!empty($userIds) && method_exists($notification, 'users')) {
            $notification->users()->sync($userIds);
        }

        return $notification;
    }
}
