<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Morilog\Jalali\Jalalian;

class CreditCode extends Model
{
    use HasFactory,SoftDeletes;

    protected $table = "credit_codes";

    protected $fillable = [
        "code",
        "discount_type",
        "discount_amount",
        "discount_percent",
        "expire_at",
        "expire",
        "is_used_credit_code"
    ];


    public function user()
    {
        return $this->belongsToMany(User::class,'user_has_credit_codes')->withPivot('is_used_credit_code')->withTimestamps();
    }

    public function products()
    {
        return $this->belongsToMany(Product::class,'product_has_credit_codes')->withTimestamps();
    }

    public function orders()
    {
        return $this->belongsToMany(Order::class,'order_has_credit_codes')->withTimestamps();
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

    public function getExpireAtAttribute($value)
    {
        return Jalalian::fromCarbon(Carbon::createFromTimestamp(strtotime($value))
            ->timezone('Asia/Tehran')
        )->toString();
    }
    public function getUpdatedAtAttribute($value)
    {
        return Jalalian::fromCarbon(Carbon::createFromTimestamp(strtotime($value))
            ->timezone('Asia/Tehran')
        )->toString();
    }
}
