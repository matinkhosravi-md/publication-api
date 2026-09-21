<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Morilog\Jalali\Jalalian;

class Image extends Model
{
    use SoftDeletes;

    protected $table="images";
    protected $fillable=
        [
            "path","dimension","size","extension","alt"
        ]
    ;

    public function products(){
        return $this->belongsToMany(Product::class,'product_has_images')->withTimestamps();
    }

    public function packages(){
        return $this->belongsToMany(Package::class,'package_has_images')->withTimestamps();
    }

    public function publishers(){
        return $this->belongsToMany(Publisher::class,'publisher_has_images')->withTimestamps();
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
