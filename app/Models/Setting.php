<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Morilog\Jalali\Jalalian;

class Setting extends Model
{

    /**
     * @inheritdoc
     */
    protected $fillable = [
        'setting_key',
        'setting_value',
        'type'
    ];

    /**
     * @inheritdoc
     */
    protected $casts = [
        'setting_value' => 'array'
    ];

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
