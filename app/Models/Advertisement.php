<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Morilog\Jalali\Jalalian;

class Advertisement extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        "price", 'start_date', 'end_date', 'type', 'user_id', 'status'
    ];


    /**
     * @var string[]
     */
    protected $hidden = [
        "updated_at",
        'deleted_at'
    ];

    protected $appends = ["duration", "expired"];


    /**
     * @return HasMany
     */
    public function advertisementBanners(): HasMany
    {
        return $this->hasMany(AdvertisementBanner::class);
    }

    /**
     * @return HasMany
     */
    public function advertisementVideos(): HasMany
    {
        return $this->hasMany(AdvertisementVideo::class);
    }

    /**
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @param $value
     * @return string
     */
    public function getCreatedAtAttribute($value): string
    {
        return Jalalian::fromCarbon(Carbon::createFromTimestamp(strtotime($value))
            ->timezone('Asia/Tehran')
        )->toString();
    }

    /**
     * @return int|null
     */
    public function getDurationAttribute()
    {
        if ($this->status == 'payed') {
            $expire_date = strtotime($this->end_date);
            $now = strtotime(Carbon::now());
            $diff = $expire_date - $now;
            $diff >= 0 ? $days = Carbon::createFromTimeString($this->end_date)->diffInDays(Carbon::now()) : $days = -1;
            return $days;
        }
        return null;
    }

    public function getExpiredAttribute()
    {
        if ($this->status == 'payed') {
            $expire_date = strtotime($this->end_date);
            $now = strtotime(Carbon::now());
            $diff = $expire_date - $now;
            $diff >= 0 ? $expire = false : $expire = true;
            return $expire;
        }
        return false;
    }


}
