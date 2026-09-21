<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Morilog\Jalali\Jalalian;

class Field extends Model
{
    use SoftDeletes;
    protected $table="fields";

    protected $fillable=[
      "name","meta_name","icon"
    ];

    /**
     * @return BelongsToMany
     */
    public function user(){
        return $this->belongsToMany(User::class);
    }

    /**
     * @return BelongsToMany
     */
    public function orientations(){
        return $this->belongsToMany(Orientation::class);
    }
    /**
     * @return BelongsToMany
     */
    public function categories(){
        return $this->belongsToMany(Category::class,'field_has_categories');
    }

    public function publishers(){
        return $this->belongsToMany(Publisher::class,'publisher_has_fields');
    }

    /**
     * @return HasMany
     */
    public function advertisementBanners() : HasMany
    {
        return  $this->hasMany(AdvertisementBanner::class);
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
