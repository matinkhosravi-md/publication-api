<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Morilog\Jalali\Jalalian;

class Subscription extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        "name",
        "price",
        "description",
        "duration",
        "discount",
        "hex_color",
        "icon",
        "created_at"
    ];

    protected $hidden = [
        "expired_at",
        "deleted_at",
        "updated_at"
    ];
    protected $appends = [
        "start_time_at",
        "end_time_at",
        "duration_day"
    ];

    /**
     * @return BelongsToMany
     */
    public function user(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_is_subscribed')->withPivot('expired_at')->withTimestamps();
    }

    public function orders()
    {
        return $this->belongsToMany(Order::class, 'order_has_subscriptions');
    }


    /**
     * @param $value
     * @return string
     */
    public function getCreatedAtAttribute($value)
    {
        return Jalalian::fromCarbon(Carbon::createFromTimestamp(strtotime($value))
            ->timezone('Asia/Tehran')
        )->toString();
    }

    public function getStartTimeAtAttribute()
    {
        $userId=$this->userId();
        $user = $this->user()->where('user_id', $userId)->first();
        if ($user != null) {
            $startTime = Jalalian::fromCarbon(Carbon::createFromTimestamp(strtotime($user->pivot->created_at))
                ->timezone('Asia/Tehran')
            )->toString();
            return substr($startTime, 0, strpos($startTime, " "));
        }
        return null;
    }

    public function getEndTimeAtAttribute()
    {
        $userId=$this->userId();
        $user = $this->user()->where('user_id', $userId)->first();
        if ($user != null) {
            $endTime = Jalalian::fromCarbon(Carbon::createFromTimestamp(strtotime($user->pivot->expired_at))
                ->timezone('Asia/Tehran')
            )->toString();
            return substr($endTime, 0, strpos($endTime, " "));
        }
        return null;
    }

    public function getDurationDayAttribute()
    {
        $userId=$this->userId();
        $user = $this->user()->where('user_id', $userId)->first();
        if ($user != null) {
            $expire_date = strtotime($user->pivot->expired_at);
            $now = strtotime(Carbon::now());
            $diff = $expire_date - $now;
            $diff >= 0 ? $days = Carbon::createFromTimeString($user->pivot->expired_at)->diffInDays(Carbon::now()) : $days = -1;
            return $days;
        }
        return null;
    }
    protected function userId()
    {
        if (request()->has('phone')) {
            $phone='0'.request('phone');
            $userId =User::query()->where('phone',$phone)->first()->id;
        } else {
            $userId = request()->user()->id;
        }
        return $userId;
    }
}
