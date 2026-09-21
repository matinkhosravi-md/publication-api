<?php

namespace App\Models;

use App\Enums\ProductStatusEnum;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Morilog\Jalali\Jalalian;

class Package extends Model
{
    use SoftDeletes, HasFactory;

    protected $table = "packages";

    protected $fillable = [
        "user_id", "price", "title", "description", "video_count", "like", "views", "dislike", "discount_type", "discount", "windows_player", "price_after_windows_player"
    ];
    protected $appends = ['price_after_discount' , 'price_after_windows_player'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function bookmark()
    {
        return $this->hasMany(Bookmark::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function products()
    {
        return $this->belongsToMany(Product::class, 'package_has_products');
    }

    public function baskets()
    {
        return $this->belongsToMany(Basket::class);
    }

    public function banners()
    {
        return $this->belongsToMany(Banner::class);
    }

    public function images()
    {
        return $this->belongsToMany(Image::class, 'package_has_images');
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'package_has_tags');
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

    public function getPriceAfterDiscountAttribute()
    {
        if ($this->discount > 0) {
            if ($this->discount_type == 'percent') {
                return ($this->price * (100 - $this->discount))/100;
            }

            return $this->price - $this->discount;
        }

        return $this->price;
    }

    /**
     * @return string
     */
    public function getPriceAfterWindowsPlayerAttribute()
    {
        if ($this->windows_player != 0) {
            return $this->getPriceAfterDiscountAttribute() + (config('constants.windowsPlayerPrice') * $this->video_count);
        }
        return $this->getPriceAfterDiscountAttribute();
    }

}
