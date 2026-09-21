<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Morilog\Jalali\Jalalian;

class Device extends Model
{
    use SoftDeletes;
    protected $table = 'devices';

    protected $fillable = [
        'device_id',
        'fcm_token',
        'status',
        'platform',
        'app_ver',
        'device_factory',
        'device_model',
        'device_product',
        'os_ver',
        'android_ver',
        'store',
        'mac_address',
        'width',
        'height',
        'dpi',
        'public_key',
        'user_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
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
}
