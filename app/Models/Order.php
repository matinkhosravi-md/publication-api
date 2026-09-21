<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Morilog\Jalali\Jalalian;

class Order extends Model
{
    use SoftDeletes, HasFactory;
    protected $table = "orders";
    protected $casts = ['seen_at' => 'datetime'];
    protected $fillable = [
        "user_id",
        "full_price",
        "status",
        "transfer_id",
        'tax_id',
        "address_id"
    ];

//    protected $dateFormat = 'U';
    protected $appends = ['full_price_after_discount'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function baskets()
    {
        return $this->belongsToMany(Basket::class, 'order_has_baskets')->withTimestamps();
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function taxes()
    {
        return $this->belongsTo(Tax::class, 'tax_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function transfers()
    {
        return $this->belongsTo(Transfer::class, 'transfer_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function address()
    {
        return $this->belongsTo(Address::class, 'address_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function creditCodes()
    {
        return $this->belongsToMany(CreditCode::class, 'order_has_credit_codes')->withTimestamps();
    }

    public function subscriptions()
    {
        return $this->belongsToMany(Subscription::class, 'order_has_subscriptions');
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

    public function getFullPriceAfterDiscountAttribute()
    {
        $creditCode = $this->creditCodes()->first();
        if ($creditCode != null) {
            if ($creditCode->products()->first() == null) {
                if ($creditCode->discount_type == 'amount')
                    return $this->full_price - $creditCode->discount_amount;
                if ($creditCode->discount_type == 'percent')
                    return ($this->full_price * (100- $creditCode->discount_percent )) / 100;
            }
        }
        return $this->full_price;
    }
}
