<?php

namespace App\Models;

use App\Traits\MustHaveProfile;
use Carbon\Carbon;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Http\Request;
use Illuminate\Notifications\Notifiable;
use Morilog\Jalali\Jalalian;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable, SoftDeletes,
        MustHaveProfile;

    protected $fillable = [
        'name',
        'last_name',
        'email',
        'phone',
        'username',
        'password',
        'date_of_birth',
        'gender',
        'status',
        'device_limit',
        'has_profile',
        'credit',
        'avatar',
        'country_code_id',
        'device_change'
    ];

    /**
     * @inheritDoc
     */
    protected $hidden = [
        'password',
        'status',
        'device_limit',
        'deleted_at',
        'device_change',
        'license'
    ];

    protected $appends = ["subscription_time", "vip_customer", "subscription_discount"];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function otp()
    {
        return $this->belongsToMany(Otp::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function fields()
    {
        return $this->belongsToMany(Field::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function orientations()
    {
        return $this->belongsToMany(Orientation::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function addresses()
    {
        return $this->hasMany(Address::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function bookmarks()
    {
        return $this->belongsToMany(Bookmark::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function baskets()
    {
        return $this->hasMany(Basket::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function userHasProducts()
    {
        return $this->belongsToMany(Product::class, 'user_has_products')->withPivot(['license', 'vip_customer'])->latest()->withTimestamps();
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function devices()
    {
        return $this->hasMany(Device::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function userHasWatchlist()
    {
        return $this->belongsToMany(Product::class, 'user_has_watchlist')->latest()->withTimestamps();
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function creditCode()
    {
        return $this->belongsToMany(CreditCode::class, 'user_has_credit_codes')->withTimestamps();
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    public function userWatchLastPositions()
    {
        return $this->hasMany(UserWatchLastPosition::class);
    }

    public function annotations()
    {
        return $this->hasMany(Annotation::class);
    }

    public function chatMessages(): HasMany
    {
        return $this->hasMany(ChatMessage::class);
    }

    public function advertisements(): HasMany
    {
        return $this->hasMany(Advertisement::class);
    }

    /**
     * @return BelongsToMany
     */
    public function scratches(): BelongsToMany
    {
        return $this->belongsToMany(ScratchProduct::class, 'user_use_scratches');
    }

    /**
     * @return BelongsToMany
     */
    public function subscription(): BelongsToMany
    {
        return $this->belongsToMany(Subscription::class, 'user_is_subscribed')->withPivot('expired_at')->withTimestamps();
    }



    /**
     * @inheritDoc
     */
//    protected $casts = [
//        'date_of_birth' => 'date:Y-m-d'
//    ];

    /**
     * @inheritDoc
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * @inheritDoc
     */
    public function getJWTCustomClaims(): array
    {
        return [];
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function bookmark(): HasMany
    {
        return $this->hasMany(Bookmark::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function country_code(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(CountryCode::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function creator()
    {
        return $this->belongsToMany(Creator::class, 'user_is_creator')->withTimestamps();
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function publisher()
    {
        return $this->hasOne(Publisher::class);
    }

    public function bankAccount()
    {
        return $this->hasMany(BankAccount::class);
    }

    public function ticketTo()
    {
        return $this->hasMany(Ticketing::class, 'user_id_to');
    }

    public function ticketFrom()
    {
        return $this->hasMany(Ticketing::class, 'user_id_from');
    }

    public function notifications()
    {
        return $this->belongsToMany(Notification::class, 'user_has_notifications');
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

    public function getSubscriptionTimeAttribute()
    {
        $subscription = $this->subscription()->first();
        if ($subscription != null) {
            $expire_date = strtotime($subscription->pivot->expired_at);
            $now = strtotime(Carbon::now());
            $diff = $expire_date - $now;
            $diff >= 0 ? $days = Carbon::createFromTimeString($subscription->pivot->expired_at)->diffInDays(Carbon::now()) : $days = -1;
            return $days;
        }
        return null;
    }

    public function getVipCustomerAttribute()
    {
        $subscription = $this->subscription()->whereDate('expired_at', '>', Carbon::now())->first();
        if ($subscription != null) {
            return true;
        }
        return false;
    }

    public function getSubscriptionDiscountAttribute()
    {
        $subscription = $this->subscription()->first();
        if ($subscription != null) {
            return $subscription->discount;
        }
        return 0;
    }
}
