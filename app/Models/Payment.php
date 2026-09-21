<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Morilog\Jalali\Jalalian;

class Payment extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = "payments";
    protected $fillable = [
        "order_id", "uuid", "full_price","referenceId", "detail", "driver", 'status','transactionId'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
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
